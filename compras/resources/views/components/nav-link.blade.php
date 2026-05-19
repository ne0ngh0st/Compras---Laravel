@props(['active'])

@php
$classes = ($active ?? false)
    ? 'inline-flex items-center border-b-2 border-compras-primary px-1 pt-1 text-sm font-medium
       leading-5 text-compras-text transition duration-150 ease-in-out focus:outline-none
       focus:border-compras-primary-hover'
    : 'inline-flex items-center border-b-2 border-transparent px-1 pt-1 text-sm font-medium
       leading-5 text-compras-muted transition duration-150 ease-in-out hover:border-compras-border
       hover:text-compras-text focus:outline-none focus:text-compras-text';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
