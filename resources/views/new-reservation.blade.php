<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('New Reservation') }}
        </h2>
    </x-slot>
    <div class="py-8 flex justify-center bg-gray-50 min-h-screen" style="background-color:rgb(174, 174, 174);">
        <div class="w-full max-w-md bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold mb-4">{{ __('Create New Reservation') }}</h3>
            <form action="/reservation/create" method="POST" class="space-y-4">
                @csrf
                @if ($errors->any())
                    <div class="mb-4 text-red-600">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <div>
                    <label class="block text-gray-700">{{ __('Customer') }} <span class="text-red-600">*</span></label>
                    <div class="relative">
                        <input 
                            type="text" 
                            id="customerSearch" 
                            class="w-full border rounded px-3 py-2 mt-1" 
                            placeholder="{{ __('Search customer by ID, name, or phone...') }}"
                            autocomplete="off"
                            required
                        >
                        <input type="hidden" name="customer_id" id="customer_id" value="{{ old('customer_id') }}" required>
                        <div id="customerDropdown" class="absolute z-50 w-full bg-white border border-gray-300 rounded-b-lg shadow-lg max-h-60 overflow-y-auto hidden">
                            @foreach($customers as $customer)
                                <div 
                                    class="customer-option px-3 py-2 hover:bg-gray-100 cursor-pointer border-b border-gray-100 last:border-b-0"
                                    data-id="{{ $customer->id }}"
                                    data-name="{{ $customer->customer_name }}"
                                    data-phone="{{ $customer->phone_number }}"
                                >
                                    <div class="font-medium">{{ $customer->customer_name }}</div>
                                    <div class="text-sm text-gray-600">ID: {{ $customer->id }} | Phone: {{ $customer->phone_number }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div>
                    <label class="block text-gray-700">{{ __('Package') }} <span class="text-red-600">*</span></label>
                    <div class="relative">
                        <input 
                            type="text" 
                            id="packageSearch" 
                            class="w-full border rounded px-3 py-2 mt-1" 
                            placeholder="{{ __('Search package by ID, name, or type...') }}"
                            autocomplete="off"
                            required
                        >
                        <input type="hidden" name="package_id" id="package_id" value="{{ old('package_id') }}" required>
                        <div id="packageDropdown" class="absolute z-50 w-full bg-white border border-gray-300 rounded-b-lg shadow-lg max-h-60 overflow-y-auto hidden">
                            @foreach($events as $package)
                                <div 
                                    class="package-option px-3 py-2 hover:bg-gray-100 cursor-pointer border-b border-gray-100 last:border-b-0"
                                    data-id="{{ $package->id }}"
                                    data-name="{{ $package->package_name }}"
                                    data-type="{{ $package->package_type }}"
                                    data-pax="{{ $package->pax }}"
                                >
                                    <div class="font-medium">{{ $package->package_name }}</div>
                                    <div class="text-sm text-gray-600">ID: {{ $package->id }} | Type: {{ $package->package_type }} | Pax: {{ $package->pax }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @php
                    $date = old('event_date', request('date'));
                    if ($date && preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
                        // Convert from yyyy-mm-dd to dd/mm/yyyy
                        $dateParts = explode('-', $date);
                        $date = $dateParts[2] . '/' . $dateParts[1] . '/' . $dateParts[0];
                    }
                @endphp
                <div>
                    <label class="block text-gray-700">{{ __('Event Date') }} <span class="text-red-600">*</span></label>
                    <input type="text" name="event_date" class="w-full border rounded px-3 py-2 mt-1" required value="{{ $date }}" placeholder="dd/mm/yyyy" />
                </div>
                <div>
                    <label class="block text-gray-700">{{ __('Slot') }} <span class="text-red-600">*</span></label>
                    <select name="slot" class="w-full border rounded px-3 py-2 mt-1" required>
                        <option value="">{{ __('Select Slot') }}</option>
                        <option value="Day" {{ old('slot') == 'Day' ? 'selected' : '' }}>{{ __('Day') }}</option>
                        <option value="Night" {{ old('slot') == 'Night' ? 'selected' : '' }}>{{ __('Night') }}</option>
                    </select>
                </div>
                <div>
                    <label class="block text-gray-700">{{ __('Start Time') }} <span class="text-red-600">*</span></label>
                    <input type="text" name="event_start_time" class="w-full border rounded px-3 py-2 mt-1" required value="{{ old('event_start_time', request('start')) }}" />
                </div>
                <div>
                    <label class="block text-gray-700">{{ __('End Time') }} <span class="text-red-600">*</span></label>
                    <input type="text" name="event_end_time" class="w-full border rounded px-3 py-2 mt-1" required value="{{ old('event_end_time') }}" />
                </div>
                <div>
                    <label class="block text-gray-700">{{ __('Number of Guests') }} <span class="text-red-600">*</span></label>
                    <input type="number" name="number_of_guests" class="w-full border rounded px-3 py-2 mt-1" required min="1" value="{{ old('number_of_guests') }}" />
                </div>
                <div>
                    <label class="block text-gray-700">{{ __('Notes') }}</label>
                    <textarea name="notes" class="w-full border rounded px-3 py-2 mt-1">{{ old('notes') }}</textarea>
                </div>
                <div class="flex justify-end gap-2">
                    <a href="/reservation" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 font-semibold">{{ __('Cancel') }}</a>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 font-semibold" style="background-color:#2563eb;">{{ __('Create') }}</button>
                </div>
            </form>
        </div>
    </div>
    <!-- Flatpickr CSS/JS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    
    <style>
        .customer-option:hover,
        .package-option:hover,
        .customer-option.selected,
        .package-option.selected {
            background-color: #f3f4f6 !important;
        }
        
        #customerDropdown,
        #packageDropdown {
            border-top: none;
            border-radius: 0 0 0.5rem 0.5rem;
        }
        
        .customer-option,
        .package-option {
            transition: background-color 0.15s ease-in-out;
        }
        
        /* Highlight matching text */
        .customer-option .highlight,
        .package-option .highlight {
            background-color: #fef3c7;
            font-weight: bold;
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize Flatpickr
            flatpickr('input[name=event_date]', {
                dateFormat: 'd/m/Y',
                allowInput: true
            });
            flatpickr('input[name=event_start_time]', {
                enableTime: true,
                noCalendar: true,
                dateFormat: 'h:i K',
                time_24hr: false
            });
            flatpickr('input[name=event_end_time]', {
                enableTime: true,
                noCalendar: true,
                dateFormat: 'h:i K',
                time_24hr: false
            });

            // Searchable Customer Dropdown
            const customerSearch = document.getElementById('customerSearch');
            const customerDropdown = document.getElementById('customerDropdown');
            const customerIdInput = document.getElementById('customer_id');
            const customerOptions = document.querySelectorAll('.customer-option');

            // Show dropdown when input is focused
            customerSearch.addEventListener('focus', function() {
                customerDropdown.classList.remove('hidden');
            });

            // Filter options based on search input
            customerSearch.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                let hasVisibleOptions = false;

                customerOptions.forEach(option => {
                    const id = option.dataset.id;
                    const name = option.dataset.name;
                    const phone = option.dataset.phone;
                    
                    if (id.includes(searchTerm) || name.toLowerCase().includes(searchTerm) || phone.includes(searchTerm)) {
                        option.style.display = 'block';
                        hasVisibleOptions = true;
                        
                        // Highlight matching text
                        const nameDiv = option.querySelector('div:first-child');
                        const detailsDiv = option.querySelector('div:last-child');
                        
                        if (searchTerm) {
                            // Highlight name
                            const highlightedName = name.replace(new RegExp(`(${searchTerm})`, 'gi'), '<span class="highlight">$1</span>');
                            nameDiv.innerHTML = highlightedName;
                            
                            // Highlight details
                            const highlightedDetails = detailsDiv.textContent.replace(new RegExp(`(${searchTerm})`, 'gi'), '<span class="highlight">$1</span>');
                            detailsDiv.innerHTML = highlightedDetails;
                        } else {
                            nameDiv.textContent = name;
                            detailsDiv.textContent = `ID: ${id} | Phone: ${phone}`;
                        }
                    } else {
                        option.style.display = 'none';
                    }
                });

                if (hasVisibleOptions) {
                    customerDropdown.classList.remove('hidden');
                } else {
                    customerDropdown.classList.add('hidden');
                }
            });

            // Handle option selection
            customerOptions.forEach(option => {
                option.addEventListener('click', function() {
                    const id = this.dataset.id;
                    const name = this.dataset.name;
                    const phone = this.dataset.phone;
                    
                    customerSearch.value = `${name} (${phone})`;
                    customerIdInput.value = id;
                    customerDropdown.classList.add('hidden');
                });
            });

            // Hide dropdown when clicking outside
            document.addEventListener('click', function(e) {
                if (!customerSearch.contains(e.target) && !customerDropdown.contains(e.target)) {
                    customerDropdown.classList.add('hidden');
                }
            });

            // Keyboard navigation for customer dropdown
            customerSearch.addEventListener('keydown', function(e) {
                const visibleOptions = Array.from(customerOptions).filter(option => option.style.display !== 'none');
                const currentIndex = visibleOptions.findIndex(option => option.classList.contains('selected'));
                
                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    const nextIndex = currentIndex < visibleOptions.length - 1 ? currentIndex + 1 : 0;
                    visibleOptions.forEach(option => option.classList.remove('selected'));
                    if (visibleOptions[nextIndex]) {
                        visibleOptions[nextIndex].classList.add('selected');
                        visibleOptions[nextIndex].scrollIntoView({ block: 'nearest' });
                    }
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    const prevIndex = currentIndex > 0 ? currentIndex - 1 : visibleOptions.length - 1;
                    visibleOptions.forEach(option => option.classList.remove('selected'));
                    if (visibleOptions[prevIndex]) {
                        visibleOptions[prevIndex].classList.add('selected');
                        visibleOptions[prevIndex].scrollIntoView({ block: 'nearest' });
                    }
                } else if (e.key === 'Enter') {
                    e.preventDefault();
                    const selectedOption = visibleOptions.find(option => option.classList.contains('selected'));
                    if (selectedOption) {
                        selectedOption.click();
                    }
                } else if (e.key === 'Escape') {
                    customerDropdown.classList.add('hidden');
                }
            });

            // Searchable Package Dropdown
            const packageSearch = document.getElementById('packageSearch');
            const packageDropdown = document.getElementById('packageDropdown');
            const packageIdInput = document.getElementById('package_id');
            const packageOptions = document.querySelectorAll('.package-option');

            // Show dropdown when input is focused
            packageSearch.addEventListener('focus', function() {
                packageDropdown.classList.remove('hidden');
            });

            // Filter options based on search input
            packageSearch.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                let hasVisibleOptions = false;

                packageOptions.forEach(option => {
                    const id = option.dataset.id;
                    const name = option.dataset.name;
                    const type = option.dataset.type;
                    
                    if (id.includes(searchTerm) || name.toLowerCase().includes(searchTerm) || type.toLowerCase().includes(searchTerm)) {
                        option.style.display = 'block';
                        hasVisibleOptions = true;
                        
                        // Highlight matching text
                        const nameDiv = option.querySelector('div:first-child');
                        const detailsDiv = option.querySelector('div:last-child');
                        
                        if (searchTerm) {
                            // Highlight name
                            const highlightedName = name.replace(new RegExp(`(${searchTerm})`, 'gi'), '<span class="highlight">$1</span>');
                            nameDiv.innerHTML = highlightedName;
                            
                            // Highlight details
                            const highlightedDetails = detailsDiv.textContent.replace(new RegExp(`(${searchTerm})`, 'gi'), '<span class="highlight">$1</span>');
                            detailsDiv.innerHTML = highlightedDetails;
                        } else {
                            nameDiv.textContent = name;
                            detailsDiv.textContent = `ID: ${id} | Type: ${type} | Pax: ${option.dataset.pax}`;
                        }
                    } else {
                        option.style.display = 'none';
                    }
                });

                if (hasVisibleOptions) {
                    packageDropdown.classList.remove('hidden');
                } else {
                    packageDropdown.classList.add('hidden');
                }
            });

            // Handle option selection
            packageOptions.forEach(option => {
                option.addEventListener('click', function() {
                    const id = this.dataset.id;
                    const name = this.dataset.name;
                    const type = this.dataset.type;
                    const pax = this.dataset.pax;
                    
                    packageSearch.value = `${name} (${type}, Pax: ${pax})`;
                    packageIdInput.value = id;
                    packageDropdown.classList.add('hidden');
                });
            });

            // Hide dropdown when clicking outside
            document.addEventListener('click', function(e) {
                if (!packageSearch.contains(e.target) && !packageDropdown.contains(e.target)) {
                    packageDropdown.classList.add('hidden');
                }
            });

            // Keyboard navigation for package dropdown
            packageSearch.addEventListener('keydown', function(e) {
                const visibleOptions = Array.from(packageOptions).filter(option => option.style.display !== 'none');
                const currentIndex = visibleOptions.findIndex(option => option.classList.contains('selected'));
                
                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    const nextIndex = currentIndex < visibleOptions.length - 1 ? currentIndex + 1 : 0;
                    visibleOptions.forEach(option => option.classList.remove('selected'));
                    if (visibleOptions[nextIndex]) {
                        visibleOptions[nextIndex].classList.add('selected');
                        visibleOptions[nextIndex].scrollIntoView({ block: 'nearest' });
                    }
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    const prevIndex = currentIndex > 0 ? currentIndex - 1 : visibleOptions.length - 1;
                    visibleOptions.forEach(option => option.classList.remove('selected'));
                    if (visibleOptions[prevIndex]) {
                        visibleOptions[prevIndex].classList.add('selected');
                        visibleOptions[prevIndex].scrollIntoView({ block: 'nearest' });
                    }
                } else if (e.key === 'Enter') {
                    e.preventDefault();
                    const selectedOption = visibleOptions.find(option => option.classList.contains('selected'));
                    if (selectedOption) {
                        selectedOption.click();
                    }
                } else if (e.key === 'Escape') {
                    packageDropdown.classList.add('hidden');
                }
            });

            // Set initial values if old input exists
            @if(old('customer_id'))
                @foreach($customers as $customer)
                    @if(old('customer_id') == $customer->id)
                        customerSearch.value = '{{ $customer->customer_name }} ({{ $customer->phone_number }})';
                    @endif
                @endforeach
            @endif

            @if(old('package_id'))
                @foreach($events as $package)
                    @if(old('package_id') == $package->id)
                        packageSearch.value = '{{ $package->package_name }} ({{ $package->package_type }}, Pax: {{ $package->pax }})';
                    @endif
                @endforeach
            @endif


        });
    </script>
</x-app-layout> 