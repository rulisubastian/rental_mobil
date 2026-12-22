<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>{{ $car->name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-50">
    <main class="mx-auto max-w-3xl p-6">
        <a href="{{ route('cars.index') }}">← Katalog</a>

        <div class="mt-4 rounded-xl bg-white p-6 shadow">
            <h1 class="text-3xl font-bold">
                {{ $car->brand->name }} {{ $car->name }}
            </h1>
            <p class="my-3">{{ $car->year }} • {{ $car->transmission }} • {{ $car->seat_capacity }} kursi</p>
            <p>{{ $car->description }}</p>
            <p class="mt-4 font-bold">Rp {{ number_format($car->price_per_day, 0, ',', '.') }}/hari</p>

            @php
                $facilities = is_array($car->facilities)
                    ? $car->facilities
                    : (json_decode($car->facilities, true) ?? explode(',', (string) $car->facilities));
            @endphp

            <ul class="my-3 list-disc pl-6">
                @foreach ($facilities as $f)
                    @if (trim($f) !== '')
                        <li>{{ trim($f) }}</li>
                    @endif
                @endforeach
            </ul>
        </div>
    </main>
</body>

</html>
