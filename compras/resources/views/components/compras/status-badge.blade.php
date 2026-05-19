@props(['status'])

@php
$config = match($status) {
    'rascunho'    => ['label' => 'Rascunho',    'class' => 'bg-compras-bg-subtle text-compras-muted border-compras-border'],
    'confirmado'  => ['label' => 'Confirmado',  'class' => 'bg-compras-info-bg text-compras-info-fg border-compras-info-border'],
    'em_transito' => ['label' => 'Em Trânsito', 'class' => 'bg-compras-warning-bg text-compras-warning-fg border-compras-warning-border'],
    'entregue'    => ['label' => 'Entregue',    'class' => 'bg-compras-success-bg text-compras-success-fg border-compras-success-border'],
    'cancelado'   => ['label' => 'Cancelado',   'class' => 'bg-compras-danger-bg text-compras-danger-fg border-compras-danger-border'],
    default       => ['label' => ucfirst($status), 'class' => 'bg-compras-bg-subtle text-compras-muted border-compras-border'],
};
@endphp

<span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium {{ $config['class'] }}">
    {{ $config['label'] }}
</span>
