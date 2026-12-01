<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Hoja de matrícula {{ $ins->CODIGO }} — {{ $ins->nombre_completo }}</title>
@php
    $d = $ins->datos ?? [];
    $val = fn ($k) => trim((string) ($d[$k] ?? ''));
    $firmante = ['MADRE' => $val('MADRE'), 'PADRE' => $val('PADRE'), 'ACUDIENTE' => $val('ACUD')][$val('FIRMA_CONTRATO')] ?? '';
    $ccFirmante = ['MADRE' => $val('CC_MADRE'), 'PADRE' => $val('CC_PADRE'), 'ACUDIENTE' => $val('CC_ACUD')][$val('FIRMA_CONTRATO')] ?? '';
@endphp
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    @page { size: letter; margin: 1.2cm; }
    body { font-family: Arial, Helvetica, sans-serif; font-size: 11px; color: #1a1a1a; background: #fff; padding: 18px; }
    .page { max-width: 800px; margin: 0 auto; }
    .header { display: flex; align-items: center; gap: 14px; border-bottom: 2.5px solid #1e3a8a; padding-bottom: 8px; margin-bottom: 12px; }
    .header img { height: 58px; }
    .header .titulo { font-size: 17px; color: #1e3a8a; font-weight: bold; }
    .header .colegio { font-size: 12px; color: #444; letter-spacing: .5px; }
    .header .codigo { margin-left: auto; text-align: right; }
    .header .codigo b { display: block; font-size: 22px; color: #1e3a8a; font-family: monospace; }
    .header .codigo small { font-size: 9px; color: #777; text-transform: uppercase; letter-spacing: .05em; }
    .resumen { display: flex; gap: 18px; background: #eef2ff; border-radius: 4px; padding: 6px 10px; margin-bottom: 4px; font-size: 10.5px; }
    .resumen b { color: #1e3a8a; }
    h2.sec { font-size: 11px; background: #1e3a8a; color: #fff; padding: 4px 8px; margin: 12px 0 7px; border-radius: 3px; text-transform: uppercase; letter-spacing: .04em; }
    .datos { display: grid; grid-template-columns: repeat(4, 1fr); gap: 6px 14px; }
    .datos .f { min-width: 0; }
    .datos .f.w2 { grid-column: span 2; }
    .datos .f label { display: block; font-size: 8px; text-transform: uppercase; color: #888; letter-spacing: .04em; }
    .datos .f span { font-weight: 600; border-bottom: 1px solid #e5e7eb; display: block; padding-bottom: 1px; min-height: 13px; word-wrap: break-word; }
    table.t { width: 100%; border-collapse: collapse; }
    table.t th { background: #eef2ff; color: #1e3a8a; font-size: 8.5px; text-transform: uppercase; padding: 3px 6px; text-align: left; }
    table.t td { padding: 3px 6px; border-bottom: 1px solid #eef1f5; font-size: 10px; }
    .firmas { display: grid; grid-template-columns: repeat(3, 1fr); gap: 28px; margin-top: 46px; page-break-inside: avoid; }
    .firmas div { border-top: 1px solid #333; padding-top: 4px; font-size: 9.5px; text-align: center; }
    .firmas div b { display: block; font-size: 10px; }
    .nota { margin-top: 14px; font-size: 9px; color: #888; }
    .acciones { text-align: center; margin-bottom: 14px; }
    .acciones button { background: #1e3a8a; color: #fff; border: 0; padding: 8px 18px; border-radius: 6px; font-size: 13px; cursor: pointer; }
    @media print { .acciones { display: none; } body { padding: 0; } }
</style>
</head>
<body>
<div class="page">
    <div class="acciones"><button onclick="window.print()">🖨️ Imprimir</button></div>

    <div class="header">
        <img src="{{ asset('images/escudoCBI.png') }}" alt="CBI">
        <div>
            <div class="titulo">Hoja de matrícula {{ $ins->anio }}</div>
            <div class="colegio">COLEGIO BILINGÜE INTEGRAL</div>
        </div>
        <div class="codigo"><small>Código</small><b>{{ $ins->CODIGO }}</b></div>
    </div>

    <div class="resumen">
        <span>Estudiante: <b>{{ $ins->nombre_completo }}</b></span>
        <span>Grado: <b>{{ $ins->gradoTexto() }}</b></span>
        <span>{{ $ins->tipo === 'nuevo' ? 'Estudiante nuevo' : 'Estudiante antiguo' }}</span>
        @if($ins->formulario)<span>Formulario: <b>{{ $ins->formulario }}</b></span>@endif
    </div>

    @foreach(['estudiante', 'salud', 'madre', 'padre', 'acudiente'] as $clavePaso)
        @php
            $paso = $pasos[$clavePaso] ?? null;
            if (!$paso) continue;
            $marca = ['madre' => 'REG_MADRE', 'padre' => 'REG_PADRE', 'acudiente' => 'REGISTRA_ACUD'][$clavePaso] ?? null;
            $registrado = !$marca || $val($marca) === 'SÍ';
        @endphp
        @continue($clavePaso === 'acudiente' && !$registrado)
        <h2 class="sec">{{ $paso['titulo'] }}</h2>
        @if(!$registrado)
            <p>{{ $val($marca) ?: 'No registrado' }} {{ $val($clavePaso === 'madre' ? 'OBS_MADRE' : 'OBS_PADRE') }}</p>
        @else
        <div class="datos">
            @foreach($paso['campos'] as $campo => $def)
                @continue(in_array($campo, ['REG_MADRE', 'REG_PADRE', 'REGISTRA_ACUD', 'OBS_MADRE', 'OBS_PADRE']))
                <div class="f {{ ($def['ancho'] ?? 1) == 2 || ($def['tipo'] ?? '') === 'textarea' ? 'w2' : '' }}">
                    <label>{{ $def['label'] }}</label>
                    <span>{{ ($def['tipo'] ?? '') === 'date' && $val($campo) ? \Carbon\Carbon::parse($val($campo))->format('d/m/Y') : $val($campo) }}</span>
                </div>
            @endforeach
        </div>
        @endif
    @endforeach

    <h2 class="sec">Historial académico</h2>
    <table class="t">
        <tr><th>Grado</th><th>Institución</th><th>Año</th></tr>
        @foreach(config('matriculas.historial', []) as $nivel => $nombre)
            @continue($val("INS_$nivel") === '')
            <tr><td>{{ $nombre }}</td><td>{{ $val("INS_$nivel") }}</td><td>{{ $val("ANO_$nivel") }}</td></tr>
        @endforeach
    </table>

    <h2 class="sec">Documentos entregados</h2>
    <table class="t">
        <tr><th>Documento</th><th>Estado</th></tr>
        @foreach($docs as $doc)
            <tr><td>{{ $doc['nombre'] }}</td><td>{{ ['aprobado' => 'Aprobado', 'pendiente' => 'Por revisar', 'rechazado' => 'Rechazado', 'falta' => 'No entregado'][$doc['estado']] ?? $doc['estado'] }}</td></tr>
        @endforeach
    </table>

    <h2 class="sec">Responsable del contrato y del pagaré</h2>
    <div class="datos">
        <div class="f w2"><label>Nombre</label><span>{{ $firmante }}</span></div>
        <div class="f"><label>Cédula</label><span>{{ $ccFirmante }}</span></div>
        <div class="f"><label>Situación laboral</label><span>{{ $val('FIRMA_VINCULACION') }}</span></div>
    </div>

    <div class="firmas">
        <div><b>{{ $firmante ?: '________________' }}</b>C.C. {{ $ccFirmante }}<br>Responsable del contrato</div>
        <div><b>&nbsp;</b>Rectoría</div>
        <div><b>&nbsp;</b>Secretaría académica</div>
    </div>

    <p class="nota">
        Autorizada el {{ $ins->autorizado_at?->format('d/m/Y') }} por {{ $ins->autorizado_por }} ·
        Documentos en Google Drive: Documentos matrículas / Matrículas {{ $ins->anio }} / {{ $ins->CODIGO }} {{ $ins->nombre_completo }} ·
        Impreso el {{ now()->format('d/m/Y h:i a') }}
    </p>
</div>
</body>
</html>
