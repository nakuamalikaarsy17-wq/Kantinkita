<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\CanteenController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController; // Controller Pesanan Admin
use App\Http\Controllers\Mahasiswa\KatalogController;
use App\Http\Controllers\Mahasiswa\CartController;
use App\Http\Controllers\Mahasiswa\PesananController as MahasiswaPesananController;
use App\Http\Controllers\Petugas\OrderController as PetugasOrderController;
use App\Models\Menu;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Aplikasi KantinKita
|--------------------------------------------------------------------------
*/

// Halaman Utama / Landing Page
Route::get('/', function () {
    $featuredMenus = Schema::hasTable('menus') && Schema::hasTable('canteens')
        ? Menu::with('canteen')->where('stok', '>', 0)->latest()->take(3)->get()
        : collect();

    return view('welcome', compact('featuredMenus'));
});

// Dashboard Umum
Route::view('/dashboard', 'dashboard')->middleware(['auth', 'verified'])->name('dashboard');

// Group Route khusus user yang sudah Login (Auth)
Route::middleware('auth')->group(function () {
    
    // Fitur Edit Profile (Bawaan Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ==========================================
    // SISI ADMIN KANTIN (Khusus Role Admin)
    // ==========================================
    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::resource('canteens', CanteenController::class)->except('show');

        // Kelola Menu
        Route::resource('menus', MenuController::class);
        
        // Kelola Pesanan Masuk & Atur Estimasi Tiba
        Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::patch('/orders/{id}/estimasi', [AdminOrderController::class, 'updateEstimasi'])->name('orders.updateEstimasi');
    });

    // ==========================================
    // SISI MAHASISWA (Khusus Role Mahasiswa)
    // ==========================================
    Route::prefix('mahasiswa')->name('mahasiswa.')->middleware('role:mahasiswa')->group(function () {
        // Katalog Menu
        Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog.index');

        // Keranjang Belanja (Cart) & Checkout
        Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
        Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
        Route::patch('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
        Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
        Route::post('/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');

        // Riwayat & Status Pesanan
        Route::get('/pesanan', [MahasiswaPesananController::class, 'index'])->name('pesanan.index');
        Route::get('/pesanan/{id}', [MahasiswaPesananController::class, 'show'])->name('pesanan.show');
    });

    // ==========================================
    // SISI PETUGAS PENGANTAR (Khusus Role Petugas)
    // ==========================================
    Route::prefix('petugas')->name('petugas.')->middleware('role:petugas')->group(function () {
        Route::get('/orders', [PetugasOrderController::class, 'index'])->name('orders.index');
        Route::patch('/orders/{id}/status', [PetugasOrderController::class, 'updateStatus'])->name('orders.updateStatus');
    });

});

// Autentikasi Bawaan Breeze (Login, Register, Logout, dll)
require __DIR__.'/auth.php';