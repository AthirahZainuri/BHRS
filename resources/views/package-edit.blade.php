<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Package') }}
        </h2>
    </x-slot>
    <div class="py-8 flex justify-center bg-gray-50 min-h-screen" style="background-color:rgb(174, 174, 174);">
        <div class="w-full max-w-lg bg-white rounded-lg shadow-md p-6">
            <form action="{{ route('package.update', $package->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <label class="block text-gray-700">{{ __('Package Name') }} <span class="text-red-600">*</span></label>
                    <input type="text" name="package_name" class="w-full border rounded px-3 py-2 mt-1" value="{{ $package->package_name }}" required />
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700">{{ __('Package Type') }} <span class="text-red-600">*</span></label>
                    <select name="package_type" class="w-full border rounded px-3 py-2 mt-1" required>
                        <option value="">{{ __('Select Package Type') }}</option>
                        <option value="Reservation Hall" {{ $package->package_type == 'Reservation Hall' ? 'selected' : '' }}>{{ __('Reservation Hall') }}</option>
                        <option value="Wedding" {{ $package->package_type == 'Wedding' ? 'selected' : '' }}>{{ __('Wedding') }}</option>
                        <option value="Hi Tea/Dinner" {{ $package->package_type == 'Hi Tea/Dinner' ? 'selected' : '' }}>{{ __('Hi Tea/Dinner') }}</option>
                        <option value="Aqiqah" {{ $package->package_type == 'Aqiqah' ? 'selected' : '' }}>{{ __('Aqiqah') }}</option>
                        <option value="Tunang/Nikah" {{ $package->package_type == 'Tunang/Nikah' ? 'selected' : '' }}>{{ __('Tunang/Nikah') }}</option>
                        <option value="Others" {{ $package->package_type == 'Others' ? 'selected' : '' }}>{{ __('Others') }}</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700">{{ __('Pax') }} <span class="text-red-600">*</span></label>
                    <input type="number" name="pax" class="w-full border rounded px-3 py-2 mt-1" value="{{ $package->pax }}" required />
                </div>
                <div class="mb-4 flex items-center gap-2">
                    <input type="checkbox" id="discount" name="discount" value="1" onchange="toggleDiscountFields()" {{ $package->discount ? 'checked' : '' }}>
                    <label for="discount" class="block text-gray-700">{{ __('Discount (Click the checkbox if the package has discount)') }}</label>
                </div>
                <div class="mb-4" id="discount_price_field" style="display:{{ $package->discount ? 'block' : 'none' }};">
                    <label class="block text-gray-700">{{ __('Discount Price') }}</label>
                    <input type="number" step="0.01" name="discount_price" class="w-full border rounded px-3 py-2 mt-1" value="{{ $package->discount_price }}" />
                </div>
                <!-- Dynamic Price Fields based on Package Type -->
                <div class="mb-4" id="price_field" style="display:{{ $package->package_type == 'Reservation Hall' ? 'none' : 'block' }};">
                    <label class="block text-gray-700">{{ __('Price') }} <span class="text-red-600">*</span></label>
                    <input type="number" step="0.01" name="price" id="price" class="w-full border rounded px-3 py-2 mt-1" value="{{ $package->price }}" {{ $package->package_type == 'Reservation Hall' ? '' : 'required' }} />
                </div>
                <div class="mb-4" id="price_weekend_field" style="display:{{ $package->package_type == 'Reservation Hall' ? 'block' : 'none' }};">
                    <label class="block text-gray-700">{{ __('Price (Weekend)') }} <span class="text-red-600">*</span></label>
                    <input type="number" step="0.01" name="price_weekend" id="price_weekend" class="w-full border rounded px-3 py-2 mt-1" value="{{ $package->price_weekend }}" {{ $package->package_type == 'Reservation Hall' ? 'required' : '' }} />
                </div>
                <div class="mb-4" id="price_weekdays_field" style="display:{{ $package->package_type == 'Reservation Hall' ? 'block' : 'none' }};">
                    <label class="block text-gray-700">{{ __('Price (Weekdays)') }} <span class="text-red-600">*</span></label>
                    <input type="number" step="0.01" name="price_weekdays" id="price_weekdays" class="w-full border rounded px-3 py-2 mt-1" value="{{ $package->price_weekdays }}" {{ $package->package_type == 'Reservation Hall' ? 'required' : '' }} />
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700">{{ __('Product Description') }}</label>
                    <textarea name="product_description_json" class="w-full border rounded px-3 py-2 mt-1" placeholder="{{ __('Enter product descriptions, separated by commas') }}">{{ is_array($package->product_description_json) ? implode(', ', $package->product_description_json) : ($package->product_description_json ?? '') }}</textarea>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700">{{ __('Valid Until') }}</label>
                    <select name="valid_until" class="w-full border rounded px-3 py-2 mt-1">
                        <option value="">{{ __('Select Year') }}</option>
                        @for ($year = date('Y'); $year <= date('Y') + 10; $year++)
                            <option value="{{ $year }}" {{ \Carbon\Carbon::parse($package->valid_until)->format('Y') == $year ? 'selected' : '' }}>{{ $year }}</option>
                        @endfor
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700">{{ __('Notes') }}</label>
                    <textarea name="notes" class="w-full border rounded px-3 py-2 mt-1">{{ $package->notes }}</textarea>
                </div>
                <div class="flex justify-end gap-2">
                    <a href="{{ route('package.index') }}" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 font-semibold">{{ __('Cancel') }}</a>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 font-semibold" style="background-color:#2563eb;">{{ __('Update') }}</button>
                </div>
            </form>
        </div>
    </div>
    <script>
        function toggleDiscountFields() {
            var discountChecked = document.getElementById('discount').checked;
            var packageType = document.querySelector('select[name="package_type"]').value;
            var discountPriceField = document.getElementById('discount_price_field');
            var priceField = document.getElementById('price_field');
            var priceWeekendField = document.getElementById('price_weekend_field');
            var priceWeekdaysField = document.getElementById('price_weekdays_field');
            
            // Show/hide discount price field
            discountPriceField.style.display = discountChecked ? 'block' : 'none';
            
            // Handle price fields based on package type and discount
            if (packageType === 'Reservation Hall') {
                // For Reservation Hall, always show weekend and weekday fields
                priceWeekendField.style.display = 'block';
                priceWeekdaysField.style.display = 'block';
                priceField.style.display = 'none';
            } else {
                // For other package types, show regular price field only if no discount
                priceWeekendField.style.display = 'none';
                priceWeekdaysField.style.display = 'none';
                priceField.style.display = discountChecked ? 'none' : 'block';
            }
        }
        function handlePackageTypeChange() {
            var packageType = document.querySelector('select[name="package_type"]').value;
            var priceWeekendField = document.getElementById('price_weekend_field');
            var priceWeekdaysField = document.getElementById('price_weekdays_field');
            var priceField = document.getElementById('price_field');
            var priceInput = document.getElementById('price');
            var priceWeekendInput = document.getElementById('price_weekend');
            var priceWeekdaysInput = document.getElementById('price_weekdays');
            
            if (packageType === 'Reservation Hall') {
                // Show weekend and weekday price fields, hide regular price field
                priceWeekendField.style.display = 'block';
                priceWeekdaysField.style.display = 'block';
                priceField.style.display = 'none';
                
                // Remove required attribute from regular price field
                priceInput.removeAttribute('required');
                
                // Add required attributes to weekend and weekday price fields
                priceWeekendInput.setAttribute('required', 'required');
                priceWeekdaysInput.setAttribute('required', 'required');
                
                // Clear regular price field
                priceInput.value = '';
            } else {
                // Show regular price field, hide weekend and weekday price fields
                priceWeekendField.style.display = 'none';
                priceWeekdaysField.style.display = 'none';
                priceField.style.display = 'block';
                
                // Add required attribute to regular price field
                priceInput.setAttribute('required', 'required');
                
                // Remove required attributes from weekend and weekday price fields
                priceWeekendInput.removeAttribute('required');
                priceWeekdaysInput.removeAttribute('required');
                
                // Clear weekend and weekday price fields
                priceWeekendInput.value = '';
                priceWeekdaysInput.value = '';
            }
        }
        document.addEventListener('DOMContentLoaded', function() {
            // Add event listeners
            document.querySelector('select[name="package_type"]').addEventListener('change', function() {
                handlePackageTypeChange();
                toggleDiscountFields(); // Also update discount fields when package type changes
            });
            
            // Initialize the form state
            handlePackageTypeChange();
            toggleDiscountFields();
        });
    </script>
</x-app-layout> 