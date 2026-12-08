<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Database\Factories\AdminAuditLogFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $admin_id
 * @property string $action
 * @property string $target_type
 * @property int $target_id
 * @property string|null $reason
 * @property array<string, mixed> $metadata
 * @property CarbonImmutable $created_at
 */
#[Fillable(['admin_id', 'action', 'target_type', 'target_id', 'reason', 'metadata'])]
class AdminAuditLog extends Model
{
    /** @use HasFactory<AdminAuditLogFactory> */
    use HasFactory;

    /**
     * The audit trail is append-only, so the table has no update timestamp.
     *
     * @var string|null
     */
    public const UPDATED_AT = null;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'target_id' => 'integer',
            'metadata' => 'array',
            'created_at' => 'immutable_datetime',
        ];
    }

    /**
     * Get the admin who performed the action, even if their account was later deleted.
     *
     * @return BelongsTo<User, $this>
     */
    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id')->withTrashed();
    }
}
