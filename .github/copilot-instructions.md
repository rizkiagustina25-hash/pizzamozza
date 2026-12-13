# Copilot instructions for PizzaMozza

## Scope

Work in `pizzamozza/` unless the user explicitly specifies the separate `WebPizzaMozza_3Role` copy. Do not edit `vendor/`, `node_modules/`, `storage/`, `.env`, SQL dumps, caches, logs, or generated runtime uploads.

## Architecture

- Laravel 13/PHP 8.3 application using Blade, Tailwind CSS 4, Vite 8, PHPUnit 12, MySQL locally, SQLite in tests, and Midtrans Snap.
- `routes/web.php` defines public, auth, customer, admin, employee, and Midtrans webhook routes.
- Controllers live under `app/Http/Controllers/`, including `Admin/` and `Karyawan/`.
- Models live under `app/Models/`.
- Views live under `resources/views/`, with role-specific directories plus a large inline-style/inline-script homepage at `welcome.blade.php`.
- Role protection is `auth` plus `role:pelanggan|admin|karyawan`. Registering or changing middleware must preserve route authorization.

## Domain behavior

- Roles: `pelanggan`, `admin`, and `karyawan`.
- Products: `Product`, `ProductVariant`, `Topping`, stock, and optional images.
- Customers: cart, checkout, orders, order items, addresses, ratings, and reviews.
- Checkout: delivery costs `Rp10.000`; take-away is free. Delivery requires an address.
- Cart: database-backed for authenticated users and session-backed as a fallback.
- Payment: QRIS through Midtrans, with order ownership, amount, signature, and status checks.

## Coding rules

- Follow Laravel conventions, PSR-12, existing Blade structure, and named routes.
- Use Eloquent relationships, route model binding, request validation, role middleware, ownership-scoped queries, and flash redirects where established.
- Use `DB::transaction()` for multi-record writes and locking for payment/order concurrency.
- Preserve Indonesian user-facing text unless intentionally changing copy.
- Do not introduce APIs or frontend frameworks without an explicit requirement.
- Read the route, controller, model, migration, view, and related test before edits.
- Use migrations for schema changes and keep tests compatible with SQLite.

## Security and integrations

- Never commit or expose Midtrans server, signature, merchant, or read keys.
- Preserve Midtrans webhook signature verification, order ID parsing, gross amount checks, and idempotent paid-state updates.
- Do not log payment payload secrets or customer credentials.
- Keep `/midtrans/notification` CSRF-exempt only in `bootstrap/app.php`.
- Admin product uploads go to `public/image/`; validate uploads and clean up files only after transaction outcome is known.

## Testing and formatting

```powershell
Set-Location "D:\SEMESTER 3\PBL ATAU IT PROJECT\WebPizzaMozza_3Role (5)\pizzamozza"
php artisan test --filter=ProductCrudTest
php artisan test
npm run build
vendor/bin/pint.bat
```

- PHPUnit uses in-memory SQLite and `RefreshDatabase`.
- Add focused feature tests for routes, roles, validation, redirects, database writes, cart totals, checkout, order ownership, and payment transitions.
- Mock Midtrans; do not make real payment calls in tests.
- Verify UI changes at desktop and mobile sizes and for the relevant authenticated role.
