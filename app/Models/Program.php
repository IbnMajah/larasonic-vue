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
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * @property int $id
 * @property string $name
 * @property string|null $description
 * @property string|null $image
 * @property string $type
 * @property string $status
 * @property int $created_by
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 * @property CarbonImmutable|null $deleted_at
 * @property-read User $creator
 * @property-read Collection<int, User> $hosts
 * @property-read Collection<int, Schedule> $schedules
 * @property-read Collection<int, SocialMediaLink> $socialMediaLinks
 * @property-read Collection<int, Message> $messages
 * @property-read Collection<int, TrackRequest> $trackRequests
 * @property-read Collection<int, ProgramFavorite> $favorites
 * @property-read Collection<int, Advertisement> $advertisements
 * @property-read Collection<int, Banner> $banners
 *
 * @mixin \Eloquent
 */
final class Program extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'image',
        'type',
        'status',
        'created_by',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function hosts(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'program_hosts')
            ->withTimestamps();
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    public function socialMediaLinks(): HasMany
    {
        return $this->hasMany(SocialMediaLink::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    public function trackRequests(): HasMany
    {
        return $this->hasMany(TrackRequest::class);
    }

    public function favorites(): HasMany
    {
        return $this->hasMany(ProgramFavorite::class);
    }

    public function advertisements(): BelongsToMany
    {
        return $this->belongsToMany(Advertisement::class, 'program_advertisement')
            ->withTimestamps();
    }

    public function banners(): BelongsToMany
    {
        return $this->belongsToMany(Banner::class, 'program_banner')
            ->withTimestamps();
    }

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }
}
