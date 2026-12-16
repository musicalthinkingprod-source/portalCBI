@extends('layouts.app-sidebar')

@section('header', '📘 Manual · ' . $capitulo['titulo'])

@section('slot')
<div class="max-w-6xl mx-auto">

    {{-- Migas --}}
    <nav class="text-sm text-gray-500 mb-4 flex flex-wrap items-center gap-1">
        <a href="{{ route('manual.index') }}" class="text-blue-700 hover:underline">📘 Manual</a>
        <span>›</span><span>{{ $grupo['icono'] }} {{ $grupo['titulo'] }}</span>
    </nav>

    {{-- Encabezado del capítulo --}}
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br {{ $grupo['color'] }} text-white shadow-xl mb-8">
        <div class="absolute -right-10 -top-10 w-56 h-56 rounded-full bg-white/10"></div>
        <div class="relative px-6 sm:px-10 py-8 flex flex-col sm:flex-row sm:items-center gap-6">
            <span class="text-6xl drop-shadow">{{ $capitulo['icono'] }}</span>
            <div class="flex-1">
                <h1 class="text-3xl font-bold">{{ $capitulo['titulo'] }}</h1>
                <p class="mt-1 text-white/90 text-lg">{{ $capitulo['resumen'] }}</p>
                <div class="flex flex-wrap gap-2 mt-4 text-xs">
                    <span class="px-3 py-1 rounded-full bg-black/20">📍 En el menú: <strong>{{ implode(' › ', $capitulo['menu']) }}</strong></span>
                    <span class="px-3 py-1 rounded-full bg-black/20">👥 Lo usan: <strong>{{ implode(', ', $capitulo['quien']) }}</strong></span>
                    <span class="px-3 py-1 rounded-full bg-black/20">🗓️ Actualizado: <strong>{{ \Carbon\Carbon::parse($capitulo['actualizado'])->locale('es')->isoFormat('D MMM YYYY') }}</strong></span>
                </div>
            </div>
        </div>
    </div>

    <div class="grid lg:grid-cols-[1fr_17rem] gap-8 items-start">

        {{-- Contenido --}}
        <article id="manual-contenido" class="bg-white rounded-3xl shadow p-6 sm:p-10 min-w-0">
            @include('manual.capitulos.' . $capitulo['slug'])
        </article>

        {{-- Índice lateral --}}
        <aside class="lg:sticky lg:top-6 space-y-4 order-first lg:order-none">
            <div class="bg-white rounded-2xl shadow p-5">
                <p class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-3">En este capítulo</p>
                <ol id="manual-indice" class="space-y-1.5 text-sm"></ol>
            </div>
            @if($novedades)
            <div class="bg-amber-50 border border-amber-200 rounded-2xl p-5">
                <p class="text-xs font-bold uppercase tracking-wider text-amber-600 mb-2">🆕 Cambios recientes</p>
                <ul class="space-y-2 text-sm">
                    @foreach(array_slice($novedades, 0, 4) as [$fecha, , $titulo])
                    <li><span class="text-xs text-amber-700">{{ \Carbon\Carbon::parse($fecha)->locale('es')->isoFormat('D MMM') }}</span><br><span class="text-gray-800">{{ $titulo }}</span></li>
                    @endforeach
                </ul>
            </div>
            @endif
            <a href="{{ route('manual.index') }}" class="block text-center bg-blue-800 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl py-2.5">📚 Todos los capítulos</a>
        </aside>
    </div>

    {{-- Anterior / siguiente --}}
    <div class="grid sm:grid-cols-2 gap-4 mt-8 mb-4">
        @if($anterior)
        <a href="{{ route('manual.capitulo', $anterior['slug']) }}" class="bg-white rounded-2xl shadow p-5 hover:shadow-lg transition">
            <p class="text-xs text-gray-400">← Anterior</p>
            <p class="font-semibold text-gray-900">{{ $anterior['icono'] }} {{ $anterior['titulo'] }}</p>
        </a>
        @else <div></div> @endif
        @if($siguiente)
        <a href="{{ route('manual.capitulo', $siguiente['slug']) }}" class="bg-white rounded-2xl shadow p-5 hover:shadow-lg transition text-right">
            <p class="text-xs text-gray-400">Siguiente →</p>
            <p class="font-semibold text-gray-900">{{ $siguiente['icono'] }} {{ $siguiente['titulo'] }}</p>
        </a>
        @endif
    </div>
</div>

<script>
    // Índice del capítulo armado con sus secciones (componente manual.seccion)
    document.addEventListener('DOMContentLoaded', () => {
        const ol = document.getElementById('manual-indice');
        document.querySelectorAll('#manual-contenido .manual-seccion').forEach((s, i) => {
            const li = document.createElement('li');
            li.innerHTML = `<a href="#${s.id}" class="flex gap-2 text-gray-600 hover:text-blue-800"><span class="text-blue-300 font-bold">${i + 1}</span><span></span></a>`;
            li.querySelector('span:last-child').textContent = s.dataset.titulo;
            ol.appendChild(li);
        });
    });
</script>
@endsection
