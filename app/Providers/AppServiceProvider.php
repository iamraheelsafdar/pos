<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Routing\Router;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(
            \App\Interfaces\AuthServiceInterface::class,
            \App\Services\AuthService::class
        );
        
        $this->app->bind(
            \App\Interfaces\ShopServiceInterface::class,
            \App\Services\ShopService::class
        );
        
        $this->app->bind(
            \App\Interfaces\CategoryServiceInterface::class,
            \App\Services\CategoryService::class
        );
        
        $this->app->bind(
            \App\Interfaces\ItemServiceInterface::class,
            \App\Services\ItemService::class
        );
        
        $this->app->bind(
            \App\Interfaces\CustomerServiceInterface::class,
            \App\Services\CustomerService::class
        );
        
        $this->app->bind(
            \App\Interfaces\OrderServiceInterface::class,
            \App\Services\OrderService::class
        );
        
        $this->app->bind(
            \App\Interfaces\SupplierServiceInterface::class,
            \App\Services\SupplierService::class
        );
        
        $this->app->bind(
            \App\Interfaces\DiscountServiceInterface::class,
            \App\Services\DiscountService::class
        );
        
        $this->app->bind(
            \App\Interfaces\TableServiceInterface::class,
            \App\Services\TableService::class
        );
        
        $this->app->bind(
            \App\Interfaces\ShiftServiceInterface::class,
            \App\Services\ShiftService::class
        );
        
        $this->app->bind(
            \App\Interfaces\InventoryServiceInterface::class,
            \App\Services\InventoryService::class
        );
        
        $this->app->bind(
            \App\Interfaces\StaffServiceInterface::class,
            \App\Services\StaffService::class
        );
        
        $this->app->bind(
            \App\Interfaces\ExpenseServiceInterface::class,
            \App\Services\ExpenseService::class
        );
        
        $this->app->bind(
            \App\Interfaces\SalaryServiceInterface::class,
            \App\Services\SalaryService::class
        );
        
        $this->app->bind(
            \App\Interfaces\InventoryPurchaseServiceInterface::class,
            \App\Services\InventoryPurchaseService::class
        );
        
        $this->app->bind(
            \App\Interfaces\InventoryUsageServiceInterface::class,
            \App\Services\InventoryUsageService::class
        );
        
        $this->app->bind(
            \App\Interfaces\ItemIngredientServiceInterface::class,
            \App\Services\ItemIngredientService::class
        );
        
        $this->app->bind(
            \App\Interfaces\PaymentServiceInterface::class,
            \App\Services\PaymentService::class
        );
        
        $this->app->bind(
            \App\Interfaces\ReceiptServiceInterface::class,
            \App\Services\ReceiptService::class
        );
        
        $this->app->bind(
            \App\Interfaces\ActivityLogServiceInterface::class,
            \App\Services\ActivityLogService::class
        );
        
        $this->app->bind(
            \App\Interfaces\UserServiceInterface::class,
            \App\Services\UserService::class
        );
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Override Tymon's JWT middleware with our custom one
        $router = $this->app->make(Router::class);
        
        // Override Tymon's middleware aliases
        $router->aliasMiddleware('jwt.auth', \App\Http\Middleware\JwtAuth::class);
        $router->aliasMiddleware('jwt.authenticate', \App\Http\Middleware\JwtAuth::class);
        $router->aliasMiddleware('jwt.refresh', \App\Http\Middleware\JwtAuth::class);
    }
}
