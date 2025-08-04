<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create New Package') }}
        </h2>
    </x-slot>
    <div class="py-8 flex justify-center bg-gray-50 min-h-screen">
        <div class="w-full max-w-lg bg-white rounded-lg shadow-md p-6">
            <form action="{{ route('package.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-gray-700">Package Name</label>
                    <input type="text" name="package_name" class="w-full border rounded px-3 py-2 mt-1" required />
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700">Package Type</label>
                    <select name="package_type" class="w-full border rounded px-3 py-2 mt-1" required>
                        <option value="">Select Package Type</option>
                        <option value="Reservation Hall">Reservation Hall</option>
                        <option value="Wedding">Wedding</option>
                        <option value="Hi Tea/Dinner">Hi Tea/Dinner</option>
                        <option value="Aqiqah">Aqiqah</option>
                        <option value="Tunang/Nikah">Tunang/Nikah</option>
                        <option value="Others">Others</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700">Pax</label>
                    <input type="number" name="pax" class="w-full border rounded px-3 py-2 mt-1" required />
                </div>
                <div class="mb-4 flex items-center gap-2">
                    <input type="checkbox" id="discount" name="discount" value="1" onchange="toggleDiscountFields()">
                    <label for="discount" class="block text-gray-700">Discount (Click the checkbox if the package has discount)</label>
                </div>
                <div class="mb-4" id="discount_price_field" style="display:none;">
                    <label class="block text-gray-700">Discount Price</label>
                    <input type="number" step="0.01" name="discount_price" class="w-full border rounded px-3 py-2 mt-1" />
                </div>
                <div class="mb-4" id="price_field">
                    <label class="block text-gray-700">Price</label>
                    <input type="number" step="0.01" name="price" class="w-full border rounded px-3 py-2 mt-1" required />
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700">Valid Until</label>
                    <select name="valid_until" class="w-full border rounded px-3 py-2 mt-1">
                        <option value="">Select Year</option>
                        @for ($year = date('Y'); $year <= date('Y') + 10; $year++)
                            <option value="{{ $year }}">{{ $year }}</option>
                        @endfor
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700">Notes</label>
                    <textarea name="notes" class="w-full border rounded px-3 py-2 mt-1"></textarea>
                </div>
                <div class="flex justify-end gap-2">
                    <a href="{{ route('package.index') }}" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 font-semibold">Cancel</a>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 font-semibold" style="background-color:#2563eb;">Create Package</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

<script>
function toggleDiscountFields() {
    var discountChecked = document.getElementById('discount').checked;
    document.getElementById('discount_price_field').style.display = discountChecked ? 'block' : 'none';
    document.getElementById('price_field').style.display = discountChecked ? 'none' : 'block';
}
</script> 