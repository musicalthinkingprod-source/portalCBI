@props(['filas' => [], 'titulo' => 'Qué se puede configurar'])
{{-- Tabla: [[qué, dónde, qué cambia], …] --}}
<div class="my-6 rounded-2xl overflow-hidden border border-gray-200 shadow-sm">
    <div class="bg-gradient-to-r from-violet-700 to-blue-800 text-white px-5 py-3 font-bold text-sm">🎛️ {{ $titulo }}</div>
    <div class="divide-y divide-gray-100 bg-white">
        @foreach($filas as [$que, $donde, $efecto])
        <div class="grid md:grid-cols-3 gap-2 md:gap-4 px-5 py-3 text-sm">
            <div class="font-semibold text-gray-900">{{ $que }}</div>
            <div class="text-gray-600"><span class="md:hidden text-xs text-gray-400">Dónde: </span>{!! $donde !!}</div>
            <div class="text-violet-800"><span class="md:hidden text-xs text-gray-400">Efecto: </span>{{ $efecto }}</div>
        </div>
        @endforeach
    </div>
</div>
