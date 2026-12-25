<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\BookIssue;
use App\Models\LibraryBook;
use App\Models\Transport;
use App\Models\Vehicle;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TransportLibraryController extends Controller
{
    public function transportIndex(): JsonResponse
    {
        return response()->json([
            'vehicles' => Vehicle::all(),
            'routes' => Transport::with(['vehicle', 'student:id,first_name,last_name'])->get(),
        ]);
    }

    public function libraryBooks(): JsonResponse
    {
        return response()->json(['data' => LibraryBook::orderBy('title')->paginate(20)]);
    }

    public function issueBook(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'library_book_id' => ['required', 'exists:library_books,id'],
            'student_id' => ['required', 'exists:students,id'],
            'due_date' => ['required', 'date', 'after_or_equal:today'],
        ]);

        $book = LibraryBook::findOrFail($validated['library_book_id']);
        if ($book->available_copies < 1) {
            return response()->json(['message' => 'No copies available.'], 422);
        }

        $issue = BookIssue::create([
            'library_book_id' => $book->id,
            'student_id' => $validated['student_id'],
            'issue_date' => now()->toDateString(),
            'due_date' => $validated['due_date'],
            'status' => 'issued',
        ]);

        $book->decrement('available_copies');

        return response()->json(['data' => $issue], 201);
    }
}
