<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Car;
use Illuminate\Http\Request;

class BookingManagementController extends Controller {
    public function index(){
        return view('admin.bookings.index',['bookings'=>Booking::with(['user','car'])->latest()->paginate(15)]);
    }

    public function update(Request $r, Booking $booking){
        $d=$r->validate(['status'=>'required|in:confirmed,rented,completed,cancelled','payment_status'=>'nullable|in:unpaid,under_review,paid,rejected','return_condition'=>'nullable|string|max:2000']);
        if(($d['status']??null)==='rented'){
            $d['pickup_at']=now();
            $booking->car->update(['status'=>'rented']);
        }

        if(($d['status']??null)==='completed'){
            $d['returned_at']=now();
            $d['late_fee']=$booking->end_date->endOfDay()->diffInHours(now(),false)>0 ? ceil($booking->end_date->endOfDay()->diffInHours(now(),false))*$booking->car->late_fee_per_hour : 0;
            $booking->car->update(['status'=>'available']);
        }

        if(($d['status']??null)==='cancelled'){
            $booking->car->update(['status'=>'available']);
        }

        $booking->update($d);

        return back()->with('success','Transaksi diperbarui.');
    }
}
