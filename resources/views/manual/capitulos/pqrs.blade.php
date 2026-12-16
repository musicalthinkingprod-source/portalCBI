<x-manual.seccion id="idea" titulo="Para qué sirve" icono="💡">
    <p>Las familias radican sus <strong>peticiones, quejas, reclamos, sugerencias, denuncias y felicitaciones</strong> desde su portal.
       Cada una llega al responsable del área, con fecha límite en días hábiles.</p>
    <x-manual.flujo :pasos="[
        ['📝', 'La familia radica', 'El formulario ya trae sus datos.'],
        ['📥', 'Pendiente', 'Llega al responsable del área.'],
        ['⏳', 'En trámite', 'El responsable gestiona.'],
        ['✅', 'Resuelta', 'Se responde a la familia.'],
    ]" />
</x-manual.seccion>

<x-manual.seccion id="plazos" titulo="Plazos de respuesta" icono="⏱️">
    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 my-4">
        @foreach(\App\Models\Pqrs::DIAS_POR_TIPO as $tipo => $dias)
        <div class="p-4 rounded-2xl bg-gray-50 border border-gray-100 text-center">
            <p class="font-bold text-gray-900">{{ $tipo }}</p>
            <p class="text-3xl font-bold text-blue-800">{{ $dias }}</p>
            <p class="text-xs text-gray-500">día{{ $dias === 1 ? '' : 's' }} hábil{{ $dias === 1 ? '' : 'es' }}</p>
        </div>
        @endforeach
    </div>
    <x-manual.nota tipo="auto">Los días hábiles descuentan fines de semana y festivos de Colombia. Si pasa la fecha sin resolverse, la PQRS queda marcada como vencida.</x-manual.nota>
</x-manual.seccion>

<x-manual.seccion id="roles" titulo="Quién ve qué" icono="👥">
    <div class="grid sm:grid-cols-2 gap-4 my-4">
        <div class="p-5 rounded-2xl bg-blue-50"><p class="font-bold">🌐 Vista global</p>
            <p class="text-sm text-gray-600">SuperAd, Admin, COR001 y COR002: ven todas las PQRS, reasignan responsable, ven métricas y administran áreas y responsables.</p></div>
        <div class="p-5 rounded-2xl bg-emerald-50"><p class="font-bold">📥 Responsables</p>
            <p class="text-sm text-gray-600">Docentes, orientación, secretarías, contabilidad: solo su bandeja; cambian el estado y responden.</p></div>
    </div>
</x-manual.seccion>

<x-manual.seccion id="configurar" titulo="Qué se puede configurar" icono="🎛️">
    <x-manual.ajustes :filas="[
        ['Áreas', 'PQRS → Áreas', 'Las áreas entre las que elige la familia.'],
        ['Responsables', 'PQRS → Responsables', 'Quién recibe las PQRS de cada área. Se pueden activar o desactivar.'],
        ['Reasignar una PQRS', 'Dentro de la PQRS', 'Pasa la PQRS a otro responsable.'],
        ['Métricas', 'PQRS → Métricas', 'Cuántas hay por tipo, estado y área, cuántas se resolvieron a tiempo y cuántas están vencidas.'],
    ]" />
</x-manual.seccion>
