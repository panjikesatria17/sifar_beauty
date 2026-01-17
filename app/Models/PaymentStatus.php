<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentStatus extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'label',
        'description',
    ];

    public function transactions()
    {
        return $this->hasMany(PaymentTransaction::class, 'status_id');
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class, 'status_id');
    }
}
