<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div>
        <div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">
            @if (Laravel\Fortify\Features::canUpdateProfileInformation())
                @livewire('profile.update-profile-information-form')

                <x-section-border />
            @endif

            @if(auth()->user()->role === "user")
                <x-section-border />

                <div class="mt-10 sm:mt-0">
                    <h3 class="text-lg font-medium text-gray-900">Your Borrowed Books and Due Dates</h3>
                    <div class="mt-4 bg-white shadow-sm rounded-lg divide-y">
                        @forelse (auth()->user()->lentBooks as $book)
                            <div class="p-4 flex justify-between items-center">
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $book->name_of_book }}</div>
                                    <div class="text-sm text-gray-600">
                                        Due in {{ $book->return_date->diffForHumans() }}
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="p-4 text-gray-500">You currently have no borrowed books.</div>
                        @endforelse
                    </div>
                </div>    

                <x-section-border />
            @endif

            @if (Laravel\Fortify\Features::enabled(Laravel\Fortify\Features::updatePasswords()))
                <div class="mt-10 sm:mt-0">
                    @livewire('profile.update-password-form')
                </div>

                <x-section-border />
            @endif


            @if (Laravel\Fortify\Features::canManageTwoFactorAuthentication())
                <div class="mt-10 sm:mt-0">
                    @livewire('profile.two-factor-authentication-form')
                </div>

                <x-section-border />
            @endif

            <div class="mt-10 sm:mt-0">
                @livewire('profile.logout-other-browser-sessions-form')
            </div>

            @if (Laravel\Jetstream\Jetstream::hasAccountDeletionFeatures())
                <x-section-border />

                <div class="mt-10 sm:mt-0">
                    @livewire('profile.delete-user-form')
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
