<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\University_book;

class UserController extends Controller
{
    public function books()
    {
        $books = University_book::all();
        return view('books', compact('books')); 
    }
}
