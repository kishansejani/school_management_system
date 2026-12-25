<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use App\Models\Message;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CommunicationController extends Controller
{
    public function notifications(Request $request): JsonResponse
    {
        return response()->json([
            'data' => AppNotification::where('user_id', $request->user()->id)
                ->orderByDesc('created_at')
                ->paginate(20),
        ]);
    }

    public function markNotificationRead(Request $request, AppNotification $notification): JsonResponse
    {
        if ($notification->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $notification->update(['read_at' => now()]);

        return response()->json(['data' => $notification]);
    }

    public function messages(Request $request): JsonResponse
    {
        $userId = $request->user()->id;

        $messages = Message::with(['sender:id,name', 'recipient:id,name'])
            ->where(fn ($q) => $q->where('sender_id', $userId)->orWhere('recipient_id', $userId))
            ->orderByDesc('created_at')
            ->paginate(25);

        return response()->json($messages);
    }

    public function sendMessage(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'recipient_id' => ['required', 'exists:users,id'],
            'student_id' => ['nullable', 'exists:students,id'],
            'body' => ['required', 'string'],
        ]);

        $msg = Message::create([
            'sender_id' => $request->user()->id,
            'recipient_id' => $validated['recipient_id'],
            'student_id' => $validated['student_id'] ?? null,
            'body' => $validated['body'],
        ]);

        return response()->json(['data' => $msg], 201);
    }
}
