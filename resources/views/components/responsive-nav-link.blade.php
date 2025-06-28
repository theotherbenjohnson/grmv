@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2 border-l-4 border-white text-left text-base font-medium text-white bg-primary-light focus:outline-none focus:text-white focus:bg-primary-light focus:border-white transition duration-150 ease-in-out'
            : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-left text-base font-medium text-white/70 hover:text-white hover:bg-primary-light hover:border-white/50 focus:outline-none focus:text-white focus:border-white/50 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
