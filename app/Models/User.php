<?php

declare(strict_types=1);

namespace App\Models;

use Filament\Panel;
use Carbon\CarbonImmutable;
use Laravel\Jetstream\HasTeams;
use Laravel\Sanctum\HasApiTokens;
use Database\Factories\UserFactory;
use Laravel\Jetstream\HasProfilePhoto;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\PersonalAccessToken;
use App\Notifications\VerifyEmailOneSignal;
// use Illuminate\Database\Eloquent\Collection;
use Filament\Models\Contracts\FilamentUser;
use Illuminate\Database\Eloquent\Collection;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Notifications\DatabaseNotificationCollection;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $role
 * @property CarbonImmutable|null $email_verified_at
 * @property bool $is_approved
 * @property CarbonImmutable|null $approved_at
 * @property int|null $approved_by
 * @property string $password
 * @property string|null $remember_token
 * @property int|null $current_team_id
 * @property string|null $profile_photo_path
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 * @property string|null $deleted_at
 * @property string|null $two_factor_secret
 * @property string|null $two_factor_recovery_codes
 * @property string|null $two_factor_confirmed_at
 * @property-read Team|null $currentTeam
 * @property-read Collection<int, Program> $createdPrograms
 * @property-read Collection<int, Program> $hostedPrograms
 * @property-read Collection<int, Schedule> $createdSchedules
 * @property-read Collection<int, Message> $assignedMessages
 * @property-read Collection<int, MessageReply> $messageReplies
 * @property-read Collection<int, TrackRequest> $approvedTrackRequests
 * @property-read Collection<int, Advertisement> $createdAdvertisements
 * @property-read Collection<int, Banner> $createdBanners
 * @property-read Collection<int, SocialMediaLink> $createdSocialMediaLinks
 * @property-read DatabaseNotificationCollection<int, DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read Collection<int, OauthConnection> $oauthConnections
 * @property-read int|null $oauth_connections_count
 * @property-read Collection<int, Team> $ownedTeams
 * @property-read int|null $owned_teams_count
 * @property-read Collection<int, Team> $ownedTeamsBase
 * @property-read int|null $owned_teams_base_count
 * @property-read string $profile_photo_url
 * @property-read Membership|null $membership
 * @property-read Collection<int, Team> $teams
 * @property-read int|null $teams_count
 * @property-read Collection<int, PersonalAccessToken> $tokens
 * @property-read int|null $tokens_count
 *
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User hasExpiredGenericTrial()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User onGenericTrial()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCurrentTeamId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePmLastFour($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePmType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereProfilePhotoPath($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereTwoFactorConfirmedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereTwoFactorRecoveryCodes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereTwoFactorSecret($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUpdatedAt($value)
 *
 * @mixin \Eloquent
 */
final class User extends Authenticatable implements FilamentUser, MustVerifyEmail
{
    use HasApiTokens;

    /** @use HasFactory<UserFactory> */
    use HasFactory;

    use HasProfilePhoto;
    use HasTeams {
        ownedTeams as public ownedTeamsBase;
    }
    use Notifiable;
    use TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $guarded = [
        'id',
        'created_at',
        'updated_at',

    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * Get the team that the invitation belongs to.
     *
     * @return HasMany<Team, covariant $this>
     */
    public function ownedTeams(): HasMany
    {
        return $this->ownedTeamsBase();
    }

    /**
     * Get the Oauth Connections for the user.
     *
     * @return HasMany<OauthConnection, covariant $this>
     */
    public function oauthConnections(): HasMany
    {
        return $this->hasMany(OauthConnection::class);
    }

    /**
     * Get the programs created by the user.
     *
     * @return HasMany<Program, covariant $this>
     */
    public function createdPrograms(): HasMany
    {
        return $this->hasMany(Program::class, 'created_by');
    }

    /**
     * Get the programs where the user is a host.
     *
     * @return BelongsToMany<Program>
     */
    public function hostedPrograms(): BelongsToMany
    {
        return $this->belongsToMany(Program::class, 'program_hosts')
            ->withTimestamps();
    }

    /**
     * Get the schedules created by the user.
     *
     * @return HasMany<Schedule, covariant $this>
     */
    public function createdSchedules(): HasMany
    {
        return $this->hasMany(Schedule::class, 'created_by');
    }

    /**
     * Get the messages assigned to the user.
     *
     * @return HasMany<Message, covariant $this>
     */
    public function assignedMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'assigned_to');
    }

    /**
     * Get the message replies by the user.
     *
     * @return HasMany<MessageReply, covariant $this>
     */
    public function messageReplies(): HasMany
    {
        return $this->hasMany(MessageReply::class, 'replied_by');
    }

    /**
     * Get the track requests approved by the user.
     *
     * @return HasMany<TrackRequest, covariant $this>
     */
    public function approvedTrackRequests(): HasMany
    {
        return $this->hasMany(TrackRequest::class, 'approved_by');
    }

    /**
     * Get the advertisements created by the user.
     *
     * @return HasMany<Advertisement, covariant $this>
     */
    public function createdAdvertisements(): HasMany
    {
        return $this->hasMany(Advertisement::class, 'created_by');
    }

    /**
     * Get the banners created by the user.
     *
     * @return HasMany<Banner, covariant $this>
     */
    public function createdBanners(): HasMany
    {
        return $this->hasMany(Banner::class, 'created_by');
    }

    /**
     * Get the social media links created by the user.
     *
     * @return HasMany<SocialMediaLink, covariant $this>
     */
    public function createdSocialMediaLinks(): HasMany
    {
        return $this->hasMany(SocialMediaLink::class, 'created_by');
    }

    /**
     * Get the user who approved this user.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<User, covariant $this>
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(self::class, 'approved_by');
    }

    /**
     * Check if the user is approved.
     */
    public function isApproved(): bool
    {
        return $this->is_approved === true;
    }

    /**
     * Check if the user needs approval.
     */
    public function needsApproval(): bool
    {
        return $this->is_approved === false;
    }

    /**
     * Configure the panel access.
     */
    public function canAccessPanel(Panel $panel): bool
    {
        return true;
    }

    /**
     * Send the email verification notification.
     * Override to use OneSignal instead of default Laravel mail.
     */
    public function sendEmailVerificationNotification(): void
    {
        $this->notify(new VerifyEmailOneSignal());
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'is_approved' => 'boolean',
            'approved_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
