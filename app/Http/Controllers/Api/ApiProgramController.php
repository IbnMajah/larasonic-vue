<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Models\Program;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

final class ApiProgramController extends Controller
{
    /**
     * Get all active programs
     */
    public function index(): JsonResponse
    {
        $programs = Program::where('status', 'active')
            ->with(['schedules', 'socialMediaLinks' => function ($query) {
                $query->where('status', 'active');
            }])
            ->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Programs retrieved successfully',
            'data' => $programs,
        ]);
    }

    /**
     * Get a specific program by ID
     */
    public function show(int $id): JsonResponse
    {
        $program = Program::where('status', 'active')
            ->where('id', $id)
            ->with(['schedules', 'socialMediaLinks' => function ($query) {
                $query->where('status', 'active');
            }])
            ->first();

        if (! $program) {
            return response()->json([
                'status' => 'error',
                'message' => 'Program not found',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Program retrieved successfully',
            'data' => $program,
        ]);
    }
}
