<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\ClassAssignment;
use App\Models\Teacher;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'data' => Teacher::with('user:id,name,email,phone')->orderBy('employee_id')->get(),
        ]);
    }

    public function assignments(Request $request): JsonResponse
    {
        $assignments = ClassAssignment::with(['division.standard', 'subject', 'teacher.user:id,name'])
            ->when($request->filled('teacher_id'), fn ($q) => $q->where('teacher_id', $request->integer('teacher_id')))
            ->when($request->filled('division_id'), fn ($q) => $q->where('division_id', $request->integer('division_id')))
            ->get();

        return response()->json(['data' => $assignments]);
    }
}
