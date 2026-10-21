<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;
use App\Models\Message;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

final class MessageController extends Controller
{
    public function index(Request $request): Response
    {
        $query = Message::with(['program', 'assignedUser']);

        // Search
        if ($request->has('search') && $request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('subject', 'like', '%'.$request->search.'%')
                    ->orWhere('content', 'like', '%'.$request->search.'%')
                    ->orWhere('sender_name', 'like', '%'.$request->search.'%')
                    ->orWhere('sender_email', 'like', '%'.$request->search.'%');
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

        // Filter by type
        if ($request->has('type') && $request->type && $request->type !== 'all') {
            $query->where('type', $request->type);
        }

        // Filter by priority
        if ($request->has('priority') && $request->priority && $request->priority !== 'all') {
            $query->where('priority', $request->priority);
        }

        // Filter by assigned user
        if ($request->has('assigned_to') && $request->assigned_to && $request->assigned_to !== 'all') {
            if ($request->assigned_to === 'unassigned') {
                $query->whereNull('assigned_to');
            } else {
                $query->where('assigned_to', $request->assigned_to);
            }
        }

        $messages = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

        return Inertia::render('Messages/Index', [
            'messages' => $messages,
            'filters' => $request->only(['search', 'program_id', 'status', 'type', 'priority', 'assigned_to']),
            'programs' => Program::select('id', 'name')->where('status', 'active')->get(),
            'users' => User::select('id', 'name')->get(),
        ]);
    }

    /**
     * Get latest messages for real-time updates
     */
    public function latest(Request $request): JsonResponse
    {
        $query = Message::with(['program', 'assignedUser']);

        // Get messages created after the last seen ID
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

        if ($request->has('type') && $request->type && $request->type !== 'all') {
            $query->where('type', $request->type);
        }

        if ($request->has('priority') && $request->priority && $request->priority !== 'all') {
            $query->where('priority', $request->priority);
        }

        if ($request->has('assigned_to') && $request->assigned_to && $request->assigned_to !== 'all') {
            if ($request->assigned_to === 'unassigned') {
                $query->whereNull('assigned_to');
            } else {
                $query->where('assigned_to', $request->assigned_to);
            }
        }

        $messages = $query->orderBy('created_at', 'desc')->limit(50)->get();

        return response()->json([
            'messages' => $messages,
            'last_id' => $messages->max('id') ?? $request->input('last_id', 0),
        ]);
    }

    public function show(Message $message): Response
    {
        $message->load(['program', 'assignedUser', 'replies.replier']);

        return Inertia::render('Messages/Show', [
            'message' => $message,
            'users' => User::select('id', 'name')->get(),
        ]);
    }

    public function updateStatus(Message $message, Request $request)
    {
        $validated = $request->validate([
            'status' => 'required|in:new,read,replied,archived',
        ]);

        $message->update($validated);

        return redirect()->back()->with('success', 'Message status updated successfully.');
    }

    public function assign(Message $message, Request $request)
    {
        $validated = $request->validate([
            'assigned_to' => 'nullable|exists:users,id',
        ]);

        $message->update($validated);

        return redirect()->back()->with('success', 'Message assigned successfully.');
    }

    public function reply(Message $message, Request $request)
    {
        $validated = $request->validate([
            'content' => 'required|string|min:1',
        ]);

        $reply = $message->replies()->create([
            'content' => $validated['content'],
            'replied_by' => Auth::id(),
        ]);

        // Update message status to 'replied' if it's not already
        if ($message->status !== 'replied') {
            $message->update(['status' => 'replied']);
        }

        return redirect()->back()->with('success', 'Reply sent successfully.');
    }
}
