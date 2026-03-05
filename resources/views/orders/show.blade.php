@extends('layouts.public')

@section('title', 'Order #' . $order->id . ' — Track Order')

@section('content')
<div class="min-h-[60vh] space-y-6 pb-8">
    {{-- Order number & header --}}
    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
        <p class="text-sm font-medium uppercase tracking-wider text-gray-500">Order number</p>
        <p class="mt-1 text-2xl font-bold text-gray-900 sm:text-3xl">#{{ $order->id }}</p>
        @if($order->table_number)
            <p class="mt-2 text-base text-gray-600">Table <span class="font-semibold">{{ $order->table_number }}</span></p>
        @endif
        @if($order->notes)
            <p class="mt-2 text-sm text-gray-600"><span class="font-medium">Notes:</span> {{ $order->notes }}</p>
        @endif
    </div>

    {{-- Status stepper (mobile-friendly) --}}
    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
        <p class="mb-4 text-sm font-medium text-gray-700">Order status</p>
        @php
            $statuses = [
                'pending'   => ['label' => 'Pending',   'desc' => 'Order received'],
                'preparing' => ['label' => 'Preparing', 'desc' => 'Kitchen is cooking'],
                'ready'     => ['label' => 'Ready',     'desc' => 'Ready for pickup'],
                'completed' => ['label' => 'Completed', 'desc' => 'Order finished'],
            ];
            $orderStatus = $order->status;
            $currentIndex = array_search($orderStatus, array_keys($statuses));
        @endphp
        <div class="space-y-4">
            @foreach($statuses as $key => $info)
                @php
                    $index = array_search($key, array_keys($statuses));
                    $isActive = $orderStatus === $key;
                    $isPast = $index < $currentIndex;
                @endphp
                <div class="flex items-start gap-4">
                    <div class="flex shrink-0 flex-col items-center">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full text-sm font-semibold
                            @if($isActive) bg-indigo-600 text-white ring-4 ring-indigo-100
                            @elseif($isPast) bg-green-500 text-white
                            @else bg-gray-200 text-gray-500 @endif">
                            @if($isPast)
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            @else
                                {{ $index + 1 }}
                            @endif
                        </div>
                        @if(!$loop->last)
                            <div class="mt-1 h-8 w-0.5 rounded-full
                                @if($isPast) bg-green-300
                                @elseif($isActive) bg-indigo-200
                                @else bg-gray-200 @endif"></div>
                        @endif
                    </div>
                    <div class="min-w-0 flex-1 pb-6">
                        <p class="font-semibold @if($isActive) text-indigo-600 @elseif($isPast) text-gray-700 @else text-gray-400 @endif">
                            {{ $info['label'] }}
                        </p>
                        <p class="mt-0.5 text-sm @if($index > $currentIndex) text-gray-400 @else text-gray-600 @endif">{{ $info['desc'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Items ordered --}}
    <div class="rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden">
        <div class="border-b border-gray-100 bg-gray-50 px-4 py-3 sm:px-6">
            <h2 class="text-base font-semibold text-gray-900">Items ordered</h2>
        </div>
        <ul class="divide-y divide-gray-100">
            @foreach($order->items as $item)
                <li class="flex items-center justify-between gap-4 px-4 py-4 sm:px-6">
                    <div class="min-w-0 flex-1">
                        <p class="font-medium text-gray-900">{{ $item->quantity }}× {{ $item->menuItem->name ?? 'Item' }}</p>
                        @if($item->menuItem && $item->menuItem->description)
                            <p class="mt-0.5 line-clamp-2 text-sm text-gray-500">{{ $item->menuItem->description }}</p>
                        @endif
                    </div>
                    <p class="shrink-0 text-right font-semibold text-gray-900">${{ number_format($item->subtotal, 2) }}</p>
                </li>
            @endforeach
        </ul>
        <div class="flex items-center justify-between border-t-2 border-gray-100 bg-gray-50 px-4 py-4 sm:px-6">
            <p class="text-base font-semibold text-gray-900">Total</p>
            <p class="text-lg font-bold text-indigo-600">${{ number_format($order->total_price, 2) }}</p>
        </div>
    </div>

    {{-- Auto-refresh notice --}}
    <p class="text-center text-xs text-gray-400">Page updates every 5 seconds</p>

    {{-- Actions --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:justify-center">
        <a href="{{ route('menu.index') }}" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-6 py-3.5 text-base font-semibold text-white shadow-sm hover:bg-indigo-500">
            Order again
        </a>
        <a href="{{ url('/') }}" class="inline-flex items-center justify-center rounded-xl border-2 border-gray-200 bg-white px-6 py-3.5 text-base font-semibold text-gray-700 hover:bg-gray-50">
            Back to home
        </a>
    </div>
</div>

@push('scripts')
<script>
    setInterval(function() {
        location.reload();
    }, 5000);
</script>
@endpush
@endsection
