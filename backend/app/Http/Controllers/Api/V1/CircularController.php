<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Acknowledgement;
use App\Models\Circular;
use App\Models\CircularTarget;
use App\Models\ParentProfile;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CircularController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'data' => Circular::with(['targets', 'creator:id,name'])->orderByDesc('published_at')->paginate(15),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['sometimes', 'in:circular,notice,holiday,exam,event,policy'],
            'body' => ['required', 'string'],
            'requires_acknowledgement' => ['sometimes', 'boolean'],
            'ack_deadline' => ['nullable', 'date'],
            'target_type' => ['sometimes', 'in:all,standard,division,student'],
            'target_id' => ['nullable', 'integer'],
        ]);

        $circular = Circular::create([
            'created_by' => $request->user()->id,
            'title' => $validated['title'],
            'category' => $validated['category'] ?? 'circular',
            'body' => $validated['body'],
            'requires_acknowledgement' => $validated['requires_acknowledgement'] ?? true,
            'ack_deadline' => $validated['ack_deadline'] ?? null,
            'published_at' => now(),
        ]);

        CircularTarget::create([
            'circular_id' => $circular->id,
            'target_type' => $validated['target_type'] ?? 'all',
            'target_id' => $validated['target_id'] ?? null,
        ]);

        return response()->json(['data' => $circular->load('targets')], 201);
    }

    public function acknowledge(Request $request, Circular $circular): JsonResponse
    {
        $validated = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
        ]);

        $parent = ParentProfile::where('user_id', $request->user()->id)->firstOrFail();

        $ack = Acknowledgement::updateOrCreate(
            [
                'circular_id' => $circular->id,
                'parent_id' => $parent->id,
                'student_id' => $validated['student_id'],
            ],
            [
                'status' => 'acknowledged',
                'acknowledged_at' => now(),
            ]
        );

        return response()->json(['message' => 'Circular acknowledged.', 'data' => $ack]);
    }

    public function report(Circular $circular): JsonResponse
    {
        $acks = $circular->acknowledgements()->with(['parent.user:id,name', 'student:id,first_name,last_name'])->get();

        return response()->json([
            'circular_id' => $circular->id,
            'total_acknowledged' => $acks->where('status', 'acknowledged')->count(),
            'records' => $acks,
        ]);
    }
}
