<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductPageController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Rute Publik (Bisa diakses semua orang)
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/produk', [ProductPageController::class, 'index'])->name('produk.index');
Route::get('/produk/{product:slug}', [ProductPageController::class, 'show'])->name('produk.show');
Route::get('/search', [SearchController::class, 'index'])->name('search.index');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/kategori/{category:slug}', [ProductPageController::class, 'byCategory'])->name('produk.by_category');

/*
|--------------------------------------------------------------------------
| Rute "Gerbang Penjaga" setelah Login/Register
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    if (Auth::user()->role === 'admin') {
        // Jika admin, arahkan ke dashboard admin
        return redirect()->route('admin.dashboard');
    } else {
        // Jika pelanggan, arahkan kembali ke halaman utama (homepage)
        return redirect()->route('home');
    }
})->middleware(['auth', 'verified'])->name('dashboard');


/*
|--------------------------------------------------------------------------
| Rute Khusus Pengguna Terautentikasi (Pelanggan & Admin)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // Rute untuk mengelola profil pengguna
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Rute untuk mengirim ulasan (hanya bisa oleh user yang login)
    Route::post('/reviews/{product}', [ReviewController::class, 'store'])->name('reviews.store');
});


/*
|--------------------------------------------------------------------------
| Rute Khusus Admin
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        Route::resource('categories', CategoryController::class);
        Route::resource('products', ProductController::class);
    });


// Rute bawaan untuk proses autentikasi (login, register, dll)
require __DIR__.'/auth.php';