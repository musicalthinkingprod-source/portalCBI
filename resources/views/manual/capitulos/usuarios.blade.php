<x-manual.seccion id="idea" titulo="Para qué sirve" icono="💡">
    <p>Cada persona del colegio entra con un <strong>usuario</strong>, una <strong>contraseña</strong> y un <strong>perfil</strong>.
       El perfil decide qué ve en el menú y qué puede guardar (ver <a href="{{ route('manual.capitulo', 'bienvenida') }}#perfiles" class="text-blue-700 font-semibold hover:underline">los perfiles</a>).</p>
    <p>En los docentes el perfil es su código de empleado (por ejemplo DOC012): así el portal sabe qué materias y cursos tiene.</p>
</x-manual.seccion>

<x-manual.seccion id="crear" titulo="Crear o quitar un usuario" icono="➕">
    <x-manual.paso n="1" titulo="Entrar"><x-manual.ruta :items="['Panel de Control', 'Gestión de usuarios']" /></x-manual.paso>
    <x-manual.paso n="2" titulo="Crear">Usuario (hasta 25 letras), contraseña (mínimo 4) y perfil. La contraseña se guarda cifrada: nadie la puede ver, solo cambiarla.</x-manual.paso>
    <x-manual.paso n="3" titulo="Docentes">En la misma pantalla se registra al docente y se activa o desactiva. Un docente inactivo deja de aparecer en las listas para asignar.</x-manual.paso>
    <x-manual.nota tipo="ojo" titulo="Claves de los docentes">
        Las claves de los docentes siguen un esquema acordado con sistemas que no es solo la cédula (algunos estudiantes descubrieron las claves cuando eran la cédula).
        Para crear o restablecer la clave de un docente, pídalo a sistemas.
    </x-manual.nota>
</x-manual.seccion>

<x-manual.seccion id="efectos" titulo="Qué cambia al cambiar un perfil" icono="🔁">
    <x-manual.nota tipo="efecto">
        El menú y los permisos cambian desde el siguiente clic de esa persona. Si a un docente le cambia el código, sus asignaciones siguen con el código anterior: hay que moverlas en <x-manual.ruta :items="['Panel de Control', 'Asignaciones']" />.
    </x-manual.nota>
</x-manual.seccion>
