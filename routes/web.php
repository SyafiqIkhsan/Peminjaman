<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PeminjamanController;
use App\Models\User;
use App\Models\Peminjaman;
use App\Models\Book;

// Redirect halaman utama ke dashboard
Route::get('/', function () {
    return redirect()->route('buku.index');
});

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', function () {
    $totalBuku       = Book::count();
    $totalAnggota    = User::count();
    $totalPeminjaman = Peminjaman::count();
    $totalKembali    = Peminjaman::where('status', 'dikembalikan')->count();
    $totalDipinjam   = Peminjaman::where('status', 'dipinjam')->count();
    $peminjaman = Peminjaman::with(['anggota', 'buku'])
                    ->latest()
                    ->take(5)
                    ->get();

    return view('dashboard', compact(
        'totalBuku',
        'totalAnggota',
        'totalPeminjaman',
        'totalKembali',
        'totalDipinjam',
        'peminjaman'
    ));
})->name('dashboard');


    Route::resource('kategori', CategoryController::class);
    Route::resource('anggota', UserController::class);
    Route::resource('buku', BukuController::class);
    Route::resource('peminjaman', PeminjamanController::class);

    Route::post('peminjaman/{id}/kembalikan', [PeminjamanController::class, 'kembalikan'])
         ->name('peminjaman.kembalikan');
});

// Route auth bawaan Breeze (login, register, logout)
require __DIR__.'/auth.php';
