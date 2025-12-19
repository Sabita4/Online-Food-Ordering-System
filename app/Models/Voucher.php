<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Voucher extends Model
{
    protected $fillable = [
        'user_id',
        'code',
        'discount_type', // e.g., 'percentage' or 'fixed'
        'discount_value',
        'valid_from',
        'valid_until',
        'used',
        'used_at',
    ];

    protected $casts = [
        'valid_from' => 'datetime',
        'valid_until' => 'datetime',
        'used_at' => 'datetime',
        'used' => 'boolean',
    ];

    // Relationship to User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // // Scope for active (valid and unused) vouchers
    // public function scopeActive($query)
    // {
    //     return $query->where('used', false)
    //         ->where(function ($q) {
    //             $q->whereNull('valid_from')
    //                 ->orWhere('valid_from', '<=', now());
    //         })
    //         ->where(function ($q) {
    //             $q->whereNull('valid_until')
    //                 ->orWhere('valid_until', '>=', now());
    //         });
    // }

    // // Helper to format discount
    // public function getFormattedDiscountAttribute()
    // {
    //     $type = $this->discount_type;
    //     $value = $this->discount_value;

    //     if ($type === 'percentage') {
    //         return $value . '% off';
    //     } elseif ($type === 'fixed') {
    //         return '$' . number_format($value, 2) . ' off';
    //     }

    //     return $value; // Fallback
    // }
}
