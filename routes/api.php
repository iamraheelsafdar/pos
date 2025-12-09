<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Public routes
Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);
});

// Protected routes - Accept both JWT and Session auth
Route::middleware(['jwt.auth'])->group(function () {
    Route::prefix('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::post('/refresh', [AuthController::class, 'refresh']);
        Route::get('/me', [AuthController::class, 'me']);
    });

    // Dashboard
    Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index']);

    // Shops
    Route::apiResource('shops', \App\Http\Controllers\ShopController::class);

    // Categories
    Route::apiResource('categories', \App\Http\Controllers\CategoryController::class);

    // Items
    Route::apiResource('items', \App\Http\Controllers\ItemController::class);
    
    // Item Variants
    Route::get('/items/{itemId}/variants', [\App\Http\Controllers\ItemVariantController::class, 'index']);
    Route::apiResource('item-variants', \App\Http\Controllers\ItemVariantController::class);

    // Customers
    Route::apiResource('customers', \App\Http\Controllers\CustomerController::class);

    // Orders
    Route::apiResource('orders', \App\Http\Controllers\OrderController::class);
    Route::post('/orders/{id}/checkout', [\App\Http\Controllers\OrderController::class, 'checkout']);
    Route::patch('/orders/{id}/status', [\App\Http\Controllers\OrderController::class, 'updateStatus']);

    // Suppliers
    Route::apiResource('suppliers', \App\Http\Controllers\SupplierController::class);

    // Discounts
    Route::apiResource('discounts', \App\Http\Controllers\DiscountController::class);

    // Tables
    Route::apiResource('tables', \App\Http\Controllers\TableController::class);

    // Shifts
    Route::apiResource('shifts', \App\Http\Controllers\ShiftController::class);
    Route::post('/shifts/{id}/close', [\App\Http\Controllers\ShiftController::class, 'close']);

    // Inventory
    Route::apiResource('inventory', \App\Http\Controllers\InventoryController::class);
    Route::post('/inventory/{id}/adjust-stock', [\App\Http\Controllers\InventoryController::class, 'adjustStock']);

    // Staff
    Route::apiResource('staff', \App\Http\Controllers\StaffController::class);

    // Expenses
    Route::apiResource('expenses', \App\Http\Controllers\ExpenseController::class);

    // Salaries
    Route::apiResource('salaries', \App\Http\Controllers\SalaryController::class);

    // Inventory Purchases
    Route::apiResource('inventory-purchases', \App\Http\Controllers\InventoryPurchaseController::class);

    // Inventory Usage
    Route::apiResource('inventory-usage', \App\Http\Controllers\InventoryUsageController::class);

    // Item Ingredients
    Route::apiResource('item-ingredients', \App\Http\Controllers\ItemIngredientController::class);

    // Payments
    Route::apiResource('payments', \App\Http\Controllers\PaymentController::class);

    // Receipts
    Route::apiResource('receipts', \App\Http\Controllers\ReceiptController::class);
    Route::post('/receipts/{id}/mark-printed', [\App\Http\Controllers\ReceiptController::class, 'markAsPrinted']);

    // Activity Logs
    Route::get('/activity-logs', [\App\Http\Controllers\ActivityLogController::class, 'index']);
    Route::get('/activity-logs/{id}', [\App\Http\Controllers\ActivityLogController::class, 'show']);

    // Shop Settings
    Route::get('/shop-settings', [\App\Http\Controllers\Api\ShopSettingController::class, 'index']);
    Route::post('/shop-settings', [\App\Http\Controllers\Api\ShopSettingController::class, 'store']);

    // Users (Admin only)
    Route::apiResource('users', \App\Http\Controllers\UserController::class);
    
    // Roles
    Route::get('/roles', function () {
        $roles = \App\Models\Role::all();
        return \App\Helpers\ResponseHelper::success($roles, 'Roles retrieved successfully');
    });
});
