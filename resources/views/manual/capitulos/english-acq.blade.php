<x-manual.seccion id="idea" titulo="Para qué sirve" icono="💡">
    <p>English Acquisition mide el uso del inglés. Su nota del período se arma con dos partes:</p>
    <div class="my-4 flex rounded-2xl overflow-hidden text-white text-center font-bold shadow">
        <div class="bg-sky-600 p-5" style="width:60%">60 %<br><span class="font-normal text-sm">Reducción por «bajadas»</span></div>
        <div class="bg-indigo-700 p-5" style="width:40%">40 %<br><span class="font-normal text-sm">Proyecto</span></div>
    </div>
    <p>Cada <strong>bajada</strong> es una vez que el docente registra que el estudiante habló en español. Se parte de 10 y cada bajada resta <strong>0.25</strong>.</p>
    <x-manual.nota tipo="info">Si el proyecto del período aún no está digitado, la nota es 100 % la reducción. El proyecto empezó a contar desde el 2.º período de 2026.</x-manual.nota>
</x-manual.seccion>

<x-manual.seccion id="como" titulo="Cómo funciona" icono="✏️">
    <x-manual.paso n="1" titulo="Registrar bajadas"><x-manual.ruta :items="['Trabajo Docente', 'English Acquisition']" />: el docente busca al estudiante y registra la bajada (el portal pide confirmación).</x-manual.paso>
    <x-manual.paso n="2" titulo="Digitar el proyecto">El docente asignado al proyecto de cada curso lo digita desde <strong>Notas</strong>, como una materia más.</x-manual.paso>
    <x-manual.paso n="3" titulo="Entregar">Al entregar, el portal calcula la nota (60 % + 40 %) con un decimal y la pasa al boletín.</x-manual.paso>
</x-manual.seccion>

<x-manual.seccion id="configurar" titulo="Qué se puede configurar" icono="🎛️">
    <x-manual.ajustes :filas="[
        ['Quién digita el proyecto en cada curso', 'Panel de Control → Docentes proyecto English ACQ', 'Ese docente ve la materia del proyecto en su menú de Notas. Para cambiar de docente en un período, se reasigna al empezar el período.'],
        ['Informe', 'Informes → Informe English ACQ', 'Resumen por estudiante y período, con el detalle de bajadas y docente.'],
    ]" />
    <x-manual.nota tipo="info">Las familias lo consultan en su portal y también en la página pública <strong>/ingles</strong>, con la cédula del acudiente y el código del estudiante.</x-manual.nota>
    <x-manual.nota tipo="ojo">English Acquisition no tiene recuperación.</x-manual.nota>
</x-manual.seccion>
