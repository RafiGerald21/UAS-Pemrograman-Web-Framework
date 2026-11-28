<?php

use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/borrowings', [BorrowingController::class, 'index'])->name('borrowings.index');
    Route::get('/borrowings/{borrowing}', [BorrowingController::class, 'show'])->name('borrowings.show');
    Route::patch('/borrowings/{borrowing}/return', [BorrowingController::class, 'returnBook'])->name('borrowings.return');
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::resource('users', UserController::class)->middleware('can:manage-users');

    // Route sementara biar link navigasi di app.blade.php nggak error sebelum fitur teman digabung
    Route::get('/books', fn () => 'Halaman Books (dikerjakan Teman 1)')->name('books.index');
    Route::get('/categories', fn () => 'Halaman Categories (dikerjakan Teman 1)')->name('categories.index');
    Route::get('/members', fn () => 'Halaman Members (dikerjakan Teman 1)')->name('members.index');
    Route::get('/borrowings', fn () => 'Halaman Borrowings (dikerjakan Teman 2)')->name('borrowings.index');
});