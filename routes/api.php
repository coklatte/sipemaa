<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PengaduanController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\DashboardMahasiswaController;
use App\Http\Controllers\Api\Admin\PengaduanAdminController;
use App\Http\Controllers\Api\Admin\DashboardAdminController;
use App\Http\Controllers\Api\Admin\UserController;
use App\Http\Controllers\Api\Admin\ProfileAdminController;
use App\Http\Controllers\Api\Kajur\DashboardKajurController;
use App\Http\Controllers\Api\Kajur\PengaduanKajurController;

// Endpoint Login (tanpa token)
Route::post('/login', [AuthController::class, 'login']);

// Semua endpoint berikut butuh token (Sanctum)
Route::middleware('auth:sanctum')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout']);

    // Pengaduan Mahasiswa
    Route::get('/pengaduan', [PengaduanController::class, 'index']);
    Route::post('/pengaduan', [PengaduanController::class, 'store']);
    Route::get('/pengaduan/{id}', [PengaduanController::class, 'show']);
    Route::put('/pengaduan/{id}', [PengaduanController::class, 'update']);
    Route::delete('/pengaduan/{id}', [PengaduanController::class, 'destroy']);

    // Profil Mahasiswa
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);
    Route::put('/profile/password', [ProfileController::class, 'updatePassword']);


    // Dashboard Mahasiswa
    Route::get('/dashboard-mahasiswa', [DashboardMahasiswaController::class, 'index']);
});

// Endpoint khusus Admin
Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('/admin/pengaduan', [PengaduanAdminController::class, 'index']);
    Route::put('/admin/pengaduan/{id}', [PengaduanAdminController::class, 'update']);
    Route::get('/admin/dashboard', [DashboardAdminController::class, 'index']);
    Route::get('/admin/users', [UserController::class, 'index']);
    Route::post('/admin/users', [UserController::class, 'store']);
    Route::get('/admin/profile', [ProfileAdminController::class, 'show']);
    Route::put('/admin/profile', [ProfileAdminController::class, 'update']);
    Route::put('/admin/profile/password', [ProfileAdminController::class, 'changePassword']);
});

Route::middleware(['auth:sanctum', 'role:kajur'])->group(function () {
    Route::get('/kajur/dashboard', [DashboardKajurController::class, 'index']);
    Route::get('/kajur/pengaduan', [PengaduanKajurController::class, 'index']);
    Route::get('/kajur/pengaduan/{id}', [PengaduanKajurController::class, 'show']);
    Route::get('/kajur/pengaduan-download', [PengaduanKajurController::class, 'download']);
});
Route::post('/mahasiswa/laporan/kirim', [LaporanController::class, 'kirimLaporan'])
    ->middleware('auth')
    ->name('mahasiswa.laporan.kirim');
