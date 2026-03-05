<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class KitchenController extends Controller
{
    /**
     * Display the kitchen board with orders grouped by status.
     */
    public function index()
    {
        $pending = Order::with(['items.menuItem'])
            ->where('status', 'pending')
            ->latest()
            ->get();

        $preparing = Order::with(['items.menuItem'])
            ->where('status', 'preparing')
            ->latest()
            ->get();

        $ready = Order::with(['items.menuItem'])
            ->where('status', 'ready')
            ->latest()
            ->get();

        return view('kitchen.index', compact('pending', 'preparing', 'ready'));
    }

    /**
     * Mark order as preparing.
     */
    public function preparing(Order $order)
    {
        $order->update(['status' => 'preparing']);

        return redirect()->route('kitchen')->with('success', 'Order #' . $order->id . ' is now being prepared.');
    }

    /**
     * Mark order as ready for pickup.
     */
    public function ready(Order $order)
    {
        $order->update(['status' => 'ready']);

        return redirect()->route('kitchen')->with('success', 'Order #' . $order->id . ' is ready.');
    }

    /**
     * Mark order as completed.
     */
    public function complete(Order $order)
    {
        $order->update(['status' => 'completed']);

        return redirect()->route('kitchen')->with('success', 'Order #' . $order->id . ' completed.');
    }
}
