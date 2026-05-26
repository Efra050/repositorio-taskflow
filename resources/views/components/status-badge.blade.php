@props(['status'])

@php
    $colors = [
        'pendiente' => 'bg-gray-100 text-gray-800',
        'en_progreso' => 'bg-yellow-100 text-yellow-800',
        'completado' => 'bg-green-100 text-green-800',
    ];

    $labels = [
        'pendiente' => 'Pendiente',
        'en_progreso' => 'En Progreso',
        'completado' => 'Completado',
    ];

    $colorClass = $colors[$status] ?? 'bg-gray-100 text-gray-800';
    $label = $labels[$status] ?? $status;
@endphp

<span class="inline-block px-3 py-1 rounded-full text-xs font-semibold {{ $colorClass }}">
    {{ $label }}
</span>
