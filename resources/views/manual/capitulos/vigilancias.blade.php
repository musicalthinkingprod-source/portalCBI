<x-manual.seccion id="idea" titulo="Para qué sirve" icono="💡">
    <p>Organiza qué docente cuida qué <strong>zona del colegio</strong> en cada descanso, según el día del ciclo. Se ve sobre un mapa.</p>
    <x-manual.flujo :pasos="[
        ['🗺️', 'Gestión', 'SuperAd asigna docente a cada zona, descanso y día de ciclo.'],
        ['👩‍🏫', 'Docente', 'Ve su turno de hoy y el próximo, en el mapa.'],
        ['🔍', 'Control', 'Coordinación verifica en el momento quién debe estar dónde.'],
    ]" />
</x-manual.seccion>

<x-manual.seccion id="pantallas" titulo="Las pantallas" icono="🧩">
    <x-manual.ajustes titulo="Quién usa qué" :filas="[
        ['Gestión de vigilancias', 'Vigilancias → Gestión de vigilancias (SuperAd)', 'Asignar posiciones; mover o intercambiar un turno, o todos los turnos entre dos docentes; días del calendario con vigilancia.'],
        ['Control de vigilancias', 'Vigilancias → Control de vigilancias', 'Según la hora, muestra el descanso vigente y quién debe estar en cada zona.'],
        ['Mis vigilancias', 'Gestión Docente → Vigilancias (docentes)', 'El docente ve sus posiciones de hoy resaltadas en el mapa.'],
    ]" />
    <x-manual.nota tipo="info">Al mover un turno a un docente que ya tiene algo en ese mismo momento, el portal los intercambia en vez de duplicarlos.</x-manual.nota>
</x-manual.seccion>
