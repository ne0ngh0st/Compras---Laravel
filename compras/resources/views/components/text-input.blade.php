@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' =>
    'w-full rounded-md border-compras-border bg-compras-surface text-compras-text shadow-sm
     focus:border-compras-ring focus:ring-compras-ring disabled:opacity-50 text-sm']) }}>
