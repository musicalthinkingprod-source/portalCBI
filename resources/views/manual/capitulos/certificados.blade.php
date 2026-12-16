<x-manual.seccion id="idea" titulo="Para qué sirve" icono="💡">
    <p>Dos consultas de años completos:</p>
    <div class="grid sm:grid-cols-2 gap-4 my-4">
        <div class="p-5 rounded-2xl bg-amber-50 border border-amber-100"><p class="text-2xl">📜</p><p class="font-bold">Certificados de notas</p>
            <p class="text-sm text-gray-600">El consolidado de un estudiante en un año, listo para imprimir o guardar en PDF.</p></div>
        <div class="p-5 rounded-2xl bg-gray-50 border border-gray-100"><p class="text-2xl">📚</p><p class="font-bold">Informes anteriores</p>
            <p class="text-sm text-gray-600">El informe anual de años pasados (desde 2024).</p></div>
    </div>
</x-manual.seccion>

<x-manual.seccion id="como" titulo="Paso a paso" icono="🪜">
    <x-manual.paso n="1" titulo="Entrar"><x-manual.ruta :items="['Informes', 'Certificados de notas']" /> o <x-manual.ruta :items="['Informes', 'Informes anteriores']" /></x-manual.paso>
    <x-manual.paso n="2" titulo="Elegir año y estudiante">Solo aparecen los años que tienen notas guardadas.</x-manual.paso>
    <x-manual.paso n="3" titulo="Imprimir">Con la impresión del navegador; ahí se elige «Guardar como PDF».</x-manual.paso>
    <x-manual.nota tipo="info">Además de SuperAd y Admin, lo usa la secretaría académica (hoy Claudia, perfil SecA, en reemplazo temporal).</x-manual.nota>
</x-manual.seccion>
