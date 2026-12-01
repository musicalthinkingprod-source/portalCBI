@extends('layouts.app-sidebar')

@section('header', 'Aspirantes ' . $anio)

@section('slot')

@php
    // Solo los estados del proceso de admisión
    $estados = array_intersect_key(\App\Support\Inscripciones::ESTADOS, array_flip(['inscrito', 'aplazado', 'admitido', 'no_admitido', 'desistio']));
    $total   = $conteos->sum();
@endphp

@if(session('success'))
<div class="mb-5 bg-green-50 border border-green-300 text-green-800 px-4 py-3 rounded-lg text-sm font-medium">✅ {{ session('success') }}</div>
@endif
@if(session('error'))
<div class="mb-5 bg-red-50 border border-red-300 text-red-800 px-4 py-3 rounded-lg text-sm font-medium">⚠️ {{ session('error') }}</div>
@endif

{{-- ── Encabezado ──────────────────────────────────────────────────────── --}}
<div class="bg-white rounded-xl shadow p-5 mb-6">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <h2 class="text-base font-semibold text-gray-800 mb-1">Aspirantes nuevos en proceso de admisión</h2>
            <p class="text-xs text-gray-500 max-w-2xl">
                Desde que compran el formulario hasta la decisión de rectoría: examen, entrevista y concepto. Cuando un aspirante es
                <b>admitido</b>, su orden de matrícula se prepara en
                <a href="{{ route('inscripciones.ordenes', ['tab' => 'nuevos']) }}" class="text-blue-700 hover:underline">Órdenes de matrícula</a>.
                @if($enMatricula)
                    Los {{ $enMatricula }} que ya tienen orden se siguen en
                    <a href="{{ route('inscripciones.seguimiento', ['tipo' => 'nuevo']) }}" class="text-blue-700 hover:underline">Seguimiento</a>.
                @endif
            </p>
        </div>
        @if($puedeEditar)
        <div class="flex flex-wrap gap-2">
            @if($sinInscripcion > 0)
            <form method="POST" action="{{ route('inscripciones.importar') }}"
                  onsubmit="return confirm('Se crearán las inscripciones de los {{ $sinInscripcion }} exámenes y entrevistas que aún no tienen una. ¿Continuar?');">
                @csrf
                <button class="bg-amber-500 hover:bg-amber-600 text-white text-sm font-semibold px-4 py-2 rounded-lg transition">
                    ⇣ Traer aspirantes de admisión ({{ $sinInscripcion }})
                </button>
            </form>
            @endif
            <a href="{{ route('inscripciones.create') }}"
               class="bg-blue-800 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2 rounded-lg transition">＋ Nuevo aspirante</a>
        </div>
        @endif
    </div>
</div>

{{-- ── Contadores por estado ───────────────────────────────────────────── --}}
<div class="flex flex-wrap gap-2 mb-6">
    <a href="{{ route('inscripciones.index', ['anio' => $anio]) }}"
       class="px-3 py-1.5 rounded-lg text-xs font-semibold border {{ request('estado') ? 'bg-white border-gray-200 text-gray-600' : 'bg-gray-800 border-gray-800 text-white' }}">
        Todos <span class="ml-1 opacity-70">{{ $total }}</span>
    </a>
    @foreach($estados as $clave => [$texto, $cls])
        @php $n = $conteos[$clave] ?? 0; @endphp
        @if($n > 0 || request('estado') === $clave)
        <a href="{{ route('inscripciones.index', ['anio' => $anio, 'estado' => $clave]) }}"
           class="px-3 py-1.5 rounded-lg text-xs font-semibold {{ $cls }} {{ request('estado') === $clave ? 'ring-2 ring-offset-1 ring-gray-700' : '' }}">
            {{ $texto }} <span class="ml-1 opacity-70">{{ $n }}</span>
        </a>
        @endif
    @endforeach
</div>

{{-- ── Listado ─────────────────────────────────────────────────────────── --}}
<div class="bg-white rounded-xl shadow p-5">
    <form method="GET" action="{{ route('inscripciones.index') }}" class="flex flex-wrap gap-2 mb-4">
        <input type="hidden" name="anio" value="{{ $anio }}">
        @if(request('estado'))<input type="hidden" name="estado" value="{{ request('estado') }}">@endif
        <input type="text" name="buscar" value="{{ request('buscar') }}" placeholder="Nombre, documento, formulario o INS-…"
               class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm w-64">
        <select name="grado" class="border border-gray-300 rounded-lg px-2 py-1.5 text-sm">
            <option value="">Todos los grados</option>
            @foreach($grados as $num => $nombre)
                <option value="{{ $num }}" @selected(request()->filled('grado') && (int) request('grado') === $num)>{{ $nombre }}</option>
            @endforeach
        </select>
        <button class="bg-gray-800 hover:bg-gray-700 text-white px-4 py-1.5 rounded-lg text-sm font-semibold">Filtrar</button>
    </form>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-xs uppercase tracking-wide text-gray-400 border-b">
                    <th class="py-2 pr-3">Código</th>
                    <th class="py-2 pr-3">Documento</th>
                    <th class="py-2 pr-3">Aspirante</th>
                    <th class="py-2 pr-3">Grado</th>
                    <th class="py-2 pr-3 text-center">Examen</th>
                    <th class="py-2 pr-3 text-center">Entrevista</th>
                    <th class="py-2 pr-3">Estado</th>
                    <th class="py-2 pr-3">Siguiente paso</th>
                    <th class="py-2 pr-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($inscripciones as $ins)
                <tr class="hover:bg-gray-50">
                    <td class="py-2 pr-3 font-mono whitespace-nowrap text-gray-400 text-xs">
                        {{ $ins->etiquetaCodigo() }}
                        @if($ins->formulario)<div class="text-[10px] font-sans">Form. {{ $ins->formulario }}</div>@endif
                    </td>
                    <td class="py-2 pr-3 text-gray-500">
                        @if($ins->documento)<span class="text-[10px] text-gray-400">{{ $ins->documento_tipo }}</span> {{ $ins->documento }}@else — @endif
                    </td>
                    <td class="py-2 pr-3 font-medium text-gray-800">
                        <a href="{{ route('inscripciones.show', $ins) }}" class="hover:text-blue-700">{{ $ins->nombre_completo }}</a>
                    </td>
                    <td class="py-2 pr-3">{{ $ins->gradoTexto() }}</td>
                    <td class="py-2 pr-3 text-center">{!! $ins->evaluaciones_count ? '<span class="text-green-600">✔</span>' : '<span class="text-gray-300">—</span>' !!}</td>
                    <td class="py-2 pr-3 text-center">{!! $ins->entrevistas_count ? '<span class="text-green-600">✔</span>' : '<span class="text-gray-300">—</span>' !!}</td>
                    <td class="py-2 pr-3">
                        <span class="text-[11px] px-2 py-0.5 rounded-full whitespace-nowrap {{ $ins->estadoClase() }}">{{ $ins->estadoTexto() }}</span>
                    </td>
                    <td class="py-2 pr-3 text-xs text-gray-600 max-w-xs">
                        @if($ins->estado === 'admitido')
                            <a href="{{ route('inscripciones.show', [$ins, 'tab' => 'orden']) }}" class="text-blue-700 font-semibold hover:underline">📨 Preparar orden de matrícula</a>
                        @else
                            {{ $ins->avance()->siguientePaso() }}
                        @endif
                        @php $nota = $ins->observaciones ? strtok($ins->observaciones, "\n") : null; @endphp
                        @if($nota && !str_starts_with($nota, 'Acudiente:'))
                            <div class="text-[11px] text-amber-700 truncate" title="{{ $ins->observaciones }}">📌 {{ $nota }}</div>
                        @endif
                    </td>
                    <td class="py-2 pr-3 text-right">
                        <a href="{{ route('inscripciones.show', $ins) }}" class="text-blue-700 hover:underline text-xs font-semibold">Abrir</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" class="py-8 text-center text-gray-400 text-sm">No hay aspirantes con estos filtros.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $inscripciones->links() }}</div>
</div>

@endsection
