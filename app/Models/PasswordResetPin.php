<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class PasswordResetPin extends Model
{
    protected $fillable = ['email', 'pin', 'user_type', 'expires_at'];

    public $timestamps = false;

    protected $casts = [
        'expires_at' => 'datetime',
        'created_at' => 'datetime',
    ];

    /**
     * Check if the PIN is expired
     */
    public function isExpired(): bool
    {
        return Carbon::now()->isAfter($this->expires_at);
    }

    /**
     * Check if the PIN is valid
     */
    public function isValid(string $pin): bool
    {
        return ! $this->isExpired() && $this->pin === $pin;
    }
}
