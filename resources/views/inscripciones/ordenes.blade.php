@extends('layouts.app-sidebar')

@section('header', 'Órdenes de matrícula ' . $anio)

@section('slot')

@php
    $situaciones = \App\Support\OrdenesAntiguos::SITUACIONES;
    $esAntiguos = $pestana === 'antiguos';
    $esSuperAd = optional(auth()->user())->PROFILE === 'SuperAd';
    // Encabezado que ordena: un clic ordena por esa columna, otro clic invierte
    $ordenar = function (string $campo, string $titulo) use ($orden, $desc) {
        $activo = $orden === $campo;
        $url = route('inscripciones.ordenes', array_merge(request()->query(), ['orden' => $campo, 'dir' => $activo && !$desc ? 'desc' : 'asc']));
        $flecha = $activo ? ($desc ? '↓' : '↑') : '↕';
        return '<a href="' . e($url) . '" class="inline-flex items-center gap-1 hover:text-gray-700 ' . ($activo ? 'text-blue-700' : '') . '">'
            . e($titulo) . ' <span class="' . ($activo ? '' : 'text-gray-300') . '">' . $flecha . '</span></a>';
    };
    $hayFiltros = collect(request()->only(['situacion', 'curso', 'grado', 'correo', 'buscar']))->filter()->isNotEmpty();
@endphp

@if(session('success'))
<div class="mb-5 bg-green-50 border border-green-300 text-green-800 px-4 py-3 rounded-lg text-sm font-medium">✅ {{ session('success') }}</div>
@endif
@if(session('error'))
<div class="mb-5 bg-red-50 border border-red-300 text-red-800 px-4 py-3 rounded-lg text-sm font-medium">⚠️ {{ session('error') }}</div>
@endif

<div class="bg-white rounded-xl shadow p-5 mb-4">
    <h2 class="text-base font-semibold text-gray-800 mb-1">¿A quién le falta la orden de matrícula {{ $anio }}?</h2>
    <p class="text-xs text-gray-500 max-w-3xl">
        En «Preparar orden» se revisa la situación del estudiante, se indica si aprobó, se registran los condicionamientos y se envía
        la orden por correo desde <b>{{ config('mail.from.address') }}</b>. Las que ya se enviaron se siguen en
        <a href="{{ route('inscripciones.seguimiento') }}" class="text-blue-700 hover:underline">Seguimiento</a>.
    </p>
    @unless($correoOk)
        <div class="mt-3 bg-amber-50 border border-amber-200 text-amber-800 rounded-lg px-3 py-2 text-xs">
            El envío de correos aún no está habilitado: falta autorizar el permiso de Gmail para la cuenta del colegio.
        </div>
    @endunless
</div>

{{-- Pestañas --}}
<div class="flex gap-1 border-b border-gray-200 mb-5">
    @foreach(['antiguos' => 'Antiguos', 'nuevos' => 'Nuevos admitidos'] as $k => $t)
        <a href="{{ route('inscripciones.ordenes', ['tab' => $k, 'orden' => $orden, 'dir' => $desc ? 'desc' : 'asc']) }}"
           class="px-4 py-2 text-sm font-semibold -mb-px border-b-2 transition {{ $pestana === $k ? 'border-blue-700 text-blue-800' : 'border-transparent text-gray-500 hover:text-gray-800' }}">
            {{ $t }} <span class="ml-1 text-[11px] px-1.5 rounded-full {{ $pestana === $k ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-400' }}">{{ $totales[$k] }}</span>
        </a>
    @endforeach
</div>

{{-- Contadores --}}
<div class="flex flex-wrap gap-2 mb-5">
    <a href="{{ route('inscripciones.ordenes', array_merge(request()->except('situacion'), ['tab' => $pestana])) }}"
       class="px-3 py-1.5 rounded-lg text-xs font-semibold border {{ request('situacion') ? 'bg-white border-gray-200 text-gray-600' : 'bg-gray-800 border-gray-800 text-white' }}">
        Todos <span class="ml-1 opacity-70">{{ $conteos->sum() }}</span>
    </a>
    @foreach($situaciones as $clave => [$texto, $cls])
        @if(($conteos[$clave] ?? 0) > 0)
        <a href="{{ route('inscripciones.ordenes', array_merge(request()->except('situacion'), ['tab' => $pestana, 'situacion' => $clave])) }}"
           class="px-3 py-1.5 rounded-lg text-xs font-semibold {{ $cls }} {{ request('situacion') === $clave ? 'ring-2 ring-offset-1 ring-gray-700' : '' }}">
            {{ $texto }} <span class="ml-1 opacity-70">{{ $conteos[$clave] }}</span>
        </a>
        @endif
    @endforeach
</div>

<div class="bg-white rounded-xl shadow p-5">
    <form method="GET" action="{{ route('inscripciones.ordenes') }}" class="flex flex-wrap gap-2 mb-4">
        <input type="hidden" name="tab" value="{{ $pestana }}">
        @if(request('situacion'))<input type="hidden" name="situacion" value="{{ request('situacion') }}">@endif
        <input type="hidden" name="orden" value="{{ $orden }}"><input type="hidden" name="dir" value="{{ $desc ? 'desc' : 'asc' }}">
        <input type="text" name="buscar" value="{{ request('buscar') }}" placeholder="Código o nombre…" class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm w-52">
        @if($esAntiguos)
        <select name="curso" class="border border-gray-300 rounded-lg px-2 py-1.5 text-sm" title="Curso actual">
            <option value="">Todos los cursos</option>
            @foreach($cursos as $c)<option value="{{ $c }}" @selected(request('curso') === $c)>{{ $c }}</option>@endforeach
        </select>
        @endif
        <select name="grado" class="border border-gray-300 rounded-lg px-2 py-1.5 text-sm" title="Grado de la matrícula {{ $anio }}">
            <option value="">Matrícula en: todos</option>
            @foreach($grados as $num => $nombre)<option value="{{ $num }}" @selected(request()->filled('grado') && (int) request('grado') === $num)>{{ $nombre }}</option>@endforeach
        </select>
        <select name="situacion" class="border border-gray-300 rounded-lg px-2 py-1.5 text-sm">
            <option value="">Todas las situaciones</option>
            @foreach($situaciones as $clave => [$texto])<option value="{{ $clave }}" @selected(request('situacion') === $clave)>{{ $texto }}</option>@endforeach
        </select>
        <select name="correo" class="border border-gray-300 rounded-lg px-2 py-1.5 text-sm">
            <option value="">Con y sin correo</option>
            <option value="con" @selected(request('correo') === 'con')>Con correo</option>
            <option value="sin" @selected(request('correo') === 'sin')>Sin correo</option>
        </select>
        <button class="bg-gray-800 hover:bg-gray-700 text-white px-4 py-1.5 rounded-lg text-sm font-semibold">Filtrar</button>
        @if($hayFiltros)
            <a href="{{ route('inscripciones.ordenes', ['tab' => $pestana]) }}" class="self-center text-xs text-gray-500 hover:text-red-600 hover:underline">✕ Limpiar filtros</a>
        @endif
    </form>
    <p class="text-xs text-gray-400 mb-2">Mostrando {{ $filas->count() }} de {{ $conteos->sum() }} · clic en el título de una columna para ordenar.</p>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-xs uppercase tracking-wide text-gray-400 border-b">
                    <th class="py-2 pr-3">{!! $ordenar('codigo', 'Código') !!}</th>
                    <th class="py-2 pr-3">{!! $ordenar('nombre', 'Estudiante') !!}</th>
                    @if($esAntiguos)<th class="py-2 pr-3">{!! $ordenar('curso', 'Curso ' . ($anio - 1)) !!}</th>@endif
                    <th class="py-2 pr-3">{!! $ordenar('grado', 'Matrícula en') !!}</th>
                    <th class="py-2 pr-3">Correos</th>
                    <th class="py-2 pr-3">{!! $ordenar('situacion', 'Situación') !!}</th>
                    <th class="py-2 pr-3 text-right">Orden</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($filas as $f)
                @php
                    [$txt, $cls] = $situaciones[$f['situacion']];
                    $ins = $f['inscripcion'];
                    // Antiguos: el perfil crea su inscripción si aún no existe; nuevos: directo a su ficha
                    $urlOrden = $esAntiguos ? route('inscripciones.antiguos.perfil', $f['CODIGO']) : route('inscripciones.show', [$ins, 'tab' => 'orden']);
                @endphp
                <tr class="hover:bg-gray-50 align-top">
                    <td class="py-2 pr-3 font-mono {{ $esAntiguos ? 'font-semibold text-gray-800' : 'text-gray-400 text-xs' }}">{{ $f['CODIGO'] ?? $f['etiqueta'] }}</td>
                    <td class="py-2 pr-3 font-medium text-gray-800">
                        {{ $f['nombre'] }}
                        @if($f['prueba'])<span class="ml-1 text-[10px] bg-purple-100 text-purple-700 px-1.5 py-0.5 rounded-full">prueba</span>@endif
                    </td>
                    @if($esAntiguos)<td class="py-2 pr-3">{{ $f['curso'] ?: '—' }}</td>@endif
                    <td class="py-2 pr-3">{{ $f['grado_siguiente'] !== null && $f['grado_siguiente'] <= 11 ? \App\Support\Inscripciones::gradoTexto($f['grado_siguiente']) : '—' }}</td>
                    <td class="py-2 pr-3 text-[11px] text-gray-500">{!! $f['correos'] ? implode('<br>', array_map('e', $f['correos'])) : '<span class="text-orange-600">Sin correo</span>' !!}</td>
                    <td class="py-2 pr-3">
                        <span class="text-[11px] px-2 py-0.5 rounded-full whitespace-nowrap {{ $cls }}">{{ $txt }}</span>
                        <div class="text-[11px] text-gray-500 mt-0.5">
                            @if($f['situacion'] === 'retenido') {{ implode(', ', $f['retenciones']) }}
                            @elseif($f['situacion'] === 'sin_datos') Falta: {{ implode(', ', $f['faltan']) }}
                            @elseif($f['situacion'] === 'enviada') {{ $ins->orden_enviada_at->format('d/m/Y') }} · {{ $ins->codigo_orden }}
                            @elseif($f['situacion'] === 'sin_enviar') Código {{ $ins->codigo_orden }}
                            @endif
                        </div>
                    </td>
                    <td class="py-2 pr-3 text-right whitespace-nowrap">
                        @if($f['situacion'] === 'egresa')
                            <a href="{{ $urlOrden }}" class="text-[11px] text-gray-500 hover:underline" title="Solo si no aprobó once y debe repetir">Si no aprobó…</a>
                        @elseif($f['situacion'] === 'retenido' && $esSuperAd)
                            <a href="{{ $urlOrden }}" class="text-xs font-semibold px-3 py-1.5 rounded-lg bg-red-700 hover:bg-red-600 text-white" title="Solo SuperAd: tiene retención">Preparar orden</a>
                        @elseif(in_array($f['situacion'], ['habilitado', 'sin_enviar', 'enviada']))
                            <a href="{{ $urlOrden }}"
                               class="text-xs font-semibold px-3 py-1.5 rounded-lg {{ $f['situacion'] === 'enviada' ? 'text-blue-700 hover:underline' : 'bg-blue-800 hover:bg-blue-700 text-white' }}">
                                {{ $f['situacion'] === 'enviada' ? 'Ver orden' : ($f['situacion'] === 'sin_enviar' ? 'Enviar orden' : 'Preparar orden') }}
                            </a>
                        @else
                            <span class="text-gray-300">—</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="py-8 text-center text-gray-400 text-sm">
                    {{ $esAntiguos ? 'No hay estudiantes con estos filtros.' : 'No hay aspirantes admitidos pendientes de orden.' }}
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
