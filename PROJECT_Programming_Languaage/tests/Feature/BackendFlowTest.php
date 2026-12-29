<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Order;
use App\Models\Type;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class BackendFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_borrower_can_pin_order_and_admin_sending_deducts_stock_once(): void
    {
        $borrower = $this->createUser('borrower');
        $admin = $this->createUser('admin');
        $book = $this->createBook(5);
        Order::create([
            'user_id' => $borrower->id,
            'status' => 'not pinned',
            'payment_status' => 'unpaid',
            'total_price' => 0,
        ]);

        Sanctum::actingAs($borrower);
        $this->postJson('/api/add_order_item', [
            'book_id' => $book->id,
            'quantity' => 2,
            'return_date' => now()->addWeek()->toDateString(),
        ])->assertOk()
            ->assertJsonPath('order_item.return_date', now()->addWeek()->toDateString());

        $this->postJson('/api/pin_order', [
            'delivery_address' => 'Test address',
            'payment_info' => 'Cash',
        ])->assertOk()
            ->assertJsonPath('order.status', 'preparing')
            ->assertJsonPath('order.total_price', 30);

        $order = Order::where('user_id', $borrower->id)
            ->where('status', 'preparing')
            ->firstOrFail();

        Sanctum::actingAs($admin);
        $this->patchJson("/api/admin/orders/{$order->id}/status", [
            'status' => 'sent',
        ])->assertOk();

        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'quantity' => 3,
        ]);

        $this->patchJson("/api/admin/orders/{$order->id}/status", [
            'status' => 'sent',
        ])->assertOk();

        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'quantity' => 3,
        ]);
    }

    public function test_borrower_cannot_add_a_book(): void
    {
        $borrower = $this->createUser('borrower');
        $type = Type::create(['name_ar' => 'برمجة', 'name_en' => 'Programming']);

        Sanctum::actingAs($borrower);
        $this->postJson('/api/admin/books', [
            'title' => 'Test Book',
            'author' => 'Test Author',
            'quantity' => 2,
            'price' => 10,
            'description' => 'Test description',
            'name_type' => $type->name_en,
        ])->assertForbidden();
    }

    public function test_admin_reports_return_time_bounded_results(): void
    {
        $admin = $this->createUser('admin');
        $borrower = $this->createUser('borrower');
        $book = $this->createBook(5);
        $order = Order::create([
            'user_id' => $borrower->id,
            'status' => 'preparing',
            'payment_status' => 'unpaid',
            'total_price' => 15,
        ]);
        $order->items()->create([
            'book_id' => $book->id,
            'quantity' => 1,
            'price' => 15,
            'return_date' => now()->addWeek()->toDateString(),
        ]);

        Sanctum::actingAs($admin);
        $this->getJson('/api/admin/reports/orders?start_date='.now()->subDay()->toDateString().'&end_date='.now()->toDateString())
            ->assertOk()
            ->assertJsonPath('orders_count', 1);

        $this->getJson('/api/admin/reports/borrowing?start_date='.now()->subDay()->toDateString().'&end_date='.now()->toDateString())
            ->assertOk()
            ->assertJsonPath('borrowings_count', 1)
            ->assertJsonPath('borrowed_quantity', 1);
    }

    private function createUser(string $role): User
    {
        return User::create([
            'name' => ucfirst($role).' User',
            'phone' => $role === 'admin' ? '0999999999' : '0911111111',
            'password' => 'password123',
            'role' => $role,
            'address' => 'Test address',
        ]);
    }

    private function createBook(int $quantity): Book
    {
        $type = Type::create([
            'name_ar' => 'برمجة',
            'name_en' => 'Programming',
        ]);

        return Book::create([
            'type_id' => $type->id,
            'title' => 'Test Book',
            'author' => 'Test Author',
            'quantity' => $quantity,
            'price' => 15,
            'description' => 'Test description',
        ]);
    }
}
