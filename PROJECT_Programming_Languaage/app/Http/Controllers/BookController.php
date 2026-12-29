<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Type;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class BookController extends Controller
{
    public function add_book(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'author' => 'required|string',
            'quantity' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
            'description' => 'required|string',
            'image' => 'nullable|string',
            'name_type' => 'required|string',
        ]);
        $typeId = Type::where('name_ar', $request['name_type'])
            ->orWhere('name_en', $request['name_type'])
            ->value('id');

        if (! $typeId) {
            throw ValidationException::withMessages([
                'name_type' => 'The selected category does not exist.',
            ]);
        }

        $book = Book::create([
            'title' => $request['title'],
            'author' => $request['author'],
            'quantity' => $request['quantity'],
            'price' => $request['price'],
            // 'rating' => ,
            'type_id' => $typeId,
            'description' => $request['description'],
            'image' => $request['image'] ?? null,
        ]);
        return response()->json([
            'message' => 'Book added successfully',
            'book' => $book
        ]);
    }
    public function get_books()
    {
        $books = Book::all();
        return response()->json($books);
    }
    public function get_book(Book $book)
    {
        return response()->json($book->load('type'));
    }
    public function search(Request $request)
    {
        $query = $request->validate([
            'query' => 'required|string|min:1',
        ])['query'];
        $books = Book::where('title', 'like', "%$query%")
            ->orWhere('author', 'like', "%$query%")
            ->get();
        return response()->json($books);
    }
    public function get_book_type(Request $request)
    {
        $type = $request->input('type');
        $typeId = Type::where('name_ar', $type)->orWhere('name_en', $type)->value('id');
        $books = Book::where('type_id', $typeId)->get();
        return response()->json($books);
    }
}
