<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use RuntimeException;
use App\Models\Program;
use App\Models\Schedule;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;

final class ScheduleSeeder extends Seeder
{
    /**
     * Seed weekly Gambian airtime for the programmes created by ProgramSeeder.
     */
    public function run(): void
    {
        $admin = User::query()->where('email', 'test@example.com')->first()
            ?? User::query()->where('role', 'super_admin')->first();

        if ($admin === null) {
            throw new RuntimeException('Seed a super admin before seeding schedules.');
        }

        $anchor = CarbonImmutable::now('Africa/Banjul')->startOfYear()->startOfWeek(CarbonImmutable::MONDAY);
        $recurringUntil = CarbonImmutable::now('Africa/Banjul')->addYear()->endOfDay();
        $slots = $this->slots();

        $programIds = Program::query()
            ->whereIn('name', collect($slots)->pluck('program')->unique())
            ->pluck('id');

        Schedule::withTrashed()->whereIn('program_id', $programIds)->forceDelete();

        foreach ($slots as $slot) {
            $program = Program::query()->where('name', $slot['program'])->first();

            if ($program === null) {
                throw new RuntimeException("Program [{$slot['program']}] is missing. Run ProgramSeeder first.");
            }

            [$start, $end] = $this->window($anchor, $slot['start'], $slot['end']);

            Schedule::query()->create([
                'program_id' => $program->id,
                'start_time' => $start,
                'end_time' => $end,
                'timezone' => 'Africa/Banjul',
                'days_of_week' => $slot['days'],
                'is_recurring' => true,
                'recurrence_pattern' => $slot['pattern'],
                'recurring_end_date' => $recurringUntil,
                'status' => 'scheduled',
                'notes' => $slot['notes'],
                'created_by' => $admin->id,
                'updated_by' => $admin->id,
            ]);
        }
    }

    /**
     * @return array{0: CarbonImmutable, 1: CarbonImmutable}
     */
    private function window(CarbonImmutable $weekStart, string $start, string $end): array
    {
        [$startHour, $startMinute] = array_map(intval(...), explode(':', $start));
        [$endHour, $endMinute] = array_map(intval(...), explode(':', $end));

        $startAt = $weekStart->setTime($startHour, $startMinute);
        $endAt = $weekStart->setTime($endHour, $endMinute);

        if ($endAt->lessThanOrEqualTo($startAt)) {
            $endAt = $endAt->addDay();
        }

        return [$startAt, $endAt];
    }

    /**
     * @return list<array{program: string, start: string, end: string, pattern: string, days: list<string>|null, notes: string}>
     */
    private function slots(): array
    {
        $weekdays = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday'];
        $mondayToThursday = ['monday', 'tuesday', 'wednesday', 'thursday'];
        $mondayToSaturday = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'];
        $allWeek = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];

        return [
            [
                'program' => 'Dawn Playlist',
                'start' => '00:00',
                'end' => '06:00',
                'pattern' => 'daily',
                'days' => null,
                'notes' => 'Automated bed from midnight. Hands over to Suba Kaira at 06:00.',
            ],
            [
                'program' => 'Suba Kaira',
                'start' => '06:00',
                'end' => '09:00',
                'pattern' => 'weekly',
                'days' => $allWeek,
                'notes' => 'Breakfast show. News on the hour.',
            ],
            [
                'program' => 'Mandinka Kibaaro',
                'start' => '09:00',
                'end' => '10:00',
                'pattern' => 'weekly',
                'days' => $mondayToSaturday,
                'notes' => 'Broadcast in Mandinka.',
            ],
            [
                'program' => 'Wolof Waxtaan',
                'start' => '10:00',
                'end' => '12:00',
                'pattern' => 'weekly',
                'days' => $mondayToSaturday,
                'notes' => 'Phone-in. Lines open from Greater Banjul.',
            ],
            [
                'program' => 'HillTop News',
                'start' => '12:00',
                'end' => '13:00',
                'pattern' => 'weekly',
                'days' => $mondayToSaturday,
                'notes' => 'English bulletin.',
            ],
            [
                'program' => 'Kombo Request',
                'start' => '13:00',
                'end' => '15:00',
                'pattern' => 'weekly',
                'days' => $weekdays,
                'notes' => 'Weekday dedications and song requests.',
            ],
            [
                'program' => 'Fula Hour',
                'start' => '15:00',
                'end' => '17:00',
                'pattern' => 'weekly',
                'days' => $weekdays,
                'notes' => 'Broadcast in Pulaar.',
            ],
            [
                'program' => 'Banjul Drive',
                'start' => '17:00',
                'end' => '19:00',
                'pattern' => 'weekly',
                'days' => $weekdays,
                'notes' => 'Traffic from Kairaba Avenue and the coastal road.',
            ],
            [
                'program' => 'After Dark',
                'start' => '19:00',
                'end' => '00:00',
                'pattern' => 'weekly',
                'days' => $mondayToThursday,
                'notes' => 'Music through to midnight.',
            ],
            [
                'program' => 'Juma Hour',
                'start' => '19:00',
                'end' => '21:00',
                'pattern' => 'weekly',
                'days' => ['friday'],
                'notes' => 'Friday reflection after the evening rush.',
            ],
            [
                'program' => 'After Dark',
                'start' => '21:00',
                'end' => '00:00',
                'pattern' => 'weekly',
                'days' => ['friday'],
                'notes' => 'Follows Juma Hour through to midnight.',
            ],
            [
                'program' => 'Kombo Request',
                'start' => '13:00',
                'end' => '16:00',
                'pattern' => 'weekly',
                'days' => ['saturday', 'sunday'],
                'notes' => 'Weekend requests.',
            ],
            [
                'program' => 'Sunu Football',
                'start' => '16:00',
                'end' => '20:00',
                'pattern' => 'weekly',
                'days' => ['saturday'],
                'notes' => 'GFF fixtures, the Scorpions, and post-match calls.',
            ],
            [
                'program' => 'Kora Nights',
                'start' => '20:00',
                'end' => '00:00',
                'pattern' => 'weekly',
                'days' => ['saturday'],
                'notes' => 'Pre-recorded. No live callers.',
            ],
            [
                'program' => 'Ndaje Sunday',
                'start' => '09:00',
                'end' => '13:00',
                'pattern' => 'weekly',
                'days' => ['sunday'],
                'notes' => 'Community notices and interviews.',
            ],
            [
                'program' => 'Kora Nights',
                'start' => '16:00',
                'end' => '00:00',
                'pattern' => 'weekly',
                'days' => ['sunday'],
                'notes' => 'Sunday kora set from late afternoon through midnight.',
            ],
        ];
    }
}
