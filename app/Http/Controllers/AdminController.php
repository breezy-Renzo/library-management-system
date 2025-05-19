<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\University_book;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function index(){
        return view('admin.dashboard');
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

        return redirect('/')->with('success', 'Book has been created');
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



    //Function that finds outdated emails
}
