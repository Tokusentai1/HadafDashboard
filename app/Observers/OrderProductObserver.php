<?php

namespace App\Observers;

use App\Models\OrderProduct;
use App\Models\Product;

class OrderProductObserver
{
    public function saving(OrderProduct $orderProduct): void
    {
        $orderProduct->difference = ($orderProduct->quantityOrdered ?? 0)
            - ($orderProduct->quantityBrought ?? 0);
    }

    public function created(OrderProduct $orderProduct): void
    {
        $product = Product::find($orderProduct->product_id);

        if ($product) {
            $amountBrought = $orderProduct->quantityBrought ?? 0;
            $amountReturned = $orderProduct->quantityReturned ?? 0;

            $stockColumn = $product->unit ? 'unit_value' : 'quantity';

            $product->decrement($stockColumn, $amountBrought);
            $product->increment($stockColumn, $amountReturned);
        }
    }

    public function updated(OrderProduct $orderProduct): void
    {
        $product = Product::find($orderProduct->product_id);

        if ($product) {
            $stockColumn = $product->unit ? 'unit_value' : 'quantity';
            $originalBrought = $orderProduct->getOriginal('quantityBrought') ?? 0;
            $newBrought = $orderProduct->quantityBrought ?? 0;
            $broughtDiff = $newBrought - $originalBrought;

            if ($broughtDiff !== 0) {
                if ($broughtDiff > 0) {
                    $product->decrement($stockColumn, $broughtDiff);
                } else {
                    $product->increment($stockColumn, abs($broughtDiff));
                }
            }

            $originalReturned = $orderProduct->getOriginal('quantityReturned') ?? 0;
            $newReturned = $orderProduct->quantityReturned ?? 0;
            $returnedDiff = $newReturned - $originalReturned;

            if ($returnedDiff !== 0) {
                if ($returnedDiff > 0) {
                    $product->increment($stockColumn, $returnedDiff);
                } else {
                    $product->decrement($stockColumn, abs($returnedDiff));
                }
            }
        }
    }
}
