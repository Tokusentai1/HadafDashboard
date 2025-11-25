<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'schemeNumber',
        'orderDate',
        'isFinished',
        'finishedDate',
        'notification_number',
        'material_reservation_number',
        'region',
        'supplier_id',
        'supervisor_id',
        'notes',
    ];

    protected $hidden = [
        'id',
    ];

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class)->using(OrderProduct::class)->withPivot(['quantityOrdered', 'quantityBrought', 'quantityReturned', 'difference']);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function supervisor()
    {
        return $this->belongsTo(Supervisor::class);
    }
}
