<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Membership extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'price_monthly',
        'price_yearly',
        'perks',
        'badge_color',
        'is_featured',
    ];

    protected $casts = [
        'perks' => 'array',
        'price_monthly' => 'decimal:2',
        'price_yearly' => 'decimal:2',
        'is_featured' => 'boolean',
    ];

    public function transactions()
    {
        return $this->hasMany(PaymentTransaction::class);
    }
}
