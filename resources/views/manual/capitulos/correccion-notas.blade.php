<x-manual.seccion id="idea" titulo="Para qué sirve" icono="💡">
    <p>Cuando la ventana de notas ya cerró y un docente necesita cambiar una nota (un error de digitación, una nota que faltaba),
       hace una <strong>solicitud de corrección</strong>. Rectoría o administración la aprueba o la rechaza.</p>
    <x-manual.flujo :pasos="[
        ['✍️', 'El docente solicita', 'Estudiante, materia, período, nota nueva y motivo.'],
        ['🔴', 'Queda pendiente', 'Aparece un contador rojo en el menú de SuperAd.'],
        ['✅', 'Se aprueba', 'La nota cambia en el boletín y los promedios.'],
    ]" />
</x-manual.seccion>

<x-manual.seccion id="como" titulo="Paso a paso" icono="🪜">
    <x-manual.paso n="1" titulo="Solicitar (docente u orientación)"><x-manual.ruta :items="['Gestión Docente', 'Corrección de notas']" />.
        Se elige materia, curso, período y estudiante; el portal muestra la nota actual. Se escribe la nota propuesta (0 a 10) y el motivo (mínimo 10 letras).</x-manual.paso>
    <x-manual.paso n="2" titulo="Revisar (SuperAd / Admin)">En la misma pantalla aparecen todas las solicitudes, primero las pendientes.</x-manual.paso>
    <x-manual.paso n="3" titulo="Aprobar o rechazar">Aprobar aplica la nota de inmediato. Rechazar la deja como estaba.</x-manual.paso>
    <x-manual.nota tipo="info">No se puede enviar dos veces la misma solicitud pendiente. Orientación puede pedir correcciones de estudiantes con PIAR en cualquier materia.</x-manual.nota>
    <x-manual.nota tipo="efecto">Al aprobar, la nota cambia en el boletín, el informe de promedios y los cálculos de recuperaciones y habilitaciones.</x-manual.nota>
</x-manual.seccion>
