<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasUuids, SoftDeletes;

    protected $fillable = [
        'store_id', 'category_id', 'name', 'slug', 'description', 'description_html',
        'base_price', 'sale_price', 'currency', 'stock_quantity', 'low_stock_threshold',
        'sku', 'weight_grams', 'dimensions_cm', 'is_handmade', 'origin_country',
        'status', 'rating_avg', 'rating_count', 'view_count', 'tags', 'metadata',
    ];

    protected function casts(): array
    {
        return [
            'dimensions_cm' => 'array',
            'tags'          => 'array',
            'metadata'      => 'array',
            'is_handmade'   => 'boolean',
            'base_price'    => 'decimal:2',
            'sale_price'    => 'decimal:2',
        ];
    }

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class)->orderBy('position');
    }

    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function reviews()
    {
        return $this->hasMany(ProductReview::class);
    }

    public function coverImage()
    {
        return $this->hasOne(ProductImage::class)->where('is_cover', true);
    }
}
