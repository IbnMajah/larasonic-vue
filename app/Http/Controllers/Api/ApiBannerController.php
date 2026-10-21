<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Models\Banner;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

final class ApiBannerController extends Controller
{
    /**
     * Get all active banners
     */
    public function index(): JsonResponse
    {
        $now = now();

        $banners = Banner::where('status', 'active')
            ->where(function ($query) use ($now) {
                $query->whereNull('start_date')
                    ->orWhere('start_date', '<=', $now);
            })
            ->where(function ($query) use ($now) {
                $query->whereNull('end_date')
                    ->orWhere('end_date', '>=', $now);
            })
            ->orderBy('display_order')
            ->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Banners retrieved successfully',
            'data' => $banners,
        ]);
    }

    /**
     * Get banners for a specific program
     */
    public function show(int $programId): JsonResponse
    {
        $now = now();

        $banners = Banner::where('status', 'active')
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
            ->orderBy('display_order')
            ->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Banners retrieved successfully',
            'data' => $banners,
        ]);
    }
}
