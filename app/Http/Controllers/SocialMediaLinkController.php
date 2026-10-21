<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;
use App\Models\Program;
use Illuminate\Http\Request;
use App\Models\SocialMediaLink;
use Illuminate\Support\Facades\Auth;

final class SocialMediaLinkController extends Controller
{
    public function index(Request $request): Response
    {
        $user = Auth::user();
        $userRole = $user->role ?? 'dj_host';

        // Check if user can access social media links
        $allowedRoles = ['super_admin', 'station_manager', 'program_director', 'dj_host', 'content_manager'];
        if (! in_array($userRole, $allowedRoles)) {
            abort(403, 'Unauthorized access to social media links.');
        }

        $query = SocialMediaLink::with(['program', 'creator']);

        // Search
        if ($request->has('search') && $request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('url', 'like', '%'.$request->search.'%')
                    ->orWhere('display_name', 'like', '%'.$request->search.'%');
            });
        }

        // Filter by program
        if ($request->has('program_id') && $request->program_id && $request->program_id !== 'all') {
            if ($request->program_id === 'station-wide') {
                $query->whereNull('program_id');
            } else {
                $query->where('program_id', $request->program_id);
            }
        }

        // Filter by platform
        if ($request->has('platform') && $request->platform && $request->platform !== 'all') {
            $query->where('platform', $request->platform);
        }

        // Filter by status
        if ($request->has('status') && $request->status && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $links = $query->orderBy('order')->latest()->paginate(15)->withQueryString();

        // Determine permissions based on role
        // DJ/Host can only view, others can create/edit/delete
        $canCreate = in_array($userRole, ['super_admin', 'station_manager', 'program_director', 'content_manager']);
        $canEdit = in_array($userRole, ['super_admin', 'station_manager', 'program_director', 'content_manager']);
        $canDelete = in_array($userRole, ['super_admin', 'station_manager', 'program_director', 'content_manager']);

        return Inertia::render('SocialMediaLinks/Index', [
            'links' => $links,
            'filters' => $request->only(['search', 'program_id', 'platform', 'status']),
            'programs' => Program::select('id', 'name')->where('status', 'active')->get(),
            'canCreate' => $canCreate,
            'canEdit' => $canEdit,
            'canDelete' => $canDelete,
        ]);
    }

    public function create(): Response
    {
        $user = Auth::user();
        $userRole = $user->role ?? 'dj_host';

        // Only Super Admin, Station Manager, Program Director, and Content Manager can create links
        if (! in_array($userRole, ['super_admin', 'station_manager', 'program_director', 'content_manager'])) {
            abort(403, 'Unauthorized to create social media links.');
        }

        return Inertia::render('SocialMediaLinks/Create', [
            'programs' => Program::select('id', 'name')->where('status', 'active')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $userRole = $user->role ?? 'dj_host';

        // Only Super Admin, Station Manager, Program Director, and Content Manager can create links
        if (! in_array($userRole, ['super_admin', 'station_manager', 'program_director', 'content_manager'])) {
            abort(403, 'Unauthorized to create social media links.');
        }

        $validated = $request->validate([
            'program_id' => 'nullable|exists:programs,id',
            'platform' => 'required|in:facebook,twitter,instagram,youtube,tiktok,linkedin,snapchat,whatsapp,telegram,other',
            'url' => 'required|url|max:500',
            'display_name' => 'nullable|string|max:255',
            'order' => 'nullable|integer|min:0',
            'status' => 'required|in:active,inactive',
        ]);

        $validated['created_by'] = Auth::id();
        $validated['order'] = $validated['order'] ?? 0;

        SocialMediaLink::create($validated);

        return redirect()->route('social-media-links.index')
            ->with('success', 'Social media link created successfully.');
    }

    public function show(SocialMediaLink $socialMediaLink): Response
    {
        $socialMediaLink->load(['program', 'creator', 'updater']);

        return Inertia::render('SocialMediaLinks/Show', [
            'link' => $socialMediaLink,
        ]);
    }

    public function edit(SocialMediaLink $socialMediaLink): Response
    {
        $user = Auth::user();
        $userRole = $user->role ?? 'dj_host';

        // Only Super Admin, Station Manager, Program Director, and Content Manager can edit links
        if (! in_array($userRole, ['super_admin', 'station_manager', 'program_director', 'content_manager'])) {
            abort(403, 'Unauthorized to edit social media links.');
        }

        return Inertia::render('SocialMediaLinks/Edit', [
            'link' => $socialMediaLink,
            'programs' => Program::select('id', 'name')->where('status', 'active')->get(),
        ]);
    }

    public function update(Request $request, SocialMediaLink $socialMediaLink)
    {
        $user = Auth::user();
        $userRole = $user->role ?? 'dj_host';

        // Only Super Admin, Station Manager, Program Director, and Content Manager can update links
        if (! in_array($userRole, ['super_admin', 'station_manager', 'program_director', 'content_manager'])) {
            abort(403, 'Unauthorized to update social media links.');
        }

        $validated = $request->validate([
            'program_id' => 'nullable|exists:programs,id',
            'platform' => 'required|in:facebook,twitter,instagram,youtube,tiktok,linkedin,snapchat,whatsapp,telegram,other',
            'url' => 'required|url|max:500',
            'display_name' => 'nullable|string|max:255',
            'order' => 'nullable|integer|min:0',
            'status' => 'required|in:active,inactive',
        ]);

        $validated['updated_by'] = Auth::id();
        $validated['order'] = $validated['order'] ?? 0;

        $socialMediaLink->update($validated);

        return redirect()->route('social-media-links.index')
            ->with('success', 'Social media link updated successfully.');
    }

    public function destroy(SocialMediaLink $socialMediaLink)
    {
        $user = Auth::user();
        $userRole = $user->role ?? 'dj_host';

        // Only Super Admin, Station Manager, Program Director, and Content Manager can delete links
        if (! in_array($userRole, ['super_admin', 'station_manager', 'program_director', 'content_manager'])) {
            abort(403, 'Unauthorized to delete social media links.');
        }

        $socialMediaLink->delete();

        return redirect()->route('social-media-links.index')
            ->with('success', 'Social media link deleted successfully.');
    }
}
