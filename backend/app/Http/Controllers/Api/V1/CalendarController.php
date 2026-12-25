<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\CalendarEvent;
use App\Models\Holiday;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CalendarController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'holidays' => Holiday::where('is_published', true)->orderBy('start_date')->get(),
            'events' => CalendarEvent::where('is_published', true)->orderBy('start_datetime')->get(),
        ]);
    }

    public function storeHoliday(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:public,national,state,school,summer_vacation,winter_vacation,festival'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'description' => ['nullable', 'string'],
            'is_published' => ['sometimes', 'boolean'],
        ]);

        $holiday = Holiday::create($validated);

        return response()->json(['data' => $holiday], 201);
    }

    public function storeEvent(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'event_type' => ['required', 'in:exam,ptm,annual_function,sports,event,other'],
            'start_datetime' => ['required', 'date'],
            'end_datetime' => ['required', 'date', 'after_or_equal:start_datetime'],
            'description' => ['nullable', 'string'],
            'is_published' => ['sometimes', 'boolean'],
        ]);

        $event = CalendarEvent::create($validated);

        return response()->json(['data' => $event], 201);
    }
}
