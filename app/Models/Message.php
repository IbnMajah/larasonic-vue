<?php

declare(strict_types=1);

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @property int $id
 * @property int $program_id
 * @property string|null $sender_name
 * @property string|null $sender_email
 * @property string|null $sender_phone
 * @property string|null $subject
 * @property string $content
 * @property string $type
 * @property string $status
 * @property string $priority
 * @property int|null $assigned_to
 * @property CarbonImmutable|null $expires_at
 * @property string|null $device_id
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 * @property CarbonImmutable|null $deleted_at
 * @property-read Program $program
 * @property-read User|null $assignedUser
 * @property-read Collection<int, MessageReply> $replies
 *
 * @mixin \Eloquent
 */
final class Message extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'program_id',
        'sender_name',
        'sender_email',
        'sender_phone',
        'subject',
        'content',
        'type',
        'status',
        'priority',
        'assigned_to',
        'expires_at',
        'device_id',
    ];

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function assignedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(MessageReply::class);
    }

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }
}
