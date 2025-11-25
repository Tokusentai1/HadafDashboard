<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class OrderProduct extends Pivot
{
    protected $table = 'order_product';

    public $timestamps = null;

    protected $fillable = [
        'order_id',
        'product_id',
        'quantityOrdered',
        'quantityBrought',
        'quantityReturned',
        'difference',
    ];
}
