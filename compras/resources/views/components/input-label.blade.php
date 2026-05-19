@props(['value' => ''])

<label {{ $attributes }}>
    <span class="block text-sm font-medium text-compras-text">{{ $value ?: $slot }}</span>
</label>
