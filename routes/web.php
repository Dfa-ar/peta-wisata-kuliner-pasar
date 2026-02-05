<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TouristController;
use App\Http\Controllers\EventController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// --- 1. GUEST (Belum Login) ---
Route::middleware('guest')->group(function () {
    // Login
    Route::get('/login', [AuthController::class, 'index'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    // Register (Daftar Akun Turis)
    Route::get('/register', [AuthController::class, 'register_form'])->name('register');
    Route::post('/register', [AuthController::class, 'register_process'])->name('register.process');
});

// --- 2. AUTH UMUM (Bisa Diakses Admin & Turis) ---
Route::middleware('auth')->group(function () {
    
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Halaman Profil User
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'index'])->name('profile.index');

    // Fitur Toggle Favorit (Like/Unlike)
    Route::post('/favorite/toggle/{place_id}', [\App\Http\Controllers\FavoriteController::class, 'toggle'])->name('favorite.toggle');
    
    // Route untuk melihat detail tempat 
    Route::get('/place/{place}', [TouristController::class, 'show'])->name('place.show');

    // Review Store (Sudah ada)
    Route::post('/place/{id}/review', [TouristController::class, 'storeReview'])->name('review.store');

    // TAMBAHKAN INI: Route Hapus Review
    Route::delete('/review/{id}', [TouristController::class, 'deleteReview'])->name('review.destroy');
});

// --- 3. KHUSUS ADMIN (Diproteksi Middleware 'is_admin') ---
Route::middleware(['auth', 'is_admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard Admin
    Route::get('/dashboard', function () {
        return view('admin.dashboard'); 
    })->name('dashboard');

    // CRUD Data Master
    Route::resource('categories', \App\Http\Controllers\CategoryController::class);
    Route::resource('places', \App\Http\Controllers\PlaceController::class);
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class);

    // ====> CRUD EVENTS <====
    Route::resource('events', EventController::class);
});

// --- 4. HALAMAN UTAMA (Peta) ---
Route::get('/', [TouristController::class, 'index'])->name('home');

// Redirect opsional jika user mengetik /peta manual
Route::get('/peta', function() {
    return redirect()->route('home');
});