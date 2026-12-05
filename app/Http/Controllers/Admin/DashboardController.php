<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(): View
    {
        $products = Product::query()
            ->with(['category', 'variants'])
            ->withSum('variants', 'so_luong')
            ->orderBy('id')
            ->get();

        $recentOrders = Order::query()
            ->with('customer')
            ->withCount('items')
            ->latest()
            ->limit(5)
            ->get();

        $monthlyRevenue = Order::query()
            ->where('trang_thai', 'hoan_thanh')
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->sum('tong_tien');

        return view('admin.dashboard', [
            'productCount' => $products->where('trang_thai', 'dang_ban')->count(),
            'orderCount' => Order::query()->count(),
            'customerCount' => Customer::query()->count(),
            'monthlyRevenue' => (int) $monthlyRevenue,
            'recentOrders' => $recentOrders,
            'lowStockProducts' => $products->filter(fn (Product $product): bool => (int) $product->variants_sum_so_luong < 30),
        ]);
    }
}
