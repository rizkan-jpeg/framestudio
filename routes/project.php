<?php

use App\Http\Controllers\Admin\BookingAdminController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PackageAdminController;
use App\Http\Controllers\Admin\PhotographerAdminController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PackageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PackageController::class, 'home'])->name('home');
Route::get('/paket', [PackageController::class, 'index'])->name('packages.index');
Route::get('/paket/{package}', [PackageController::class, 'show'])->name('packages.show');

Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/dashboard', [BookingController::class, 'dashboard'])->name('dashboard');
    Route::post('/paket/{package}/booking', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/booking', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('/booking/{booking}', [BookingController::class, 'show'])->name('bookings.show');
    Route::post('/booking/{booking}/dp', [BookingController::class, 'payDeposit'])->name('bookings.dp');
    Route::post('/booking/{booking}/lunas', [BookingController::class, 'payOff'])->name('bookings.payoff');
    Route::post('/booking/{booking}/batal', [BookingController::class, 'cancel'])->name('bookings.cancel');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::resource('packages', PackageAdminController::class)->except('show');
    Route::get('photographers', [PhotographerAdminController::class, 'index'])->name('photographers.index');
    Route::post('photographers', [PhotographerAdminController::class, 'store'])->name('photographers.store');
    Route::patch('photographers/{photographer}', [PhotographerAdminController::class, 'update'])->name('photographers.update');
    Route::get('bookings', [BookingAdminController::class, 'index'])->name('bookings.index');
    Route::get('bookings/{booking}', [BookingAdminController::class, 'show'])->name('bookings.show');
    Route::patch('bookings/{booking}', [BookingAdminController::class, 'update'])->name('bookings.update');
});
