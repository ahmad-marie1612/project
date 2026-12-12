<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use Illuminate\Http\Request;
use Ramsey\Uuid\Type\Integer;

class FavoriteController extends Controller
{
    public function add_favorite(Request $request)
    {
        $request->validate([
            'book_id' => 'required|integer',
        ]);

        $favorite = Favorite::create([
            'user_id' => $request->user()->id,
            'book_id' => $request['book_id'],
        ]);

        return response()->json([
            'message' => 'Book added to favorites successfully',
            'favorite' => $favorite
        ]);
    }
    public function get_favorites(Request $request)
    {
        $favorites = Favorite::where('user_id', $request->user()->id)->get();
        return response()->json($favorites);
    }
    public function remove_favorite(Request $request)
    {
        $favorite = Favorite::where('user_id', $request->user()->id)->where('book_id', $request['book_id'])->first();

        if (!$favorite) {
            return response()->json(['message' => 'Favorite not found'], 404);
        }

        $favorite->delete();

        return response()->json(['message' => 'Book removed from favorites successfully']);
    }
    public function get_count_favorites(Request $request)
    {
        $count = Favorite::where('book_id', $request['book_id'])->count();
        return $count;
    }
}
