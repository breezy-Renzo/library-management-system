<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\EmailController;


Route::get('/', [HomeController::class, 'index']);
Route::get('/home', [RoleController::class, 'index']);

// -----------------------------
// Authenticated Admin Routes
// -----------------------------
Route::middleware(['auth', 'admin'])->group(function(){
    Route::get('/books', [AdminController::class, 'books']);
    Route::get('/create', [AdminController::class, 'create']);
    Route::post('/books', [AdminController::class, 'store']);
    Route::get('/books/{book}', [AdminController::class, 'showBook'])->name('books.show');
    Route::put('/books/{book}', [AdminController::class, 'update'])->name('admin.update');
    Route::delete('/books/{book}', [AdminController::class, 'destroy'])->name('admin.destroy');
    Route::get('/return-book', [AdminController::class, 'returnBook'])->name('return_book');
    Route::delete('/return-book', [AdminController::class, 'destroyBook'])->name('destroyBook');
    Route::get('/overdue', [AdminController::class, 'ListOfOverdueBooks'])->name('overdue');
    Route::get('/overdue/{id}', [EmailController::class, 'show'])->name('books.show');
    Route::get('/send-email/{userId}/{bookId}', [EmailController::class, 'overdueEmail'])->name('send.overdue.email');
    
});

// -----------------------------
// Authenticated User Routes
// -----------------------------

Route::middleware(['auth', 'user'])->group(function(){
    Route::get('/dashboard', function(){
        return view('dashboard');
    })->name('dashboard');
    Route::get('/user-book', [UserController::class, 'userBook'])->name('user_books');
    Route::get('/user-book/{book}', [UserController::class, 'borrowMenu'])->name('user-borrow');
    Route::put('user-book/{book}', [UserController::class, 'borrow'])->name('borrow');
    Route::get('/lend', [UserController::class, 'lend'])->name('lend');
});



