<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Middleware\RoleMiddleware;

Route::get('/', function(){
    return view('home');
});



        Route::get('/books', [AdminController::class, 'books']);
        Route::get('/create', [AdminController::class, 'create']);
        Route::post('/books', [AdminController::class, 'store']);
        Route::get('/books/{book}', [AdminController::class, 'showBook'])->name('books.show');
        Route::put('/books/{book}', [AdminController::class, 'update'])->name('admin.update');
        Route::delete('/books/{book}', [AdminController::class, 'destroy'])->name('admin.destroy');

// -----------------------------
// Authenticated User Routes
// -----------------------------
    Route::get('/user-book', [UserController::class, 'userBook'])->name('user-book');
    Route::get('/user-book/{book}', [UserController::class, 'borrowMenu'])->name('user-borrow');
    Route::put('user-book/{book}', [UserController::class, 'borrow'])->name('borrow');
    Route::get('/return-book', [UserController::class, 'returnBook']);
    Route::delete('/return-book', [UserController::class, 'destroyBook'])->name('destroyBook');
    Route::get('/lend', [UserController::class, 'lend'])->name('lend');


Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/admin/dashboard', function(){
        return view('admin.dashboard');
    })->name('admin.dashboard');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/user/dashboard', function(){
        return view('user.dashboard');
    })->name('user.dashboard');
});

/* 
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/user/dashboard', [UserController::class, 'index'])
        ->name('user.dashboard');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/user/dashboard', [UserController::class, 'index'])
        ->name('user.dashboard');
});

*/
