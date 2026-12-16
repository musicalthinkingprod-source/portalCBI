<x-manual.seccion id="idea" titulo="Para qué sirve" icono="💡">
    <p>Es la lista de los estudiantes que deben presentar <strong>habilitación</strong> a fin de año y su resultado en cada materia.
       De esta lista salen dos cosas: la <strong>observación final</strong> del informe de promedios y el <strong>compromiso académico</strong> de la orden de matrícula.</p>
    <x-manual.flujo :pasos="[
        ['📌', 'Cierra R4', 'Termina la sustentación de recuperaciones del 4.º período.'],
        ['⚙️', 'Lista automática', 'Quien pierde materias entra con cada una en P.'],
        ['✅', 'Coordinación marca', 'H = habilitó · N = no habilitó.'],
        ['📄', 'Se actualiza todo', 'Informe de promedios y orden de matrícula.'],
    ]" />
</x-manual.seccion>

<x-manual.seccion id="marcas" titulo="Las tres marcas" icono="🏷️">
    <div class="grid sm:grid-cols-3 gap-3 my-4">
        <div class="p-4 rounded-2xl bg-amber-50 border-2 border-amber-200"><span class="px-2 py-0.5 rounded border bg-amber-100 text-amber-800 border-amber-300 font-bold">P</span>
            <p class="font-bold mt-2">Pendiente</p><p class="text-sm text-gray-600">Debe habilitar y aún no hay resultado. El informe dice «Debe habilitar: …».</p></div>
        <div class="p-4 rounded-2xl bg-green-50 border-2 border-green-200"><span class="px-2 py-0.5 rounded border bg-green-100 text-green-800 border-green-300 font-bold">H</span>
            <p class="font-bold mt-2">Habilitó</p><p class="text-sm text-gray-600">Aprobó la habilitación. No genera compromiso.</p></div>
        <div class="p-4 rounded-2xl bg-red-50 border-2 border-red-200"><span class="px-2 py-0.5 rounded border bg-red-100 text-red-800 border-red-300 font-bold">N</span>
            <p class="font-bold mt-2">No habilitó</p><p class="text-sm text-gray-600">Pasa con «compromiso académico» en esa materia.</p></div>
    </div>
    <x-manual.ajustes titulo="Combinación de marcas → observación final" :filas="[
        ['Alguna P', 'Mientras quede algo pendiente', 'Debe habilitar: (las pendientes).'],
        ['Solo H', 'Habilitó todo', 'Habilitó … Es promovido al siguiente grado.'],
        ['Solo N', 'No habilitó nada', 'Es promovido al siguiente grado con compromiso académico en: …'],
        ['H y N', 'Habilitó unas y otras no', 'Compromiso académico en las N, y «Habilitó: …» las H.'],
    ]" />
</x-manual.seccion>

<x-manual.seccion id="automatico" titulo="Cómo se arma la lista sola" icono="⚙️">
    <x-manual.nota tipo="auto">
        Cuando pasa la hora de fin de <strong>R4</strong> en <a href="{{ route('manual.capitulo', 'fechas') }}" class="underline font-semibold">Fechas</a>,
        el portal revisa las notas definitivas (ya con las recuperaciones) y agrega a la lista a cada estudiante que:
        <ul class="list-disc ml-5 mt-1">
            <li>tiene alguna materia con promedio anual menor a 7.0, y</li>
            <li>pierde <strong>menos de 3 áreas</strong> (con 3 o más no es promovido y no habilita).</li>
        </ul>
        Cada materia perdida entra en <strong>P</strong>. Esto pasa <strong>una sola vez por año</strong> y nunca cambia a un estudiante que ya esté en la lista.
    </x-manual.nota>
    <x-manual.nota tipo="ojo">
        Para que funcione, la ventana R4 del año debe estar en Fechas, y el servidor debe tener activa la tarea programada del portal.
        Si hace falta antes, el botón <x-manual.boton>⚙️ Agregar pendientes desde las notas</x-manual.boton> hace lo mismo en el momento.
    </x-manual.nota>
</x-manual.seccion>

<x-manual.seccion id="pasos" titulo="Marcar los resultados" icono="✅">
    <x-manual.paso n="1" titulo="Entrar"><x-manual.ruta :items="['Trabajo Docente', 'Habilitaciones']" /> (Coordinación Académica la tiene en Seguimiento Académico).</x-manual.paso>
    <x-manual.paso n="2" titulo="Filtrar">Por curso, o por caso: con pendientes, habilitó todo, no habilitó, habilitó unas y otras no.</x-manual.paso>
    <x-manual.paso n="3" titulo="Marcar">Cada materia tiene los botones <strong>P · H · N</strong>; un clic cambia la marca. La columna «Observación final» muestra al momento cómo queda el informe.</x-manual.paso>
    <x-manual.paso n="4" titulo="Agregar o quitar">Abajo se agrega una materia o un estudiante que falte (código, materia y marca). La ✕ quita una materia de la lista.</x-manual.paso>
    <x-manual.paso n="5" titulo="Imprimir">Arriba, <x-manual.boton>🖨️ Imprimir promedios de habilitaciones</x-manual.boton> saca el PDF con todos (o del curso filtrado).</x-manual.paso>
</x-manual.seccion>

<x-manual.seccion id="excel" titulo="Cargar el reporte desde Excel" icono="📥">
    <p>También se puede subir el Excel de siempre («Reporte Habilitaciones»: curso, código, nombre, materia y H o N).</p>
    <x-manual.nota tipo="ojo">El Excel <strong>reemplaza toda la lista del año</strong>. Las filas que no tengan H o N se ignoran y se avisan.</x-manual.nota>
</x-manual.seccion>

<x-manual.seccion id="matricula" titulo="Qué pasa con la matrícula" icono="✍️">
    <x-manual.nota tipo="efecto">
        Cada cambio de marca actualiza el compromiso en la orden de matrícula del año siguiente:
        <ul class="list-disc ml-5 mt-1">
            <li>Con alguna N → «PROMOVIDO CON COMPROMISO ACADÉMICO EN: …».</li>
            <li>Si habilitó todo → sin compromiso.</li>
            <li>Se conservan los compromisos que alguien escribió a mano.</li>
        </ul>
    </x-manual.nota>
    <x-manual.nota tipo="ojo">Si la matrícula ya está firmada (o retirada) no se cambia: aparece un aviso amarillo para revisarla a mano.</x-manual.nota>
    <p>Pueden usar esta pantalla SuperAd, Admin y Coordinación Académica (COR001).</p>
</x-manual.seccion>
