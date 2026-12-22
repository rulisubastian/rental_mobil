<!doctype html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Katalog Rental Mobil</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-slate-50 text-slate-800">
        <main class="mx-auto max-w-6xl p-6">
            <h1 class="mb-6 text-3xl font-bold">Katalog Mobil</h1>
            <form class="mb-6 grid gap-3 rounded-xl bg-white p-4 shadow md:grid-cols-5">
                <select name="category" class="rounded border p-2">
                    <option value="">Semua kategori</option>
                    @foreach($categories as $c)
                        <option value="{{$c->id}}">{{$c->name}}</option>
                    @endforeach
                </select>
                <select name="transmission" class="rounded border p-2">
                    <option value="">Transmisi</option>
                    <option>Manual</option>
                    <option>Automatic</option>
                </select>
                <input name="seats" type="number" min="1" placeholder="Kapasitas kursi min" class="rounded border p-2">
                <input name="min_price" type="number" placeholder="Harga minimum" class="rounded border p-2">
                <input name="max_price" type="number" placeholder="Harga maksimum" class="rounded border p-2">
                <button class="rounded bg-blue-700 p-2 text-white md:col-span-5">Filter</button>
            </form>
            <section class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @forelse($cars as $car)
                    <article class="overflow-hidden rounded-xl bg-white shadow">
                        <div class="p-5">
                            <p class="text-sm text-slate-500">{{$car->brand->name}} • {{$car->category->name}}</p>
                            <h2 class="text-xl font-semibold">{{$car->name}}</h2>
                            <p class="my-3">{{$car->seat_capacity}} kursi • {{$car->transmission}}</p>
                            <p class="font-bold text-blue-700">Rp {{number_format($car->price_per_day,0,',','.')}} / hari</p>
                            <a class="mt-4 inline-block rounded bg-slate-900 px-4 py-2 text-white" href="{{route('cars.show',$car)}}">Detail & Booking</a>
                        </div>
                    </article>
                @empty
                    <p>Belum ada mobil tersedia.</p>
                @endforelse
            </section>
            <div class("mt-6")>{{$cars->links()}}</div>
        </main>
    </body>
</html>
