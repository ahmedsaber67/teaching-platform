<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_STUDENT = 'student';
    public const ROLE_ADMIN = 'admin';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    /**
     * The subscriptions that currently grant access.
     */
    public function activeSubscriptions(): HasMany
    {
        return $this->subscriptions()
            ->where('status', Subscription::STATUS_ACTIVE)
            ->where(function ($query) {
                $query->whereNull('ends_at')->orWhere('ends_at', '>', now());
            });
    }

    /**
     * Access is granted by an active subscription record, never by a payment
     * on its own. Admins can open everything.
     */
    public function hasAccessTo(Course $course): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        return $this->activeSubscriptions()
            ->where('course_id', $course->id)
            ->exists();
    }

    public function subscriptionFor(Course $course): ?Subscription
    {
        return $this->subscriptions()
            ->with('plan')
            ->where('course_id', $course->id)
            ->latest()
            ->first();
    }
}
