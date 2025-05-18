<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Lent_book;
use Illuminate\Http\Request;
use App\Models\University_book;



class UserController extends Controller
{
    public function index()
    {
        return view('user.dashboard');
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

        $borrowedCount = auth()->user()->borrowed_books()->count();

        if ($borrowedCount >= 2) {
            return redirect()->back()->with('error', 'You can only borrow up to 2 books.');
        }

        $book = University_book::findOrFail($book_ID);

        //checks if book exists in Lent_book database
        $already_borrowed = Lent_book::where('name_of_book', $book->name)->exists();

        if (!$already_borrowed) {
            Lent_book::create([           
                'user_name' => auth()->user()->name,
                'name_of_book' => $book->name,
                'return_date' => now()->addWeeks(2),
            ]);
        }else{
            return redirect()->back()->with('error', 'Book has already been borrowed.');
        }
        return redirect('/')->with('success', 'Book borrowed!');   
    }

    //Allows user to return a borrowed book
    public function returnBook(){
        return view('user.return-book');
    }

    public function destroyBook(Request $request){
        $validated = $request->validate([
            'book_name' => 'required',
        ]);

        $book_name = $request->input('book_name');
        $book = Lent_book::where('name_of_book', $book_name)->first();

        if ($book) {
            $book->delete();
            return redirect('/')->with('success', 'Book deleted successfully.');
        } else {
            return redirect('/')->with('error', 'Book not found.');
        }
    }
}