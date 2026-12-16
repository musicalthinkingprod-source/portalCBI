{{-- Línea de tiempo de novedades: $lista = [[fecha, capítulo, título, texto], …] --}}
<ol class="relative border-l-2 border-blue-100 ml-3 space-y-6">
    @foreach($lista as [$fecha, $slug, $titulo, $texto])
    @php $cap = \App\Support\Manual::capitulo($slug); @endphp
    <li class="ml-6">
        <span class="absolute -left-[9px] w-4 h-4 rounded-full bg-blue-600 ring-4 ring-blue-100"></span>
        <p class="text-xs font-semibold text-blue-600 uppercase tracking-wide">
            {{ \Carbon\Carbon::parse($fecha)->locale('es')->isoFormat('D MMM YYYY') }}
            @if($cap) · <a href="{{ route('manual.capitulo', $slug) }}" class="hover:underline">{{ $cap['icono'] }} {{ $cap['titulo'] }}</a>@endif
        </p>
        <p class="font-semibold text-gray-900 mt-0.5">{{ $titulo }}</p>
        <p class="text-sm text-gray-600">{{ $texto }}</p>
    </li>
    @endforeach
</ol>
