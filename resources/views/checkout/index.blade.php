@extends('layouts.public')

@section('title', 'Checkout')

@section('content')
<div class="mx-auto max-w-lg space-y-6 pb-8">
    <h1 class="text-2xl font-bold text-gray-900 sm:text-3xl">Checkout</h1>
    <p class="text-gray-600">No account needed. Fill in what you like and place your order.</p>

    <form action="{{ route('order.place') }}" method="POST" class="space-y-6">
        @csrf

        {{-- Your details — mobile-first card --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6">
            <h2 class="text-base font-semibold text-gray-900 sm:text-lg">Your details</h2>
            <p class="mt-1 text-sm text-gray-500">All fields are optional.</p>
            <div class="mt-5 space-y-5">
                <div>
                    <label for="customer_name" class="block text-sm font-medium text-gray-700">Customer name</label>
                    <input type="text" name="customer_name" id="customer_name" value="{{ old('customer_name') }}" maxlength="255"
                           class="mt-2 block w-full rounded-xl border border-gray-300 px-4 py-3 text-base shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('customer_name') border-red-500 @enderror"
                           placeholder="e.g. John">
                    @error('customer_name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="table_number" class="block text-sm font-medium text-gray-700">Table number</label>
                    <input type="text" name="table_number" id="table_number" value="{{ old('table_number', $defaultTable ?? '') }}" maxlength="255"
                           class="mt-2 block w-full rounded-xl border border-gray-300 px-4 py-3 text-base shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('table_number') border-red-500 @enderror"
                           placeholder="Auto-filled if you scanned a table QR">
                    @error('table_number')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="notes" class="block text-sm font-medium text-gray-700">Notes</label>
                    <textarea name="notes" id="notes" rows="3" maxlength="1000"
                              class="mt-2 block w-full rounded-xl border border-gray-300 px-4 py-3 text-base shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('notes') border-red-500 @enderror"
                              placeholder="Allergies, extra napkins, etc.">{{ old('notes') }}</textarea>
                    @error('notes')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Order summary — mobile-first list --}}
        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden">
            <div class="border-b border-gray-100 bg-gray-50 px-4 py-3 sm:px-5">
                <h2 class="text-base font-semibold text-gray-900 sm:text-lg">Order summary</h2>
            </div>
            <ul class="divide-y divide-gray-100">
                @foreach($cart as $id => $item)
                    @php $subtotal = (float) $item['price'] * (int) $item['quantity']; @endphp
                    <li class="flex items-center justify-between gap-4 px-4 py-4 sm:px-5">
                        <div class="min-w-0 flex-1">
                            <p class="font-medium text-gray-900">{{ $item['name'] }}</p>
                            <p class="mt-0.5 text-sm text-gray-500">{{ $item['quantity'] }} × ${{ number_format((float) $item['price'], 2) }}</p>
                        </div>
                        <p class="shrink-0 text-right font-semibold text-gray-900">${{ number_format($subtotal, 2) }}</p>
                    </li>
                @endforeach
            </ul>
            <div class="flex items-center justify-between border-t-2 border-gray-100 bg-gray-50 px-4 py-4 sm:px-5">
                <p class="text-base font-semibold text-gray-900">Total</p>
                <p class="text-xl font-bold text-indigo-600">${{ number_format($total, 2) }}</p>
            </div>
        </div>

        <button type="submit" class="w-full rounded-xl bg-indigo-600 px-6 py-4 text-base font-semibold text-white shadow-sm hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
            Place order
        </button>
    </form>

    <p class="text-center">
        <a href="{{ route('cart.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-800">← Back to cart</a>
    </p>
</div>
@endsection
