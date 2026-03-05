<x-dashboard-layout>
    <x-slot name="header">Tables</x-slot>

    <div class="space-y-6">
        <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h3 class="text-sm font-medium text-gray-500">Tables from orders</h3>
            <p class="mt-1 text-sm text-gray-400">Table numbers that have been used in orders. Orders without a table are not listed.</p>
        </div>

        @if($tables->isEmpty())
            <div class="rounded-lg border border-gray-200 bg-white p-8 text-center shadow-sm">
                <p class="text-gray-500">No tables with orders yet.</p>
                <p class="mt-1 text-sm text-gray-400">When customers place orders and enter a table number, they will appear here.</p>
            </div>
        @else
            <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Table</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Orders</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Last order</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        @foreach($tables as $row)
                            <tr>
                                <td class="whitespace-nowrap px-4 py-3 text-sm font-medium text-gray-900">{{ $row->table_number }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600">{{ $row->orders_count }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-500">{{ $row->last_order_at ? \Carbon\Carbon::parse($row->last_order_at)->diffForHumans() : '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-dashboard-layout>
