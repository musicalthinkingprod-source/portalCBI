<x-manual.seccion id="idea" titulo="Para qué sirve" icono="💡">
    <p>Antes de que los docentes puedan calificar, el portal necesita saber <strong>quién dicta qué y a quién</strong>.
       Estas pantallas lo organizan, y casi todo lo demás depende de ellas.</p>
    <x-manual.flujo :pasos="[
        ['🔄', 'Asignaciones', 'Docente + materia + curso.'],
        ['🏫', 'Directores', 'Un director por curso.'],
        ['🗂️', 'Listados especiales', 'Grupos de Proyecto, Artes y Música.'],
        ['🗓️', 'Horarios', 'Qué clase hay en cada hora del ciclo.'],
    ]" />
</x-manual.seccion>

<x-manual.seccion id="pantallas" titulo="Las pantallas" icono="🧩">
    <x-manual.ajustes titulo="Qué se configura y qué cambia" :filas="[
        ['Asignaciones', 'Panel de Control → Asignaciones', 'Mover una asignación de un docente a otro, o todas en bloque (por ejemplo cuando llega un reemplazo). Cambia lo que cada docente ve en Notas, Salvavidas, Recuperaciones y Agenda.'],
        ['Directores de grupo', 'Panel de Control → Directores de grupo', 'Quién escribe las observaciones de cada curso y firma el boletín y el informe de promedios.'],
        ['Listados especiales', 'Panel de Control → Listados especiales', 'Crear grupos de Proyecto (GP1, GP2…), asignarles docente y estudiantes; repartir a los de 7.° en adelante entre Artes (-1) y Música (-2).'],
        ['Docentes proyecto English ACQ', 'Panel de Control → Docentes proyecto English ACQ', 'Quién digita el 40 % de proyecto en cada curso.'],
        ['Horarios', 'Gestión Docente → Horarios', 'Horario por curso y por docente, disponibilidad de docentes por hora y choques.'],
        ['Listado de rutas', 'Panel de Control → Listado de rutas', 'Estudiantes por ruta de transporte.'],
    ]" />
    <x-manual.nota tipo="info">Un grupo de proyecto solo se puede eliminar cuando está vacío, y cada estudiante pertenece a un solo grupo de proyecto.</x-manual.nota>
    <x-manual.nota tipo="ojo">En el cierre de año, asignaciones, horarios y listados especiales se guardan como copia del año y hay que cargar los del año nuevo.</x-manual.nota>
</x-manual.seccion>

<x-manual.seccion id="ciclo" titulo="Ciclos y horario" icono="🔁">
    <p>El colegio trabaja por <strong>días de ciclo</strong> (1 a 6) en lugar de lunes a viernes. Cada período tiene 7 ciclos, que salen del
       calendario académico. Por eso el horario, las vigilancias y las suplencias hablan de «día 3 del ciclo» y no de «miércoles».</p>
    <x-manual.nota tipo="efecto">Si un día académico se mueve en el calendario, los ciclos se recalculan solos.</x-manual.nota>
</x-manual.seccion>
