@props(['label', 'value', 'detail' => null, 'variant' => 'default'])

@php
$variantClasses = match($variant) {
    'danger'  => 'border-compras-danger-border bg-compras-danger-bg',
    'warning' => 'border-compras-warning-border bg-compras-warning-bg',
    'success' => 'border-compras-success-border bg-compras-success-bg',
    default   => 'border-compras-border bg-compras-surface-raised',
};
$valueClasses = match($variant) {
    'danger'  => 'text-compras-danger-fg',
    'warning' => 'text-compras-warning-fg',
    'success' => 'text-compras-success-fg',
    default   => 'text-compras-text',
};
@endphp

<div {{ $attributes->merge(['class' => "rounded-lg border px-4 py-4 $variantClasses"]) }}>
    <p class="text-xs font-medium uppercase tracking-wide text-compras-muted">{{ $label }}</p>
    <p class="mt-1 text-2xl font-semibold tabular-nums {{ $valueClasses }}">{{ $value }}</p>
    @if($detail)
        <p class="mt-1 text-xs text-compras-muted">{{ $detail }}</p>
    @endif
</div>
