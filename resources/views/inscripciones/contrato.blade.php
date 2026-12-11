<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Contrato de matrícula {{ $ins->CODIGO }} — {{ $ins->nombre_completo }}</title>
@php
    $d = $ins->datos ?? [];
    $val = fn ($k) => trim((string) ($d[$k] ?? ''));
    $quien = $val('FIRMA_CONTRATO');
    $firmante = ['MADRE' => $val('MADRE'), 'PADRE' => $val('PADRE'), 'ACUDIENTE' => $val('ACUD')][$quien] ?? '';
    $ccFirmante = ['MADRE' => $val('CC_MADRE'), 'PADRE' => $val('CC_PADRE'), 'ACUDIENTE' => $val('CC_ACUD')][$quien] ?? '';
    $nombreEstudiante = $ins->nombreNatural();
    $grado = mb_strtoupper($ins->gradoTexto());
    $linea = fn ($ancho = 120) => '<span class="linea" style="width:' . $ancho . 'px"></span>';
    $x = fn ($cual) => $quien === $cual ? '<b>X</b>' : '&nbsp;&nbsp;';
@endphp
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    /* Tamaño oficio, márgenes del Word original */
    @page {
        size: 8.5in 13in;
        margin: 1.5cm 3cm 2.4cm 3cm;
        /* Pie del Word original, en todas las hojas */
        @bottom-center {
            content: "Cualquier reproducción total o parcial, así como el uso no autorizado de su contenido por cualquier persona o compañía, estará en contra de los derechos reservados del autor y, de esta forma, sometido a las autoridades legales a fin de obtener la correspondiente penalización.\A Página " counter(page) " de " counter(pages) "  ·  Aprobado · Copia no controlada";
            white-space: pre-wrap; text-align: center;
            font-family: Arial, Helvetica, sans-serif; font-size: 6.5pt; color: #555;
        }
    }
    body { font-family: Arial, Helvetica, sans-serif; font-size: 10pt; line-height: 1.2; color: #000; background: #fff; }
    .page { max-width: 6.5in; margin: 0 auto; }
    .acciones { text-align: center; margin: 14px 0; }
    .acciones button { background: #1e3a8a; color: #fff; border: 0; padding: 8px 18px; border-radius: 6px; font-size: 13px; cursor: pointer; }
    @media print { .acciones { display: none; } }
    @media screen { body { background: #e5e7eb; } .page { background: #fff; padding: 1.5cm 1.2cm; margin-bottom: 30px; box-shadow: 0 1px 6px rgba(0,0,0,.15); } }

    table.enc { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
    table.enc td { border: 1px solid #000; padding: 3px 6px; text-align: center; font-weight: bold; font-size: 9.5pt; }
    table.enc td.logo { width: 18%; }
    table.enc td.logo img { height: 62px; }
    table.enc td.der { width: 22%; font-size: 8.5pt; }

    table.res { width: 100%; border-collapse: collapse; margin: 4px 0 12px; font-size: 8.5pt; }
    table.res td, table.res th { border: 1px solid #000; padding: 2px 5px; vertical-align: middle; }
    table.res th { background: #d9e2f3; text-align: left; }
    table.res .r { text-align: right; }
    table.res .t { background: #1e3a8a; color: #fff; text-align: center; font-weight: bold; }
    table.res .sub { text-align: center; font-style: italic; font-size: 7.5pt; }

    p { text-align: justify; margin-bottom: 5px; }
    h3 { text-align: center; font-size: 10pt; margin: 10px 0 6px; }
    .linea { display: inline-block; border-bottom: 1px solid #000; height: 1em; vertical-align: bottom; }
    .firmas { display: grid; grid-template-columns: 1fr 1fr; gap: 26px 40px; margin-top: 26px; page-break-inside: avoid; }
    .firma .espacio { height: 48px; }
    .firma .firma-colegio { position: relative; height: 66px; }
    .firma .firma-colegio img { position: absolute; left: 10px; bottom: -6px; height: 72px; }
    .firma .raya { border-top: 1px solid #000; padding-top: 3px; }
    .firma p { text-align: left; margin: 2px 0; }
    .firma .calidad { font-size: 8.5pt; white-space: nowrap; }
    @media print { .pie { display: none; } }
    .pie { margin-top: 26px; font-size: 7pt; color: #555; text-align: justify; border-top: 1px solid #999; padding-top: 4px; }
</style>
</head>
<body>
<div class="acciones"><button onclick="window.print()">🖨️ Imprimir contrato (tamaño oficio)</button></div>

<div class="page">
    <table class="enc">
        <tr>
            <td class="logo" rowspan="3"><img src="{{ asset('images/escudoCBI.png') }}" alt="CBI"></td>
            <td>CONTRATO</td>
            <td class="der">Código<br>CBI-A</td>
        </tr>
        <tr><td>MATRÍCULA ESCOLAR {{ $ins->anio }}</td><td class="der">Versión 01</td></tr>
        <tr><td>ÁREA ADMINISTRACIÓN</td><td class="der">Fecha aprobación</td></tr>
    </table>

    {{-- Resumen (antes era un Excel pegado en el Word) --}}
    <table class="res">
        <tr><th style="width:24%">FECHA</th><td style="width:36%">{!! $linea(150) !!}</td><th style="width:12%">GRADO</th><td>{{ $grado }}</td></tr>
        <tr><th>NOMBRE DEL ESTUDIANTE</th><td>{{ $nombreEstudiante }}</td><th>CÓD.</th><td><b>{{ $ins->CODIGO }}</b></td></tr>
        <tr><th>NOMBRE ACUDIENTE</th><td>{{ $firmante }}</td><th>DI No.</th><td>{{ $ccFirmante }}</td></tr>
        @forelse($condicionamientos as $c)
            <tr><th>{{ $loop->first ? 'CONDICIONAMIENTOS' : '' }}</th><td>{{ $c['texto'] }}</td><th>TIEMPO</th><td>{{ $c['tiempo'] ?: '—' }}</td></tr>
        @empty
            <tr><th>CONDICIONAMIENTOS</th><td colspan="3">NINGUNO</td></tr>
        @endforelse
        <tr><td colspan="4" class="t">RESUMEN GENERAL DEL CONTRATO</td></tr>
        <tr><td colspan="4" class="sub">(Datos generados por el colegio)</td></tr>
        <tr><th>CONCEPTO</th><th class="r">COSTO ANUAL</th><th class="r" colspan="2">MENSUAL</th></tr>
        @foreach($costos as $concepto => [$anual, $mensual])
            <tr>
                <td>{{ $concepto }}</td>
                <td class="r">{!! $anual === false ? '—' : ($anual === null ? $linea(90) : '$ ' . number_format($anual, 0, ',', '.')) !!}</td>
                <td class="r" colspan="2">{!! $mensual === false ? '—' : ($mensual === null ? $linea(90) : '$ ' . number_format($mensual, 0, ',', '.')) !!}</td>
            </tr>
        @endforeach
    </table>

    <p>
        Entre los suscritos a saber, <b>MARLENE DEHAQUIZ MORENO</b>, mayor de edad, vecina y residente de esta ciudad de Bogotá, D.C.,
        quien obra en nombre y representación del <b>COLEGIO BILINGÜE INTEGRAL SAS</b>, aprobado bajo las resoluciones No. 004464 de 1989
        para preescolar, No. 1240 de 1994 para primaria, licencia de funcionamiento para básica secundaria No. 2331 de 1999 y Resolución
        No. 14029 del 19 de noviembre de 2009 para educación media, todas aprobadas por la Secretaría de Educación del Distrito, en adelante
        y para todos los efectos del presente contrato EL COLEGIO, y de otra parte <b><u>{{ $firmante ?: '________________________________' }}</u></b>,
        mayores de edad, vecinos y residentes de esta ciudad de Bogotá, identificados como aparece al pie de sus firmas, obrando en nombre y
        representación del (la) estudiante <b><u>{{ $nombreEstudiante }}</u></b>, del grado <b>{{ $grado }}</b>, quien también suscribe el
        presente instrumento, y quienes para todos los efectos del mismo se denominarán LOS PADRES O ACUDIENTES, han convenido celebrar el
        presente contrato de matrícula, que se regirá en lo general por las normas del derecho privado, de conformidad con lo establecido en
        el artículo 201 de la Ley 115 de 1994, y en lo especial por las cláusulas que a continuación se expresan, previas las siguientes:
    </p>

    <h3>CONSIDERACIONES</h3>
    <p><b>PRIMERA:</b> Que los PADRES Y/O ACUDIENTES y el estudiante han manifestado su deseo de que este último reciba su educación en el
        colegio, y que el estudiante reúne las condiciones establecidas por el colegio y previstas en la Ley 115 de 1994 y sus decretos reglamentarios.</p>
    <p><b>SEGUNDA:</b> Que los padres y/o acudientes y el estudiante conocen los reglamentos del colegio contenidos en el Proyecto Educativo
        Institucional (P.E.I.), así como su Manual de Convivencia, los cuales han sido aprobados por las autoridades educativas competentes con
        arreglo al mandato de la Ley General de Educación.</p>
    <p><b>TERCERA:</b> Que tanto los padres y/o acudientes como el estudiante, al vincularse a la comunidad estudiantil del colegio, asumen para
        con el plantel el compromiso de respetar y acatar los principios que inspiran su filosofía, que es esencial para la buena marcha de las
        relaciones del educando con sus condiscípulos y maestros, así como con el personal administrativo del colegio, y que tales postulados son
        la base de las relaciones del colegio con todos los miembros de la comunidad estudiantil.</p>
    <p><b>CUARTA:</b> Que los padres y/o acudientes, así como el colegio, conocen y aceptan las responsabilidades que mutuamente asumen en
        relación con el alumno: los primeros, en los términos señalados en el artículo 7 de la Ley 115 de 1994, y el segundo, con arreglo y
        sujeción a la normativa legal vigente y a sus reglamentos aprobados por las autoridades competentes.</p>
    <p><b>QUINTA:</b> Que el presente contrato se rige por las siguientes cláusulas.</p>

    <h3>CLÁUSULAS</h3>
    <p><b>PRIMERA: Objeto.</b> El objeto del presente contrato es asegurar el derecho a la educación del estudiante, de conformidad con lo
        establecido en el artículo 67 de la Constitución Política y bajo los parámetros señalados en la Ley General de Educación, en especial
        sus artículos 95 y 201; formalizar su matrícula académica, y establecer y determinar, conforme a las reglas del derecho privado, los
        deberes y derechos que recíprocamente contraen y adquieren los padres y/o acudientes y el establecimiento educativo, siendo entendido
        que existe una responsabilidad compartida entre quienes lo suscriben a efectos de lograr una formación integral bajo la orientación del
        colegio, plasmada en el Proyecto Educativo Institucional (P.E.I.) y en el Manual de Convivencia, documentos que las partes declaran
        conocer y aceptar, y que forman, por tanto, parte integral del presente acuerdo de voluntades.</p>

    <p><b>SEGUNDA: Obligaciones esenciales de las partes.</b> Son <b><i><u>OBLIGACIONES ESENCIALES DE LOS ESTUDIANTES</u></i></b>:
        A) Asistir al colegio regularmente, dentro de los horarios fijados por el colegio, y cursar las asignaturas que hacen parte del currículo
        correspondiente al grado que cursa. B) Cumplir con todas las disposiciones académicas y disciplinarias, en atención a la filosofía y a los
        principios que orientan la actividad del colegio. C) Cumplir con los requerimientos establecidos en caso de existir CONDICIONAMIENTOS de
        cualquier índole y, en el caso del proceso de bilingüismo, CURSAR DURANTE EL TIEMPO ESTABLECIDO EL CURSO DE NIVELACIÓN DE INGLÉS dispuesto
        para ello en la institución. D) Dar cumplimiento a las normas señaladas por el colegio en materia de presentación, cuidado personal e
        higiene. E) Hacer uso racional y adecuado de los bienes e instalaciones del colegio y asumir la responsabilidad por su deterioro,
        desmejoramiento, destrucción o utilización indebida, así como obligarse a respetar los bienes que sean de propiedad de otros estudiantes y
        del personal administrativo y docente del colegio. F) Observar una conducta de respeto y tolerancia frente a los demás estudiantes y al
        personal administrativo y docente del colegio, e idéntica conducta frente a estudiantes y personal de otros planteles y/o instituciones con
        los que llegare a tener contacto en razón de su vinculación al colegio. G) Dar a conocer a las autoridades del colegio, en forma oportuna
        y respetuosa, las observaciones, quejas o reclamos que considere pertinentes, y exigir de dichas autoridades respuesta a tales solicitudes
        en los términos y bajo las condiciones del presente contrato y de las normas que lo regulan. H) Acatar y cumplir las sanciones que le sean
        impuestas de conformidad con el Manual de Convivencia y hacerse acreedor de las distinciones previstas en el mismo. I) Elegir o ser elegido,
        de conformidad con la ley y los reglamentos del colegio, ante los órganos del plantel que cuenten con la participación de los estudiantes.
        J) Dada la vocación bilingüe del colegio, los PADRES Y/O ACUDIENTES declaran conocer y aceptar que el estudiante se esforzará por integrarse
        a las actividades inherentes a esta especial característica del plantel.
        Son <b><i><u>OBLIGACIONES DE LOS PADRES Y/O ACUDIENTES</u></i></b>: A) Matricular al estudiante en las fechas que establezca el colegio.
        B) Mantener un decidido y periódico contacto con las autoridades académicas del colegio, a efectos de conocer el proceso y las dificultades
        que el estudiante pueda experimentar en su proceso formativo. C) Colaborar con las autoridades académicas del colegio para lograr un
        adecuado seguimiento de los logros, dificultades, fortalezas y debilidades del estudiante. D) Brindar al estudiante los implementos y útiles
        necesarios para que pueda cumplir debidamente con los deberes académicos y con las actividades culturales y deportivas que programe el
        colegio. E) Comprometerse y apoyar tanto al estudiante como a las autoridades académicas en el desarrollo de las actividades necesarias
        para superar los condicionamientos académicos y cumplir con los requerimientos establecidos por la institución en el proceso de
        bilingüismo. F) Cancelar oportunamente al colegio el valor de la matrícula anual y el de las pensiones mensuales, de acuerdo con las
        disposiciones que sobre la materia fije el colegio, así como el de los derechos de alimentación y transporte que se señalen, dentro de los
        cinco (5) primeros días de cada mes, en las entidades financieras que el colegio oportunamente señale.
        Son <b><i><u>OBLIGACIONES DEL COLEGIO</u></i></b>: A) Prestar cumplidamente los servicios de que trata el presente contrato, salvo en los
        eventos de fuerza mayor o caso fortuito que llegaren a suceder, o cuando, por presentarse excepcionales circunstancias que impliquen riesgos
        evidentes para el estudiantado o para el colegio, este decida suspender temporalmente sus servicios mientras tales motivos no desaparezcan.
        B) Velar por la cumplida prestación de los servicios de transporte y cafetería del estudiante, en caso de que sus padres decidan tomarlos
        para él, siendo entendido que el colegio es libre de contratar uno y otro con terceros que considere idóneos para tales fines.</p>

    <p><b>TERCERA: Derechos de las partes.</b> <b><i><u>SON DERECHOS DE LOS PADRES Y/O ACUDIENTES</u></i></b>: A) Exigir que la prestación de los
        servicios contratados se ajuste a los programas oficiales, y abstenerse de objetar las modificaciones de que los mismos puedan ser objeto de
        conformidad con las disposiciones del colegio o del Ministerio de Educación. B) Conocer oportunamente la evolución del estudiante y solicitar
        del colegio informaciones adicionales en caso de requerirlas, para mejorar aquellos aspectos de su rendimiento que demanden mayor compromiso
        de parte del estudiante y/o de sus padres o acudientes. <b><i><u>SON DERECHOS DEL COLEGIO</u></i></b>: A) Percibir los derechos económicos
        correspondientes a los costos de matrículas, pensiones y demás a que tenga derecho conforme a la ley y al presente contrato, y causar y cobrar
        intereses de mora a las tasas autorizadas por la ley en caso de presentarse incumplimiento total o parcial en la atención de los pagos
        convenidos, sin perjuicio de los demás derechos que la ley señale a su favor. B) Abstenerse de renovar el presente contrato en todos los
        eventos en que los padres y/o acudientes o el estudiante incumplan con las obligaciones que la ley y el presente contrato les imponen.</p>

    <p><b>CUARTA: Vigencia del presente contrato y condiciones para su renovación.</b> El presente contrato entrará en vigencia en el momento en
        que el padre y/o acudiente cancele el valor correspondiente a la matrícula. Su renovación está sujeta al cumplimiento de las obligaciones
        académicas del estudiante, dentro de los parámetros de evaluación previstos en la ley y acogidos por el colegio, y al cumplimiento de los
        padres y/o acudientes en relación con las obligaciones que por el presente contraen, siendo entendido que la comisión de cualquier falta
        grave de las previstas en el Manual de Convivencia del colegio faculta a este último para dar por terminado en forma inmediata el presente contrato.</p>

    <p><b>QUINTA: Matrícula, pensión y otros cobros.</b> Los PADRES Y/O ACUDIENTES se comprometen al pago de la matrícula anual, las pensiones
        mensuales y los otros pagos aquí relacionados, en los términos y oportunidades ya descritos en este contrato, autorizados al colegio por
        las autoridades educativas.</p>
    <p><b>PARÁGRAFO PRIMERO:</b> Es entendido que la matrícula se causará una vez por cada año lectivo y será pagadera de contado, en un solo pago.
        <b>El valor de la matrícula <i><u>NO ES REEMBOLSABLE</u></i> en caso de que el padre o acudiente, por decisión unilateral, decida dar por
        terminado el presente contrato.</b></p>
    <p><b>PARÁGRAFO SEGUNDO:</b> Los padres reconocerán al colegio diez (10) pensiones mensuales, una por cada mes del año lectivo, más los días
        causados del mes de enero de cada año, siendo entendido que por ningún motivo habrá lugar a su reembolso cuando el alumno deje de asistir al
        colegio. De acuerdo con el Proyecto Educativo Institucional (P.E.I.), los demás cobros en él previstos, tales como sistematización de notas,
        materiales para preescolar, servicio de internet y otros, podrán ser incrementados anualmente en las proporciones que acuerden el colegio,
        el consejo directivo escolar y la asociación de padres de familia, según lo establecido en los artículos 202 y 203 de la Ley 115 de 1994.</p>

    <p><b>SEXTA: Terminación del presente contrato.</b> Para la terminación del presente contrato se observarán las siguientes reglas: cuando la
        decisión de dar por terminado el contrato provenga del colegio, tal decisión será suscrita por el representante legal y les será comunicada
        a los padres y/o acudientes por escrito. En caso de que los padres y/o acudientes se nieguen a recibir tal comunicación o no concurran a las
        citaciones que se les hagan con tal fin, el colegio procederá a su notificación mediante el envío, por correo certificado, de la
        correspondiente comunicación a la dirección que se encuentre registrada en los archivos del colegio como dirección de los padres y/o
        acudientes o de cualquiera de los que en tal calidad suscriben el presente contrato. La decisión de dar por terminado el contrato de
        matrícula tendrá lugar por las causas previstas en la ley, en el reglamento o Manual de Convivencia del colegio, en los principios que a él
        se entienden incorporados conforme al Proyecto Educativo Institucional (P.E.I.) y en el presente instrumento.</p>

    <p><b>SÉPTIMA: Mérito ejecutivo.</b> El presente contrato presta mérito ejecutivo por sí solo, sin necesidad de requerimientos civiles o
        judiciales. Las partes acuerdan que los costos y demás gastos judiciales o extrajudiciales que se ocasionen por el incumplimiento de este
        instrumento, incluidos los intereses y los honorarios jurídicos de cobro, serán por cuenta de la parte incumplida.</p>

    <h3>AUTORIZACIÓN DE CONSULTA Y REPORTE EN CENTRALES DE RIESGO</h3>
    <p>Autorizo al COLEGIO BILINGÜE INTEGRAL SAS, o a quien represente sus derechos u ostente en el futuro la calidad de acreedor, a consultar,
        reportar, conservar, suministrar, solicitar o divulgar a las centrales de información de riesgo toda la información referente a mi
        comportamiento comercial. Lo anterior implica que el cumplimiento o incumplimiento de mis obligaciones se reflejará en las mencionadas bases
        de datos, en donde se consignan de manera completa todos los datos referentes a mi actual y pasado comportamiento frente al sector
        financiero y, en general, frente al cumplimiento de mis obligaciones.</p>

    <p>Como constancia de aceptación de las obligaciones que del mismo se derivan para cada una de las partes, se suscribe el presente contrato
        en dos (2) ejemplares de igual valor e idéntico tenor, uno para cada una de las partes, en presencia de testigos hábiles, en Bogotá, D.C.,
        a los {!! $linea(40) !!} días del mes de {!! $linea(110) !!} del año {!! $linea(55) !!}.</p>

    <div class="firmas">
        <div class="firma" style="grid-column: span 2; max-width: 50%;">
            <p>Por el Colegio Bilingüe Integral</p>
            <div class="espacio firma-colegio"><img src="{{ asset('images/firmas/marlene-dehaquiz.png') }}" alt="Firma Marlene Dehaquiz Moreno"></div>
            <div class="raya">
                <p><b>MARLENE DEHAQUIZ MORENO</b></p>
                <p>C.C. No. 52.182.015 de Bogotá</p>
            </div>
        </div>

        <div class="firma" style="grid-column: span 2;"><p><b>Por el estudiante</b></p></div>

        <div class="firma">
            <p>Firma:</p>
            <div class="espacio"></div>
            <div class="raya">
                <p>Nombre: <b>{{ $firmante }}</b></p>
                <p>DI: C.C. &nbsp; No. <b>{{ $ccFirmante }}</b></p>
                <p class="calidad">En calidad de: Padre [{!! $x('PADRE') !!}] Madre [{!! $x('MADRE') !!}] Acudiente [{!! $x('ACUDIENTE') !!}]</p>
            </div>
        </div>
        <div class="firma">
            <p>Firma:</p>
            <div class="espacio"></div>
            <div class="raya">
                <p>Nombre: {!! $linea(190) !!}</p>
                <p>DI {!! $linea(25) !!} No. {!! $linea(130) !!}</p>
                <p class="calidad">En calidad de: Padre [&nbsp;&nbsp;] Madre [&nbsp;&nbsp;] Acudiente [&nbsp;&nbsp;]</p>
            </div>
        </div>
    </div>

    <p class="pie">
        Cualquier reproducción total o parcial, así como el uso no autorizado de su contenido por cualquier persona o compañía, estará en contra de
        los derechos reservados del autor y, de esta forma, sometido a las autoridades legales a fin de obtener la correspondiente penalización.
    </p>
</div>
</body>
</html>
