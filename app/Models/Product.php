<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'code',
        'name',
        'quantity',
        'column',
        'row',
        'unit',
        'unit_value',
    ];

    protected $hidden = [
        'id',
    ];

    public function orders(): BelongsToMany
    {
        return $this->belongsToMany(Order::class)->using(OrderProduct::class)->withPivot(['quantityOrdered', 'quantityBrought', 'quantityReturned', 'difference']);
    }
}
