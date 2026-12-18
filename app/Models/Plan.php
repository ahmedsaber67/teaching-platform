<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Plan extends Model
{
    use HasFactory;

    public const BILLING_MONTHLY = 'monthly';
    public const BILLING_LIFETIME = 'lifetime';

    protected $fillable = [
        'course_id',
        'name',
        'billing_type',
        'price_cents',
        'currency',
        'duration_days',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'price_cents' => 'integer',
            'duration_days' => 'integer',
            'is_active' => 'bool',
            'sort_order' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'id';
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    public function isLifetime(): bool
    {
        return $this->billing_type === self::BILLING_LIFETIME;
    }

    public function isMonthly(): bool
    {
        return $this->billing_type === self::BILLING_MONTHLY;
    }

    public function price(): float
    {
        return $this->price_cents / 100;
    }

    public function priceLabel(): string
    {
        return number_format($this->price(), 0).' ج.م';
    }

    public function billingLabel(): string
    {
        return $this->isLifetime() ? 'دفعة واحدة' : 'شهري';
    }
}
