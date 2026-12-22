<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Car;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller {
 public function index(){
    return view('admin.dashboard', [
            'revenue' => Booking::where('payment_status', 'paid')
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->sum('total_price'),
            'available' => Car::where('status', 'available')->count(),
            'rented' => Car::where('status', 'rented')->count(),
            'newBookings' => Booking::where('status', 'pending_payment')->count(),
            'chart' => Booking::selectRaw("TO_CHAR(created_at, 'YYYY-MM') as month, COUNT(*) as total")
                ->groupBy('month')
                ->orderBy('month')
                ->limit(12)
                ->get(),
        ]);
    }
}
