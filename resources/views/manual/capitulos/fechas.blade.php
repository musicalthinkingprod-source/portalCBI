<x-manual.seccion id="idea" titulo="Para qué sirve" icono="💡">
    <p><strong>Fechas</strong> es el reloj del portal. Cada actividad del período tiene una <em>ventana</em> con fecha y hora
       de inicio y de fin. Fuera de esa ventana, la opción se ve cerrada para docentes y familias.</p>
    <x-manual.flujo :pasos="[
        ['🕘', 'Se define la ventana', 'Inicio y fin, con hora.'],
        ['🟢', 'Abierta', 'Docentes o familias pueden usar la opción.'],
        ['⚪', 'Cerrada', 'La opción se bloquea sola al pasar la hora de fin.'],
    ]" />
    <x-manual.nota tipo="info">
        SuperAd y Admin pueden entrar a notas y observaciones aunque la ventana esté cerrada, para corregir lo urgente.
    </x-manual.nota>
</x-manual.seccion>

<x-manual.seccion id="codigos" titulo="Las letras y lo que abren" icono="🔤">
    <p>Cada ventana es una letra más el número del período (1 a 4). Por ejemplo <strong>N2</strong> = notas del segundo período.</p>
    <div class="my-4 grid gap-3">
        @foreach([
            ['N', '📝', 'Ingreso de notas', 'Docentes', 'Pueden subir y cambiar notas del período (Notas y Planilla ponderada).'],
            ['O', '🗒️', 'Observaciones', 'Directores de grupo', 'Pueden escribir la observación del boletín de su curso.'],
            ['V', '⬆️', 'Subir salvavidas', 'Docentes', 'Pueden marcar a qué estudiantes les asignan salvavidas.'],
            ['S', '🏊', 'Consulta de salvavidas', 'Familias', 'Ven el salvavidas en su portal.'],
            ['D', '🗺️', 'Consulta de derroteros', 'Familias', 'Ven las recuperaciones (qué materia, cuándo y a qué hora).'],
            ['B', '📋', 'Consulta de boletines', 'Familias', 'Ven el boletín del período. Desde B1 aparecen también los promedios. B4 activa la observación final.'],
            ['R', '📌', 'Sustentación de recuperaciones', 'Docentes', 'Pueden registrar el resultado de las recuperaciones. Al cerrar R4 se arma la lista de habilitaciones.'],
            ['F', '🎓', 'Consulta de notas finales', '—', 'Reservada; hoy no abre ninguna pantalla.'],
        ] as [$l, $i, $t, $q, $d])
        <div class="flex gap-4 items-start p-4 rounded-2xl border border-gray-100 bg-gray-50">
            <span class="shrink-0 w-12 h-12 rounded-xl bg-blue-800 text-white font-mono font-bold text-xl flex items-center justify-center">{{ $l }}</span>
            <div class="flex-1">
                <p class="font-bold text-gray-900">{{ $i }} {{ $t }} <span class="ml-1 text-xs font-semibold px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800">{{ $q }}</span></p>
                <p class="text-sm text-gray-600 mt-0.5">{{ $d }}</p>
            </div>
        </div>
        @endforeach
    </div>
</x-manual.seccion>

<x-manual.seccion id="como" titulo="Cómo abrir o mover una ventana" icono="🛠️">
    <x-manual.paso n="1" titulo="Entre a Fechas"><x-manual.ruta :items="['Panel de Control', 'Fechas']" /></x-manual.paso>
    <x-manual.paso n="2" titulo="Busque el grupo y el período">Cada grupo (Ingreso de notas, Boletines…) tiene sus filas 1, 2, 3 y 4.</x-manual.paso>
    <x-manual.paso n="3" titulo="Escriba inicio y fin">Con fecha y hora. El fin debe ser igual o posterior al inicio.</x-manual.paso>
    <x-manual.paso n="4" titulo="Guarde">Con <x-manual.boton>Guardar</x-manual.boton> en esa fila. El estado cambia a
        <span class="px-2 py-0.5 rounded-full bg-green-100 text-green-700 text-xs font-semibold">● Activo</span>,
        <span class="px-2 py-0.5 rounded-full bg-yellow-100 text-yellow-700 text-xs">Pendiente</span> o
        <span class="px-2 py-0.5 rounded-full bg-gray-100 text-gray-500 text-xs">Cerrado</span>.</x-manual.paso>
    <x-manual.nota tipo="tip">Para dar unas horas más a los docentes, basta con mover la hora de fin. No hay que borrar nada.</x-manual.nota>
    <x-manual.nota tipo="ojo">
        Las letras se reutilizan cada año: N1 de 2027 reemplaza a N1 de 2026. Después del cierre de año hay que volver a poner las fechas de todo el año nuevo.
    </x-manual.nota>
</x-manual.seccion>

<x-manual.seccion id="efectos" titulo="Qué cambia cuando mueve una fecha" icono="🔁">
    <x-manual.ajustes titulo="Ventana → efecto" :filas="[
        ['N (notas)', 'Fechas → Ingreso de Notas', 'Abre o cierra la planilla de notas de ese período para todos los docentes.'],
        ['O (observaciones)', 'Fechas → Ingreso de Observaciones', 'Abre o cierra la observación del boletín para los directores de grupo.'],
        ['B (boletines)', 'Fechas → Consulta de Boletines', 'Las familias ven el boletín. Con B1 aparece «Consultar promedios». Con B4 el informe de promedios muestra la observación final.'],
        ['R (recuperaciones)', 'Fechas → Sustentación de Recuperaciones', 'Los docentes registran resultados en ese horario. Al cerrar R4 el portal arma la lista de habilitaciones.'],
        ['D / S (familias)', 'Fechas → Derroteros / Salvavidas', 'Muestran u ocultan esas opciones en el portal de padres.'],
    ]" />
    <x-manual.nota tipo="efecto" titulo="Recuperaciones (R) y el calendario">
        Antes, la fecha de sustentación se tomaba de un evento del calendario llamado «SUSTENTACIÓN DE RECUPERACIONES».
        Ahora manda la ventana R de Fechas. Si R no está configurada para el año, el portal sigue leyendo el calendario como antes.
    </x-manual.nota>
</x-manual.seccion>
