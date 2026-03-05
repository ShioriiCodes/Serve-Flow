<?php

namespace App\Http\Controllers;

use App\Events\OrderCreated;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    private function getCart(): array
    {
        return session()->get('cart', []);
    }

    private function setCart(array $cart): void
    {
        session()->put('cart', $cart);
    }

    /**
     * Show the checkout form with cart summary.
     * Table number can be pre-filled via ?table= for QR table ordering.
     */
    public function checkout(Request $request)
    {
        $cart = $this->getCart();
        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Your cart is empty. Add items before checkout.');
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += (float) $item['price'] * (int) $item['quantity'];
        }

        return view('checkout.index', [
            'cart' => $cart,
            'total' => $total,
            'defaultTable' => $request->query('table'),
        ]);
    }

    /**
     * Place the order: create order, save items, clear cart, redirect to success.
     */
    public function store(Request $request)
    {
        $cart = $this->getCart();
        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Your cart is empty. Add items before placing an order.');
        }

        $validated = $request->validate([
            'customer_name' => ['nullable', 'string', 'max:255'],
            'table_number' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $totalPrice = 0;
        foreach ($cart as $item) {
            $totalPrice += (float) $item['price'] * (int) $item['quantity'];
        }

        $order = DB::transaction(function () use ($validated, $totalPrice, $cart) {
            $order = Order::create([
                'customer_name' => ! empty(trim($validated['customer_name'] ?? '')) ? trim($validated['customer_name']) : 'Guest',
                'table_number' => ! empty(trim($validated['table_number'] ?? '')) ? trim($validated['table_number']) : null,
                'notes' => ! empty(trim($validated['notes'] ?? '')) ? trim($validated['notes']) : null,
                'total_price' => $totalPrice,
                'status' => 'pending',
            ]);

            foreach ($cart as $menuItemId => $item) {
                $price = (float) $item['price'];
                $quantity = (int) $item['quantity'];
                $subtotal = $price * $quantity;

                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_item_id' => $menuItemId,
                    'price' => $price,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal,
                ]);
            }

            return $order;
        });

        $this->setCart([]);

        $order->load(['items.menuItem']);

        // Only broadcast when Pusher is configured (avoids 404 when credentials are missing)
        if (config('broadcasting.default') === 'pusher' && ! empty(config('broadcasting.connections.pusher.key'))) {
            try {
                event(new OrderCreated($order));
            } catch (\Illuminate\Broadcasting\BroadcastException $e) {
                report($e);
                // Order still succeeds; kitchen can refresh to see new orders
            }
        }

        return redirect()->route('order.show', $order)
            ->with('success', 'Your order has been sent to the kitchen.');
    }

    /**
     * Show the order success page.
     */
    public function success(Order $order)
    {
        return view('order.success', compact('order'));
    }

    /**
     * Show order tracking page for the customer.
     */
    public function show(Order $order)
    {
        $order->load(['items.menuItem']);

        return view('orders.show', compact('order'));
    }

    /**
     * Display the admin orders listing.
     */
    public function adminIndex()
    {
        $orders = Order::with('items')->latest()->paginate(10);

        return view('admin.orders.index', compact('orders'));
    }
}
