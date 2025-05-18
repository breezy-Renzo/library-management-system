<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('List of all books') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <ul>
                        @foreach ($books as $book)
                        <li>
                            <a href="{{ route('user-borrow' , $book->book_ID) }}">
                                <strong>{{ $book->name }}</strong><br>
                            </a>    
                            <p>Author(s): {{ $book->author }}</p><br>
                        </li>
                        @endforeach
                    </ul>
            </div>
        </div>
    </div>
</x-app-layout>