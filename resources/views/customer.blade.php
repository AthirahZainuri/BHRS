<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Customer List') }}
        </h2>
    </x-slot>
    <div class="py-12" style="background-color:rgb(174, 174, 174);">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 text-base" style="background-color:rgb(255, 236, 199);">
                    
                    <!-- Error Message Display -->
                    @if(session('error'))
                        <div id="errorMessage" class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg flex items-center justify-between">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                </svg>
                                <span class="font-medium">{{ session('error') }}</span>
                            </div>
                            <button onclick="document.getElementById('errorMessage').style.display='none'" class="text-red-700 hover:text-red-900">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                </svg>
                            </button>
                        </div>
                    @endif
                    
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-xl font-semibold">{{ __('Customer List') }}</h3>
                        <div class="flex gap-4 items-center">
                            <!-- Search Form -->
                            <form class="flex items-center space-x-2" method="GET" action="/customer" id="searchForm">
                                <div>
                                    <label for="search" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Search') }}</label>
                                    <div class="flex items-center">
                                        <input 
                                            type="text" 
                                            id="search" 
                                            name="search" 
                                            placeholder="{{ __('Search ID, name, phone, address, occupation...') }}" 
                                            value="{{ request('search') ?? '' }}"
                                            class="border rounded px-2 py-1 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm"
                                            style="width: 350px;"
                                        >
                                        <button 
                                            type="submit" 
                                            class="ml-2 px-3 py-1 border border-gray-300 rounded bg-white hover:bg-gray-50 transition-colors shadow-sm"
                                            title="{{ __('Search') }}"
                                        >
                                            <svg class="h-4 w-4 text-gray-400 hover:text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                                <!-- Clear filters -->
                                @if(request('search'))
                                    <div class="flex items-end">
                                        <a href="/customer" class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 font-semibold text-sm">
                                            {{ __('Clear') }}
                                        </a>
                                    </div>
                                @endif
                            </form>
                            @if(auth()->user()->role !== 'operations manager')
                                <a href="{{ route('customer.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 font-semibold flex items-center gap-2" style="background-color:#2563eb;">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                                    <span>{{ __('Create New Customer') }}</span>
                                </a>
                            @endif
                        </div>
                    </div>
            <form id="customerTableForm">
                <div class="w-full">
                    <table class="bg-white border border-gray-200 w-full text-sm">
                        <thead>
                            <tr>
                                <th class="py-2 px-1 border-b text-sm font-medium w-16">{{ __('ID') }}</th>
                                <th class="py-2 px-1 border-b text-sm font-medium w-24">{{ __('Name') }}</th>
                                <th class="py-2 px-1 border-b text-sm font-medium w-20">{{ __('Phone') }}</th>
                                <th class="py-2 px-1 border-b text-sm font-medium w-24">{{ __('Address') }}</th>
                                <th class="py-2 px-1 border-b text-sm font-medium w-20">{{ __('Occupation') }}</th>
                                <th class="py-2 px-1 border-b text-sm font-medium w-20">{{ __('Reservations') }}</th>
                                @if(auth()->user()->role !== 'operations manager')
                                    <th class="py-2 px-1 border-b text-sm font-medium w-16">{{ __('Edit') }}</th>
                                    <th class="py-2 px-1 border-b text-sm font-medium w-16">{{ __('Delete') }}</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($customers as $customer)
                                <tr>
                                    <td class="py-2 px-1 border-b text-sm" style="padding-left:10px;">{{ $customer->id }}</td>
                                    <td class="py-2 px-1 border-b text-sm truncate" title="{{ $customer->customer_name }}">{{ $customer->customer_name }}</td>
                                    <td class="py-2 px-1 border-b text-sm">{{ $customer->phone_number }}</td>
                                    <td class="py-2 px-1 border-b text-sm truncate" title="{{ $customer->address }}">{{ $customer->address }}</td>
                                    <td class="py-2 px-1 border-b text-sm truncate" title="{{ $customer->occupation }}">{{ $customer->occupation }}</td>
                                    <td class="py-2 px-1 border-b text-sm text-center">
                                        @if($customer->reservations_count > 0)
                                            <span class="text-blue-600 font-bold cursor-pointer hover:underline hover:text-blue-800 transition-colors duration-200" onclick="showReservationDetails({{ $customer->id }})">{{ $customer->reservations_count }}</span>
                                        @else
                                            <span class="text-gray-400">{{ $customer->reservations_count }}</span>
                                        @endif
                                    </td>
                                    @if(auth()->user()->role !== 'operations manager')
                                        <td class="py-2 px-1 border-b text-center text-sm">
                                            <a href="{{ route('customer.edit', $customer->id) }}" class="inline-flex items-center px-3 py-1 bg-yellow-400 text-black rounded hover:bg-yellow-500 font-semibold mr-2 text-sm" style="background-color:#facc15;">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536M9 13l6-6m2 2l-6 6m-2 2h2v2h-2z" /></svg>
                                                <span>{{ __('Edit') }}</span>
                                            </a>
                                        </td>
                                        <td class="py-2 px-1 border-b text-center text-sm">
                                            <form action="{{ route('customer.destroy', $customer->id) }}" method="POST" class="inline" onsubmit="return confirm('{{ __('Are you sure you want to delete this customer?') }}');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 gap-1 font-semibold text-sm">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                                    <span>{{ __('Delete') }}</span>
                                                </button>
                                            </form>
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ auth()->user()->role !== 'operations manager' ? 8 : 6 }}" class="py-4 text-center text-gray-500 text-sm">{{ __('No customers found.') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </form>
                </div>
            </div>
        </div>
    </div>

<!-- Reservation Details Modal -->
<div id="reservationDetailsModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40 hidden transition-opacity duration-300">
    <div id="reservationDetailsContent" class="bg-white rounded-lg shadow-lg w-full max-w-3xl p-6 scale-95 opacity-0 transition-all duration-300 relative max-h-[80vh] overflow-y-auto">
        <button id="closeReservationDetailsModal" class="absolute top-2 right-4 text-2xl font-bold text-gray-500 hover:text-gray-700">&times;</button>
        <div id="reservationDetailsContainer"></div>
    </div>
</div>

<style>
    #reservationDetailsModal.show { display: flex !important; }
    #reservationDetailsContent.show { opacity: 1 !important; transform: scale(1) !important; }
    #reservationDetailsContent { transition: opacity 0.3s, transform 0.3s; }
    #reservationDetailsContent.hide { opacity: 0 !important; transform: scale(0.95) !important; }
    .reservation-item {
        transition: all 0.2s ease;
    }
    .reservation-item:hover {
        background-color: #f8fafc;
        transform: translateX(4px);
    }
</style>

<script>
function showReservationDetails(customerId) {
    var modal = document.getElementById('reservationDetailsModal');
    var content = document.getElementById('reservationDetailsContent');
    var container = document.getElementById('reservationDetailsContainer');
    
    modal.classList.add('show');
    setTimeout(function() { content.classList.add('show'); }, 10);
    container.innerHTML = '<div class="text-center py-8"><div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600 mx-auto"></div><p class="mt-2">Loading reservations...</p></div>';
    
    fetch('/customer/' + customerId + '/details')
        .then(response => {
            if (!response.ok) throw new Error('Failed to load reservation details.');
            return response.json();
        })
        .then(data => {
            let html = `
                <h3 class="text-xl font-semibold mb-4 text-gray-800">Reservation Details</h3>
                <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                    <h4 class="font-semibold text-lg text-gray-700 mb-2">Customer Information</h4>
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div><strong>Name:</strong> ${data.customer.customer_name}</div>
                        <div><strong>Phone:</strong> ${data.customer.phone_number}</div>
                        <div><strong>Address:</strong> ${data.customer.address || 'Not provided'}</div>
                        <div><strong>Occupation:</strong> ${data.customer.occupation || 'Not provided'}</div>
                    </div>
                </div>
            `;
            
            if (data.reservations.length > 0) {
                html += `
                    <h4 class="font-semibold text-lg mb-3 text-gray-800">Reservations (${data.reservations.length})</h4>
                    <div class="space-y-3">
                `;
                
                data.reservations.forEach(function(reservation, index) {
                    const eventDate = new Date(reservation.event_date).toLocaleDateString('en-US', {
                        weekday: 'long',
                        year: 'numeric',
                        month: 'long',
                        day: 'numeric'
                    });
                    
                    html += `
                        <div class="reservation-item p-4 border border-gray-200 rounded-lg cursor-pointer hover:shadow-md" onclick="navigateToReservation(${reservation.id})">
                            <div class="flex items-center justify-between">
                                <div class="flex-1">
                                    <div class="flex items-center gap-3 mb-2">
                                        <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2 py-1 rounded">ID: ${reservation.id}</span>
                                        <span class="text-sm text-gray-600">${eventDate}</span>
                                    </div>
                                    <div class="text-sm text-gray-700">
                                        <strong>Time:</strong> ${reservation.event_start_time} - ${reservation.event_end_time} | 
                                        <strong>Guests:</strong> ${reservation.number_of_guests} | 
                                        <strong>Status:</strong> 
                                        <span class="px-2 py-1 text-xs rounded ${
                                            reservation.status === 'confirmed' ? 'bg-green-100 text-green-800' :
                                            reservation.status === 'pending' ? 'bg-yellow-100 text-yellow-800' :
                                            'bg-gray-100 text-gray-800'
                                        }">${reservation.status || 'N/A'}</span>
                                    </div>
                                    ${reservation.notes ? `<div class="text-sm text-gray-600 mt-1"><strong>Notes:</strong> ${reservation.notes}</div>` : ''}
                                </div>
                                <div class="text-blue-600 hover:text-blue-800 transition-colors duration-200">
                                    <i class="fas fa-external-link-alt"></i>
                                </div>
                            </div>
                        </div>
                    `;
                });
                
                html += '</div>';
            } else {
                html += `
                    <div class="text-center py-8 text-gray-500">
                        <i class="fas fa-calendar-times text-4xl mb-4"></i>
                        <p class="text-lg">No reservations found for this customer.</p>
                    </div>
                `;
            }
            
            container.innerHTML = html;
        })
        .catch(error => {
            container.innerHTML = `
                <div class="text-center py-8">
                    <div class="text-red-600 text-4xl mb-4">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <p class="text-red-600">${error.message}</p>
                </div>
            `;
        });
}

function navigateToReservation(reservationId) {
    // Navigate to reservation page and scroll to the specific reservation
    window.location.href = `/reservation#reservation-${reservationId}`;
}

// Close modal functions
document.getElementById('closeReservationDetailsModal').onclick = function() {
    closeReservationDetailsModalWithAnimation();
};

document.getElementById('reservationDetailsModal').onclick = function(e) {
    if (e.target === this) {
        closeReservationDetailsModalWithAnimation();
    }
};

function closeReservationDetailsModalWithAnimation() {
    var modal = document.getElementById('reservationDetailsModal');
    var content = document.getElementById('reservationDetailsContent');
    content.classList.remove('show');
    content.classList.add('hide');
    setTimeout(function() {
        modal.classList.remove('show');
        content.classList.remove('hide');
    }, 300);
    }
}
</script>

<!-- Auto-hide error messages -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-hide error message after 5 seconds
        const errorMessage = document.getElementById('errorMessage');
        if (errorMessage) {
            setTimeout(function() {
                errorMessage.style.display = 'none';
            }, 5000);
        }
    });
</script>
</x-app-layout> 