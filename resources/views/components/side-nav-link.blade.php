@props(['active'])

@php
$classes = ($active ?? false)
            ? 'flex transform items-center rounded-lg px-3 py-2 text-gray-200 bg-gray-700 transition-colors duration-300'
            : 'flex transform items-center rounded-lg px-3 py-2 text-gray-500 transition-colors duration-300 hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-200';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>