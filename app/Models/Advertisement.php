<?php

declare(strict_types=1);

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * @property int $id
 * @property string $title
 * @property string|null $description
 * @property string $type
 * @property array|null $media_files
 * @property string|null $target_url
 * @property string $status
 * @property CarbonImmutable|null $start_date
 * @property CarbonImmutable|null $end_date
 * @property string $priority
 * @property int $impressions
 * @property int $clicks
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 * @property CarbonImmutable|null $deleted_at
 * @property-read User $creator
 * @property-read User|null $updater
 * @property-read Collection<int, Program> $programs
 *
 * @mixin \Eloquent
 */
final class Advertisement extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'type',
        'media_files',
        'target_url',
        'status',
        'start_date',
        'end_date',
        'priority',
        'impressions',
        'clicks',
        'created_by',
        'updated_by',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function programs(): BelongsToMany
    {
        return $this->belongsToMany(Program::class, 'program_advertisement')
            ->withTimestamps();
    }

    protected function casts(): array
    {
        return [
            'media_files' => 'array',
            'start_date' => 'datetime',
            'end_date' => 'datetime',
            'impressions' => 'integer',
            'clicks' => 'integer',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }
}
