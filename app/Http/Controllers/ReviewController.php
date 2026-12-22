<?php

namespace App\Http\Controllers;
use App\Models\Booking;
use Illuminate\Http\Request;

class ReviewController extends Controller{
    public function store(Request $r,Booking $booking){
        abort_unless($booking->user_id===auth()->id(),403);
        abort_unless($booking->status==='completed',422);
        abort_if($booking->review_rating,409);
        $booking->update($r->validate([
            'review_rating'=>'required|integer|min:1|max:5',
            'review_text'=>'nullable|string|max:2000'
        ]));

        return back()->with('success','Ulasan tersimpan');
    }
}
