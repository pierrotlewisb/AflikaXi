<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    use HasUuids;

    public $timestamps = false;

    protected $fillable = [
        'product_id', 'url', 'url_webp', 'alt_text', 'position', 'is_cover',
    ];

    protected function casts(): array
    {
        return ['is_cover' => 'boolean'];
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
