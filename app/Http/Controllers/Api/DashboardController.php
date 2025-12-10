<?php

namespace App\Http\Controllers\Api;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Customer;
use App\Models\Item;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Get dashboard statistics
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $user = auth()->user();
        $shopId = $request->get('shop_id') ?? $user?->shop_id;

        $today = now()->startOfDay();
        $thisMonth = now()->startOfMonth();
        $thisYear = now()->startOfYear();

        $stats = [
            'today' => [
                'orders' => Order::when($shopId, fn($q) => $q->where('shop_id', $shopId))
                    ->whereDate('created_at', $today)->count(),
                'revenue' => Order::when($shopId, fn($q) => $q->where('shop_id', $shopId))
                    ->whereDate('created_at', $today)
                    ->where('status', 'completed')
                    ->sum('total_amount'),
                'customers' => Customer::when($shopId, fn($q) => $q->where('shop_id', $shopId))
                    ->whereDate('created_at', $today)->count(),
            ],
            'this_month' => [
                'orders' => Order::when($shopId, fn($q) => $q->where('shop_id', $shopId))
                    ->where('created_at', '>=', $thisMonth)->count(),
                'revenue' => Order::when($shopId, fn($q) => $q->where('shop_id', $shopId))
                    ->where('created_at', '>=', $thisMonth)
                    ->where('status', 'completed')
                    ->sum('total_amount'),
                'customers' => Customer::when($shopId, fn($q) => $q->where('shop_id', $shopId))
                    ->where('created_at', '>=', $thisMonth)->count(),
            ],
            'this_year' => [
                'orders' => Order::when($shopId, fn($q) => $q->where('shop_id', $shopId))
                    ->where('created_at', '>=', $thisYear)->count(),
                'revenue' => Order::when($shopId, fn($q) => $q->where('shop_id', $shopId))
                    ->where('created_at', '>=', $thisYear)
                    ->where('status', 'completed')
                    ->sum('total_amount'),
                'customers' => Customer::when($shopId, fn($q) => $q->where('shop_id', $shopId))
                    ->where('created_at', '>=', $thisYear)->count(),
            ],
            'top_items' => Item::when($shopId, fn($q) => $q->where('shop_id', $shopId))
                ->withCount(['orderItems as total_sold' => function ($query) {
                    $query->select(DB::raw('sum(quantity)'));
                }])
                ->orderBy('total_sold', 'desc')
                ->limit(10)
                ->get(['id', 'name', 'price']),
            'recent_orders' => Order::when($shopId, fn($q) => $q->where('shop_id', $shopId))
                ->with(['customer', 'cashier'])
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get(['id', 'order_number', 'total_amount', 'status', 'created_at']),
        ];

        return ResponseHelper::success($stats);
    }
}

