@extends('layouts.app')

@section('title', 'borrow book')

@section('content')

<h2>Please select book you wish to borrow</h2>
    <ul>
        @foreach($books as $book)
        <li>
            <a href=" {{ route('borrow.book', $book->book_ID) }}">
                <strong> {{ $book->name }} </strong> <br>
            </a>
        </li>
        @endforeach


@endsection