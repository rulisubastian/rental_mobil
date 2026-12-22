<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller; use App\Models\Car; use App\Models\Category; use App\Models\Brand; use Illuminate\Http\Request; use Illuminate\Support\Str; use Illuminate\Support\Facades\Storage;
class CarCrudController extends Controller {
 public function index(){return view('admin.cars.index',['cars'=>Car::with(['brand','category'])->latest()->paginate(15)]);}
 public function create(){return view('admin.cars.form',['car'=>new Car,'categories'=>Category::all(),'brands'=>Brand::all()]);}
 public function store(Request $r){$d=$this->validateCar($r);$d['slug']=Str::slug($d['name']).'-'.Str::random(5);$d['facilities']=array_filter(array_map('trim',explode(',',$r->input('facilities_text',''))));$car=Car::create($d);$this->savePhotos($r,$car);return redirect()->route('admin.cars.index')->with('success','Mobil dibuat');}
 public function edit(Car $car){return view('admin.cars.form',['car'=>$car,'categories'=>Category::all(),'brands'=>Brand::all()]);}
 public function update(Request $r,Car $car){$d=$this->validateCar($r,$car);$d['facilities']=array_filter(array_map('trim',explode(',',$r->input('facilities_text',''))));$car->update($d);$this->savePhotos($r,$car);return back()->with('success','Mobil diperbarui');}
 public function destroy(Car $car){abort_if($car->bookings()->whereIn('status',['confirmed','rented'])->exists(),409,'Booking aktif masih ada');foreach($car->photos as $p)Storage::disk('public')->delete($p->path);$car->delete();return back();}
 private function validateCar(Request $r,?Car $car=null){return $r->validate(['category_id'=>'required|exists:categories,id','brand_id'=>'required|exists:brands,id','name'=>'required|string|max:150','plate_number'=>'required|string|max:30|unique:cars,plate_number,'.($car?->id??'NULL').',id','year'=>'required|integer|min:1980|max:'.(date('Y')+1),'transmission'=>'required|in:Manual,Automatic','seat_capacity'=>'required|integer|min:1|max:20','price_per_day'=>'required|numeric|min:0','driver_price_per_day'=>'nullable|numeric|min:0','late_fee_per_hour'=>'nullable|numeric|min:0','late_fee_per_day'=>'nullable|numeric|min:0','status'=>'required|in:available,rented,maintenance','description'=>'nullable|string','photos'=>'nullable|array|max:10','photos.*'=>'image|mimes:jpg,jpeg,png,webp|max:5120']);}
 private function savePhotos(Request $r,Car $car){foreach($r->file('photos',[]) as $file)$car->photos()->create(['path'=>$file->store('cars','public'),'sort_order'=>$car->photos()->count()]);}
}
