<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'products' => Product::count(),
            'lowStock' => Product::where('stock', '<=', 5)->count(),
            'pending' => Order::where('status', 'pending')->count(),
            'sales' => Order::where('status', 'delivered')->sum('total'),
            'chart' => $this->salesLastSevenDays(),
        ]);
    }

    // Sales of each of the last 7 days, for the chart: ['labels' => [...], 'totals' => [...]]
    private function salesLastSevenDays(): array
    {
        $totals = Order::where('status', '!=', 'cancelled')
            ->where('created_at', '>=', today()->subDays(6))
            ->selectRaw('DATE(created_at) as day, SUM(total) as sales')
            ->groupBy('day')
            ->pluck('sales', 'day');

        // Days without orders must show 0, so walk through all 7 days
        $chart = ['labels' => [], 'totals' => []];
        foreach (range(6, 0) as $daysAgo) {
            $day = today()->subDays($daysAgo);
            $chart['labels'][] = $day->format('D j M');
            $chart['totals'][] = (float) ($totals[$day->toDateString()] ?? 0);
        }

        return $chart;
    }
}
