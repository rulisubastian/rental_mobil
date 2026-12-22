<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model {
    protected $fillable=['user_id','car_id','driver_id','start_date','end_date','pickup_at','returned_at','rental_option','days','daily_rate','driver_rate','total_price','late_fee','status','ktp_path','sim_path','payment_proof_path','payment_status','admin_notes','return_condition','review_rating','review_text'];
    protected function casts():array{
        return ['start_date'=>'date','end_date'=>'date','pickup_at'=>'datetime','returned_at'=>'datetime','daily_rate'=>'decimal:2','driver_rate'=>'decimal:2','total_price'=>'decimal:2','late_fee'=>'decimal:2'];
    }

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function car(){
        return $this->belongsTo(Car::class);
    }

    public function driver(){
        return $this->belongsTo(Driver::class);
    }

    public function overlaps($start,$end):bool{
        return $this->start_date <= $end && $this->end_date >= $start;
    }
}
