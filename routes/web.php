<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TenantController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LandlordController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth','role:tenant'])->group(function () {
    Route::get('/tenant-dashboard', [TenantController::class, 'index']) -> name('tenant-dashboard');
});

Route::middleware(['auth', 'role:landlord'])->group(function () {
    Route::get('/landlord-dashboard', [LandlordController::class, 'index']) -> name('landlord-dashboard');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin-dashboard', [AdminController::class, 'index']) -> name('admin-dashboard');
});

require __DIR__.'/auth.php';
