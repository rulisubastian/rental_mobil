<x-app-layout>
    <div class="mx-auto max-w-3xl p-6">
        <h1 class="text-2xl font-bold">Form Mobil</h1>
        <form method="POST" enctype="multipart/form-data" action="{{$car->exists?route('admin.cars.update',$car):route('admin.cars.store')}}" class="mt-4 grid gap-3 bg-white p-5">@csrf @if($car->exists)@method('PUT')@endif
            @foreach(['name'=>'Nama mobil','plate_number'=>'Plat nomor','year'=>'Tahun','seat_capacity'=>'Kapasitas kursi','price_per_day'=>'Harga/hari','driver_price_per_day'=>'Tarif sopir/hari','late_fee_per_hour'=>'Denda/jam','late_fee_per_day'=>'Denda/hari'] as $key=>$label)
                <label>{{$label}}
                    <input name="{{$key}}" value="{{old($key,$car->$key)}}" class="block w-full rounded border p-2" required>
                </label>
            @endforeach
            <label>Kategori
                <select name="category_id" class="block w-full border p-2">
                    @foreach($categories as $c)
                        <option value="{{$c->id}}">{{$c->name}}</option>
                    @endforeach
                </select>
            </label>
            <label>Merek
                <select name="brand_id" class="block w-full border p-2">
                    @foreach($brands as $b)
                        <option value="{{$b->id}}">{{$b->name}}</option>
                    @endforeach
                </select>
            </label>
            <label>Transmisi
                <select name="transmission" class="block border p-2">
                    <option>Manual</option>
                    <option>Automatic</option>
                </select>
            </label>
            <label>Status
                <select name="status" class="block border p-2">
                    <option value="available">Tersedia</option>
                    <option value="rented">Disewa</option>
                    <option value="maintenance">Maintenance</option>
                </select>
            </label>
            <label>Fasilitas dipisah koma
                @php
                    $facilitiesText = is_array($car->facilities ?? null)
                        ? implode(', ', $car->facilities)
                        : (is_string($car->facilities ?? null) && is_array(json_decode($car->facilities, true))
                            ? implode(', ', json_decode($car->facilities, true))
                            : ($car->facilities ?? ''));
                @endphp
                <input name="facilities_text" value="{{$facilitiesText}}" class="block border p-2">
            </label>
            <label>Deskripsi
                <textarea name="description" class="block w-full border p-2">{{$car->description}}</textarea>
            </label>
            <label>Foto multiple
                <input type="file" name="photos[]" multiple accept="image/*">
            </label>
            <button class="rounded bg-blue-700 p-3 text-white">Simpan</button>
        </form>
    </div>
</x-app-layout>
