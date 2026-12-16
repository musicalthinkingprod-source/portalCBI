@extends('layouts.app-sidebar')

@section('header', '📘 Manual del portal')

@section('slot')
@php
    $total = collect($grupos)->sum(fn ($g) => count($g['capitulos']));
    $indice = collect($grupos)->flatMap(fn ($g, $k) => collect($g['capitulos'])->map(fn ($c) => [
        'slug' => $c['slug'],
        'texto' => mb_strtolower($c['titulo'] . ' ' . $c['resumen'] . ' ' . implode(' ', $c['menu']) . ' ' . ($c['claves'] ?? '') . ' ' . $g['titulo']),
    ]))->values();
@endphp

<div class="max-w-6xl mx-auto" x-data="{ q: '', indice: @js($indice),
        visible(slug) { if (!this.q.trim()) return true; const t = this.indice.find(i => i.slug === slug)?.texto || '';
            return this.q.toLowerCase().split(/\s+/).filter(Boolean).every(p => t.includes(p)); },
        hayResultados() { return !this.q.trim() || this.indice.some(i => this.visible(i.slug)); } }">

    {{-- ══════════ PORTADA ══════════ --}}
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-blue-900 via-blue-800 to-indigo-700 text-white shadow-xl mb-8">
        <div class="absolute -right-16 -top-16 w-72 h-72 rounded-full bg-white/10"></div>
        <div class="absolute right-24 -bottom-20 w-56 h-56 rounded-full bg-white/5"></div>
        <div class="relative px-6 sm:px-10 py-10 flex flex-col md:flex-row md:items-center gap-8">
            <img src="{{ asset('images/escudoCBI.png') }}" alt="" class="w-24 h-auto drop-shadow-lg">
            <div class="flex-1">
                <p class="text-blue-200 text-sm font-semibold uppercase tracking-widest">Portal Cebeista · Colegio Bilingüe Integral</p>
                <h1 class="text-3xl sm:text-4xl font-bold mt-1">
                    {{ $nombre !== '' ? "Hola, {$nombre} 💙" : 'Manual del portal' }}
                </h1>
                <p class="text-blue-100 mt-2 text-lg max-w-2xl">
                    Aquí está todo lo que hace el portal, módulo por módulo: para qué sirve, cómo se usa,
                    qué se puede configurar y qué cambia cuando se configura.
                </p>
                <div class="flex flex-wrap gap-3 mt-5 text-sm">
                    <span class="px-3 py-1 rounded-full bg-white/15">📖 {{ $total }} capítulos</span>
                    <span class="px-3 py-1 rounded-full bg-white/15">🆕 Actualizado el {{ \Carbon\Carbon::parse($novedades[0][0] ?? now())->locale('es')->isoFormat('D [de] MMMM [de] YYYY') }}</span>
                    <a href="{{ route('manual.novedades') }}" class="px-3 py-1 rounded-full bg-amber-400 text-blue-950 font-semibold hover:bg-amber-300">Ver qué ha cambiado →</a>
                </div>
            </div>
        </div>
    </div>

    {{-- ══════════ BUSCADOR ══════════ --}}
    <div class="relative mb-10">
        <span class="absolute left-5 top-1/2 -translate-y-1/2 text-xl">🔎</span>
        <input type="search" x-model="q" placeholder="¿Qué necesita saber? Ej.: habilitaciones, cerrar notas, boletín, cartera…"
               class="w-full pl-14 pr-5 py-4 rounded-2xl border-2 border-blue-100 shadow-sm text-lg focus:outline-none focus:ring-4 focus:ring-blue-200 focus:border-blue-400">
        <p x-show="!hayResultados()" x-cloak class="mt-3 text-center text-gray-500">No hay capítulos con esas palabras. Pruebe con otra.</p>
    </div>

    {{-- ══════════ EL AÑO EN EL PORTAL ══════════ --}}
    <div x-show="!q.trim()" class="bg-white rounded-3xl shadow p-6 sm:p-8 mb-10">
        <h2 class="text-xl font-bold text-gray-900">🗓️ El año escolar, visto desde el portal</h2>
        <p class="text-gray-600 mt-1 mb-6">Casi todo lo que pasa en el portal lo abren y cierran las <a href="{{ route('manual.capitulo', 'fechas') }}" class="text-blue-700 font-semibold hover:underline">Fechas</a>. Este es el recorrido de un año.</p>

        <div class="grid md:grid-cols-3 gap-4">
            <div class="rounded-2xl border-2 border-indigo-100 bg-indigo-50/50 p-5">
                <p class="text-xs font-bold uppercase tracking-wider text-indigo-500">Antes de empezar</p>
                <ul class="mt-3 space-y-2 text-sm text-gray-700">
                    <li>🔄 <a class="hover:underline" href="{{ route('manual.capitulo', 'anio-academico') }}">Cierre del año anterior</a></li>
                    <li>🧩 <a class="hover:underline" href="{{ route('manual.capitulo', 'organizacion-academica') }}">Asignaciones, directores y horarios</a></li>
                    <li>📅 <a class="hover:underline" href="{{ route('manual.capitulo', 'fechas') }}">Fechas de los 4 períodos</a></li>
                </ul>
            </div>
            <div class="rounded-2xl border-2 border-emerald-100 bg-emerald-50/50 p-5">
                <p class="text-xs font-bold uppercase tracking-wider text-emerald-600">En cada período (×4)</p>
                <ol class="mt-3 space-y-2 text-sm text-gray-700">
                    <li><span class="font-mono font-bold text-emerald-700">N</span> <a class="hover:underline" href="{{ route('manual.capitulo', 'notas') }}">Docentes suben notas</a></li>
                    <li><span class="font-mono font-bold text-emerald-700">O</span> <a class="hover:underline" href="{{ route('manual.capitulo', 'observaciones') }}">Directores escriben observaciones</a></li>
                    <li><span class="font-mono font-bold text-emerald-700">B</span> <a class="hover:underline" href="{{ route('manual.capitulo', 'boletines-promedios') }}">Familias ven el boletín</a></li>
                    <li><span class="font-mono font-bold text-emerald-700">V·S</span> <a class="hover:underline" href="{{ route('manual.capitulo', 'salvavidas') }}">Salvavidas</a></li>
                    <li><span class="font-mono font-bold text-emerald-700">D·R</span> <a class="hover:underline" href="{{ route('manual.capitulo', 'recuperaciones') }}">Recuperaciones</a></li>
                </ol>
            </div>
            <div class="rounded-2xl border-2 border-rose-100 bg-rose-50/50 p-5">
                <p class="text-xs font-bold uppercase tracking-wider text-rose-500">Fin de año</p>
                <ul class="mt-3 space-y-2 text-sm text-gray-700">
                    <li>🏁 <a class="hover:underline" href="{{ route('manual.capitulo', 'observaciones-finales') }}">Observación final de promoción</a></li>
                    <li>🎯 <a class="hover:underline" href="{{ route('manual.capitulo', 'habilitaciones') }}">Habilitaciones (se arman al cerrar R4)</a></li>
                    <li>✍️ <a class="hover:underline" href="{{ route('manual.capitulo', 'matriculas') }}">Matrículas del año siguiente</a></li>
                    <li>🔄 <a class="hover:underline" href="{{ route('manual.capitulo', 'anio-academico') }}">Cierre de año</a></li>
                </ul>
            </div>
        </div>
    </div>

    {{-- ══════════ CAPÍTULOS POR GRUPO ══════════ --}}
    @foreach($grupos as $g => $grupo)
    <section class="mb-10" x-show="@js(array_keys($grupo['capitulos'])).some(s => visible(s))">
        <div class="flex items-center gap-3 mb-4">
            <span class="w-11 h-11 rounded-2xl bg-gradient-to-br {{ $grupo['color'] }} text-white text-2xl flex items-center justify-center shadow">{{ $grupo['icono'] }}</span>
            <div>
                <h2 class="text-xl font-bold text-gray-900">{{ $grupo['titulo'] }}</h2>
                <p class="text-sm text-gray-500">{{ $grupo['texto'] }}</p>
            </div>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($grupo['capitulos'] as $c)
            <a href="{{ route('manual.capitulo', $c['slug']) }}" x-show="visible(@js($c['slug']))"
               class="group bg-white rounded-2xl shadow-sm border border-gray-100 p-5 hover:shadow-lg hover:-translate-y-0.5 hover:border-blue-200 transition flex flex-col">
                <div class="flex items-start gap-3">
                    <span class="text-3xl">{{ $c['icono'] }}</span>
                    <div class="flex-1">
                        <p class="font-bold text-gray-900 group-hover:text-blue-800 leading-tight">{{ $c['titulo'] }}</p>
                        <p class="text-sm text-gray-600 mt-1 leading-snug">{{ $c['resumen'] }}</p>
                    </div>
                </div>
                <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between text-xs">
                    <span class="px-2 py-0.5 rounded-md border {{ $grupo['suave'] }} truncate max-w-[70%]">{{ implode(' › ', $c['menu']) }}</span>
                    <span class="text-blue-700 font-semibold group-hover:translate-x-1 transition">Leer →</span>
                </div>
            </a>
            @endforeach
        </div>
    </section>
    @endforeach

    {{-- ══════════ NOVEDADES ══════════ --}}
    <div x-show="!q.trim()" class="bg-white rounded-3xl shadow p-6 sm:p-8 mb-6">
        <div class="flex items-center justify-between mb-5">
            <h2 class="text-xl font-bold text-gray-900">🆕 Lo último que cambió</h2>
            <a href="{{ route('manual.novedades') }}" class="text-sm text-blue-700 font-semibold hover:underline">Ver todo el historial →</a>
        </div>
        @include('manual._novedades', ['lista' => $novedades])
    </div>
</div>
@endsection
