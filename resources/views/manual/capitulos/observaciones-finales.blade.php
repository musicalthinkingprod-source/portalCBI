<x-manual.seccion id="idea" titulo="Para qué sirve" icono="💡">
    <p>Es la pantalla para <strong>cambiar la redacción</strong> del recuadro «Observación final» del informe de promedios,
       sin tocar código y sin cambiar quién es promovido.</p>
    <div class="my-5 p-4 border-2 rounded-xl bg-blue-50 border-blue-300 text-gray-900 max-w-xl">
        <p class="text-xs font-bold uppercase tracking-widest mb-1">Observación final</p>
        <p class="text-sm font-semibold">Es promovido al siguiente grado con compromiso académico en: Matemáticas. Habilitó: Sociales y Democracia.</p>
    </div>
    <p class="text-sm text-gray-500">Así se ve el recuadro al final de la hoja de promedios.</p>
</x-manual.seccion>

<x-manual.seccion id="casos" titulo="Las frases que se pueden cambiar" icono="🗂️">
    <div class="overflow-x-auto my-3">
        <table class="w-full text-sm">
            <thead><tr class="text-left text-xs uppercase text-gray-400"><th class="py-2 pr-4">Caso</th><th class="py-2">Texto original</th></tr></thead>
            <tbody class="divide-y divide-gray-100">
                @foreach(\App\Helpers\ObservacionFinal::TEXTOS as [$caso, $texto])
                <tr><td class="py-2 pr-4 font-semibold text-gray-800">{{ $caso }}</td><td class="py-2 text-gray-600 italic">{{ $texto }}</td></tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <p>Cada caso de grado 11 tiene su propia frase («aprobó el grado» en vez de «promovido al siguiente grado»).</p>
</x-manual.seccion>

<x-manual.seccion id="como" titulo="Cómo cambiar una frase" icono="✏️">
    <x-manual.paso n="1" titulo="Entrar"><x-manual.ruta :items="['Comunicaciones', 'Observaciones finales']" /></x-manual.paso>
    <x-manual.paso n="2" titulo="Escribir la frase nueva">
        Donde deban ir las materias, escriba <code class="bg-gray-100 px-1 rounded">{materias}</code>.
        En el caso «Habilitó unas y otras no», <code class="bg-gray-100 px-1 rounded">{materias}</code> son las que <strong>no</strong> habilitó y
        <code class="bg-gray-100 px-1 rounded">{habilitadas}</code> las que sí.
    </x-manual.paso>
    <x-manual.paso n="3" titulo="Revisar la vista previa">Debajo de cada casilla aparece «Así se verá:» con materias de ejemplo, mientras escribe.</x-manual.paso>
    <x-manual.paso n="4" titulo="Guardar"><x-manual.boton>Guardar textos</x-manual.boton>. Sale el aviso verde y desde ese momento todos los informes usan la frase nueva.</x-manual.paso>
    <x-manual.paso n="5" titulo="Imprimir">Arriba de la pantalla, <x-manual.boton>🖨️ Imprimir promedios de habilitaciones</x-manual.boton> o <x-manual.boton>🖨️ Imprimir promedios de todos</x-manual.boton>. Detalle en <a href="{{ route('manual.capitulo', 'boletines-promedios') }}#habilitaciones-pdf" class="text-blue-700 font-semibold hover:underline">el paso a paso del PDF</a>.</x-manual.paso>
    <x-manual.nota tipo="tip" titulo="Si se equivoca">Deje la casilla vacía y guarde: vuelve la frase original. Debajo de cada casilla modificada aparece en gris «Original: …».</x-manual.nota>
</x-manual.seccion>

<x-manual.seccion id="efectos" titulo="Qué cambia y qué no" icono="🔁">
    <x-manual.nota tipo="efecto">
        Cambia el texto en el informe individual, en la impresión masiva y en el portal de padres, de inmediato.
    </x-manual.nota>
    <x-manual.nota tipo="ojo">
        No cambia <strong>quién</strong> cae en cada caso. Eso lo deciden las notas (materias por debajo de 7.0, 3 o más áreas)
        y las marcas H / N de <a href="{{ route('manual.capitulo', 'habilitaciones') }}" class="font-semibold underline">Habilitaciones</a>.
        Tampoco cambia el compromiso que va en la orden de matrícula.
    </x-manual.nota>
    <p>Pueden editarlas SuperAd, Admin y Coordinación Académica (COR001).</p>
</x-manual.seccion>
