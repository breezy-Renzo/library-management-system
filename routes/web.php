<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return view('home');
});

Route::get('/books', [UserController::class, 'books']);

Route::get('/create', [AdminController::class, 'create']);

Route::post('/books', [AdminController::class, 'store']);

Route::get('/books/{book}', [AdminController::class, 'showBook']);

Route::put('/books/{book}', [AdminController::class, 'update'])->name('admin.update');
