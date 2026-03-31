<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasUuids;

    const UPDATED_AT = null;

    protected $fillable = [
        'order_id', 'store_id', 'product_id', 'variant_id',
        'product_name_snapshot', 'quantity', 'unit_price', 'subtotal',
        'commission_amount', 'status',
    ];

    protected function casts(): array
    {
        return [
            'unit_price'        => 'decimal:2',
            'subtotal'          => 'decimal:2',
            'commission_amount' => 'decimal:2',
        ];
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function store()
    {
        return $this->belongsTo(Store::class);
    }
}
