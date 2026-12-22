<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;use App\Models\User;
class CustomerCrudController extends Controller{public function index(){return view('admin.customers.index',['users'=>User::where('role','customer')->latest()->paginate(20)]);}public function verify(User $user){abort_unless($user->role==='customer',404);$user->update(['documents_verified_at'=>now()]);return back()->with('success','Dokumen diverifikasi');}}
