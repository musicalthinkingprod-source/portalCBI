<x-manual.seccion id="idea" titulo="Para qué sirve" icono="💡">
    <p>Tres maneras de comunicar a la comunidad desde el portal:</p>
    <div class="grid sm:grid-cols-3 gap-3 my-4">
        <div class="p-5 rounded-2xl bg-sky-50"><p class="text-2xl">📄</p><p class="font-bold">Circulares</p><p class="text-sm text-gray-600">Comunicados oficiales numerados, con firma, en PDF.</p></div>
        <div class="p-5 rounded-2xl bg-cyan-50"><p class="text-2xl">📁</p><p class="font-bold">Documentación</p><p class="text-sm text-gray-600">Documentos que la familia puede consultar (manuales, formatos…).</p></div>
        <div class="p-5 rounded-2xl bg-teal-50"><p class="text-2xl">📆</p><p class="font-bold">Calendario</p><p class="text-sm text-gray-600">Eventos del año, visibles según a quién van dirigidos.</p></div>
    </div>
</x-manual.seccion>

<x-manual.seccion id="circulares" titulo="Circulares" icono="📄">
    <x-manual.flujo :pasos="[
        ['✍️', 'Borrador', 'Cualquier perfil con acceso puede redactar.'],
        ['👑', 'Rectoría publica', 'Solo SuperAd publica y elige quién firma.'],
        ['👨‍👩‍👧', 'Familias', 'La ven en su portal y descargan el PDF.'],
    ]" />
    <x-manual.paso n="1" titulo="Crear"><x-manual.ruta :items="['Comunicaciones', 'Circulares']" />. El número se sugiere solo, con el consecutivo del año.</x-manual.paso>
    <x-manual.paso n="2" titulo="Publicar">SuperAd cambia el estado a «publicada». Mientras sea borrador, las familias no la ven.</x-manual.paso>
    <x-manual.nota tipo="info">Si la circular trae un video o un documento incrustado de Google Drive, en el PDF aparece como un enlace.</x-manual.nota>
</x-manual.seccion>

<x-manual.seccion id="documentacion" titulo="Documentación" icono="📁">
    <p><x-manual.ruta :items="['Comunicaciones', 'Documentación']" />: se suben, editan o retiran documentos. Lo que está aquí lo ve la familia en «Documentación» de su portal.</p>
</x-manual.seccion>

<x-manual.seccion id="calendario" titulo="Calendario académico" icono="📆">
    <p><x-manual.ruta :items="['Panel de Control', 'Calendario académico']" />: cada día del año tiene su día de ciclo y sus eventos. SuperAd y Admin crean, editan y borran eventos.</p>
    <x-manual.ajustes titulo="Para quién es cada evento (visibilidad)" :filas="[
        ['Todos', 'Al crear el evento', 'Lo ve todo el personal.'],
        ['Interno', 'Al crear el evento', 'Personal administrativo y directivo.'],
        ['Docentes', 'Al crear el evento', 'Docentes y coordinación.'],
        ['Directivas', 'Al crear el evento', 'Directivas y personal administrativo.'],
        ['Padres', 'Al crear el evento', 'Aparece en el calendario del portal de padres.'],
    ]" />
    <x-manual.nota tipo="efecto">El calendario define los <strong>días de ciclo</strong>: el horario, las vigilancias y las suplencias dependen de él. Mover un día académico recalcula los ciclos.</x-manual.nota>
    <x-manual.nota tipo="ojo">La fecha de sustentación de recuperaciones ya no se lee del calendario: va en <a href="{{ route('manual.capitulo', 'fechas') }}" class="underline font-semibold">Fechas → R</a>. El calendario solo se usa si R no está configurada.</x-manual.nota>
</x-manual.seccion>
