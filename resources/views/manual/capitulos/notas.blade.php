<x-manual.seccion id="idea" titulo="Para qué sirve" icono="💡">
    <p>Aquí los docentes registran las <strong>notas de cada período</strong>. Hay dos formas de hacerlo:</p>
    <div class="grid sm:grid-cols-2 gap-4 my-4">
        <div class="p-5 rounded-2xl bg-blue-50 border border-blue-100">
            <p class="text-2xl">📋</p>
            <p class="font-bold text-gray-900">Notas (directa)</p>
            <p class="text-sm text-gray-600">El docente escribe la nota final de cada estudiante y guarda.</p>
        </div>
        <div class="p-5 rounded-2xl bg-violet-50 border border-violet-100">
            <p class="text-2xl">🧪</p>
            <p class="font-bold text-gray-900">Planilla ponderada</p>
            <p class="text-sm text-gray-600">El docente registra cada actividad y el portal calcula la nota final al <em>entregar</em>.</p>
        </div>
    </div>
    <x-manual.flujo :pasos="[
        ['📅', 'Se abre N', 'La ventana de notas del período (Fechas).'],
        ['✏️', 'El docente califica', 'Solo las materias y cursos que tiene asignados.'],
        ['💾', 'Nota guardada', 'Queda en el boletín y en el informe de promedios.'],
        ['🔒', 'Se cierra N', 'Ya no se puede cambiar; se pide corrección.'],
    ]" />
</x-manual.seccion>

<x-manual.seccion id="escala" titulo="La escala de valoración" icono="📏">
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 my-3 text-center text-sm">
        <div class="p-3 rounded-xl bg-blue-100 text-blue-800 font-semibold">Superior<br>9.1 – 10.0</div>
        <div class="p-3 rounded-xl bg-green-100 text-green-800 font-semibold">Alto<br>8.1 – 9.0</div>
        <div class="p-3 rounded-xl bg-yellow-100 text-yellow-800 font-semibold">Básico<br>7.0 – 8.0</div>
        <div class="p-3 rounded-xl bg-red-100 text-red-800 font-semibold">Bajo<br>1.0 – 6.9</div>
    </div>
    <p>Una materia se pierde con <strong>menos de 7.0</strong>. Cuando una nota viene de una recuperación aparece con una <sup class="text-blue-600 font-bold">R</sup> pequeña.</p>
</x-manual.seccion>

<x-manual.seccion id="ponderada" titulo="La planilla ponderada" icono="🧪">
    <p>El docente crea columnas (actividades) en tres categorías. Cada categoría pesa distinto:</p>
    <div class="my-4 space-y-2">
        @foreach([['Procedimental', 70, 'bg-blue-600'], ['Cognitivo', 20, 'bg-purple-600'], ['Actitudinal', 10, 'bg-green-600']] as [$cat, $peso, $color])
        <div class="flex items-center gap-3">
            <span class="w-32 text-sm font-semibold text-gray-700">{{ $cat }}</span>
            <div class="flex-1 bg-gray-100 rounded-full h-6 overflow-hidden">
                <div class="{{ $color }} h-6 rounded-full text-white text-xs font-bold flex items-center justify-end pr-3" style="width: {{ $peso }}%">{{ $peso }} %</div>
            </div>
        </div>
        @endforeach
    </div>
    <p>Dentro de cada categoría, cada actividad puede tener su propio peso. Al presionar <x-manual.boton>Entregar</x-manual.boton> el portal calcula la nota final con un decimal y la pasa a las notas del período.</p>
    <x-manual.nota tipo="ojo">
        Para entregar no puede quedar ninguna casilla vacía. Si falta alguna, el portal dice qué actividad y qué estudiante.
    </x-manual.nota>
    <x-manual.nota tipo="info">
        Si una categoría no tiene actividades, el portal reparte su peso entre las que sí tienen.
    </x-manual.nota>
</x-manual.seccion>

<x-manual.seccion id="quien" titulo="Quién califica qué" icono="🧩">
    <p>Cada docente solo ve las materias y cursos que tiene en la <a href="{{ route('manual.capitulo', 'organizacion-academica') }}" class="text-blue-700 font-semibold hover:underline">asignación académica</a>.
       Algunas materias no se califican por curso sino por grupo:</p>
    <ul class="list-disc ml-6 space-y-1">
        <li><strong>Artes o Música</strong> desde 7.°: grupos como <em>7A-1</em> y <em>7A-2</em>.</li>
        <li><strong>Proyecto</strong>: grupos transversales <em>GP1, GP2…</em> que mezclan cursos.</li>
    </ul>
    <x-manual.nota tipo="info">La nota es del <strong>estudiante</strong>, no del curso: aunque se califique en un grupo especial, aparece en el boletín de cada estudiante.</x-manual.nota>
</x-manual.seccion>

<x-manual.seccion id="informes" titulo="Informes para hacer seguimiento" icono="📊">
    <x-manual.ajustes titulo="Dónde ver cómo va la digitación" :filas="[
        ['Informe de digitación', 'Informes → Informe de digitación', 'Por docente, materia y curso: cuántas notas lleva en cada período frente a cuántos estudiantes tiene. Incluye el diligenciamiento de observaciones por director.'],
        ['Informe de planilla', 'Informes → Informe de planilla', 'Día por día y ciclo por ciclo, cuántas actividades registra cada docente en la planilla ponderada (P / C / A). Muestra aparte lo registrado fuera de días académicos.'],
        ['Informe general de notas', 'Informes → Informe general de notas', 'Consulta general de las notas del año.'],
    ]" />
</x-manual.seccion>

<x-manual.seccion id="configurar" titulo="Qué se puede configurar" icono="🎛️">
    <x-manual.ajustes :filas="[
        ['Cuándo se pueden subir notas', 'Panel de Control → Fechas → <strong>N1…N4</strong>', 'Abre o cierra la planilla para todos los docentes.'],
        ['Qué materias califica cada docente', 'Panel de Control → Asignaciones', 'Cambia lo que aparece en su lista de materias y cursos.'],
        ['Cambiar una nota ya cerrada', 'Gestión Docente → Corrección de notas', 'El docente pide el cambio y rectoría/administración lo aprueba.'],
    ]" />
    <x-manual.nota tipo="tip">SuperAd y Admin pueden abrir la planilla de cualquier docente y guardar aunque la ventana esté cerrada.</x-manual.nota>
</x-manual.seccion>
