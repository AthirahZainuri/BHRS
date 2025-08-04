@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-3 py-2 text-sm font-medium leading-5 text-white border-b-2 border-white focus:outline-none focus:border-white transition-all duration-300 ease-in-out'
            : 'inline-flex items-center px-3 py-2 text-sm font-medium leading-5 text-white/90 border-b-2 border-transparent hover:text-white hover:border-white/50 focus:outline-none focus:text-white focus:border-white/50 transition-all duration-300 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
