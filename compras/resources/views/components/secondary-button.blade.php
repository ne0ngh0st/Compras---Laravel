<button {{ $attributes->merge(['type' => 'button', 'class' =>
    'inline-flex items-center rounded-md border border-compras-border bg-compras-surface
     px-4 py-2 text-xs font-semibold uppercase tracking-widest text-compras-text
     shadow-sm transition duration-150 ease-in-out hover:bg-compras-surface-raised
     focus:outline-none focus:ring-2 focus:ring-compras-ring focus:ring-offset-2 disabled:opacity-50']) }}>
    {{ $slot }}
</button>
