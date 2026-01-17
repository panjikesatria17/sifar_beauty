<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference',
        'amount',
        'currency',
        'status_id',
        'membership_id',
        'program_id',
        'schedule_id',
        'provider',
        'metadata',
        'paid_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'metadata' => 'array',
        'paid_at' => 'datetime',
    ];

    public function status()
    {
        return $this->belongsTo(PaymentStatus::class, 'status_id');
    }

    public function membership()
    {
        return $this->belongsTo(Membership::class);
    }

    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    public function schedule()
    {
        return $this->belongsTo(ClassSchedule::class, 'schedule_id');
    }

    public function invoice()
    {
        return $this->hasOne(Invoice::class);
    }
}
