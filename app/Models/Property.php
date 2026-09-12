<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class Property extends Model
{
    protected $fillable = [
        'manager_id',
        'name',
        'category',
        'property_type',
        'type',
        'status',
        'floors',
        'description',
        'address',
        'city',
        'locality',
        'landmark',
        'state',
        'zip',
        'image',
        'gallery_images',
        'price',
        'rent_price',
        'area',
        'area_unit',
        'bedrooms',
        'bathrooms',
        'kitchens',
        'drawing_room',
        'dining_room',
        'garage',
        'lawn',
        'balcony',
        'servant_quarter',
    ];

    protected $casts = [
        'gallery_images' => 'array',
        'drawing_room' => 'boolean',
        'dining_room' => 'boolean',
        'garage' => 'boolean',
        'lawn' => 'boolean',
        'balcony' => 'boolean',
        'servant_quarter' => 'boolean',
        'price' => 'decimal:2',
        'rent_price' => 'decimal:2',
        'area' => 'decimal:2',
        'floors' => 'integer',
        'bedrooms' => 'integer',
        'bathrooms' => 'integer',
        'kitchens' => 'integer',
    ];

    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function units()
    {
        return $this->hasMany(Unit::class);
    }

    public function inquiries()
    {
        return $this->hasMany(Inquiry::class);
    }

    public function sales()
    {
        return $this->hasMany(Sale::class);
    }

    public function latestSale()
    {
        return $this->hasOne(Sale::class)->latestOfMany();
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    /**
     * Formatted Price in Pakistani Rupees (PKR) with context
     */
    public function getFormattedPriceAttribute(): string
    {
        if ($this->type === 'Buy' && $this->price > 0) {
            return 'PKR '.number_format($this->price);
        }

        if ($this->rent_price > 0) {
            $suffix = $this->type === 'Lease' ? '/ year' : '/ month';

            return 'PKR '.number_format($this->rent_price).' '.$suffix;
        }

        // Fallback to unit min rent if set
        $unitMin = $this->units->min('rent_amount');
        if ($unitMin) {
            return 'PKR '.number_format($unitMin).'/ month';
        }

        return 'PKR Upon Request';
    }

    /**
     * Formatted Area in Pakistani Real Estate Units (Marla, Kanal, Sq Ft)
     */
    public function getFormattedAreaAttribute(): string
    {
        if ($this->area > 0) {
            $unit = $this->area_unit ?: 'Marla';
            $calcSqft = match ($unit) {
                'Kanal' => (int) ($this->area * 2000),
                'Marla' => (int) ($this->area * 100),
                default => (int) $this->area,
            };
            if ($unit === 'Sq Ft') {
                return number_format($this->area).' sq ft';
            }

            return rtrim(rtrim(number_format($this->area, 1), '0'), '.').' '.$unit.' ('.number_format($calcSqft).' sq ft)';
        }

        $minSqft = $this->units->min('sqft');
        if ($minSqft) {
            $marla = round($minSqft / 100, 1);

            return $marla.' Marla ('.number_format($minSqft).' sq ft)';
        }

        return 'Spacious Estate';
    }

    /**
     * Storey Description based on floors
     */
    public function getStoreyDescriptionAttribute(): string
    {
        $floors = $this->floors ?: 1;

        return match ($floors) {
            1 => 'Single Storey',
            2 => 'Double Storey',
            3 => 'Triple Storey',
            default => $floors.' Storey Tower',
        };
    }

    /**
     * Array of gallery images with fallback
     */
    public function getGalleryListAttribute(): array
    {
        if (! empty($this->gallery_images) && is_array($this->gallery_images)) {
            return $this->gallery_images;
        }

        return [
            $this->image ?: asset('images/property_cliffside.png'),
            asset('images/property_oceanview.png'),
            asset('images/property_hillside.png'),
        ];
    }

    /**
     * Supporting Documents
     */
    public function documents(): MorphMany
    {
        return $this->morphMany(Document::class, 'documentable');
    }

    public function document(): MorphOne
    {
        return $this->morphOne(Document::class, 'documentable')->latestOfMany();
    }
}
