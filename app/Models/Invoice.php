<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'payment_transaction_id',
        'invoice_number',
        'due_date',
        'issued_at',
        'subtotal',
        'tax_amount',
        'total',
        'notes',
        'status_id',
    ];

    protected $casts = [
        'due_date' => 'date',
        'issued_at' => 'datetime',
        'subtotal' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public function transaction()
    {
        return $this->belongsTo(PaymentTransaction::class, 'payment_transaction_id');
    }

    public function status()
    {
        return $this->belongsTo(PaymentStatus::class, 'status_id');
    }
}
