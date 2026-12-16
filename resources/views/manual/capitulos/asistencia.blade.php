<x-manual.seccion id="idea" titulo="Para qué sirve" icono="💡">
    <p>Tres piezas que trabajan juntas para que ninguna ausencia quede sin seguimiento:</p>
    <x-manual.flujo :pasos="[
        ['✏️', 'Registro diario', 'Secretaría marca la asistencia de cada curso.'],
        ['📞', 'Llamada', 'Secretaría llama a la familia de quien faltó sin permiso.'],
        ['📝', 'Justificación', 'La familia sube el permiso o la incapacidad; coordinación lo acepta o rechaza.'],
        ['📊', 'Informe', 'Todo cruzado en un solo informe.'],
    ]" />
</x-manual.seccion>

<x-manual.seccion id="registro" titulo="1 · Registro diario" icono="✏️">
    <p><x-manual.ruta :items="['Asistencia', 'Registrar asistencia']" /> — se elige curso y fecha (no fines de semana). Cada estudiante empieza en Presente.</p>
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 my-3 text-sm text-center">
        <div class="p-2 rounded-lg bg-green-50">✅ Presente</div>
        <div class="p-2 rounded-lg bg-red-50">❌ Ausente</div>
        <div class="p-2 rounded-lg bg-blue-50">📄 Excusa</div>
        <div class="p-2 rounded-lg bg-amber-50">🚪 Salida anticipada</div>
    </div>
</x-manual.seccion>

<x-manual.seccion id="llamadas" titulo="2 · Llamadas por inasistencia" icono="📞">
    <p><x-manual.ruta :items="['Asistencia', 'Llamadas por inasistencia']" /> muestra los ausentes del día en este orden:</p>
    <ol class="list-decimal ml-6 space-y-1">
        <li><strong>Requieren llamada</strong>: ausentes sin permiso y sin llamada.</li>
        <li>Con permiso por revisar.</li>
        <li>Con permiso aceptado.</li>
        <li>Llamadas ya registradas.</li>
    </ol>
    <x-manual.nota tipo="auto">Si la familia ya registró un permiso que cubre ese día (y no fue rechazado), el portal no pide llamada.</x-manual.nota>
</x-manual.seccion>

<x-manual.seccion id="inasistencias" titulo="3 · Justificación de inasistencias" icono="📝">
    <p>La familia registra la ausencia desde su portal, con soporte (JPG, PNG o PDF de hasta 5 MB). Los motivos son:</p>
    <div class="flex flex-wrap gap-2 my-3">
        @foreach(\App\Http\Controllers\InasistenciaController::MOTIVOS as $m)
        <span class="px-3 py-1 rounded-full bg-gray-100 text-sm">{{ $m }}</span>
        @endforeach
    </div>
    <x-manual.nota tipo="auto">
        Al día siguiente de una ausencia, el portal le avisa a la familia que tiene <strong>{{ \App\Http\Controllers\InasistenciaController::PLAZO_HABILES }} días hábiles</strong> para justificarla en línea.
        Vencido el plazo, debe gestionarlo con Coordinación ({{ \App\Http\Controllers\InasistenciaController::COORD_EMAIL }}).
    </x-manual.nota>
    <p>Coordinación revisa en <x-manual.ruta :items="['Asistencia', 'Registro de inasistencia']" />: acepta o rechaza con una observación, y puede
       ajustar las fechas si la familia se equivocó (por ejemplo, 30 días de incapacidad = 30 días corridos).</p>
    <p>Los docentes ven, solo en lectura, las inasistencias de sus cursos.</p>
</x-manual.seccion>

<x-manual.seccion id="informe" titulo="El informe unificado" icono="📊">
    <p><x-manual.ruta :items="['Informes', 'Informe de asistencia']" /> cruza en una sola tabla, para cada ausencia: el estado, si se hizo la llamada y si hay permiso (y en qué estado).
       Coordinación y SuperAd pueden autorizar permisos desde ahí mismo.</p>
    <x-manual.ajustes titulo="Otros informes" :filas="[
        ['Reporte de asistencia', 'Asistencia → Reporte de asistencia', 'Vista acumulada o semanal por curso.'],
        ['Reporte de llamadas', 'Asistencia → Reporte de llamadas', 'Histórico de llamadas realizadas.'],
    ]" />
</x-manual.seccion>
