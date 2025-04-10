<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\University_book;

class AdminController extends Controller
{

    //Allows admin to create a new book
    public function create()
    {
        return view('admin.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'author' => 'required',
            'summary' => 'required|max:500',
        ]);

        University_book::create($request->only(['name', 'author', 'summary']));

        return redirect('/books')->with('success', 'Book has been created');
    }

    public function showBook($book_ID)
    {
        $book = University_book::findOrFail($book_ID);
        return view('admin.update', compact('book'));
    }

    public function update(Request $request, $book_ID){

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'author' => 'sometimes|string|max:255',
            'summary' => 'sometimes|string|max:500'
        ]);
        
        $book = University_book::findOrFail($book_ID);
        $book->update($validated); 

        return redirect('/books')->with('success', 'Book updated successfully!');
    }
}    