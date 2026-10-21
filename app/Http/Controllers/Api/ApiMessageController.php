<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

final class ApiMessageController extends Controller
{
    /**
     * Submit a message
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'program_id' => 'required|exists:programs,id',
            'subject' => 'nullable|string|max:255',
            'content' => 'required|string',
            'message_type' => 'required|in:question,feedback,complaint,request,other',
            'priority' => 'nullable|in:low,medium,high',
            'sender_name' => 'nullable|string|max:255',
            'sender_email' => 'nullable|email|max:255',
            'sender_phone' => 'nullable|string|max:20',
            'device_id' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $message = Message::create([
            'program_id' => $request->program_id,
            'subject' => $request->subject,
            'content' => $request->content,
            'type' => $request->message_type,
            'priority' => $request->priority ?? 'medium',
            'sender_name' => $request->sender_name,
            'sender_email' => $request->sender_email,
            'sender_phone' => $request->sender_phone,
            'device_id' => $request->device_id,
            'status' => 'new',
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Message submitted successfully',
            'data' => $message->load('program'),
        ], 201);
    }

    /**
     * Get message status
     */
    public function status(int $id): JsonResponse
    {
        $message = Message::with(['program', 'replies'])->find($id);

        if (! $message) {
            return response()->json([
                'status' => 'error',
                'message' => 'Message not found',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Message status retrieved successfully',
            'data' => $message,
        ]);
    }
}
