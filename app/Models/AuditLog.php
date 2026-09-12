<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $fillable = [
        'action',
        'entity_type',
        'entity_id',
        'description',
        'admin_id',
        'admin_name',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Permanent audit log guard: prevent deletion from dashboard or ordinary processes.
     */
    protected static function booted(): void
    {
        static::deleting(function ($log) {
            throw new \RuntimeException('Audit logs are permanent and immutable system records and cannot be deleted.');
        });
    }

    /**
     * Record a system audit activity.
     */
    public static function record(
        string $action,
        string $description,
        ?string $entityType = null,
        ?int $entityId = null,
        ?array $oldValues = null,
        ?array $newValues = null
    ): self {
        $admin = auth('admin')->user();

        return self::create([
            'action' => $action,
            'description' => $description,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'admin_id' => $admin?->id,
            'admin_name' => $admin?->name ?? 'System',
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => request()->ip(),
            'user_agent' => substr((string) request()->userAgent(), 0, 500),
        ]);
    }
}
