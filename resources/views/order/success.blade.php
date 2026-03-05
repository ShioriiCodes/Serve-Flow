@extends('layouts.public')

@section('title', 'Order Confirmed')

@section('content')
<div class="space-y-6">
    <div class="rounded-lg border border-green-200 bg-green-50 p-6 sm:p-8 text-center shadow-sm">
        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-green-100 mb-4">
            <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
        </div>
        <h1 class="text-2xl font-bold text-gray-900">Your order has been placed successfully.</h1>
        <p class="mt-2 text-gray-600">Order number: <strong class="text-indigo-600">#{{ $order->id }}</strong></p>
        <p class="mt-1 text-sm text-gray-500">We'll prepare your order and notify you when it's ready.</p>
        <div class="mt-6 flex flex-wrap justify-center gap-3">
            <a href="{{ route('menu.index') }}" class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">
                Order again
            </a>
            <a href="{{ url('/') }}" class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                Back to home
            </a>
        </div>
    </div>
</div>
@endsection
