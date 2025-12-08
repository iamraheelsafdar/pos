<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\AuthController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::middleware(['web.auth'])->prefix('dashboard')->name('dashboard.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Web\DashboardController::class, 'index'])->name('index');

    // Orders
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Web\OrderController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\Web\OrderController::class, 'create'])->name('create');
        Route::get('/{id}', [\App\Http\Controllers\Web\OrderController::class, 'show'])->name('show');
    });

    // Items
    Route::prefix('items')->name('items.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Web\ItemController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\Web\ItemController::class, 'create'])->name('create');
        Route::get('/{id}', [\App\Http\Controllers\Web\ItemController::class, 'show'])->name('show');
    });

    // Categories
    Route::get('/categories', [\App\Http\Controllers\Web\CategoryController::class, 'index'])->name('categories.index');

    // Customers
    Route::get('/customers', [\App\Http\Controllers\Web\CustomerController::class, 'index'])->name('customers.index');

    // Inventory
    Route::get('/inventory', [\App\Http\Controllers\Web\InventoryController::class, 'index'])->name('inventory.index');

    // Shifts
    Route::get('/shifts', [\App\Http\Controllers\Web\ShiftController::class, 'index'])->name('shifts.index');

    // Shops
    Route::get('/shops', [\App\Http\Controllers\Web\ShopController::class, 'index'])->name('shops.index');

    // Suppliers
    Route::get('/suppliers', [\App\Http\Controllers\Web\SupplierController::class, 'index'])->name('suppliers.index');

    // Discounts
    Route::get('/discounts', [\App\Http\Controllers\Web\DiscountController::class, 'index'])->name('discounts.index');

    // Tables
    Route::get('/tables', [\App\Http\Controllers\Web\TableController::class, 'index'])->name('tables.index');
});

Route::middleware(['web.auth'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
