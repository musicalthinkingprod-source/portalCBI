<x-manual.seccion id="idea" titulo="Para qué sirve" icono="💡">
    <p>Todo lo financiero de cada estudiante se resume en una cuenta sencilla:</p>
    <div class="my-5 flex flex-wrap items-center justify-center gap-3 text-center">
        <div class="px-6 py-4 rounded-2xl bg-violet-100 text-violet-900"><p class="text-xs uppercase font-bold">Facturado</p><p class="text-2xl">🧾</p></div>
        <span class="text-3xl font-bold text-gray-400">−</span>
        <div class="px-6 py-4 rounded-2xl bg-emerald-100 text-emerald-900"><p class="text-xs uppercase font-bold">Pagado</p><p class="text-2xl">💳</p></div>
        <span class="text-3xl font-bold text-gray-400">=</span>
        <div class="px-6 py-4 rounded-2xl bg-red-100 text-red-900"><p class="text-xs uppercase font-bold">Saldo</p><p class="text-2xl">📊</p></div>
    </div>
    <p>Si el saldo es positivo, el estudiante debe; si es negativo, tiene saldo a favor (anticipo).</p>
    <x-manual.nota tipo="efecto" titulo="El saldo tiene consecuencias en el portal">
        <ul class="list-disc ml-5 space-y-1">
            <li>Con deuda mayor a <strong>$100.000</strong> la familia no ve boletines ni promedios en su portal.</li>
            <li>Tampoco sale en la impresión masiva de promedios (salvo el modo habilitaciones).</li>
            <li>El saldo aparece en la orden de matrícula.</li>
        </ul>
        Una <strong>exención</strong> (ver abajo) levanta el bloqueo del portal de padres.
    </x-manual.nota>
</x-manual.seccion>

<x-manual.seccion id="facturar" titulo="Facturar" icono="🧾">
    <x-manual.ajustes titulo="Tres formas de facturar" :filas="[
        ['Una factura', 'Control de Pagos → Facturación', 'Se crea, edita o borra a mano.'],
        ['Facturación automática', 'Control de Pagos → Facturación automática', 'Para un mes y concepto: toma a cada estudiante con pensión, transporte o nivelación y su valor. Muestra una vista previa, no repite a quien ya está facturado ese mes, y crea un lote que se puede eliminar completo.'],
        ['Importar desde Excel', 'Facturación → Importar', 'Carga un lote de facturas; también se puede eliminar el lote completo.'],
    ]" />
</x-manual.seccion>

<x-manual.seccion id="pagos" titulo="Registrar pagos" icono="💳">
    <p><x-manual.ruta :items="['Control de Pagos', 'Pagos']" />: un pago a la vez, o importados desde Excel por lotes (cada lote se puede eliminar si se cargó mal).</p>
    <p><x-manual.ruta :items="['Control de Pagos', 'Consultar estudiante']" /> muestra la cuenta completa de un estudiante: facturas, pagos y seguimientos.</p>
</x-manual.seccion>

<x-manual.seccion id="cartera" titulo="Cartera: quién debe" icono="🔴">
    <x-manual.ajustes titulo="Informes de cartera" :filas="[
        ['Informe de cartera', 'Control de Pagos → Informe de cartera', 'Total facturado, recaudado y cartera real (solo suma deudas: los anticipos no la reducen), los 10 mayores deudores y el movimiento por mes. Se exporta a Excel.'],
        ['Cartera / Anticipos', 'Control de Pagos → Cartera / Anticipos', 'Lista de deudores y de saldos a favor.'],
        ['Cartera por CC', 'Control de Pagos → Cartera por CC', 'Agrupa por la cédula de quien paga (hermanos juntos), con nombre y celular del titular.'],
        ['Seguimiento de cartera', 'Control de Pagos → Seguimiento cartera', 'Las gestiones de cobro anotadas (llamadas, acuerdos).'],
    ]" />
</x-manual.seccion>

<x-manual.seccion id="exenciones" titulo="Exenciones del portal de padres" icono="🔓">
    <p>Para que una familia con deuda pueda ver boletines y promedios (por ejemplo, porque firmó un acuerdo de pago):</p>
    <x-manual.paso n="1" titulo="Entrar"><x-manual.ruta :items="['Control de Pagos', 'Exenciones portal padres']" /> (SuperAd y Admin).</x-manual.paso>
    <x-manual.paso n="2" titulo="Crear la exención">Código del estudiante, motivo y, si se quiere, fecha de vencimiento. Se puede dejar una nota en el seguimiento de cartera.</x-manual.paso>
    <x-manual.nota tipo="efecto">Mientras la exención esté vigente, la familia ve boletines y promedios aunque deba, y el estudiante entra en la impresión masiva. Al vencer, vuelve el bloqueo solo.</x-manual.nota>
</x-manual.seccion>

<x-manual.seccion id="parametros" titulo="Parámetros de facturación" icono="⚙️">
    <x-manual.ajustes :filas="[
        ['Centros de costos y conceptos', 'Control de Pagos → Parámetros facturación', 'Los conceptos que se pueden facturar.'],
        ['Tarifas de pensión y transporte', 'Parámetros facturación', 'El valor que usa la facturación automática.'],
        ['Pensión, transporte y nivelación por estudiante', 'Parámetros facturación', 'Quién paga qué tarifa: la facturación automática lo toma de aquí.'],
        ['Listado de transporte', 'Parámetros facturación', 'Estudiantes por ruta.'],
        ['Observaciones contables', 'Parámetros facturación', 'Notas por estudiante para tesorería.'],
        ['Plantilla World Office', 'Control de Pagos → Plantilla World Office', 'Datos de la empresa y exportación a Excel para el programa contable.'],
    ]" />
</x-manual.seccion>
