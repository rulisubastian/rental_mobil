<?php

namespace App\Http\Controllers;
use App\Models\Car;
use App\Models\Category;
use Illuminate\Http\Request;

class CarController extends Controller {
    public function index(Request $request){
        $cars=Car::with(['brand','category','photos'])->where('status','available')
            ->when($request->category,fn($q)=>$q->where('category_id',$request->category))
            ->when($request->transmission,fn($q)=>$q->where('transmission',$request->transmission))
            ->when($request->seats,fn($q)=>$q->where('seat_capacity','>=',$request->seats))
            ->when($request->min_price,fn($q)=>$q->where('price_per_day','>=',$request->min_price))
            ->when($request->max_price,fn($q)=>$q->where('price_per_day','<=',$request->max_price))->paginate(12)->withQueryString();

        return view('cars.index', ['cars'=>$cars,'categories'=>Category::all()]);
    }

    public function show(Car $car){
        $car->load(['brand','category','photos']);
        return view('cars.show',compact('car'));
    }
}
