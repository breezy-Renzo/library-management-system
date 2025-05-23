<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Book Details
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <h3>{{ $book->name_of_book }}</h3>
                <p>Borrowed by: {{ $book->user_name }}</p>
                <p>Return Date: {{ $book->return_date }}</p>
                
                <form action="{{ route('send.overdue.email', ['userId' => $book->user_ID, 'bookId' => $book->lent_book_ID]) }}" method="GET">
                    @csrf
                    <x-button type="submit" class="ms-4">
                        {{ __('Send Email') }}
                    </x-button>

                </form>
            </div>
        </div>
    </div>

</x-app-layout>
