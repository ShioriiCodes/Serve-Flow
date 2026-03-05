<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class TableController extends Controller
{
    /**
     * Display the tables management page (tables from orders).
     */
    public function index()
    {
        $tables = Order::query()
            ->whereNotNull('table_number')
            ->selectRaw('table_number, COUNT(*) as orders_count, MAX(created_at) as last_order_at')
            ->groupBy('table_number')
            ->orderBy('table_number')
            ->get();

        return view('admin.tables.index', compact('tables'));
    }
}
