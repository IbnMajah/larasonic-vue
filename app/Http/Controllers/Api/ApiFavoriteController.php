<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Models\ProgramFavorite;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

final class ApiFavoriteController extends Controller
{
    /**
     * Get all favorites for a device
     */
    public function index(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'device_id' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $favorites = ProgramFavorite::where('device_id', $request->device_id)
            ->with('program')
            ->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Favorites retrieved successfully',
            'data' => $favorites,
        ]);
    }

    /**
     * Add a program to favorites
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'program_id' => 'required|exists:programs,id',
            'device_id' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        // Check if already favorited
        $existing = ProgramFavorite::where('program_id', $request->program_id)
            ->where('device_id', $request->device_id)
            ->first();

        if ($existing) {
            return response()->json([
                'status' => 'success',
                'message' => 'Program already in favorites',
                'data' => $existing->load('program'),
            ]);
        }

        $favorite = ProgramFavorite::create([
            'program_id' => $request->program_id,
            'device_id' => $request->device_id,
            'notification_enabled' => true,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Program added to favorites successfully',
            'data' => $favorite->load('program'),
        ], 201);
    }

    /**
     * Remove a program from favorites
     */
    public function destroy(int $programId, Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'device_id' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $favorite = ProgramFavorite::where('program_id', $programId)
            ->where('device_id', $request->device_id)
            ->first();

        if (! $favorite) {
            return response()->json([
                'status' => 'error',
                'message' => 'Favorite not found',
            ], 404);
        }

        $favorite->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Program removed from favorites successfully',
        ]);
    }

    /**
     * Update favorite settings (notification preferences)
     */
    public function update(int $programId, Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'device_id' => 'required|string',
            'notification_enabled' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $favorite = ProgramFavorite::where('program_id', $programId)
            ->where('device_id', $request->device_id)
            ->first();

        if (! $favorite) {
            return response()->json([
                'status' => 'error',
                'message' => 'Favorite not found',
            ], 404);
        }

        $favorite->update([
            'notification_enabled' => $request->notification_enabled,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Favorite settings updated successfully',
            'data' => $favorite->load('program'),
        ]);
    }

    /**
     * Check if a program is favorited
     */
    public function show(int $programId, Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'device_id' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $isFavorite = ProgramFavorite::where('program_id', $programId)
            ->where('device_id', $request->device_id)
            ->exists();

        return response()->json([
            'status' => 'success',
            'message' => 'Favorite status retrieved successfully',
            'is_favorite' => $isFavorite,
        ]);
    }
}
