<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;
use App\Models\Banner;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

final class BannerController extends Controller
{
    public function index(Request $request): Response
    {
        $user = Auth::user();
        $userRole = $user->role ?? 'dj_host';

        // Check if user can access banners
        $allowedRoles = ['super_admin', 'station_manager', 'sales_manager', 'content_manager'];
        if (! in_array($userRole, $allowedRoles)) {
            abort(403, 'Unauthorized access to banners.');
        }

        $query = Banner::with(['creator', 'programs']);

        // Search
        if ($request->has('search') && $request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%'.$request->search.'%');
            });
        }

        // Filter by position
        if ($request->has('position') && $request->position && $request->position !== 'all') {
            $query->where('position', $request->position);
        }

        // Filter by status
        if ($request->has('status') && $request->status && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $banners = $query->orderBy('display_order')->latest()->paginate(15)->withQueryString();

        // Determine permissions based on role - all allowed roles can create/edit/delete
        $canCreate = true;
        $canEdit = true;
        $canDelete = true;

        return Inertia::render('Banners/Index', [
            'banners' => $banners,
            'filters' => $request->only(['search', 'position', 'status']),
            'canCreate' => $canCreate,
            'canEdit' => $canEdit,
            'canDelete' => $canDelete,
        ]);
    }

    public function create(): Response
    {
        $user = Auth::user();
        $userRole = $user->role ?? 'dj_host';

        // Only Super Admin, Station Manager, Sales Manager, and Content Manager can create banners
        if (! in_array($userRole, ['super_admin', 'station_manager', 'sales_manager', 'content_manager'])) {
            abort(403, 'Unauthorized to create banners.');
        }

        return Inertia::render('Banners/Create', [
            'programs' => Program::select('id', 'name')->where('status', 'active')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $userRole = $user->role ?? 'dj_host';

        // Only Super Admin, Station Manager, Sales Manager, and Content Manager can create banners
        if (! in_array($userRole, ['super_admin', 'station_manager', 'sales_manager', 'content_manager'])) {
            abort(403, 'Unauthorized to create banners.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'required|image|max:5120', // 5MB max
            'link_url' => 'nullable|url|max:500',
            'position' => 'required|in:top,bottom,sidebar,in-stream',
            'status' => 'required|in:active,inactive',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'display_order' => 'nullable|integer|min:0',
            'program_ids' => 'nullable|array',
            'program_ids.*' => 'exists:programs,id',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            $validated['image_url'] = Storage::url(
                $request->file('image')->store('banners', 'public')
            );
        }

        unset($validated['image']);
        $validated['created_by'] = Auth::id();
        $validated['display_order'] = $validated['display_order'] ?? 0;

        // Extract program_ids before creating
        $programIds = $validated['program_ids'] ?? [];
        unset($validated['program_ids']);

        $banner = Banner::create($validated);

        // Sync programs
        if (! empty($programIds)) {
            $banner->programs()->sync($programIds);
        }

        return redirect()->route('banners.index')
            ->with('success', 'Banner created successfully.');
    }

    public function show(Banner $banner): Response
    {
        $user = Auth::user();
        $userRole = $user->role ?? 'dj_host';

        $allowedRoles = ['super_admin', 'station_manager', 'sales_manager', 'content_manager'];
        if (! in_array($userRole, $allowedRoles)) {
            abort(403, 'Unauthorized access to banners.');
        }

        $banner->load(['creator', 'updater', 'programs']);

        return Inertia::render('Banners/Show', [
            'banner' => $banner,
        ]);
    }

    public function edit(Banner $banner): Response
    {
        $user = Auth::user();
        $userRole = $user->role ?? 'dj_host';

        // Only Super Admin, Station Manager, Sales Manager, and Content Manager can edit banners
        if (! in_array($userRole, ['super_admin', 'station_manager', 'sales_manager', 'content_manager'])) {
            abort(403, 'Unauthorized to edit banners.');
        }

        $banner->load('programs');

        return Inertia::render('Banners/Edit', [
            'banner' => $banner,
            'programs' => Program::select('id', 'name')->where('status', 'active')->get(),
        ]);
    }

    public function update(Request $request, Banner $banner)
    {
        $user = Auth::user();
        $userRole = $user->role ?? 'dj_host';

        // Only Super Admin, Station Manager, Sales Manager, and Content Manager can update banners
        if (! in_array($userRole, ['super_admin', 'station_manager', 'sales_manager', 'content_manager'])) {
            abort(403, 'Unauthorized to update banners.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|max:5120', // 5MB max, optional for updates
            'link_url' => 'nullable|url|max:500',
            'position' => 'required|in:top,bottom,sidebar,in-stream',
            'status' => 'required|in:active,inactive',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'display_order' => 'nullable|integer|min:0',
            'program_ids' => 'nullable|array',
            'program_ids.*' => 'exists:programs,id',
        ]);

        // Handle image upload if new image is provided
        if ($request->hasFile('image')) {
            // Delete old image
            if ($banner->image_url) {
                $path = str_replace('/storage/', '', parse_url($banner->image_url, PHP_URL_PATH));
                if (Storage::disk('public')->exists($path)) {
                    Storage::disk('public')->delete($path);
                }
            }

            $validated['image_url'] = Storage::url(
                $request->file('image')->store('banners', 'public')
            );
        }

        unset($validated['image']);
        $validated['updated_by'] = Auth::id();
        $validated['display_order'] = $validated['display_order'] ?? $banner->display_order;

        // Extract program_ids
        $programIds = $validated['program_ids'] ?? [];
        unset($validated['program_ids']);

        $banner->update($validated);

        // Sync programs
        $banner->programs()->sync($programIds);

        return redirect()->route('banners.index')
            ->with('success', 'Banner updated successfully.');
    }

    public function destroy(Banner $banner)
    {
        $user = Auth::user();
        $userRole = $user->role ?? 'dj_host';

        // Only Super Admin, Station Manager, Sales Manager, and Content Manager can delete banners
        if (! in_array($userRole, ['super_admin', 'station_manager', 'sales_manager', 'content_manager'])) {
            abort(403, 'Unauthorized to delete banners.');
        }

        // Delete image file
        if ($banner->image_url) {
            $path = str_replace('/storage/', '', parse_url($banner->image_url, PHP_URL_PATH));
            if (Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
        }

        $banner->delete();

        return redirect()->route('banners.index')
            ->with('success', 'Banner deleted successfully.');
    }
}
