<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Return Book
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                
                <form action="{{ route('destroyBook') }}" method="POST">
                    <label>Name of book:</label><br>
                    <input type="text" name="book_name"><br><br>
                    @csrf
                    @method('DELETE')
                    <x-button type="submit" class="ms-4">
                        {{ __('Return Book') }}
                    </x-button>

                </form>
            </div>
        </div>
    </div>    

</x-app-layout>