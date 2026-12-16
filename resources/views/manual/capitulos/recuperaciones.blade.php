<x-manual.seccion id="idea" titulo="Para qué sirve" icono="💡">
    <p>Al terminar cada período, quien perdió una materia (menos de 7.0) puede <strong>recuperarla</strong> en un día de sustentación.
       El portal calcula quién puede recuperar, ayuda a armar el horario y registra el resultado.</p>
    <x-manual.flujo :pasos="[
        ['📉', 'Nota menor a 7', 'El portal la detecta sola.'],
        ['📅', 'Tablero de franjas', 'Se asigna a cada estudiante una franja (1 a 8).'],
        ['📣', 'Se publica', 'Familias (D) y docentes ven materia, día y hora.'],
        ['📝', 'Sustentación (R)', 'El docente registra asistencia y resultado.'],
    ]" />
</x-manual.seccion>

<x-manual.seccion id="reglas" titulo="Quién puede recuperar" icono="📐">
    <div class="grid sm:grid-cols-2 gap-3 my-4">
        <div class="p-4 rounded-2xl bg-green-50 border border-green-200"><p class="font-bold text-green-800">✅ Puede recuperar</p>
            <p class="text-sm text-gray-700">Nota del período entre 5.0 y 6.9.</p></div>
        <div class="p-4 rounded-2xl bg-red-50 border border-red-200"><p class="font-bold text-red-800">⛔ No puede recuperar si…</p>
            <ul class="text-sm text-gray-700 list-disc ml-5">
                <li>la nota es menor a 5.0;</li>
                <li>ya perdió esa materia en 2 períodos anteriores;</li>
                <li>ya tiene 4 materias para recuperar (entran las 4 notas más bajas).</li>
            </ul></div>
    </div>
    <x-manual.nota tipo="info">English Acquisition, Gestión Empresarial y Proyecto no tienen recuperación.</x-manual.nota>
</x-manual.seccion>

<x-manual.seccion id="tablero" titulo="El tablero de franjas" icono="🧩">
    <p>En <x-manual.ruta :items="['Gestión Docente', 'Tablero recuperaciones']" /> aparece una tarjeta por estudiante y materia, en la fila de su docente.</p>
    <x-manual.paso n="1" titulo="Asignar franjas">Arrastre cada tarjeta a una franja (1 a 8, las mismas horas del horario), o use <x-manual.boton>✨ Autoasignar pendientes</x-manual.boton>.
        El autoasignador junta a los estudiantes del mismo grado, materia y docente, y evita que un estudiante tenga dos recuperaciones a la misma hora.</x-manual.paso>
    <x-manual.paso n="2" titulo="Se guarda solo">Cada movimiento se guarda, pero todavía <strong>no</strong> lo ve nadie.</x-manual.paso>
    <x-manual.paso n="3" titulo="Confirmar">Con <x-manual.boton>✔️ Confirmar asignación</x-manual.boton> se publica el horario con la fecha elegida. Desde ahí lo ven las familias y los docentes.</x-manual.paso>
    <x-manual.nota tipo="ojo">Si mueve algo después de confirmar, el horario deja de estar publicado hasta que vuelva a confirmar.</x-manual.nota>
</x-manual.seccion>

<x-manual.seccion id="resultado" titulo="Registrar el resultado" icono="📝">
    <p>El docente entra a <x-manual.ruta :items="['Trabajo Docente', 'Recuperaciones']" />, ve sus estudiantes agrupados por franja y registra:</p>
    <div class="grid sm:grid-cols-3 gap-3 my-4 text-sm">
        <div class="p-4 rounded-xl bg-green-50"><p class="font-bold">Recuperó</p><p class="text-gray-600">La nota queda en <strong>7.0</strong>.</p></div>
        <div class="p-4 rounded-xl bg-amber-50"><p class="font-bold">Intermedio</p><p class="text-gray-600">Una nota mayor a la original y hasta 7.0. El portal sugiere el punto medio.</p></div>
        <div class="p-4 rounded-xl bg-red-50"><p class="font-bold">No recuperó</p><p class="text-gray-600">Se conserva la nota original.</p></div>
    </div>
    <x-manual.nota tipo="efecto">
        La nota nueva reemplaza la del período y queda marcada con <sup class="text-blue-600 font-bold">R</sup> en boletines y promedios.
        La nota original se guarda aparte. La asistencia (presentó / no presentó) se registra por separado.
    </x-manual.nota>
</x-manual.seccion>

<x-manual.seccion id="configurar" titulo="Qué se puede configurar" icono="🎛️">
    <x-manual.ajustes :filas="[
        ['Día y hora de sustentación', 'Panel de Control → Fechas → <strong>R1…R4</strong>', 'Los docentes solo pueden registrar resultados dentro de esa ventana. El cierre de R4 arma la lista de habilitaciones.'],
        ['Cuándo lo ven las familias', 'Panel de Control → Fechas → <strong>D1…D4</strong>', 'Muestra la opción «Recuperaciones» en el portal de padres.'],
        ['Horario publicado', 'Gestión Docente → Tablero recuperaciones', 'Lo que ven familias y docentes.'],
    ]" />
    <x-manual.nota tipo="info">
        Si R no está configurada para el año, el portal toma la fecha del evento «SUSTENTACIÓN DE RECUPERACIONES» del calendario (de 6:30 a 4:30). SuperAd y Admin pueden registrar en cualquier momento.
    </x-manual.nota>
    <x-manual.ajustes titulo="Informes" :filas="[
        ['Informe derroteros', 'Informes → Informe derroteros', 'Todos los pendientes y resueltos del período.'],
        ['Estadísticas', 'Informes → Stats recuperaciones', 'Cuántos asistieron, recuperaron y quedaron programados.'],
    ]" />
</x-manual.seccion>
