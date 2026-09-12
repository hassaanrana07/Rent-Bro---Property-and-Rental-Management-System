<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'sale_id',
        'property_id',
        'received_by',
        'payer_name',
        'lease_id',
        'amount',
        'payment_date',
        'method',
        'status',
        'transaction_id',
        'notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'payment_date' => 'date',
    ];

    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    public function lease()
    {
        return $this->belongsTo(Lease::class);
    }

    public function getFormattedAmountAttribute(): string
    {
        return 'PKR '.number_format($this->amount);
    }
}
