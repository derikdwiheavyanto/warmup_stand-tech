<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DriversController;
use App\Http\Controllers\TruckController;
use Illuminate\Support\Facades\Route;


Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Drivers
Route::get('driver/data', [DriversController::class, 'getData'])->name('driver.data');
Route::resource('driver', DriversController::class);

// Trucks
Route::get('truck/data', [TruckController::class, 'getData'])->name('truck.data');
Route::post('truck/{truck}/assign', [TruckController::class, 'assignDriver'])->name('truck.assign-driver');
Route::put('truck/{truck}/release', [TruckController::class, 'releaseDriver'])->name('truck.release-driver');
Route::resource('truck', TruckController::class);
