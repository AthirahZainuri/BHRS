<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create New Package') }}
        </h2>
    </x-slot>
    <div class="py-8 flex justify-center bg-gray-50 min-h-screen" style="background-color:rgb(174, 174, 174);">
        <div class="w-full max-w-lg bg-white rounded-lg shadow-md p-6">
            <form action="{{ route('package.store') }}" method="POST">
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
                <div class="mb-4">
                    <label class="block text-gray-700">{{ __('Package Name') }} <span class="text-red-600">*</span></label>
                    <input type="text" name="package_name" class="w-full border rounded px-3 py-2 mt-1" required />
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700">{{ __('Package Type') }} <span class="text-red-600">*</span></label>
                    <select name="package_type" class="w-full border rounded px-3 py-2 mt-1" required>
                        <option value="">{{ __('Select Package Type') }}</option>
                        <option value="Reservation Hall">{{ __('Reservation Hall') }}</option>
                        <option value="Wedding">{{ __('Wedding') }}</option>
                        <option value="Hi Tea/Dinner">{{ __('Hi Tea/Dinner') }}</option>
                        <option value="Aqiqah">{{ __('Aqiqah') }}</option>
                        <option value="Tunang/Nikah">{{ __('Tunang/Nikah') }}</option>
                        <option value="Others">{{ __('Others') }}</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700">{{ __('Pax') }} <span class="text-red-600">*</span></label>
                    <input type="number" name="pax" class="w-full border rounded px-3 py-2 mt-1" required />
                </div>
                <div class="mb-4 flex items-center gap-2">
                    <input type="checkbox" id="discount" name="discount" value="1" onchange="toggleDiscountFields()">
                    <label for="discount" class="block text-gray-700">{{ __('Discount (Click the checkbox if the package has discount)') }}</label>
                </div>
                <div class="mb-4" id="discount_price_field" style="display:none;">
                    <label class="block text-gray-700">{{ __('Discount Price') }}</label>
                    <input type="number" step="0.01" name="discount_price" class="w-full border rounded px-3 py-2 mt-1" />
                </div>
                <div class="mb-4" id="price_per_pax_field" style="display:none;">
                    <label class="block text-gray-700">{{ __('Price Per Pax (RM)') }}</label>
                    <input type="number" step="0.01" id="price_per_pax" class="w-full border rounded px-3 py-2 mt-1" />
                </div>
                <div class="mb-4" id="price_weekend_field" style="display:none;">
                    <label class="block text-gray-700">{{ __('Price (Weekend)') }} <span class="text-red-600">*</span></label>
                    <input type="number" step="0.01" name="price_weekend" id="price_weekend" class="w-full border rounded px-3 py-2 mt-1" />
                </div>
                <div class="mb-4" id="price_weekdays_field" style="display:none;">
                    <label class="block text-gray-700">{{ __('Price (Weekdays)') }} <span class="text-red-600">*</span></label>
                    <input type="number" step="0.01" name="price_weekdays" id="price_weekdays" class="w-full border rounded px-3 py-2 mt-1" />
                </div>
                <div class="mb-4" id="price_field">
                    <label class="block text-gray-700">{{ __('Price') }} <span class="text-red-600">*</span></label>
                    <input type="number" step="0.01" name="price" id="price" class="w-full border rounded px-3 py-2 mt-1 bg-gray-100" />
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700">{{ __('Product Description') }}</label>
                    <textarea name="product_description_json" class="w-full border rounded px-3 py-2 mt-1" placeholder="{{ __('Enter product descriptions, separated by commas') }}"></textarea>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700">{{ __('Valid Until') }}</label>
                    <select name="valid_until" class="w-full border rounded px-3 py-2 mt-1">
                        <option value="">{{ __('Select Year') }}</option>
                        @for ($year = date('Y'); $year <= date('Y') + 10; $year++)
                            <option value="{{ $year }}">{{ $year }}</option>
                        @endfor
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700">{{ __('Notes') }}</label>
                    <textarea name="notes" class="w-full border rounded px-3 py-2 mt-1"></textarea>
                </div>
                <div class="flex justify-end gap-2">
                    <a href="{{ route('package.index') }}" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 font-semibold">{{ __('Cancel') }}</a>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 font-semibold" style="background-color:#2563eb;">{{ __('Create Package') }}</button>
                </div>
            </form>
        </div>
    </div>
    <script>
        function toggleDiscountFields() {
            var discountChecked = document.getElementById('discount').checked;
            document.getElementById('discount_price_field').style.display = discountChecked ? 'block' : 'none';
            document.getElementById('price_field').style.display = discountChecked ? 'none' : 'block';
            if (!discountChecked) {
                handlePackageTypeChange();
            } else {
                document.getElementById('price_per_pax_field').style.display = 'none';
                var priceInput = document.getElementById('price');
                priceInput.readOnly = false;
                priceInput.classList.remove('bg-gray-100');
                priceInput.classList.add('bg-white');
                priceInput.value = '';
            }
        }

        function handlePackageTypeChange() {
            var packageType = document.querySelector('select[name="package_type"]').value;
            var discountChecked = document.getElementById('discount').checked;
            var pricePerPaxField = document.getElementById('price_per_pax_field');
            var priceInput = document.getElementById('price');
            var priceField = document.getElementById('price_field');
            var priceWeekendField = document.getElementById('price_weekend_field');
            var priceWeekdaysField = document.getElementById('price_weekdays_field');
            if (packageType === 'Hi Tea/Dinner' && !discountChecked) {
                pricePerPaxField.style.display = 'block';
                priceField.style.display = 'block';
                priceInput.readOnly = true;
                priceInput.classList.add('bg-gray-100');
                priceInput.classList.remove('bg-white');
                priceWeekendField.style.display = 'none';
                priceWeekdaysField.style.display = 'none';
                calculateTotalPrice();
            } else if (packageType === 'Reservation Hall') {
                pricePerPaxField.style.display = 'none';
                priceField.style.display = 'none';
                priceWeekendField.style.display = 'block';
                priceWeekdaysField.style.display = 'block';
                priceInput.value = '';
            } else {
                pricePerPaxField.style.display = 'none';
                priceField.style.display = 'block';
                priceInput.readOnly = false;
                priceInput.classList.remove('bg-gray-100');
                priceInput.classList.add('bg-white');
                priceWeekendField.style.display = 'none';
                priceWeekdaysField.style.display = 'none';
                priceInput.value = '';
            }
        }

        function calculateTotalPrice() {
            var pricePerPax = parseFloat(document.getElementById('price_per_pax').value) || 0;
            var pax = parseInt(document.querySelector('input[name="pax"]').value) || 0;
            var total = pricePerPax * pax;
            document.getElementById('price').value = total > 0 ? total.toFixed(2) : '';
        }

        document.addEventListener('DOMContentLoaded', function() {
            document.querySelector('select[name="package_type"]').addEventListener('change', handlePackageTypeChange);
            document.getElementById('price_per_pax').addEventListener('input', calculateTotalPrice);
            document.querySelector('input[name="pax"]').addEventListener('input', calculateTotalPrice);
            document.getElementById('discount').addEventListener('change', toggleDiscountFields);
            handlePackageTypeChange(); // Initial call in case of form repopulation
        });
    </script>
</x-app-layout> 