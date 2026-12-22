<?php

namespace App\Http\Controllers;
use App\Models\Booking;
use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller {
    public function store(Request $r, Car $car){
            $data=$r->validate([
                'start_date'=>'required|date|after_or_equal:today',
                'end_date'=>'required|date|after:start_date',
                'rental_option'=>'required|in:self_drive,with_driver',
                'ktp'=>'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
                'sim'=>'required|file|mimes:jpg,jpeg,png,pdf|max:5120'
            ]);

            $days=max(1, (int) $r->date('end_date')->diffInDays($r->date('start_date'))); // tarif per hari kalender; minimal 1 hari
            $booking=DB::transaction(function() use($car,$data,$r,$days){
            $locked=Car::whereKey($car->id)->lockForUpdate()->firstOrFail();
            $conflict=Booking::where('car_id',$locked->id)->whereIn('status',['pending_payment','confirmed','rented'])
                ->whereDate('start_date','<=',$data['end_date'])->whereDate('end_date','>=',$data['start_date'])->exists();

            if($conflict || $locked->status!=='available')
                throw ValidationException::withMessages(['start_date'=>'Mobil tidak tersedia pada rentang tanggal tersebut.']);
            $driverRate=$data['rental_option']==='with_driver' ? $locked->driver_price_per_day : 0;

            return Booking::create(['user_id'=>auth()->id(),'car_id'=>$locked->id,'start_date'=>$data['start_date'],'end_date'=>$data['end_date'],'rental_option'=>$data['rental_option'],'days'=>$days,'daily_rate'=>$locked->price_per_day,'driver_rate'=>$driverRate,'total_price'=>($locked->price_per_day+$driverRate)*$days,'status'=>'pending_payment','payment_status'=>'unpaid','ktp_path'=>$r->file('ktp')->store('private/booking-docs'),'sim_path'=>$r->file('sim')->store('private/booking-docs')]);
        });
        return redirect()->route('customer.bookings.show',$booking)->with('success','Booking dibuat. Silakan unggah bukti transfer.');
    }

    public function index(){
        return view('customer.bookings.index',['bookings'=>auth()->user()->bookings()->with('car')->latest()->paginate(10)]);
    }

    public function show(Booking $booking){
        abort_unless($booking->user_id===auth()->id(),403);
        return view('customer.bookings.show',compact('booking'));
    }

    public function payment(Request $r, Booking $booking){
        abort_unless($booking->user_id===auth()->id(),403);
        $r->validate(['payment_proof'=>'required|image|mimes:jpg,jpeg,png|max:5120']);
        $booking->update(['payment_proof_path'=>$r->file('payment_proof')->store('private/payment-proofs'),'payment_status'=>'under_review']);
        return back()->with('success','Bukti pembayaran terkirim.');
    }

    public function invoice(Booking $booking){
        abort_unless($booking->user_id===auth()->id() || auth()->user()->isAdmin(),403);
        return view('invoice.show',compact('booking'));
    }
}
