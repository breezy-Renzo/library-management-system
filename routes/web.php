<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return view('home');
});


//User routes
Route::get('/books', [UserController::class, 'books']);

//Admin Routes

//Create new book routes
Route::get('/create', [AdminController::class, 'create']);
Route::post('/books', [AdminController::class, 'store']);
//Update books routes
Route::get('/books/{book}', [AdminController::class, 'showBook']);
Route::put('/books/{book}', [AdminController::class, 'update'])->name('admin.update');
//Delete book route
Route::delete('/books/{book}', [AdminController::class, 'destroy'])->name('admin.update');
