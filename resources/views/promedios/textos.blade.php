@extends('layouts.app-sidebar')

@section('header', 'Observaciones finales · Informe de promedios')

@section('slot')

@if(session('success'))
    <div class="mb-4 p-3 bg-green-100 text-green-800 rounded-xl text-sm">✅ {{ session('success') }}</div>
@endif
@if($errors->any())
    <div class="mb-4 p-3 bg-red-100 text-red-700 rounded-xl text-sm">⚠️ {{ $errors->first() }}</div>
@endif

<div class="max-w-3xl">

    <div class="flex flex-wrap gap-3 mb-5">
        <a href="{{ route('informes.promedios.masivo', ['habilitaciones' => 1]) }}" target="_blank"
           class="bg-blue-800 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-lg text-sm transition">
            🖨️ Imprimir promedios de habilitaciones
        </a>
        <a href="{{ route('informes.promedios.masivo') }}" target="_blank"
           class="bg-white border border-blue-300 text-blue-800 hover:bg-blue-50 font-semibold px-4 py-2 rounded-lg text-sm transition">
            🖨️ Imprimir promedios de todos
        </a>
    </div>

    <div class="bg-blue-50 border border-blue-200 rounded-xl px-5 py-3 mb-5 text-sm text-blue-900 space-y-1">
        <p>Esta es la frase que sale en el recuadro <strong>«Observación final»</strong> del informe de promedios.
           Se puede cambiar la redacción cuando se necesite; el cálculo (quién habilitó, quién queda con compromiso) no cambia.</p>
        <p>Escriba <code class="bg-white px-1 rounded">{materias}</code> donde deban ir las materias. Si deja un campo vacío, vuelve al texto original.</p>
        <p class="text-xs text-blue-700">Habilitaciones: H = habilitó · N = no habilitó. Si tiene H y N a la vez, sale el texto «mixto»: <code>{materias}</code> son las N y <code>{habilitadas}</code> las H.</p>
    </div>

    <form method="POST" action="{{ route('informes.promedios.textos.guardar') }}" class="bg-white rounded-xl shadow divide-y">
        @csrf
        @foreach(\App\Helpers\ObservacionFinal::TEXTOS as $clave => [$etiqueta, $defecto])
        <div class="p-4" x-data="{ v: @js($textos[$clave]) }">
            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1" for="t-{{ $clave }}">{{ $etiqueta }}</label>
            <input type="text" id="t-{{ $clave }}" name="textos[{{ $clave }}]" value="{{ $textos[$clave] }}" x-model="v" maxlength="255"
                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            <p class="text-xs text-gray-500 mt-1">
                Así se verá:
                <span class="font-semibold text-gray-800"
                      x-text="(v.trim() || @js($defecto)).replaceAll('{materias}', @js(implode(', ', $ejemplos))).replaceAll('{habilitadas}', 'Química, Física')">{{ str_replace(['{materias}', '{habilitadas}'], [implode(', ', $ejemplos), 'Química, Física'], $textos[$clave]) }}</span>
            </p>
            @if($textos[$clave] !== $defecto)
            <p class="text-xs text-gray-400 mt-0.5">Original: {{ $defecto }}</p>
            @endif
        </div>
        @endforeach
        <div class="p-4 flex justify-end gap-3">
            <a href="{{ route('informes.promedios.masivo', ['habilitaciones' => 1]) }}" target="_blank"
               class="text-sm text-blue-700 hover:underline self-center">Ver informes de habilitaciones →</a>
            <a href="{{ route('habilitaciones.index') }}" class="text-sm text-blue-700 hover:underline self-center">Habilitaciones (H/N) →</a>
            <button type="submit" class="bg-blue-800 hover:bg-blue-700 text-white font-semibold px-5 py-2 rounded-lg text-sm transition">
                Guardar textos
            </button>
        </div>
    </form>
</div>

@endsection
