<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicBookController;

Route::get('/', [PublicBookController::class, 'index'])->name('home');

// 2. Pintu "Jelajahi" (Langsung Buku)
Route::get('/jelajahi', [PublicBookController::class, 'index'])->name('explore');

Route::get('/buku/{book:slug}', [PublicBookController::class, 'show'])->name('book.show');


Route::get('/dashboard', function () {
    // Ambil data pinjaman milik user yang sedang login, urutkan dari yang terbaru
    $loans = Auth::user()->loans()->with('book')->latest()->get();
    
    // Kirim data $loans ke view
    return view('dashboard', compact('loans'));
})->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware('auth')->group(function () {
    // Management Profil Bawaan Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    Route::post('/loan/{book}', [LoanController::class, 'store'])->name('loan.store');
});


require __DIR__.'/auth.php';

