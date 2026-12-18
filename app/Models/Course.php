<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    use HasFactory;

    public const TRACKS = [
        'baccalaureate' => 'بكالوريا',
        'igcse' => 'IGCSE',
        'school' => 'مدرسي',
    ];

    public const STATUS_AVAILABLE = 'available';
    public const STATUS_COMING_SOON = 'coming-soon';

    protected $fillable = [
        'title',
        'slug',
        'track',
        'level',
        'code',
        'summary',
        'description',
        'objectives',
        'session_minutes',
        'session_count',
        'status',
        'is_published',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'objectives' => 'array',
            'is_published' => 'bool',
            'session_minutes' => 'integer',
            'session_count' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class)->orderBy('sort_order');
    }

    public function materials(): HasMany
    {
        return $this->hasMany(Material::class)->orderBy('sort_order');
    }

    public function plans(): HasMany
    {
        return $this->hasMany(Plan::class)->orderBy('sort_order');
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeTrack($query, ?string $track)
    {
        return $track ? $query->where('track', $track) : $query;
    }

    public function isAvailable(): bool
    {
        return $this->status === self::STATUS_AVAILABLE;
    }

    public function trackLabel(): string
    {
        return self::TRACKS[$this->track] ?? $this->track;
    }

    /**
     * Cheapest active plan, in piastres, or null when the course has no price yet.
     */
    public function cheapestPlan(): ?Plan
    {
        return $this->plans->where('is_active', true)->sortBy('price_cents')->first();
    }

    public function monthlyPlan(): ?Plan
    {
        return $this->plans->firstWhere('billing_type', Plan::BILLING_MONTHLY);
    }

    public function lifetimePlan(): ?Plan
    {
        return $this->plans->firstWhere('billing_type', Plan::BILLING_LIFETIME);
    }
}
