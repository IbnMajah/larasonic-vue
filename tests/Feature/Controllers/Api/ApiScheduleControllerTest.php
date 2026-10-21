<?php

declare(strict_types=1);

use App\Models\User;
use App\Models\Program;
use App\Models\Schedule;
use Carbon\CarbonImmutable;

afterEach(function (): void {
    CarbonImmutable::setTestNow();
});

test('current schedule is the recurring show on the station clock', function (): void {
    CarbonImmutable::setTestNow(CarbonImmutable::parse('2026-10-21 14:30:00', 'Africa/Banjul'));

    $weekday = makeSchedule(
        name: 'Afternoon Show',
        start: '2025-12-29 13:00:00',
        end: '2025-12-29 15:00:00',
        days: ['monday', 'tuesday', 'wednesday', 'thursday', 'friday'],
    );
    makeSchedule(
        name: 'Morning Show',
        start: '2025-12-29 09:00:00',
        end: '2025-12-29 10:00:00',
        days: ['monday', 'tuesday', 'wednesday', 'thursday', 'friday'],
    );
    makeSchedule(
        name: 'Weekend Show',
        start: '2025-12-29 13:00:00',
        end: '2025-12-29 16:00:00',
        days: ['saturday', 'sunday'],
    );

    $this->getJson('/api/schedules/current')
        ->assertOk()
        ->assertJsonPath('data.id', $weekday->id)
        ->assertJsonPath('data.program.name', 'Afternoon Show')
        ->assertJsonPath('data.status', 'scheduled');
});

test('saturday afternoon uses the weekend window', function (): void {
    CarbonImmutable::setTestNow(CarbonImmutable::parse('2026-10-24 14:30:00', 'Africa/Banjul'));

    makeSchedule(
        name: 'Afternoon Show',
        start: '2025-12-29 13:00:00',
        end: '2025-12-29 15:00:00',
        days: ['monday', 'tuesday', 'wednesday', 'thursday', 'friday'],
    );
    $weekend = makeSchedule(
        name: 'Weekend Show',
        start: '2025-12-29 13:00:00',
        end: '2025-12-29 16:00:00',
        days: ['saturday', 'sunday'],
    );

    $this->getJson('/api/schedules/current')
        ->assertOk()
        ->assertJsonPath('data.id', $weekend->id);
});

test('a show that crosses midnight stays on air after midnight', function (): void {
    CarbonImmutable::setTestNow(CarbonImmutable::parse('2026-10-20 01:15:00', 'Africa/Banjul'));

    $overnight = makeSchedule(
        name: 'Late Show',
        start: '2025-12-29 22:00:00',
        end: '2025-12-30 02:00:00',
        days: ['monday'],
    );

    expect($overnight->isCurrentlyAiring())->toBeTrue();

    $this->getJson('/api/schedules/current')
        ->assertOk()
        ->assertJsonPath('data.id', $overnight->id);
});

test('a show that ends at midnight is off air at midnight', function (): void {
    CarbonImmutable::setTestNow(CarbonImmutable::parse('2026-10-20 00:00:00', 'Africa/Banjul'));

    makeSchedule(
        name: 'Evening Show',
        start: '2025-12-29 19:00:00',
        end: '2025-12-30 00:00:00',
        days: ['monday'],
    );

    $this->getJson('/api/schedules/current')
        ->assertOk()
        ->assertJsonPath('data', null);
});

test('cancelled and finished schedules are not on air', function (): void {
    CarbonImmutable::setTestNow(CarbonImmutable::parse('2026-10-21 14:30:00', 'Africa/Banjul'));

    makeSchedule(
        name: 'Cancelled Show',
        start: '2025-12-29 13:00:00',
        end: '2025-12-29 15:00:00',
        days: ['wednesday'],
        status: 'cancelled',
    );

    $this->getJson('/api/schedules/current')
        ->assertOk()
        ->assertJsonPath('data', null);
});

test('a one-time schedule matches its exact window', function (): void {
    CarbonImmutable::setTestNow(CarbonImmutable::parse('2026-10-21 14:30:00', 'Africa/Banjul'));

    $user = User::factory()->create();
    $program = Program::create([
        'name' => 'Special',
        'type' => 'live',
        'status' => 'active',
        'created_by' => $user->id,
    ]);
    $schedule = Schedule::create([
        'program_id' => $program->id,
        'start_time' => '2026-10-21 14:00:00',
        'end_time' => '2026-10-21 16:00:00',
        'timezone' => 'Africa/Banjul',
        'is_recurring' => false,
        'status' => 'scheduled',
    ]);

    $this->getJson('/api/schedules/current')
        ->assertOk()
        ->assertJsonPath('data.id', $schedule->id);
});

function makeSchedule(
    string $name,
    string $start,
    string $end,
    array $days,
    string $status = 'scheduled',
): Schedule {
    $user = User::factory()->create();
    $program = Program::create([
        'name' => $name,
        'type' => 'live',
        'status' => 'active',
        'created_by' => $user->id,
    ]);

    return Schedule::create([
        'program_id' => $program->id,
        'start_time' => $start,
        'end_time' => $end,
        'timezone' => 'Africa/Banjul',
        'days_of_week' => $days,
        'is_recurring' => true,
        'recurrence_pattern' => 'weekly',
        'recurring_end_date' => '2027-10-21 23:59:59',
        'status' => $status,
    ]);
}
