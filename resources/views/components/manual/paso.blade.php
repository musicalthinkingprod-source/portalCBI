@props(['n', 'titulo' => null])
<div class="flex gap-4 my-4">
    <div class="shrink-0 w-9 h-9 rounded-full bg-blue-800 text-white font-bold flex items-center justify-center shadow">{{ $n }}</div>
    <div class="flex-1 pt-1">
        @if($titulo)<p class="font-semibold text-gray-900 mb-1">{{ $titulo }}</p>@endif
        <div class="text-gray-700 text-[15px] leading-relaxed space-y-2">{{ $slot }}</div>
    </div>
</div>
