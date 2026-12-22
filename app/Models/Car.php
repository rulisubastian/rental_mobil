<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Car extends Model {
    protected $fillable=['category_id','brand_id','name','slug','plate_number','year','transmission','seat_capacity','price_per_day','driver_price_per_day','late_fee_per_hour','late_fee_per_day','status','description','facilities'];
    protected function casts(): array{
        return ['facilities'=>'array','price_per_day'=>'decimal:2','driver_price_per_day'=>'decimal:2','late_fee_per_hour'=>'decimal:2','late_fee_per_day'=>'decimal:2'];
    }

    public function category(){
        return $this->belongsTo(Category::class);
    }

    public function brand(){
        return $this->belongsTo(Brand::class);
    }

    public function photos(){
        return $this->hasMany(CarPhoto::class)->orderBy('sort_order');
    }

    public function bookings(){
        return $this->hasMany(Booking::class);
    }
}
