<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;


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

// redirect utama sesuai role
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

// Dashboard Admin
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])->name('admin.dashboard');
});

// Dashboard Manajer
Route::middleware(['auth', 'role:manajer'])->group(function () {
    Route::get('/manajer/dashboard', [DashboardController::class, 'manajer'])->name('manajer.dashboard');
});

// Dashboard Karyawan
Route::middleware(['auth', 'role:karyawan'])->group(function () {
    Route::get('/karyawan/dashboard', [DashboardController::class, 'karyawan'])->name('karyawan.dashboard');
});


// Barang routes (Admin & Manajer bisa CRUD)
Route::middleware(['auth', 'role:admin,manajer'])->group(function () {
    Route::resource('barang', BarangController::class);
});

// Karyawan hanya bisa lihat stok
Route::middleware(['auth', 'role:karyawan'])->group(function () {
    Route::get('/stok', [BarangController::class, 'index'])->name('stok.index');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('users', UserController::class);
});

require __DIR__.'/auth.php';
