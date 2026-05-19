<button {{ $attributes->merge(['type' => 'submit', 'class' =>
    'inline-flex items-center rounded-md bg-compras-danger-fg px-4 py-2 text-xs font-semibold
     uppercase tracking-widest text-white shadow-sm transition duration-150 ease-in-out
     hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-compras-ring focus:ring-offset-2
     disabled:opacity-50']) }}>
    {{ $slot }}
</button>
