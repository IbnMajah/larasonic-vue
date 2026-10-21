<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;
use App\Models\Program;
use Illuminate\Http\Request;
use App\Models\Advertisement;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

final class AdvertisementController extends Controller
{
    public function index(Request $request): Response
    {
        $user = Auth::user();
        $userRole = $user->role ?? 'dj_host';

        // Check if user can access advertisements
        $allowedRoles = ['super_admin', 'station_manager', 'sales_manager', 'content_manager'];
        if (! in_array($userRole, $allowedRoles)) {
            abort(403, 'Unauthorized access to advertisements.');
        }

        $query = Advertisement::with(['creator', 'programs']);

        // Search
        if ($request->has('search') && $request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                    ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        // Filter by type
        if ($request->has('type') && $request->type && $request->type !== 'all') {
            $query->where('type', $request->type);
        }

        // Filter by status
        if ($request->has('status') && $request->status && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Filter by priority
        if ($request->has('priority') && $request->priority && $request->priority !== 'all') {
            $query->where('priority', $request->priority);
        }

        $advertisements = $query->latest()->paginate(15)->withQueryString();

        // Determine permissions based on role
        // Content Manager can only view, others can create/edit/delete
        $canCreate = in_array($userRole, ['super_admin', 'station_manager', 'sales_manager']);
        $canEdit = in_array($userRole, ['super_admin', 'station_manager', 'sales_manager']);
        $canDelete = in_array($userRole, ['super_admin', 'station_manager', 'sales_manager']);

        return Inertia::render('Advertisements/Index', [
            'advertisements' => $advertisements,
            'filters' => $request->only(['search', 'type', 'status', 'priority']),
            'canCreate' => $canCreate,
            'canEdit' => $canEdit,
            'canDelete' => $canDelete,
        ]);
    }

    public function create(): Response
    {
        $user = Auth::user();
        $userRole = $user->role ?? 'dj_host';

        // Only Super Admin, Station Manager, and Sales Manager can create advertisements
        if (! in_array($userRole, ['super_admin', 'station_manager', 'sales_manager'])) {
            abort(403, 'Unauthorized to create advertisements.');
        }

        return Inertia::render('Advertisements/Create', [
            'programs' => Program::select('id', 'name')->where('status', 'active')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $userRole = $user->role ?? 'dj_host';

        // Only Super Admin, Station Manager, and Sales Manager can create advertisements
        if (! in_array($userRole, ['super_admin', 'station_manager', 'sales_manager'])) {
            abort(403, 'Unauthorized to create advertisements.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:banner,audio,video,text',
            'media_files' => 'nullable|array',
            'media_files.*' => 'file|max:10240|mimes:jpg,jpeg,png,gif,webp,mp3,wav,ogg,m4a,mp4,webm,mov', // 10MB max per file
            'target_url' => 'nullable|url|max:500',
            'status' => 'required|in:draft,active,paused,expired',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'priority' => 'required|in:high,medium,low',
            'program_ids' => 'nullable|array',
            'program_ids.*' => 'exists:programs,id',
        ]);

        // Handle file uploads
        $mediaFiles = [];
        if ($request->hasFile('media_files')) {
            foreach ($request->file('media_files') as $file) {
                $path = $file->store('advertisements', 'public');
                $mediaFiles[] = Storage::url($path);
            }
        }

        $validated['media_files'] = ! empty($mediaFiles) ? $mediaFiles : null;
        $validated['created_by'] = Auth::id();

        // Extract program_ids before creating
        $programIds = $validated['program_ids'] ?? [];
        unset($validated['program_ids']);

        $advertisement = Advertisement::create($validated);

        // Sync programs
        if (! empty($programIds)) {
            $advertisement->programs()->sync($programIds);
        }

        return redirect()->route('advertisements.index')
            ->with('success', 'Advertisement created successfully.');
    }

    public function show(Advertisement $advertisement): Response
    {
        $user = Auth::user();
        $userRole = $user->role ?? 'dj_host';

        $allowedRoles = ['super_admin', 'station_manager', 'sales_manager', 'content_manager'];
        if (! in_array($userRole, $allowedRoles)) {
            abort(403, 'Unauthorized access to advertisements.');
        }

        $advertisement->load(['creator', 'updater', 'programs']);

        return Inertia::render('Advertisements/Show', [
            'advertisement' => $advertisement,
        ]);
    }

    public function edit(Advertisement $advertisement): Response
    {
        $user = Auth::user();
        $userRole = $user->role ?? 'dj_host';

        // Only Super Admin, Station Manager, and Sales Manager can edit advertisements
        if (! in_array($userRole, ['super_admin', 'station_manager', 'sales_manager'])) {
            abort(403, 'Unauthorized to edit advertisements.');
        }

        $advertisement->load('programs');

        return Inertia::render('Advertisements/Edit', [
            'advertisement' => $advertisement,
            'programs' => Program::select('id', 'name')->where('status', 'active')->get(),
        ]);
    }

    public function update(Request $request, Advertisement $advertisement)
    {
        $user = Auth::user();
        $userRole = $user->role ?? 'dj_host';

        // Only Super Admin, Station Manager, and Sales Manager can update advertisements
        if (! in_array($userRole, ['super_admin', 'station_manager', 'sales_manager'])) {
            abort(403, 'Unauthorized to update advertisements.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:banner,audio,video,text',
            'media_files' => 'nullable|array',
            'media_files.*' => 'file|max:10240',
            'target_url' => 'nullable|url|max:500',
            'status' => 'required|in:draft,active,paused,expired',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'priority' => 'required|in:high,medium,low',
            'program_ids' => 'nullable|array',
            'program_ids.*' => 'exists:programs,id',
            'remove_media_files' => 'nullable|array', // Array of file URLs to remove
        ]);

        // Handle new file uploads
        $newMediaFiles = [];
        if ($request->hasFile('media_files')) {
            foreach ($request->file('media_files') as $file) {
                $path = $file->store('advertisements', 'public');
                $newMediaFiles[] = Storage::url($path);
            }
        }

        // Handle existing media files
        $existingMediaFiles = $advertisement->media_files ?? [];

        // Only delete files that already belong to this advertisement.
        if ($request->has('remove_media_files') && is_array($request->remove_media_files)) {
            $filesToRemove = array_values(array_intersect(
                $existingMediaFiles,
                $request->remove_media_files,
            ));

            foreach ($filesToRemove as $fileToRemove) {
                $path = str_replace('/storage/', '', parse_url($fileToRemove, PHP_URL_PATH));
                if (Storage::disk('public')->exists($path)) {
                    Storage::disk('public')->delete($path);
                }
            }

            $existingMediaFiles = array_values(array_diff($existingMediaFiles, $filesToRemove));
        }

        // Merge existing and new files
        $validated['media_files'] = array_merge(array_values($existingMediaFiles), $newMediaFiles);
        if (empty($validated['media_files'])) {
            $validated['media_files'] = null;
        }

        $validated['updated_by'] = Auth::id();

        // Extract program_ids
        $programIds = $validated['program_ids'] ?? [];
        unset($validated['program_ids']);
        unset($validated['remove_media_files']);

        $advertisement->update($validated);

        // Sync programs
        $advertisement->programs()->sync($programIds);

        return redirect()->route('advertisements.index')
            ->with('success', 'Advertisement updated successfully.');
    }

    public function destroy(Advertisement $advertisement)
    {
        $user = Auth::user();
        $userRole = $user->role ?? 'dj_host';

        // Only Super Admin, Station Manager, and Sales Manager can delete advertisements
        if (! in_array($userRole, ['super_admin', 'station_manager', 'sales_manager'])) {
            abort(403, 'Unauthorized to delete advertisements.');
        }

        // Delete media files
        if ($advertisement->media_files) {
            foreach ($advertisement->media_files as $file) {
                $path = str_replace('/storage/', '', parse_url($file, PHP_URL_PATH));
                if (Storage::disk('public')->exists($path)) {
                    Storage::disk('public')->delete($path);
                }
            }
        }

        $advertisement->delete();

        return redirect()->route('advertisements.index')
            ->with('success', 'Advertisement deleted successfully.');
    }
}
