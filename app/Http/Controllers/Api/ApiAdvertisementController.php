<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Models\Advertisement;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

final class ApiAdvertisementController extends Controller
{
    /**
     * Get all active advertisements
     */
    public function index(): JsonResponse
    {
        $now = now();

        $advertisements = Advertisement::where('status', 'active')
            ->where(function ($query) use ($now) {
                $query->whereNull('start_date')
                    ->orWhere('start_date', '<=', $now);
            })
            ->where(function ($query) use ($now) {
                $query->whereNull('end_date')
                    ->orWhere('end_date', '>=', $now);
            })
            ->orderBy('priority')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Advertisements retrieved successfully',
            'data' => $advertisements,
        ]);
    }

    /**
     * Get advertisements for a specific program
     */
    public function show(int $programId): JsonResponse
    {
        $now = now();

        $advertisements = Advertisement::where('status', 'active')
            ->whereHas('programs', function ($query) use ($programId) {
                $query->where('programs.id', $programId);
            })
            ->where(function ($query) use ($now) {
                $query->whereNull('start_date')
                    ->orWhere('start_date', '<=', $now);
            })
            ->where(function ($query) use ($now) {
                $query->whereNull('end_date')
                    ->orWhere('end_date', '>=', $now);
            })
            ->orderBy('priority')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Advertisements retrieved successfully',
            'data' => $advertisements,
        ]);
    }
}
