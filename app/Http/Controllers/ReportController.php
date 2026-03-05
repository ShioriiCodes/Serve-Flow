<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /**
     * Display the reports page with order stats and revenue.
     */
    public function index()
    {
        $totalOrders = Order::count();
        $pending = Order::where('status', 'pending')->count();
        $preparing = Order::where('status', 'preparing')->count();
        $ready = Order::where('status', 'ready')->count();
        $completed = Order::where('status', 'completed')->count();
        $totalRevenue = (float) Order::where('status', 'completed')->sum('total_price');
        $recentOrders = Order::with('items.menuItem')->latest()->take(10)->get();

        return view('admin.reports.index', [
            'totalOrders' => $totalOrders,
            'pending' => $pending,
            'preparing' => $preparing,
            'ready' => $ready,
            'completed' => $completed,
            'totalRevenue' => $totalRevenue,
            'recentOrders' => $recentOrders,
        ]);
    }
}
