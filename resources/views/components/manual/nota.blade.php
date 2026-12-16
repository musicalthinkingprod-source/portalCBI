@props(['tipo' => 'info', 'titulo' => null])
@php
    $estilos = [
        'info'   => ['ℹ️', 'Para saber',           'bg-blue-50 border-blue-300 text-blue-900'],
        'tip'    => ['💡', 'Consejo',              'bg-emerald-50 border-emerald-300 text-emerald-900'],
        'ojo'    => ['⚠️', 'Cuidado',              'bg-amber-50 border-amber-300 text-amber-900'],
        'efecto' => ['🔁', 'Qué cambia en el portal', 'bg-violet-50 border-violet-300 text-violet-900'],
        'auto'   => ['⚙️', 'Lo hace el portal solo', 'bg-sky-50 border-sky-300 text-sky-900'],
    ];
    [$icono, $defecto, $cls] = $estilos[$tipo] ?? $estilos['info'];
@endphp
<div class="my-5 border-l-4 rounded-r-xl px-5 py-4 {{ $cls }}">
    <p class="font-bold text-sm mb-1">{{ $icono }} {{ $titulo ?? $defecto }}</p>
    <div class="text-[15px] leading-relaxed space-y-2">{{ $slot }}</div>
</div>
