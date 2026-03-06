<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use Illuminate\Http\Request;

class CartController extends Controller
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
     * Display the cart page.
     */
    public function index()
    {
        $cart = $this->getCart();
        $total = 0;
        foreach ($cart as $item) {
            $total += (float) $item['price'] * (int) $item['quantity'];
        }

        return response()
            ->view('cart.index', [
                'cart' => $cart,
                'total' => $total,
            ])
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    /**
     * Add a menu item to the cart.
     */
    public function add(int $id)
    {
        $item = MenuItem::where('is_available', true)->findOrFail($id);
        $cart = $this->getCart();
        $idKey = (string) $id;

        if (isset($cart[$idKey])) {
            $cart[$idKey]['quantity'] += 1;
        } else {
            $cart[$idKey] = [
                'name' => $item->name,
                'price' => (string) $item->price,
                'quantity' => 1,
                'image' => $item->image,
            ];
        }

        $this->setCart($cart);

        return redirect()->route('cart.index')
            ->with('success', '"' . $item->name . '" added to cart.');
    }

    /**
     * Update quantity for a cart item.
     */
    public function update(Request $request, int $id)
    {
        $quantity = (int) $request->input('quantity', 1);
        if ($quantity < 1) {
            return redirect()->route('cart.index')
                ->with('error', 'Quantity must be at least 1.');
        }

        $cart = $this->getCart();
        $idKey = (string) $id;

        if (!isset($cart[$idKey])) {
            return redirect()->route('cart.index')
                ->with('error', 'Item not in cart.');
        }

        $cart[$idKey]['quantity'] = $quantity;
        $this->setCart($cart);

        return redirect()->route('cart.index')
            ->with('success', 'Cart updated.');
    }

    /**
     * Remove an item from the cart.
     */
    public function remove(int $id)
    {
        $cart = $this->getCart();
        $idKey = (string) $id;

        if (isset($cart[$idKey])) {
            unset($cart[$idKey]);
            $this->setCart($cart);
        }

        return redirect()->route('cart.index')
            ->with('success', 'Item removed from cart.');
    }
}
