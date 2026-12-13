
@props([
    'type' => 'button',
    'variant' => 'primary',
    'disabled' => false,
])

@php
    $styles = [
        'primary' => 'bg-blue-600 hover:bg-blue-700 text-white',
        'secondary' => 'bg-gray-200 hover:bg-gray-300 text-gray-800',
        'danger' => 'bg-red-600 hover:bg-red-700 text-white',
    ];
@endphp

<button
    type="{{ $type }}"
    {{ $disabled ? 'disabled' : '' }}
    {{ $attributes->merge([
        'class' => 'px-4 py-2 rounded-lg font-medium transition ' .
        ($styles[$variant] ?? $styles['primary'])
    ]) }}
>
    {{ $slot }}
</button>
