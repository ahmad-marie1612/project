<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Notifications\NotificationBuy;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function pin_order(Request $request)
    {
        $data = $request->validate([
            'delivery_address' => 'nullable|string|max:255',
            'payment_info' => 'nullable|string|max:255',
        ]);

        $order = DB::transaction(function () use ($request, $data) {
            $order = Order::where('user_id', $request->user()->id)
                ->where('status', 'not pinned')
                ->lockForUpdate()
                ->first();

            if (! $order) {
                throw ValidationException::withMessages([
                    'order' => 'No active order found.',
                ]);
            }

            $items = OrderItem::where('order_id', $order->id)
                ->lockForUpdate()
                ->get();

            if ($items->isEmpty()) {
                throw ValidationException::withMessages([
                    'order' => 'The order must contain at least one book.',
                ]);
            }

            foreach ($items as $item) {
                $book = Book::whereKey($item->book_id)->lockForUpdate()->first();

                if (! $book || $book->quantity < $item->quantity) {
                    throw ValidationException::withMessages([
                        'quantity' => 'One or more books do not have enough available quantity.',
                    ]);
                }
            }

            $order->update([
                'status' => 'preparing',
                'total_price' => $items->sum('price'),
                'delivery_address' => $data['delivery_address'] ?? $request->user()->address,
                'payment_info' => $data['payment_info'] ?? null,
            ]);

            Order::create([
                'user_id' => $request->user()->id,
                'status' => 'not pinned',
                'payment_status' => 'unpaid',
                'delivery_address' => null,
                'payment_info' => null,
                'total_price' => 0,
            ]);

            return $order;
        });

        $admins = User::where('role', 'admin')->get();
        if ($admins->isNotEmpty()) {
            $message = 'User '.$request->user()->name.' pinned an order with total price '.$order->total_price;
            Notification::send($admins, new NotificationBuy($request->user()->name, $message));
        }

        return response()->json([
            'message' => 'Order pinned successfully',
            'order' => $order,
        ]);
    }

    public function get_orders(Request $request)
    {
        $orders = Order::with(['user', 'items.book'])
            ->latest()
            ->paginate($request->integer('per_page', 20));

        return response()->json($orders);
    }

    public function update_status(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => 'required|in:preparing,sent,received',
        ]);

        $order = DB::transaction(function () use ($order, $data) {
            $order = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();

            $allowedTransitions = [
                'preparing' => ['preparing', 'sent'],
                'sent' => ['sent', 'received'],
                'received' => ['received'],
            ];

            if (! in_array($data['status'], $allowedTransitions[$order->status] ?? [], true)) {
                throw ValidationException::withMessages([
                    'status' => 'The requested status transition is not allowed.',
                ]);
            }

            if ($data['status'] === 'sent' && $order->status !== 'sent') {
                foreach ($order->items()->lockForUpdate()->get() as $item) {
                    $book = Book::whereKey($item->book_id)->lockForUpdate()->firstOrFail();

                    if ($book->quantity < $item->quantity) {
                        throw ValidationException::withMessages([
                            'status' => 'The book '.$book->title.' does not have enough quantity.',
                        ]);
                    }

                    $book->decrement('quantity', $item->quantity);
                }
            }

            $order->update(['status' => $data['status']]);

            return $order;
        });

        return response()->json([
            'message' => 'Order status updated successfully',
            'order' => $order,
        ]);
    }

    public function update_payment_status(Request $request, Order $order)
    {
        $data = $request->validate([
            'payment_status' => 'required|in:unpaid,paid',
        ]);

        $order->update(['payment_status' => $data['payment_status']]);

        return response()->json([
            'message' => 'Payment status updated successfully',
            'order' => $order,
        ]);
    }

    public function orders_report(Request $request)
    {
        [$start, $end] = $this->reportRange($request);

        $orders = Order::whereBetween('created_at', [$start, $end]);
        $statusCounts = (clone $orders)
            ->selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');
        $paymentCounts = (clone $orders)
            ->selectRaw('payment_status, count(*) as count')
            ->groupBy('payment_status')
            ->pluck('count', 'payment_status');

        return response()->json([
            'from' => $start->toDateString(),
            'to' => $end->toDateString(),
            'orders_count' => (clone $orders)->count(),
            'total_price' => (clone $orders)->sum('total_price'),
            'by_status' => $statusCounts,
            'by_payment_status' => $paymentCounts,
        ]);
    }

    public function borrowing_report(Request $request)
    {
        [$start, $end] = $this->reportRange($request);

        $items = OrderItem::whereHas('order', function ($query) use ($start, $end) {
            $query->whereBetween('created_at', [$start, $end]);
        });

        $byBook = (clone $items)
            ->selectRaw('book_id, count(*) as borrowing_count, sum(quantity) as borrowed_quantity')
            ->groupBy('book_id')
            ->with('book')
            ->get()
            ->map(fn ($item) => [
                'book_id' => $item->book_id,
                'title' => $item->book?->title,
                'borrowing_count' => (int) $item->borrowing_count,
                'borrowed_quantity' => (int) $item->borrowed_quantity,
            ]);

        return response()->json([
            'from' => $start->toDateString(),
            'to' => $end->toDateString(),
            'borrowings_count' => (clone $items)->count(),
            'borrowed_quantity' => (clone $items)->sum('quantity'),
            'by_book' => $byBook,
        ]);
    }

    public function get_items_orders_preparing(Request $request)
    {
        return $this->get_items_by_status($request, 'preparing');
    }

    public function get_items_orders_sent(Request $request)
    {
        return $this->get_items_by_status($request, 'sent');
    }

    public function get_items_orders_not_pinned(Request $request)
    {
        return $this->get_items_by_status($request, 'not pinned');
    }

    public function get_items_orders_received(Request $request)
    {
        return $this->get_items_by_status($request, 'received');
    }

    private function get_items_by_status(Request $request, string $status)
    {
        $items = OrderItem::whereHas('order', function ($query) use ($request, $status) {
            $query->where('user_id', $request->user()->id)->where('status', $status);
        })->with('book')->get();

        return response()->json($items);
    }

    private function reportRange(Request $request): array
    {
        $data = $request->validate([
            'start_date' => 'nullable|date_format:Y-m-d',
            'end_date' => 'nullable|date_format:Y-m-d|after_or_equal:start_date',
        ]);

        return [
            Carbon::parse($data['start_date'] ?? now()->subDays(30)->toDateString())->startOfDay(),
            Carbon::parse($data['end_date'] ?? now()->toDateString())->endOfDay(),
        ];
    }
}
