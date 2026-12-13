# PizzaMozza Agent Instructions

## Project identity

- This directory is the active Laravel application for PizzaMozza.
- Stack: Laravel 13/PHP 8.3, Blade, Tailwind CSS 4, Vite 8, PHPUnit 12, MySQL in local configuration, SQLite in tests, and Midtrans Snap for QRIS.
- The workspace also contains a separate `WebPizzaMozza_3Role` copy. Unless the user explicitly names the other copy, make application changes only in `pizzamozza/`.
- Treat `vendor/`, `node_modules/`, `storage/`, `.env`, caches, logs, uploaded runtime images, SQL dumps, and duplicate project copies as generated or external to normal source changes.

## Start by tracing the relevant flow

- Routes are the main feature map: `routes/web.php`.
- Controllers are organized by public/customer and role-specific features:
  - `app/Http/Controllers/` for customer, auth, cart, checkout, payment, profile, and reviews.
  - `app/Http/Controllers/Admin/` for admin product, employee, customer, order, dashboard, and report features.
  - `app/Http/Controllers/Karyawan/` for employee features.
- Models are in `app/Models/`. Preserve Eloquent relationships and existing fillable/cast conventions.
- Role authorization uses `auth` plus the `role:pelanggan|admin|karyawan` middleware. See `app/Http/Middleware/RoleMiddleware.php` and `bootstrap/app.php`.
- Keep public, customer, admin, and employee behavior separated; do not bypass route middleware or place a role check only in a Blade template.

## Data and domain conventions

- Users have `pelanggan`, `admin`, or `karyawan` roles. A valid change must preserve the intended role boundaries.
- Products have variants and stock. Ratings and reviews have separate models/views; do not merge their data or routes without a migration and a clear requirement.
- Orders contain line items, fulfillment status, payment status, delivery method, address, and Midtrans fields.
- Cart data is stored in `cart_items` for authenticated users and in session when appropriate. Cart keys, prices, quantities, variants, and toppings must remain internally consistent.
- Checkout uses a fixed `Rp10.000` delivery charge and zero charge for take-away. Preserve this pricing unless the task explicitly changes it.
- Use database transactions for operations that create or update multiple related records, especially checkout, product CRUD with variants, and order changes.
- Add migrations for schema changes and keep migrations compatible with test SQLite execution.
- Avoid destructive data changes in seeders and migrations. Prefer `updateOrCreate` or guarded inserts for repeatable seed data.

## Laravel implementation rules

- Follow Laravel and PSR-12 conventions:
  - Use route model binding where routes already expose a model.
  - Put validation in `$request->validate(...)`; keep authorization in middleware/policies or explicit ownership checks.
  - Return named routes and flash messages consistently.
  - Use `Auth::id()`/`Auth::user()` and ownership-scoped queries for customer order and payment operations.
  - Use `DB::transaction()` for multi-record writes and `lockForUpdate()` for concurrent payment/order updates.
- Preserve existing Indonesian user-facing success/error text unless localization or wording is part of the requested change.
- Use Blade and server-rendered routes; do not introduce an API or frontend framework unless explicitly requested.
- Keep new Blade markup in the corresponding role directory:
  - `resources/views/pelanggan/` or public/customer views.
  - `resources/views/admin/`.
  - `resources/views/karyawan/`.
- The homepage `resources/views/welcome.blade.php` contains substantial inline CSS and JavaScript. Make its changes narrowly and preserve its existing PizzaMozza chocolate/caramel/warm-cream palette.
- `resources/js/app.js` is minimal and most page behavior is currently inline in Blade; avoid duplicating existing behavior into a generic JavaScript module.

## Midtrans and payments

- Keep Midtrans configuration in `config/services.php` and environment variables; never commit credentials or expose server/signature keys to Blade or JavaScript.
- The webhook route is `/midtrans/notification` and CSRF is intentionally exempted in `bootstrap/app.php`.
- Preserve signature verification, `PIZZAMOZZA-{order_id}` parsing, gross amount verification, and idempotent `payment_status === 'paid'` handling.
- Use notification payload data only after validation and signature verification.
- Log safely: do not log secrets, signatures, full payment payloads, or customer credentials.

## Product images

- Admin product images are stored in `public/image/` under `product_*.{jpg,jpeg,png,webp}` names.
- Validate uploads as images, limit them to the existing constraints unless requested otherwise, and clean up newly uploaded files if a database transaction fails.
- Delete old images only after a successful update or delete, and never delete URL-based or unrelated images.

## Testing and verification

- Run targeted tests first:

```powershell
Set-Location "D:\SEMESTER 3\PBL ATAU IT PROJECT\WebPizzaMozza_3Role (5)\pizzamozza"
php artisan test --filter=ProductCrudTest
```

- Run the full suite after related behavior changes:

```powershell
php artisan test
```

- Use `vendor/bin/pint.bat` or `php artisan pint` for PHP formatting. There is no configured JavaScript linter.
- Build frontend assets after Blade/CSS/JavaScript changes:

```powershell
npm run build
```

- PHPUnit uses in-memory SQLite and `RefreshDatabase`. Add feature tests for route authorization, validation, redirects, database writes, cart/checkout totals, order ownership, and payment state transitions.
- Mock external Midtrans calls and never make real payment requests from tests.
- For UI changes, verify desktop and mobile layouts and role-specific navigation; use the relevant route and an authenticated test user.

## Change discipline

- Read the route, controller, model, migration, Blade view, and existing test before changing a feature.
- Make surgical changes. Do not edit the duplicate copy or generated dependencies.
- Do not invent migrations or schema columns; confirm their names by reading `database/migrations/`.
- Do not store secrets in source or expose `MIDTRANS_SERVER_KEY`, `MIDTRANS_SIGNATURE_KEY`, or `MIDTRANS_CLIENT_KEY` in logs or output.
- When behavior is ambiguous, preserve existing behavior unless the request clearly changes the requirement.
