@extends('layouts.app')


@section('title', $book->name)

@section('content')

    <h4>Enter value in fields you wish to update:</h4>

    <form action="{{ route('admin.update', $book) }}" method="POST">
        @csrf
        @method('PUT')
        <label>Title:</label><br>
        <input type="text" name="name" value="{{ old('name', $book->name) }}"><br><br>

        <label>Author:</label><br>
        <textarea name="author">{{ old('author', $book->author) }}</textarea><br><br>

        <label>Summary:</label><br>
        <textarea name="summary">{{ old('summary', $book->summary) }}</textarea><br><br>

        <button type="submit">Update Book</button>
    </form>
@endsection