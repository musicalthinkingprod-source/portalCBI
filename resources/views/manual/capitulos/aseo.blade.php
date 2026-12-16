<x-manual.seccion id="idea" titulo="Para qué sirve" icono="💡">
    <p>Controla los <strong>elementos de aseo e insumos</strong>: se compran a proveedores y se entregan a las dependencias del colegio
       (cocina, servicios generales, salones…). No se venden.</p>
    <x-manual.flujo :pasos="[
        ['🛒', 'Solicitud', 'Se pide la compra y se autoriza.'],
        ['📥', 'Compra', 'Entra al inventario.'],
        ['📤', 'Entrega', 'Sale hacia una dependencia, con acta.'],
    ]" />
    <x-manual.nota tipo="auto">Stock = compras − entregas. Se calcula solo.</x-manual.nota>
</x-manual.seccion>

<x-manual.seccion id="pantallas" titulo="Las pantallas" icono="🧩">
    <x-manual.ajustes :filas="[
        ['Informe aseo', 'Aseo e insumos → Informe aseo', 'Stock de cada elemento y movimiento; se puede imprimir.'],
        ['Entregar a dependencia', 'Aseo e insumos → Entregar a dependencia', 'Registra la salida con el acta de entrega.'],
        ['Compras', 'Aseo e insumos → Compras', 'Entrada de elementos con su costo.'],
        ['Solicitudes de compra', 'Aseo e insumos → Solicitudes de compra', 'Pedidos para autorizar e imprimir.'],
        ['Elementos, dependencias y proveedores', 'Aseo e insumos', 'Los catálogos.'],
    ]" />
</x-manual.seccion>
