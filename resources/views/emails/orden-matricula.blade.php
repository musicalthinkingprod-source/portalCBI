{{-- Orden de matrícula virtual (formato CBI-FPSYOM001): cuerpo del correo y vista previa en el portal.
     Estilos en línea porque los clientes de correo ignoran las hojas de estilo. --}}
@php
    $nombre = $ins->nombreNatural();
    $url = rtrim(config('services.matriculas.url'), '/');
    $frase = \App\Support\OrdenesAntiguos::frasePromocion($ins) ?? '';
    // "aprobó el grado 6B y es promovido…" → el verbo va en negrilla, como en el formato
    [$verbo, $resto] = preg_match('/^(no aprobó|aprobó)(.*)$/u', $frase, $m) ? [$m[1], $m[2]] : ['', $frase];
    $compromisos = $ins->compromisos ?? [];
    $celda = 'border:1px solid #111827;padding:7px 10px;font-size:13px;';
    $enc = 'border:1px solid #111827;padding:5px;font-weight:bold;';
    // Documentos que le corresponden a este estudiante (los de quien firma van aparte, por empleado / independiente)
    $docsEstudiante = collect($ins->avance()->documentos())->reject(fn ($d) => $d['grupo'] === 'Firmante');
    $firmante = collect(config('matriculas.documentos_firmante', []));
    $docsEmpleado = $firmante->filter(fn ($d) => ($d['si']['FIRMA_VINCULACION'] ?? null) === 'EMPLEADO' || !isset($d['si']['FIRMA_VINCULACION']))->pluck('nombre');
    $docsIndependiente = $firmante->filter(fn ($d) => ($d['si']['FIRMA_VINCULACION'] ?? null) === 'INDEPENDIENTE' || !isset($d['si']['FIRMA_VINCULACION']))->pluck('nombre');
    $docCelda = 'border:1px solid #d1d5db;padding:5px 8px;font-size:12px;vertical-align:top;';
@endphp
<!DOCTYPE html>
<html lang="es">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Orden de matrícula {{ $ins->anio }}</title></head>
<body style="margin:0;padding:0;background:#f3f4f6;font-family:Arial,Helvetica,sans-serif;color:#111827;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f3f4f6;padding:24px 0;">
<tr><td align="center">
<table role="presentation" width="640" cellpadding="0" cellspacing="0" style="max-width:640px;width:100%;background:#ffffff;border-radius:8px;overflow:hidden;">

    {{-- Encabezado del formato --}}
    <tr><td style="padding:22px 22px 6px;">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
            <tr>
                <td rowspan="3" width="90" align="center" style="border:1px solid #111827;padding:6px;">
                    {{-- En el correo el escudo va incrustado (así se ve aunque el portal no sea público); en la vista previa, desde el portal --}}
                    <img src="{{ isset($message) ? $message->embed(public_path('images/escudoCBI.png')) : asset('images/escudoCBI.png') }}" alt="CBI" width="62" style="display:block;border:0;">
                </td>
                <td align="center" style="{{ $enc }}font-size:14px;">FORMATO</td>
                <td width="150" align="center" style="{{ $enc }}font-size:12px;">Código<br>CBI-FPSYOM001</td>
            </tr>
            <tr>
                <td align="center" style="{{ $enc }}font-size:14px;">ORDEN DE MATRÍCULA {{ $ins->anio }}</td>
                <td align="center" style="{{ $enc }}font-size:12px;">Versión 01</td>
            </tr>
            <tr>
                <td align="center" style="{{ $enc }}font-size:14px;">ÁREA ADMINISTRACIÓN</td>
                <td align="center" style="{{ $enc }}font-size:12px;">Fecha aprobación<br>2008-ENE-08</td>
            </tr>
        </table>
    </td></tr>

    {{-- Promoción / admisión --}}
    <tr><td style="padding:18px 22px 6px;font-size:15px;line-height:1.6;">
        @if($ins->tipo === 'antiguo')
            El alumno(a) <b>{{ $nombre }}</b> con Código Institucional <b>N.° {{ $ins->CODIGO }}</b>
            <b>{{ ucfirst($verbo) }}</b>{{ $resto }}
        @else
            El (la) aspirante <b>{{ $nombre }}</b> {{ $frase }}
        @endif
    </td></tr>

    {{-- Condicionamientos --}}
    <tr><td style="padding:12px 22px 18px;">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
            <tr><td colspan="2" align="center" style="{{ $celda }}font-weight:bold;font-size:14px;">CONDICIONAMIENTOS</td></tr>
            @forelse($compromisos as $c)
                <tr>
                    <td width="34%" style="{{ $celda }}font-weight:bold;">{{ $loop->first ? 'COMPROMISO' : '' }}</td>
                    <td style="{{ $celda }}">{{ $c['texto'] }}@if(!empty($c['tiempo']))<span style="color:#6b7280;"> · {{ $c['tiempo'] }}</span>@endif</td>
                </tr>
            @empty
                <tr><td width="34%" style="{{ $celda }}font-weight:bold;">COMPROMISO</td><td style="{{ $celda }}color:#6b7280;">NINGUNO</td></tr>
            @endforelse
            <tr><td style="{{ $celda }}font-weight:bold;">BIBLIOBANCO</td><td style="{{ $celda }}">{{ $ins->bibliobanco ?: '—' }}</td></tr>
            <tr><td style="{{ $celda }}font-weight:bold;">SALDO CARTERA</td><td style="{{ $celda }}">{{ $ins->saldo_cartera ?: '—' }}</td></tr>
        </table>
        @if($compromisos)
            <div style="font-size:12px;color:#6b7280;margin-top:6px;">Los compromisos harán parte del contrato de matrícula.</div>
        @endif
    </td></tr>

    {{-- Listado de documentos (orden oficial) --}}
    <tr><td style="padding:0 22px 18px;">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
            <tr><td colspan="2" align="center" style="{{ $docCelda }}background:#eef2ff;font-weight:bold;font-size:12.5px;">LISTADO DE DOCUMENTOS PARA LA FORMALIZACIÓN DE LA MATRÍCULA</td></tr>
            <tr><td colspan="2" align="center" style="{{ $docCelda }}font-weight:bold;">ESTUDIANTE Y PADRES</td></tr>
            @foreach($docsEstudiante->values()->chunk(2) as $par)
                <tr>
                    @foreach($par as $d)
                        <td width="50%" style="{{ $docCelda }}">{{ $d['nombre'] }}@if(!empty($d['ayuda']) && str_contains($d['ayuda'], 'años'))<span style="color:#6b7280;"> ({{ mb_strtolower(rtrim($d['ayuda'], '.')) }})</span>@endif</td>
                    @endforeach
                    @if($par->count() === 1)<td width="50%" style="{{ $docCelda }}"></td>@endif
                </tr>
            @endforeach
            <tr><td colspan="2" align="center" style="{{ $docCelda }}font-weight:bold;">DE QUIEN FIRMA EL CONTRATO (PADRE, MADRE Y/O ACUDIENTE)</td></tr>
            <tr>
                <td style="{{ $docCelda }}font-weight:bold;">EMPLEADOS</td>
                <td style="{{ $docCelda }}font-weight:bold;">INDEPENDIENTES</td>
            </tr>
            <tr>
                <td style="{{ $docCelda }}">{!! $docsEmpleado->map(fn ($n) => '• ' . e($n))->implode('<br>') !!}</td>
                <td style="{{ $docCelda }}">{!! $docsIndependiente->map(fn ($n) => '• ' . e($n))->implode('<br>') !!}</td>
            </tr>
        </table>
        <div style="font-size:12px;color:#6b7280;margin-top:6px;">Todos los documentos se cargan en la matrícula en línea (PDF o foto clara).</div>
    </td></tr>

    {{-- Matrícula en línea --}}
    <tr><td style="padding:0 22px 16px;">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#eef4fb;border:1px solid #c9dcf0;border-radius:8px;">
            <tr><td style="padding:16px 18px;font-size:14px;">
                <div style="color:#0B4F96;font-weight:bold;margin-bottom:8px;">Realice la matrícula en línea</div>
                <div style="margin-bottom:4px;">Documento del estudiante: <b>{{ $ins->documento }}</b></div>
                <div>Código de orden de matrícula:</div>
                <div style="font-family:'Courier New',monospace;font-size:28px;font-weight:bold;letter-spacing:4px;color:#D7261E;margin-top:4px;">{{ $ins->codigo_orden }}</div>
                <div style="font-size:12px;color:#6b7280;margin-top:6px;">Este código es personal: no lo comparta.</div>
            </td></tr>
        </table>
    </td></tr>

    <tr><td align="center" style="padding:4px 22px 20px;">
        <a href="{{ $url }}" style="display:inline-block;background:#0B4F96;color:#ffffff;text-decoration:none;font-weight:bold;font-size:15px;padding:13px 26px;border-radius:8px;">Ingresar a la matrícula en línea</a>
        <div style="font-size:12px;color:#6b7280;margin-top:8px;">{{ $url }}</div>
    </td></tr>

    <tr><td style="padding:0 22px 18px;font-size:14px;line-height:1.55;">
        <div style="font-weight:bold;color:#0B4F96;margin-bottom:6px;">¿Cómo es el proceso?</div>
        <ol style="margin:0;padding-left:20px;">
            <li style="margin-bottom:4px;">Ingrese con el documento del estudiante y el código de orden.</li>
            <li style="margin-bottom:4px;">Verifique y complete los datos del estudiante, salud, historial académico y familia.</li>
            <li style="margin-bottom:4px;">Cargue los documentos solicitados (PDF o foto clara desde el celular).</li>
            <li style="margin-bottom:4px;">Revise y envíe la solicitud. La secretaría revisará la información.</li>
            <li>Cuando todo esté aprobado, en la misma página le indicaremos las fechas para acercarse a firmar la matrícula.</li>
        </ol>
    </td></tr>

    <tr><td style="padding:0 22px 18px;font-size:13px;line-height:1.5;">
        <span style="color:#D7261E;font-weight:bold;">NOTA:</span>
        para la firma de la matrícula debe presentarse el padre, madre y/o acudiente legal que posee la capacidad económica para adquirir
        el compromiso financiero, con la documentación completa; de lo contrario <b>NO SE PODRÁ REALIZAR EL PROCESO DE MATRÍCULA</b>.
    </td></tr>

    <tr><td style="padding:14px 22px 22px;font-size:12px;color:#6b7280;border-top:1px solid #e5e7eb;line-height:1.5;">
        Si tiene inquietudes, comuníquese con la secretaría del colegio{{ config('matriculas.colegio.telefono') ? ' al ' . config('matriculas.colegio.telefono') : '' }}.
        Este es un mensaje automático del Colegio Bilingüe Integral.
    </td></tr>

</table>
</td></tr>
</table>
</body>
</html>
