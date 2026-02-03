<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\books;

class BooksController extends Controller
{
    // List all books
    public function index()
    {
        return response()->json(books::all());
    }

    // Add a new book
    public function store(Request $request)
    {
        $book = books::create([
            'title' => $request->title,
            'author' => $request->author,
            'year' => $request->year,
        ]);

        return response()->json([
            'message' => 'Book added successfully',
            'book' => $book
        ], 201);
    }

    // Get a single book
    public function show($id)
    {
        $book = books::find($id);

        if (!$book) {
            return response()->json(['message' => 'Book not found'], 404);
        }

        return response()->json($book, 200);
    }

    // Update a book
    public function update(Request $request, $id)
    {
        $book = books::find($id);

        if (!$book) {
            return response()->json(['message' => 'Book not found'], 404);
        }

        $book->update([
            'title' => $request->title,
            'author' => $request->author,
            'year' => $request->year,
        ]);

        return response()->json([
            'message' => 'Book updated successfully',
            'book' => $book
        ], 200);
    }

    // Delete a book
    public function destroy($id)
    {
        $book = books::find($id);

        if (!$book) {
            return response()->json(['message' => 'Book not found'], 404);
        }

        $book->delete();

        return response()->json(['message' => 'Book deleted successfully'], 200);
    }
}
