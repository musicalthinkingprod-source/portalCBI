@props(['pasos' => []])
{{-- Diagrama de flujo horizontal: [[icono, título, texto], …] --}}
<div class="my-6 flex flex-col md:flex-row md:items-stretch gap-2">
    @foreach($pasos as $i => [$icono, $titulo, $texto])
        <div class="flex-1 bg-white border-2 border-blue-100 rounded-2xl p-4 text-center shadow-sm">
            <div class="text-3xl mb-1">{{ $icono }}</div>
            <p class="font-bold text-blue-900 text-sm">{{ $titulo }}</p>
            <p class="text-xs text-gray-600 mt-1 leading-snug">{{ $texto }}</p>
        </div>
        @if(!$loop->last)
            <div class="flex items-center justify-center text-blue-300 text-2xl font-bold md:px-1 rotate-90 md:rotate-0">➜</div>
        @endif
    @endforeach
</div>
