@if (session('success'))
    <div class="rounded-lg border border-compras-success-border bg-compras-success-bg px-4 py-3 text-sm text-compras-success-fg">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="rounded-lg border border-compras-danger-border bg-compras-danger-bg px-4 py-3 text-sm text-compras-danger-fg">
        {{ session('error') }}
    </div>
@endif

@if (session('warning'))
    <div class="rounded-lg border border-compras-warning-border bg-compras-warning-bg px-4 py-3 text-sm text-compras-warning-fg">
        {{ session('warning') }}
    </div>
@endif

@if (session('info'))
    <div class="rounded-lg border border-compras-info-border bg-compras-info-bg px-4 py-3 text-sm text-compras-info-fg">
        {{ session('info') }}
    </div>
@endif
