<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class StoreKyc extends Model
{
    use HasUuids;

    public $timestamps = false;

    protected $table = 'store_kyc';

    protected $fillable = [
        'store_id', 'business_name', 'business_type', 'registration_number',
        'id_document_type', 'id_document_url', 'selfie_url',
        'bank_account_info', 'mobile_money_info', 'kyc_status',
        'reviewed_by', 'reviewed_at', 'rejection_reason', 'submitted_at',
    ];

    protected function casts(): array
    {
        return [
            'bank_account_info'   => 'array',
            'mobile_money_info'   => 'array',
            'reviewed_at'         => 'datetime',
            'submitted_at'        => 'datetime',
        ];
    }

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function isPending(): bool
    {
        return $this->kyc_status === 'pending';
    }

    public function isUnderReview(): bool
    {
        return $this->kyc_status === 'under_review';
    }

    public function isApproved(): bool
    {
        return $this->kyc_status === 'approved';
    }

    public function isRejected(): bool
    {
        return $this->kyc_status === 'rejected';
    }
}
