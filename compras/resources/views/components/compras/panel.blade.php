@props(['title' => null, 'padding' => true])

<div {{ $attributes->merge(['class' => 'overflow-hidden rounded-lg border border-compras-border bg-compras-surface shadow-sm']) }}>
    @if ($title)
        <div class="border-b border-compras-border bg-compras-surface-raised px-4 py-3 sm:px-6">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <h2 class="text-sm font-semibold text-compras-text">{{ $title }}</h2>
                @isset($headerActions)
                    <div class="flex shrink-0 flex-wrap items-center gap-2">{{ $headerActions }}</div>
                @endisset
            </div>
        </div>
    @endif
    <div class="{{ $padding ? 'p-4 sm:p-6' : '' }}">{{ $slot }}</div>
</div>
