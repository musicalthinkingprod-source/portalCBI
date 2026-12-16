@extends('layouts.app-sidebar')

@section('header', 'Habilitaciones ' . $anio)

@section('slot')

@if(session('success'))
    <div class="mb-4 p-3 bg-green-100 text-green-800 rounded-xl text-sm">✅ {{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="mb-4 p-3 bg-red-100 text-red-700 rounded-xl text-sm">⚠️ {{ session('error') }}</div>
@endif
@if($errors->any())
    <div class="mb-4 p-3 bg-red-100 text-red-700 rounded-xl text-sm">⚠️ {{ $errors->first() }}</div>
@endif
@if(session('avisos'))
    <div class="mb-4 p-3 bg-amber-50 border border-amber-200 text-amber-800 rounded-xl text-xs">
        <ul class="list-disc list-inside space-y-0.5">@foreach(session('avisos') as $a)<li>{{ $a }}</li>@endforeach</ul>
    </div>
@endif

@php
    $chip = [
        'P' => 'bg-amber-100 text-amber-800 border-amber-300',
        'H' => 'bg-green-100 text-green-800 border-green-300',
        'N' => 'bg-red-100 text-red-800 border-red-300',
    ];
@endphp

{{-- Origen del reporte y acciones --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-5">
    <div class="bg-white rounded-xl shadow p-4 text-sm lg:col-span-2">
        <p class="text-xs font-semibold uppercase tracking-wide text-gray-400 mb-1">¿De dónde sale la lista?</p>
        <p class="text-gray-700">
            Al cerrar la <strong>sustentación de recuperaciones del 4.º período (R4 en Control de Fechas)</strong> el portal
            agrega solo a quien pierde materias (promedio anual &lt; 7.0, sin llegar a 3 áreas), con cada materia en
            <span class="px-1.5 rounded border {{ $chip['P'] }} text-xs font-bold">P</span>.
            Luego coordinación marca <span class="px-1.5 rounded border {{ $chip['H'] }} text-xs font-bold">H</span> habilitó o
            <span class="px-1.5 rounded border {{ $chip['N'] }} text-xs font-bold">N</span> no habilitó.
        </p>
        <p class="text-xs text-gray-500 mt-2">
            @if($r4)
                R4 {{ $anio }}: {{ $r4[0]->format('d/m/Y H:i') }} – {{ $r4[1]->format('d/m/Y H:i') }}
                · {{ now()->gt($r4[1]) ? 'cerrada' : 'aún abierta o por venir' }}.
            @else
                R4 de {{ $anio }} no está configurada en Control de Fechas: la lista de este año se cargó desde el Excel.
            @endif
            @if($generadas) Generada automáticamente el {{ \Carbon\Carbon::parse($generadas->updated_at)->format('d/m/Y H:i') }} ({{ $generadas->valor }} estudiantes). @endif
        </p>
        <div class="flex flex-wrap gap-4 mt-3 text-sm">
            <a href="{{ route('informes.promedios.masivo', array_filter(['habilitaciones' => 1, 'curso' => $curso ?: null])) }}" target="_blank" class="text-blue-700 hover:underline">🖨️ Imprimir promedios de habilitaciones</a>
            <a href="{{ route('informes.promedios.textos') }}" class="text-blue-700 hover:underline">✏️ Observaciones finales</a>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow p-4 text-sm space-y-3">
        <form method="POST" action="{{ route('habilitaciones.generar') }}"
              onsubmit="return confirm('Se agregan como pendientes (P) los estudiantes que hoy pierden materias y no están en la lista. No cambia a los que ya están. ¿Continuar?')">
            @csrf
            <button class="w-full bg-blue-800 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-lg text-sm transition">
                ⚙️ Agregar pendientes desde las notas
            </button>
        </form>
        <form method="POST" action="{{ route('habilitaciones.subir') }}" enctype="multipart/form-data"
              onsubmit="return confirm('El Excel REEMPLAZA toda la lista de habilitaciones de {{ $anio }}. ¿Continuar?')">
            @csrf
            <label class="block text-xs text-gray-500 mb-1">Reemplazar con Excel (formato «Reporte Habilitaciones»)</label>
            <div class="flex gap-2">
                <input type="file" name="archivo" accept=".xlsx,.xls" required class="text-xs flex-1 min-w-0">
                <button class="bg-gray-700 hover:bg-gray-600 text-white text-xs font-semibold px-3 py-1.5 rounded-lg">Subir</button>
            </div>
        </form>
    </div>
</div>

{{-- Filtros --}}
<div class="flex flex-wrap items-center gap-2 mb-3 text-sm">
    <a href="{{ route('habilitaciones.index', array_filter(['curso' => $curso ?: null])) }}"
       class="px-3 py-1.5 rounded-lg border {{ $caso === '' ? 'bg-blue-800 text-white border-blue-800' : 'bg-white text-gray-600 border-gray-200 hover:bg-blue-50' }}">
        Todos ({{ $conteo->sum() }})
    </a>
    @foreach($casos as $k => $label)
    <a href="{{ route('habilitaciones.index', array_filter(['curso' => $curso ?: null, 'caso' => $k])) }}"
       class="px-3 py-1.5 rounded-lg border {{ $caso === $k ? 'bg-blue-800 text-white border-blue-800' : 'bg-white text-gray-600 border-gray-200 hover:bg-blue-50' }}">
        {{ $label }} ({{ $conteo[$k] ?? 0 }})
    </a>
    @endforeach
    <form method="GET" class="ml-auto">
        @if($caso !== '')<input type="hidden" name="caso" value="{{ $caso }}">@endif
        <select name="curso" onchange="this.form.submit()" class="border border-gray-300 rounded-lg px-2 py-1.5 text-sm">
            <option value="">Todos los cursos</option>
            @foreach($cursos as $c)<option value="{{ $c }}" @selected($c === $curso)>{{ $c }}</option>@endforeach
        </select>
    </form>
</div>

{{-- Tabla --}}
<div class="bg-white rounded-xl shadow overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
            <tr>
                <th class="px-3 py-3 text-left w-20">Código</th>
                <th class="px-3 py-3 text-left w-16">Curso</th>
                <th class="px-3 py-3 text-left">Estudiante</th>
                <th class="px-3 py-3 text-left">Materias</th>
                <th class="px-3 py-3 text-left w-1/3">Observación final</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
        @forelse($estudiantes as $e)
            <tr class="align-top hover:bg-gray-50">
                <td class="px-3 py-2 font-mono font-bold text-blue-700">{{ $e->CODIGO }}</td>
                <td class="px-3 py-2">{{ $e->CURSO }}</td>
                <td class="px-3 py-2">{{ \Str::title(mb_strtolower($e->nombre)) }}</td>
                <td class="px-3 py-2">
                    <div class="flex flex-col gap-1">
                    @foreach($e->materias as $m)
                        <div class="flex items-center gap-1.5">
                            <span class="w-44 shrink-0 leading-tight">{{ $m->materia }}</span>
                            @foreach(['P', 'H', 'N'] as $est)
                            <form method="POST" action="{{ route('habilitaciones.marcar', $m->id) }}">
                                @csrf
                                <input type="hidden" name="estado" value="{{ $est }}">
                                <button title="{{ \App\Support\Habilitaciones::ESTADOS[$est] }}"
                                    class="w-7 h-6 rounded border text-xs font-bold transition
                                           {{ $m->estado === $est ? $chip[$est] : 'bg-white text-gray-300 border-gray-200 hover:text-gray-600' }}">{{ $est }}</button>
                            </form>
                            @endforeach
                            <form method="POST" action="{{ route('habilitaciones.quitar', $m->id) }}"
                                  onsubmit="return confirm('¿Quitar {{ $m->materia }} de la lista de {{ $e->CODIGO }}?')">
                                @csrf @method('DELETE')
                                <button title="Quitar" class="text-gray-300 hover:text-red-600 px-1">✕</button>
                            </form>
                        </div>
                    @endforeach
                    </div>
                </td>
                <td class="px-3 py-2 text-xs text-gray-700">{{ $e->obs }}</td>
            </tr>
        @empty
            <tr><td colspan="5" class="px-3 py-8 text-center text-gray-400">No hay estudiantes en la lista con este filtro.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

{{-- Agregar --}}
<form method="POST" action="{{ route('habilitaciones.agregar') }}" class="bg-white rounded-xl shadow p-4 mt-4 flex flex-wrap items-end gap-3 text-sm">
    @csrf
    <div>
        <label class="block text-xs text-gray-500 mb-1">Código</label>
        <input type="number" name="CODIGO" required value="{{ old('CODIGO') }}" class="border border-gray-300 rounded-lg px-2 py-1.5 w-28">
    </div>
    <div class="flex-1 min-w-[12rem]">
        <label class="block text-xs text-gray-500 mb-1">Materia</label>
        <input type="text" name="materia" required maxlength="80" value="{{ old('materia') }}" placeholder="Ej.: Matemáticas" class="border border-gray-300 rounded-lg px-2 py-1.5 w-full">
    </div>
    <div>
        <label class="block text-xs text-gray-500 mb-1">Estado</label>
        <select name="estado" class="border border-gray-300 rounded-lg px-2 py-1.5">
            @foreach(\App\Support\Habilitaciones::ESTADOS as $k => $v)<option value="{{ $k }}">{{ $k }} · {{ $v }}</option>@endforeach
        </select>
    </div>
    <button class="bg-blue-800 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-lg">Agregar materia</button>
</form>

@endsection
