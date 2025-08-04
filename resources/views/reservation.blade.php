<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Reservation') }}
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
                <h3 class="text-xl font-semibold">{{ __('Reservation List') }}</h3>
                <div class="flex gap-4 items-center">
                                         <!-- Filter/Tag Area Start -->
                     <form class="flex items-center space-x-2" method="GET" action="/reservation" id="filterForm">
                                                   <!-- Search Input -->
                          <div>
                              <label for="search" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Search') }}</label>
                              <div class="flex items-center">
                                  <input 
                                      type="text" 
                                      id="search" 
                                      name="search" 
                                      placeholder="{{ __('Search ID, name, phone...') }}" 
                                      value="{{ request('search') ?? '' }}"
                                      class="border rounded px-2 py-1 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm"
                                      style="width: 200px;"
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
                         <div>
                             <label for="package_type" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Package Type') }}</label>
                             <select id="package_type" name="package_type" class="border rounded px-2 py-1 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm" onchange="document.getElementById('filterForm').submit()">
                                 <option value="" {{ request('package_type') == '' ? 'selected' : '' }}>{{ __('All') }}</option>
                                 @foreach($packageTypes as $type)
                                     <option value="{{ $type }}" {{ request('package_type') == $type ? 'selected' : '' }}>{{ $type }}</option>
                                 @endforeach
                             </select>
                         </div>
                         <div>
                             <label for="pax" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Pax') }}</label>
                             <select id="pax" name="pax" class="border rounded px-2 py-1 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm" onchange="document.getElementById('filterForm').submit()">
                                 <option value="" {{ request('pax') == '' ? 'selected' : '' }}>{{ __('All') }}</option>
                                 <option value="100" {{ request('pax') == '100' ? 'selected' : '' }}>100</option>
                                 <option value="200" {{ request('pax') == '200' ? 'selected' : '' }}>200</option>
                                 <option value="300" {{ request('pax') == '300' ? 'selected' : '' }}>300</option>
                                 <option value="400" {{ request('pax') == '400' ? 'selected' : '' }}>400</option>
                                 <option value="500" {{ request('pax') == '500' ? 'selected' : '' }}>500</option>
                                 <option value="600" {{ request('pax') == '600' ? 'selected' : '' }}>600</option>
                                 <option value="700" {{ request('pax') == '700' ? 'selected' : '' }}>700</option>
                                 <option value="800" {{ request('pax') == '800' ? 'selected' : '' }}>800</option>
                                 <option value="900" {{ request('pax') == '900' ? 'selected' : '' }}>900</option>
                                 <option value="1000" {{ request('pax') == '1000' ? 'selected' : '' }}>1000</option>
                             </select>
                         </div>
                         <div>
                             <label for="status" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Status') }}</label>
                             <select id="status" name="status" class="border rounded px-2 py-1 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm" onchange="document.getElementById('filterForm').submit()">
                                 <option value="" {{ request('status') == '' ? 'selected' : '' }}>{{ __('All') }}</option>
                                 <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>{{ __('Pending') }}</option>
                                 <option value="Partially Paid" {{ request('status') == 'Partially Paid' ? 'selected' : '' }}>{{ __('Partially Paid') }}</option>
                                 <option value="Completed" {{ request('status') == 'Completed' ? 'selected' : '' }}>{{ __('Completed') }}</option>
                                 <option value="Cancelled" {{ request('status') == 'Cancelled' ? 'selected' : '' }}>{{ __('Cancelled') }}</option>
                             </select>
                                                   </div>
                         <!-- Clear filters -->
                         @if(request('search') || request('package_type') || request('pax') || request('status'))
                             <div class="flex items-end">
                                 <a href="/reservation" class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 font-semibold text-sm">
                                     {{ __('Clear') }}
                                 </a>
                             </div>
                         @endif
                     </form>
                    <!-- Filter/Tag Area End -->
                    <a href="/reservation/create" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 font-semibold flex items-center gap-2" style="background-color:#2563eb;">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                        <span>{{ __('Create New Reservation') }}</span>
                    </a>
                </div>
            </div>
            <form id="reservationTableForm">
                <div class="w-full">
                    <table class="bg-white border border-gray-200 w-full text-sm">
                        <thead>
                            <tr>
                                <th class="py-2 px-1 border-b text-sm font-medium w-16">{{ __('ID') }}</th>
                                <th class="py-2 px-1 border-b text-sm font-medium w-24">{{ __('Customer') }}</th>
                                <th class="py-2 px-1 border-b text-sm font-medium w-20">{{ __('Phone') }}</th>
                                <th class="py-2 px-1 border-b text-sm font-medium w-24">{{ __('Package') }}</th>
                                <th class="py-2 px-1 border-b text-sm font-medium w-20">{{ __('Type') }}</th>
                                <th class="py-2 px-1 border-b text-sm font-medium w-20">{{ __('Date') }}</th>
                                <th class="py-2 px-1 border-b text-sm font-medium w-12">{{ __('Slot') }}</th>
                                <th class="py-2 px-1 border-b text-sm font-medium w-16">{{ __('Start') }}</th>
                                <th class="py-2 px-1 border-b text-sm font-medium w-16">{{ __('End') }}</th>
                                <th class="py-2 px-1 border-b text-sm font-medium w-12">{{ __('Pax') }}</th>
                                <th class="py-2 px-1 border-b text-sm font-medium w-20">{{ __('Guests') }}</th>
                                <th class="py-2 px-1 border-b text-sm font-medium w-16">{{ __('Status') }}</th>
                                <th class="py-2 px-1 border-b text-sm font-medium w-20">{{ __('Notes') }}</th>
                                <th class="py-2 px-1 border-b text-sm font-medium w-16">{{ __('Edit') }}</th>
                                <th class="py-2 px-1 border-b text-sm font-medium w-16">{{ __('Delete') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($reservations as $reservation)
                                <tr>
                                    <td class="py-2 px-1 border-b text-sm" style="padding-left:10px;">{{ $reservation->id }}</td>
                                    <td class="py-2 px-1 border-b text-sm truncate" style="text-align:center;" title="{{ $reservation->customer->customer_name ?? '-' }}">{{ $reservation->customer->customer_name ?? '-' }}</td>
                                    <td class="py-2 px-1 border-b text-sm">{{ $reservation->customer->phone_number ?? '-' }}</td>
                                    <td class="py-2 px-1 border-b text-sm truncate" title="{{ $reservation->package->package_name ?? '-' }}">{{ $reservation->package->package_name ?? '-' }}</td>
                                    <td class="py-2 px-1 border-b text-sm">{{ $reservation->package->package_type ? __($reservation->package->package_type) : '-' }}</td>
                                    <td class="py-2 px-1 border-b text-sm">{{ \Carbon\Carbon::parse($reservation->event_date)->format('d/m/Y') }}</td>
                                    <td class="py-2 px-1 border-b text-sm">{{ $reservation->slot ? __($reservation->slot) : '-' }}</td>
                                    <td class="py-2 px-1 border-b text-sm">{{ $reservation->event_start_time }}</td>
                                    <td class="py-2 px-1 border-b text-sm">{{ $reservation->event_end_time }}</td>
                                    <td class="py-2 px-1 border-b text-sm">{{ $reservation->package->pax ?? '-' }}</td>
                                    <td class="py-2 px-1 border-b text-sm text-center">{{ $reservation->number_of_guests }}</td>
                                                                         <td class="py-2 px-1 border-b text-sm">
                                         @if($reservation->status)
                                             @if($reservation->status === 'Pending')
                                                 <span class="px-2 py-1 text-sm rounded font-semibold bg-yellow-100 text-yellow-800">{{ __('Pending') }}</span>
                                             @elseif($reservation->status === 'Partially Paid')
                                                 <span class="px-2 py-1 text-sm rounded font-semibold bg-blue-100 text-blue-800">{{ __('Partially Paid') }}</span>
                                             @elseif($reservation->status === 'Completed')
                                                 <span class="px-2 py-1 text-sm rounded font-semibold bg-green-100 text-green-800">{{ __('Completed') }}</span>
                                             @elseif($reservation->status === 'Cancelled')
                                                 <span class="px-2 py-1 text-sm rounded font-semibold bg-red-100 text-red-800">{{ __('Cancelled') }}</span>
                                             @else
                                                 <span class="px-2 py-1 text-sm rounded font-semibold bg-gray-100 text-gray-800">{{ __($reservation->status) }}</span>
                                             @endif
                                         @else
                                             <span class="text-gray-500">-</span>
                                         @endif
                                     </td>
                                    <td class="py-2 px-1 border-b text-sm truncate" title="{{ $reservation->notes }}">{{ $reservation->notes }}</td>
                                                                                                          <td class="py-2 px-1 border-b text-center text-sm">
                                        <a href="/reservation/{{ $reservation->id }}/edit" class="inline-flex items-center px-3 py-1 bg-yellow-400 text-black rounded hover:bg-yellow-500 font-semibold mr-2 text-sm" style="background-color:#facc15;">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536M9 13l6-6m2 2l-6 6m-2 2h2v2h-2z" /></svg>
                                            <span>{{ __('Edit') }}</span>
                                        </a>
                                    </td>
                                                                         <td class="py-2 px-1 border-b text-center text-sm">
                                        <form action="/reservation/{{ $reservation->id }}/delete" method="POST" class="inline" onsubmit="return confirm('{{ __('Are you sure you want to delete this reservation?') }}');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 gap-1 font-semibold text-sm">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                                <span>{{ __('Delete') }}</span>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="16" class="py-4 text-center text-gray-500 text-sm">{{ __('No reservations found.') }}</td>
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
    
    <!-- Auto-hide error messages -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const errorMessage = document.getElementById('errorMessage');
            if (errorMessage) {
                setTimeout(function() {
                    errorMessage.style.display = 'none';
                }, 5000);
            }
        });
    </script>
</x-app-layout> 