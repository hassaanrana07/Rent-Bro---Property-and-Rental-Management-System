<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    protected $fillable = [
        'manager_id',
        'name',
        'category',
        'type',
        'floors',
        'description',
        'address',
        'city',
        'state',
        'zip',
        'image'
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
}
