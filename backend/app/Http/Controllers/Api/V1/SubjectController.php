<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $subjects = Subject::with('standard:id,name')
            ->when($request->filled('standard_id'), fn ($q) => $q->where('standard_id', $request->integer('standard_id')))
            ->orderBy('name')
            ->get();

        return response()->json(['data' => $subjects]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'standard_id' => ['nullable', 'exists:standards,id'],
            'name' => ['required', 'string', 'max:100'],
            'code' => ['required', 'string', 'max:32'],
            'type' => ['sometimes', 'in:theory,practical,both'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $subject = Subject::create($validated);

        return response()->json(['data' => $subject->load('standard:id,name')], 201);
    }

    public function update(Request $request, Subject $subject): JsonResponse
    {
        $validated = $request->validate([
            'standard_id' => ['nullable', 'exists:standards,id'],
            'name' => ['sometimes', 'string', 'max:100'],
            'code' => ['sometimes', 'string', 'max:32'],
            'type' => ['sometimes', 'in:theory,practical,both'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $subject->update($validated);

        return response()->json(['data' => $subject->fresh()->load('standard:id,name')]);
    }

    public function destroy(Subject $subject): JsonResponse
    {
        $subject->delete();

        return response()->json(['message' => 'Subject deleted.']);
    }
}
