<div {{ $attributes->merge([
    'class' => 'bg-white rounded-xl shadow-md p-6 border border-gray-100'
]) }}>
    {{ $slot }}
</div>
