<?php

namespace App\Http\Controllers;

use App\Events\SaleCompleted; // <-- Add this
use App\Models\Booking;
use App\Models\Product; // <-- Add this
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;   // <-- Add this
use Illuminate\Support\Facades\DB;       // <-- Add this
use Throwable;                          // <-- Add this

class PosController extends Controller
{
    public function index()
    {
        $services = Service::where('is_active', true)->orderBy('name')->get();
        
        // Fetch products that are marked as "for sale"
        $products = Product::where('is_active', true)
                           ->where('is_for_sale', true)
                           ->orderBy('name')
                           ->get();

        return view('pos.index', [
            'services' => $services,
            'products' => $products, // <-- Pass products to the view
        ]);
    }

    public function checkout(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|integer',
            'items.*.name' => 'required|string',
            'items.*.price' => 'required|numeric',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.type' => 'required|string', // e.g., 'App\Models\Service'
            'payments' => 'required|array|min:1', // Expect an array of payments
            'payments.*.method' => 'required|string',
            'payments.*.amount' => 'required|numeric|min:0', // Allow 0 for full deposit payment
            'total_amount' => 'required|numeric',
            'booking_id' => 'nullable|exists:bookings,id' // Validate the incoming booking_id
        ]);

        $cartTotal = $validated['total_amount'];
        $paidAmount = collect($validated['payments'])->sum('amount');
        $linkedBookingId = $validated['booking_id'] ?? null;
        $depositAmount = 0;

        // --- DEPOSIT CALCULATION LOGIC ---
        if ($linkedBookingId) {
            $booking = Booking::find($linkedBookingId);
            if ($booking) {
                $depositAmount = $booking->deposit_paid;
            }
        }
        
        // --- FINAL AMOUNT VALIDATION ---
        // The total paid at the counter PLUS the deposit should equal the cart total
        if (abs(($paidAmount + $depositAmount) - $cartTotal) > 0.01) {
            return response()->json(['message' => 'Payment amounts do not match the total due.'], 422);
        }

        $cart = $validated['items'];

        // --- BEGIN SERVER-SIDE STOCK VALIDATION ---
        $productIdsInCart = collect($cart)->where('type', 'App\Models\Product')->pluck('id');
        if ($productIdsInCart->isNotEmpty()) {
            $productsInStock = Product::whereIn('id', $productIdsInCart)->lockForUpdate()->pluck('quantity', 'id');
            foreach ($cart as $item) {
                if ($item['type'] === 'App\Models\Product') {
                    $stock = $productsInStock[$item['id']] ?? 0;
                    if ($item['quantity'] > $stock) {
                        return response()->json(['message' => "Checkout Failed: Not enough stock for {$item['name']}. Only {$stock} available."], 422); // 422 Unprocessable Entity
                    }
                }
            }
        }
        // --- END SERVER-SIDE STOCK VALIDATION ---

        $sale = DB::transaction(function () use ($validated, $cartTotal, $linkedBookingId) {
            $sale = Sale::create([
                'user_id' => Auth::id(),
                'booking_id' => $linkedBookingId, // Save the link to the booking
                'subtotal' => $cartTotal,
                'tax_amount' => 0,
                'total_amount' => $cartTotal,
            ]);

            foreach ($validated['items'] as $itemData) {
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'saleable_id' => $itemData['id'],
                    'saleable_type' => $itemData['type'],
                    'description' => $itemData['name'],
                    'quantity' => $itemData['quantity'],
                    'unit_price' => $itemData['price'],
                    'total_price' => $itemData['price'] * $itemData['quantity'],
                ]);
            }
            
            // Create a record for each payment method used AT THE COUNTER
            foreach ($validated['payments'] as $paymentData) {
                $sale->payments()->create($paymentData);
            }
            
            // If there was a deposit, we must also record it as a payment against this sale
            if ($linkedBookingId && $sale->booking->deposit_paid > 0) {
                $sale->payments()->create([
                    'amount' => $sale->booking->deposit_paid,
                    'method' => 'Deposit',
                    'reference' => $sale->booking->payment_reference
                ]);
            }

            event(new \App\Events\SaleCompleted($sale));
            return $sale;
        });

        return response()->json(['message' => 'Sale completed successfully', 'sale_id' => $sale->id]);
    }

    public function searchTodaysBookings(Request $request)
    {
        $searchQuery = $request->query('q');

        $bookings = \App\Models\Booking::with('client')
            ->whereDate('start_time', today())
            ->whereIn('status', ['confirmed', 'completed']) // Include completed bookings for checkout
            ->when($searchQuery, function ($query, $searchQuery) {
                // This is the search logic. It looks for the client's name.
                $query->whereHas('client', function ($q) use ($searchQuery) {
                    $q->where('name', 'like', "%{$searchQuery}%");
                });
            })
            ->limit(10) // Limit results to avoid performance issues
            ->get();

        return response()->json($bookings);
    }

    /**
     * Display a printable receipt for a completed sale.
     */
    public function showReceipt(Sale $sale)
    {
        // Eager load all the necessary relationships for the receipt
        $sale->load(['items', 'payments', 'user', 'booking.client']);

        return view('pos.receipt', ['sale' => $sale]);
    }
}