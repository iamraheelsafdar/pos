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
    Route::prefix('categories')->name('categories.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Web\CategoryController::class, 'index'])->name('index');
        Route::get('/{id}', [\App\Http\Controllers\Web\CategoryController::class, 'show'])->name('show');
    });

    // Customers
    Route::prefix('customers')->name('customers.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Web\CustomerController::class, 'index'])->name('index');
        Route::get('/{id}', [\App\Http\Controllers\Web\CustomerController::class, 'show'])->name('show');
    });

    // Inventory
    Route::prefix('inventory')->name('inventory.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Web\InventoryController::class, 'index'])->name('index');
        Route::get('/{id}', [\App\Http\Controllers\Web\InventoryController::class, 'show'])->name('show');
    });

    // Shifts
    Route::prefix('shifts')->name('shifts.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Web\ShiftController::class, 'index'])->name('index');
        Route::get('/{id}', [\App\Http\Controllers\Web\ShiftController::class, 'show'])->name('show');
    });

    // Shops
    Route::prefix('shops')->name('shops.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Web\ShopController::class, 'index'])->name('index');
        Route::get('/{id}', [\App\Http\Controllers\Web\ShopController::class, 'show'])->name('show');
    });

    // Suppliers
    Route::prefix('suppliers')->name('suppliers.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Web\SupplierController::class, 'index'])->name('index');
        Route::get('/{id}', [\App\Http\Controllers\Web\SupplierController::class, 'show'])->name('show');
    });

    // Discounts
    Route::prefix('discounts')->name('discounts.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Web\DiscountController::class, 'index'])->name('index');
        Route::get('/{id}', [\App\Http\Controllers\Web\DiscountController::class, 'show'])->name('show');
    });

    // Tables
    Route::prefix('tables')->name('tables.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Web\TableController::class, 'index'])->name('index');
        Route::get('/{id}', [\App\Http\Controllers\Web\TableController::class, 'show'])->name('show');
    });

    // Profile
    Route::get('/profile', [\App\Http\Controllers\Web\ProfileController::class, 'index'])->name('profile');

    // Settings
    Route::get('/settings', [\App\Http\Controllers\Web\SettingsController::class, 'index'])->name('settings');

    // Staff
    Route::prefix('staff')->name('staff.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Web\StaffController::class, 'index'])->name('index');
        Route::get('/{id}', [\App\Http\Controllers\Web\StaffController::class, 'show'])->name('show');
    });

    // Expenses
    Route::prefix('expenses')->name('expenses.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Web\ExpenseController::class, 'index'])->name('index');
        Route::get('/{id}', [\App\Http\Controllers\Web\ExpenseController::class, 'show'])->name('show');
    });

    // Salaries
    Route::prefix('salaries')->name('salaries.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Web\SalaryController::class, 'index'])->name('index');
        Route::get('/{id}', [\App\Http\Controllers\Web\SalaryController::class, 'show'])->name('show');
    });

    // Users (Admin only)
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Web\UserController::class, 'index'])->name('index');
        Route::get('/{id}', [\App\Http\Controllers\Web\UserController::class, 'show'])->name('show');
    });
});

Route::middleware(['web.auth'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
