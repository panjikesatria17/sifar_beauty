<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MemberEnrollment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'membership_id',
        'start_date',
        'end_date',
        'status',
        'price_paid',
        'notes',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'price_paid' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function membership(): BelongsTo
    {
        return $this->belongsTo(Membership::class);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(MemberSchedule::class, 'user_id', 'user_id');
    }

    public function isExpired(): bool
    {
        return $this->end_date->isPast();
    }

    public function daysUntilExpired(): int
    {
        return now()->diffInDays($this->end_date, false);
    }

    public function expiringsoon(): bool
    {
        return $this->daysUntilExpired() <= 7 && !$this->isExpired();
    }
}
