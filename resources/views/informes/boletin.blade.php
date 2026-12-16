@extends('layouts.app-sidebar')

@section('header', 'Informes Académicos')

@section('slot')

<div class="max-w-2xl">

    {{-- Selector de período --}}
    <div class="flex gap-1 mb-5">
        @foreach([1,2,3,4] as $p)
        @php
            $labelOrd = [1=>'Primer',2=>'Segundo',3=>'Tercer',4=>'Cuarto'][$p];
            $params   = array_filter([
                'q'       => $q ?: null,
                'periodo' => $p,
            ]);
        @endphp
        <a href="{{ route('informes.boletin', $params) }}"
           class="px-4 py-2 rounded-lg text-sm font-semibold transition
                  {{ $periodoSel === $p
                     ? 'bg-blue-800 text-white shadow'
                     : 'bg-white text-gray-600 border border-gray-200 hover:bg-blue-50 hover:text-blue-700' }}">
            {{ $labelOrd }} Periodo
        </a>
        @endforeach
    </div>

    @if($esDocente)
    {{-- Vista del docente: muestra su curso directo --}}
    <div class="bg-blue-50 border border-blue-200 rounded-xl px-5 py-3 mb-5 text-sm text-blue-800">
        Mostrando estudiantes de tu curso: <strong>{{ $cursoDir }}</strong>
    </div>
    @elseif($esOrientador)
    {{-- Vista del orientador: muestra sus estudiantes PIAR directo --}}
    <div class="bg-blue-50 border border-blue-200 rounded-xl px-5 py-3 mb-5 text-sm text-blue-800">
        Estudiantes con PIAR asignados a tu orientación
    </div>
    @else
    {{-- Buscador para SuperAd/Admin --}}
    <div class="bg-white rounded-xl shadow p-5 mb-6">
        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-3">Buscar estudiante</p>
        <form method="GET" action="{{ route('informes.boletin') }}" class="flex gap-3">
            <input type="hidden" name="periodo" value="{{ $periodoSel }}">
            <input type="text" name="q" value="{{ $q }}"
                placeholder="Nombre, apellido o código..."
                autofocus
                class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            <button type="submit"
                class="bg-blue-800 hover:bg-blue-700 text-white font-semibold px-5 py-2 rounded-lg text-sm transition">
                Buscar
            </button>
        </form>
        @php $perfil = auth()->user()->PROFILE; @endphp
        @if(in_array($perfil, ['SuperAd', 'Admin', 'COR001'], true) || str_starts_with($perfil, 'Sec'))
        <div class="flex flex-wrap gap-4 mt-3 text-sm">
            <a href="{{ route('informes.promedios.masivo', ['habilitaciones' => 1]) }}" target="_blank" class="text-blue-700 hover:underline">🖨️ Promedios de habilitaciones</a>
            <a href="{{ route('informes.promedios.masivo') }}" target="_blank" class="text-blue-700 hover:underline">🖨️ Promedios de todos</a>
            @if(in_array($perfil, ['SuperAd', 'Admin', 'COR001'], true))
            <a href="{{ route('informes.promedios.textos') }}" class="text-blue-700 hover:underline">✏️ Observaciones finales</a>
            @endif
        </div>
        @endif
    </div>
    @endif

    {{-- Resultados --}}
    @if($estudiantes->isNotEmpty())
    <div class="bg-white rounded-xl shadow overflow-hidden">
        <div class="px-5 py-3 bg-blue-800 text-white flex items-center justify-between">
            <h3 class="font-bold text-sm uppercase tracking-wide">
                @if($esDocente)
                    Estudiantes — Curso {{ $cursoDir }}
                @elseif($esOrientador)
                    Mis estudiantes PIAR
                @else
                    Resultados
                @endif
            </h3>
            <span class="text-blue-300 text-xs">{{ $estudiantes->count() }} estudiante(s)</span>
        </div>
        <ul class="divide-y divide-gray-100">
            @foreach($estudiantes as $est)
            <li class="flex items-center justify-between px-5 py-3 hover:bg-gray-50">
                <div>
                    <p class="font-semibold text-gray-800 text-sm">
                        {{ $est->CODIGO }} — {{ $est->APELLIDO1 }} {{ $est->APELLIDO2 }}, {{ $est->NOMBRE1 }} {{ $est->NOMBRE2 }}
                    </p>
                    <p class="text-xs text-gray-400 mt-0.5">Curso: {{ $est->CURSO ?? '—' }}</p>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <a href="{{ route('informes.promedios', $est->CODIGO) }}"
                        target="_blank"
                        class="text-xs font-semibold text-green-700 hover:text-green-900 bg-green-50 hover:bg-green-100 px-3 py-1.5 rounded-lg transition whitespace-nowrap">
                        📊 Promedios
                    </a>
                    @if(!$esDocente)
                    <a href="{{ route('boletines.ver', ['codigo' => $est->CODIGO, 'periodo' => $periodoSel]) }}"
                        target="_blank"
                        class="text-xs font-semibold text-blue-700 hover:text-blue-900 bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-lg transition whitespace-nowrap">
                        📋 Boletín
                    </a>
                    @endif
                </div>
            </li>
            @endforeach
        </ul>
    </div>

    @elseif($esOrientador)
        <div class="bg-white rounded-xl shadow p-6 text-center text-gray-400 text-sm">
            No tienes estudiantes con PIAR asignados.
        </div>
    @elseif(!$esDocente && strlen($q) >= 2)
        <div class="bg-white rounded-xl shadow p-6 text-center text-gray-400 text-sm">
            No se encontraron estudiantes matriculados con "{{ $q }}".
        </div>
    @elseif(!$esDocente && strlen($q) > 0 && strlen($q) < 2)
        <p class="text-sm text-gray-400 text-center">Escribe al menos 2 caracteres para buscar.</p>
    @endif

</div>

@endsection
