<x-manual.seccion id="idea" titulo="Para qué sirve" icono="💡">
    <p>Controla los <strong>uniformes</strong>: lo que se compra a proveedores, lo que se vende a estudiantes y lo que se entrega como dotación.</p>
    <div class="my-5 flex flex-wrap items-center justify-center gap-3 text-center">
        <div class="px-6 py-4 rounded-2xl bg-emerald-100 text-emerald-900"><p class="text-xs uppercase font-bold">Compras</p><p class="text-2xl">📥</p></div>
        <span class="text-3xl font-bold text-gray-400">−</span>
        <div class="px-6 py-4 rounded-2xl bg-blue-100 text-blue-900"><p class="text-xs uppercase font-bold">Ventas</p><p class="text-2xl">🧾</p></div>
        <span class="text-3xl font-bold text-gray-400">=</span>
        <div class="px-6 py-4 rounded-2xl bg-amber-100 text-amber-900"><p class="text-xs uppercase font-bold">Stock</p><p class="text-2xl">👕</p></div>
    </div>
    <x-manual.nota tipo="auto">El stock no se escribe a mano: se calcula siempre así. Anular una venta devuelve las prendas al stock. Se avisa stock bajo con 2 unidades o menos.</x-manual.nota>
</x-manual.seccion>

<x-manual.seccion id="venta" titulo="Hacer una venta" icono="🧾">
    <x-manual.paso n="1" titulo="Nueva venta"><x-manual.ruta :items="['Inventario', 'Nueva venta']" />. Se busca al estudiante por nombre o código.</x-manual.paso>
    <x-manual.paso n="2" titulo="Agregar prendas">Por búsqueda o con la cámara como lector de código de barras.</x-manual.paso>
    <x-manual.paso n="3" titulo="Guardar">El número de venta es consecutivo. El precio sale de la lista oficial; la secretaría no lo puede cambiar.</x-manual.paso>
    <x-manual.nota tipo="auto" titulo="Descuento por uniforme completo">
        Por cada chaqueta + pantalón de sudadera + camiseta + pantaloneta de la <strong>misma talla</strong>, el portal cobra el precio del uniforme completo de esa talla. Se ve en vivo al hacer la venta.
    </x-manual.nota>
    <x-manual.nota tipo="info">Los docentes de Educación Física reciben su uniforme como <strong>dotación</strong>, sin cobro.</x-manual.nota>
</x-manual.seccion>

<x-manual.seccion id="facturar" titulo="Facturar, cambios y devoluciones" icono="🔁">
    <x-manual.flujo :pasos="[
        ['🧾', 'Venta', 'Nace «por facturar» y avisa a Admin/SuperAd.'],
        ['📑', 'Uniformes a facturar', 'Admin la factura (contador rojo en el menú).'],
    ]" />
    <x-manual.ajustes titulo="Cambios y devoluciones" :filas="[
        ['Venta sin facturar', 'Inventario → Devoluciones y cambios', 'Se puede cancelar (devolución completa) o cambiar prendas, con diferencia de dinero.'],
        ['Venta ya facturada', 'Inventario → Devoluciones y cambios', 'Solo cambio por prendas del mismo valor; nunca se cancela.'],
    ]" />
</x-manual.seccion>

<x-manual.seccion id="configurar" titulo="Qué se puede configurar" icono="🎛️">
    <x-manual.ajustes :filas="[
        ['Precios de venta', 'Inventario → Precios y costos (SuperAd / Admin)', 'El precio de cada prenda según la resolución de costos. Muestra el último costo de compra, la ganancia y el margen.'],
        ['Productos', 'Inventario → Productos', 'Catálogo de prendas por talla.'],
        ['Compras', 'Inventario → Compras', 'Entrada de prendas con su factura y costo.'],
        ['Solicitudes de compra', 'Inventario → Solicitudes de compra', 'Pedidos para autorizar; el número amarillo indica pendientes.'],
        ['Proveedores', 'Inventario → Proveedores', 'A quién se compra.'],
    ]" />
</x-manual.seccion>
