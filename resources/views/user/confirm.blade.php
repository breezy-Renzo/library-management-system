@extends('layouts.app')

@section('title', $book->name)

@section('content')

    <h2>Name: {{ $book->name }}</h2>
    <h3>Author: {{ $book->author }}</h3>
    <p>Summary: {{ $book->summary }}</p>

    <form action="{{ route('confirm.borrow', $book->book_ID) }}" method="POST" onsubmit="return confirm('Are you sure?');">
        @csrf
        <button type="submit">Rent Book</button>
    </form>

@endsection