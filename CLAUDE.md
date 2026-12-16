# Reglas del proyecto portalcbi

## Listados de estudiantes

**Todos los listados de estudiantes, sin excepción, deben comenzar con el código del estudiante (`CODIGO`) como primera columna.**

Esto aplica a cualquier tabla, reporte, exportación o vista que muestre filas de estudiantes, incluyendo planillas de notas, asistencia, listados especiales, reportes, boletines, etc.

## Manual del portal (obligatorio mantenerlo al día)

El portal tiene un manual para rectoría en el menú lateral (**📘 Manual**, ruta `/manual`, perfiles SuperAd y Admin).
**Todo cambio que altere cómo funciona, se configura o se ve un módulo debe actualizar el manual en el mismo trabajo**, sin que el usuario lo pida:

1. Ajustar el texto del capítulo en `resources/views/manual/capitulos/{slug}.blade.php` (pasos, qué se configura, qué cambia).
2. En `app/Support/Manual.php`, poner la fecha de hoy en `actualizado` del capítulo y agregar una entrada **al inicio** de `NOVEDADES` (fecha, slug, título corto, una frase).
3. Si es un módulo nuevo: crear el capítulo (registro en `CAPITULOS` + vista) usando los componentes `x-manual.*` (seccion, paso, nota, flujo, ajustes, ruta, boton, perfiles). Si el capítulo depende de un módulo que todavía no está subido al servidor, ponerle `'requiere' => '<nombre de ruta>'`: se oculta solo mientras esa ruta no exista.
4. Si se usan clases de Tailwind nuevas, correr `npm run build`.

Redacción: español sencillo, para una persona no técnica; sin nombres de tablas, código ni contraseñas o esquemas de claves.
