<x-dashboard-layout page="kitchen">
    <x-slot name="header">Kitchen Display</x-slot>

    <div class="space-y-4">
        <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
            <!-- Pending -->
            <div class="rounded-lg border border-gray-200 bg-gray-50 p-4 shadow-sm">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Pending Orders</h2>
                <div id="kitchen-pending-orders" class="space-y-4">
                    @forelse($pending as $order)
                        @include('kitchen.partials.order-card', ['order' => $order, 'stage' => 'pending'])
                    @empty
                        <p id="kitchen-pending-empty" class="rounded-lg bg-white p-4 text-center text-sm text-gray-500 shadow">No pending orders</p>
                    @endforelse
                </div>
            </div>

            <!-- Preparing -->
            <div class="rounded-lg border border-gray-200 bg-amber-50/50 p-4 shadow-sm">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Preparing</h2>
                <div class="space-y-4">
                    @forelse($preparing as $order)
                        @include('kitchen.partials.order-card', ['order' => $order, 'stage' => 'preparing'])
                    @empty
                        <p class="rounded-lg bg-white p-4 text-center text-sm text-gray-500 shadow">No orders preparing</p>
                    @endforelse
                </div>
            </div>

            <!-- Ready -->
            <div class="rounded-lg border border-gray-200 bg-green-50/50 p-4 shadow-sm">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Ready</h2>
                <div class="space-y-4">
                    @forelse($ready as $order)
                        @include('kitchen.partials.order-card', ['order' => $order, 'stage' => 'ready'])
                    @empty
                        <p class="rounded-lg bg-white p-4 text-center text-sm text-gray-500 shadow">No orders ready</p>
                    @endforelse
                </div>
            </div>
        </div>

        <p class="text-center text-xs text-gray-400">Live updates when new orders are placed</p>
    </div>
</x-dashboard-layout>
