<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function pin_order(Request $request)
    {

        $order = Order::where('user_id', $request->user()->id)->where('status', 'not pinned')->first();
        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        $order->status = 'preparing';
        $order->save();
        $order->total_price = 0;
        $order_items = OrderItem::where('order_id', $order->id)->get();
        foreach ($order_items as $item) {
            $book = Book::find($item->book_id);
            if ($book) {
                $order->total_price += $item->price;
            }
        }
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
