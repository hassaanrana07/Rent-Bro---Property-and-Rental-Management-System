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

    public function documents(): MorphMany
    {
        return $this->morphMany(Document::class, 'documentable');
    }

    public function document(): MorphOne
    {
        return $this->morphOne(Document::class, 'documentable')->latestOfMany();
    }
}
