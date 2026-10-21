<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use Carbon\Carbon;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

final class ApiScheduleController extends Controller
{
    /**
     * Get schedules with optional date filters
     */
    public function index(Request $request): JsonResponse
    {
        $query = Schedule::with(['program'])
            ->whereIn('status', ['scheduled', 'on-air']);

        // Filter by start date
        if ($request->has('start_date')) {
            $startDate = Carbon::parse($request->start_date);
            $query->where(function ($q) use ($startDate) {
                // One-time schedules
                $q->where(function ($subQ) use ($startDate) {
                    $subQ->where('is_recurring', false)
                        ->where('start_time', '>=', $startDate);
                })
                    // Recurring schedules
                    ->orWhere(function ($subQ) use ($startDate) {
                        $subQ->where('is_recurring', true)
                            ->where('start_time', '<=', $startDate)
                            ->where(function ($endQ) use ($startDate) {
                                $endQ->whereNull('recurring_end_date')
                                    ->orWhere('recurring_end_date', '>=', $startDate);
                            });
                    });
            });
        }

        // Filter by end date
        if ($request->has('end_date')) {
            $endDate = Carbon::parse($request->end_date)->endOfDay();
            $query->where(function ($q) use ($endDate) {
                // One-time schedules
                $q->where(function ($subQ) use ($endDate) {
                    $subQ->where('is_recurring', false)
                        ->where('start_time', '<=', $endDate);
                })
                    // Recurring schedules
                    ->orWhere(function ($subQ) use ($endDate) {
                        $subQ->where('is_recurring', true)
                            ->where('start_time', '<=', $endDate)
                            ->where(function ($endQ) use ($endDate) {
                                $endQ->whereNull('recurring_end_date')
                                    ->orWhere('recurring_end_date', '>=', $endDate);
                            });
                    });
            });
        }

        $schedules = $query->orderBy('start_time')->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Schedules retrieved successfully',
            'data' => $schedules,
        ]);
    }

    /**
     * Get upcoming schedules
     */
    public function upcoming(): JsonResponse
    {
        $now = now();

        $schedules = Schedule::with(['program'])
            ->whereIn('status', ['scheduled', 'on-air'])
            ->where(function ($query) use ($now) {
                // One-time schedules in the future
                $query->where(function ($q) use ($now) {
                    $q->where('is_recurring', false)
                        ->where('start_time', '>', $now);
                })
                    // Recurring schedules that haven't ended
                    ->orWhere(function ($q) use ($now) {
                        $q->where('is_recurring', true)
                            ->where(function ($endQ) use ($now) {
                                $endQ->whereNull('recurring_end_date')
                                    ->orWhere('recurring_end_date', '>=', $now);
                            });
                    });
            })
            ->orderBy('start_time')
            ->limit(20)
            ->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Upcoming schedules retrieved successfully',
            'data' => $schedules,
        ]);
    }

    /**
     * Get the program whose window contains the station clock.
     * Recurring shows stay "scheduled"; status is not flipped when they go live.
     */
    public function current(): JsonResponse
    {
        $schedule = Schedule::query()
            ->with(['program'])
            ->whereIn('status', ['scheduled', 'on-air'])
            ->get()
            ->filter(fn (Schedule $schedule): bool => $schedule->isCurrentlyAiring())
            ->sortByDesc(
                fn (Schedule $schedule): int => $schedule->currentOccurrenceStart()?->getTimestamp() ?? 0,
            )
            ->values()
            ->first();

        if (! $schedule) {
            return response()->json([
                'status' => 'success',
                'message' => 'No program currently on-air',
                'data' => null,
            ]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Current schedule retrieved successfully',
            'data' => $schedule,
        ]);
    }
}
