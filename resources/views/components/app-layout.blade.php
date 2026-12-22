<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Manajemen Booking - Admin Rental</title>
    <script src="https://tailwindcss.com"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-50 text-slate-900">
    <!-- Navbar Admin -->
    <nav class="bg-white shadow-sm border-b">
        <div class="mx-auto max-w-7xl px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-6">
                <a href="{{ route('admin.dashboard') }}" class="font-bold text-lg text-blue-700">Admin Rental</a>
                <a href="{{ route('admin.bookings.index') }}" class="text-sm font-semibold text-blue-700">Transaksi</a>
                <a href="{{ route('admin.cars.index') }}" class="text-sm text-slate-600 hover:text-blue-700">Mobil</a>
                <a href="{{ route('admin.customers.index') }}" class="text-sm text-slate-600 hover:text-blue-700">Customer</a>
                <a href="{{ route('admin.reports.index') }}" class="text-sm text-slate-600 hover:text-blue-700">Laporan</a>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-sm font-medium text-red-600 hover:underline">
                    Logout
                </button>
            </form>
        </div>
    </nav>

    <!-- Konten Utama -->
    <main class="mx-auto max-w-7xl p-6">
        {{ $slot }}
    </main>
</body>

</html>
