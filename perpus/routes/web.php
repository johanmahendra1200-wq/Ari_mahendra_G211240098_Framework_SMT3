<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\PinjamController;
use App\Http\Controllers\PerpusController;
use App\Http\Controllers\LoginController;

// Login routes (accessible without authentication)
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'authenticate']);
Route::post('/guest-login', [LoginController::class, 'guestLogin']);

// Logout route
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Main perpus route (requires authentication)
Route::get('/', [LoginController::class, 'showLoginForm']);
Route::get('/perpus', [PerpusController::class, 'index'])->middleware('auth');

Route::get('/ftik', function () {
    return view('ftik');
});

Route::get('/info', function () {
    return view('info', ['progdi' => 'TI']);
});

Route::get('/info/{kd}', [InfoController::class, 'infoMhs']);

Route::get('/buku', [BukuController::class, 'index'])->middleware(['auth', 'admin_only']);
Route::get('/buku/add', [BukuController::class, 'add_new'])->middleware(['auth', 'admin_only']);
Route::post('/buku/save', [BukuController::class, 'save'])->middleware(['auth', 'admin_only']);
Route::get('/buku/edit/{id}', [BukuController::class, 'edit'])->middleware(['auth', 'admin_only']);
Route::get('/buku/delete/{id}', [BukuController::class, 'delete'])->middleware(['auth', 'admin_only']);

// Anggota routes
Route::get('/anggota', [AnggotaController::class, 'index'])->middleware(['auth', 'admin_only']);
Route::get('/anggota/add', [AnggotaController::class, 'add_new'])->middleware(['auth', 'admin_only']);
Route::post('/anggota/save', [AnggotaController::class, 'save'])->middleware(['auth', 'admin_only']);
Route::get('/anggota/edit/{id}', [AnggotaController::class, 'edit'])->middleware(['auth', 'admin_only']);
Route::get('/anggota/delete/{id}', [AnggotaController::class, 'delete'])->middleware(['auth', 'admin_only']);

// Pinjam routes (accessible by both admin and guest, but guest can only view)
Route::get('/pinjam', [PinjamController::class, 'index'])->middleware('auth');
Route::get('/pinjam/add', [PinjamController::class, 'add_new'])->middleware(['auth', 'guest_readonly']);
Route::post('/pinjam/save', [PinjamController::class, 'save'])->middleware(['auth', 'guest_readonly']);
Route::get('/pinjam/edit/{id}', [PinjamController::class, 'edit'])->middleware(['auth', 'guest_readonly']);
Route::get('/pinjam/delete/{id}', [PinjamController::class, 'delete'])->middleware(['auth', 'guest_readonly']);