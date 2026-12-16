<x-manual.seccion id="entrar" titulo="Cómo entra la familia" icono="🔑">
    <p>La familia no tiene usuario y contraseña: entra con <strong>la cédula</strong> de la madre, el padre o el acudiente
       y <strong>el código</strong> del estudiante. Las cédulas deben coincidir con las de la ficha del estudiante.</p>
    <x-manual.nota tipo="tip">Si una familia no puede entrar, lo primero es revisar que su cédula esté bien escrita en la ficha del estudiante.</x-manual.nota>
</x-manual.seccion>

<x-manual.seccion id="opciones" titulo="Lo que ve y qué lo controla" icono="🧭">
    <div class="overflow-x-auto my-4">
        <table class="w-full text-sm">
            <thead><tr class="text-left text-xs uppercase text-gray-400 border-b"><th class="py-2 pr-3">Opción</th><th class="py-2 pr-3">Cuándo está abierta</th><th class="py-2">Se bloquea por</th></tr></thead>
            <tbody class="divide-y divide-gray-100">
                @foreach([
                    ['📋 Consultar promedios', 'Desde que empieza B1', 'Deuda > $100.000 · retención'],
                    ['📝 Boletines', 'Ventana B del período', 'Deuda > $100.000 · retención'],
                    ['🏊 Salvavidas', 'Ventana S', 'Retención'],
                    ['📌 Recuperaciones', 'Ventana D', 'Retención'],
                    ['📅 Asistencia', 'Siempre', '—'],
                    ['📝 Registro de inasistencia', 'Siempre', '—'],
                    ['🗣️ English Acquisition', 'Siempre', '—'],
                    ['📆 Calendario académico', 'Siempre', '—'],
                    ['📢 Circulares', 'Siempre (solo las publicadas)', '—'],
                    ['📖 Agenda Estudiantil Virtual', 'Siempre', '—'],
                    ['📁 Documentación', 'Siempre', '—'],
                    ['📊 Estado de cuenta', 'Siempre', '—'],
                    ['🗓 Atención a padres · 🗺️ Conducto regular', 'Siempre', '—'],
                ] as [$o, $c, $b])
                <tr><td class="py-2 pr-3 font-semibold text-gray-800">{{ $o }}</td><td class="py-2 pr-3 text-gray-600">{{ $c }}</td><td class="py-2 text-red-700">{{ $b }}</td></tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <x-manual.nota tipo="auto">
        El portal de padres también avisa de las anotaciones de la agenda sin leer y de las inasistencias que aún se pueden justificar.
    </x-manual.nota>
    <x-manual.nota tipo="efecto">
        Las ventanas se configuran en <a href="{{ route('manual.capitulo', 'fechas') }}" class="underline font-semibold">Fechas</a>,
        las retenciones en <a href="{{ route('manual.capitulo', 'retencion') }}" class="underline font-semibold">Retención de boletines</a>
        y las excepciones a la deuda en <a href="{{ route('manual.capitulo', 'pagos-cartera') }}" class="underline font-semibold">Exenciones</a>.
    </x-manual.nota>
</x-manual.seccion>

<x-manual.seccion id="pqrs" titulo="PQRS desde el portal" icono="📨">
    <p>Desde su portal la familia radica PQRS con el formulario ya lleno con sus datos, y consulta el estado y la respuesta.
       Ver <a href="{{ route('manual.capitulo', 'pqrs') }}" class="text-blue-700 font-semibold hover:underline">PQRS</a>.</p>
</x-manual.seccion>
