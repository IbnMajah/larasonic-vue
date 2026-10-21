<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;
use App\Models\Program;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

final class ScheduleController extends Controller
{
    public function index(Request $request): Response
    {
        $user = Auth::user();
        $userRole = $user->role ?? 'dj_host';

        // Check if user can access schedules
        $allowedRoles = ['super_admin', 'station_manager', 'program_director', 'dj_host'];
        if (! in_array($userRole, $allowedRoles)) {
            abort(403, 'Unauthorized access to schedules.');
        }

        $query = Schedule::with(['program', 'creator']);

        // Search
        if ($request->has('search') && $request->search) {
            $query->whereHas('program', function ($q) use ($request) {
                $q->where('name', 'like', '%'.$request->search.'%');
            });
        }

        // Filter by status
        if ($request->has('status') && $request->status && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Filter by program
        if ($request->has('program_id') && $request->program_id && $request->program_id !== 'all') {
            $query->where('program_id', $request->program_id);
        }

        // Filter by recurring
        if ($request->has('is_recurring') && $request->is_recurring !== null && $request->is_recurring !== '') {
            $query->where('is_recurring', $request->boolean('is_recurring'));
        }

        $schedules = $query->latest('start_time')->paginate(15)->withQueryString();

        // Determine permissions based on role
        $canCreate = in_array($userRole, ['super_admin', 'station_manager', 'program_director']);
        $canEdit = in_array($userRole, ['super_admin', 'station_manager', 'program_director']);
        $canDelete = in_array($userRole, ['super_admin', 'station_manager', 'program_director']);

        return Inertia::render('Schedules/Index', [
            'schedules' => $schedules,
            'filters' => $request->only(['search', 'status', 'program_id', 'is_recurring']),
            'programs' => Program::select('id', 'name')->where('status', 'active')->get(),
            'canCreate' => $canCreate,
            'canEdit' => $canEdit,
            'canDelete' => $canDelete,
        ]);
    }

    public function calendar(Request $request): Response
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', now()->endOfMonth()->toDateString());
        $view = $request->input('view', 'month'); // month, week, day

        // Convert date strings to start/end of day for proper datetime comparison
        $startDateTime = $startDate.' 00:00:00';
        $endDateTime = $endDate.' 23:59:59';

        $query = Schedule::with(['program', 'creator'])
            ->where(function ($q) use ($startDateTime, $endDateTime) {
                // One-time schedules within date range
                $q->where(function ($subQ) use ($startDateTime, $endDateTime) {
                    $subQ->where('is_recurring', false)
                        ->whereBetween('start_time', [$startDateTime, $endDateTime]);
                })
                    // Recurring schedules that overlap with date range
                    ->orWhere(function ($subQ) use ($startDateTime, $endDateTime) {
                        $subQ->where('is_recurring', true)
                            ->where(function ($recurQ) use ($startDateTime, $endDateTime) {
                                // Recurring schedule starts before or during range
                                $recurQ->where('start_time', '<=', $endDateTime)
                                    ->where(function ($endQ) use ($startDateTime) {
                                        // No end date or end date is after range start
                                        $endQ->whereNull('recurring_end_date')
                                            ->orWhere('recurring_end_date', '>=', $startDateTime);
                                    });
                            });
                    });
            });

        // Filter by program
        if ($request->has('program_id') && $request->program_id && $request->program_id !== 'all') {
            $query->where('program_id', $request->program_id);
        }

        // Filter by status
        if ($request->has('status') && $request->status && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $schedules = $query->orderBy('start_time')->get();

        return Inertia::render('Schedules/Calendar', [
            'schedules' => $schedules,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'view' => $view,
            'filters' => $request->only(['program_id', 'status']),
            'programs' => Program::select('id', 'name')->where('status', 'active')->get(),
        ]);
    }

    public function create(): Response
    {
        $user = Auth::user();
        $userRole = $user->role ?? 'dj_host';

        // Only Super Admin, Station Manager, and Program Director can create schedules
        if (! in_array($userRole, ['super_admin', 'station_manager', 'program_director'])) {
            abort(403, 'Unauthorized to create schedules.');
        }

        return Inertia::render('Schedules/Create', [
            'programs' => Program::select('id', 'name')->where('status', 'active')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $userRole = $user->role ?? 'dj_host';

        // Only Super Admin, Station Manager, and Program Director can create schedules
        if (! in_array($userRole, ['super_admin', 'station_manager', 'program_director'])) {
            abort(403, 'Unauthorized to create schedules.');
        }

        $validated = $request->validate([
            'program_id' => 'required|exists:programs,id',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'timezone' => 'required|string|max:50',
            'is_recurring' => 'boolean',
            'recurrence_pattern' => 'nullable|in:daily,weekly',
            'days_of_week' => 'nullable|array',
            'days_of_week.*' => 'in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
            'recurring_end_date' => 'nullable|date|after:start_time',
            'status' => 'required|in:scheduled,on-air,completed,cancelled',
            'notes' => 'nullable|string',
        ]);

        $validated['created_by'] = Auth::id();

        // If recurring is false, clear recurring fields
        if (! ($validated['is_recurring'] ?? false)) {
            $validated['recurrence_pattern'] = null;
            $validated['days_of_week'] = null;
            $validated['recurring_end_date'] = null;
        } else {
            // If weekly recurring, ensure at least one day is selected
            if ($validated['recurrence_pattern'] === 'weekly' && empty($validated['days_of_week'])) {
                return redirect()->back()
                    ->withErrors(['days_of_week' => 'Please select at least one day for weekly recurring schedules.'])
                    ->withInput();
            }
        }

        Schedule::create($validated);

        return redirect()->route('schedules.index')
            ->with('success', 'Schedule created successfully.');
    }

    public function show(Schedule $schedule): Response
    {
        $schedule->load(['program', 'creator', 'updater']);

        return Inertia::render('Schedules/Show', [
            'schedule' => $schedule,
        ]);
    }

    public function edit(Schedule $schedule): Response
    {
        $user = Auth::user();
        $userRole = $user->role ?? 'dj_host';

        // Only Super Admin, Station Manager, and Program Director can edit schedules
        if (! in_array($userRole, ['super_admin', 'station_manager', 'program_director'])) {
            abort(403, 'Unauthorized to edit schedules.');
        }

        $schedule->load('program');

        return Inertia::render('Schedules/Edit', [
            'schedule' => $schedule,
            'programs' => Program::select('id', 'name')->where('status', 'active')->get(),
        ]);
    }

    public function update(Request $request, Schedule $schedule)
    {
        $user = Auth::user();
        $userRole = $user->role ?? 'dj_host';

        // Only Super Admin, Station Manager, and Program Director can update schedules
        if (! in_array($userRole, ['super_admin', 'station_manager', 'program_director'])) {
            abort(403, 'Unauthorized to update schedules.');
        }

        $validated = $request->validate([
            'program_id' => 'required|exists:programs,id',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'timezone' => 'required|string|max:50',
            'is_recurring' => 'boolean',
            'recurrence_pattern' => 'nullable|in:daily,weekly',
            'days_of_week' => 'nullable|array',
            'days_of_week.*' => 'in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
            'recurring_end_date' => 'nullable|date|after:start_time',
            'status' => 'required|in:scheduled,on-air,completed,cancelled',
            'notes' => 'nullable|string',
        ]);

        // If recurring is false, clear recurring fields
        if (! ($validated['is_recurring'] ?? false)) {
            $validated['recurrence_pattern'] = null;
            $validated['days_of_week'] = null;
            $validated['recurring_end_date'] = null;
        } else {
            // If weekly recurring, ensure at least one day is selected
            if ($validated['recurrence_pattern'] === 'weekly' && empty($validated['days_of_week'])) {
                return redirect()->back()
                    ->withErrors(['days_of_week' => 'Please select at least one day for weekly recurring schedules.'])
                    ->withInput();
            }
        }

        $schedule->update($validated);

        return redirect()->route('schedules.index')
            ->with('success', 'Schedule updated successfully.');
    }

    public function destroy(Schedule $schedule)
    {
        $user = Auth::user();
        $userRole = $user->role ?? 'dj_host';

        // Only Super Admin, Station Manager, and Program Director can delete schedules
        if (! in_array($userRole, ['super_admin', 'station_manager', 'program_director'])) {
            abort(403, 'Unauthorized to delete schedules.');
        }

        $schedule->delete();

        return redirect()->route('schedules.index')
            ->with('success', 'Schedule deleted successfully.');
    }
}
