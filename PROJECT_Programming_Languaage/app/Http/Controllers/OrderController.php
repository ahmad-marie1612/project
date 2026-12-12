<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function pin_order(Request $request)
    {
        $request->validate([
            'order_id' => 'required|integer',
        ]);

        $order = Order::find($request['order_id']);
        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        $order->status = 'not pinned';
        $order->save();
        $order_2 = Order::create([
            'user_id' => $request->user()->id,
            'status' => 'not pinned',
            'payment_status' => 'unpaid',
            'delivery_address' => $request['address'] ?? null,
            'payment_info' => null,
            'total_price' => 0,
        ]);
        return response()->json([
            'message' => 'Order pinned successfully',
            'order' => $order
        ]);
    }
}
