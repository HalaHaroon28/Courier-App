<?php

use App\Http\Controllers\CourierController;
use App\Http\Controllers\Rider\CourierController as RiderCourierController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('partials.dashboard');
})->name('home');

Route::get('/login', [UserController::class, 'login'])->name('login');
Route::post('login', [UserController::class,'logincheck'])->name('logincheck');
Route::post('logout', [UserController::class,'logout'])->name('logout');
Route::get('dashboard' , [UserController::class, 'goDashboard'])->name('dashboard');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/couriers', [CourierController::class, 'index'])->name('couriers.index');
    Route::get('/couriers/create', [CourierController::class, 'create'])->name('couriers.create');
    Route::post('/couriers', [CourierController::class, 'store'])->name('couriers.store');
    Route::get('/couriers/{id}/edit', [CourierController::class, 'edit'])->name('couriers.edit');
    Route::put('/couriers/{id}', [CourierController::class, 'update'])->name('couriers.update');
    Route::delete('/couriers/{id}', [CourierController::class, 'destroy'])->name('couriers.destroy');
    
    Route::post('/couriers/bulk-delete', [CourierController::class, 'bulkDelete'])->name('couriers.bulk-delete');
});

Route::prefix('rider')->name('rider.')->group(function () {
    // Dashboard
    Route::get('/dashboard', function () {
        if (!Auth::check() || Auth::user()->usertype !== 'rider') {
            abort(403, 'Unauthorized access. Only riders allowed.');
        }
        return view('partials.rider.dashboard');
    })->name('dashboard');

    Route::get('/couriers', [RiderCourierController::class, 'index'])->name('couriers.index');
    Route::get('/couriers/{id}', [RiderCourierController::class, 'show'])->name('couriers.show');
    Route::get('/couriers/{id}/edit', [RiderCourierController::class, 'edit'])->name('couriers.edit');
    Route::put('/couriers/{id}', [RiderCourierController::class, 'update'])->name('couriers.update');
});


Route::get('/track', [App\Http\Controllers\TrackController::class, 'index'])->name('track.courier');
