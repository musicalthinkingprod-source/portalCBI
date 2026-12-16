@props(['lista' => []])
<span class="inline-flex flex-wrap gap-1 align-middle">
    @foreach($lista as $p)
        <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-xs font-semibold">{{ $p }}</span>
    @endforeach
</span>
