<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Book Details
        </h2>
    </x-slot>

    <div class="p-6">
        <h3>{{ $book->name_of_book }}</h3>
        <p>Borrowed by: {{ $book->user_name }}</p>
        <p>Return Date: {{ $book->return_date }}</p>
        
        <form action="{{ route('send.overdue.email', ['userId' => $book->user_ID, 'bookId' => $book->lent_book_ID]) }}" method="GET">
            @csrf
            <button type="submit"
                class="mt-4 px-4 py-2 bg-blue-600 text-white rounded shadow-lg border border-gray-300 hover:bg-blue-700">
                Send Overdue Email
            </button>

        </form>
    </div>

</x-app-layout>
