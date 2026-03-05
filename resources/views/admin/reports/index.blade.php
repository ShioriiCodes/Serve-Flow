<x-dashboard-layout>
    <x-slot name="header">Reports</x-slot>

    <div class="space-y-6">
        <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h3 class="text-sm font-medium text-gray-500">Reports & analytics</h3>
            <p class="mt-1 text-sm text-gray-400">Order counts by status and revenue from completed orders.</p>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                <h3 class="text-sm font-medium text-gray-500">Total orders</h3>
                <p class="mt-2 text-2xl font-semibold text-gray-900">{{ $totalOrders }}</p>
            </div>
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                <h3 class="text-sm font-medium text-gray-500">Pending</h3>
                <p class="mt-2 text-2xl font-semibold text-amber-600">{{ $pending }}</p>
            </div>
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                <h3 class="text-sm font-medium text-gray-500">Preparing</h3>
                <p class="mt-2 text-2xl font-semibold text-orange-600">{{ $preparing }}</p>
            </div>
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                <h3 class="text-sm font-medium text-gray-500">Ready</h3>
                <p class="mt-2 text-2xl font-semibold text-lime-600">{{ $ready }}</p>
            </div>
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                <h3 class="text-sm font-medium text-gray-500">Completed</h3>
                <p class="mt-2 text-2xl font-semibold text-green-600">{{ $completed }}</p>
            </div>
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                <h3 class="text-sm font-medium text-gray-500">Total revenue (completed)</h3>
                <p class="mt-2 text-2xl font-semibold text-gray-900">${{ number_format($totalRevenue, 2) }}</p>
            </div>
        </div>

        <div class="rounded-lg border border-gray-200 bg-white shadow-sm">
            <div class="border-b border-gray-200 px-4 py-3">
                <h3 class="text-sm font-medium text-gray-900">Recent orders</h3>
            </div>
            @if($recentOrders->isEmpty())
                <div class="p-8 text-center text-sm text-gray-500">No orders yet.</div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-4 py-2 text-left text-xs font-medium uppercase text-gray-500">Order</th>
                                <th scope="col" class="px-4 py-2 text-left text-xs font-medium uppercase text-gray-500">Customer</th>
                                <th scope="col" class="px-4 py-2 text-left text-xs font-medium uppercase text-gray-500">Table</th>
                                <th scope="col" class="px-4 py-2 text-left text-xs font-medium uppercase text-gray-500">Status</th>
                                <th scope="col" class="px-4 py-2 text-left text-xs font-medium uppercase text-gray-500">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @foreach($recentOrders as $order)
                                <tr>
                                    <td class="whitespace-nowrap px-4 py-2 text-sm font-medium text-gray-900">#{{ $order->id }}</td>
                                    <td class="whitespace-nowrap px-4 py-2 text-sm text-gray-600">{{ $order->customer_name }}</td>
                                    <td class="whitespace-nowrap px-4 py-2 text-sm text-gray-600">{{ $order->table_number ?? '—' }}</td>
                                    <td class="whitespace-nowrap px-4 py-2">
                                        <span class="inline-flex rounded-full px-2 py-0.5 text-xs font-medium
                                            @if($order->status === 'completed') bg-green-100 text-green-800
                                            @elseif($order->status === 'ready') bg-lime-100 text-lime-800
                                            @elseif($order->status === 'preparing') bg-orange-100 text-orange-800
                                            @else bg-amber-100 text-amber-800
                                            @endif">
                                            {{ $order->status }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-2 text-sm text-gray-600">${{ number_format($order->total_price, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</x-dashboard-layout>
