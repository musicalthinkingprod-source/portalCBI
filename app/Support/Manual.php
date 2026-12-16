<?php

namespace App\Support;

/**
 * Manual del portal (menú lateral → 📘 Manual).
 *
 * Registro único de capítulos y novedades. Cada capítulo tiene su contenido en
 * resources/views/manual/capitulos/{slug}.blade.php.
 *
 * REGLA DEL PROYECTO (CLAUDE.md): todo cambio que altere cómo funciona un módulo
 * debe actualizar aquí el capítulo (fecha «actualizado») y agregar una entrada
 * al inicio de NOVEDADES, además de ajustar el texto del capítulo.
 */
class Manual
{
    /** Perfiles que ven el manual. */
    const PERFILES = ['SuperAd', 'Admin'];

    /** Nombre con que la portada saluda a cada usuario (PRINUSERS no guarda nombres). */
    const SALUDOS = ['angelaveg' => 'Angela'];

    const GRUPOS = [
        'inicio' => [
            'titulo' => 'Primeros pasos',
            'icono'  => '🧭',
            'texto'  => 'Cómo está organizado el portal y lo que mueve todo el año.',
            'color'  => 'from-blue-700 to-indigo-700',
            'suave'  => 'bg-blue-50 text-blue-800 border-blue-200',
        ],
        'academico' => [
            'titulo' => 'Académico',
            'icono'  => '📚',
            'texto'  => 'Notas, boletines, promedios, recuperaciones y habilitaciones.',
            'color'  => 'from-emerald-600 to-teal-700',
            'suave'  => 'bg-emerald-50 text-emerald-800 border-emerald-200',
        ],
        'convivencia' => [
            'titulo' => 'Convivencia y bienestar',
            'icono'  => '🤝',
            'texto'  => 'Agenda virtual, asistencia, PIAR, PQRS y vigilancias.',
            'color'  => 'from-amber-500 to-orange-600',
            'suave'  => 'bg-amber-50 text-amber-800 border-amber-200',
        ],
        'admisiones' => [
            'titulo' => 'Admisiones y matrículas',
            'icono'  => '🎒',
            'texto'  => 'Desde que un aspirante se inscribe hasta que firma la matrícula.',
            'color'  => 'from-pink-600 to-rose-700',
            'suave'  => 'bg-pink-50 text-pink-800 border-pink-200',
        ],
        'administrativo' => [
            'titulo' => 'Administrativo y financiero',
            'icono'  => '💼',
            'texto'  => 'Pagos, cartera, personal e inventarios.',
            'color'  => 'from-violet-600 to-purple-700',
            'suave'  => 'bg-violet-50 text-violet-800 border-violet-200',
        ],
        'comunicaciones' => [
            'titulo' => 'Comunicaciones y familias',
            'icono'  => '📣',
            'texto'  => 'Circulares, documentos, calendario y lo que ven los padres.',
            'color'  => 'from-sky-600 to-cyan-700',
            'suave'  => 'bg-sky-50 text-sky-800 border-sky-200',
        ],
        'sistema' => [
            'titulo' => 'Sistema',
            'icono'  => '🛠️',
            'texto'  => 'Usuarios, perfiles y copias de seguridad.',
            'color'  => 'from-slate-600 to-gray-800',
            'suave'  => 'bg-slate-50 text-slate-800 border-slate-200',
        ],
    ];

    /**
     * slug => [grupo, título, ícono, resumen, menú (camino en el menú lateral),
     *          quién lo usa, actualizado (Y-m-d), palabras extra para el buscador]
     */
    const CAPITULOS = [
        // ── Primeros pasos ──────────────────────────────────────────────────
        'bienvenida' => [
            'grupo' => 'inicio', 'titulo' => 'Cómo está organizado el portal', 'icono' => '🗺️',
            'resumen' => 'El menú lateral, los perfiles, el buscador rápido y las notificaciones.',
            'menu' => ['Menú lateral'], 'quien' => ['Todos'],
            'actualizado' => '2026-12-16', 'claves' => 'perfil perfiles menu ctrl k buscar notificaciones campana inicio dashboard',
        ],
        'fechas' => [
            'grupo' => 'inicio', 'titulo' => 'Fechas: el reloj del año', 'icono' => '📅',
            'resumen' => 'Las ventanas que abren y cierran notas, observaciones, boletines, salvavidas y recuperaciones.',
            'menu' => ['Panel de Control', 'Fechas'], 'quien' => ['SuperAd'],
            'actualizado' => '2026-12-16', 'claves' => 'ventana abrir cerrar N O V D S B F R periodo control de fechas',
        ],
        'anio-academico' => [
            'requiere' => 'admin.anio-academico',
            'grupo' => 'inicio', 'titulo' => 'Año académico y cierre de año', 'icono' => '🔄',
            'resumen' => 'Qué año está trabajando el portal y cómo se pasa al siguiente.',
            'menu' => ['Panel de Control', 'Año académico'], 'quien' => ['SuperAd'],
            'actualizado' => '2026-12-16', 'claves' => 'cierre promover egresado retirado 2027 año nuevo',
        ],

        // ── Académico ───────────────────────────────────────────────────────
        'notas' => [
            'grupo' => 'academico', 'titulo' => 'Notas y planillas', 'icono' => '📝',
            'resumen' => 'Cómo califican los docentes, la planilla ponderada y los informes de digitación.',
            'menu' => ['Trabajo Docente', 'Notas'], 'quien' => ['Docentes', 'SuperAd', 'Admin'],
            'actualizado' => '2026-12-16', 'claves' => 'calificar planilla ponderada procedimental cognitivo actitudinal digitacion ciclos',
        ],
        'observaciones' => [
            'grupo' => 'academico', 'titulo' => 'Observaciones del período', 'icono' => '🗒️',
            'resumen' => 'Lo que escribe cada director de grupo en el boletín.',
            'menu' => ['Trabajo Docente', 'Observaciones'], 'quien' => ['Directores de grupo', 'SuperAd', 'Admin'],
            'actualizado' => '2026-12-16', 'claves' => 'director grupo boletin comentario',
        ],
        'boletines-promedios' => [
            'grupo' => 'academico', 'titulo' => 'Boletines e informe de promedios', 'icono' => '📋',
            'resumen' => 'Ver, imprimir uno a uno o en bloque, y qué decide la observación final.',
            'menu' => ['Comunicaciones', 'Boletines'], 'quien' => ['SuperAd', 'Admin', 'Secretarías', 'Coordinación', 'Directores'],
            'actualizado' => '2026-12-16', 'claves' => 'imprimir pdf masivo promedio final promovido ponderacion habilitaciones guardar',
        ],
        'observaciones-finales' => [
            'grupo' => 'academico', 'titulo' => 'Observaciones finales', 'icono' => '🏁',
            'resumen' => 'Cambiar la redacción del recuadro final del informe de promedios sin tocar código.',
            'menu' => ['Comunicaciones', 'Observaciones finales'], 'quien' => ['SuperAd', 'Admin', 'COR001'],
            'actualizado' => '2026-12-16', 'claves' => 'felicitaciones promovido texto frase redaccion',
        ],
        'habilitaciones' => [
            'grupo' => 'academico', 'titulo' => 'Habilitaciones', 'icono' => '🎯',
            'resumen' => 'La lista de quién debe habilitar, cómo se marca H / N y qué genera.',
            'menu' => ['Trabajo Docente', 'Habilitaciones'], 'quien' => ['SuperAd', 'Admin', 'COR001'],
            'actualizado' => '2026-12-16', 'claves' => 'habilito no habilito compromiso academico pendiente excel reporte',
        ],
        'recuperaciones' => [
            'grupo' => 'academico', 'titulo' => 'Recuperaciones', 'icono' => '📌',
            'resumen' => 'Quién puede recuperar, el tablero de franjas y cómo se registra el resultado.',
            'menu' => ['Trabajo Docente', 'Recuperaciones'], 'quien' => ['Docentes', 'SuperAd', 'Admin'],
            'actualizado' => '2026-12-16', 'claves' => 'derroteros sustentacion franja tablero recupero intermedio',
        ],
        'salvavidas' => [
            'grupo' => 'academico', 'titulo' => 'Salvavidas', 'icono' => '🏊',
            'resumen' => 'Material de refuerzo que el docente asigna y la familia consulta.',
            'menu' => ['Trabajo Docente', 'Salvavidas'], 'quien' => ['Docentes', 'SuperAd', 'Admin', 'COR001'],
            'actualizado' => '2026-12-16', 'claves' => 'google sites refuerzo',
        ],
        'english-acq' => [
            'grupo' => 'academico', 'titulo' => 'English Acquisition', 'icono' => '🗣️',
            'resumen' => 'La nota por bajadas (60 %) más el proyecto (40 %).',
            'menu' => ['Trabajo Docente', 'English Acquisition'], 'quien' => ['Docentes', 'SuperAd'],
            'actualizado' => '2026-12-16', 'claves' => 'ingles bajadas proyecto acquisition',
        ],
        'correccion-notas' => [
            'grupo' => 'academico', 'titulo' => 'Corrección de notas', 'icono' => '🔧',
            'resumen' => 'Cuando un docente necesita cambiar una nota con el período ya cerrado.',
            'menu' => ['Gestión Docente', 'Corrección de notas'], 'quien' => ['Docentes', 'Orientación', 'SuperAd', 'Admin'],
            'actualizado' => '2026-12-16', 'claves' => 'solicitud aprobar rechazar cambiar nota',
        ],
        'retencion' => [
            'grupo' => 'academico', 'titulo' => 'Retención de boletines', 'icono' => '🔒',
            'resumen' => 'Bloquear a una familia la consulta de boletines y promedios por un pendiente.',
            'menu' => ['Panel de Control', 'Retención de boletines'], 'quien' => ['SuperAd', 'COR001', 'COR002'],
            'actualizado' => '2026-12-16', 'claves' => 'retener bloquear cartera rectoria convivencia',
        ],
        'organizacion-academica' => [
            'grupo' => 'academico', 'titulo' => 'Asignaciones, directores, grupos y horarios', 'icono' => '🧩',
            'resumen' => 'Quién dicta qué, a qué curso, en qué grupo especial y a qué hora.',
            'menu' => ['Panel de Control', 'Asignaciones'], 'quien' => ['SuperAd'],
            'actualizado' => '2026-12-16', 'claves' => 'asignacion carga docente director grupo listados especiales proyecto artes musica horario',
        ],
        'certificados' => [
            'grupo' => 'academico', 'titulo' => 'Certificados e informes anteriores', 'icono' => '📜',
            'resumen' => 'Certificados de notas y consulta de informes de años pasados.',
            'menu' => ['Informes', 'Certificados de notas'], 'quien' => ['SuperAd', 'Admin', 'Secretaría académica'],
            'actualizado' => '2026-12-16', 'claves' => 'certificado consolidado años anteriores',
        ],

        // ── Convivencia y bienestar ────────────────────────────────────────
        'agenda' => [
            'grupo' => 'convivencia', 'titulo' => 'Agenda Estudiantil Virtual', 'icono' => '📖',
            'resumen' => 'Las anotaciones del día a día que la familia lee y confirma.',
            'menu' => ['Agenda Estudiantil Virtual'], 'quien' => ['Docentes', 'Coordinación', 'Orientación', 'SuperAd'],
            'actualizado' => '2026-12-16', 'claves' => 'bitacora anotacion tarea categoria plantilla acuse',
        ],
        'asistencia' => [
            'requiere' => 'inasistencias.index',
            'grupo' => 'convivencia', 'titulo' => 'Asistencia, llamadas e inasistencias', 'icono' => '📅',
            'resumen' => 'Registro diario, llamada a la familia y justificación de ausencias.',
            'menu' => ['Asistencia'], 'quien' => ['Secretarías', 'Coordinación', 'SuperAd', 'Admin'],
            'actualizado' => '2026-12-16', 'claves' => 'ausente excusa salida anticipada llamada permiso incapacidad justificar',
        ],
        'piar' => [
            'grupo' => 'convivencia', 'titulo' => 'PIAR', 'icono' => '🧠',
            'resumen' => 'Plan de ajustes para estudiantes con diagnóstico: anexos, etapas y plan casero.',
            'menu' => ['PIAR'], 'quien' => ['Orientación', 'Docentes', 'SuperAd', 'Admin'],
            'actualizado' => '2026-12-16', 'claves' => 'ajustes razonables caracterizacion plan casero anexo inclusion',
        ],
        'pqrs' => [
            'requiere' => 'pqrs.index',
            'grupo' => 'convivencia', 'titulo' => 'PQRS', 'icono' => '📨',
            'resumen' => 'Peticiones, quejas y reclamos de las familias, con plazos en días hábiles.',
            'menu' => ['PQRS'], 'quien' => ['SuperAd', 'Admin', 'Coordinación', 'Responsables'],
            'actualizado' => '2026-12-16', 'claves' => 'peticion queja reclamo sugerencia felicitacion denuncia responsable',
        ],
        'vigilancias' => [
            'grupo' => 'convivencia', 'titulo' => 'Vigilancias', 'icono' => '🗺️',
            'resumen' => 'Qué docente cuida qué zona en cada descanso, con mapa.',
            'menu' => ['Vigilancias'], 'quien' => ['SuperAd', 'Coordinación de Convivencia', 'Docentes'],
            'actualizado' => '2026-12-16', 'claves' => 'descanso zona mapa turno',
        ],

        // ── Admisiones y matrículas ─────────────────────────────────────────
        'admisiones' => [
            'grupo' => 'admisiones', 'titulo' => 'Admisiones', 'icono' => '📝',
            'resumen' => 'Aspirantes, examen de admisión, entrevista y decisión de rectoría.',
            'menu' => ['Admisiones'], 'quien' => ['SuperAd', 'Admin', 'Secretarías', 'Orientación'],
            'actualizado' => '2026-12-16', 'claves' => 'aspirante examen entrevista omr claves rectoria balance',
        ],
        'matriculas' => [
            'grupo' => 'admisiones', 'titulo' => 'Matrículas', 'icono' => '✍️',
            'resumen' => 'Órdenes de matrícula, documentos de la familia, autorización y firma.',
            'menu' => ['Matrículas'], 'quien' => ['SuperAd', 'Admin', 'Secretarías'],
            'actualizado' => '2026-12-16', 'claves' => 'orden contrato pagare firma documentos codigo antiguos nuevos compromisos',
        ],

        // ── Administrativo y financiero ────────────────────────────────────
        'pagos-cartera' => [
            'grupo' => 'administrativo', 'titulo' => 'Pagos, facturación y cartera', 'icono' => '💳',
            'resumen' => 'Facturar, registrar pagos, ver quién debe y dar exenciones.',
            'menu' => ['Control de Pagos'], 'quien' => ['SuperAd', 'Admin', 'Contabilidad', 'Secretaría académica'],
            'actualizado' => '2026-12-16', 'claves' => 'factura pension transporte deuda saldo exencion world office parametros',
        ],
        'personal' => [
            'grupo' => 'administrativo', 'titulo' => 'Gestión de personal', 'icono' => '👥',
            'resumen' => 'Nómina, asistencia del personal, permisos y suplencias.',
            'menu' => ['Gestión Personal'], 'quien' => ['SuperAd', 'Admin', 'Coordinación'],
            'actualizado' => '2026-12-16', 'claves' => 'nomina empleado vacaciones incapacidad permiso reemplazo suplencia',
        ],
        'inventario' => [
            'grupo' => 'administrativo', 'titulo' => 'Inventario de uniformes', 'icono' => '👕',
            'resumen' => 'Ventas, compras, cambios, precios y facturación de uniformes.',
            'menu' => ['Inventario'], 'quien' => ['SuperAd', 'Admin', 'Secretarías'],
            'actualizado' => '2026-12-16', 'claves' => 'uniforme venta compra stock precio talla sudadera',
        ],
        'aseo' => [
            'grupo' => 'administrativo', 'titulo' => 'Aseo e insumos', 'icono' => '🧴',
            'resumen' => 'Compras de aseo y entregas a cada dependencia.',
            'menu' => ['Aseo e insumos'], 'quien' => ['SuperAd', 'Admin', 'Secretarías'],
            'actualizado' => '2026-12-16', 'claves' => 'insumos dependencia entrega',
        ],

        // ── Comunicaciones y familias ──────────────────────────────────────
        'circulares-documentos' => [
            'grupo' => 'comunicaciones', 'titulo' => 'Circulares, documentos y calendario', 'icono' => '📢',
            'resumen' => 'Publicar circulares, documentos para familias y eventos del calendario.',
            'menu' => ['Comunicaciones'], 'quien' => ['SuperAd', 'Admin', 'Orientación', 'Coordinación'],
            'actualizado' => '2026-12-16', 'claves' => 'circular publicar borrador pdf documentacion evento calendario',
        ],
        'portal-padres' => [
            'grupo' => 'comunicaciones', 'titulo' => 'Lo que ve la familia', 'icono' => '👨‍👩‍👧',
            'resumen' => 'Cómo entran los padres y qué controla cada opción de su portal.',
            'menu' => ['Portal de padres'], 'quien' => ['Familias'],
            'actualizado' => '2026-12-16', 'claves' => 'padres acudiente cedula codigo bloqueo deuda',
        ],

        // ── Sistema ────────────────────────────────────────────────────────
        'usuarios' => [
            'grupo' => 'sistema', 'titulo' => 'Usuarios y perfiles', 'icono' => '👤',
            'resumen' => 'Crear cuentas, qué ve cada perfil y cómo son las claves de los docentes.',
            'menu' => ['Panel de Control', 'Gestión de usuarios'], 'quien' => ['SuperAd'],
            'actualizado' => '2026-12-16', 'claves' => 'usuario clave contraseña perfil acceso',
        ],
        'copias' => [
            'grupo' => 'sistema', 'titulo' => 'Copia de seguridad', 'icono' => '💾',
            'resumen' => 'Descargar una copia completa de la base de datos.',
            'menu' => ['Panel de Control', 'Copia de seguridad'], 'quien' => ['SuperAd', 'Admin', 'Contabilidad', 'Secretarías'],
            'actualizado' => '2026-12-16', 'claves' => 'backup respaldo descargar',
        ],
    ];

    /** Historial de cambios, el más reciente primero: [fecha, capítulo, título, texto]. */
    const NOVEDADES = [
        ['2026-12-16', 'boletines-promedios', 'Imprimir los promedios con la observación final',
            'Paso a paso para sacar el informe de un estudiante o el PDF de todos los de habilitaciones, y botones de impresión en Observaciones finales.'],
        ['2026-12-16', 'bienvenida', 'Nace el Manual del portal',
            'Un capítulo por módulo, con pasos, qué se configura y qué cambia. Se actualiza cada vez que cambia el portal.'],
        ['2026-12-16', 'habilitaciones', 'Habilitaciones automáticas al cerrar R4',
            'Al cerrar la sustentación de recuperaciones del 4.º período, el portal arma sola la lista de quienes deben habilitar, con cada materia en P (pendiente).'],
        ['2026-12-16', 'fechas', 'Las recuperaciones pasan a Fechas (R1–R4)',
            'La fecha y la hora de sustentación de cada período se configuran en Fechas. Mientras no estén, se sigue leyendo el calendario.'],
        ['2026-12-15', 'habilitaciones', 'Pantalla de Habilitaciones',
            'Tabla con P / H / N por materia, filtros, agregar o quitar materias y subir el Excel del reporte.'],
        ['2026-12-15', 'observaciones-finales', 'Observaciones finales editables',
            'Las frases del recuadro final del informe de promedios se cambian desde Comunicaciones → Observaciones finales.'],
        ['2026-12-15', 'boletines-promedios', 'La observación final sigue las habilitaciones',
            'Habilitó → promovido; no habilitó → promovido con compromiso académico; ambas → compromiso y lo que habilitó.'],
        ['2026-12-15', 'matriculas', 'Compromisos de matrícula según habilitaciones',
            'Solo quien no habilitó (N) queda con «PROMOVIDO CON COMPROMISO ACADÉMICO EN …» en su orden de matrícula.'],
        ['2026-12-14', 'matriculas', 'Cartera solo bloquea con saldo pendiente',
            'La retención de cartera ya no frena la matrícula de quien está a paz y salvo.'],
        ['2026-12-14', 'anio-academico', 'Año académico controlado por el colegio',
            'El portal ya no cambia de año el 1 de enero: cambia cuando se hace el cierre de año.'],
        ['2026-12-11', 'matriculas', 'Costos del contrato desde tesorería',
            'El contrato toma los costos del Excel de tesorería y lleva la firma de la rectora.'],
        ['2026-12-10', 'certificados', 'Certificados 2026',
            'Certificados del año en curso y permisos temporales de secretaría académica para Claudia (SecA).'],
        ['2026-12-03', 'matriculas', 'Aviso por correo al autorizar la firma',
            'La familia recibe un correo cuando su matrícula queda autorizada para firmar.'],
        ['2026-11-30', 'matriculas', 'Matrículas 2027 en línea',
            'Aspirantes, órdenes de matrícula, seguimiento por etapas y documentos que sube la familia.'],
        ['2026-11-30', 'boletines-promedios', 'Observación final automática',
            'El informe de promedios dice solo si el estudiante es promovido, debe habilitar o no es promovido, desde que empieza la entrega del boletín del 4.º período.'],
        ['2026-11-10', 'boletines-promedios', 'Proyecto pondera en Ética y Valores',
            'En boletines y promedios, Proyecto cuenta dentro del área de Ética y Valores.'],
    ];

    public static function puedeVer(?string $perfil): bool
    {
        return in_array($perfil, self::PERFILES, true);
    }

    /**
     * Capítulos cuyo módulo está instalado en este servidor. Un capítulo con
     * 'requiere' (nombre de ruta) se oculta mientras esa ruta no exista.
     */
    public static function capitulos(): array
    {
        return array_filter(self::CAPITULOS, fn ($c) => !isset($c['requiere']) || \Illuminate\Support\Facades\Route::has($c['requiere']));
    }

    public static function capitulo(string $slug): ?array
    {
        $caps = self::capitulos();
        return isset($caps[$slug]) ? ['slug' => $slug] + $caps[$slug] : null;
    }

    /** Capítulos agrupados: [grupo => [datos del grupo + 'capitulos' => [...]]]. */
    public static function porGrupo(): array
    {
        $out = [];
        foreach (self::GRUPOS as $g => $grupo) {
            $out[$g] = $grupo + ['capitulos' => []];
        }
        foreach (self::capitulos() as $slug => $c) {
            $out[$c['grupo']]['capitulos'][$slug] = ['slug' => $slug] + $c;
        }

        return $out;
    }

    /** [anterior, siguiente] en el orden del manual. */
    public static function vecinos(string $slug): array
    {
        $slugs = array_keys(self::capitulos());
        $i = array_search($slug, $slugs, true);

        return [
            $i > 0 ? self::capitulo($slugs[$i - 1]) : null,
            $i !== false && $i < count($slugs) - 1 ? self::capitulo($slugs[$i + 1]) : null,
        ];
    }

    /** Novedades de los capítulos visibles, la más reciente primero. */
    public static function novedades(): array
    {
        $caps = self::capitulos();
        return array_values(array_filter(self::NOVEDADES, fn ($n) => isset($caps[$n[1]])));
    }

    public static function novedadesDe(string $slug): array
    {
        return array_values(array_filter(self::NOVEDADES, fn ($n) => $n[1] === $slug));
    }
}
