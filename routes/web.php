<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// 🔹 Dashboard default (redirect sesuai role)
Route::middleware(['auth', 'verified'])->get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');


// 🔹 Route untuk member

Route::middleware(['auth', 'role:member'])->prefix('member')->name('member.')->group(function () {
    Route::get('/home', [MemberController::class, 'home'])->name('home');
    Route::get('/books', [MemberController::class, 'books'])->name('books');
    Route::get('/books/{id}', [MemberController::class, 'bookDetail'])->name('book.detail');
    Route::post('/books/{id}/borrow', [MemberController::class, 'borrow'])->name('borrow');
    Route::get('/borrows', [MemberController::class, 'borrows'])->name('borrows');
});

// 🔹 Profile (Breeze default)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
