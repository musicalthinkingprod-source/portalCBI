<x-manual.seccion id="idea" titulo="Para qué sirve" icono="💡">
    <p>Lleva la información del personal y resuelve el día a día: quién vino, quién tiene permiso y quién cubre a quién.</p>
    <x-manual.flujo :pasos="[
        ['🕒', 'Asistencia', 'Se registra la llegada de cada docente.'],
        ['📋', 'Permisos', 'Rectoría aprueba permisos e incapacidades.'],
        ['🔄', 'Reemplazos', 'Se asigna quién cubre cada hora.'],
        ['🔔', 'Aviso', 'El docente de reemplazo recibe una notificación.'],
    ]" />
</x-manual.seccion>

<x-manual.seccion id="nomina" titulo="Gestión de personal (nómina)" icono="👥">
    <p><x-manual.ruta :items="['Gestión Personal', 'Gestión de personal']" />: ficha de cada empleado (datos personales, cargo, sueldo básico, EPS, fondo de pensión,
       caja de compensación), con sus <strong>vacaciones</strong> e <strong>incapacidades</strong>. Los retirados se listan aparte.</p>
</x-manual.seccion>

<x-manual.seccion id="asistencia" titulo="Asistencia del personal" icono="🕒">
    <div class="flex flex-wrap gap-2 my-3 text-sm">
        @foreach(\App\Http\Controllers\AsistenciaPersonalController::$estadoLabel as $k => $label)
        <span class="px-3 py-1 rounded-full {{ \App\Http\Controllers\AsistenciaPersonalController::$estadoColor[$k] }}">{{ $label }}</span>
        @endforeach
    </div>
    <x-manual.ajustes titulo="Quién hace qué" :filas="[
        ['Registrar asistencia', 'Asistencia → Registrar personal (SecA)', 'Estado de cada docente en el día. Si tiene un permiso aprobado para ese día, aparece indicado.'],
        ['Ver el estado del día', 'Gestión Personal → Asistencia personal', 'Panel con todos los docentes activos y su estado.'],
        ['Permisos', 'Gestión Personal → Permisos (SuperAd)', 'Permiso, incapacidad, calamidad doméstica o comisión, con fechas.'],
    ]" />
</x-manual.seccion>

<x-manual.seccion id="suplencias" titulo="Reemplazos y suplencias" icono="🔄">
    <x-manual.paso n="1" titulo="Entrar"><x-manual.ruta :items="['Gestión Docente', 'Reemplazos']" /> (Coordinación: <x-manual.ruta :items="['Suplencias', 'Nombrar suplencias']" />).</x-manual.paso>
    <x-manual.paso n="2" titulo="Ver las horas descubiertas">Para cada docente ausente o con permiso aparece su horario del día del ciclo.</x-manual.paso>
    <x-manual.paso n="3" titulo="Escoger el reemplazo">El portal muestra los docentes libres en esa hora, primero los que dictan en ese curso, con cuántas suplencias llevan en el mes.</x-manual.paso>
    <x-manual.nota tipo="efecto">Al asignar, el docente de reemplazo recibe un aviso en la campana y la suplencia aparece en su horario («Mi horario»).</x-manual.nota>
    <x-manual.nota tipo="tip"><x-manual.ruta :items="['Suplencias', 'Suplencias del día']" /> es la lista para imprimir o revisar: quién cubre a quién y a qué hora.</x-manual.nota>
</x-manual.seccion>
