<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\LibraryController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::post('/register', [AuthController::class, 'register'])->name('register');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', [LibraryController::class, 'home'])->name('home');
    Route::get('/rak-buku', [LibraryController::class, 'books'])->name('books');
    Route::middleware('role:member')->group(function () {
        Route::get('/peminjaman', [LibraryController::class, 'borrowForm'])->name('loans.create');
        Route::post('/peminjaman', [LibraryController::class, 'requestLoan'])->name('loans.store');
        Route::get('/profil', [LibraryController::class, 'profile'])->name('profile');
    });
    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::get('/', [LibraryController::class, 'admin'])->name('dashboard');
        Route::post('/buku', [LibraryController::class, 'storeBook'])->name('books.store');
        Route::put('/buku/{book}', [LibraryController::class, 'updateBook'])->name('books.update');
        Route::delete('/buku/{book}', [LibraryController::class, 'deleteBook'])->name('books.delete');
        Route::post('/kategori', [LibraryController::class, 'storeCategory'])->name('categories.store');
        Route::put('/kategori/{category}', [LibraryController::class, 'updateCategory'])->name('categories.update');
        Route::delete('/kategori/{category}', [LibraryController::class, 'deleteCategory'])->name('categories.delete');
        Route::post('/anggota', [LibraryController::class, 'storeMember'])->name('members.store');
        Route::put('/anggota/{user}', [LibraryController::class, 'updateMember'])->name('members.update');
        Route::delete('/anggota/{user}', [LibraryController::class, 'deleteMember'])->name('members.delete');
        Route::put('/peminjaman/{loan}', [LibraryController::class, 'updateLoan'])->name('loans.update');
    });
});
