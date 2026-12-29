<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderItemController extends Controller
{
    public function add_order_item(Request $request)
    {
        $data = $request->validate([
            'book_id' => 'required|integer|exists:books,id',
            'quantity' => 'required|integer|min:1',
            'return_date' => 'required|date|after_or_equal:today',
        ]);

        $orderItem = DB::transaction(function () use ($request, $data) {
            $order = Order::where('user_id', $request->user()->id)
                ->where('status', 'not pinned')
                ->lockForUpdate()
                ->first();

            if (! $order) {
                throw ValidationException::withMessages([
                    'order' => 'No active order found.',
                ]);
            }

            $book = Book::whereKey($data['book_id'])->lockForUpdate()->firstOrFail();

            if ($book->quantity < $data['quantity']) {
                throw ValidationException::withMessages([
                    'quantity' => 'The requested quantity exceeds available stock.',
                ]);
            }

            return OrderItem::create([
                'order_id' => $order->id,
                'book_id' => $book->id,
                'quantity' => $data['quantity'],
                'price' => $data['quantity'] * $book->price,
                'return_date' => $data['return_date'],
            ]);
        });

        return response()->json([
            'message' => 'Order item added successfully',
            'order_item' => $orderItem,
        ]);
    }
    public function get_count_book_ordering(Request $request)
    {
        $count = OrderItem::whereHas('order', function ($query) use ($request) {
            $query->where('user_id', $request->user()->id)->whereYear('created_at', now()->year)->whereMonth('created_at', now()->month);
        })->count();

        return response()->json(['count' => $count]);
    }
}
