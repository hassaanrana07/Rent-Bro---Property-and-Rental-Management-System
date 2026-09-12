<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class Sale extends Model
{
    protected $fillable = [
        'property_id',
        'manager_id',
        'original_price',
        'final_sale_price',
        'sale_date',
        'buyer_name',
        'buyer_email',
        'buyer_phone',
        'notes',
    ];

    protected $casts = [
        'original_price' => 'decimal:2',
        'final_sale_price' => 'decimal:2',
        'sale_date' => 'date',
    ];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }

    public function getFormattedOriginalPriceAttribute(): string
    {
        return 'PKR '.number_format($this->original_price);
    }

    public function getFormattedFinalSalePriceAttribute(): string
    {
        return 'PKR '.number_format($this->final_sale_price);
    }

    public function getPriceDifferenceAttribute(): float
    {
        return (float) ($this->final_sale_price - $this->original_price);
    }

    public function getFormattedPriceDifferenceAttribute(): string
    {
        $diff = $this->price_difference;
        $sign = $diff >= 0 ? '+' : '-';

        return $sign.' PKR '.number_format(abs($diff));
    }

    /**
     * Authoritative total cleared payments linked to this sale
     */
    public function getTotalPaidAttribute(): float
    {
        if ($this->relationLoaded('payments')) {
            return (float) $this->payments->where('status', 'received')->sum('amount');
        }

        return (float) $this->payments()->where('status', 'received')->sum('amount');
    }

    /**
     * Authoritative remaining outstanding balance
     */
    public function getOutstandingBalanceAttribute(): float
    {
        return max(0.0, (float) $this->final_sale_price - $this->total_paid);
    }

    public function getIsFullyPaidAttribute(): bool
    {
        return $this->outstanding_balance <= 0.0 && $this->total_paid > 0.0;
    }

    public function getPaymentProgressPercentageAttribute(): float
    {
        if ((float) $this->final_sale_price <= 0.0) {
            return 0.0;
        }

        return min(100.0, round(($this->total_paid / (float) $this->final_sale_price) * 100, 1));
    }

    public function getFormattedTotalPaidAttribute(): string
    {
        return 'PKR '.number_format($this->total_paid);
    }

    public function getFormattedOutstandingBalanceAttribute(): string
    {
        return 'PKR '.number_format($this->outstanding_balance);
    }

    public function documents(): MorphMany
    {
        return $this->morphMany(Document::class, 'documentable');
    }

    public function document(): MorphOne
    {
        return $this->morphOne(Document::class, 'documentable')->latestOfMany();
    }
}
