import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// Kitchen: live order notifications (only on kitchen page)
if (document.body.dataset.page === 'kitchen') {
    import('./kitchen').then((m) => m.default());
}
