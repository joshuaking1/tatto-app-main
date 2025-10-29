@props(['value' => '', 'checked' => false])

<input 
    type="checkbox" 
    value="{{ $value }}" 
    {{ $checked ? 'checked' : '' }}
    {{ $attributes->merge(['class' => 'rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 dark:border-gray-600 dark:bg-gray-700 dark:text-indigo-400 dark:focus:border-indigo-500 dark:focus:ring-indigo-600']) }}
>
