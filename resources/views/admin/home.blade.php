<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>

        <a href= "{{ route('overdue') }}">Overdue Books </a>
        <a href= "{{ route('return_book') }}">Return book</a> 
    </x-slot>

</x-app-layout>
