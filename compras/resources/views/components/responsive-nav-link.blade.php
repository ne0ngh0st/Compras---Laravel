@props(['active'])

@php
$classes = ($active ?? false)
    ? 'block w-full border-l-4 border-compras-primary bg-compras-accent-bg py-2 pe-4 ps-3
       text-start text-base font-medium text-compras-primary focus:outline-none'
    : 'block w-full border-l-4 border-transparent py-2 pe-4 ps-3 text-start text-base
       font-medium text-compras-muted transition hover:border-compras-border
       hover:bg-compras-surface-raised hover:text-compras-text focus:outline-none';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
