<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class ProductReview extends Model
{
    use HasUuids;

    public $timestamps = false;

    protected $fillable = [
        'product_id', 'user_id', 'order_item_id', 'rating',
        'title', 'body', 'images_urls', 'is_verified_purchase', 'status',
    ];

    protected function casts(): array
    {
        return [
            'images_urls'         => 'array',
            'is_verified_purchase'=> 'boolean',
        ];
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
