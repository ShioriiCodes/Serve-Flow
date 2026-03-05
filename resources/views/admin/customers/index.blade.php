<x-dashboard-layout>
    <x-slot name="header">Customers</x-slot>

    <div class="space-y-6">
        <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h3 class="text-sm font-medium text-gray-500">Customers from orders</h3>
            <p class="mt-1 text-sm text-gray-400">Customer names as entered at checkout. Grouped by name with order count and total spent.</p>
        </div>

        @if($customers->isEmpty())
            <div class="rounded-lg border border-gray-200 bg-white p-8 text-center shadow-sm">
                <p class="text-gray-500">No customers yet.</p>
                <p class="mt-1 text-sm text-gray-400">When orders are placed, customer names will appear here.</p>
            </div>
        @else
            <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Customer</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Orders</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Total spent</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Last order</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        @foreach($customers as $row)
                            <tr>
                                <td class="whitespace-nowrap px-4 py-3 text-sm font-medium text-gray-900">{{ $row->customer_name }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600">{{ $row->orders_count }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600">${{ number_format((float) $row->total_spent, 2) }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-500">{{ $row->last_order_at ? \Carbon\Carbon::parse($row->last_order_at)->diffForHumans() : '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-dashboard-layout>
