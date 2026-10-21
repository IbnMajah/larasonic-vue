<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;
use App\Models\Banner;
use App\Models\Message;
use App\Models\Program;
use App\Models\Schedule;
use App\Models\TrackRequest;
use App\Models\Advertisement;
use Illuminate\Support\Facades\Schema;

final class DashboardController extends Controller
{
    public function __invoke(): Response
    {
        // Check if tables exist, if not return zeros
        $hasProgramsTable = Schema::hasTable('programs');
        $hasSchedulesTable = Schema::hasTable('schedules');
        $hasMessagesTable = Schema::hasTable('messages');
        $hasTrackRequestsTable = Schema::hasTable('track_requests');
        $hasAdvertisementsTable = Schema::hasTable('advertisements');
        $hasBannersTable = Schema::hasTable('banners');

        // Count upcoming schedules (one-time schedules with future start_time, or recurring schedules that haven't ended)
        // Include both 'scheduled' and 'on-air' statuses
        $totalSchedules = 0;
        if ($hasSchedulesTable) {
            $now = now();
            $totalSchedules = Schedule::where(function ($query) use ($now) {
                // One-time schedules: start_time must be in the future and status is scheduled or on-air
                $query->where(function ($q) use ($now) {
                    $q->where('is_recurring', false)
                        ->where('start_time', '>', $now)
                        ->whereIn('status', ['scheduled', 'on-air']);
                })
                    // Recurring schedules: either no end date or end date is in the future, and status is scheduled or on-air
                    ->orWhere(function ($q) use ($now) {
                        $q->where('is_recurring', true)
                            ->whereIn('status', ['scheduled', 'on-air'])
                            ->where(function ($endQ) use ($now) {
                                $endQ->whereNull('recurring_end_date')
                                    ->orWhere('recurring_end_date', '>=', $now);
                            });
                    });
            })->count();
        }

        $stats = [
            'totalPrograms' => $hasProgramsTable ? Program::where('status', 'active')->count() : 0,
            'totalSchedules' => $totalSchedules,
            'unreadMessages' => $hasMessagesTable ? Message::where('status', 'new')->count() : 0,
            'pendingTrackRequests' => $hasTrackRequestsTable ? TrackRequest::where('status', 'pending')->count() : 0,
            'activeAdvertisements' => $hasAdvertisementsTable ? Advertisement::where('status', 'active')->count() : 0,
            'activeBanners' => $hasBannersTable ? Banner::where('status', 'active')->count() : 0,
        ];

        return Inertia::render('Dashboard', [
            'stats' => $stats,
        ]);
    }
}
