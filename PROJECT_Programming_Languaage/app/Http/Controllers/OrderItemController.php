<?php

namespace App\Http\Controllers;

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
        ]);

        $orderItem = OrderItem::create([
            'order_id' => Order::where('user_id', $request->user()->id)
                ->where('status', 'not pinned')
                ->value('id'),
            'book_id' => $request['book_id'],
            'quantity' => $request['quantity'],
            'price' =>  $request['quantity'] * \App\Models\Book::where('id', $request['book_id'])->value('price'),
            'return_date' => '2026-12-13 10:26:31', //تاريخ ارجاع الكتاب
        ]);

        return response()->json([
            'message' => 'Order item added successfully',
            'order_item' => $orderItem
        ]);
    }
}
