<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

final class UserController extends Controller
{
    public function index(Request $request): Response
    {
        // Check permissions: Only Super Admin and Station Manager can access
        $user = Auth::user();
        if (! in_array($user->role, ['super_admin', 'station_manager'])) {
            abort(403, 'Unauthorized access to user management.');
        }

        $query = User::query();

        // Search
        if ($request->has('search') && $request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%'.$request->search.'%')
                    ->orWhere('email', 'like', '%'.$request->search.'%');
            });
        }

        // Filter by role
        if ($request->has('role') && $request->role && $request->role !== 'all') {
            $query->where('role', $request->role);
        }

        // Filter by approval status
        if ($request->has('approval_status') && $request->approval_status && $request->approval_status !== 'all') {
            if ($request->approval_status === 'approved') {
                $query->where('is_approved', true);
            } elseif ($request->approval_status === 'pending') {
                $query->where('is_approved', false);
            }
        }

        // Station Manager can only see non-admin roles
        if ($user->role === 'station_manager') {
            $query->whereNotIn('role', ['super_admin']);
        }

        $users = $query->with('approver')->latest()->paginate(15)->withQueryString();

        return Inertia::render('Users/Index', [
            'users' => $users,
            'filters' => $request->only(['search', 'role', 'approval_status']),
            'canCreate' => $user->role === 'super_admin' || $user->role === 'station_manager',
        ]);
    }

    public function create(): Response
    {
        $user = Auth::user();
        if (! in_array($user->role, ['super_admin', 'station_manager'])) {
            abort(403, 'Unauthorized access to user management.');
        }

        // Get available roles based on user's role
        $availableRoles = $this->getAvailableRoles($user->role);

        return Inertia::render('Users/Create', [
            'availableRoles' => $availableRoles,
        ]);
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        if (! in_array($user->role, ['super_admin', 'station_manager'])) {
            abort(403, 'Unauthorized access to user management.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:super_admin,station_manager,program_director,dj_host,sales_manager,content_manager',
        ]);

        // Station Manager cannot create super_admin users
        if ($user->role === 'station_manager' && $validated['role'] === 'super_admin') {
            return redirect()->back()
                ->withErrors(['role' => 'You do not have permission to create super admin users.'])
                ->withInput();
        }

        $validated['password'] = Hash::make($validated['password']);
        // Admin-created users are auto-approved and email-verified
        $validated['is_approved'] = true;
        $validated['approved_at'] = now();
        $validated['approved_by'] = $user->id;
        $validated['email_verified_at'] = now();
        // current team id is the user's id
        $validated['current_team_id'] = $user->current_team_id;

        User::create($validated);

        return redirect()->route('users.index')
            ->with('success', 'User created successfully.');
    }

    public function show(User $user): Response
    {
        $authUser = Auth::user();
        if (! in_array($authUser->role, ['super_admin', 'station_manager'])) {
            abort(403, 'Unauthorized access to user management.');
        }

        // Station Manager cannot view super_admin users
        if ($authUser->role === 'station_manager' && $user->role === 'super_admin') {
            abort(403, 'Unauthorized access to this user.');
        }

        $user->load(['createdPrograms', 'hostedPrograms', 'createdSchedules']);

        return Inertia::render('Users/Show', [
            'user' => $user,
        ]);
    }

    public function edit(User $user): Response
    {
        $authUser = Auth::user();
        if (! in_array($authUser->role, ['super_admin', 'station_manager'])) {
            abort(403, 'Unauthorized access to user management.');
        }

        // Station Manager cannot edit super_admin users
        if ($authUser->role === 'station_manager' && $user->role === 'super_admin') {
            abort(403, 'Unauthorized access to this user.');
        }

        // Get available roles based on user's role
        $availableRoles = $this->getAvailableRoles($authUser->role);

        return Inertia::render('Users/Edit', [
            'user' => $user,
            'availableRoles' => $availableRoles,
        ]);
    }

    public function update(Request $request, User $user)
    {
        $authUser = Auth::user();
        if (! in_array($authUser->role, ['super_admin', 'station_manager'])) {
            abort(403, 'Unauthorized access to user management.');
        }

        // Station Manager cannot edit super_admin users
        if ($authUser->role === 'station_manager' && $user->role === 'super_admin') {
            abort(403, 'Unauthorized access to this user.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,'.$user->id,
            'password' => 'nullable|string|min:8|confirmed',
            'role' => 'required|in:super_admin,station_manager,program_director,dj_host,sales_manager,content_manager',
        ]);

        // Station Manager cannot assign super_admin role
        if ($authUser->role === 'station_manager' && $validated['role'] === 'super_admin') {
            return redirect()->back()
                ->withErrors(['role' => 'You do not have permission to assign super admin role.'])
                ->withInput();
        }

        // Station Manager cannot change existing super_admin to another role
        if ($authUser->role === 'station_manager' && $user->role === 'super_admin' && $validated['role'] !== 'super_admin') {
            return redirect()->back()
                ->withErrors(['role' => 'You do not have permission to modify super admin users.'])
                ->withInput();
        }

        if (! empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('users.index')
            ->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        $authUser = Auth::user();
        if (! in_array($authUser->role, ['super_admin', 'station_manager'])) {
            abort(403, 'Unauthorized access to user management.');
        }

        // Station Manager cannot delete super_admin users
        if ($authUser->role === 'station_manager' && $user->role === 'super_admin') {
            abort(403, 'Unauthorized access to this user.');
        }

        // Prevent self-deletion
        if ($user->id === $authUser->id) {
            return redirect()->route('users.index')
                ->with('error', 'You cannot delete your own account.');
        }

        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'User deleted successfully.');
    }

    /**
     * Get available roles based on the current user's role
     */
    private function getAvailableRoles(string $userRole): array
    {
        $allRoles = [
            'super_admin' => 'Super Admin',
            'station_manager' => 'Station Manager',
            'program_director' => 'Program Director',
            'dj_host' => 'DJ/Host',
            'sales_manager' => 'Sales Manager',
            'content_manager' => 'Content Manager',
        ];

        // Station Manager cannot assign super_admin role
        if ($userRole === 'station_manager') {
            unset($allRoles['super_admin']);
        }

        return $allRoles;
    }
}
