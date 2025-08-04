@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2 border-l-4 border-peach-500 text-start text-base font-medium text-peach-700 bg-peach-50 focus:outline-none focus:text-peach-800 focus:bg-peach-100 focus:border-peach-700 transition-all duration-300 ease-in-out'
            : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-gray-600 hover:text-peach-600 hover:bg-peach-50 hover:border-peach-300 focus:outline-none focus:text-peach-600 focus:bg-peach-50 focus:border-peach-300 transition-all duration-300 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
