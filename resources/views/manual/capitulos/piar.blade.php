<x-manual.seccion id="idea" titulo="Para qué sirve" icono="💡">
    <p>El <strong>PIAR</strong> (Plan Individual de Ajustes Razonables) es el plan para cada estudiante con diagnóstico. Lo arma orientación
       y cada docente lo completa para su materia. Se imprime en tres anexos.</p>
    <div class="grid sm:grid-cols-3 gap-3 my-4">
        <div class="p-4 rounded-2xl bg-indigo-50"><p class="font-bold">Anexo 1</p><p class="text-sm text-gray-600">Datos del estudiante, diagnóstico y caracterización. Lo crea orientación.</p></div>
        <div class="p-4 rounded-2xl bg-violet-50"><p class="font-bold">Anexo 2</p><p class="text-sm text-gray-600">Ajustes razonables por materia y período: logros, didáctica y evaluación. Lo diligencia cada docente.</p></div>
        <div class="p-4 rounded-2xl bg-fuchsia-50"><p class="font-bold">Anexo 3</p><p class="text-sm text-gray-600">Plan casero por materia y <strong>por período</strong>: estrategias y frecuencia para la casa.</p></div>
    </div>
</x-manual.seccion>

<x-manual.seccion id="etapas" titulo="Las etapas del año" icono="🚦">
    <p>En <x-manual.ruta :items="['PIAR', 'Control de etapas PIAR']" /> se abre o se cierra cada etapa para todos:</p>
    <x-manual.flujo :pasos="[
        ['🔍', 'Caracterizaciones', 'Docentes por materia y el director de grupo.'],
        ['🧩', 'Ajustes razonables', 'Docentes, por período.'],
        ['🏠', 'Plan casero', 'Docentes: estrategias y frecuencia.'],
        ['📝', 'Evaluación', 'Orientación, al cierre de cada período.'],
    ]" />
    <div class="flex flex-wrap gap-2 my-3 text-sm">
        <span class="px-3 py-1 rounded-full bg-gray-100 text-gray-600">Cerrado</span>
        <span class="px-3 py-1 rounded-full bg-green-100 text-green-700">Abierto</span>
        <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700">En revisión</span>
        <span class="px-3 py-1 rounded-full bg-purple-100 text-purple-700">Finalizado</span>
    </div>
    <x-manual.ajustes :filas="[
        ['Estado de cada etapa', 'PIAR → Control de etapas PIAR', 'Abierto: los docentes pueden diligenciar. Cerrado / En revisión / Finalizado: no pueden editar.'],
        ['Período activo', 'PIAR → Control de etapas PIAR', 'El período que los docentes diligencian en ajustes y plan casero. Los períodos anteriores quedan en solo lectura.'],
    ]" />
</x-manual.seccion>

<x-manual.seccion id="pasos" titulo="Quién hace qué" icono="🪜">
    <x-manual.paso n="1" titulo="Orientación crea el PIAR"><x-manual.ruta :items="['PIAR', 'Crear / Editar PIAR']" /> — busca al estudiante y diligencia el Anexo 1.</x-manual.paso>
    <x-manual.paso n="2" titulo="Docentes diligencian"><x-manual.ruta :items="['PIAR', 'Diligenciamiento PIAR']" /> — cada docente ve solo a sus estudiantes con PIAR y sus materias (incluye grupos de Artes, Música y Proyecto). Los directores de grupo hacen además su caracterización.</x-manual.paso>
    <x-manual.paso n="3" titulo="Aprobación">Orientación, el perfil Piar o SuperAd revisan y aprueban la caracterización, los ajustes y el plan casero de cada docente.</x-manual.paso>
    <x-manual.paso n="4" titulo="Seguimiento"><x-manual.ruta :items="['Informes', 'Informe PIAR']" /> — por estudiante y materia: qué falta y en qué estado está, incluido el plan casero del período.</x-manual.paso>
    <x-manual.nota tipo="info">Al enviar o aprobar, el portal avisa por la campana de notificaciones a quien sigue en el proceso.</x-manual.nota>
</x-manual.seccion>
