<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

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
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
