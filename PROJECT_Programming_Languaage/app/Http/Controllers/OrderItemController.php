<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class OrderItemController extends Controller
{
    public function add_order_item(Request $request)
    {
        $request->validate([
            'book_id' => 'required|integer',
            'quantity' => 'required|integer',
            'return_date' => 'required|date',
        ]);
        if ($request['return_date'] < now()->toDateString()) {
            return response()->json([
                'message' => 'Return date must be in the future',
            ], 400);
        } else {
            $orderItem = OrderItem::create([
                'order_id' => Order::where('user_id', $request->user()->id)
                    ->where('status', 'not pinned')
                    ->value('id'),
                'book_id' => $request['book_id'],
                'quantity' => $request['quantity'],
                'price' =>  $request['quantity'] * Book::where('id', $request['book_id'])->value('price'),
                'return_date' => $request['return_date'],
            ]);

            return response()->json([
                'message' => 'Order item added successfully',
                'order_item' => $orderItem
            ]);
        }
    }
    public function get_count_book_ordering(Request $request)
    {
        $count = OrderItem::whereHas('order', function ($query) use ($request) {
            $query->where('user_id', $request->user()->id)->whereYear('created_at', now()->year)->whereMonth('created_at', now()->month);
        })->count();

        return response()->json(['count' => $count]);
    }
}
