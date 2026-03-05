<div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
    <div class="flex items-start justify-between gap-2">
        <div>
            <p class="text-lg font-bold text-gray-900">Order #{{ $order->id }}</p>
            <p class="text-sm font-medium text-gray-700">{{ $order->customer_name }}</p>
            <p class="text-sm text-gray-600">Table: {{ $order->table_number ?? '—' }}</p>
        </div>
    </div>
    <ul class="mt-3 space-y-1 border-t border-gray-100 pt-3 text-sm text-gray-700">
        @foreach($order->items as $item)
            <li>{{ $item->quantity }}x {{ $item->menuItem->name ?? 'Item' }}</li>
        @endforeach
    </ul>
    <p class="mt-3 border-t border-gray-100 pt-2 text-sm font-semibold text-gray-900">
        Total: ${{ number_format($order->total_price, 2) }}
    </p>
    <div class="mt-4 flex flex-wrap gap-2">
        @if($stage === 'pending')
            <form action="{{ route('kitchen.preparing', $order) }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="rounded-lg bg-amber-600 px-3 py-2 text-sm font-medium text-white shadow-sm hover:bg-amber-500">
                    Start Preparing
                </button>
            </form>
        @endif
        @if($stage === 'preparing')
            <form action="{{ route('kitchen.ready', $order) }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="rounded-lg bg-green-600 px-3 py-2 text-sm font-medium text-white shadow-sm hover:bg-green-500">
                    Mark Ready
                </button>
            </form>
        @endif
        @if($stage === 'ready')
            <form action="{{ route('kitchen.complete', $order) }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="rounded-lg bg-gray-800 px-3 py-2 text-sm font-medium text-white shadow-sm hover:bg-gray-700">
                    Complete
                </button>
            </form>
        @endif
    </div>
</div>
