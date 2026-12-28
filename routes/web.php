<?php

use App\Http\Controllers\Admin\DishController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use App\Models\Dish;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', [MenuController::class, 'index'])->name('menu.index');
Route::get('/plats/{dish}', [MenuController::class, 'show'])->name('menu.show');

Route::get('/panier', [CartController::class, 'index'])->name('cart.index');
Route::post('/panier/ajouter/{dish}', [CartController::class, 'add'])->name('cart.add');
Route::post('/panier/vider', [CartController::class, 'clear'])->name('cart.clear');

Route::middleware('auth')->group(function () {
    Route::get('/commandes', [OrderController::class, 'index'])->name('orders.index');
    Route::post('/commandes', [OrderController::class, 'store'])->name('orders.store');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        abort_unless(auth()->user()->role === 'admin', 403);

        return redirect()->route('admin.orders.index');
    })->name('dashboard');

    Route::get('/commandes', function () {
        abort_unless(auth()->user()->role === 'admin', 403);

        return app(AdminOrderController::class)->index();
    })->name('orders.index');

    Route::patch('/commandes/{order}/statut', function (Request $request, Order $order) {
        abort_unless(auth()->user()->role === 'admin', 403);

        return app(AdminOrderController::class)->updateStatus($request, $order);
    })->name('orders.updateStatus');

    Route::get('/plats', function () {
        abort_unless(auth()->user()->role === 'admin', 403);

        return app(DishController::class)->index();
    })->name('dishes.index');

    Route::patch('/plats/{dish}/toggle', function (Dish $dish) {
        abort_unless(auth()->user()->role === 'admin', 403);

        return app(DishController::class)->toggle($dish);
    })->name('dishes.toggle');
});