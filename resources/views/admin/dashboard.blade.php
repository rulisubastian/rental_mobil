<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin Rental</title>
    <script src="https://tailwindcss.com"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-50 text-slate-900">
    <!-- Navbar Sederhana Admin -->
    <nav class="bg-white shadow-sm border-b">
        <div class="mx-auto max-w-7xl px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-6">
                <a href="{{ route('admin.dashboard') }}" class="font-bold text-lg text-blue-700">Admin Rental</a>
                <a href="{{ route('admin.bookings.index') }}" class="text-sm text-slate-600 hover:text-blue-700">Transaksi</a>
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

    <!-- Konten Utama Dashboard -->
    <main class="mx-auto max-w-7xl p-6">
        <h1 class="text-3xl font-bold">Dashboard Admin Rental</h1>

        <div class="mt-6 grid gap-4 md:grid-cols-4">
            @foreach([
                'Pendapatan bulan ini' => 'Rp ' . number_format($revenue, 0, ',', '.'),
                'Mobil tersedia' => $available,
                'Mobil disewa' => $rented,
                'Booking baru' => $newBookings
            ] as $label => $value)
                <div class="rounded-xl bg-white p-5 shadow">
                    <p class="text-slate-500">{{ $label }}</p>
                    <p class="mt-2 text-2xl font-bold">{{ $value }}</p>
                </div>
            @endforeach
        </div>

        <a class="mt-6 inline-block text-blue-700 underline" href="{{ route('admin.bookings.index') }}">
            Kelola transaksi →
        </a>
    </main>
</body>

</html>
