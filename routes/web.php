<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RestockController;
use App\Http\Controllers\SettingsController;
use App\Http\Middleware\RequireAuth;
use Illuminate\Support\Facades\Route;

// Auth routes (no middleware)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// All protected routes
Route::middleware(RequireAuth::class)->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('products', ProductController::class);
    Route::get('/products/{product}/image', [ProductController::class, 'serveImage'])->name('products.image');

    Route::resource('orders', OrderController::class)->only(['index', 'create', 'store', 'show', 'destroy']);
    Route::get('/orders/{order}/invoice', [OrderController::class, 'invoice'])->name('orders.invoice');

    Route::get('/restock', [RestockController::class, 'index'])->name('restock.index');
    Route::get('/restock/create', [RestockController::class, 'create'])->name('restock.create');
    Route::post('/restock', [RestockController::class, 'store'])->name('restock.store');
    Route::post('/restock/{log}/arrive', [RestockController::class, 'arrive'])->name('restock.arrive');

    Route::get('/clients', [ClientController::class, 'index'])->name('clients.index');
    Route::get('/clients/{name}', [ClientController::class, 'show'])->name('clients.show');

    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings', [SettingsController::class, 'update'])->name('settings.update');
    Route::post('/settings/password', [SettingsController::class, 'changePassword'])->name('settings.password');

    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::post('/chat', [ChatController::class, 'ask'])->name('chat.ask');
});
