<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\LeaveApplication;
use App\Models\LeaveApproval;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LeaveController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $leaves = LeaveApplication::with(['student:id,first_name,last_name', 'approvals.reviewer:id,name'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->orderByDesc('created_at')
            ->paginate($request->integer('per_page', 15));

        return response()->json($leaves);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'student_id' => ['nullable', 'exists:students,id'],
            'leave_type' => ['required', 'string', 'max:50'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'reason' => ['required', 'string'],
            'parent_remarks' => ['nullable', 'string'],
        ]);

        $validated['applicant_user_id'] = $request->user()->id;
        $validated['status'] = 'pending';

        $leave = LeaveApplication::create($validated);

        return response()->json(['data' => $leave], 201);
    }

    public function review(Request $request, LeaveApplication $leave): JsonResponse
    {
        $validated = $request->validate([
            'action' => ['required', 'in:approved,rejected,escalated,cancelled'],
            'remarks' => ['nullable', 'string'],
        ]);

        $updates = [];
        if ($validated['action'] === 'escalated') {
            $updates['escalated_to_principal'] = true;
        } else {
            $updates['status'] = $validated['action'];
        }

        $leave->update($updates);

        LeaveApproval::create([
            'leave_application_id' => $leave->id,
            'reviewer_id' => $request->user()->id,
            'action' => $validated['action'],
            'remarks' => $validated['remarks'] ?? null,
            'acted_at' => now(),
        ]);

        return response()->json(['data' => $leave->fresh('approvals')]);
    }
}
