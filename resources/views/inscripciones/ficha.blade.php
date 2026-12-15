@extends('layouts.app-sidebar')

@section('header', $ins->etiquetaCodigo() . ' · ' . $ins->nombre_completo)

@section('slot')

@php
    $perfil  = (string) optional(auth()->user())->PROFILE;
    $esOri   = str_starts_with($perfil, 'Ori');
    $decision = $ins->entrevistas->firstWhere('rectoria_decision', '!=', null);
    $pestanas = [
        'orden'      => ['Orden de matrícula', null],
        'datos'      => ['Datos', null],
        'examen'     => ['Examen', $ins->evaluaciones->count()],
        'entrevista' => ['Entrevista', $ins->entrevistas->count()],
        'documentos' => ['Documentos', $ins->documentos->where('estado', 'pendiente')->count() ?: null],
        'contrato'   => ['Contrato', null],
        'historial'  => ['Historial', $ins->eventos->count()],
    ];
    $in = 'w-full border border-gray-300 rounded-lg px-3 py-2 text-sm disabled:bg-gray-50 disabled:text-gray-600';
@endphp

@if(session('success'))
<div class="mb-5 bg-green-50 border border-green-300 text-green-800 px-4 py-3 rounded-lg text-sm font-medium">✅ {{ session('success') }}</div>
@endif
@if(session('error'))
<div class="mb-5 bg-red-50 border border-red-300 text-red-800 px-4 py-3 rounded-lg text-sm font-medium">⚠️ {{ session('error') }}</div>
@endif
@if($errors->any())
<div class="mb-5 bg-red-50 border border-red-300 text-red-800 px-4 py-3 rounded-lg text-sm">
    <ul class="list-disc list-inside space-y-1">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
</div>
@endif

<div class="mb-4">
    @php
        [$volverUrl, $volverTxt] = match (true) {
            in_array($ins->estado, \App\Support\AvanceMatricula::ESTADOS_MATRICULA, true) => [route('inscripciones.seguimiento'), 'Seguimiento de matrículas'],
            $ins->tipo === 'antiguo'    => [route('inscripciones.ordenes'), 'Órdenes de matrícula'],
            $ins->estado === 'admitido' => [route('inscripciones.ordenes', ['tab' => 'nuevos']), 'Órdenes de matrícula'],
            default                     => [route('inscripciones.index'), 'Aspirantes'],
        };
    @endphp
    <a href="{{ $volverUrl }}" class="text-sm text-blue-700 hover:underline">← Volver a {{ $volverTxt }}</a>
</div>

{{-- ── Encabezado del expediente ───────────────────────────────────────── --}}
<div class="bg-white rounded-xl shadow p-5 mb-4">
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div class="flex items-start gap-4">
            <div class="rounded-lg px-3 py-2 text-center {{ $ins->CODIGO ? 'bg-blue-800 text-white' : 'bg-gray-100 text-gray-500' }}">
                <div class="text-[10px] uppercase tracking-wide opacity-80">{{ $ins->CODIGO ? 'Código' : 'Inscripción' }}</div>
                <div class="font-mono font-bold text-lg leading-tight">{{ $ins->etiquetaCodigo() }}</div>
            </div>
            <div>
                <h2 class="text-lg font-semibold text-gray-800">{{ $ins->nombre_completo }}</h2>
                <p class="text-xs text-gray-500 mt-0.5">
                    {{ $ins->documento ? ($ins->documento_tipo . ' ' . $ins->documento) : 'Sin documento' }}
                    · {{ $ins->fecha_nacimiento ? $ins->fecha_nacimiento->format('d/m/Y') . ' (' . $ins->fecha_nacimiento->age . ' años)' : 'Sin fecha de nacimiento' }}
                    · {{ $ins->gradoTexto() }} {{ $ins->anio }}
                    · {{ $ins->tipo === 'nuevo' ? 'Estudiante nuevo' : 'Estudiante antiguo' }}
                    @if($ins->formulario)
                        · Formulario {{ $ins->formulario }}{{ $ins->formulario_fecha ? ' (' . $ins->formulario_fecha->format('d/m/Y') . ')' : '' }}
                    @endif
                </p>
                <div class="mt-2 flex flex-wrap items-center gap-2">
                    <span class="text-xs px-2.5 py-0.5 rounded-full font-semibold {{ $ins->estadoClase() }}">{{ $ins->estadoTexto() }}</span>
                    @if($decision)
                        <span class="text-xs text-gray-500">Rectoría: <strong>{{ $decision->decisionTexto() }}</strong>
                            {{ $decision->rectoria_fecha ? '· ' . $decision->rectoria_fecha->format('d/m/Y') : '' }}</span>
                    @endif
                </div>
            </div>
        </div>

        @if($puedeEditar && $ins->estado !== 'matriculado')
        <details class="text-sm">
            <summary class="cursor-pointer select-none text-xs font-semibold {{ $ins->estado === 'desistio' ? 'text-blue-700' : 'text-gray-500 hover:text-red-600' }}">
                {{ $ins->estado === 'desistio' ? '↺ Reactivar inscripción' : 'Marcar como desistida…' }}
            </summary>
            <form method="POST" action="{{ route('inscripciones.desistir', $ins) }}" class="mt-2 flex flex-col gap-2 w-72">
                @csrf
                @if($ins->estado !== 'desistio')
                <textarea name="motivo" required maxlength="500" rows="2" placeholder="Motivo (p. ej. eligió otro colegio)"
                          class="border border-gray-300 rounded-lg px-3 py-2 text-xs"></textarea>
                @endif
                <button class="self-end text-xs font-semibold px-3 py-1.5 rounded-lg {{ $ins->estado === 'desistio' ? 'bg-blue-800 text-white' : 'bg-red-600 text-white' }}">
                    {{ $ins->estado === 'desistio' ? 'Reactivar' : 'Marcar desistida' }}
                </button>
            </form>
        </details>
        @endif
    </div>
</div>

{{-- ── Ruta del proceso ────────────────────────────────────────────────── --}}
@php
    $etapas = $avance->etapas();
    $docsRes = $avance->resumenDocumentos();
    $etapaCls = [
        'hecho'     => ['bg-green-600 text-white border-green-600', 'text-green-800'],
        'actual'    => ['bg-white text-blue-700 border-blue-600 ring-4 ring-blue-100', 'text-blue-800 font-semibold'],
        'detenido'  => ['bg-white text-red-600 border-red-400', 'text-red-700 font-semibold'],
        'pendiente' => ['bg-white text-gray-300 border-gray-200', 'text-gray-400'],
    ];
@endphp
<div class="bg-white rounded-xl shadow p-5 mb-4">
    <ol class="grid grid-cols-3 md:grid-cols-6 gap-y-4">
        @foreach($etapas as $k => $et)
        <li class="relative flex flex-col items-center text-center px-1">
            @if(!$loop->first)
            <span class="hidden md:block absolute top-4 right-1/2 w-full h-0.5 {{ in_array($et['estado'], ['hecho', 'actual']) ? 'bg-green-500' : 'bg-gray-200' }}" style="z-index:0"></span>
            @endif
            <span class="relative z-10 w-8 h-8 rounded-full border-2 flex items-center justify-center text-xs font-bold {{ $etapaCls[$et['estado']][0] }}">
                {{ $et['estado'] === 'hecho' ? '✓' : ($et['estado'] === 'detenido' ? '!' : $loop->iteration) }}
            </span>
            <span class="mt-1.5 text-xs {{ $etapaCls[$et['estado']][1] }}">{{ $et['titulo'] }}</span>
            @if($et['detalle'])<span class="text-[11px] text-gray-400">{{ $et['detalle'] }}</span>@endif
        </li>
        @endforeach
    </ol>

    <div class="mt-5 pt-4 border-t border-gray-100 flex flex-wrap items-center justify-between gap-3">
        <div class="text-sm">
            <span class="text-gray-500">Siguiente paso:</span>
            <strong class="text-gray-800">{{ $avance->siguientePaso() }}</strong>
            @if($ins->orden_at)
            <div class="text-xs text-gray-400 mt-0.5">
                Orden emitida el {{ $ins->orden_at->format('d/m/Y') }}{{ $ins->orden_por ? ' por ' . $ins->orden_por : '' }}
                · {{ $ins->familia_ingreso_at ? 'La familia ingresó por última vez el ' . $ins->familia_ingreso_at->format('d/m/Y h:i a') : 'La familia aún no ha ingresado' }}
                @if($ins->enviada_at) · Enviada el {{ $ins->enviada_at->format('d/m/Y') }} @endif
            </div>
            @endif
        </div>
        @if($ins->codigo_orden)
        @php
            $correosFamilia = collect([
                'Madre' => $ins->dato('EMAIL_MADRE'), 'Padre' => $ins->dato('EMAIL_PADRE'), 'Acudiente' => $ins->dato('EMAIL_ACUD'),
            ])->filter()->unique();
        @endphp
        <div class="w-full md:w-auto flex flex-wrap items-center gap-3 bg-gray-50 border border-gray-200 rounded-lg px-4 py-2">
            <div>
                <div class="text-[10px] uppercase tracking-wide text-gray-400">Código de orden</div>
                <div class="font-mono font-bold text-lg tracking-widest text-red-600">{{ $ins->codigo_orden }}</div>
            </div>
            <div class="text-xs {{ $ins->orden_enviada_at ? 'text-green-700' : 'text-amber-700' }} max-w-[14rem]">
                {{ $ins->orden_enviada_at ? 'Enviada el ' . $ins->orden_enviada_at->format('d/m/Y') . ' a ' . $ins->orden_enviada_a : 'Aún no se ha enviado a la familia' }}
            </div>
            <a href="{{ route('inscripciones.orden.ver', $ins) }}" target="_blank" class="text-xs font-semibold text-blue-700 hover:underline">Ver orden</a>
            @if($puedeEditar)
            <a href="{{ route('inscripciones.show', [$ins, 'tab' => 'orden']) }}" class="text-xs font-semibold text-blue-700 hover:underline">✉️ Enviar / compromisos</a>
            <form method="POST" action="{{ route('inscripciones.orden.regenerar', $ins) }}"
                  onsubmit="return confirm('¿Cambiar el código de orden? El código actual ({{ $ins->codigo_orden }}) dejará de servir y habrá que enviar la orden de nuevo.');">
                @csrf
                <button class="text-xs text-gray-500 hover:text-red-600 hover:underline">Cambiar código</button>
            </form>
            @endif
        </div>
        @endif
        @if($puedeEditar && in_array($ins->estado, ['enviada', 'en_revision']) && $docsRes['completo'] && $avance->formulario()['completo'])
            <a href="{{ route('inscripciones.show', [$ins, 'tab' => 'contrato']) }}"
               class="bg-blue-800 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2 rounded-lg">✔ Ir a autorizar matrícula</a>
        @elseif($puedeEditar && $ins->estado === 'lista_firma')
            <a href="{{ route('inscripciones.show', [$ins, 'tab' => 'contrato']) }}"
               class="bg-green-700 hover:bg-green-600 text-white text-sm font-semibold px-4 py-2 rounded-lg">✍️ Imprimir y registrar firma</a>
        @endif
        @if($puedeEditar && $ins->estado === 'admitido' && $tab !== 'orden')
            <a href="{{ route('inscripciones.show', [$ins, 'tab' => 'orden']) }}"
               class="bg-blue-800 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2 rounded-lg">📨 Preparar orden de matrícula</a>
        @endif
    </div>
</div>

{{-- ── Observaciones de secretaría ─────────────────────────────────────── --}}
<details class="bg-amber-50 border border-amber-200 rounded-xl px-5 py-3 mb-4" @if($ins->observaciones) open @endif>
    <summary class="cursor-pointer select-none text-sm font-semibold text-amber-900">📌 Observaciones de seguimiento</summary>
    @if($puedeEditar)
    <form method="POST" action="{{ route('inscripciones.observaciones', $ins) }}" class="mt-3">
        @csrf @method('PUT')
        <textarea name="observaciones" rows="3" maxlength="3000" placeholder="Citaciones, llamadas, novedades con la familia…"
                  class="w-full border border-amber-200 bg-white rounded-lg px-3 py-2 text-sm">{{ old('observaciones', $ins->observaciones) }}</textarea>
        <div class="flex justify-end mt-2">
            <button class="bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold px-4 py-1.5 rounded-lg">Guardar observaciones</button>
        </div>
    </form>
    @else
    <p class="mt-2 text-sm text-amber-900 whitespace-pre-line">{{ $ins->observaciones ?: 'Sin observaciones.' }}</p>
    @endif
</details>

{{-- ── Pestañas ────────────────────────────────────────────────────────── --}}
<div class="flex flex-wrap gap-1 border-b border-gray-200 mb-5">
    @foreach($pestanas as $k => [$texto, $n])
        <a href="{{ route('inscripciones.show', [$ins, 'tab' => $k]) }}"
           class="px-4 py-2 text-sm font-semibold -mb-px border-b-2 transition
                  {{ $tab === $k ? 'border-blue-700 text-blue-800' : 'border-transparent text-gray-500 hover:text-gray-800' }}">
            {{ $texto }}
            @if($n !== null)<span class="ml-1 text-[11px] px-1.5 rounded-full {{ $n ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-400' }}">{{ $n }}</span>@endif
        </a>
    @endforeach
</div>

{{-- ════════════════════════════ ORDEN DE MATRÍCULA ════════════════════════════ --}}
@if($tab === 'orden')
@php
    $compromisos = old('compromisos', $ins->compromisos ?: []);
    $sugeridoNotas = null;
    if (!$compromisos && $ins->compromisos === null && $ins->tipo === 'antiguo' && $ins->CODIGO) {
        $sugeridos = \App\Support\Habilitaciones::sugeridos((int) $ins->CODIGO);
        $sugeridoNotas = $sugeridos[0] ?? null;
        if ($sugeridos) $compromisos = $sugeridos;
    }
    if (!$compromisos) $compromisos = [['texto' => '', 'tiempo' => '']];
    $saldoHoy = ($ins->tipo === 'antiguo' && $ins->CODIGO) ? \App\Support\OrdenesAntiguos::saldoCartera((int) $ins->CODIGO) : null;
    $emitida = (bool) $ins->codigo_orden;
    $nivelCls = ['ok' => 'border-green-200 bg-green-50 text-green-800', 'atencion' => 'border-amber-200 bg-amber-50 text-amber-900', 'alerta' => 'border-red-200 bg-red-50 text-red-800'];
    $esAntiguo = $ins->tipo === 'antiguo';
    [$gradoHoy, $cursoHoy] = $esAntiguo ? \App\Support\OrdenesAntiguos::actual($ins) : [null, ''];
    $frase = \App\Support\OrdenesAntiguos::frasePromocion($ins);
    $pasosOrden = array_values(array_filter([
        ['Revisar la situación del estudiante', !collect($indicios)->contains(fn ($i) => $i[2] === 'alerta'), 'Abajo: lo que hay que tener en cuenta.'],
        $esAntiguo ? ['Indicar si aprobó o no aprobó el año', (bool) $ins->promocion, $ins->promocion ? ucfirst($frase) : 'Obligatorio para emitir la orden.'] : null,
        ['Registrar los condicionamientos (si los hay)', !empty($ins->compromisos), $ins->compromisos ? count($ins->compromisos) . ' registrado(s).' : 'Opcional: solo si el estudiante debe cumplir algo.'],
        ['Emitir la orden y generar el código', $emitida, $emitida ? 'Código ' . $ins->codigo_orden : ($ins->estado === 'admitido' ? 'Listo para emitir.' : 'Requiere estar admitido.')],
        ['Enviar la orden por correo a la familia', (bool) $ins->orden_enviada_at, $ins->orden_enviada_at ? 'Enviada el ' . $ins->orden_enviada_at->format('d/m/Y') : 'Pendiente.'],
    ]));
@endphp
<div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

    <div class="space-y-4">
        {{-- Qué hay que hacer --}}
        <div class="bg-white rounded-xl shadow p-5">
            <h3 class="text-sm font-semibold text-gray-800 mb-3">Qué hay que hacer</h3>
            <ol class="space-y-3">
                @foreach($pasosOrden as [$titulo, $hecho, $detalle])
                <li class="flex gap-3">
                    <span class="w-6 h-6 shrink-0 rounded-full text-xs font-bold flex items-center justify-center {{ $hecho ? 'bg-green-600 text-white' : 'bg-gray-100 text-gray-500' }}">{{ $hecho ? '✓' : $loop->iteration }}</span>
                    <div><p class="text-sm {{ $hecho ? 'text-gray-500' : 'text-gray-800 font-medium' }}">{{ $titulo }}</p><p class="text-[11px] text-gray-400">{{ $detalle }}</p></div>
                </li>
                @endforeach
            </ol>
        </div>

        {{-- Lo que hay que tener en cuenta --}}
        <div class="bg-white rounded-xl shadow p-5">
            <h3 class="text-sm font-semibold text-gray-800 mb-3">Lo que hay que tener en cuenta</h3>
            <div class="space-y-2">
                @forelse($indicios as [$titulo, $texto, $nivel])
                    <div class="border rounded-lg px-3 py-2 text-xs {{ $nivelCls[$nivel] }}">
                        <p class="font-semibold">{{ $titulo }}</p>
                        <p class="mt-0.5 whitespace-pre-line">{{ $texto }}</p>
                    </div>
                @empty
                    <p class="text-xs text-gray-400">Sin novedades.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="lg:col-span-2 space-y-4">
        {{-- Datos de la orden (formato CBI-FPSYOM001) --}}
        <form method="POST" action="{{ route('inscripciones.compromisos', $ins) }}" class="bg-white rounded-xl shadow p-5">
            @csrf
            <fieldset @disabled(!$puedeEditar)>
            @if($esAntiguo)
            <h3 class="text-sm font-semibold text-gray-800 mb-2">Resultado del año {{ $ins->anio - 1 }}</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-3">
                @foreach(['aprobo' => ['Aprobó', 'Es promovido(a) a ' . \App\Support\OrdenesAntiguos::gradoCorto($gradoHoy !== null ? min(11, $gradoHoy + 1) : null), 'has-[:checked]:border-green-500 has-[:checked]:bg-green-50'],
                          'no_aprobo' => ['No aprobó', 'Debe cursar nuevamente ' . \App\Support\OrdenesAntiguos::gradoCorto($gradoHoy), 'has-[:checked]:border-red-500 has-[:checked]:bg-red-50']] as $val => [$t, $sub, $marcado])
                <label class="flex items-start gap-3 border rounded-lg px-4 py-3 cursor-pointer hover:bg-gray-50 {{ $marcado }}">
                    <input type="radio" name="promocion" value="{{ $val }}" class="mt-1" @checked(old('promocion', $ins->promocion) === $val)>
                    <span><span class="block text-sm font-semibold text-gray-800">{{ $t }} el grado {{ $cursoHoy ?: \App\Support\OrdenesAntiguos::gradoCorto($gradoHoy) }}</span>
                          <span class="block text-xs text-gray-500">{{ $sub }}</span></span>
                </label>
                @endforeach
            </div>
            @if($frase)
                <p class="text-xs bg-gray-50 border border-gray-200 rounded-lg px-3 py-2 mb-5">
                    En la orden dirá: «El alumno(a) <b>{{ $ins->nombreNatural() }}</b> con Código Institucional N.° <b>{{ $ins->CODIGO }}</b> {{ $frase }}»
                </p>
            @endif
            @endif

            <div class="flex flex-wrap items-start justify-between gap-2 mb-1">
                <h3 class="text-sm font-semibold text-gray-800">Condicionamientos</h3>
                <span class="text-[11px] text-gray-400">Llegan en el correo de la orden; los compromisos también van al contrato.</span>
            </div>
            <p class="text-xs text-gray-500 mb-3">Compromisos: escoja uno de la lista o escriba otro, con su tiempo. Déjelo vacío si no hay.</p>
            @if($sugeridoNotas)
                <p class="text-xs bg-amber-50 border border-amber-200 text-amber-800 rounded-lg px-3 py-2 mb-3">
                    Sugerido según el reporte de habilitaciones (o, si no está en él, las notas definitivas de hoy). Revíselo y dele «Guardar datos de la orden».
                </p>
            @endif
            <datalist id="compromisos-sugeridos">
                @foreach(config('matriculas.compromisos_sugeridos', []) as $sug)<option value="{{ $sug }}">@endforeach
            </datalist>
            <div id="lista-compromisos" class="space-y-2">
                @foreach($compromisos as $i => $c)
                <div class="flex gap-2 items-start fila-compromiso">
                    <input type="text" name="compromisos[{{ $i }}][texto]" value="{{ $c['texto'] ?? '' }}" maxlength="500" placeholder="Compromiso"
                           list="compromisos-sugeridos" class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm uppercase campo-texto">
                    <input type="text" name="compromisos[{{ $i }}][tiempo]" value="{{ $c['tiempo'] ?? '' }}" maxlength="120" placeholder="Tiempo"
                           class="w-40 border border-gray-300 rounded-lg px-3 py-2 text-sm uppercase campo-tiempo">
                    <button type="button" class="quitar text-gray-400 hover:text-red-600 px-2 py-2" title="Quitar">✕</button>
                </div>
                @endforeach
            </div>
            @if($puedeEditar)
            <button type="button" id="agregar-compromiso" class="mt-2 text-xs font-semibold text-blue-700 hover:underline">＋ Agregar compromiso</button>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mt-4">
                <label class="block text-xs font-medium text-gray-500">Bibliobanco
                    <input type="text" name="bibliobanco" value="{{ old('bibliobanco', $ins->bibliobanco) }}" maxlength="150" placeholder="Ej.: PAZ Y SALVO · DEBE TEXTOS 2026"
                           class="mt-1 w-full border border-gray-300 rounded-lg px-3 py-2 text-sm uppercase">
                </label>
                <label class="block text-xs font-medium text-gray-500">Saldo cartera
                    <input type="text" name="saldo_cartera" maxlength="150" placeholder="Ej.: PAZ Y SALVO · $ 350.000"
                           value="{{ old('saldo_cartera', $ins->saldo_cartera ?? ($saldoHoy !== null ? \App\Support\OrdenesAntiguos::textoSaldo($saldoHoy) : '')) }}"
                           class="mt-1 w-full border border-gray-300 rounded-lg px-3 py-2 text-sm uppercase">
                    @if($saldoHoy !== null)
                        <span class="block mt-1 text-[11px] {{ $saldoHoy > 0 ? 'text-red-600' : 'text-green-700' }}">
                            Saldo hoy en cartera: {{ \App\Support\OrdenesAntiguos::textoSaldo($saldoHoy) }}
                        </span>
                    @endif
                </label>
            </div>

            @if($puedeEditar)
            <div class="flex justify-end mt-4">
                <button class="bg-blue-800 hover:bg-blue-700 text-white text-sm font-semibold px-5 py-2 rounded-lg">Guardar datos de la orden</button>
            </div>
            @endif
            </fieldset>
        </form>

        {{-- Orden --}}
        <div class="bg-white rounded-xl shadow p-5">
            <h3 class="text-sm font-semibold text-gray-800 mb-3">Orden de matrícula {{ $ins->anio }}</h3>
            @if(!$emitida)
                @if($puedeEditar && $ins->estado === 'admitido')
                    <p class="text-xs text-gray-500 mb-3">Al emitirla se genera el código con el que la familia entra a la matrícula en línea. Revise antes los compromisos.</p>
                    <form method="POST" action="{{ route('inscripciones.orden', $ins) }}"
                          onsubmit="return confirm('¿Emitir la orden de matrícula de {{ addslashes($ins->nombre_completo) }}?');">
                        @csrf
                        <button class="bg-blue-800 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2 rounded-lg">📨 Emitir orden de matrícula</button>
                    </form>
                @else
                    <p class="text-xs text-gray-500">La orden se emite cuando el estudiante está admitido (estado actual: {{ $ins->estadoTexto() }}).</p>
                @endif
            @else
                @php $correosFamilia = collect(['Madre' => $ins->dato('EMAIL_MADRE'), 'Padre' => $ins->dato('EMAIL_PADRE'), 'Acudiente' => $ins->dato('EMAIL_ACUD')])->filter()->unique(); @endphp
                <div class="flex flex-wrap items-center gap-6 mb-4">
                    <div>
                        <div class="text-[10px] uppercase tracking-wide text-gray-400">Código de orden</div>
                        <div class="font-mono font-bold text-2xl tracking-widest text-red-600">{{ $ins->codigo_orden }}</div>
                    </div>
                    <div class="text-xs {{ $ins->orden_enviada_at ? 'text-green-700' : 'text-amber-700' }}">
                        {{ $ins->orden_enviada_at ? 'Enviada el ' . $ins->orden_enviada_at->format('d/m/Y h:i a') . ' a ' . $ins->orden_enviada_a : 'Aún no se ha enviado a la familia.' }}
                    </div>
                    <a href="{{ route('inscripciones.orden.ver', $ins) }}" target="_blank" class="text-xs font-semibold text-blue-700 hover:underline">👁️ Ver cómo le llega</a>
                </div>
                @if($puedeEditar)
                <form method="POST" action="{{ route('inscripciones.orden.enviar', $ins) }}" class="border-t border-gray-100 pt-4"
                      onsubmit="return confirm('¿Enviar la orden de matrícula por correo?');">
                    @csrf
                    <p class="text-xs font-semibold text-gray-700 mb-2">Enviar a:</p>
                    <div class="flex flex-wrap gap-x-5 gap-y-1 text-xs mb-2">
                        @forelse($correosFamilia as $quien => $correo)
                            <label class="flex items-center gap-2"><input type="checkbox" name="correos[]" value="{{ $correo }}" checked> {{ $quien }}: {{ $correo }}</label>
                        @empty
                            <span class="text-amber-700">La familia no tiene correos registrados: escriba uno.</span>
                        @endforelse
                    </div>
                    <div class="flex flex-wrap gap-2 items-center">
                        <input type="email" name="otro" placeholder="Otro correo (opcional)" class="border border-gray-300 rounded-lg px-3 py-1.5 text-xs w-64">
                        <button class="bg-blue-800 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2 rounded-lg">✉️ {{ $ins->orden_enviada_at ? 'Reenviar orden' : 'Enviar orden' }}</button>
                    </div>
                </form>
                @endif
            @endif
        </div>
    </div>
</div>

<script>
(function () {
    const lista = document.getElementById('lista-compromisos');
    const agregar = document.getElementById('agregar-compromiso');
    if (!lista || !agregar) return;
    const renumerar = () => lista.querySelectorAll('.fila-compromiso').forEach((f, i) => {
        f.querySelector('.campo-texto').name = `compromisos[${i}][texto]`;
        f.querySelector('.campo-tiempo').name = `compromisos[${i}][tiempo]`;
    });
    agregar.addEventListener('click', () => {
        const nueva = lista.querySelector('.fila-compromiso').cloneNode(true);
        nueva.querySelectorAll('input').forEach(i => i.value = '');
        lista.appendChild(nueva); renumerar(); nueva.querySelector('.campo-texto').focus();
    });
    lista.addEventListener('click', e => {
        if (!e.target.classList.contains('quitar')) return;
        const filas = lista.querySelectorAll('.fila-compromiso');
        const fila = e.target.closest('.fila-compromiso');
        if (filas.length > 1) fila.remove(); else fila.querySelectorAll('input').forEach(i => i.value = '');
        renumerar();
    });
})();
</script>
@endif

{{-- ════════════════════════════ DATOS ════════════════════════════ --}}
@if($tab === 'datos')
<form method="POST" action="{{ route('inscripciones.datos', $ins) }}" id="form-datos">
    @csrf @method('PUT')
    <fieldset @disabled(!$puedeEditar)>

    <div class="bg-blue-50 border border-blue-200 text-blue-900 rounded-xl px-4 py-3 mb-5 text-xs">
        Estos son los mismos datos que la familia verá prellenados en la página de matrículas, y los que pasarán
        a la hoja oficial del estudiante cuando firme. Aquí nada es obligatorio: registre lo que ya sepa y la familia completa el resto.
        @if($ins->dato('OBS_ADMISION'))
            <div class="mt-2 text-amber-800">📌 {{ $ins->dato('OBS_ADMISION') }}</div>
        @endif
    </div>

    <div class="bg-white rounded-xl shadow p-5 mb-5">
        <h3 class="text-sm font-semibold text-gray-800 mb-4">Matrícula</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Grado al que se matricula</label>
                <select name="grado" class="{{ $in }}">
                    <option value="">—</option>
                    @foreach($grados as $num => $nombre)
                        <option value="{{ $num }}" @selected(old('grado', $ins->grado) !== null && (int) old('grado', $ins->grado) === $num)>{{ $nombre }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    @php $avPasos = $avance->pasos(); @endphp
    @foreach($orden as $clavePaso)
        @php $paso = $pasos[$clavePaso] ?? null; $ap = $avPasos[$clavePaso] ?? null; @endphp
        @continue(!$paso)
        <div class="bg-white rounded-xl shadow p-5 mb-5">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h3 class="text-sm font-semibold text-gray-800">{{ $paso['titulo'] }}</h3>
                @if($ap)
                    @if($ap['completo'])
                        <span class="text-[11px] px-2 py-0.5 rounded-full bg-green-100 text-green-700">✓ Completo</span>
                    @else
                        <span class="text-[11px] px-2 py-0.5 rounded-full bg-amber-100 text-amber-700" title="{{ implode(' · ', $ap['faltan']) }}">
                            Faltan {{ count($ap['faltan']) }}: {{ \Illuminate\Support\Str::limit(implode(', ', $ap['faltan']), 70) }}
                        </span>
                    @endif
                @endif
            </div>
            @if(!empty($paso['ayuda']))<p class="text-xs text-gray-400 mb-4">{{ $paso['ayuda'] }}</p>@endif

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($paso['campos'] as $campo => $def)
                @php
                    $tipo  = $def['tipo'] ?? 'text';
                    $valor = old("datos.$campo", $ins->datos[$campo] ?? '');
                    $ancho = ($def['ancho'] ?? 1) == 2 ? 'md:col-span-2' : '';
                    if ($tipo === 'textarea') $ancho = 'md:col-span-2';
                @endphp
                <div class="{{ $ancho }}" @if(!empty($def['mostrar_si'])) data-mostrar-si='@json($def['mostrar_si'])' @endif>
                    <label class="block text-xs font-medium text-gray-500 mb-1">{{ $def['label'] }}</label>
                    @if($tipo === 'select')
                        <select name="datos[{{ $campo }}]" data-campo="{{ $campo }}" class="{{ $in }}">
                            <option value="">—</option>
                            @foreach($catalogos[$def['opciones']] ?? [] as $op)
                                <option value="{{ $op }}" @selected($valor === $op)>{{ $op }}</option>
                            @endforeach
                        </select>
                    @elseif($tipo === 'textarea')
                        <textarea name="datos[{{ $campo }}]" rows="2" maxlength="{{ $def['max'] ?? 500 }}" class="{{ $in }}">{{ $valor }}</textarea>
                    @else
                        <input type="{{ ['date' => 'date', 'email' => 'email', 'tel' => 'tel'][$tipo] ?? 'text' }}"
                               name="datos[{{ $campo }}]" value="{{ $valor }}"
                               @if(!empty($def['max'])) maxlength="{{ $def['max'] }}" @endif
                               @if($tipo === 'digits') inputmode="numeric" pattern="\d*" @endif
                               class="{{ $in }} {{ in_array($tipo, ['email', 'date']) ? '' : 'uppercase' }}">
                    @endif
                    @if(!empty($def['ayuda']))<p class="text-[11px] text-gray-400 mt-1">{{ $def['ayuda'] }}</p>@endif
                </div>
            @endforeach
            </div>
        </div>
    @endforeach

    @if($puedeEditar)
    <div class="sticky bottom-0 bg-white/90 backdrop-blur border-t border-gray-200 py-3 flex justify-end">
        <button class="bg-blue-800 hover:bg-blue-700 text-white text-sm font-semibold px-6 py-2 rounded-lg">Guardar datos</button>
    </div>
    @endif
    </fieldset>
</form>

<script>
// Muestra u oculta los campos que dependen de otra respuesta (mismo criterio del subdominio).
(function () {
    const form = document.getElementById('form-datos');
    const valor = c => (form.querySelector(`[data-campo="${c}"]`) || {}).value || '';
    function aplicar() {
        form.querySelectorAll('[data-mostrar-si]').forEach(el => {
            const cond = JSON.parse(el.dataset.mostrarSi);
            const ok = Object.entries(cond).some(([c, v]) => (Array.isArray(v) ? v : [v]).includes(valor(c)));
            el.style.display = ok ? '' : 'none';
        });
    }
    form.addEventListener('change', aplicar);
    aplicar();
})();
</script>
@endif

{{-- ════════════════════════════ EXAMEN ════════════════════════════ --}}
@if($tab === 'examen')
<div class="bg-white rounded-xl shadow p-5">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
        <h3 class="text-sm font-semibold text-gray-800">Examen de admisión</h3>
        @if($puedeEditar)
            @if(\App\Support\Inscripciones::gradoAAdmision($ins->grado))
                <a href="{{ route('admision.create', ['inscripcion' => $ins->id]) }}"
                   class="bg-blue-800 hover:bg-blue-700 text-white text-xs font-semibold px-4 py-2 rounded-lg">＋ Aplicar examen de {{ $ins->gradoTexto() }}</a>
            @else
                <span class="text-xs text-amber-700">Defina el grado en la pestaña Datos para aplicar el examen.</span>
            @endif
        @endif
    </div>

    @forelse($ins->evaluaciones as $ev)
        <div class="flex flex-wrap items-center justify-between gap-3 border border-gray-100 rounded-lg px-4 py-3 mb-2">
            <div>
                <div class="text-sm font-medium text-gray-800">{{ $ev->grado_nombre }}
                    <span class="text-xs text-gray-400">· {{ optional($ev->fecha_examen)->format('d/m/Y') ?? $ev->created_at->format('d/m/Y') }}</span></div>
                <div class="text-xs text-gray-500">{{ $ev->aspirante_nombre }} · evaluó {{ $ev->evaluado_por ?: '—' }}</div>
            </div>
            <div class="flex items-center gap-4">
                @if($ev->porcentaje !== null)
                    <span class="text-lg font-bold {{ $ev->porcentaje >= 60 ? 'text-green-700' : 'text-red-600' }}">{{ rtrim(rtrim(number_format($ev->porcentaje, 1), '0'), '.') }}%</span>
                @else
                    <span class="text-xs text-gray-500">Cualitativo</span>
                @endif
                <a href="{{ route('admision.show', $ev) }}" class="text-blue-700 hover:underline text-xs font-semibold">Ver</a>
                <a href="{{ route('admision.imprimir', $ev) }}" target="_blank" class="text-gray-600 hover:underline text-xs font-semibold">Imprimir</a>
            </div>
        </div>
    @empty
        <p class="text-sm text-gray-400 py-4">Aún no ha presentado examen.</p>
    @endforelse

    @if($puedeEditar && $examenesLibres->isNotEmpty())
    <form method="POST" action="{{ route('inscripciones.vincular', $ins) }}" class="mt-5 pt-4 border-t border-gray-100 flex flex-wrap items-end gap-2">
        @csrf
        <div class="flex-1 min-w-64">
            <label class="block text-xs font-medium text-gray-500 mb-1">¿El examen ya se registró por aparte? Vincúlelo:</label>
            <select name="evaluacion_id" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                <option value="">— Exámenes sin inscripción —</option>
                @foreach($examenesLibres as $x)
                    <option value="{{ $x->id }}">{{ $x->aspirante_nombre }} — {{ $x->grado_nombre }}{{ $x->aspirante_documento ? ' · ' . $x->aspirante_documento : '' }} ({{ $x->created_at->format('d/m/Y') }})</option>
                @endforeach
            </select>
        </div>
        <button class="bg-gray-800 hover:bg-gray-700 text-white text-xs font-semibold px-4 py-2 rounded-lg">Vincular</button>
    </form>
    @endif
</div>
@endif

{{-- ════════════════════════════ ENTREVISTA ════════════════════════════ --}}
@if($tab === 'entrevista')
<div class="bg-white rounded-xl shadow p-5">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
        <h3 class="text-sm font-semibold text-gray-800">Entrevista de admisión y decisión de rectoría</h3>
        @if(($puedeEditar || $esOri) && $ins->entrevistas->isEmpty())
            <a href="{{ route('admision.entrevistas.create', ['inscripcion' => $ins->id]) }}"
               class="bg-blue-800 hover:bg-blue-700 text-white text-xs font-semibold px-4 py-2 rounded-lg">＋ Nueva entrevista</a>
        @endif
    </div>

    @forelse($ins->entrevistas as $en)
        <div class="border border-gray-100 rounded-lg px-4 py-3 mb-2">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <div class="text-sm font-medium text-gray-800">
                        Entrevista del {{ optional($en->fecha_entrevista)->format('d/m/Y') ?? $en->created_at->format('d/m/Y') }}
                        @if($en->estado === 'borrador')<span class="ml-1 text-[10px] bg-gray-100 text-gray-500 px-1.5 py-0.5 rounded-full">borrador</span>@endif
                    </div>
                    <div class="text-xs text-gray-500">Orientador: {{ $en->orientador ?: '—' }} · Concepto: {{ $en->viabilidadTexto() }}</div>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('admision.entrevistas.balance', $en) }}" target="_blank" class="text-green-700 hover:underline text-xs font-semibold">Balance</a>
                    <a href="{{ route('admision.entrevistas.show', $en) }}" class="text-blue-700 hover:underline text-xs font-semibold">Ver</a>
                    <a href="{{ route('admision.entrevistas.edit', $en) }}" class="text-gray-600 hover:underline text-xs font-semibold">Editar</a>
                </div>
            </div>
            <div class="mt-3 text-xs rounded-lg px-3 py-2 {{ $en->rectoria_decision ? 'bg-gray-50 text-gray-700' : 'bg-amber-50 text-amber-800' }}">
                @if($en->rectoria_decision)
                    <strong>Rectoría:</strong> {{ $en->decisionTexto() }}
                    {{ $en->rectoria_fecha ? '· ' . $en->rectoria_fecha->format('d/m/Y') : '' }}
                    {{ $en->rectoria_por ? '· ' . $en->rectoria_por : '' }}
                    @if($en->rectoria_observaciones)<div class="mt-1 text-gray-500">{{ $en->rectoria_observaciones }}</div>@endif
                @else
                    Pendiente la decisión de rectoría (se registra desde el balance).
                @endif
            </div>
        </div>
    @empty
        <p class="text-sm text-gray-400 py-4">Aún no tiene entrevista.</p>
    @endforelse

    @if($puedeEditar && $entrevistasLibres->isNotEmpty())
    <form method="POST" action="{{ route('inscripciones.vincular', $ins) }}" class="mt-5 pt-4 border-t border-gray-100 flex flex-wrap items-end gap-2">
        @csrf
        <div class="flex-1 min-w-64">
            <label class="block text-xs font-medium text-gray-500 mb-1">¿La entrevista ya se registró por aparte? Vincúlela:</label>
            <select name="entrevista_id" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                <option value="">— Entrevistas sin inscripción —</option>
                @foreach($entrevistasLibres as $x)
                    <option value="{{ $x->id }}">{{ $x->aspirante_nombre }} — {{ $x->grado_nombre ?: 'sin grado' }}{{ $x->aspirante_documento ? ' · ' . $x->aspirante_documento : '' }} ({{ $x->created_at->format('d/m/Y') }})</option>
                @endforeach
            </select>
        </div>
        <button class="bg-gray-800 hover:bg-gray-700 text-white text-xs font-semibold px-4 py-2 rounded-lg">Vincular</button>
    </form>
    @endif
</div>
@endif

{{-- ════════════════════ DOCUMENTOS / CONTRATO (siguiente fase) ════════════════════ --}}
@if($tab === 'documentos')
@php
    $docs = $avance->documentos();
    $firma = $avance->pasos()['firma'];
    $estDoc = [
        'falta'     => ['Sin subir', 'bg-gray-100 text-gray-500'],
        'pendiente' => ['Por revisar', 'bg-orange-100 text-orange-700'],
        'aprobado'  => ['Aprobado', 'bg-green-100 text-green-700'],
        'rechazado' => ['Rechazado', 'bg-red-100 text-red-700'],
    ];
@endphp
<div class="bg-white rounded-xl shadow p-5">
    <div class="flex flex-wrap items-start justify-between gap-3 mb-4">
        <div>
            <h3 class="text-sm font-semibold text-gray-800">Documentos de la matrícula</h3>
            <p class="text-xs text-gray-500 mt-0.5">
                Según {{ $ins->tipo === 'nuevo' ? 'estudiante nuevo' : 'estudiante antiguo' }}, grado {{ $ins->gradoTexto() }}{{ $ins->fecha_nacimiento ? ', ' . $ins->fecha_nacimiento->age . ' años' : '' }}
                y los padres registrados. La familia los sube a Google Drive desde la página de matrículas.
            </p>
        </div>
        <div class="text-right text-xs">
            <div class="text-2xl font-bold {{ $docsRes['completo'] ? 'text-green-700' : 'text-gray-800' }}">{{ $docsRes['aprobado'] }}/{{ $docsRes['requeridos'] }}</div>
            <div class="text-gray-400">obligatorios aprobados</div>
        </div>
    </div>

    <div class="mb-4 text-xs rounded-lg px-3 py-2 {{ $firma['completo'] ? 'bg-gray-50 text-gray-700' : 'bg-amber-50 text-amber-800' }}">
        <strong>Firma el contrato y el pagaré:</strong>
        @if($firma['completo'])
            {{ $ins->dato('FIRMA_CONTRATO') }} · {{ $ins->dato('FIRMA_VINCULACION') }}
        @else
            la familia aún no lo ha definido (de eso dependen los documentos económicos que se le piden).
        @endif
    </div>

    @if(!in_array($ins->estado, \App\Support\AvanceMatricula::ESTADOS_MATRICULA, true))
        <p class="mb-4 text-xs text-blue-800 bg-blue-50 rounded-lg px-3 py-2">
            La familia podrá subir documentos cuando se emita la orden de matrícula. Esta es la lista que se le pedirá.
        </p>
    @endif

    @foreach(collect($docs)->groupBy('grupo', true) as $grupo => $lista)
        <h4 class="text-xs font-semibold uppercase tracking-wide text-gray-400 mt-4 mb-2">{{ $grupo }}</h4>
        <div class="divide-y divide-gray-100 border border-gray-100 rounded-lg">
        @foreach($lista as $clave => $d)
            @php [$txt, $cls] = $estDoc[$d['estado']]; $doc = $d['documento']; @endphp
            <div class="px-4 py-3 flex flex-wrap items-center justify-between gap-3">
                <div class="min-w-0">
                    <div class="text-sm text-gray-800">{{ $d['nombre'] }} @unless($d['req'])<span class="text-[11px] text-gray-400">(opcional)</span>@endunless</div>
                    @if($d['ayuda'])<div class="text-[11px] text-gray-400">{{ $d['ayuda'] }}</div>@endif
                    @if($doc)
                        <div class="text-[11px] text-gray-500 mt-0.5">
                            {{ $doc->nombre_archivo }}
                            @if($doc->drive_file_id && $puedeEditar)· <a href="{{ route('inscripciones.documentos.ver', [$ins, $doc]) }}" target="_blank" class="text-blue-700 hover:underline font-semibold">Ver</a>@endif
                            · subido {{ $doc->updated_at->format('d/m/Y') }}
                            @if($doc->revisado_por)· revisó {{ $doc->revisado_por }}@endif
                        </div>
                        @if($doc->estado === 'rechazado' && $doc->motivo_rechazo)
                            <div class="text-[11px] text-red-600 mt-0.5">Motivo: {{ $doc->motivo_rechazo }}</div>
                        @endif
                    @endif
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-[11px] px-2 py-0.5 rounded-full {{ $cls }}">{{ $txt }}</span>
                    @if($puedeEditar)
                        <details class="relative">
                            <summary class="cursor-pointer select-none text-xs font-semibold text-gray-600 hover:underline list-none">{{ $doc ? 'Reemplazar' : 'Subir' }}</summary>
                            <form method="POST" action="{{ route('inscripciones.documentos.subir', $ins) }}" enctype="multipart/form-data"
                                  class="absolute right-0 mt-1 z-20 bg-white border border-gray-200 shadow-lg rounded-lg p-3 w-72 flex flex-col gap-2">
                                @csrf <input type="hidden" name="clave" value="{{ $clave }}">
                                <input type="file" name="archivo" required accept="{{ implode(',', array_map(fn ($f) => '.' . $f, $d['formatos'])) }}" class="text-xs">
                                <p class="text-[11px] text-gray-400">{{ strtoupper(implode(', ', $d['formatos'])) }}, máx. {{ config('matriculas.max_mb_documento', 5) }} MB. Queda aprobado (lo subió secretaría).</p>
                                <button class="self-end bg-blue-800 text-white text-xs font-semibold px-3 py-1 rounded-lg">Subir a Drive</button>
                            </form>
                        </details>
                    @endif
                    @if($puedeEditar && $doc && $doc->estado !== 'aprobado')
                        <form method="POST" action="{{ route('inscripciones.documentos.revisar', [$ins, $doc]) }}">
                            @csrf <input type="hidden" name="estado" value="aprobado">
                            <button class="text-xs font-semibold text-green-700 hover:underline">Aprobar</button>
                        </form>
                    @endif
                    @if($puedeEditar && $doc && $doc->estado !== 'rechazado')
                        <details class="relative">
                            <summary class="cursor-pointer select-none text-xs font-semibold text-red-600 hover:underline list-none">Rechazar</summary>
                            <form method="POST" action="{{ route('inscripciones.documentos.revisar', [$ins, $doc]) }}"
                                  class="absolute right-0 mt-1 z-20 bg-white border border-gray-200 shadow-lg rounded-lg p-3 w-72 flex flex-col gap-2">
                                @csrf <input type="hidden" name="estado" value="rechazado">
                                <textarea name="motivo" required maxlength="500" rows="2" placeholder="Motivo (la familia lo verá)"
                                          class="border border-gray-300 rounded-lg px-2 py-1.5 text-xs"></textarea>
                                <button class="self-end bg-red-600 text-white text-xs font-semibold px-3 py-1 rounded-lg">Rechazar</button>
                            </form>
                        </details>
                    @endif
                </div>
            </div>
        @endforeach
        </div>
    @endforeach
</div>
@endif

@if($tab === 'contrato')
@php
    $form = $avance->formulario();
    $listo = $form['completo'] && $docsRes['completo'];
    [$cursos, $sedes] = $cursoSede;
@endphp
<div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

    {{-- Paso 1: autorizar --}}
    <div class="bg-white rounded-xl shadow p-5">
        <div class="flex items-center gap-2 mb-2">
            <span class="w-6 h-6 rounded-full text-xs font-bold flex items-center justify-center {{ $ins->autorizado_at ? 'bg-green-600 text-white' : 'bg-blue-100 text-blue-800' }}">{{ $ins->autorizado_at ? '✓' : '1' }}</span>
            <h3 class="text-sm font-semibold text-gray-800">Autorizar matrícula</h3>
        </div>
        {{-- Se mira la autorización y no el código: los antiguos ya traen su código desde el principio --}}
        @if($ins->autorizado_at)
            <p class="text-sm text-gray-700">Código asignado</p>
            <p class="text-3xl font-bold font-mono text-blue-800">{{ $ins->CODIGO }}</p>
            <p class="text-xs text-gray-400 mt-1">Autorizó {{ $ins->autorizado_por }} · {{ $ins->autorizado_at?->format('d/m/Y h:i a') }}</p>
            @php $avisoFirma = $ins->eventos->where('accion', 'firma_correo')->sortByDesc('id')->first(); @endphp
            <p class="text-xs mt-2 {{ $avisoFirma ? 'text-green-700' : 'text-amber-700' }}">
                {{ $avisoFirma ? '✉️ Se avisó por correo que puede venir a firmar · ' . $avisoFirma->created_at->format('d/m/Y h:i a') : '⚠️ Aún no se le ha avisado por correo a la familia.' }}
            </p>
            @if($puedeEditar && $ins->estado === 'lista_firma')
                <form method="POST" action="{{ route('inscripciones.aviso-firma', $ins) }}" class="mt-1">
                    @csrf
                    <button class="text-xs font-semibold text-blue-700 hover:underline">{{ $avisoFirma ? 'Reenviar aviso de firma' : 'Enviar aviso de firma' }}</button>
                </form>
            @endif
        @else
            <ul class="text-xs space-y-1 mb-4">
                <li class="{{ in_array($ins->estado, ['enviada', 'en_revision']) ? 'text-green-700' : 'text-gray-500' }}">{{ in_array($ins->estado, ['enviada', 'en_revision']) ? '✓' : '○' }} La familia envió la solicitud</li>
                <li class="{{ $form['completo'] ? 'text-green-700' : 'text-gray-500' }}">{{ $form['completo'] ? '✓' : '○' }} Formulario completo ({{ $form['porcentaje'] }}%)</li>
                <li class="{{ $docsRes['completo'] ? 'text-green-700' : 'text-gray-500' }}">{{ $docsRes['completo'] ? '✓' : '○' }} Documentos aprobados ({{ $docsRes['aprobado'] }}/{{ $docsRes['requeridos'] }})</li>
            </ul>
            @if($puedeEditar && $listo && in_array($ins->estado, ['enviada', 'en_revision']))
                <form method="POST" action="{{ route('inscripciones.autorizar', $ins) }}"
                      onsubmit="return confirm('¿Autorizar la matrícula de {{ addslashes($ins->nombre_completo) }}? {{ $ins->CODIGO ? 'Conserva su código ' . $ins->CODIGO . '.' : 'Se le asignará el siguiente código del año ' . $ins->anio . '.' }}');">
                    @csrf
                    <button class="w-full bg-blue-800 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2 rounded-lg">✔ {{ $ins->CODIGO ? 'Autorizar matrícula' : 'Autorizar y asignar código' }}</button>
                </form>
            @else
                <p class="text-xs text-gray-400">Se habilita cuando la familia envíe y todo esté aprobado.</p>
            @endif
        @endif
    </div>

    {{-- Paso 2: imprimir --}}
    <div class="bg-white rounded-xl shadow p-5">
        <div class="flex items-center gap-2 mb-2">
            <span class="w-6 h-6 rounded-full text-xs font-bold flex items-center justify-center {{ $ins->autorizado_at ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-400' }}">2</span>
            <h3 class="text-sm font-semibold text-gray-800">Documentos para firmar</h3>
        </div>
        <p class="text-xs text-gray-500 mb-4">Se imprimen antes de que llegue la familia. La fecha y las firmas se llenan a mano ese día.</p>
        @if($ins->autorizado_at)
            <a href="{{ route('inscripciones.contrato', $ins) }}" target="_blank"
               class="block text-center bg-gray-800 hover:bg-gray-700 text-white text-sm font-semibold px-4 py-2 rounded-lg mb-2">🖨️ Contrato de matrícula</a>
            <a href="{{ route('inscripciones.ficha', $ins) }}" target="_blank"
               class="block text-center bg-gray-800 hover:bg-gray-700 text-white text-sm font-semibold px-4 py-2 rounded-lg mb-2">🖨️ Ficha de matrícula</a>
            <a href="{{ route('inscripciones.hoja', $ins) }}" target="_blank"
               class="block text-center bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-semibold px-4 py-2 rounded-lg">🖨️ Resumen de la solicitud</a>
            <a href="{{ route('inscripciones.pagare', $ins) }}" target="_blank"
               class="block text-center bg-gray-800 hover:bg-gray-700 text-white text-sm font-semibold px-4 py-2 rounded-lg mt-2">🖨️ Pagaré y carta de instrucciones</a>
        @else
            <p class="text-xs text-gray-400">Disponible al autorizar.</p>
        @endif
    </div>

    {{-- Paso 3: firma --}}
    <div class="bg-white rounded-xl shadow p-5">
        <div class="flex items-center gap-2 mb-2">
            <span class="w-6 h-6 rounded-full text-xs font-bold flex items-center justify-center {{ $ins->estado === 'matriculado' ? 'bg-green-600 text-white' : ($ins->estado === 'lista_firma' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-400') }}">{{ $ins->estado === 'matriculado' ? '✓' : '3' }}</span>
            <h3 class="text-sm font-semibold text-gray-800">Formalizar firma</h3>
        </div>
        @if($ins->estado === 'matriculado')
            <p class="text-sm text-green-700 font-semibold">Matriculado</p>
            <p class="text-xs text-gray-500">Firmó el {{ $ins->firmado_at?->format('d/m/Y') }} · curso {{ $ins->dato('CURSO') }} · sede {{ $ins->dato('SEDE') }} · registró {{ $ins->firmado_por }}</p>
        @elseif($ins->estado === 'lista_firma' && $puedeEditar)
            <form method="POST" action="{{ route('inscripciones.firmar', $ins) }}" class="space-y-2"
                  onsubmit="return confirm('¿Confirmar que la familia firmó la matrícula?');">
                @csrf
                <label class="block text-xs text-gray-500">Fecha de la firma
                    <input type="date" name="fecha_firma" value="{{ now()->toDateString() }}" max="{{ now()->toDateString() }}" required class="mt-0.5 w-full border border-gray-300 rounded-lg px-2 py-1.5 text-sm">
                </label>
                <div class="grid grid-cols-2 gap-2">
                    <label class="block text-xs text-gray-500">Curso
                        <select name="CURSO" required class="mt-0.5 w-full border border-gray-300 rounded-lg px-2 py-1.5 text-sm">
                            @foreach($cursos as $c)<option value="{{ $c }}">{{ $c }}</option>@endforeach
                        </select>
                    </label>
                    <label class="block text-xs text-gray-500">Sede
                        <select name="SEDE" required class="mt-0.5 w-full border border-gray-300 rounded-lg px-2 py-1.5 text-sm">
                            @foreach($sedes as $sd)<option value="{{ $sd }}">{{ $sd }}</option>@endforeach
                        </select>
                    </label>
                </div>
                <button class="w-full bg-green-700 hover:bg-green-600 text-white text-sm font-semibold px-4 py-2 rounded-lg">✍️ La familia firmó</button>
            </form>
        @else
            <p class="text-xs text-gray-400">Disponible cuando la matrícula esté autorizada.</p>
        @endif
    </div>
</div>

{{-- Cómo quedará en las tablas oficiales --}}
<div class="bg-white rounded-xl shadow p-5 mt-4">
    <h3 class="text-sm font-semibold text-gray-800">Así quedará en la hoja oficial del estudiante</h3>
    <p class="text-xs text-gray-500 mb-3">
        Vista previa de lo que se copiará a ESTUDIANTES, INFO_PADRES e INFO_ACADEM. <strong>Todavía no se copia</strong>:
        falta definir en qué momento pasan los estudiantes de {{ $ins->anio }} a los listados, para que no aparezcan en los de {{ $ins->anio - 1 }}.
    </p>
    @if($oficial['avisos'])
        <div class="mb-3 bg-amber-50 border border-amber-200 text-amber-800 rounded-lg px-3 py-2 text-xs">
            <strong>Revisar antes de copiar:</strong>
            <ul class="list-disc list-inside mt-1">@foreach($oficial['avisos'] as $a)<li>{{ $a }}</li>@endforeach</ul>
        </div>
    @endif
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        @foreach($oficial['filas'] as $tabla => $fila)
        <div>
            <h4 class="text-xs font-semibold uppercase tracking-wide text-gray-400 mb-1">{{ $tabla }}</h4>
            <table class="w-full text-xs">
                @foreach($fila as $col => $valor)
                    @continue($valor === null || $valor === '')
                    <tr class="border-b border-gray-50"><td class="py-0.5 pr-2 text-gray-400 font-mono">{{ $col }}</td><td class="py-0.5 text-gray-800">{{ $valor }}</td></tr>
                @endforeach
            </table>
        </div>
        @endforeach
    </div>
</div>
@endif

{{-- ════════════════════════════ HISTORIAL ════════════════════════════ --}}
@if($tab === 'historial')
<div class="bg-white rounded-xl shadow p-5">
    <h3 class="text-sm font-semibold text-gray-800 mb-4">Historial del expediente</h3>
    <ol class="relative border-l border-gray-200 ml-2">
        @forelse($ins->eventos as $evt)
        <li class="mb-4 ml-4">
            <span class="absolute -left-1.5 mt-1.5 w-3 h-3 rounded-full bg-blue-600 border-2 border-white"></span>
            <div class="text-xs text-gray-400">{{ $evt->created_at?->format('d/m/Y h:i a') }} · {{ $evt->usuario ?: '—' }}</div>
            <div class="text-sm text-gray-800">
                {{ $evt->observacion ?: $evt->accion }}
                @if($evt->estado_anterior && $evt->estado_anterior !== $evt->estado_nuevo)
                    <span class="text-xs text-gray-500">({{ \App\Support\Inscripciones::estadoTexto($evt->estado_anterior) }} → {{ \App\Support\Inscripciones::estadoTexto($evt->estado_nuevo) }})</span>
                @endif
            </div>
        </li>
        @empty
        <li class="ml-4 text-sm text-gray-400">Sin movimientos.</li>
        @endforelse
    </ol>
</div>
@endif

@endsection
