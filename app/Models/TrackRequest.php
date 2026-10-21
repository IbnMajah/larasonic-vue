<?php

declare(strict_types=1);

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @property int $id
 * @property int $program_id
 * @property string $track_title
 * @property string $artist
 * @property string|null $requester_name
 * @property string|null $requester_email
 * @property string $device_id
 * @property string $status
 * @property string $priority
 * @property CarbonImmutable $requested_at
 * @property int|null $approved_by
 * @property CarbonImmutable|null $approved_at
 * @property CarbonImmutable|null $played_at
 * @property string|null $notes
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 * @property CarbonImmutable|null $deleted_at
 * @property-read Program $program
 * @property-read User|null $approver
 *
 * @mixin \Eloquent
 */
final class TrackRequest extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'program_id',
        'track_title',
        'artist',
        'requester_name',
        'requester_email',
        'device_id',
        'status',
        'priority',
        'requested_at',
        'approved_by',
        'approved_at',
        'played_at',
        'notes',
    ];

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Check if the track request has expired (older than 2 hours)
     */
    public function isExpired(): bool
    {
        return $this->requested_at->lt(now()->subHours(2));
    }

    /**
     * Get the remaining time until expiration in minutes
     */
    public function getRemainingMinutes(): int
    {
        $expiresAt = $this->requested_at->addHours(2);
        $remaining = now()->diffInMinutes($expiresAt, false);

        return max(0, $remaining);
    }

    protected function casts(): array
    {
        return [
            'requested_at' => 'datetime',
            'approved_at' => 'datetime',
            'played_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }
}
