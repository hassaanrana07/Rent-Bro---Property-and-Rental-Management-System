<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ContentSection extends Model
{
    protected $fillable = ['page', 'section_key', 'title', 'subtitle', 'order', 'is_visible'];

    public function blocks(): HasMany
    {
        return $this->hasMany(ContentBlock::class)->where('is_visible', true)->orderBy('order');
    }

    public function allBlocks(): HasMany
    {
        return $this->hasMany(ContentBlock::class)->orderBy('order');
    }
}
