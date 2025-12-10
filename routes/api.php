<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Api\DashboardController;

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
    Route::get('/dashboard', [\App\Http\Controllers\Api\DashboardController::class, 'index']);

    // Shops
    Route::apiResource('shops', \App\Http\Controllers\Api\ShopController::class);

    // Categories
    Route::apiResource('categories', \App\Http\Controllers\Api\CategoryController::class);

    // Items
    Route::apiResource('items', \App\Http\Controllers\Api\ItemController::class);
    
    // Item Variants
    Route::get('/items/{itemId}/variants', [\App\Http\Controllers\Api\ItemVariantController::class, 'index']);
    Route::apiResource('item-variants', \App\Http\Controllers\Api\ItemVariantController::class);

    // Customers
    Route::apiResource('customers', \App\Http\Controllers\Api\CustomerController::class);

    // Orders
    Route::apiResource('orders', \App\Http\Controllers\Api\OrderController::class);
    Route::post('/orders/{id}/checkout', [\App\Http\Controllers\Api\OrderController::class, 'checkout']);
    Route::patch('/orders/{id}/status', [\App\Http\Controllers\Api\OrderController::class, 'updateStatus']);

    // Suppliers
    Route::apiResource('suppliers', \App\Http\Controllers\Api\SupplierController::class);

    // Discounts
    Route::apiResource('discounts', \App\Http\Controllers\Api\DiscountController::class);

    // Tables
    Route::apiResource('tables', \App\Http\Controllers\Api\TableController::class);

    // Shifts
    Route::apiResource('shifts', \App\Http\Controllers\Api\ShiftController::class);
    Route::post('/shifts/{id}/close', [\App\Http\Controllers\Api\ShiftController::class, 'close']);

    // Inventory
    Route::apiResource('inventory', \App\Http\Controllers\Api\InventoryController::class);
    Route::post('/inventory/{id}/adjust-stock', [\App\Http\Controllers\Api\InventoryController::class, 'adjustStock']);

    // Staff
    Route::apiResource('staff', \App\Http\Controllers\Api\StaffController::class);

    // Expenses
    Route::apiResource('expenses', \App\Http\Controllers\Api\ExpenseController::class);

    // Salaries
    Route::apiResource('salaries', \App\Http\Controllers\Api\SalaryController::class);

    // Inventory Purchases
    Route::apiResource('inventory-purchases', \App\Http\Controllers\Api\InventoryPurchaseController::class);

    // Inventory Usage
    Route::apiResource('inventory-usage', \App\Http\Controllers\Api\InventoryUsageController::class);

    // Item Ingredients
    Route::apiResource('item-ingredients', \App\Http\Controllers\Api\ItemIngredientController::class);

    // Payments
    Route::apiResource('payments', \App\Http\Controllers\Api\PaymentController::class);

    // Receipts
    Route::apiResource('receipts', \App\Http\Controllers\Api\ReceiptController::class);
    Route::post('/receipts/{id}/mark-printed', [\App\Http\Controllers\Api\ReceiptController::class, 'markAsPrinted']);

    // Activity Logs
    Route::get('/activity-logs', [\App\Http\Controllers\Api\ActivityLogController::class, 'index']);
    Route::get('/activity-logs/{id}', [\App\Http\Controllers\Api\ActivityLogController::class, 'show']);

    // Shop Settings
    Route::get('/shop-settings', [\App\Http\Controllers\Api\ShopSettingController::class, 'index']);
    Route::post('/shop-settings', [\App\Http\Controllers\Api\ShopSettingController::class, 'store']);

    // Users (Admin only)
    Route::apiResource('users', \App\Http\Controllers\Api\UserController::class);
    
    // Roles
    Route::get('/roles', function () {
        $roles = \App\Models\Role::all();
        return \App\Helpers\ResponseHelper::success($roles, 'Roles retrieved successfully');
    });
});
