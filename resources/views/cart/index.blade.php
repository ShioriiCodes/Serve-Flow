@extends('layouts.public')

@section('title', 'Cart')

@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold text-gray-900">Your Cart</h1>

    @if(empty($cart))
        <div class="rounded-lg border border-gray-200 bg-white p-8 text-center shadow-sm">
            <p class="text-gray-600 mb-4">Your cart is empty.</p>
            <a href="{{ route('menu.index') }}" class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">
                Browse Menu
            </a>
        </div>
    @else
        <div class="rounded-lg border border-gray-200 bg-white shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Image</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subtotal</th>
                            <th scope="col" class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($cart as $id => $item)
                            @php
                                $subtotal = (float) $item['price'] * (int) $item['quantity'];
                            @endphp
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 whitespace-nowrap">
                                    @if(!empty($item['image']))
                                        <img src="{{ media_url($item['image']) }}" alt="{{ $item['name'] }}" class="h-12 w-12 rounded-lg object-cover" onerror="this.onerror=null;this.src='{{ menu_image_placeholder() }}';">
                                    @else
                                        <div class="h-12 w-12 rounded-lg bg-gray-200 flex items-center justify-center">
                                            <svg class="h-6 w-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14" />
                                            </svg>
                                        </div>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <span class="font-medium text-gray-900">{{ $item['name'] }}</span>
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-600">${{ number_format((float) $item['price'], 2) }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-1">
                                        <form action="{{ route('cart.update', $id) }}" method="POST" class="inline">
                                            @csrf
                                            <input type="hidden" name="quantity" value="{{ max(1, (int) $item['quantity'] - 1) }}">
                                            <button type="submit" class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-gray-300 bg-white text-gray-700 hover:bg-gray-50 text-sm font-medium">−</button>
                                        </form>
                                        <span class="min-w-[2rem] text-center text-sm font-medium">{{ $item['quantity'] }}</span>
                                        <form action="{{ route('cart.update', $id) }}" method="POST" class="inline">
                                            @csrf
                                            <input type="hidden" name="quantity" value="{{ (int) $item['quantity'] + 1 }}">
                                            <button type="submit" class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-gray-300 bg-white text-gray-700 hover:bg-gray-50 text-sm font-medium">+</button>
                                        </form>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-sm font-medium text-gray-900">${{ number_format($subtotal, 2) }}</td>
                                <td class="px-4 py-3 text-right">
                                    <form action="{{ route('cart.remove', $id) }}" method="POST" class="inline" onsubmit="return confirm('Remove this item from cart?');">
                                        @csrf
                                        <button type="submit" class="text-red-600 hover:text-red-800 text-sm font-medium">Remove</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-gray-200 bg-gray-50 px-4 py-4 sm:px-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <p class="text-lg font-semibold text-gray-900">
                    Cart total: <span class="text-indigo-600">${{ number_format($total, 2) }}</span>
                </p>
                <div class="flex gap-3">
                    <a href="{{ route('menu.index') }}" class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Continue Shopping
                    </a>
                    <a href="{{ route('checkout') }}" class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">
                        Checkout
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
