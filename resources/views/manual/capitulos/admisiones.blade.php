<x-manual.seccion id="idea" titulo="Para qué sirve" icono="💡">
    <p>Lleva el expediente de cada <strong>aspirante nuevo</strong>, desde que se inscribe hasta la decisión de rectoría. Si es admitido, sigue en
       <a href="{{ route('manual.capitulo', 'matriculas') }}" class="text-blue-700 font-semibold hover:underline">Matrículas</a>.</p>
    <x-manual.flujo :pasos="[
        ['👤', 'Aspirante', 'Se registra con sus datos.'],
        ['📝', 'Examen', 'Según el grado al que aspira.'],
        ['🗣️', 'Entrevista', 'Orientación entrevista a la familia.'],
        ['⚖️', 'Balance', 'Examen + entrevista en una hoja.'],
        ['👑', 'Rectoría decide', 'Admitido, aplazado o no admitido.'],
    ]" />
</x-manual.seccion>

<x-manual.seccion id="examen" titulo="El examen de admisión" icono="📝">
    <div class="grid sm:grid-cols-2 gap-4 my-4">
        <div class="p-5 rounded-2xl bg-pink-50"><p class="font-bold">Prejardín a Segundo</p>
            <p class="text-sm text-gray-600">Cualitativo: el evaluador marca logrado, en proceso o no logrado en cada punto.</p></div>
        <div class="p-5 rounded-2xl bg-rose-50"><p class="font-bold">Tercero a Once</p>
            <p class="text-sm text-gray-600">Opción múltiple (A a D), 50 preguntas, se califica solo con la clave.</p></div>
    </div>
    <x-manual.paso n="1" titulo="Imprimir la hoja de respuestas">Cada examen tiene su hoja con burbujas.</x-manual.paso>
    <x-manual.paso n="2" titulo="Escanear y leer">Se sube el escaneo en PDF y el portal lee las burbujas marcadas.</x-manual.paso>
    <x-manual.paso n="3" titulo="Revisar y guardar">La secretaría revisa lo que leyó el portal, corrige si hace falta y guarda.</x-manual.paso>
    <x-manual.nota tipo="ojo">La lectura automática necesita internet y puede fallar con escaneos claros o torcidos: siempre se revisa antes de guardar.</x-manual.nota>
    <x-manual.ajustes :filas="[
        ['Claves de respuestas', 'Admisiones → Claves de respuestas (SuperAd)', 'La respuesta correcta de cada pregunta por grado. Al cambiarla se puede recalificar los exámenes ya guardados.'],
    ]" />
</x-manual.seccion>

<x-manual.seccion id="entrevista" titulo="La entrevista y el balance" icono="🗣️">
    <p>Orientación diligencia la entrevista familiar en <x-manual.ruta :items="['Admisiones', 'Entrevistas de admisión']" />. Cada área tiene un semáforo:</p>
    <div class="flex gap-2 my-3 text-sm">
        <span class="px-3 py-1 rounded-full bg-green-100 text-green-700">🟢 Bien</span>
        <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-700">🟡 Atención</span>
        <span class="px-3 py-1 rounded-full bg-red-100 text-red-700">🔴 Alerta</span>
    </div>
    <x-manual.nota tipo="tip" titulo="Para la entrevista con rectoría">
        El <strong>balance</strong> junta el examen y la entrevista en una sola hoja, para llegar con el panorama completo.
        La decisión de rectoría solo la pueden guardar SuperAd y Admin.
    </x-manual.nota>
</x-manual.seccion>

<x-manual.seccion id="quien" titulo="Quién usa qué" icono="👥">
    <x-manual.ajustes titulo="Opciones del menú Admisiones" :filas="[
        ['👤 Aspirantes', 'Secretarías, Admin, SuperAd, Orientación', 'Lista de aspirantes nuevos y su estado en admisión.'],
        ['📝 Exámenes de admisión', 'Secretarías, Admin, SuperAd', 'Registrar, leer y calificar exámenes.'],
        ['🗣️ Entrevistas de admisión', 'Orientación, secretarías, Admin, SuperAd', 'Entrevista, semáforo y balance.'],
        ['🗝️ Claves de respuestas', 'SuperAd', 'Respuestas correctas por grado.'],
    ]" />
</x-manual.seccion>
