<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Driver extends Model {
    protected $fillable=['name','phone','license_number','daily_rate','status'];

    protected function casts():array{
        return ['daily_rate'=>'decimal:2'];
    }

    public function bookings(){
        return $this->hasMany(Booking::class);
    }
}
