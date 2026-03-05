<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Display the customers page (customers from orders).
     */
    public function index()
    {
        $customers = Order::query()
            ->selectRaw('customer_name, COUNT(*) as orders_count, SUM(total_price) as total_spent, MAX(created_at) as last_order_at')
            ->groupBy('customer_name')
            ->orderByDesc('orders_count')
            ->get();

        return view('admin.customers.index', compact('customers'));
    }
}
