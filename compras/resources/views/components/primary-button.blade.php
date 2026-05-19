<button {{ $attributes->merge(['type' => 'submit', 'class' =>
    'inline-flex items-center rounded-md bg-compras-primary px-4 py-2 text-xs font-semibold
     uppercase tracking-widest text-compras-on-primary shadow-sm transition duration-150 ease-in-out
     hover:bg-compras-primary-hover focus:bg-compras-primary-hover focus:outline-none
     focus:ring-2 focus:ring-compras-ring focus:ring-offset-2 disabled:opacity-50']) }}>
    {{ $slot }}
</button>
