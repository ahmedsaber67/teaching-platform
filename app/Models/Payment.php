<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';
    public const STATUS_PAID = 'paid';
    public const STATUS_FAILED = 'failed';
    public const STATUS_REFUNDED = 'refunded';

    public const GATEWAY_MANUAL = 'manual';
    public const GATEWAY_PAYMOB = 'paymob';
    public const GATEWAY_FAWRY = 'fawry';

    protected $fillable = [
        'user_id',
        'subscription_id',
        'plan_id',
        'coupon_id',
        'gateway',
        'reference',
        'amount_cents',
        'currency',
        'status',
        'payload',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'amount_cents' => 'integer',
            'payload' => 'array',
            'paid_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    public function subscription(): BelongsTo
    {
        return $this->belongsTo(Subscription::class);
    }

    public function coupon(): BelongsTo
    {
        return $this->belongsTo(Coupon::class);
    }

    public function amount(): float
    {
        return $this->amount_cents / 100;
    }

    public function amountLabel(): string
    {
        return number_format($this->amount(), 2).' '.$this->currency;
    }

    public function isPaid(): bool
    {
        return $this->status === self::STATUS_PAID;
    }
}
