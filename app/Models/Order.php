<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasUuids;

    const UPDATED_AT = null;

    protected $fillable = [
        'order_number', 'buyer_id', 'shipping_address_id', 'coupon_id',
        'status', 'subtotal', 'shipping_cost', 'discount_amount', 'tax_amount',
        'total', 'currency', 'notes', 'placed_at', 'confirmed_at', 'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'placed_at'    => 'datetime',
            'confirmed_at' => 'datetime',
            'cancelled_at' => 'datetime',
            'subtotal'     => 'decimal:2',
            'total'        => 'decimal:2',
        ];
    }

    public function buyer()
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
