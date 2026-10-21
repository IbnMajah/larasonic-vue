<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

final class ProgramController extends Controller
{
    public function index(Request $request): Response
    {
        $user = Auth::user();
        $userRole = $user->role ?? 'dj_host';

        // Check if user can access programs
        $allowedRoles = ['super_admin', 'station_manager', 'program_director', 'dj_host'];
        if (! in_array($userRole, $allowedRoles)) {
            abort(403, 'Unauthorized access to programs.');
        }

        $query = Program::with(['creator', 'hosts'])
            ->withCount('schedules');

        // Search
        if ($request->has('search') && $request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%'.$request->search.'%')
                    ->orWhere('description', 'like', '%'.$request->search.'%');
            });
        }

        // Filter by status
        if ($request->has('status') && $request->status && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Filter by type
        if ($request->has('type') && $request->type && $request->type !== 'all') {
            $query->where('type', $request->type);
        }

        $programs = $query->latest()->paginate(15)->withQueryString();

        // Determine permissions based on role
        $canCreate = in_array($userRole, ['super_admin', 'station_manager', 'program_director']);
        $canEdit = in_array($userRole, ['super_admin', 'station_manager', 'program_director']);
        $canDelete = in_array($userRole, ['super_admin', 'station_manager', 'program_director']);

        return Inertia::render('Programs/Index', [
            'programs' => $programs,
            'filters' => $request->only(['search', 'status', 'type']),
            'users' => User::select('id', 'name', 'email')->get(),
            'canCreate' => $canCreate,
            'canEdit' => $canEdit,
            'canDelete' => $canDelete,
        ]);
    }

    public function create(): Response
    {
        $user = Auth::user();
        $userRole = $user->role ?? 'dj_host';

        // Only Super Admin, Station Manager, and Program Director can create programs
        if (! in_array($userRole, ['super_admin', 'station_manager', 'program_director'])) {
            abort(403, 'Unauthorized to create programs.');
        }

        return Inertia::render('Programs/Create', [
            'users' => User::select('id', 'name', 'email')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $userRole = $user->role ?? 'dj_host';

        // Only Super Admin, Station Manager, and Program Director can create programs
        if (! in_array($userRole, ['super_admin', 'station_manager', 'program_director'])) {
            abort(403, 'Unauthorized to create programs.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'type' => 'required|in:live,pre-recorded,automated',
            'status' => 'required|in:active,inactive,archived',
            'host_ids' => 'nullable|array',
            'host_ids.*' => 'exists:users,id',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('programs', 'public');
        }

        $validated['created_by'] = Auth::id();

        // Get host_ids before creating (they might be removed from validated array)
        $hostIds = $validated['host_ids'] ?? [];

        // Remove host_ids from validated as it's not a fillable field
        unset($validated['host_ids']);

        $program = Program::create($validated);

        // Sync hosts after program is created
        if (! empty($hostIds)) {
            $program->hosts()->sync($hostIds);
        }

        return redirect()->route('programs.index')
            ->with('success', 'Program created successfully.');
    }

    public function show(Program $program): Response
    {
        $user = Auth::user();
        $userRole = $user->role ?? 'dj_host';

        $allowedRoles = ['super_admin', 'station_manager', 'program_director', 'dj_host'];
        if (! in_array($userRole, $allowedRoles)) {
            abort(403, 'Unauthorized access to programs.');
        }

        $program->load(['creator', 'hosts', 'schedules' => function ($query) {
            $query->latest()->limit(10);
        }]);

        return Inertia::render('Programs/Show', [
            'program' => $program,
        ]);
    }

    public function edit(Program $program): Response
    {
        $user = Auth::user();
        $userRole = $user->role ?? 'dj_host';

        // Only Super Admin, Station Manager, and Program Director can edit programs
        if (! in_array($userRole, ['super_admin', 'station_manager', 'program_director'])) {
            abort(403, 'Unauthorized to edit programs.');
        }

        $program->load('hosts');

        return Inertia::render('Programs/Edit', [
            'program' => $program,
            'users' => User::select('id', 'name', 'email')->get(),
        ]);
    }

    public function update(Request $request, Program $program)
    {
        $user = Auth::user();
        $userRole = $user->role ?? 'dj_host';

        // Only Super Admin, Station Manager, and Program Director can update programs
        if (! in_array($userRole, ['super_admin', 'station_manager', 'program_director'])) {
            abort(403, 'Unauthorized to update programs.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'type' => 'required|in:live,pre-recorded,automated',
            'status' => 'required|in:active,inactive,archived',
            'host_ids' => 'nullable|array',
            'host_ids.*' => 'exists:users,id',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image
            if ($program->image) {
                Storage::disk('public')->delete($program->image);
            }
            $validated['image'] = $request->file('image')->store('programs', 'public');
        } else {
            $validated['image'] = $program->image;
        }

        // Get host_ids before updating (they might be removed from validated array)
        $hostIds = $validated['host_ids'] ?? [];

        // Remove host_ids from validated as it's not a fillable field
        unset($validated['host_ids']);

        $program->update($validated);

        // Sync hosts after program is updated
        if (! empty($hostIds)) {
            $program->hosts()->sync($hostIds);
        } else {
            $program->hosts()->detach();
        }

        return redirect()->route('programs.index')
            ->with('success', 'Program updated successfully.');
    }

    public function destroy(Program $program)
    {
        $user = Auth::user();
        $userRole = $user->role ?? 'dj_host';

        // Only Super Admin, Station Manager, and Program Director can delete programs
        if (! in_array($userRole, ['super_admin', 'station_manager', 'program_director'])) {
            abort(403, 'Unauthorized to delete programs.');
        }

        // Delete image if exists
        if ($program->image) {
            Storage::disk('public')->delete($program->image);
        }

        $program->delete();

        return redirect()->route('programs.index')
            ->with('success', 'Program deleted successfully.');
    }
}
