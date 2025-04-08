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
}    