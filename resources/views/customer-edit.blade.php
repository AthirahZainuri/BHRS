<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Customer') }}
        </h2>
    </x-slot>
    <div class="py-8 flex justify-center bg-gray-50 min-h-screen" style="background-color:rgb(174, 174, 174);">
        <div class="w-full max-w-lg bg-white rounded-lg shadow-md p-6" style="height: 450px;">
            <form action="{{ route('customer.update', $customer->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <label class="block text-gray-700">Customer Name <span class="text-red-600">*</span></label>
                    <input type="text" name="customer_name" class="w-full border rounded px-3 py-2 mt-1" value="{{ $customer->customer_name }}" required />
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700">Phone Number <span class="text-red-600">*</span></label>
                    <input type="text" name="phone_number" class="w-full border rounded px-3 py-2 mt-1" value="{{ $customer->phone_number }}" required />
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700">Address</label>
                    <input type="text" name="address" class="w-full border rounded px-3 py-2 mt-1" value="{{ $customer->address }}" />
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700">Occupation</label>
                    <input type="text" name="occupation" class="w-full border rounded px-3 py-2 mt-1" value="{{ $customer->occupation }}" />
                </div>
                <div class="flex justify-end gap-2">
                    <a href="{{ route('customer.index') }}" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 font-semibold">Cancel</a>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 font-semibold" style="background-color:#2563eb;">Update</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout> 