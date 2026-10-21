<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Models\TrackRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

final class ApiTrackRequestController extends Controller
{
    /**
     * Submit a track request
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'program_id' => 'required|exists:programs,id',
            'track_title' => 'required|string|max:255',
            'artist' => 'required|string|max:255',
            'requester_name' => 'nullable|string|max:255',
            'requester_email' => 'nullable|email|max:255',
            'device_id' => 'required|string',
            'priority' => 'nullable|in:low,medium,high',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $deviceId = $request->device_id;
        $programId = $request->program_id;

        // Check request limit: 5 requests per device per program
        $recentRequests = TrackRequest::where('device_id', $deviceId)
            ->where('program_id', $programId)
            ->where('requested_at', '>=', now()->subHours(2))
            ->count();

        if ($recentRequests >= 5) {
            return response()->json([
                'status' => 'error',
                'message' => 'Maximum of 5 track requests per program allowed within 2 hours',
            ], 429);
        }

        $trackRequest = TrackRequest::create([
            'program_id' => $programId,
            'track_title' => $request->track_title,
            'artist' => $request->artist,
            'requester_name' => $request->requester_name,
            'requester_email' => $request->requester_email,
            'device_id' => $deviceId,
            'status' => 'pending',
            'priority' => $request->priority ?? 'medium',
            'requested_at' => now(),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Track request submitted successfully',
            'data' => $trackRequest->load('program'),
        ], 201);
    }

    /**
     * Get track request status
     */
    public function status(int $id): JsonResponse
    {
        $trackRequest = TrackRequest::with('program')->find($id);

        if (! $trackRequest) {
            return response()->json([
                'status' => 'error',
                'message' => 'Track request not found',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Track request status retrieved successfully',
            'data' => $trackRequest,
        ]);
    }
}
