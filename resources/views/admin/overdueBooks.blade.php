<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('List of all overdue books') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                <ol>
                    @forelse($books as $book)
                        <li>
                            <a href="{{ route('overdue.show', $book->lent_book_ID) }}" class="text-blue-600 hover:underline">
                                <strong>Name of book: {{ $book->name_of_book }}</strong>
                            </a>
                            <p>Borrowed by: {{ $book->user_name }}</p>
                        </li>
                    @empty
                        <p>No overdue books.</p>
                    @endforelse
                </ol>
            </div>
        </div>
    </div>
</x-app-layout>
