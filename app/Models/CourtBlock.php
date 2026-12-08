<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Database\Factories\CourtBlockFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $court_id
 * @property CarbonImmutable $block_date
 * @property string $start_time
 * @property string $end_time
 * @property string $reason
 * @property int $created_by
 * @property CarbonImmutable $created_at
 */
#[Fillable(['court_id', 'block_date', 'start_time', 'end_time', 'reason', 'created_by'])]
class CourtBlock extends Model
{
    /** @use HasFactory<CourtBlockFactory> */
    use HasFactory;

    /**
     * Closures are append-only, so the table has no update timestamp.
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
            'block_date' => 'immutable_date:Y-m-d',
            'created_at' => 'immutable_datetime',
        ];
    }

    /**
     * Get the court that is closed.
     *
     * @return BelongsTo<Court, $this>
     */
    public function court(): BelongsTo
    {
        return $this->belongsTo(Court::class);
    }

    /**
     * Get the admin who created the closure, even if their account was later deleted.
     *
     * @return BelongsTo<User, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by')->withTrashed();
    }
}
