/**
 * Kitchen live orders: listen for OrderCreated and append card + notification + sound.
 */
function getCsrfToken() {
    const meta = document.querySelector('meta[name="csrf-token"]');
    return meta ? meta.getAttribute('content') : '';
}

function formatPrice(price) {
    return parseFloat(price).toFixed(2);
}

function buildOrderCardHtml(order) {
    const tableDisplay = order.table_number || '—';
    const itemsHtml = (order.items || [])
        .map((item) => `<li>${item.quantity}x ${escapeHtml(item.name)}</li>`)
        .join('');
    const total = formatPrice(order.total_price);
    const formUrl = `/kitchen/${order.id}/preparing`;
    const token = getCsrfToken();

    return `
        <div class="kitchen-live-order rounded-lg border border-gray-200 bg-white p-4 shadow-sm" data-order-id="${order.id}">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <p class="text-lg font-bold text-gray-900">Order #${order.id}</p>
                    <p class="text-sm font-medium text-gray-700">${escapeHtml(order.customer_name)}</p>
                    <p class="text-sm text-gray-600">Table: ${escapeHtml(String(tableDisplay))}</p>
                </div>
            </div>
            <ul class="mt-3 space-y-1 border-t border-gray-100 pt-3 text-sm text-gray-700">
                ${itemsHtml}
            </ul>
            <p class="mt-3 border-t border-gray-100 pt-2 text-sm font-semibold text-gray-900">
                Total: $${total}
            </p>
            <div class="mt-4 flex flex-wrap gap-2">
                <form action="${formUrl}" method="POST" class="inline">
                    <input type="hidden" name="_token" value="${escapeHtml(token)}">
                    <button type="submit" class="rounded-lg bg-amber-600 px-3 py-2 text-sm font-medium text-white shadow-sm hover:bg-amber-500">
                        Start Preparing
                    </button>
                </form>
            </div>
        </div>
    `;
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function showNewOrderNotification() {
    const existing = document.getElementById('kitchen-new-order-toast');
    if (existing) existing.remove();

    const toast = document.createElement('div');
    toast.id = 'kitchen-new-order-toast';
    toast.setAttribute('role', 'alert');
    toast.className =
        'fixed top-20 right-4 z-50 rounded-lg border border-green-300 bg-green-100 px-4 py-3 text-sm font-semibold text-green-900 shadow-lg animate-pulse';
    toast.textContent = 'New Order Received';
    document.body.appendChild(toast);

    setTimeout(() => toast.remove(), 4000);
}

function playOrderAlert() {
    try {
        const audio = new Audio('/sounds/order-alert.mp3');
        audio.volume = 0.8;
        audio.play().catch(() => {});
    } catch (_) {}
}

export default function initKitchenEcho() {
    if (!window.Echo) return;

    const pendingColumn = document.getElementById('kitchen-pending-orders');
    const emptyPending = document.getElementById('kitchen-pending-empty');

    if (!pendingColumn) return;

    window.Echo.channel('kitchen-orders').listen('.OrderCreated', (e) => {
        const order = e.order;
        if (!order || !order.id) return;

        showNewOrderNotification();
        playOrderAlert();

        // Remove "No pending orders" placeholder if present
        if (emptyPending) emptyPending.remove();

        const wrap = document.createElement('div');
        wrap.className = 'space-y-4';
        wrap.innerHTML = buildOrderCardHtml(order);
        const card = wrap.firstElementChild;

        // Insert at top (newest first)
        pendingColumn.insertBefore(card, pendingColumn.firstChild);
    });
}
