@extends('layouts.app-sidebar')

@section('header', 'Seguimiento de matrículas ' . $anio)

@section('slot')

@php
    $etapas = \App\Support\AvanceMatricula::ETAPAS_SEGUIMIENTO;
    // Las tres etapas en las que el colegio tiene algo por hacer
    $accion = ['sin_enviar' => '✉️', 'por_revisar' => '📄', 'por_autorizar' => '✔️', 'lista_firma' => '✍️'];
    // A qué pestaña de la ficha lleva cada etapa
    $pestanaDe = ['sin_enviar' => 'orden', 'por_revisar' => 'documentos', 'por_autorizar' => 'contrato', 'lista_firma' => 'contrato', 'correcciones' => 'documentos', 'matriculado' => 'contrato'];
@endphp

@if(session('success'))
<div class="mb-5 bg-green-50 border border-green-300 text-green-800 px-4 py-3 rounded-lg text-sm font-medium">✅ {{ session('success') }}</div>
@endif

{{-- ── Lo que le toca al colegio ───────────────────────────────────────── --}}
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4 mb-5">
    @foreach($accion as $clave => $icono)
        @php [$texto, $cls, $ayuda] = $etapas[$clave]; $n = $conteos[$clave] ?? 0; @endphp
        <a href="{{ route('inscripciones.seguimiento', array_merge(request()->except('etapa'), ['etapa' => $clave])) }}"
           class="bg-white rounded-xl shadow p-5 border-2 transition hover:shadow-md {{ request('etapa') === $clave ? 'border-blue-600' : 'border-transparent' }}">
            <div class="flex items-center justify-between">
                <span class="text-sm font-semibold text-gray-700">{{ $icono }} {{ $texto }}</span>
                <span class="text-3xl font-bold {{ $n ? 'text-gray-900' : 'text-gray-300' }}">{{ $n }}</span>
            </div>
            <p class="text-xs text-gray-500 mt-1">{{ $ayuda }}</p>
        </a>
    @endforeach
</div>

{{-- ── Todas las etapas ────────────────────────────────────────────────── --}}
<div class="flex flex-wrap gap-2 mb-5">
    <a href="{{ route('inscripciones.seguimiento', request()->except('etapa')) }}"
       class="px-3 py-1.5 rounded-lg text-xs font-semibold border {{ request('etapa') ? 'bg-white border-gray-200 text-gray-600' : 'bg-gray-800 border-gray-800 text-white' }}">
        Todas <span class="ml-1 opacity-70">{{ $conteos->sum() }}</span>
    </a>
    @foreach($etapas as $clave => [$texto, $cls, $ayuda])
        @if(($conteos[$clave] ?? 0) > 0)
        <a href="{{ route('inscripciones.seguimiento', array_merge(request()->except('etapa'), ['etapa' => $clave])) }}" title="{{ $ayuda }}"
           class="px-3 py-1.5 rounded-lg text-xs font-semibold {{ $cls }} {{ request('etapa') === $clave ? 'ring-2 ring-offset-1 ring-gray-700' : '' }}">
            {{ $texto }} <span class="ml-1 opacity-70">{{ $conteos[$clave] }}</span>
        </a>
        @endif
    @endforeach
</div>

<div class="bg-white rounded-xl shadow p-5">
    <form method="GET" action="{{ route('inscripciones.seguimiento') }}" class="flex flex-wrap gap-2 mb-4">
        @if(request('etapa'))<input type="hidden" name="etapa" value="{{ request('etapa') }}">@endif
        <input type="text" name="buscar" value="{{ request('buscar') }}" placeholder="Nombre, código o documento…" class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm w-60">
        <select name="tipo" class="border border-gray-300 rounded-lg px-2 py-1.5 text-sm">
            <option value="">Nuevos y antiguos</option>
            <option value="nuevo" @selected(request('tipo') === 'nuevo')>Solo nuevos</option>
            <option value="antiguo" @selected(request('tipo') === 'antiguo')>Solo antiguos</option>
        </select>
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
                    <th class="py-2 pr-3">Estudiante</th>
                    <th class="py-2 pr-3">Grado</th>
                    <th class="py-2 pr-3">Formulario</th>
                    <th class="py-2 pr-3">Documentos</th>
                    <th class="py-2 pr-3">Etapa</th>
                    <th class="py-2 pr-3">Siguiente paso</th>
                    <th class="py-2 pr-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($filas as $f)
                @php
                    $ins = $f['ins']; $av = $f['av'];
                    $form = $av->formulario(); $docs = $av->resumenDocumentos();
                    [$texto, $cls] = $etapas[$f['etapa']];
                @endphp
                <tr class="hover:bg-gray-50">
                    <td class="py-2 pr-3 font-mono whitespace-nowrap {{ $ins->CODIGO ? 'font-semibold text-gray-800' : 'text-gray-400 text-xs' }}">{{ $ins->etiquetaCodigo() }}</td>
                    <td class="py-2 pr-3 font-medium text-gray-800">
                        <a href="{{ route('inscripciones.show', [$ins, 'tab' => $pestanaDe[$f['etapa']] ?? 'orden']) }}" class="hover:text-blue-700">{{ $ins->nombre_completo }}</a>
                        <span class="ml-1 text-[10px] px-1.5 py-0.5 rounded-full {{ $ins->tipo === 'nuevo' ? 'bg-sky-100 text-sky-700' : 'bg-gray-100 text-gray-600' }}">{{ $ins->tipo === 'nuevo' ? 'Nuevo' : 'Antiguo' }}</span>
                    </td>
                    <td class="py-2 pr-3">{{ $ins->gradoTexto() }}</td>
                    <td class="py-2 pr-3">
                        <div class="flex items-center gap-2">
                            <span class="w-16 bg-gray-100 rounded-full h-1.5 overflow-hidden inline-block">
                                <span class="block h-full rounded-full {{ $form['completo'] ? 'bg-green-600' : 'bg-blue-600' }}" style="width: {{ $form['porcentaje'] }}%"></span>
                            </span>
                            <span class="text-[11px] text-gray-600">{{ $form['porcentaje'] }}%</span>
                        </div>
                    </td>
                    <td class="py-2 pr-3 text-[11px] whitespace-nowrap">
                        <span class="{{ $docs['completo'] ? 'text-green-700 font-semibold' : 'text-gray-600' }}">{{ $docs['aprobado'] }}/{{ $docs['requeridos'] }}</span>
                        @if($docs['por_revisar'])<span class="ml-1 px-1.5 rounded-full bg-orange-100 text-orange-700">{{ $docs['por_revisar'] }} por revisar</span>@endif
                        @if($docs['rechazado'])<span class="ml-1 px-1.5 rounded-full bg-red-100 text-red-700">{{ $docs['rechazado'] }} rechaz.</span>@endif
                    </td>
                    <td class="py-2 pr-3"><span class="text-[11px] px-2 py-0.5 rounded-full whitespace-nowrap {{ $cls }}">{{ $texto }}</span></td>
                    <td class="py-2 pr-3 text-xs text-gray-600 max-w-xs">{{ $av->siguientePaso() }}</td>
                    <td class="py-2 pr-3 text-right">
                        <a href="{{ route('inscripciones.show', [$ins, 'tab' => $pestanaDe[$f['etapa']] ?? 'orden']) }}" class="text-blue-700 hover:underline text-xs font-semibold">Abrir</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="py-8 text-center text-gray-400 text-sm">No hay matrículas con estos filtros.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
