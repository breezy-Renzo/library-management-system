<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;


//User routes
Route::get('/borrow', [UserController::class, 'books']);
Route::get('/borrow/{book}', [UserController::class, 'borrowBook'])->name('borrow.book');
Route::put('/borrow/{book}', [UserController::class, 'store'])->name('confirm.borrow');


//Admin Routes
Route::get('/books', [AdminController::class, 'books']);

//Create new book routes
Route::get('/create', [AdminController::class, 'create']);
Route::post('/books', [AdminController::class, 'store']);

//Update books routes
Route::get('/books/{book}', [AdminController::class, 'showBook'])->name('books.show');
Route::put('/books/{book}', [AdminController::class, 'update'])->name('admin.update');

//Delete book route
Route::delete('/books/{book}', [AdminController::class, 'destroy'])->name('admin.update');


Route::get('/outdated', [AdminController::class, 'outdatedEmails']);

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/', function () {
        return view('dashboard');
    })->name('dashboard');
    Route::get('/lend', [UserController::class, 'lend'])->name('lend');
});
