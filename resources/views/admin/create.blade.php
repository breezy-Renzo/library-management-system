<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create new book</title>
</head>
<body>
<h2>Create New Book</h2>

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
</body>
</html>