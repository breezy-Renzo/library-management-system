<?php

namespace App\Http\Controllers;

use App\Mail\OverdueEmail;
use App\Models\Lent_book;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;


class EmailController extends Controller
{
    //Allows admin to send an email to user if book is overdue
    public function show($id){
        $book = Lent_book::findOrFail($id);
        return view('admin.show', compact('book'));
    }

    public function overdueEmail($userId, $bookId){

        $user = User::findOrFail($userId);
        $book = Lent_book::findOrFail($bookId);

        $data = [
            'user' => $user->name,
            'book' => $book->name_of_book,
        ];

        Mail::to($user->email)->send(new OverdueEmail($data));
        return redirect()->back()->with('success', 'Overdue email sent.');
    }
}
