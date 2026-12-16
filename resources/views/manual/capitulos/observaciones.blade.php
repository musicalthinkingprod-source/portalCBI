<x-manual.seccion id="idea" titulo="Para qué sirve" icono="💡">
    <p>Cada <strong>director de grupo</strong> escribe una observación por estudiante en cada período. Esa observación sale en el boletín.</p>
    <x-manual.flujo :pasos="[
        ['📅', 'Se abre O', 'Ventana de observaciones del período.'],
        ['🗒️', 'El director escribe', 'Una observación por estudiante de su curso.'],
        ['📋', 'Sale en el boletín', 'La familia la ve cuando se abre B.'],
    ]" />
</x-manual.seccion>

<x-manual.seccion id="como" titulo="Cómo se diligencia" icono="✏️">
    <x-manual.paso n="1" titulo="Entrar"><x-manual.ruta :items="['Trabajo Docente', 'Observaciones ' . \App\Support\AnioAcademico::actual()]" /></x-manual.paso>
    <x-manual.paso n="2" titulo="Elegir el período">Solo se pueden editar los períodos con la ventana O abierta.</x-manual.paso>
    <x-manual.paso n="3" titulo="Escribir y guardar">Cada estudiante del curso tiene su casilla.</x-manual.paso>
    <x-manual.nota tipo="info">
        El portal sabe quién es director de grupo por la asignación de
        <x-manual.ruta :items="['Panel de Control', 'Directores de grupo']" />. SuperAd y Admin pueden escoger cualquier curso y escribir aunque la ventana esté cerrada.
    </x-manual.nota>
</x-manual.seccion>

<x-manual.seccion id="configurar" titulo="Qué se puede configurar" icono="🎛️">
    <x-manual.ajustes :filas="[
        ['Cuándo se escriben', 'Panel de Control → Fechas → <strong>O1…O4</strong>', 'Abre o cierra la escritura para todos los directores.'],
        ['Quién es director de cada curso', 'Panel de Control → Directores de grupo', 'Cambia quién ve y escribe las observaciones de ese curso, y el nombre que sale firmando el boletín y el informe de promedios.'],
    ]" />
    <x-manual.nota tipo="tip">El avance de cada director se ve en <x-manual.ruta :items="['Informes', 'Informe de digitación']" />, al final de la página.</x-manual.nota>
</x-manual.seccion>
