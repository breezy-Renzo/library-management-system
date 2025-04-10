@extends('layouts.app')

@section('title', 'Create a Book')

@section('content')
    <h2>Create a new book</h2>

    @if ($errors->any())
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="/books">
        @csrf
        <label>Title:</label><br>
        <input type="text" name="name" value="{{ old('name') }}"><br><br>

        <label>Author:</label><br>
        <textarea name="author">{{ old('author') }}</textarea><br><br>

        <label>Summary:</label><br>
        <textarea name="summary">{{ old('summary') }}</textarea><br><br>

        <button type="submit">Create Book</button>
    </form>
@endsection