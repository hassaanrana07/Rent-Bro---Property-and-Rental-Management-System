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
        'type',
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

    /**
     * Canonical status normalization (enforce lowercase: received, pending, failed, cancelled)
     */
    public function setStatusAttribute($value): void
    {
        $normalized = strtolower(trim((string) $value));
        if ($normalized === 'paid') {
            $normalized = 'received';
        }
        $this->attributes['status'] = $normalized;
    }

    /**
     * Canonical type normalization (sale, rent, lease, token, security_deposit, other)
     */
    public function setTypeAttribute($value): void
    {
        $this->attributes['type'] = strtolower(trim((string) $value)) ?: 'other';
    }

    public function scopeReceived($query)
    {
        return $query->where('status', 'received');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeOfType($query, string $type)
    {
        return $query->where('type', strtolower($type));
    }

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

    public function getFormattedTypeAttribute(): string
    {
        return match ($this->type) {
            'sale' => 'Property Sale',
            'rent' => 'Rental Inflow',
            'lease' => 'Lease Contract',
            'token' => 'Token Deposit (Biyana)',
            'security_deposit' => 'Security Deposit',
            default => 'Payment Voucher',
        };
    }
}
