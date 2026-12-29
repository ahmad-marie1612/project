<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderItemController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::post('/login', [UserController::class, 'login']);
Route::post('/register', [UserController::class, 'register']);
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [UserController::class, 'logout']);
});
Route::post('/language', [UserController::class, 'language']);
Route::get('/books', [BookController::class, 'get_books']);
Route::get('/books/{book}', [BookController::class, 'get_book']);
Route::get('/search', [BookController::class, 'search']);
Route::get('/book_type', [BookController::class, 'get_book_type']);
Route::post('/add_favorite', [FavoriteController::class, 'add_favorite'])->middleware('auth:sanctum');
Route::get('/favorites', [FavoriteController::class, 'get_favorites'])->middleware('auth:sanctum');
Route::delete('/remove_favorite', [FavoriteController::class, 'remove_favorite'])->middleware('auth:sanctum');
Route::get('/count_favorites', [FavoriteController::class, 'get_count_favorites']);
Route::get('/types', [\App\Http\Controllers\TypeController::class, 'get_types']);
Route::post('/pin_order', [OrderController::class, 'pin_order'])->middleware('auth:sanctum');
Route::post('/add_order_item', [OrderItemController::class, 'add_order_item'])->middleware('auth:sanctum');
Route::get('/order_items_1', [OrderController::class, 'get_items_orders_not_pinned'])->middleware('auth:sanctum');
Route::get('/order_items_2', [OrderController::class, 'get_items_orders_preparing'])->middleware('auth:sanctum');
Route::get('/order_items_3', [OrderController::class, 'get_items_orders_sent'])->middleware('auth:sanctum');
Route::get('/order_items_4', [OrderController::class, 'get_items_orders_received'])->middleware('auth:sanctum');
Route::get('/count_book_ardering', [OrderItemController::class, 'get_count_book_ordering'])->middleware('auth:sanctum');

Route::middleware(['auth:sanctum', 'admin'])->prefix('admin')->group(function () {
    Route::post('/books', [BookController::class, 'add_book']);
    Route::get('/orders', [OrderController::class, 'get_orders']);
    Route::patch('/orders/{order}/status', [OrderController::class, 'update_status']);
    Route::patch('/orders/{order}/payment', [OrderController::class, 'update_payment_status']);
    Route::get('/reports/orders', [OrderController::class, 'orders_report']);
    Route::get('/reports/borrowing', [OrderController::class, 'borrowing_report']);
});
