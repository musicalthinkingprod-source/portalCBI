<x-manual.seccion id="idea" titulo="Para qué sirve" icono="💡">
    <p>La <strong>Agenda Estudiantil Virtual</strong> reemplaza la agenda de papel: docentes, coordinación y orientación dejan anotaciones
       (felicitaciones, llamados de atención, tareas, avisos) y la familia las lee en su portal y <strong>confirma que las leyó</strong>.</p>
    <x-manual.flujo :pasos="[
        ['✍️', 'Se registra', 'Con una categoría y, si se quiere, una plantilla.'],
        ['📲', 'La familia la ve', 'En su portal, con aviso de anotaciones sin leer.'],
        ['✅', 'Acuse de recibo', 'La familia confirma y puede comentar.'],
    ]" />
</x-manual.seccion>

<x-manual.seccion id="opciones" titulo="Las opciones del menú" icono="🧭">
    <x-manual.ajustes titulo="Quién hace qué" :filas="[
        ['📖 Registrar observaciones', 'Docentes, coordinación, orientación y SuperAd', 'Anotación para un estudiante. Docentes y orientadores ven y editan solo las suyas.'],
        ['🔎 Consultar agenda', 'Docentes, secretarías, orientación y SuperAd', 'La agenda completa de un estudiante, con todas las anotaciones.'],
        ['📝 Asignar tarea', 'Docentes', 'Una tarea para un curso o grupo de su carga académica.'],
        ['📋 Carga masiva por curso', 'SuperAd y coordinación', 'La misma anotación para varios estudiantes de un curso a la vez.'],
        ['⚙️ Configurar agenda', 'SuperAd', 'Categorías y plantillas.'],
    ]" />
    <x-manual.nota tipo="info">Solo SuperAd y coordinación pueden enviar anotaciones de <strong>alta prioridad</strong>. En el «registro de aula» el docente debe escoger una de sus materias.</x-manual.nota>
</x-manual.seccion>

<x-manual.seccion id="configurar" titulo="Configurar categorías y plantillas" icono="🎛️">
    <p>En <x-manual.ruta :items="['Agenda Estudiantil Virtual', 'Configurar agenda']" /> se definen:</p>
    <x-manual.ajustes :filas="[
        ['Categoría: nombre y color', 'Configurar agenda → Categorías', 'Cómo se ve la etiqueta en la agenda del estudiante y de la familia.'],
        ['Categoría: ámbito', 'Académico · Convivencia · General', 'Coordinación Académica usa académico y general; Convivencia y Orientación usan convivencia y general.'],
        ['Categoría: la usan docentes', 'Casilla «docentes»', 'Si está marcada, aparece en el formulario de los docentes.'],
        ['Categoría: es tarea', 'Casilla «tarea»', 'Se usa en «Asignar tarea».'],
        ['Categoría: prioridad', 'Normal o alta', 'La prioridad con que llega por defecto.'],
        ['Categoría: activa', 'Casilla «activo»', 'Si se desactiva, ya no se puede usar para anotaciones nuevas (las viejas se conservan).'],
        ['Plantillas', 'Configurar agenda → Plantillas', 'Textos listos por categoría para no escribir lo mismo cada vez.'],
    ]" />
</x-manual.seccion>
