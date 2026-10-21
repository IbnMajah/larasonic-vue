<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;
use App\Models\Program;
use App\Models\TrackRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

final class TrackRequestController extends Controller
{
    public function index(Request $request): Response
    {
        $query = TrackRequest::with(['program', 'approver']);

        // Filter out expired requests (older than 2 hours)
        $query->where('requested_at', '>=', now()->subHours(2));

        // Search
        if ($request->has('search') && $request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('track_title', 'like', '%'.$request->search.'%')
                    ->orWhere('artist', 'like', '%'.$request->search.'%')
                    ->orWhere('requester_name', 'like', '%'.$request->search.'%');
            });
        }

        // Filter by program
        if ($request->has('program_id') && $request->program_id && $request->program_id !== 'all') {
            $query->where('program_id', $request->program_id);
        }

        // Filter by status
        if ($request->has('status') && $request->status && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Filter by priority
        if ($request->has('priority') && $request->priority && $request->priority !== 'all') {
            $query->where('priority', $request->priority);
        }

        $trackRequests = $query->orderBy('requested_at', 'desc')->paginate(15)->withQueryString();

        return Inertia::render('TrackRequests/Index', [
            'trackRequests' => $trackRequests,
            'filters' => $request->only(['search', 'program_id', 'status', 'priority']),
            'programs' => Program::select('id', 'name')->where('status', 'active')->get(),
        ]);
    }

    /**
     * Get latest track requests for real-time updates
     */
    public function latest(Request $request): JsonResponse
    {
        $query = TrackRequest::with(['program', 'approver']);

        // Filter out expired requests (older than 2 hours)
        $query->where('requested_at', '>=', now()->subHours(2));

        // Get requests created after the last seen ID
        if ($request->has('last_id')) {
            $query->where('id', '>', $request->last_id);
        }

        // Apply filters if provided
        if ($request->has('program_id') && $request->program_id && $request->program_id !== 'all') {
            $query->where('program_id', $request->program_id);
        }

        if ($request->has('status') && $request->status && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->has('priority') && $request->priority && $request->priority !== 'all') {
            $query->where('priority', $request->priority);
        }

        $trackRequests = $query->orderBy('requested_at', 'desc')->limit(50)->get();

        return response()->json([
            'trackRequests' => $trackRequests,
            'last_id' => $trackRequests->max('id') ?? $request->input('last_id', 0),
        ]);
    }

    public function show(TrackRequest $trackRequest): Response
    {
        $trackRequest->load(['program', 'approver']);

        // Check if expired
        $isExpired = $trackRequest->requested_at->lt(now()->subHours(2));

        return Inertia::render('TrackRequests/Show', [
            'trackRequest' => $trackRequest,
            'isExpired' => $isExpired,
        ]);
    }

    public function approve(TrackRequest $trackRequest)
    {
        // Check if expired
        if ($trackRequest->requested_at->lt(now()->subHours(2))) {
            return redirect()->back()->withErrors([
                'error' => 'This track request has expired (older than 2 hours).',
            ]);
        }

        $trackRequest->update([
            'status' => 'approved',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Track request approved successfully.');
    }

    public function reject(TrackRequest $trackRequest)
    {
        // Check if expired
        if ($trackRequest->requested_at->lt(now()->subHours(2))) {
            return redirect()->back()->withErrors([
                'error' => 'This track request has expired (older than 2 hours).',
            ]);
        }

        $trackRequest->update([
            'status' => 'rejected',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Track request rejected successfully.');
    }

    public function markAsPlayed(TrackRequest $trackRequest)
    {
        if ($trackRequest->status !== 'approved') {
            return redirect()->back()->withErrors([
                'error' => 'Only approved track requests can be marked as played.',
            ]);
        }

        $trackRequest->update([
            'status' => 'played',
            'played_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Track request marked as played.');
    }
}
