<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClassSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'program_id',
        'day_of_week',
        'start_time',
        'end_time',
        'coach_name',
        'location',
        'intensity',
        'capacity',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    public function transactions()
    {
        return $this->hasMany(PaymentTransaction::class, 'schedule_id');
    }
}
