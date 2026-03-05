ServeFlow - Restaurant Ordering System
=====================================

A full-stack restaurant ordering and kitchen display system built with Laravel, Blade, Tailwind CSS, and MySQL.

FEATURES
--------
- Menu browsing and cart
- Checkout and order placement
- Kitchen display (Kanban: Pending / Preparing / Ready)
- Order status flow: pending -> preparing -> ready -> completed
- Live order notifications (Pusher) so the kitchen updates when new orders are placed
- Admin: Orders, Menu Items, Categories, Tables, Customers, Reports
- User auth and profile (Laravel Breeze)

STACK
-----
- Laravel 12
- Blade templates
- Tailwind CSS
- MySQL (with pgvector for RAG where used)
- JavaScript (Vite, Alpine.js, Laravel Echo for Pusher)

SETUP
-----
1. Copy .env.example to .env and set DB + optional Pusher keys.
2. composer install
3. npm install && npm run build
4. php artisan key:generate
5. php artisan migrate
6. php artisan serve

For live kitchen notifications, set BROADCAST_CONNECTION=pusher and add PUSHER_* keys from dashboard.pusher.com.

REPO
----
https://github.com/ShioriiCodes/Serve-Flow
