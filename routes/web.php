<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Mahasiswa\ProfilController;
use App\Http\Controllers\Kajur\LaporanController;
use App\Models\User;
use App\Notifications\LaporanDiproses;
use App\Notifications\LaporanBaruMasuk;

// Halaman Utama & Login
Route::view('/', 'home')->name('home');
Route::view('/login', 'login')->name('login');

// Route untuk handle login
Route::post('/login', function () {
    $credentials = request()->only('email', 'password');
    $selectedRole = request()->input('role');

    if (Auth::attempt($credentials)) {
        $user = Auth::user();

        // Validasi role yang dipilih sesuai dengan role di database
        if ($user->role !== $selectedRole) {
            Auth::logout();
            return back()->withErrors(['role' => 'Role yang dipilih tidak sesuai dengan akun Anda.']);
        }

        // Redirect berdasarkan role
        if ($user->role === 'mahasiswa') {
            return redirect()->route('mahasiswa.dashboard');
        } elseif ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($user->role === 'kajur') {
            return redirect()->route('kajur.dashboard');
        }

        return redirect()->route('mahasiswa.dashboard'); // default
    }

    return back()->withErrors(['email' => 'Email atau password salah.']);
})->name('login.post');

// =================== MAHASISWA ===================
Route::middleware('auth')->group(function () {
    Route::get('/mahasiswa/dashboard', [App\Http\Controllers\Mahasiswa\DashboardController::class, 'index'])->name('mahasiswa.dashboard');
    Route::get('/mahasiswa/pengaduan', [App\Http\Controllers\Mahasiswa\PengaduanController::class, 'index'])->name('mahasiswa.pengaduan');
    Route::get('/mahasiswa/pengaduan/{id}', [App\Http\Controllers\Mahasiswa\PengaduanController::class, 'show'])->name('mahasiswa.pengaduan.detail');
    Route::post('/mahasiswa/pengaduan', [App\Http\Controllers\Mahasiswa\PengaduanController::class, 'store'])->name('mahasiswa.pengaduan.store');
    Route::get('/mahasiswa/profil', [App\Http\Controllers\Mahasiswa\ProfilController::class, 'index'])->name('mahasiswa.profil');
    Route::put('/mahasiswa/profil/password', [App\Http\Controllers\Mahasiswa\ProfilController::class, 'updatePassword'])->name('mahasiswa.updatePassword');
});

// Logout
Route::post('/logout', function () {
    Auth::logout();
    return redirect('/');
})->name('logout');

// =================== ADMIN ===================
Route::middleware('auth')->group(function () {
    Route::get('/admin/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/laporan-masuk', [App\Http\Controllers\Admin\PengaduanController::class, 'index'])->name('admin.laporan.masuk');
    Route::put('/admin/pengaduan/{id}/status', [App\Http\Controllers\Admin\PengaduanController::class, 'updateStatus'])->name('admin.pengaduan.updateStatus');
    Route::get('/admin/profil', [App\Http\Controllers\Admin\ProfilController::class, 'index'])->name('admin.profil');
    Route::put('/admin/update-password', [App\Http\Controllers\Admin\ProfilController::class, 'updatePassword'])->name('admin.updatePassword');

    // User Management Routes
    Route::get('/admin/users', [App\Http\Controllers\Admin\UserController::class, 'index'])->name('admin.users.index');
    Route::get('/admin/users/create', [App\Http\Controllers\Admin\UserController::class, 'create'])->name('admin.users.create');
    Route::post('/admin/users', [App\Http\Controllers\Admin\UserController::class, 'store'])->name('admin.users.store');
    Route::get('/admin/users/{user}/edit', [App\Http\Controllers\Admin\UserController::class, 'edit'])->name('admin.users.edit');
    Route::put('/admin/users/{user}', [App\Http\Controllers\Admin\UserController::class, 'update'])->name('admin.users.update');
    Route::delete('/admin/users/{user}', [App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('admin.users.destroy');
});
Route::get('/test-email', function () {
    $admin = User::where('role', 'admin')->first();

    if (!$admin) {
        return 'Admin tidak ditemukan.';
    }

    $admin->notify(new LaporanBaruMasuk("Tes Pengaduan SIPEMA", "2205102100"));

    return 'Email tes berhasil dikirim ke ' . $admin->email;
});
// =================== KAJUR ===================
Route::middleware('auth')->group(function () {
    Route::get('/kajur/dashboard', [App\Http\Controllers\Kajur\DashboardController::class, 'index'])->name('kajur.dashboard');
    Route::get('/kajur/semua-laporan', [App\Http\Controllers\Kajur\LaporanController::class, 'index'])->name('kajur.semua-laporan');
    Route::get('/kajur/laporan-export', [App\Http\Controllers\Kajur\LaporanController::class, 'export'])->name('kajur.laporan-export');
    Route::get('/kajur/profil', [App\Http\Controllers\Kajur\ProfilController::class, 'index'])->name('kajur.profil');
    Route::put('/kajur/update-password', [App\Http\Controllers\Kajur\ProfilController::class, 'updatePassword'])->name('kajur.updatePassword');
});
