<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $todaySales = Order::whereDate('paid_at', today())
            ->whereNotIn('status', ['cancelled', 'expired', 'pending'])
            ->sum('total');

        $monthSales = Order::whereMonth('paid_at', now()->month)
            ->whereYear('paid_at', now()->year)
            ->whereNotIn('status', ['cancelled', 'expired', 'pending'])
            ->sum('total');

        $pendingOrders = Order::where('status', 'pending')->count();
        $paidOrders = Order::where('status', 'paid')->count();
        $processingOrders = Order::where('status', 'processing')->count();
        $shippedOrders = Order::where('status', 'shipped')->count();

        $totalProducts = Product::count();
        $totalCustomers = User::where('role', 'customer')->count();
        $totalOrders = Order::count();

        $recentOrders = Order::with(['user', 'items'])
            ->latest()
            ->take(10)
            ->get();

        $lowStockProducts = Product::where('stock', '<', 10)
            ->where('is_active', true)
            ->take(5)
            ->get();

        $salesChart = $this->getSalesChartData(7);

        $topProducts = Product::withCount(['orderItems as total_sold' => function ($query) {
            $query->whereHas('order', function ($q) {
                $q->whereNotIn('status', ['cancelled', 'expired', 'pending']);
            });
        }])
            ->orderByDesc('total_sold')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'todaySales', 'monthSales', 'pendingOrders', 'paidOrders',
            'processingOrders', 'shippedOrders', 'totalProducts', 'totalCustomers',
            'totalOrders', 'recentOrders', 'lowStockProducts', 'salesChart', 'topProducts'
        ));
    }

    protected function getSalesChartData($days)
    {
        $data = [];

        for ($i = $days - 1; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);

            $sales = Order::whereDate('paid_at', $date)
                ->whereNotIn('status', ['cancelled', 'expired', 'pending'])
                ->sum('total');

            $data[] = [
                'date' => $date->format('d M'),
                'sales' => $sales,
            ];
        }

        return $data;
    }

    public function customers()
    {
        $customers = User::where('role', 'customer')
            ->withCount('orders')
            ->latest()
            ->paginate(20);

        return view('admin.customers.index', compact('customers'));
    }
}
