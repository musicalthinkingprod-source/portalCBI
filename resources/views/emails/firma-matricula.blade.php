{{-- Aviso de matrícula autorizada: la familia ya puede venir al colegio a firmar.
     Estilos en línea porque los clientes de correo ignoran las hojas de estilo. --}}
@php
    $nombre = $ins->nombreNatural();
    $url = rtrim(config('services.matriculas.url'), '/');
    // Quien firma el contrato y el pagaré (lo eligió la familia en el formulario)
    $rol = $ins->dato('FIRMA_CONTRATO');
    $persona = ['MADRE' => $ins->dato('MADRE'), 'PADRE' => $ins->dato('PADRE'), 'ACUDIENTE' => $ins->dato('ACUD')][$rol] ?? null;
    $firmante = $persona ? trim($persona) . ' (' . mb_strtolower($rol) . ')' : null;
@endphp
<!DOCTYPE html>
<html lang="es">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Matrícula {{ $ins->anio }} autorizada</title></head>
<body style="margin:0;padding:0;background:#f3f4f6;font-family:Arial,Helvetica,sans-serif;color:#111827;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f3f4f6;padding:24px 0;">
<tr><td align="center">
<table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background:#ffffff;border-radius:8px;overflow:hidden;">

    <tr><td style="padding:22px 24px 10px;border-bottom:3px solid #1e3a8a;">
        <table role="presentation" cellpadding="0" cellspacing="0"><tr>
            <td style="padding-right:12px;">
                {{-- En el correo el escudo va incrustado; en la vista previa, desde el portal --}}
                <img src="{{ isset($message) ? $message->embed(public_path('images/escudoCBI.png')) : asset('images/escudoCBI.png') }}" alt="CBI" width="52" style="display:block;border:0;">
            </td>
            <td style="font-size:15px;font-weight:bold;color:#1e3a8a;">Colegio Bilingüe Integral<br>
                <span style="font-size:13px;font-weight:normal;color:#4b5563;">Matrícula {{ $ins->anio }}</span></td>
        </tr></table>
    </td></tr>

    <tr><td style="padding:20px 24px 6px;font-size:15px;line-height:1.6;">
        <p style="margin:0 0 12px;">Estimada familia de <b>{{ $nombre }}</b>:</p>
        <p style="margin:0 0 12px;">
            La secretaría revisó la solicitud de matrícula y los documentos, y <b>la matrícula quedó autorizada</b>.
        </p>
        <p style="margin:0 0 12px;">
            Ya puede acercarse al colegio <b>{{ config('matriculas.firma.fechas') }}</b>, <b>{{ config('matriculas.firma.horario') }}</b>,
            a firmar la documentación correspondiente para culminar la matrícula.
        </p>
    </td></tr>

    <tr><td style="padding:6px 24px 16px;">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#ecfdf5;border:1px solid #6ee7b7;border-radius:8px;">
            <tr><td style="padding:14px 16px;font-size:14px;line-height:1.7;color:#065f46;">
                Código del estudiante: <b style="font-size:16px;">{{ $ins->CODIGO }}</b><br>
                Grado: <b>{{ $ins->gradoTexto() }}</b><br>
                @if($firmante)
                    Debe asistir: <b>{{ $firmante }}</b>, con su cédula original.
                @else
                    Debe asistir quien se registró como firmante del contrato y el pagaré, con su cédula original.
                @endif
            </td></tr>
        </table>
    </td></tr>

    @if($url)
    <tr><td style="padding:0 24px 18px;font-size:13px;color:#4b5563;line-height:1.6;">
        Puede consultar el estado de la matrícula en <a href="{{ $url }}" style="color:#1e3a8a;font-weight:bold;">{{ preg_replace('#^https?://#', '', $url) }}</a>.
    </td></tr>
    @endif

    <tr><td style="padding:14px 24px 20px;border-top:1px solid #e5e7eb;font-size:12px;color:#6b7280;line-height:1.5;">
        Este es un mensaje automático del Colegio Bilingüe Integral. Si tiene alguna duda, comuníquese con la secretaría del colegio.
    </td></tr>

</table>
</td></tr>
</table>
</body>
</html>
