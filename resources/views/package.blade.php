<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Package List') }}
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
                 <h3 class="text-xl font-semibold">{{ __('Package List') }}</h3>
                <div class="flex gap-4 items-center">
                    <!-- Filter/Tag Area Start -->
                    <form class="flex items-center space-x-2" method="GET" action="/package" id="filterForm">
                        <!-- Search Input -->
                                                 <div>
                             <label for="search" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Search') }}</label>
                            <div class="flex items-center">
                                                                 <input 
                                     type="text" 
                                     id="search" 
                                     name="search" 
                                     placeholder="{{ __('Search ID, name, type...') }}" 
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
                             <label for="discount" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Discount') }}</label>
                                                         <select id="discount" name="discount" style="width: 80px;" class="border rounded px-2 py-1 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm" onchange="document.getElementById('filterForm').submit()">
                                <option value="" {{ request('discount') == '' ? 'selected' : '' }}>{{ __('All') }}</option>
                                <option value="1" {{ request('discount') == '1' ? 'selected' : '' }}>{{ __('Yes') }}</option>
                                <option value="0" {{ request('discount') == '0' ? 'selected' : '' }}>{{ __('No') }}</option>
                            </select>
                        </div>
                                                 <div>
                             <label for="valid_until" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Valid Until') }}</label>
                                                         <select id="valid_until" name="valid_until" style="width: 80px;" class="border rounded px-2 py-1 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm" onchange="document.getElementById('filterForm').submit()">
                                <option value="" {{ request('valid_until') == '' ? 'selected' : '' }}>{{ __('All') }}</option>
                                @foreach($validYears as $year)
                                    <option value="{{ $year }}" {{ request('valid_until') == $year ? 'selected' : '' }}>{{ $year }}</option>
                                @endforeach
                            </select>
                        </div>
                        <!-- Clear filters -->
                        @if(request('search') || request('package_type') || request('discount') || request('valid_until'))
                            <div class="flex items-end">
                                                                 <a href="/package" class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 font-semibold text-sm">
                                    {{ __('Clear') }}
                                </a>
                            </div>
                        @endif
                    </form>
                    <!-- Filter/Tag Area End -->
                                         <a href="{{ route('package.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 font-semibold flex items-center gap-2" style="background-color:#2563eb;">
                         <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                         <span>{{ __('Create New Package') }}</span>
                     </a>
                </div>
            </div>
            <form id="packageTableForm">
                <div class="w-full">
                    <table class="bg-white border border-gray-200 w-full text-sm">
                                                 <thead>
                             <tr>
                                 <th class="py-2 px-1 border-b text-sm font-medium w-16">{{ __('ID') }}</th>
                                 <th class="py-2 px-1 border-b text-sm font-medium w-24">{{ __('Name') }}</th>
                                 <th class="py-2 px-1 border-b text-sm font-medium w-20">{{ __('Type') }}</th>
                                 <th class="py-2 px-1 border-b text-sm font-medium w-12">{{ __('Pax') }}</th>
                                 <th class="py-2 px-1 border-b text-sm font-medium w-16">{{ __('Discount') }}</th>
                                 <th class="py-2 px-1 border-b text-sm font-medium w-16">{{ __('Price') }}</th>
                                 <th class="py-2 px-1 border-b text-sm font-medium w-20">{{ __('Weekend') }}</th>
                                 <th class="py-2 px-1 border-b text-sm font-medium w-20">{{ __('Weekdays') }}</th>
                                 <th class="py-2 px-1 border-b text-sm font-medium w-16">{{ __('Valid') }}</th>
                                 <th class="py-2 px-1 border-b text-sm font-medium w-20">{{ __('Notes') }}</th>
                                 <th class="py-2 px-1 border-b text-sm font-medium w-16">{{ __('Edit') }}</th>
                                 <th class="py-2 px-1 border-b text-sm font-medium w-16">{{ __('Delete') }}</th>
                                 <th class="py-2 px-1 border-b text-sm font-medium w-24">{{ __('Description') }}</th>
                             </tr>
                         </thead>
                        <tbody>
                            @forelse($packages as $package)
                                                                 <tr>
                                     <td class="py-2 px-1 border-b text-sm" style="padding-left:10px;">{{ $package->id }}</td>
                                     <td class="py-2 px-1 border-b text-sm truncate" title="{{ $package->package_name }}">{{ $package->package_name }}</td>
                                     <td class="py-2 px-1 border-b text-sm">{{ __($package->package_type) }}</td>
                                     <td class="py-2 px-1 border-b text-sm text-center">{{ $package->pax }}</td>
                                     <td class="py-2 px-1 border-b text-sm text-center">
                                         @if($package->discount)
                                             <span class="px-2 py-1 text-sm rounded font-semibold bg-green-100 text-green-800">{{ __('Yes') }}</span>
                                         @else
                                             <span class="px-2 py-1 text-sm rounded font-semibold bg-gray-100 text-gray-800">{{ __('No') }}</span>
                                         @endif
                                     </td>
                                     <td class="py-2 px-1 border-b text-sm text-center">
                                         @if($package->package_type === __('Reservation Hall'))
                                             -
                                         @else
                                             {{ $package->price }}
                                         @endif
                                     </td>
                                     <td class="py-2 px-1 border-b text-sm text-center">
                                         @if($package->package_type === __('Reservation Hall'))
                                             {{ $package->price_weekend }}
                                         @else
                                             -
                                         @endif
                                     </td>
                                     <td class="py-2 px-1 border-b text-sm text-center">
                                         @if($package->package_type === __('Reservation Hall'))
                                             {{ $package->price_weekdays }}
                                         @else
                                             -
                                         @endif
                                     </td>
                                     <td class="py-2 px-1 border-b text-sm text-center">{{ \Carbon\Carbon::parse($package->valid_until)->format('Y') }}</td>
                                     <td class="py-2 px-1 border-b text-sm truncate" title="{{ $package->notes }}">{{ $package->notes }}</td>
                                     <td class="py-2 px-1 border-b text-center text-sm">
                                         <a href="/package/{{ $package->id }}/edit" class="inline-flex items-center px-3 py-1 bg-yellow-400 text-black rounded hover:bg-yellow-500 font-semibold mr-2 text-sm" style="background-color:#facc15;">
                                             <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536M9 13l6-6m2 2l-6 6m-2 2h2v2h-2z" /></svg>
                                             <span>{{ __('Edit') }}</span>
                                         </a>
                                     </td>
                                     <td class="py-2 px-1 border-b text-center text-sm">
                                         <form action="/package/{{ $package->id }}" method="POST" class="inline" onsubmit="return confirm('{{ __('Are you sure you want to delete this package?') }}');">
                                             @csrf
                                             @method('DELETE')
                                             <button type="submit" class="inline-flex items-center px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 gap-1 font-semibold text-sm">
                                                 <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                                 <span>{{ __('Delete') }}</span>
                                             </button>
                                         </form>
                                     </td>
                                     <td class="py-2 px-1 border-b text-center text-sm">
                                         <button type="button" onclick="showProductDescription({{ $package->id }}, '{{ $package->package_name }}', {{ json_encode($package->product_description_json) }})" class="inline-flex items-center px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700 gap-1 font-semibold text-sm transition-colors" style="background-color:#2563eb;">
                                             <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                             </svg>
                                             <span>{{ __('View') }}</span>
                                         </button>
                                     </td>
                                 </tr>
                            @empty
                                                                 <tr>
                                     <td colspan="13" class="py-4 text-center text-gray-500 text-sm">{{ __('No packages found.') }}</td>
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
            // Auto-hide error message after 5 seconds
            const errorMessage = document.getElementById('errorMessage');
            if (errorMessage) {
                setTimeout(function() {
                    errorMessage.style.display = 'none';
                }, 5000);
            }
        });
    </script>
    
    <!-- Product Description Modal -->
    <div id="productDescriptionModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 hidden p-4">
        <div class="bg-white rounded-lg shadow-lg w-full max-w-2xl max-h-[80vh] flex flex-col">
            <div class="flex items-center justify-between p-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800" id="modalPackageName"></h3>
                <button onclick="closeProductDescriptionModal()" class="text-gray-500 hover:text-gray-700 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <div class="flex-1 p-4 overflow-y-auto">
                <h4 class="font-medium text-gray-700 mb-3 text-base">Product Descriptions:</h4>
                <div id="productDescriptionList" class="space-y-2">
                    <!-- Product descriptions will be populated here -->
                </div>
            </div>
            <div class="flex justify-end p-4 border-t border-gray-200">
                <button onclick="closeProductDescriptionModal()" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600 font-semibold transition-colors text-sm">Close</button>
            </div>
        </div>
    </div>
    
    <script>
        function showProductDescription(packageId, packageName, productDescriptions) {
            // Prevent any default form submission or page refresh
            event.preventDefault();
            event.stopPropagation();
            
            const modal = document.getElementById('productDescriptionModal');
            const modalPackageName = document.getElementById('modalPackageName');
            const productDescriptionList = document.getElementById('productDescriptionList');
            
            // Set package name
            modalPackageName.textContent = packageName;
            
            // Clear previous content
            productDescriptionList.innerHTML = '';
            
            // Check if product descriptions exist
            if (productDescriptions && Array.isArray(productDescriptions) && productDescriptions.length > 0) {
                // Create list items for each description
                productDescriptions.forEach((description, index) => {
                    const listItem = document.createElement('div');
                    listItem.className = 'flex items-start space-x-2 p-3 bg-gray-50 rounded border border-gray-200';
                    listItem.innerHTML = `
                        <span class="text-blue-600 font-semibold text-sm min-w-[1.5rem]">${index + 1}.</span>
                        <span class="text-gray-700 text-sm leading-relaxed">${description}</span>
                    `;
                    productDescriptionList.appendChild(listItem);
                });
            } else {
                // Show message if no descriptions
                const noDescription = document.createElement('div');
                noDescription.className = 'text-gray-500 italic p-4 bg-gray-50 rounded border border-gray-200 text-center text-sm';
                noDescription.textContent = 'No product descriptions available for this package.';
                productDescriptionList.appendChild(noDescription);
            }
            
            // Show modal
            modal.classList.remove('hidden');
            
            // Prevent body scroll when modal is open
            document.body.style.overflow = 'hidden';
        }
        
        function closeProductDescriptionModal() {
            const modal = document.getElementById('productDescriptionModal');
            modal.classList.add('hidden');
            
            // Restore body scroll
            document.body.style.overflow = 'auto';
        }
        
        // Close modal when clicking outside
        document.addEventListener('DOMContentLoaded', function() {
            const modal = document.getElementById('productDescriptionModal');
            if (modal) {
                modal.addEventListener('click', function(e) {
                    if (e.target === this) {
                        closeProductDescriptionModal();
                    }
                });
            }
        });
        
        // Close modal with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeProductDescriptionModal();
            }
        });
    </script>
</x-app-layout> 