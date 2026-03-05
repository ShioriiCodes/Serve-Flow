<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KitchenController;
use App\Http\Controllers\MenuItemController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TableController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing');
});

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add')->where('id', '[0-9]+');
Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove')->where('id', '[0-9]+');
Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update')->where('id', '[0-9]+');

Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
Route::post('/order/place', [OrderController::class, 'store'])->name('order.place');
Route::get('/order/success/{order}', [OrderController::class, 'success'])->name('order.success');
Route::get('/order/{order}', [OrderController::class, 'show'])->name('order.show');

Route::get('/dashboard', DashboardController::class)->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('categories', CategoryController::class)->names('admin.categories');
    Route::resource('menu-items', MenuItemController::class)->names('admin.menu-items');
    Route::get('orders', [OrderController::class, 'adminIndex'])->name('admin.orders.index');
    Route::get('tables', [TableController::class, 'index'])->name('admin.tables.index');
    Route::get('customers', [CustomerController::class, 'index'])->name('admin.customers.index');
    Route::get('reports', [ReportController::class, 'index'])->name('admin.reports.index');

    Route::get('kitchen', [KitchenController::class, 'index'])->name('kitchen');
    Route::post('kitchen/{order}/preparing', [KitchenController::class, 'preparing'])->name('kitchen.preparing');
    Route::post('kitchen/{order}/ready', [KitchenController::class, 'ready'])->name('kitchen.ready');
    Route::post('kitchen/{order}/complete', [KitchenController::class, 'complete'])->name('kitchen.complete');
});

require __DIR__.'/auth.php';
