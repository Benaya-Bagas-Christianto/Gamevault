<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    public const PAYMENT_EXPIRY_HOURS = 24;

    protected $fillable = [
        'user_id',
        'order_id',
        'status',
        'total_amount',
        'payment_type',
        'payment_token',
        'paid_at',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function details()
    {
        return $this->hasMany(TransactionDetail::class);
    }

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    public function expiresAt(): ?\Illuminate\Support\Carbon
    {
        return $this->created_at ? $this->created_at->copy()->addHours(self::PAYMENT_EXPIRY_HOURS) : null;
    }

    public function isExpired(): bool
    {
        if ($this->status === 'expired') {
            return true;
        }

        if ($this->status === 'pending' && $this->created_at) {
            return $this->created_at->copy()->addHours(self::PAYMENT_EXPIRY_HOURS)->isPast();
        }

        return false;
    }

    /**
     * Mark all unpaid pending transactions older than 24 hours as expired.
     */
    public static function expireStalePending(): int
    {
        return static::where('status', 'pending')
            ->where('created_at', '<=', now()->subHours(self::PAYMENT_EXPIRY_HOURS))
            ->update(['status' => 'expired']);
    }

    public function getSnapUrlAttribute()
    {
        if (!$this->payment_token) return null;
        
        $isProduction = config('services.midtrans.is_production', false);
        $baseUrl = $isProduction 
            ? 'https://app.midtrans.com/snap/v2/vtweb/' 
            : 'https://app.sandbox.midtrans.com/snap/v2/vtweb/';
            
        return $baseUrl . $this->payment_token;
    }
}
