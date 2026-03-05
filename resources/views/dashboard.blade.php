<x-dashboard-layout>
    <x-slot name="header">
        {{ __('Dashboard') }}
    </x-slot>

    <div class="space-y-6">
        <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <p class="text-gray-600">
                {{ __("You're logged in!") }} Welcome to your ServeFlow admin dashboard.
            </p>
        </div>
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <a href="{{ route('admin.orders.index') }}" class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm transition hover:border-indigo-200 hover:shadow-md">
                <h3 class="text-sm font-medium text-gray-500">Orders</h3>
                <p class="mt-2 text-2xl font-semibold text-gray-900">{{ $ordersCount }}</p>
                <p class="mt-1 text-xs text-gray-400">{{ $pendingOrdersCount }} pending / preparing / ready</p>
            </a>
            <a href="{{ route('admin.menu-items.index') }}" class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm transition hover:border-indigo-200 hover:shadow-md">
                <h3 class="text-sm font-medium text-gray-500">Menu Items</h3>
                <p class="mt-2 text-2xl font-semibold text-gray-900">{{ $menuItemsCount }}</p>
                <p class="mt-1 text-xs text-gray-400">Categories & menu</p>
            </a>
            <a href="{{ route('admin.tables.index') }}" class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm transition hover:border-indigo-200 hover:shadow-md">
                <h3 class="text-sm font-medium text-gray-500">Tables</h3>
                <p class="mt-2 text-2xl font-semibold text-gray-900">{{ $tablesCount }}</p>
                <p class="mt-1 text-xs text-gray-400">Tables with orders</p>
            </a>
        </div>
    </div>
</x-dashboard-layout>
