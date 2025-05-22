<?php

namespace App\Http\Controllers;

use App\Models\Lent_book;
use Illuminate\Http\Request;
use App\Models\University_book;
use Illuminate\Support\Facades\Auth;



class UserController extends Controller
{
    public function index()
    {
        return view('dashboard');
    }
    //shows list of all books
    public function userBook(){

        $books = University_book::all();

        return view('user.book', compact('books'));
    }

    //takes user to user-borrow view
    public function borrowMenu($book_ID){
        $book = University_book::findOrFail($book_ID);
        return view('user.user-borrow', compact('book'));
    }

    //allows user to borrow a book
    public function borrow($book_ID){

        $user = auth()->user();

        $borrowedCount = $user->lentBooks()->count();

        if ($borrowedCount >= 2) {
            return redirect()->back()->with('error', 'You can only borrow up to 2 books.');
        }

        $book = University_book::findOrFail($book_ID);

        $alreadyBorrowed = Lent_book::where('name_of_book', $book->name)->exists();

        if ($alreadyBorrowed) {
            return redirect()->back()->with('error', 'Book has already been borrowed.');
        }

        Lent_book::create([
            'user_name' => $user->name,
            'user_ID' => $user->user_ID,  
            'name_of_book' => $book->name,
            'return_date' => now()->addWeeks(2),
        ]);

        return redirect('/home')->with('success', 'Book borrowed!');   
    }

}