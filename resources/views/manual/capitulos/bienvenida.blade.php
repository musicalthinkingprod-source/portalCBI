<x-manual.seccion id="idea" titulo="La idea en una frase" icono="💡">
    <p>El portal es <strong>un solo lugar</strong> donde vive la información del colegio: estudiantes, notas, asistencia,
       pagos, matrículas, comunicaciones. Cada persona entra con su usuario y ve <strong>solo lo que le corresponde</strong>
       según su <em>perfil</em>.</p>
    <x-manual.flujo :pasos="[
        ['🔑', 'Entra con su usuario', 'Cada cuenta tiene un perfil: SuperAd, Admin, docente, secretaría…'],
        ['🧭', 'El menú se arma solo', 'Aparecen únicamente las secciones de ese perfil.'],
        ['📅', 'Las fechas abren y cierran', 'Notas, boletines, recuperaciones… solo están abiertos en su ventana.'],
        ['👨‍👩‍👧', 'La familia ve el resultado', 'En el portal de padres, con su cédula y el código del estudiante.'],
    ]" />
</x-manual.seccion>

<x-manual.seccion id="perfiles" titulo="Los perfiles: quién ve qué" icono="👥">
    <p>Cada usuario tiene un perfil. El perfil decide qué secciones aparecen en el menú y qué puede guardar.</p>
    <div class="grid sm:grid-cols-2 gap-3 my-4">
        @foreach([
            ['👑', 'SuperAd', 'Rectoría y sistemas. Ve y configura todo, incluido el Panel de Control.'],
            ['🏛️', 'Admin', 'Administración / tesorería. Pagos, personal, inventarios, boletines y matrículas.'],
            ['🎓', 'COR001 · COR002', 'Coordinación Académica y de Convivencia. Agenda, retenciones, suplencias, PQRS.'],
            ['👩‍🏫', 'DOC…', 'Docentes. Notas, observaciones, recuperaciones, salvavidas, agenda de sus cursos.'],
            ['🗂️', 'Sec…', 'Secretarías. Asistencia, llamadas, admisiones, matrículas, uniformes.'],
            ['🧠', 'Ori…', 'Orientación. PIAR, entrevistas de admisión, agenda de convivencia.'],
            ['💰', 'Contab', 'Contabilidad. Facturación, pagos y cartera.'],
            ['🧩', 'Piar', 'Apoyo de inclusión. Módulo PIAR.'],
        ] as [$i, $p, $t])
        <div class="flex gap-3 p-4 rounded-xl bg-gray-50 border border-gray-100">
            <span class="text-2xl">{{ $i }}</span>
            <div><p class="font-bold text-gray-900">{{ $p }}</p><p class="text-sm text-gray-600">{{ $t }}</p></div>
        </div>
        @endforeach
    </div>
    <x-manual.nota tipo="info">
        Los perfiles se asignan en <x-manual.ruta :items="['Panel de Control', 'Gestión de usuarios']" />.
        Ver el capítulo <a href="{{ route('manual.capitulo', 'usuarios') }}" class="font-semibold underline">Usuarios y perfiles</a>.
    </x-manual.nota>
</x-manual.seccion>

<x-manual.seccion id="menu" titulo="El menú lateral" icono="🧭">
    <p>El menú está agrupado por <strong>categorías</strong> (Estudiantes, Trabajo Docente, Control de Pagos…). Cada una se
       abre o se cierra con un clic en su nombre. El portal recuerda cuáles dejó abiertas.</p>
    <x-manual.paso n="1" titulo="Abra una categoría">Haga clic en su nombre (por ejemplo <x-manual.ruta :items="['Informes']" />) y aparecen sus opciones.</x-manual.paso>
    <x-manual.paso n="2" titulo="Elija la opción">La opción en la que está queda resaltada en azul.</x-manual.paso>
    <x-manual.paso n="3" titulo="En el celular">El menú se esconde: ábralo con el botón ☰ de arriba a la izquierda.</x-manual.paso>
    <x-manual.nota tipo="tip" titulo="Atajo: Ctrl + K">
        En cualquier pantalla presione <x-manual.boton>Ctrl</x-manual.boton> + <x-manual.boton>K</x-manual.boton>,
        escriba parte del nombre de un módulo (por ejemplo «cartera») y presione <x-manual.boton>Enter</x-manual.boton>. Llega directo sin buscar en el menú.
    </x-manual.nota>
</x-manual.seccion>

<x-manual.seccion id="notificaciones" titulo="La campana de notificaciones" icono="🔔">
    <p>Arriba a la derecha está la campana. El número rojo indica avisos sin leer: una venta de uniformes por facturar,
       una suplencia asignada, una PQRS nueva, una caracterización de PIAR, etc.</p>
    <p>Al hacer clic se abre la lista; cada aviso lleva directo a la pantalla donde hay que actuar.
       <x-manual.boton>Marcar todas leídas</x-manual.boton> las limpia.</p>
</x-manual.seccion>

<x-manual.seccion id="anio" titulo="El año con el que trabaja el portal" icono="🗓️">
    <p>Todo lo académico (notas, observaciones, boletines, PIAR, salvavidas) trabaja sobre el <strong>año académico activo</strong>,
       que se ve en el menú: <x-manual.ruta :items="['Panel de Control', 'Año académico 2026']" />.</p>
    <x-manual.nota tipo="efecto">
        El año <strong>no</strong> cambia solo el 1 de enero. Cambia cuando rectoría hace el cierre de año.
        Así se pueden terminar habilitaciones y matrículas con calma. Ver <a href="{{ route('manual.capitulo', 'anio-academico') }}" class="font-semibold underline">Año académico y cierre</a>.
    </x-manual.nota>
</x-manual.seccion>

<x-manual.seccion id="manual" titulo="Este manual" icono="📘">
    <p>Cada capítulo explica un módulo con la misma estructura:</p>
    <div class="grid sm:grid-cols-3 gap-3 my-3 text-sm">
        <div class="p-4 rounded-xl bg-blue-50"><p class="font-bold">1. Para qué sirve</p><p class="text-gray-600">La idea general, con un diagrama.</p></div>
        <div class="p-4 rounded-xl bg-violet-50"><p class="font-bold">2. Qué se configura</p><p class="text-gray-600">Dónde se cambia y qué cambia en el portal.</p></div>
        <div class="p-4 rounded-xl bg-emerald-50"><p class="font-bold">3. Paso a paso</p><p class="text-gray-600">Las tareas más comunes.</p></div>
    </div>
    <p>Los recuadros de colores le ayudan a ubicarse:</p>
    <x-manual.nota tipo="efecto">Lo que cambia en el portal cuando usted modifica algo.</x-manual.nota>
    <x-manual.nota tipo="auto">Lo que el portal hace por su cuenta, sin que nadie lo active.</x-manual.nota>
    <x-manual.nota tipo="ojo">Lo que conviene revisar antes de hacer un cambio.</x-manual.nota>
    <p>Cuando el portal cambia, el capítulo se actualiza y el cambio queda en <a href="{{ route('manual.novedades') }}" class="text-blue-700 font-semibold hover:underline">Qué ha cambiado</a>.</p>
</x-manual.seccion>
