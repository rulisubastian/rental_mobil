<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CarController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BookingManagementController;
use App\Http\Controllers\Admin\CarCrudController;
use App\Http\Controllers\Admin\CategoryBrandController;
use App\Http\Controllers\Admin\DriverCrudController;
use App\Http\Controllers\Admin\SettingCrudController;
use App\Http\Controllers\Admin\ReportCrudController;
use App\Http\Controllers\Admin\CustomerCrudController;
use App\Http\Controllers\ReviewController;

Route::get('/',[CarController::class,'index'])->name('cars.index');
Route::get('/cars/{car}',[CarController::class,'show'])->name('cars.show');
Route::middleware(['auth'])->prefix('customer')->name('customer.')->group(function() {
    Route::get('/bookings',[BookingController::class,'index'])->name('bookings.index');
    Route::post('/cars/{car}/book',[BookingController::class,'store'])->name('bookings.store');
    Route::get('/bookings/{booking}',[BookingController::class,'show'])->name('bookings.show');
    Route::post('/bookings/{booking}/payment',[BookingController::class,'payment'])->name('bookings.payment');
    Route::get('/bookings/{booking}/invoice',[BookingController::class,'invoice'])->name('bookings.invoice');
});

Route::middleware(['auth','admin'])->prefix('admin')->name('admin.')->group(function() {
    Route::get('/',[DashboardController::class,'index'])->name('dashboard');
    Route::get('/bookings',[BookingManagementController::class,'index'])->name('bookings.index');
    Route::patch('/bookings/{booking}',[BookingManagementController::class,'update'])->name('bookings.update');
});

Route::middleware(['auth'])->post('/customer/bookings/{booking}/review',[ReviewController::class,'store'])->name('customer.bookings.review');
Route::middleware(['auth','admin'])->prefix('admin')->name('admin.')->group(function() {
    Route::resource('cars',CarCrudController::class);
    Route::get('/categories',[CategoryBrandController::class,'categories'])->name('categories.index');
    Route::post('/categories',[CategoryBrandController::class,'categoryStore'])->name('categories.store');
    Route::delete('/categories/{category}',[CategoryBrandController::class,'categoryDelete'])->name('categories.destroy');
    Route::get('/brands',[CategoryBrandController::class,'brands'])->name('brands.index');
    Route::post('/brands',[CategoryBrandController::class,'brandStore'])->name('brands.store');
    Route::delete('/brands/{brand}',[CategoryBrandController::class,'brandDelete'])->name('brands.destroy');
    Route::get('/drivers',[DriverCrudController::class,'index'])->name('drivers.index');
    Route::post('/drivers',[DriverCrudController::class,'store'])->name('drivers.store');
    Route::put('/drivers/{driver}',[DriverCrudController::class,'update'])->name('drivers.update');
    Route::delete('/drivers/{driver}',[DriverCrudController::class,'destroy'])->name('drivers.destroy');
    Route::get('/settings',[SettingCrudController::class,'edit'])->name('settings.edit');
    Route::put('/settings',[SettingCrudController::class,'update'])->name('settings.update');
    Route::get('/reports',[ReportCrudController::class,'index'])->name('reports.index');
    Route::get('/reports/csv',[ReportCrudController::class,'csv'])->name('reports.csv');
    Route::get('/reports/print',[ReportCrudController::class,'print'])->name('reports.print');
    Route::get('/customers',[CustomerCrudController::class,'index'])->name('customers.index');
    Route::patch('/customers/{user}/verify',[CustomerCrudController::class,'verify'])->name('customers.verify');
});

require __DIR__.'/auth.php';
