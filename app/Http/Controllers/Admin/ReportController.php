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
        $channel = $request->get('channel', '');

        $rangeStart = $startDate.' 00:00:00';
        $rangeEnd = $endDate.' 23:59:59';

        $ordersQuery = Order::whereBetween('paid_at', [$rangeStart, $rangeEnd])
            ->whereNotIn('status', ['cancelled', 'expired', 'pending'])
            ->whereNotNull('paid_at');

        if (in_array($channel, ['online', 'offline'])) {
            $ordersQuery->where('channel', $channel);
        }

        $orders = $ordersQuery->get();

        $totalSales = $orders->sum('total');
        $totalOrders = $orders->count();
        $averageOrder = $totalOrders > 0 ? $totalSales / $totalOrders : 0;

        $basePaidQuery = Order::whereBetween('paid_at', [$rangeStart, $rangeEnd])
            ->whereNotIn('status', ['cancelled', 'expired', 'pending'])
            ->whereNotNull('paid_at');

        $onlineSales = (clone $basePaidQuery)->where('channel', 'online')->sum('total');
        $onlineOrders = (clone $basePaidQuery)->where('channel', 'online')->count();
        $offlineSales = (clone $basePaidQuery)->where('channel', 'offline')->sum('total');
        $offlineOrders = (clone $basePaidQuery)->where('channel', 'offline')->count();

        $salesByDateQuery = Order::whereBetween('paid_at', [$rangeStart, $rangeEnd])
            ->whereNotIn('status', ['cancelled', 'expired', 'pending'])
            ->whereNotNull('paid_at');

        if (in_array($channel, ['online', 'offline'])) {
            $salesByDateQuery->where('channel', $channel);
        }

        $salesByDate = $salesByDateQuery
            ->selectRaw('DATE(paid_at) as date, SUM(total) as total, COUNT(*) as orders')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $topProducts = Product::withSum(['orderItems as total_revenue' => function ($query) use ($rangeStart, $rangeEnd, $channel) {
            $query->whereHas('order', function ($q) use ($rangeStart, $rangeEnd, $channel) {
                $q->whereBetween('paid_at', [$rangeStart, $rangeEnd])
                    ->whereNotIn('status', ['cancelled', 'expired', 'pending'])
                    ->whereNotNull('paid_at');

                if (in_array($channel, ['online', 'offline'])) {
                    $q->where('channel', $channel);
                }
            });
        }], 'subtotal')
            ->withCount(['orderItems as total_sold' => function ($query) use ($rangeStart, $rangeEnd, $channel) {
                $query->whereHas('order', function ($q) use ($rangeStart, $rangeEnd, $channel) {
                    $q->whereBetween('paid_at', [$rangeStart, $rangeEnd])
                        ->whereNotIn('status', ['cancelled', 'expired', 'pending'])
                        ->whereNotNull('paid_at');

                    if (in_array($channel, ['online', 'offline'])) {
                        $q->where('channel', $channel);
                    }
                });
            }])
            ->orderByDesc('total_revenue')
            ->take(10)
            ->get();

        return view('admin.reports.index', compact(
            'startDate',
            'endDate',
            'channel',
            'totalSales',
            'totalOrders',
            'averageOrder',
            'onlineSales',
            'onlineOrders',
            'offlineSales',
            'offlineOrders',
            'salesByDate',
            'topProducts'
        ));
    }

    public function export(Request $request)
    {
        return back()->with('success', 'Laporan berhasil diexport');
    }
}
