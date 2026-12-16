@props(['id', 'titulo', 'icono' => '📌'])
<section id="{{ $id }}" class="manual-seccion scroll-mt-24 mt-10 first:mt-0" data-titulo="{{ $titulo }}">
    <h2 class="text-xl font-bold text-gray-900 flex items-center gap-2 pb-2 mb-4 border-b-2 border-blue-100">
        <span class="text-2xl">{{ $icono }}</span> {{ $titulo }}
    </h2>
    <div class="text-gray-700 text-[15px] leading-relaxed space-y-3">{{ $slot }}</div>
</section>
