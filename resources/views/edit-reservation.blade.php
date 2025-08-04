<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Reservation
        </h2>
    </x-slot>
    <div class="py-12" style="background-color:rgb(174, 174, 174);">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 text-base">
                    @include('partials.edit-reservation-form', ['reservation' => $reservation, 'customers' => $customers, 'events' => $events])
                </div>
            </div>
        </div>
    </div>
</x-app-layout> 