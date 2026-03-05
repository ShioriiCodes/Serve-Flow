<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\Order;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Show the dashboard with real stats from orders and menu.
     */
    public function __invoke(Request $request)
    {
        $ordersCount = Order::count();
        $menuItemsCount = MenuItem::count();
        $tablesCount = Order::whereNotNull('table_number')->selectRaw('COUNT(DISTINCT table_number) as c')->value('c') ?? 0;
        $pendingOrdersCount = Order::whereIn('status', ['pending', 'preparing', 'ready'])->count();

        return view('dashboard', [
            'ordersCount' => $ordersCount,
            'menuItemsCount' => $menuItemsCount,
            'tablesCount' => $tablesCount,
            'pendingOrdersCount' => $pendingOrdersCount,
        ]);
    }
}
