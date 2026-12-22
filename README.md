# Rental Mobil — Laravel 13 + MySQL

Starter source terstruktur untuk sistem rental mobil dengan CUSTOMER dan ADMIN.
Dibangun untuk Laravel 13 (PHP >= 8.3), Blade + Tailwind starter kit/Breeze style, MySQL.

## Setup
1. `composer create-project laravel/laravel rental-mobil "^13.0"`
2. Salin folder `app`, `database`, `resources`, `routes` dari paket ini ke project Laravel (merge).
3. Pasang auth starter kit Breeze bila memakai Breeze: `composer require laravel/breeze --dev && php artisan breeze:install blade`
4. Buat database MySQL `rental_mobil`, set `.env` (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).
5. `php artisan migrate --seed`
6. `php artisan storage:link`
7. `npm install && npm run build`
8. `php artisan serve`

Admin seed: `admin@rental.test` / `password` (ubah segera setelah login).
Customer dapat registrasi melalui auth starter kit.

## Fitur pada paket
- role middleware admin/customer; customer catalog, detail, booking, upload dokumen & bukti bayar, booking history.
- admin dashboard, CRUD cars/categories/brands/drivers, payment verification, rental status handling, settings.
- transaksi booking dalam DB transaction dan row-lock mobil; overlap validation mencegah double booking.
- Invoice blade printable. Ekspor laporan disediakan sebagai CSV (Excel-compatible).
- Upload tersimpan di disk private untuk dokumen pelanggan/payment; akses download harus melalui route auth.

## Catatan produksi
Paket ini adalah source starter terstruktur yang harus digabung ke fresh Laravel install dan diuji/ditinjau sebelum deployment.
Midtrans tidak dikonfigurasi; pembayaran manual transfer. PDF invoice dapat ditambahkan dengan `barryvdh/laravel-dompdf`.
Gunakan HTTPS, policy authorization, rate limit auth, backup DB, validasi dokumen, dan set APP_DEBUG=false.

## Feature expansion (Admin CRUD & reporting)
Additional controllers and Blade views included for car CRUD (multi-image upload), category/brand CRUD, driver CRUD, editable CMS settings, customer document verification, review submission, and financial reports. Export CSV is Excel-compatible; print view can be saved as PDF through browser print.

## Register middleware alias (Laravel 13)
In `bootstrap/app.php` within `->withMiddleware(function (Middleware $middleware) { ... })`, register:
`$middleware->alias(['admin' => \App\Http\Middleware\AdminMiddleware::class]);`

## Notes
This expansion uses existing migration columns. For a production-quality app, add policies, robust driver allocation and date-aware availability, audit logs, private document download routes, test coverage, and install Dompdf/PhpSpreadsheet for server-rendered PDF/XLSX output.
