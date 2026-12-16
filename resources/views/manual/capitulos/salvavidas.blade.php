<x-manual.seccion id="idea" titulo="Para qué sirve" icono="💡">
    <p>El <strong>salvavidas</strong> es material de refuerzo (un Google Site por materia y grado) que el docente asigna a los estudiantes que lo necesitan.
       La familia lo ve en su portal con el enlace directo.</p>
    <x-manual.flujo :pasos="[
        ['⬆️', 'Ventana V', 'El docente marca a quién le asigna salvavidas.'],
        ['💾', 'Guardar salvavidas', 'Queda el listado por materia y período.'],
        ['🏊', 'Ventana S', 'La familia ve el salvavidas y abre el enlace.'],
    ]" />
</x-manual.seccion>

<x-manual.seccion id="como" titulo="Cómo lo asigna el docente" icono="✏️">
    <x-manual.paso n="1" titulo="Entrar"><x-manual.ruta :items="['Trabajo Docente', 'Salvavidas']" /></x-manual.paso>
    <x-manual.paso n="2" titulo="Elegir materia, curso y período">Solo se puede guardar en los períodos con la ventana V abierta.</x-manual.paso>
    <x-manual.paso n="3" titulo="Marcar estudiantes">Marque o desmarque y presione <x-manual.boton>💾 Guardar salvavidas</x-manual.boton>. Los desmarcados se quitan.</x-manual.paso>
</x-manual.seccion>

<x-manual.seccion id="configurar" titulo="Qué se puede configurar" icono="🎛️">
    <x-manual.ajustes :filas="[
        ['Cuándo asignan los docentes', 'Panel de Control → Fechas → <strong>V1…V4</strong>', 'Abre o cierra la asignación de salvavidas.'],
        ['Cuándo lo ven las familias', 'Panel de Control → Fechas → <strong>S1…S4</strong>', 'Muestra u oculta «Salvavidas» en el portal de padres.'],
        ['Revisar los Google Sites', 'Salvavidas → Links de Google Sites', 'Lista un enlace por materia y grado para revisar el contenido.'],
        ['Seguimiento', 'Informes → Reporte salvavidas', 'Lista de estudiantes con salvavidas: materia, período y docente que lo asignó. Se filtra por año, período, curso o nombre.'],
    ]" />
    <x-manual.nota tipo="info">En preescolar el enlace usa el código de la materia sin el 100 (por ejemplo Pre-Matemáticas 101 → 1).</x-manual.nota>
    <x-manual.nota tipo="efecto">Una <a href="{{ route('manual.capitulo', 'retencion') }}" class="underline font-semibold">retención de boletines</a> también oculta el salvavidas a esa familia.</x-manual.nota>
</x-manual.seccion>
