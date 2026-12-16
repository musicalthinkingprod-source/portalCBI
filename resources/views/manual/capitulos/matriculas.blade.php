<x-manual.seccion id="idea" titulo="Para qué sirve" icono="💡">
    <p>La matrícula del año siguiente se hace casi toda en línea: la familia diligencia datos y sube documentos en el subdominio de matrículas,
       secretaría revisa, y al colegio solo se viene a <strong>firmar</strong>.</p>
    <x-manual.flujo :pasos="[
        ['📨', 'Orden', 'Se envía por correo con un código.'],
        ['🧾', 'Formulario', 'La familia diligencia datos.'],
        ['📎', 'Documentos', 'Secretaría aprueba o rechaza.'],
        ['🔓', 'Autorizada', 'Se asigna código y se generan documentos.'],
        ['✍️', 'Firmada', 'Contrato, pagaré y ficha.'],
    ]" />
</x-manual.seccion>

<x-manual.seccion id="orden" titulo="1 · La orden de matrícula" icono="📨">
    <p><x-manual.ruta :items="['Matrículas', 'Órdenes de matrícula']" /> tiene dos pestañas: <strong>Antiguos</strong> y <strong>Nuevos admitidos</strong>.</p>
    <x-manual.paso n="1" titulo="Preparar">En la ficha del estudiante, pestaña «Orden de matrícula»: promoción (aprobó / no aprobó), compromisos, bibliobanco y saldo de cartera.</x-manual.paso>
    <x-manual.paso n="2" titulo="Enviar">El correo lleva el código de ingreso y el listado de documentos. Con su documento y ese código la familia entra al subdominio.</x-manual.paso>
    <x-manual.nota tipo="auto" titulo="Compromisos que se llenan solos">
        Si el estudiante está en <a href="{{ route('manual.capitulo', 'habilitaciones') }}" class="underline font-semibold">Habilitaciones</a> con alguna N:
        «PROMOVIDO CON COMPROMISO ACADÉMICO EN …». Si no está, se sugiere a partir de las notas. Los compromisos escritos a mano se conservan.
        El saldo de cartera se calcula solo (facturado menos pagado).
    </x-manual.nota>
    <x-manual.nota tipo="ojo">Un estudiante con retención no se puede enviar (SuperAd sí puede, y queda en el historial). La retención de cartera solo frena si de verdad hay saldo.</x-manual.nota>
</x-manual.seccion>

<x-manual.seccion id="seguimiento" titulo="2 · El seguimiento por etapas" icono="📋">
    <p><x-manual.ruta :items="['Matrículas', 'Seguimiento']" /> agrupa a cada familia según lo que falta:</p>
    <div class="grid sm:grid-cols-2 gap-2 my-4">
        @foreach(\App\Support\AvanceMatricula::ETAPAS_SEGUIMIENTO as $k => [$label, $cls, $texto])
        <div class="p-3 rounded-xl border border-gray-100 flex gap-3 items-start">
            <span class="shrink-0 px-2 py-0.5 rounded-full text-xs font-semibold {{ $cls }}">{{ $label }}</span>
            <span class="text-sm text-gray-600">{{ $texto }}</span>
        </div>
        @endforeach
    </div>
</x-manual.seccion>

<x-manual.seccion id="documentos" titulo="3 · Documentos" icono="📎">
    <p>En la ficha, pestaña «Documentos», secretaría aprueba o rechaza cada documento con su motivo.</p>
    <x-manual.nota tipo="efecto">
        <x-manual.boton>✉️ Notificar a la familia</x-manual.boton> envía un solo correo con todos los documentos rechazados y el motivo. También se puede enviar en bloque desde Seguimiento.
    </x-manual.nota>
    <x-manual.nota tipo="auto">Si la familia no corrige, el portal le recuerda cada 3 días (de lunes a viernes, máximo 3 veces), solo si ya se envió un primer aviso.</x-manual.nota>
    <x-manual.nota tipo="ojo">Los correos son reales: llegan a la familia. Para revisar cómo se ve el aviso, use la vista previa.</x-manual.nota>
</x-manual.seccion>

<x-manual.seccion id="firma" titulo="4 · Autorizar y firmar" icono="✍️">
    <x-manual.paso n="1" titulo="Autorizar">Con el formulario completo y los documentos aprobados, <x-manual.boton>✔ Autorizar y asignar código</x-manual.boton> asigna el código del estudiante y deja la matrícula «lista para firma». La familia recibe un correo.</x-manual.paso>
    <x-manual.paso n="2" titulo="Imprimir">Contrato (con los costos de tesorería y la firma de la rectora), pagaré, ficha de matrícula y resumen.</x-manual.paso>
    <x-manual.paso n="3" titulo="Registrar la firma">Fecha, curso y sede → queda <strong>Matriculado</strong>.</x-manual.paso>
    <x-manual.nota tipo="efecto">
        Al firmar, los datos pasan a la ficha del estudiante y de la familia. Los nuevos quedan como «MATRICULADO {{ \App\Support\AnioAcademico::siguiente() }}»: ya entran al portal de padres,
        pero no salen en los listados del año en curso hasta el <a href="{{ route('manual.capitulo', 'anio-academico') }}" class="underline font-semibold">cierre de año</a>.
    </x-manual.nota>
</x-manual.seccion>
