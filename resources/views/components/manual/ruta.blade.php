@props(['items' => []])
{{-- Camino en el menú lateral: ['Comunicaciones', 'Observaciones finales'] --}}
<span class="inline-flex flex-wrap items-center gap-1 align-middle">
    @foreach($items as $item)
        <span class="px-2 py-0.5 rounded-md bg-blue-900 text-white text-xs font-semibold">{{ $item }}</span>
        @if(!$loop->last)<span class="text-gray-400 text-xs">›</span>@endif
    @endforeach
</span>
