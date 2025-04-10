@extends('layouts.app')

@section('title', 'Books')

@section('content')

    <h2>List of all books</h2>
    <ul>
        @foreach ($books as $book)
        <li>
            <a href="{{ url('/books/' . $book->book_ID) }}">
                <strong>{{ $book->name }}</strong><br>
            </a>    
            <p>Author(s): {{ $book->author }}</p>
        </li>
        @endforeach
    </ul>
    
@endsection