<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Package List') }}
        </h2>
    </x-slot>
    <div class="py-8 flex justify-center bg-gray-50 min-h-screen">
        <div class="w-full max-w-7xl bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold">Package List</h3>
                <div class="flex gap-4">
                    <a href="{{ route('package.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 font-semibold" style="background-color:#2563eb;">Create New Package</a>
                </div>
            </div>
            <table class="min-w-full bg-white border border-gray-200">
                <thead>
                    <tr>
                        <th class="py-2 px-4 border-b">Package Name</th>
                        <th class="py-2 px-4 border-b">Package Type</th>
                        <th class="py-2 px-4 border-b">Pax</th>
                        <th class="py-2 px-4 border-b">Discount</th>
                        <th class="py-2 px-4 border-b">Price</th>
                        <th class="py-2 px-4 border-b">Valid Until</th>
                        <th class="py-2 px-4 border-b">Notes</th>
                        <th class="py-2 px-4 border-b">Edit</th>
                        <th class="py-2 px-4 border-b">Delete</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($packages as $package)
                    <tr>
                        <td class="py-2 px-4 border-b">{{ $package->package_name }}</td>
                        <td class="py-2 px-4 border-b">{{ $package->package_type }}</td>
                        <td class="py-2 px-4 border-b">{{ $package->pax }}</td>
                        <td class="py-2 px-4 border-b">{{ $package->discount ? 'Yes' : 'No' }}</td>
                        <td class="py-2 px-4 border-b">{{ $package->price }}</td>
                        <td class="py-2 px-4 border-b">{{ $package->valid_until }}</td>
                        <td class="py-2 px-4 border-b">{{ $package->notes }}</td>
                        <td class="py-2 px-4 border-b text-center">
                            <a href="/package/{{ $package->id }}/edit" class="px-4 py-2 bg-yellow-400 text-black rounded hover:bg-yellow-500 font-semibold" style="background-color:#facc15;">Edit</a>
                        </td>
                        <td class="py-2 px-4 border-b text-center">
                            <form action="/package/{{ $package->id }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this package?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 font-semibold">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="py-4 text-center text-gray-500">No packages found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout> 