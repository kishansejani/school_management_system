<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Division;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DivisionController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $divisions = Division::with(['standard', 'classTeacher:id,name'])
            ->when($request->filled('standard_id'), fn ($q) => $q->where('standard_id', $request->integer('standard_id')))
            ->orderBy('standard_id')
            ->orderBy('name')
            ->get();

        return response()->json(['data' => $divisions]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'standard_id' => ['required', 'exists:standards,id'],
            'name' => ['required', 'string', 'max:32'],
            'capacity' => ['sometimes', 'integer', 'min:1', 'max:200'],
            'class_teacher_id' => ['nullable', 'exists:users,id'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $division = Division::create($validated);

        return response()->json(['data' => $division->load(['standard', 'classTeacher:id,name'])], 201);
    }

    public function update(Request $request, Division $division): JsonResponse
    {
        $validated = $request->validate([
            'standard_id' => ['sometimes', 'exists:standards,id'],
            'name' => ['sometimes', 'string', 'max:32'],
            'capacity' => ['sometimes', 'integer', 'min:1', 'max:200'],
            'class_teacher_id' => ['nullable', 'exists:users,id'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $division->update($validated);

        return response()->json(['data' => $division->fresh()->load(['standard', 'classTeacher:id,name'])]);
    }

    public function destroy(Division $division): JsonResponse
    {
        $division->delete();

        return response()->json(['message' => 'Division deleted.']);
    }
}
