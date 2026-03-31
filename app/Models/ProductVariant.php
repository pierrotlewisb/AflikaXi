<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class ProductVariant extends Model
{
    use HasUuids;

    public $timestamps = false;

    protected $fillable = [
        'product_id', 'name', 'sku', 'price_override',
        'stock_quantity', 'attributes', 'image_url', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'attributes'     => 'array',
            'is_active'      => 'boolean',
            'price_override' => 'decimal:2',
        ];
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
