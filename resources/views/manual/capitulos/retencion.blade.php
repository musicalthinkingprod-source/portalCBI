<x-manual.seccion id="idea" titulo="Para qué sirve" icono="💡">
    <p>Una <strong>retención</strong> bloquea a una familia la consulta de <strong>boletines, promedios, salvavidas y recuperaciones</strong>
       hasta que resuelva un pendiente con un área. La familia ve con quién comunicarse y el correo.</p>
</x-manual.seccion>

<x-manual.seccion id="tipos" titulo="Tipos de retención y quién los maneja" icono="🏷️">
    <div class="grid sm:grid-cols-2 gap-3 my-4">
        @foreach(\App\Http\Controllers\RetencionBoletinController::TIPOS as $t)
        <div class="p-4 rounded-2xl bg-gray-50 border border-gray-100">
            <p class="font-bold text-gray-900">🔒 {{ $t['label'] }}</p>
            <p class="text-sm text-gray-600">✉️ {{ $t['correo'] }}</p>
            <p class="text-xs mt-2">Pueden activarla: <x-manual.perfiles :lista="$t['perfiles']" /></p>
        </div>
        @endforeach
    </div>
</x-manual.seccion>

<x-manual.seccion id="como" titulo="Retener o liberar" icono="🪜">
    <x-manual.paso n="1" titulo="Entrar"><x-manual.ruta :items="['Panel de Control', 'Retención de boletines']" /></x-manual.paso>
    <x-manual.paso n="2" titulo="Retener">Busque al estudiante, elija el tipo y escriba el motivo.</x-manual.paso>
    <x-manual.paso n="3" titulo="Liberar">Cuando se resuelve, quite la retención: la familia vuelve a ver todo de inmediato.</x-manual.paso>
    <x-manual.nota tipo="efecto">
        La retención también marca al estudiante como retenido en su ficha (sirve para buscar retenidos) y se tiene en cuenta en las órdenes de matrícula.
        La de cartera solo frena la matrícula si de verdad hay saldo pendiente.
    </x-manual.nota>
    <x-manual.nota tipo="info">Aparte de la retención, el portal bloquea boletín y promedios a quien debe más de $100.000, salvo que tenga
        <a href="{{ route('manual.capitulo', 'pagos-cartera') }}" class="underline font-semibold">exención de cartera</a>.</x-manual.nota>
</x-manual.seccion>
