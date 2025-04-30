<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\University_book;
use App\Models\Lent_book;
use Illuminate\Support\Facades\Auth;


class UserController extends Controller
{
    public function books()
    {
        $books = University_book::all();
        return view('user.borrow', compact('books')); 
    }

    public function borrowBook($book_ID){
        $book = Lent_book::findOrFail($book_ID);
        if($book === false){
            return view('user.confirm', compact('book'));
        }
        else{
            return "Book has already been borrowed";
        }
    }

    public function store(){
        return redirect('/borrow')->with('Success, book as been borrowed');
    }

    public function lend(){

        $userName = Auth::user()->name;

        return view('user.user-book');

    }
}