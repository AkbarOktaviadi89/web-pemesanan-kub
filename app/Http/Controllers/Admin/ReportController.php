<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->format('Y-m-d'));

        $orders = Order::whereBetween('created_at', [$startDate, $endDate.' 23:59:59'])
            ->whereNotIn('status', ['cancelled', 'expired', 'pending'])
            ->get();

        $totalSales = $orders->sum('total');
        $totalOrders = $orders->count();
        $averageOrder = $totalOrders > 0 ? $totalSales / $totalOrders : 0;

        $salesByDate = Order::whereBetween('paid_at', [$startDate, $endDate.' 23:59:59'])
            ->whereNotIn('status', ['cancelled', 'expired', 'pending'])
            ->selectRaw('DATE(paid_at) as date, SUM(total) as total, COUNT(*) as orders')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $topProducts = Product::withSum(['orderItems as total_revenue' => function ($query) use ($startDate, $endDate) {
            $query->whereHas('order', function ($q) use ($startDate, $endDate) {
                $q->whereBetween('paid_at', [$startDate, $endDate.' 23:59:59'])
                    ->whereNotIn('status', ['cancelled', 'expired', 'pending']);
            });
        }], 'subtotal')
            ->withCount(['orderItems as total_sold' => function ($query) use ($startDate, $endDate) {
                $query->whereHas('order', function ($q) use ($startDate, $endDate) {
                    $q->whereBetween('paid_at', [$startDate, $endDate.' 23:59:59'])
                        ->whereNotIn('status', ['cancelled', 'expired', 'pending']);
                });
            }])
            ->orderByDesc('total_revenue')
            ->take(10)
            ->get();

        return view('admin.reports.index', compact(
            'startDate', 'endDate', 'totalSales', 'totalOrders',
            'averageOrder', 'salesByDate', 'topProducts'
        ));
    }

    public function export(Request $request)
    {
        // Export to CSV/Excel logic here
        return back()->with('success', 'Laporan berhasil diexport');
    }
}
