<x-manual.seccion id="idea" titulo="Para qué sirve" icono="💡">
    <p>Descarga una <strong>copia completa de la base de datos</strong> del portal en un archivo. Sirve para tener un respaldo propio
       fuera del servidor.</p>
    <x-manual.flujo :pasos="[
        ['💾', 'Descargar copia', 'Un archivo .sql con toda la información.'],
        ['🗄️', 'Guardar', 'En un lugar seguro, fuera del computador del colegio.'],
        ['📜', 'Queda registrado', 'Quién la descargó, cuándo y desde dónde.'],
    ]" />
</x-manual.seccion>

<x-manual.seccion id="como" titulo="Paso a paso" icono="🪜">
    <x-manual.paso n="1" titulo="Entrar"><x-manual.ruta :items="['Panel de Control', 'Copia de seguridad']" /> (los demás perfiles: <x-manual.ruta :items="['Copia de Seguridad', 'Descargar copia']" />).</x-manual.paso>
    <x-manual.paso n="2" titulo="Descargar">El archivo puede tardar unos minutos. La pantalla muestra su última copia y si ya se hizo una hoy.</x-manual.paso>
    <x-manual.nota tipo="info">SuperAd ve además el historial completo: quién descargó copias, cuántas y la última fecha.</x-manual.nota>
    <x-manual.nota tipo="ojo">El archivo tiene datos personales de estudiantes y familias. Guárdelo con el mismo cuidado que un documento confidencial.</x-manual.nota>
    <p>Pueden descargarla SuperAd, Admin, Contabilidad y las secretarías.</p>
</x-manual.seccion>
