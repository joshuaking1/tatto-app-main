<?php

namespace App\Listeners;

use App\Events\SaleCompleted;
use App\Models\Product; // <-- Import the Product model
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\DB; // <-- Import DB for potential locking

class UpdateStockLevel
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(SaleCompleted $event): void
    {
        // Eager load the sale items and their related 'saleable' models
        $sale = $event->sale->load('items.saleable');

        foreach ($sale->items as $item) {
            // Check if the item sold is a Product
            if ($item->saleable_type === Product::class && $item->saleable) {
                
                // Decrement the product's quantity
                // The 'decrement' method is an atomic operation, safe from race conditions.
                $item->saleable->decrement('quantity', $item->quantity);
            }
        }
    }
}
