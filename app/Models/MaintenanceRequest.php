<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaintenanceRequest extends Model
{
    protected $fillable = [
        'unit_id',
        'tenant_id',
        'title',
        'description',
        'priority',
        'status',
        'cost',
    ];

    protected $casts = [
        'cost' => 'decimal:2',
    ];

    public function getFormattedCostAttribute(): string
    {
        return 'PKR '.number_format($this->cost);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
}
