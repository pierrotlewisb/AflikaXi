<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Store extends Model
{
    use HasUuids;

    protected $fillable = [
        'owner_id', 'name', 'slug', 'description', 'logo_url', 'banner_url',
        'status', 'country_code', 'city', 'phone_contact', 'email_contact',
        'whatsapp_number', 'rating_avg', 'rating_count', 'total_sales', 'commission_rate',
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function kyc()
    {
        return $this->hasOne(StoreKyc::class);
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isSuspended(): bool
    {
        return $this->status === 'suspended';
    }

    public function hasApprovedKyc(): bool
    {
        return $this->kyc && $this->kyc->isApproved();
    }
}
