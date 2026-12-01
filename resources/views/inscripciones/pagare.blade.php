<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Pagaré {{ $ins->CODIGO }} — {{ $ins->nombre_completo }}</title>
@php
    $d = $ins->datos ?? [];
    $val = fn ($k) => trim((string) ($d[$k] ?? ''));
    $quien = $val('FIRMA_CONTRATO');
    $deudor = ['MADRE' => $val('MADRE'), 'PADRE' => $val('PADRE'), 'ACUDIENTE' => $val('ACUD')][$quien] ?? '';
    $ccDeudor = ['MADRE' => $val('CC_MADRE'), 'PADRE' => $val('CC_PADRE'), 'ACUDIENTE' => $val('CC_ACUD')][$quien] ?? '';
    $l = fn ($ancho) => '<span class="l" style="width:' . $ancho . 'px"></span>';
@endphp
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    @page { size: 8.5in 13in; margin: 1.6cm 1.8cm; }
    body { font-family: Arial, Helvetica, sans-serif; font-size: 10pt; line-height: 1.3; color: #000; background: #fff; }
    .hoja { border: 1.5px solid #000; padding: 26px 34px 30px; height: calc(13in - 3.2cm - 2px); position: relative; page-break-after: always; }
    .hoja:last-child { page-break-after: auto; }
    .enc { display: flex; align-items: center; gap: 14px; margin-bottom: 14px; }
    .enc img { height: 74px; }
    .enc .nombre { flex: 1; text-align: center; font-family: Cambria, Georgia, 'Times New Roman', serif; font-size: 17pt; padding-right: 74px; }
    h2 { text-align: center; font-size: 10.5pt; margin: 4px 0 28px; }
    h3 { text-align: center; font-size: 10pt; margin: 18px 0 10px; }
    p { text-align: justify; margin-bottom: 10px; }
    .l { display: inline-block; border-bottom: 1px solid #000; height: 1em; vertical-align: bottom; }
    .renglon { margin-bottom: 7px; }
    .firmas { display: grid; grid-template-columns: 1fr 1fr; gap: 34px; margin-top: 18px; align-items: end; }
    .firma { display: flex; gap: 10px; align-items: flex-end; }
    .firma .txt { flex: 1; }
    .firma .esp { height: 46px; }
    .firma .raya { border-top: 1px solid #000; padding-top: 3px; font-size: 9.5pt; line-height: 1.6; min-height: 38px; }
    .firma .raya .l { height: 0.9em; }
    .huella { width: 62px; height: 78px; border: 1px solid #000; flex-shrink: 0; font-size: 6.5pt; color: #777; display: flex; align-items: flex-end; justify-content: center; padding-bottom: 2px; }
    .acciones { text-align: center; margin: 14px 0; }
    .acciones button { background: #1e3a8a; color: #fff; border: 0; padding: 8px 18px; border-radius: 6px; font-size: 13px; cursor: pointer; }
    @media print { .acciones { display: none; } }
    @media screen { body { background: #e5e7eb; } .hoja { max-width: 7.5in; margin: 0 auto 30px; background: #fff; height: auto; min-height: 11in; } }
</style>
</head>
<body>
<div class="acciones"><button onclick="window.print()">🖨️ Imprimir pagaré (tamaño oficio)</button></div>

{{-- ═══════════════ Hoja 1: carta de instrucciones ═══════════════ --}}
<div class="hoja">
    <div class="enc">
        <img src="{{ asset('images/escudoCBI.png') }}" alt="CBI">
        <div class="nombre">COLEGIO BILINGÜE INTEGRAL</div>
    </div>
    <h2>CARTA DE INSTRUCCIONES</h2>

    <p>Los abajo firmantes, por medio del presente documento, autorizamos expresa e irrevocablemente al COLEGIO BILINGÜE INTEGRAL S.A.S.,
        con NIT 901302189-8, para que, en cumplimiento de lo señalado en las disposiciones legales pertinentes, diligencie el título valor
        pagaré No. {!! $l(100) !!}, el cual dejamos en su poder debidamente firmado, para ser llenado sin previo aviso en caso de que
        surjan obligaciones a nuestro cargo o a cargo de cualquiera de los intervinientes en calidad de deudores, completándolo conforme
        a las siguientes instrucciones:</p>

    <p><b>CUANTÍA:</b> La cuantía será igual al monto de todas las sumas de dinero que por cualquier concepto le estemos debiendo al
        COLEGIO BILINGÜE INTEGRAL S.A.S. el día en que sea diligenciado, incluyendo en dicha cuantía el valor de aquellas obligaciones
        que se declaren de plazo vencido, como anteriormente se autorizó. <b>VENCIMIENTO:</b> La fecha de vencimiento será la del día en
        que el título valor sea diligenciado, la del día siguiente, o la del día en que se incumplan las obligaciones que llegáremos a
        contraer con el COLEGIO BILINGÜE INTEGRAL S.A.S. <b>INTERESES:</b> En materia de intereses, para su liquidación se autoriza
        expresamente aplicar la máxima tasa de interés moratorio permitida por las autoridades, a partir del momento del incumplimiento.
        <b>CLÁUSULA ACELERATORIA:</b> Para todos los efectos legales y para todas las obligaciones que llegáremos a contraer con el
        COLEGIO BILINGÜE INTEGRAL S.A.S., se entiende pactada la cláusula aceleratoria. <b>LUGAR DE CUMPLIMIENTO:</b> Para todos los
        efectos legales y para todas las obligaciones que llegáremos a contraer con el COLEGIO BILINGÜE INTEGRAL S.A.S., se fija como
        lugar de cumplimiento la ciudad de Bogotá, D.C.</p>

    <p>El pagaré así diligenciado será exigible inmediatamente y prestará mérito ejecutivo sin ninguna otra formalidad.</p>

    <p>Conocedores de las anteriores instrucciones, las aceptamos y dejamos suscrito el aval a favor del COLEGIO BILINGÜE INTEGRAL S.A.S.,
        aceptando desde la fecha todas las condiciones pactadas.</p>

    <p style="margin-top:24px">Atentamente,</p>
    <div class="firmas">
        <div class="firma"><div class="txt">Firma:<div class="esp"></div>
            <div class="raya">Nombre: <b>{{ $deudor }}</b><br>C.C. No. <b>{{ $ccDeudor }}</b></div></div></div>
        <div class="firma"><div class="txt">Firma:<div class="esp"></div>
            <div class="raya">Nombre: {!! $l(140) !!}<br>C.C. No. {!! $l(120) !!}</div></div></div>
    </div>
</div>

{{-- ═══════════════ Hoja 2: pagaré en blanco ═══════════════ --}}
<div class="hoja">
    <div class="enc">
        <img src="{{ asset('images/escudoCBI.png') }}" alt="CBI">
        <div class="nombre">COLEGIO BILINGÜE INTEGRAL</div>
    </div>
    <p style="text-align:right">PAGARÉ No. {!! $l(110) !!}</p>
    <p class="renglon">LUGAR Y FECHA {!! $l(200) !!}</p>

    <h3>MONTO DEL PAGARÉ</h3>
    <p class="renglon">EN LETRAS {!! $l(330) !!} ($ {!! $l(110) !!}) M/CTE.</p>
    <p class="renglon">INTERÉS DURANTE EL PLAZO: {!! $l(260) !!}</p>
    <p class="renglon">INTERÉS DE MORA: {!! $l(320) !!}</p>
    <p class="renglon">PERSONA A LA QUE DEBE HACÉRSELE EL PAGO: MARLENE DEHAQUIZ MORENO</p>
    <p class="renglon">LUGAR DONDE SE EFECTUARÁ EL PAGO: {!! $l(210) !!}</p>
    <p class="renglon">FECHA DE VENCIMIENTO DE LA OBLIGACIÓN: {!! $l(180) !!}</p>

    <h3>DEUDORES</h3>
    <p class="renglon">Nombres: <b>{{ $deudor ?: '' }}</b>{!! $deudor ? '' : $l(300) !!} &nbsp; Identificación: <b>{{ $ccDeudor }}</b>{!! $ccDeudor ? '' : $l(150) !!}</p>
    <p class="renglon">Nombres: {!! $l(300) !!} &nbsp; Identificación: {!! $l(150) !!}</p>
    <p class="renglon">Nombres: {!! $l(300) !!} &nbsp; Identificación: {!! $l(150) !!}</p>

    <p style="margin-top:12px">Declaramos: <b>PRIMERA: OBJETO.</b> Que, por virtud del presente título valor, pagaré(mos) incondicionalmente, a la orden
        de {!! $l(220) !!} o de quien represente sus derechos, en la ciudad y dirección indicadas, en las fechas de amortización por cuotas
        señaladas en la cláusula tercera de este pagaré, la suma de {!! $l(250) !!} ($ {!! $l(110) !!} M/CTE), más los intereses señalados
        en la cláusula segunda de este documento.</p>

    <p><b>SEGUNDA: INTERESES.</b> Que sobre la suma debida reconoceré(mos) intereses equivalentes al {!! $l(60) !!} por ciento ({!! $l(35) !!}%)
        sobre el saldo de capital. En caso de mora, reconoceré(mos) intereses a la tasa máxima legal autorizada.</p>

    <p><b>TERCERA: PLAZO.</b> Que pagaré(mos) el capital indicado en la cláusula primera y sus intereses mediante cuotas mensuales y sucesivas,
        cada una por la cantidad de {!! $l(220) !!} ($ {!! $l(100) !!} M/CTE). El primer pago lo efectuaré(mos) el día {!! $l(90) !!} ({!! $l(30) !!})
        del mes de {!! $l(110) !!} del año 20{!! $l(28) !!}.</p>

    <p><b>CUARTA: CLÁUSULA ACELERATORIA.</b> El tenedor podrá declarar vencidos los plazos de esta obligación o de las cuotas que constituyen el
        saldo y exigir su pago inmediato, judicial o extrajudicialmente, en los siguientes casos: a) cuando el (los) deudor(es) incumpla(n)
        cualquiera de las obligaciones derivadas del presente documento, y b) cuando el (los) deudor(es) se someta(n) a proceso concordatario,
        de recuperación de negocios o similar, o a concurso liquidatorio.</p>

    <p><b>QUINTA: IMPUESTO DE TIMBRE.</b> El impuesto de timbre de este documento correrá a cargo del (los) deudor(es).</p>

    <p>En constancia de lo anterior, se suscribe este documento el día {!! $l(100) !!} ({!! $l(30) !!}) del mes de {!! $l(120) !!} del año 20{!! $l(28) !!}.</p>

    <p style="margin-top:14px">OTORGANTES:</p>
    <div class="firmas">
        <div class="firma"><div class="txt">Firma:<div class="esp"></div>
            <div class="raya">Nombre: <b>{{ $deudor }}</b><br>C.C. No. <b>{{ $ccDeudor }}</b></div></div>
            <div class="huella">Huella</div></div>
        <div class="firma"><div class="txt">Firma:<div class="esp"></div>
            <div class="raya">Nombre: {!! $l(105) !!}<br>C.C. No. {!! $l(95) !!}</div></div>
            <div class="huella">Huella</div></div>
    </div>
</div>
</body>
</html>
