<x-manual.seccion id="idea" titulo="Para qué sirve" icono="💡">
    <p>El portal trabaja con un <strong>año académico activo</strong> (hoy {{ \App\Support\AnioAcademico::actual() }}). De él dependen
       las notas, observaciones, boletines, PIAR, salvavidas y el portal de padres.</p>
    <p>El año <strong>no cambia solo el 1 de enero</strong>. Cambia cuando rectoría hace el <strong>cierre de año</strong>, en tres pasos:</p>
    <x-manual.flujo :pasos="[
        ['🧱', '1 · Preparar', 'Crea las tablas vacías del año nuevo. No toca el año en curso.'],
        ['🖋️', '2 · Matrículas a la hoja oficial', 'Pasa las matrículas firmadas a la ficha del estudiante.'],
        ['🔄', '3 · Cerrar', 'Promueve a todos y cambia el año del portal.'],
    ]" />
</x-manual.seccion>

<x-manual.seccion id="pasos" titulo="Paso a paso" icono="🪜">
    <p>Todo se hace en <x-manual.ruta :items="['Panel de Control', 'Año académico']" />.</p>
    <x-manual.paso n="1" titulo="Preparar el año nuevo">
        <x-manual.boton>Preparar 2027</x-manual.boton> deja listas las notas y observaciones del año siguiente, vacías.
        Se puede hacer en cualquier momento; no afecta nada del año en curso.
    </x-manual.paso>
    <x-manual.paso n="2" titulo="Revisar matrículas firmadas">
        Cada matrícula firmada pasa a la ficha del estudiante. Si queda alguna pendiente, aparece en la lista y se pasa con
        <x-manual.boton>Pasarlas ahora</x-manual.boton>. Los estudiantes nuevos quedan como «MATRICULADO 2027»: su familia ya entra al portal, pero no salen en los listados del año en curso.
    </x-manual.paso>
    <x-manual.paso n="3" titulo="Cerrar el año">
        Decida si los que <strong>no renovaron</strong> pasan a RETIRADO (casilla). Escriba la confirmación (por ejemplo <em>CERRAR 2026</em>)
        y presione el botón rojo.
    </x-manual.paso>
</x-manual.seccion>

<x-manual.seccion id="efectos" titulo="Qué hace el cierre" icono="🔁">
    <x-manual.nota tipo="efecto">
        <ul class="list-disc ml-5 space-y-1">
            <li>Guarda una copia completa de los estudiantes antes de tocar nada.</li>
            <li>Guarda como copia del año (por ejemplo <em>_2026</em>) las fechas, asignaciones, horarios, listados especiales y PIAR.</li>
            <li>Sube de grado y curso a cada estudiante; quien terminó grado 11 sin matrícula queda como EGRESADO.</li>
            <li>Cambia el año activo: desde ese momento todo el portal trabaja en el año nuevo.</li>
        </ul>
    </x-manual.nota>
    <x-manual.nota tipo="ojo" titulo="Después del cierre hay que cargar a mano">
        Las <a href="{{ route('manual.capitulo', 'fechas') }}" class="underline font-semibold">Fechas</a> de los 4 períodos, el calendario académico,
        la asignación académica, los horarios y los listados especiales del año nuevo.
    </x-manual.nota>
    <x-manual.nota tipo="ojo" titulo="Antes de cerrar">
        Lo normal es cerrar cuando ya terminaron las habilitaciones y la mayoría firmó matrícula. La página avisa cuántas matrículas siguen en proceso y si hay firmadas sin curso.
    </x-manual.nota>
</x-manual.seccion>

<x-manual.seccion id="que-no-cambia" titulo="Lo que sigue el calendario normal" icono="📆">
    <p>Algunas cosas sí usan el año del calendario, a propósito: el consecutivo de circulares y PQRS, la nómina,
       los festivos y los lotes de facturación.</p>
</x-manual.seccion>
