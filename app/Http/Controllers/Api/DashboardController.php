<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(): JsonResponse
    {
        $today = now()->startOfDay();

        return response()->json([
            'total_orders' => Order::query()->count(),
            'today_orders' => Order::query()->where('created_at', '>=', $today)->count(),
            'total_products' => Product::query()->count(),
            'active_products' => Product::query()->where('is_active', true)->count(),
            'total_customers' => Order::query()->distinct('phone')->count('phone'),
            'total_revenue' => (float) Order::query()->where('status', '!=', 'cancelled')->sum('total'),
            'pending_orders' => Order::query()->where('status', 'pending')->count(),
            'recent_orders' => Order::query()
                ->with('items')
                ->latest()
                ->limit(5)
                ->get()
                ->map(fn ($order) => [
                    'id' => $order->id,
                    'order_number' => $order->order_number,
                    'customer_name' => $order->customer_name,
                    'total' => (float) $order->total,
                    'status' => $order->status,
                    'created_at' => $order->created_at?->toISOString(),
                ]),
            'orders_by_status' => Order::query()
                ->select('status', DB::raw('count(*) as count'))
                ->groupBy('status')
                ->pluck('count', 'status'),
        ]);
    }
}
