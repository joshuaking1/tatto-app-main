<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redirect; // <-- Import Redirect
use Illuminate\Support\Facades\DB;
use App\Models\Booking;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Yabacon\Paystack; // <-- Import the official Paystack PHP library class
use Yabacon\Paystack\Exception\ApiException;

class PaymentController extends Controller
{
    public function initiatePayment(Request $request)
    {
        Log::info('PaymentController::initiatePayment called', $request->all());
        
        // --- NEW VALIDATION ---
        $validated = $request->validate([
            'cart_data' => 'required|json',
            'total_amount' => 'required|numeric',
            'booking_id' => 'nullable|exists:bookings,id'
        ]);

        $cart = json_decode($validated['cart_data'], true);
        $totalAmount = (float) $validated['total_amount'];
        $linkedBookingId = $validated['booking_id'] ?? null;
        $depositAmount = 0;

        Log::info('PaymentController processed data', [
            'cart_count' => count($cart),
            'total_amount' => $totalAmount,
            'linked_booking_id' => $linkedBookingId
        ]);

        if (empty($cart)) {
            return Redirect::route('pos.index')->with('error', 'Your cart is empty.');
        }

        // --- DEPOSIT CALCULATION LOGIC ---
        if ($linkedBookingId) {
            $booking = Booking::find($linkedBookingId);
            if ($booking) {
                $depositAmount = $booking->deposit_paid;
            }
        }
        
        // --- CALCULATE THE FINAL AMOUNT TO CHARGE ---
        $amountToCharge = $totalAmount - $depositAmount;

        // It's possible the deposit covers the whole bill, in which case we shouldn't charge.
        if ($amountToCharge <= 0) {
            // In this case, we should just complete the sale as a "cash" sale for $0
            // This is a complex flow, for now, we'll just show an error.
            return Redirect::route('pos.index')->with('error', 'The deposit fully covers this sale. Please complete as a cash sale.');
        }

        $secretKey = env('PAYSTACK_SECRET_KEY');
        if (!$secretKey) {
            return response()->json(['error' => 'Paystack secret key is not configured.'], 500);
        }

        try {
            $paystack = new Paystack($secretKey);

            // Paystack amounts must be in the lowest currency unit (kobo/cents)
            $amountInKobo = $amountToCharge * 100;

            Log::info('Paystack Initiation Request:', [
                'amount' => $amountInKobo,
                'email' => auth()->user()->email,
                'callback_url' => route('paystack.callback'),
                'cart_count' => count($cart),
                'deposit_amount' => $depositAmount,
                'total_amount' => $totalAmount
            ]);

            $transaction = $paystack->transaction->initialize([
                'amount' => $amountInKobo,
                'email' => auth()->user()->email,
                'currency' => 'GHS', // Ghana Cedis
                'callback_url' => route('paystack.callback'),
                'metadata' => json_encode([ // Metadata must be a JSON string for this library
                    'cart' => $cart,
                    'cashier_id' => auth()->id(),
                    'booking_id' => $linkedBookingId // Pass the booking ID to the callback
                ])
            ]);

            // If initiation fails, the library throws an exception
            $checkoutUrl = $transaction->data->authorization_url;

            // Redirect directly to Paystack checkout (same as public booking system)
            return Redirect::to($checkoutUrl);

        } catch (ApiException $e) {
            Log::error('Paystack API Exception:', ['message' => $e->getMessage()]);
            return response()->json(['error' => 'Could not connect to payment gateway. Please try again later.'], 502);
        } catch (\Exception $e) {
            Log::error('Payment Initiation Exception:', ['message' => $e->getMessage()]);
            return response()->json(['error' => 'An unexpected error occurred.'], 500);
        }
    }

    public function handleCallback(Request $request)
    {
        $secretKey = env('PAYSTACK_SECRET_KEY');
        $reference = $request->query('reference');

        if (!$reference) {
            Log::warning('Paystack callback received without a reference.');
            return view('payments.failed');
        }

        try {
            $paystack = new Paystack($secretKey);
            $transaction = $paystack->transaction->verify(['reference' => $reference]);

            if ('success' === $transaction->data->status) {
                Log::info('Paystack Payment Successful:', (array)$transaction->data);

                // --- THIS IS THE FIX ---
                // Convert the transaction data to array and handle metadata properly
                $transactionArray = (array)$transaction->data;
                
                // Parse the metadata JSON string if it exists, or convert stdClass to array
                if (isset($transactionArray['metadata'])) {
                    if (is_string($transactionArray['metadata'])) {
                        // If it's a JSON string, decode it
                        $transactionArray['metadata'] = json_decode($transactionArray['metadata'], true);
                    } elseif (is_object($transactionArray['metadata'])) {
                        // If it's a stdClass object, convert to array
                        $transactionArray['metadata'] = (array)$transactionArray['metadata'];
                    }
                }
                
                $sale = $this->completeSale($transactionArray);
                // ---------------------
                
                Log::info('Sale completed successfully for reference: ' . $reference);
                // Redirect back to POS with sale ID to show success modal
                return redirect()->route('pos.index')->with('sale_success', $sale->id);
            }

            Log::warning('Paystack Payment Verification Failed.', (array)$transaction->data);
            return view('payments.failed');

        } catch (ApiException | \Exception $e) {
            Log::error('Paystack Verification Exception:', ['message' => $e->getMessage()]);
            return view('payments.failed');
        }
    }

    /**
     * Handle incoming webhooks from Paystack.
     */
    public function handleWebhook(Request $request)
    {
        // Retrieve the request's body and parse it as JSON
        $event = $request->all();
        
        // Log the entire event for debugging
        Log::info('Paystack Webhook Received:', $event);

        // Verify the event is from Paystack (important for production)
        // You can do this by checking the signature in the header

        if ($event['event'] === 'charge.success') {
            $transactionData = $event['data'];
            $reference = $transactionData['reference'];
            $metadata = $transactionData['metadata'];

            // TODO: Find the temporary sale record using the reference
            // And complete the sale in the database using the metadata.
            // We will implement this part once the POS UI is ready.
        }

        return response()->json(['status' => 'success'], 200);
    }

    private function completeSale(array $transactionData)
    {
        $reference = $transactionData['reference'];
        $metadata = $transactionData['metadata'];
        
        $cart = $metadata['cart'];
        $linkedBookingId = $metadata['booking_id'] ?? null;

        // Ensure cart is an array
        if (is_object($cart)) {
            $cart = (array)$cart;
        }
        
        // If cart is still not an array, try to decode it
        if (!is_array($cart)) {
            $cart = json_decode($cart, true) ?? [];
        }

        // Debug logging
        Log::info('CompleteSale - Transaction Data:', [
            'reference' => $reference,
            'metadata_type' => gettype($metadata),
            'metadata' => $metadata,
            'cart_type' => gettype($cart),
            'cart' => $cart,
            'cart_count' => count($cart),
            'first_item_type' => isset($cart[0]) ? gettype($cart[0]) : 'no items'
        ]);

        return DB::transaction(function () use ($transactionData, $reference, $metadata, $cart, $linkedBookingId) {
            if (Sale::where('reference', $reference)->exists()) { 
                return Sale::where('reference', $reference)->first(); 
            }

            $booking = $linkedBookingId ? Booking::find($linkedBookingId) : null;
            $depositAmount = $booking ? $booking->deposit_paid : 0;
            
            // The total value of the sale is the amount paid now + the deposit
            $totalSaleValue = ($transactionData['amount'] / 100) + $depositAmount;

            $sale = Sale::create([
                'user_id' => $metadata['cashier_id'],
                'booking_id' => $linkedBookingId,
                'subtotal' => $totalSaleValue,
                'tax_amount' => 0,
                'total_amount' => $totalSaleValue,
                'reference' => $reference,
            ]);

            foreach ($cart as $itemData) {
                // Ensure each cart item is an array
                if (is_object($itemData)) {
                    $itemData = (array)$itemData;
                }
                
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'saleable_id' => $itemData['id'],
                    'saleable_type' => $itemData['type'],
                    'description' => $itemData['name'] ?? 'Item',
                    'quantity' => $itemData['quantity'],
                    'unit_price' => $itemData['price'],
                    'total_price' => $itemData['price'] * $itemData['quantity'],
                ]);
            }
            
            // Record the payment made via Paystack NOW
            $sale->payments()->create([
                'amount' => $transactionData['amount'] / 100,
                'method' => 'Paystack',
                'reference' => $reference,
            ]);

            // Record the pre-paid deposit as another part of the payment
            if ($booking && $depositAmount > 0) {
                $sale->payments()->create([
                    'amount' => $depositAmount,
                    'method' => 'Deposit',
                    'reference' => $booking->payment_reference,
                ]);
            }

            event(new \App\Events\SaleCompleted($sale));
            Log::info("Successfully created sale #{$sale->id} from Paystack reference {$reference}");
            
            return $sale;
        });
    }
}