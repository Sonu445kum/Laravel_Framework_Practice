<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-2xl text-purple-700 leading-tight animate-pulse">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gradient-to-r from-purple-100 via-pink-100 to-yellow-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gradient-to-br from-purple-200 via-pink-200 to-yellow-200 overflow-hidden shadow-xl sm:rounded-2xl transform hover:-translate-y-2 hover:scale-105 transition duration-300">
                <div class="p-8 text-purple-800 text-lg font-semibold text-center">
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
