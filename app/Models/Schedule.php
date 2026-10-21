<?php

declare(strict_types=1);

namespace App\Models;

use DateTimeZone;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @property int $id
 * @property int $program_id
 * @property CarbonImmutable $start_time
 * @property CarbonImmutable $end_time
 * @property string $timezone
 * @property array|null $days_of_week
 * @property bool $is_recurring
 * @property string|null $recurrence_pattern
 * @property CarbonImmutable|null $recurring_end_date
 * @property string $status
 * @property string|null $notes
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 * @property CarbonImmutable|null $deleted_at
 * @property-read Program $program
 * @property-read User $creator
 * @property-read User|null $updater
 *
 * @mixin \Eloquent
 */
final class Schedule extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'program_id',
        'start_time',
        'end_time',
        'timezone',
        'days_of_week',
        'is_recurring',
        'recurrence_pattern',
        'recurring_end_date',
        'status',
        'notes',
        'created_by',
        'updated_by',
    ];

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * A show is on air when the station clock falls inside its window.
     * Recurring rows stay "scheduled"; the clock decides what is live.
     */
    public function isCurrentlyAiring(?CarbonImmutable $moment = null): bool
    {
        return $this->currentOccurrenceStart($moment) !== null;
    }

    public function currentOccurrenceStart(?CarbonImmutable $moment = null): ?CarbonImmutable
    {
        if (! in_array($this->status, ['scheduled', 'on-air'], true)) {
            return null;
        }

        $timezoneName = $this->timezone !== '' ? $this->timezone : 'UTC';
        if (! in_array($timezoneName, timezone_identifiers_list(), true)) {
            return null;
        }

        $timezone = new DateTimeZone($timezoneName);
        $now = ($moment ?? CarbonImmutable::now())->timezone($timezone);
        $start = CarbonImmutable::parse($this->start_time->format('Y-m-d H:i:s'), $timezone);
        $end = CarbonImmutable::parse($this->end_time->format('Y-m-d H:i:s'), $timezone);

        if (! $this->is_recurring) {
            if ($now->greaterThanOrEqualTo($start) && $now->lessThan($end)) {
                return $start;
            }

            return null;
        }

        if ($now->lessThan($start->startOfDay())) {
            return null;
        }

        if ($this->recurring_end_date !== null) {
            $until = CarbonImmutable::parse($this->recurring_end_date->format('Y-m-d H:i:s'), $timezone);
            if ($now->greaterThan($until)) {
                return null;
            }
        }

        $startTod = $start->format('H:i:s');
        $endTod = $end->format('H:i:s');
        $nowTod = $now->format('H:i:s');
        $spansMidnight = $end->toDateString() !== $start->toDateString() || $endTod <= $startTod;

        if ($nowTod >= $startTod && ($spansMidnight || $nowTod < $endTod) && $this->occursOn($now)) {
            return $now->setTimeFromTimeString($startTod);
        }

        $continuesPastMidnight = $spansMidnight && $endTod !== '00:00:00' && $nowTod < $endTod;
        if ($continuesPastMidnight) {
            $yesterday = $now->subDay();
            $occurrenceStart = $yesterday->setTimeFromTimeString($startTod);
            if ($occurrenceStart->greaterThanOrEqualTo($start) && $this->occursOn($yesterday)) {
                return $occurrenceStart;
            }
        }

        return null;
    }

    protected function casts(): array
    {
        return [
            'start_time' => 'datetime',
            'end_time' => 'datetime',
            'days_of_week' => 'array',
            'is_recurring' => 'boolean',
            'recurring_end_date' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    private function occursOn(CarbonImmutable $day): bool
    {
        if ($this->recurrence_pattern === 'daily') {
            return true;
        }

        if ($this->recurrence_pattern !== 'weekly') {
            return false;
        }

        $days = array_map(strtolower(...), $this->days_of_week ?? []);

        return in_array(mb_strtolower($day->englishDayOfWeek), $days, true);
    }
}
