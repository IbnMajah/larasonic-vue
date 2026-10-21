<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Models\SocialMediaLink;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

final class ApiSocialMediaLinkController extends Controller
{
    /**
     * Get all active social media links
     */
    public function index(): JsonResponse
    {
        $links = SocialMediaLink::where('status', 'active')
            ->orderBy('order')
            ->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Social media links retrieved successfully',
            'data' => $links,
        ]);
    }

    /**
     * Get social media links for a specific program
     */
    public function show(int $programId): JsonResponse
    {
        $links = SocialMediaLink::where('status', 'active')
            ->where('program_id', $programId)
            ->orderBy('order')
            ->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Social media links retrieved successfully',
            'data' => $links,
        ]);
    }
}
