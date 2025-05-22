<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Lent_book;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\University_book;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\OverdueBookMail;

class AdminController extends Controller
{
    public function index(){
        return view('admin.home');
    }

    public function books()
    {
        $books = University_book::all();
        return view('admin.books', compact('books'));
    }

    //Function that creates a new book
    public function create()
    {
        return view('admin.create');
    }

    public function store(Request $request)
    {
        //validates user input
        $request->validate([
            'name' => 'required',
            'author' => 'required',
            'summary' => 'required|max:500',
        ]);

        University_book::create($request->only(['name', 'author', 'summary']));

        return redirect('/home')->with('success', 'Book has been created');
    }


    //Function that updates books
    public function showBook($book_ID)
    {
        $book = University_book::findOrFail($book_ID);
        return view('admin.update', compact('book'));
    }

    public function update(Request $request, $book_ID)
    {

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'author' => 'sometimes|string|max:255',
            'summary' => 'sometimes|string|max:500'
        ]);

        $book = University_book::findOrFail($book_ID);
        $book->update($validated);

        return redirect('/books')->with('success', 'Book updated successfully!');
    }

    //Function that deletes book from database
    public function destroy($book_ID)
    {
        $book = University_book::findOrFail($book_ID);
        $book->delete();

        return redirect('/books')->with('success', 'Book deleted successfully.');
    }
    public function returnBook(){
        return view('admin.return-book');
    }

    public function destroyBook(Request $request){
        $validated = $request->validate([
            'book_name' => 'required',
        ]);

        $book_name = $request->input('book_name');
        $book = Lent_book::where('name_of_book', $book_name)->first();

        if ($book) {
            $book->delete();
            return redirect('/home')->with('success', 'Book returned successfully.');
        } else {
            return redirect('/home')->with('error', 'Book has not been borrowed.');
        }
    }

    public function ListOfOverdueBooks(){
        $books = Lent_book::all()->where('return_date', '<', now());
        return view('admin.overdueBooks', compact('books'));
    }
}
