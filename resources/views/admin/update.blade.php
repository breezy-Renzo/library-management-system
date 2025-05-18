<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Update or Delete') }}
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">

                <h3>Enter value in fields you wish to update or press delete button to delete book:</h3><br>
                <form action="{{ route('admin.update', $book) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <label>Title:</label><br>
                    <input type="text" name="name" value="{{ old('name', $book->name) }}"><br><br>

                    <label>Author:</label><br>
                    <textarea name="author">{{ old('author', $book->author) }}</textarea><br><br>

                    <label>Summary:</label><br>
                    <textarea name="summary">{{ old('summary', $book->summary) }}</textarea><br><br>

                    <x-button type="submit" class="ms-4">
                        {{ __('Update Book') }}
                    </x-button>
                </form> <br>

                <form action="{{ route('admin.destroy', $book->book_ID) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                    @csrf
                    @method('DELETE')
                    <x-button type="submit" class="ms-4">
                        {{ __('Delete Book') }}
                    </x-button>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>