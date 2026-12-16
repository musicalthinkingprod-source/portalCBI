<x-manual.seccion id="idea" titulo="Para qué sirve" icono="💡">
    <p>Hay dos documentos académicos por estudiante:</p>
    <div class="grid sm:grid-cols-2 gap-4 my-4">
        <div class="p-5 rounded-2xl bg-emerald-50 border border-emerald-100">
            <p class="text-2xl">📋</p>
            <p class="font-bold">Boletín del período</p>
            <p class="text-sm text-gray-600">Notas, logros y observación del director de un período.</p>
        </div>
        <div class="p-5 rounded-2xl bg-blue-50 border border-blue-100">
            <p class="text-2xl">📊</p>
            <p class="font-bold">Informe de promedios</p>
            <p class="text-sm text-gray-600">Los 4 períodos, el promedio de cada materia y área, y al final del año la <strong>observación final</strong>.</p>
        </div>
    </div>
</x-manual.seccion>

<x-manual.seccion id="ver" titulo="Ver o imprimir uno" icono="🔍">
    <x-manual.paso n="1" titulo="Buscar al estudiante">
        <x-manual.ruta :items="['Comunicaciones', 'Boletines']" /> (coordinación y secretarías: <x-manual.ruta :items="['Seguimiento Académico', 'Boletines']" />). Escriba nombre, apellido o código.
        Arriba se elige el período.
    </x-manual.paso>
    <x-manual.paso n="2" titulo="Abrir">En cada fila hay botón de boletín y de promedios.</x-manual.paso>
    <x-manual.paso n="3" titulo="Imprimir o guardar en PDF"><x-manual.boton>🖨️ Imprimir / Guardar PDF</x-manual.boton> usa la impresión del navegador; ahí se escoge «Guardar como PDF».</x-manual.paso>
    <x-manual.nota tipo="info">Los directores de grupo solo ven su curso; orientación ve los estudiantes con PIAR.</x-manual.nota>
</x-manual.seccion>

<x-manual.seccion id="masivo" titulo="Imprimir muchos en un solo PDF" icono="🖨️">
    <p>Desde Boletines hay dos enlaces de impresión masiva del informe de promedios (una hoja por estudiante):</p>
    <div class="grid sm:grid-cols-2 gap-4 my-4">
        <div class="p-5 rounded-2xl border-2 border-gray-100">
            <p class="font-bold">🖨️ Promedios de todos</p>
            <p class="text-sm text-gray-600 mt-1">Todos los matriculados, ordenados por curso y apellido. Se puede filtrar por curso.</p>
            <p class="text-sm text-amber-700 mt-2">No incluye a quien debe más de <strong>$100.000</strong>, salvo que tenga exención de cartera.</p>
        </div>
        <div class="p-5 rounded-2xl border-2 border-gray-100">
            <p class="font-bold">🖨️ Promedios de habilitaciones</p>
            <p class="text-sm text-gray-600 mt-1">Solo los estudiantes del <a href="{{ route('manual.capitulo', 'habilitaciones') }}" class="text-blue-700 underline">reporte de habilitaciones</a>.</p>
            <p class="text-sm text-emerald-700 mt-2">Incluye a todos, deban o no: cartera los retira después.</p>
        </div>
    </div>
    <x-manual.nota tipo="tip">En la pantalla de impresión hay un selector de curso y la casilla «Solo estudiantes del reporte de habilitaciones». Al final, <x-manual.boton>🖨️ Imprimir / Guardar PDF</x-manual.boton>.</x-manual.nota>
</x-manual.seccion>

<x-manual.seccion id="habilitaciones-pdf" titulo="Paso a paso: imprimir los promedios con la observación final" icono="🎯">
    <p>El informe de promedios sale con la observación final que corresponde («Habilitó…», «con compromiso académico en…»),
       con las frases que estén guardadas en <a href="{{ route('manual.capitulo', 'observaciones-finales') }}" class="text-blue-700 font-semibold hover:underline">Observaciones finales</a>.
       Se puede sacar de uno en uno o todos de una vez.</p>

    <h3 class="font-bold text-gray-800 mt-6 mb-2">👤 Un solo estudiante</h3>
    <x-manual.paso n="1" titulo="Buscarlo"><x-manual.ruta :items="['Comunicaciones', 'Boletines']" />. Escriba el nombre, el apellido o el código.</x-manual.paso>
    <x-manual.paso n="2" titulo="Abrir sus promedios">En la fila del estudiante, el botón <x-manual.boton>📊 Promedios</x-manual.boton>. Se abre su informe con la observación final.</x-manual.paso>
    <x-manual.paso n="3" titulo="Imprimir o guardar"><x-manual.boton>🖨️ Imprimir / Guardar PDF</x-manual.boton> y en la ventana del navegador escoja «Guardar como PDF» o la impresora.</x-manual.paso>

    <h3 class="font-bold text-gray-800 mt-6 mb-2">📚 Todos los de habilitaciones en un solo PDF</h3>
    <x-manual.paso n="1" titulo="Entrar"><x-manual.ruta :items="['Comunicaciones', 'Observaciones finales']" /> y arriba el botón <x-manual.boton>🖨️ Imprimir promedios de habilitaciones</x-manual.boton>. (También está en <x-manual.ruta :items="['Comunicaciones', 'Boletines']" /> → «🖨️ Promedios de habilitaciones».)</x-manual.paso>
    <x-manual.paso n="2" titulo="(Opcional) Un solo curso">Arriba de las hojas se puede escoger un curso. Si quita la casilla «Solo estudiantes del reporte de habilitaciones», salen todos los estudiantes.</x-manual.paso>
    <x-manual.paso n="3" titulo="Guardar el PDF"><x-manual.boton>🖨️ Imprimir / Guardar PDF</x-manual.boton>. Puede tardar unos segundos en abrir. En la ventana del navegador:
        <ul class="list-disc ml-5 mt-1 text-sm">
            <li>Destino: <strong>Guardar como PDF</strong>. Papel: <strong>A4</strong>.</li>
            <li>En «Más opciones»: quitar <strong>Encabezados y pies de página</strong> y marcar <strong>Gráficos de fondo</strong> (para que salgan la marca de agua y los colores).</li>
        </ul>
    </x-manual.paso>

    <x-manual.nota tipo="efecto">Si cambia una frase en Observaciones finales o una marca H / N en Habilitaciones, basta con volver a abrir el informe: ya sale con el cambio. No hay que pedirle nada a sistemas.</x-manual.nota>
    <x-manual.nota tipo="info">La impresión de habilitaciones no saca a nadie por cartera: incluye a todos los del reporte. Grado 11 usa sus propias frases («aprobó el grado»).</x-manual.nota>
</x-manual.seccion>

<x-manual.seccion id="observacion-final" titulo="La observación final (fin de año)" icono="🏁">
    <p>Cuando ya empezó la entrega del boletín del 4.º período (ventana <strong>B4</strong>), el informe de promedios muestra al final
       un recuadro azul con la decisión de promoción. El portal la escribe solo:</p>
    <div class="my-4 space-y-2">
        @foreach([
            ['bg-emerald-100 text-emerald-900', '✅', 'No pierde nada', 'Felicitaciones, ha sido promovido al siguiente grado. (Grado 11: aprobó el grado.)'],
            ['bg-amber-100 text-amber-900', '📝', 'Pierde materias, menos de 3 áreas', 'Debe habilitar: …'],
            ['bg-red-100 text-red-900', '⛔', 'Pierde 3 o más áreas', 'No es promovido al siguiente grado.'],
            ['bg-blue-100 text-blue-900', '🎯', 'Ya habilitó (H)', 'Habilitó … Es promovido al siguiente grado.'],
            ['bg-violet-100 text-violet-900', '🤝', 'No habilitó alguna (N)', 'Es promovido al siguiente grado con compromiso académico en: …'],
        ] as [$cls, $i, $caso, $texto])
        <div class="flex gap-3 items-start p-3 rounded-xl {{ $cls }}">
            <span class="text-xl">{{ $i }}</span>
            <div><p class="font-bold text-sm">{{ $caso }}</p><p class="text-sm italic">«{{ $texto }}»</p></div>
        </div>
        @endforeach
    </div>
    <x-manual.nota tipo="efecto">
        Las frases se cambian en <a href="{{ route('manual.capitulo', 'observaciones-finales') }}" class="font-semibold underline">Observaciones finales</a>.
        Las marcas H / N salen de <a href="{{ route('manual.capitulo', 'habilitaciones') }}" class="font-semibold underline">Habilitaciones</a>.
        Preescolar siempre es promovido.
    </x-manual.nota>
</x-manual.seccion>

<x-manual.seccion id="calculo" titulo="Cómo se calculan los promedios" icono="🧮">
    <x-manual.paso n="1" titulo="Promedio de la materia">El promedio de los períodos que tienen nota, con un decimal.</x-manual.paso>
    <x-manual.paso n="2" titulo="Promedio del área">Promedio ponderado de sus materias según el grado. Algunas reglas especiales:
        <ul class="list-disc ml-5 mt-1 text-sm">
            <li>En 6.°, Ciencias Naturales pondera Biología, Física y Química.</li>
            <li>Proyecto cuenta dentro del área de Ética y Valores.</li>
            <li>Las materias con peso 0 en un grado no cuentan para perder.</li>
        </ul>
    </x-manual.paso>
    <x-manual.paso n="3" titulo="Promedio general">El promedio de las áreas, con su nivel de desempeño.</x-manual.paso>
</x-manual.seccion>

<x-manual.seccion id="familias" titulo="Lo que ve la familia" icono="👨‍👩‍👧">
    <x-manual.ajustes titulo="Qué controla lo que ve la familia" :filas="[
        ['Boletín del período', 'Fechas → <strong>B1…B4</strong>', 'La familia ve el boletín solo con la ventana B abierta.'],
        ['Consultar promedios', 'Fechas → B1 (inicio)', 'Aparece desde que empieza la primera entrega de boletines.'],
        ['Deuda mayor a $100.000', 'Control de Pagos', 'Bloquea boletín y promedios para esa familia, salvo exención.'],
        ['Retención', 'Panel de Control → Retención de boletines', 'Bloquea boletín, promedios, salvavidas y recuperaciones, y le dice a la familia con quién comunicarse.'],
    ]" />
</x-manual.seccion>
