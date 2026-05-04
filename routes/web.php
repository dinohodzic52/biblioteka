<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LoanController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// početna stranica → login
Route::get('/', function () {
    return redirect('/login');
});

// dashboard → books
Route::get('/dashboard', function () {
    return redirect('/books');
})->middleware(['auth', 'verified'])->name('dashboard');


// 🔐 SVE ZAŠTIĆENE RUTE
Route::middleware(['auth'])->group(function () {

    // BOOKS CRUD
    Route::resource('books', BookController::class);

    // USERS (admin panel)
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/users/{user}/make-admin', [UserController::class, 'makeAdmin'])->name('users.makeAdmin');
    Route::post('/users/{user}/make-user', [UserController::class, 'makeUser'])->name('users.makeUser');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    // LOANS (POSUDBE)
    Route::get('/loans', [LoanController::class, 'index'])->name('loans.index');
    Route::post('/loans', [LoanController::class, 'store'])->name('loans.store');
    Route::post('/loans/{loan}/return', [LoanController::class, 'return'])->name('loans.return');

    // PROFILE
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// auth (login/register)
require __DIR__.'/auth.php';