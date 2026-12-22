<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;use App\Models\Category;use App\Models\Brand;use Illuminate\Http\Request;use Illuminate\Support\Str;
class CategoryBrandController extends Controller{
 public function categories(){return view('admin.taxonomy.categories',['items'=>Category::withCount('cars')->paginate(15)]);} public function categoryStore(Request $r){$d=$r->validate(['name'=>'required|string|max:100','description'=>'nullable|string']);Category::create($d+['slug'=>Str::slug($d['name']).'-'.Str::random(4)]);return back();} public function categoryDelete(Category $category){abort_if($category->cars()->exists(),409);$category->delete();return back();}
 public function brands(){return view('admin.taxonomy.brands',['items'=>Brand::withCount('cars')->paginate(15)]);} public function brandStore(Request $r){$d=$r->validate(['name'=>'required|string|max:100']);Brand::create($d+['slug'=>Str::slug($d['name']).'-'.Str::random(4)]);return back();} public function brandDelete(Brand $brand){abort_if($brand->cars()->exists(),409);$brand->delete();return back();}
}
