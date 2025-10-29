<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt #{{ $sale->id }}</title>
    @vite(['resources/css/app.css'])
    <style>
        /* Styles for thermal receipt printers, typically 80mm or 58mm wide */
        @media print {
            body {
                width: 80mm;
                margin: 0;
                font-size: 10pt;
                -webkit-print-color-adjust: exact; /* Ensures styles are printed */
            }
            .no-print {
                display: none;
            }
        }
        body {
            font-family: 'monospace', sans-serif;
            color: #000;
            background-color: #fff;
        }
        .receipt-container {
            max-width: 80mm;
            margin: 0 auto;
            padding: 10px;
        }
        .dotted-line {
            border-top: 1px dashed #000;
            margin: 8px 0;
        }
    </style>
</head>
<body onload="window.print();">

    <div class="receipt-container">
        <!-- Header -->
        <div class="text-center mb-4">
            <div class="flex justify-center mb-2">
                <img src="{{ asset('images/sjonblack.png') }}" alt="Sjinkand Beyond" class="w-12 h-12 object-contain">
            </div>
            <h1 class="text-xl font-bold">SJ Ink & Beyond</h1>
            <p class="text-xs font-semibold">Locations:</p>
            <p class="text-xs">Dansoman Last-Stop, Gbegbe Street, Accra</p>
            <p class="text-xs">Ada, Near Oti Boateng Senior High School, Koforidua</p>
            <p class="text-xs font-semibold">Phone: +233 24 986-8707</p>
        </div>

        <!-- Sale Info -->
        <div class="text-xs mb-2">
            <p>Receipt #: {{ $sale->id }}</p>
            <p>Date: {{ $sale->created_at->format('m/d/Y H:i A') }}</p>
            <p>Cashier: {{ $sale->user->name }}</p>
            @if($sale->booking && $sale->booking->client)
                <p>Client: {{ $sale->booking->client->name }}</p>
            @endif
        </div>

        <div class="dotted-line"></div>

        <!-- Items -->
        <table class="w-full text-xs">
            <thead>
                <tr>
                    <th class="text-left py-1">Item</th>
                    <th class="text-center">Qty</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sale->items as $item)
                    <tr>
                        <td class="py-1">{{ $item->description }}</td>
                        <td class="text-center">{{ $item->quantity }}</td>
                        <td class="text-right">GHS {{ number_format($item->total_price, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="dotted-line"></div>

        <!-- Totals -->
        <div class="text-xs space-y-1">
            <div class="flex justify-between">
                <span>Subtotal:</span>
                <span>GHS {{ number_format($sale->subtotal, 2) }}</span>
            </div>
            <div class="flex justify-between">
                <span>Tax:</span>
                <span>GHS {{ number_format($sale->tax_amount, 2) }}</span>
            </div>
            <div class="flex justify-between font-bold text-sm">
                <span>TOTAL:</span>
                <span>GHS {{ number_format($sale->total_amount, 2) }}</span>
            </div>
        </div>

        <div class="dotted-line"></div>
        
        <!-- Payments -->
        <div class="text-xs space-y-1 mb-2">
            <p class="font-bold mb-1">Payments:</p>
            @foreach($sale->payments as $payment)
                <div class="flex justify-between">
                    <span>{{ $payment->method }}:</span>
                    <span>GHS {{ number_format($payment->amount, 2) }}</span>
                </div>
            @endforeach
        </div>

        <!-- Footer -->
        <div class="text-center text-xs mt-4">
            <p>Thank you for your business!</p>
            <p>Visit us at our locations:</p>
            <p>Dansoman Last-Stop, Gbegbe Street, Accra</p>
            <p>Ada, Near Oti Boateng Senior High School, Koforidua</p>
            <p>Call: +233 24 986-8707</p>
            <p>All sales are final.</p>
        </div>
    </div>

    <div class="text-center mt-4 no-print">
        <button onclick="window.print();" class="px-4 py-2 bg-blue-600 text-white rounded">Print Again</button>
        <button onclick="window.close();" class="px-4 py-2 bg-gray-600 text-white rounded">Close</button>
    </div>

</body>
</html>