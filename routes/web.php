
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DataGuruController;

// Dashboard untuk semua pengunjung
Route::get('/', function () {
    return view('portofolio.dashboard');
})->name('home');

// Data Guru untuk semua pengunjung
Route::get('/data-guru', [DataGuruController::class, 'index'])
    ->name('data-guru');

// About untuk semua pengunjung
Route::get('/about', function () {
    return view('portofolio.about');
})->name('about');

// Login Admin
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('proses_login');
});

// Fitur khusus Admin
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return view('portofolio.dashboard');
    })->name('dashboard');

    // Tambah Guru
    Route::get('/data-guru/tambah', [DataGuruController::class, 'create'])
        ->name('data-guru.create');

    Route::post('/data-guru/simpan', [DataGuruController::class, 'store'])
        ->name('data-guru.store');

    // Edit Guru
    Route::get('/data-guru/{id_guru}/edit', [DataGuruController::class, 'edit'])
        ->name('data-guru.edit');

    Route::put('/data-guru/{id_guru}', [DataGuruController::class, 'update'])
        ->name('data-guru.update');

    // Hapus Guru
    Route::delete('/data-guru/{id_guru}', [DataGuruController::class, 'destroy'])
        ->name('data-guru.destroy');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});
