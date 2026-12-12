<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderItemController extends Controller
{
    public function add_order_item(Request $request)
    {
        $request->validate([
            'book_id' => 'required|integer',
            'quantity' => 'required|integer',
        ]);

        $orderItem = \App\Models\OrderItem::create([
            'order_id' => Order::latest()->first()->id,
            'book_id' => $request['book_id'],
            'quantity' => $request['quantity'],
        ]);

        return response()->json([
            'message' => 'Order item added successfully',
            'order_item' => $orderItem
        ]);
    }
}
