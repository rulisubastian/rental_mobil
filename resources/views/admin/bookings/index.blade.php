<x-app-layout>
    <div class="mx-auto max-w-7xl p-6">
        <h1 class="text-2xl font-bold">Manajemen Booking</h1>
        @foreach($bookings as $b)
            <form method="POST" action="{{route('admin.bookings.update',$b)}}" class="my-3 flex flex-wrap items-center gap-3 rounded bg-white p-4 shadow">
                @csrf @method('PATCH')
                <div class="min-w-64">
                    <b>#{{$b->id}} — {{$b->user->name}} / {{$b->car->name}}</b>
                    <p>{{$b->start_date}} → {{$b->end_date}} | {{$b->status}} | {{$b->payment_status}}</p>
                </div>
                <select name="status" class="rounded border p-2">
                    <option value="confirmed" @selected($b->status === 'confirmed')>Dikonfirmasi</option>
                    <option value="rented" @selected($b->status === 'rented')>Sedang disewa</option>
                    <option value="completed" @selected($b->status === 'completed')>Selesai</option>
                    <option value="cancelled" @selected($b->status === 'cancelled')>Dibatalkan</option>
                </select>
                <select name="payment_status" class="rounded border p-2">
                    <option value="paid" @selected($b->payment_status === 'paid')>Paid / validasi transfer</option>
                    <option value="rejected" @selected($b->payment_status === 'rejected')>Ditolak</option>
                    <option value="under_review" @selected($b->payment_status === 'under_review')>Review</option>
                    <option value="unpaid" @selected($b->payment_status === 'unpaid')>Belum bayar</option>
                </select>
                <input name="return_condition" value="{{ $b->return_condition }}" placeholder="Catatan kondisi" class="rounded border p-2">
                <button class="rounded bg-blue-700 px-3 py-2 text-white">Update</button>
            </form>
        @endforeach
        {{$bookings->links()}}
    </div>
</x-app-layout>
