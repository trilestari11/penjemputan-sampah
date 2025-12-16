<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WilayahController;
use App\Http\Controllers\JenisSampahController;
use App\Http\Controllers\PenjemputanController;
use App\Http\Controllers\PenugasanController;
use App\Http\Controllers\BuktiPenjemputanController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\WargaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        $user = auth()->user();
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($user->role === 'petugas') {
            return redirect()->route('petugas.dashboard');
        } else {
            return view('dashboard');
        }
    })->name('dashboard');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ADMIN ROUTES
Route::middleware(['auth','role:admin'])->prefix('admin')->name('admin.')->group(function(){
    Route::get('dashboard', [App\Http\Controllers\Admin\AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('users', App\Http\Controllers\Admin\UserController::class);
    Route::resource('wilayah', WilayahController::class);
    Route::resource('jenis_sampah', JenisSampahController::class);
    Route::resource('penjemputan', PenjemputanController::class)->only(['index','show']);
    Route::post('penjemputan/{penjemputan}/status', [PenjemputanController::class, 'updateStatus'])->name('penjemputan.updateStatus');
    Route::resource('penugasan', PenugasanController::class)->only(['index','create','store','show']);
});

// PETUGAS ROUTES
Route::middleware(['auth','role:petugas'])->prefix('petugas')->name('petugas.')->group(function(){
    Route::get('dashboard', [PetugasController::class, 'dashboard'])->name('dashboard');
    Route::get('penjemputan/{penjemputan}', [PetugasController::class, 'detail'])->name('detail');
    Route::post('penjemputan/{penjemputan}/status', [PetugasController::class, 'updateStatus'])->name('updateStatus');
    Route::post('penjemputan/{penjemputan}/bukti', [BuktiPenjemputanController::class, 'store'])->name('bukti.store');
    Route::get('history', [PetugasController::class, 'history'])->name('history');
});

// WARGA ROUTES
Route::middleware(['auth','role:warga'])->group(function(){
    Route::prefix('warga')->name('warga.')->group(function(){
        Route::get('profile', [WargaController::class, 'editProfile'])->name('profile.edit');
        Route::post('profile', [WargaController::class, 'updateProfile'])->name('profile.update');
    });
    
    // Penjemputan routes for Warga
    Route::resource('penjemputan', PenjemputanController::class)->except(['destroy']);
});

require __DIR__.'/auth.php';
