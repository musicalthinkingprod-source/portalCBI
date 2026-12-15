<?php

namespace App\Support;

use App\Mail\OrdenMatriculaMail;
use App\Models\MatInscripcion;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

/**
 * Órdenes de matrícula de estudiantes ANTIGUOS para el año siguiente.
 *
 * Revisa a cada estudiante matriculado hoy (ESTUDIANTES) y decide si puede
 * recibir la orden: pasa de grado (11.° egresa), sin retenciones (RET_CART,
 * RET_ACAD, RET_CONV, RET_RECT; la de cartera solo cuenta si hay saldo pendiente),
 * con documento para entrar y con al menos un
 * correo de la familia. Al enviarla crea su inscripción del año siguiente con
 * los datos que ya tiene el colegio, genera el código y manda el correo.
 */
class OrdenesAntiguos
{
    const RETENCIONES = [
        'RET_CART' => 'Cartera',
        'RET_ACAD' => 'Académica',
        'RET_CONV' => 'Convivencia',
        'RET_RECT' => 'Rectoría',
    ];

    /** Situación → [etiqueta, clases del badge]. */
    const SITUACIONES = [
        'enviada'    => ['Orden enviada', 'bg-green-100 text-green-700'],
        'sin_enviar' => ['Con orden, sin enviar', 'bg-amber-100 text-amber-700'],
        'habilitado' => ['Puede recibir orden', 'bg-blue-100 text-blue-700'],
        'retenido'   => ['Retenido', 'bg-red-100 text-red-700'],
        'sin_datos'  => ['Faltan datos', 'bg-orange-100 text-orange-700'],
        'egresa'     => ['Egresa (11.°)', 'bg-gray-100 text-gray-500'],
    ];

    /** Lista de antiguos con su situación frente a la orden de matrícula del año $anio. */
    public static function listado(int $anio): Collection
    {
        $estudiantes = DB::table('ESTUDIANTES as e')
            ->leftJoin('INFO_PADRES as p', 'p.CODIGO', '=', 'e.CODIGO')
            ->whereRaw("TRIM(e.ESTADO) = 'MATRICULADO'")
            ->orderBy('e.CODIGO')
            ->get(['e.CODIGO', 'e.NOMBRE1', 'e.NOMBRE2', 'e.APELLIDO1', 'e.APELLIDO2', 'e.GRADO', 'e.CURSO', 'e.TAR_ID', 'e.REG_CIVIL',
                   'e.RET_CART', 'e.RET_ACAD', 'e.RET_CONV', 'e.RET_RECT', 'p.EMAIL_MADRE', 'p.EMAIL_PADRE', 'p.EMAIL_ACUD']);

        $inscripciones = MatInscripcion::where('anio', $anio)->where('tipo', 'antiguo')->get()->keyBy('CODIGO');

        $filas = $estudiantes->map(function ($e) use ($inscripciones) {
            $ins = $inscripciones->pull($e->CODIGO);

            return self::fila([
                'CODIGO'    => (int) $e->CODIGO,
                'nombre'    => trim(preg_replace('/\s+/', ' ', implode(' ', [$e->APELLIDO1, $e->APELLIDO2, $e->NOMBRE1, $e->NOMBRE2]))),
                'grado'     => $e->GRADO === null ? null : (int) $e->GRADO,
                'curso'     => trim((string) $e->CURSO),
                'documento' => self::limpio($e->TAR_ID) ?: self::limpio($e->REG_CIVIL),
                'correos'   => self::correos([$e->EMAIL_MADRE, $e->EMAIL_PADRE, $e->EMAIL_ACUD]),
                'retenciones' => self::retencionesDe($e),
                'prueba'    => false,
            ], $ins);
        });

        // Inscripciones de antiguos que no están en ESTUDIANTES (estudiantes de prueba)
        foreach ($inscripciones as $ins) {
            $filas->push(self::fila([
                'CODIGO'    => (int) $ins->CODIGO,
                'nombre'    => $ins->nombre_completo,
                'grado'     => $ins->grado === null ? null : $ins->grado - 1,
                'curso'     => (string) ($ins->datos['CURSO'] ?? ''),
                'documento' => $ins->documento,
                'correos'   => self::correos([$ins->dato('EMAIL_MADRE'), $ins->dato('EMAIL_PADRE'), $ins->dato('EMAIL_ACUD')]),
                'retenciones' => [],
                'prueba'    => true,
            ], $ins));
        }

        return $filas->sortBy('CODIGO')->values();
    }

    private static function fila(array $f, ?MatInscripcion $ins): array
    {
        $f['inscripcion'] = $ins;
        $f['grado_siguiente'] = $f['grado'] === null ? null : $f['grado'] + 1;
        $f['faltan'] = array_values(array_filter([
            $f['grado'] === null ? 'grado' : null,
            !$f['documento'] ? 'documento del estudiante' : null,
            !$f['correos'] ? 'correo de la familia' : null,
        ]));

        $f['situacion'] = match (true) {
            $ins && $ins->orden_enviada_at !== null                 => 'enviada',
            $ins && $ins->codigo_orden !== null                      => 'sin_enviar',
            $f['grado'] !== null && $f['grado'] >= 11                => 'egresa',
            (bool) $f['retenciones']                                 => 'retenido',
            (bool) $f['faltan']                                      => 'sin_datos',
            default                                                  => 'habilitado',
        };

        return $f;
    }

    /**
     * Emite (si hace falta) y envía la orden del estudiante $codigo.
     * Devuelve [ok, mensaje].
     */
    public static function enviar(int $codigo, int $anio, ?string $usuario): array
    {
        $fila = self::listado($anio)->firstWhere('CODIGO', $codigo);
        if (!$fila) {
            return [false, "El código {$codigo} no es un estudiante matriculado."];
        }
        if (in_array($fila['situacion'], ['egresa', 'retenido', 'sin_datos'], true)) {
            $porque = match ($fila['situacion']) {
                'egresa'   => 'cursa grado once',
                'retenido' => 'tiene retención: ' . implode(', ', $fila['retenciones']),
                default    => 'le falta: ' . implode(', ', $fila['faltan']),
            };

            return [false, "{$codigo} {$fila['nombre']}: no se envió porque {$porque}."];
        }

        $ins = $fila['inscripcion'] ?? self::crearInscripcion($codigo, $anio, $usuario);
        if (!$ins->codigo_orden) {
            $ins->fill(['orden_at' => now(), 'orden_por' => $usuario, 'codigo_orden' => Inscripciones::nuevoCodigoOrden()]);
            $ins->cambiarEstado('orden_matricula', "Orden de matrícula {$anio} emitida (renovación). Código de orden: {$ins->codigo_orden}.", $usuario, 'orden');
        }

        $correos = self::correos([$ins->dato('EMAIL_MADRE'), $ins->dato('EMAIL_PADRE'), $ins->dato('EMAIL_ACUD')]) ?: $fila['correos'];
        try {
            Mail::to($correos)->send(new OrdenMatriculaMail($ins));
        } catch (\Throwable $e) {
            report($e);

            return [false, "{$codigo} {$fila['nombre']}: quedó con orden pero no se pudo enviar el correo (" . self::motivoFallo($e) . ').'];
        }

        $ins->update(['orden_enviada_at' => now(), 'orden_enviada_a' => implode(', ', $correos)]);
        $ins->registrar('orden_correo', 'Orden de matrícula enviada por correo a ' . implode(', ', $correos) . '.', null, $usuario);

        return [true, "{$codigo} {$fila['nombre']}: enviada a " . implode(', ', $correos) . '.'];
    }

    /** Crea la inscripción del año siguiente con los datos oficiales del estudiante. */
    public static function crearInscripcion(int $codigo, int $anio, ?string $usuario): MatInscripcion
    {
        $e = (array) DB::table('ESTUDIANTES')->where('CODIGO', $codigo)->first();
        $p = (array) (DB::table('INFO_PADRES')->where('CODIGO', $codigo)->first() ?? []);
        $a = (array) (DB::table('INFO_ACADEM')->where('CODIGO', $codigo)->first() ?? []);

        $datos = [];
        $campos = [];
        foreach (config('matriculas.pasos', []) as $paso) {
            $campos += $paso['campos'] ?? [];
        }
        foreach ($campos as $campo => $def) {
            $valor = self::limpio($e[$campo] ?? $p[$campo] ?? null);
            if ($valor === null) {
                continue;
            }
            if (($def['tipo'] ?? '') === 'select') {
                // Solo si coincide con la lista; si no, la familia lo elige de nuevo
                $opciones = config('matriculas.catalogos.' . $def['opciones'], []);
                $igual = collect($opciones)->first(fn ($o) => mb_strtoupper($o) === mb_strtoupper($valor));
                if ($igual === null) {
                    continue;
                }
                $valor = $igual;
            }
            $datos[$campo] = $valor;
        }
        foreach ($a as $col => $valor) {
            if (preg_match('/^(INS|ANO)_/', $col) && ($v = self::limpio($valor)) !== null) {
                $datos[$col] = $v;
            }
        }
        foreach (['REG_MADRE' => 'MADRE', 'REG_PADRE' => 'PADRE', 'REGISTRA_ACUD' => 'ACUD'] as $marca => $nombre) {
            if (!empty($datos[$nombre])) {
                $datos[$marca] = 'SÍ';
            }
        }
        foreach (['TAR_ID', 'REG_CIVIL'] as $col) {
            if (($v = self::limpio($e[$col] ?? null)) !== null) {
                $datos[$col] = $v;
            }
        }
        if (!empty($e['FECH_NACIMIENTO'])) {
            $datos['FECH_NACIMIENTO'] = substr((string) $e['FECH_NACIMIENTO'], 0, 10);
        }

        $ins = new MatInscripcion([
            'anio'           => $anio,
            'tipo'           => 'antiguo',
            'CODIGO'         => $codigo,
            'documento_tipo' => self::limpio($e['TAR_ID'] ?? null) ? 'TI' : 'RC',
            'documento'      => self::limpio($e['TAR_ID'] ?? null) ?: self::limpio($e['REG_CIVIL'] ?? null),
            'grado'          => isset($e['GRADO']) ? min(11, (int) $e['GRADO'] + 1) : null,
            'estado'         => 'admitido',
            'datos'          => $datos,
            'creado_por'     => $usuario,
        ]);
        if ($compromisos = Habilitaciones::sugeridos($codigo)) {
            $ins->compromisos = $compromisos;
        }
        $ins->saldo_cartera = self::textoSaldo(self::saldoCartera($codigo));
        $ins->sincronizarResumen();
        $ins->save();
        $ins->registrar('creada', "Renovación de matrícula {$anio}: inscripción creada con los datos actuales del estudiante."
            . ($ins->compromisos ? ' Compromisos sugeridos (habilitaciones o notas): ' . implode(' · ', array_column($ins->compromisos, 'texto')) . '.' : ''), null, $usuario);

        return $ins;
    }

    /**
     * Resultado académico del año en curso con las notas definitivas de hoy
     * (NOTAS_{año}), con la misma regla del informe de promedios
     * (App\Helpers\ObservacionFinal): materia/área perdida con media < 7.0;
     * 3 o más áreas perdidas → no es promovido. Devuelve
     * {tipo: promovido|habilita|reprobado, texto, materias[], areas[]} o null si no hay notas.
     */
    public static function resultadoAcademico(int $codigo): ?array
    {
        $datos = \App\Http\Controllers\BoletinController::datos($codigo);
        if (empty($datos['areas'])) {
            return null;
        }
        $nivel = $datos['nivel'];

        // Mismo cálculo de resources/views/promedios/_hoja.blade.php: media de la
        // materia = promedio de los periodos con nota (1 decimal); promedio del
        // área = media ponderada de sus materias que pesan en el grado.
        $areasCalc = [];
        foreach ($datos['areas'] as $areaId => $area) {
            $medias = [];
            $materiasCalc = [];
            foreach ($area['materias'] as $matId => $materia) {
                $vals = array_filter(array_map(fn ($p) => $materia['periodos'][$p]['nota'] ?? null, [1, 2, 3, 4]), fn ($v) => $v !== null);
                $media = $vals ? round(array_sum($vals) / count($vals), 1) : null;
                $peso = \App\Helpers\PonderacionArea::peso((int) $matId, $nivel);
                if ($media !== null && $peso > 0) {
                    $medias[] = ['media' => $media, 'peso' => $peso];
                }
                $materiasCalc[$matId] = ['data' => $materia, 'media' => $media];
            }
            $sumPesos = array_sum(array_column($medias, 'peso'));
            $areasCalc[$areaId] = [
                'nombre'   => $area['nombre'],
                'materias' => $materiasCalc,
                'promedio' => $sumPesos > 0 ? round(array_sum(array_map(fn ($m) => $m['media'] * $m['peso'], $medias)) / $sumPesos, 1) : null,
            ];
        }

        return \App\Helpers\ObservacionFinal::calcular($areasCalc, $nivel, $datos['estudiante']->CURSO ?? null);
    }

    /**
     * Retenciones vigentes del estudiante según las columnas RET_* de ESTUDIANTES.
     * La de cartera se ignora si hoy está a paz y salvo: así, al pagar, la familia
     * queda habilitada sin que nadie tenga que levantar la marca a mano.
     */
    public static function retencionesDe(object $e): array
    {
        $ret = array_filter(self::RETENCIONES, fn ($k) => (int) $e->{$k} === 1, ARRAY_FILTER_USE_KEY);
        if (isset($ret['RET_CART']) && self::saldoCartera((int) $e->CODIGO) <= 0) {
            unset($ret['RET_CART']);
        }

        return array_values($ret);
    }

    /** Saldo de cartera hoy: total facturado − total pagado (igual que el módulo Cartera). */
    public static function saldoCartera(int $codigo): float
    {
        $facturado = (float) DB::table('facturacion')->where('codigo_alumno', $codigo)->sum('valor');
        $pagado    = (float) DB::table('registro_pagos')->where('codigo_alumno', $codigo)->sum('valor');

        return $facturado - $pagado;
    }

    /** "PAZ Y SALVO" o "$ 350.000", como va en la orden. */
    public static function textoSaldo(float $saldo): string
    {
        return $saldo <= 0 ? 'PAZ Y SALVO' : '$ ' . number_format($saldo, 0, ',', '.');
    }

    /** "COMPROMISO ACADÉMICO EN: MATEMÁTICAS, FÍSICA" con las materias que va perdiendo (o null). */
    public static function compromisoAcademico(?array $resultado): ?array
    {
        $materias = $resultado['materias'] ?? [];
        if (!$materias) {
            return null;
        }

        return ['texto' => 'COMPROMISO ACADÉMICO EN: ' . mb_strtoupper(implode(', ', array_unique($materias))), 'tiempo' => ''];
    }

    /** Grado y curso que el antiguo cursa hoy: [grado|null, curso]. */
    public static function actual(MatInscripcion $ins): array
    {
        $e = DB::table('ESTUDIANTES')->where('CODIGO', $ins->CODIGO)->first(['GRADO', 'CURSO']);
        if ($e) {
            return [$e->GRADO === null ? null : (int) $e->GRADO, trim((string) $e->CURSO)];
        }
        // Estudiante de prueba (no está en ESTUDIANTES): el curso guardado en sus datos
        $curso = trim((string) ($ins->datos['CURSO'] ?? ''));

        return [preg_match('/^(\d+)/', $curso, $m) ? (int) $m[1] : ($ins->grado !== null ? $ins->grado - 1 : null), $curso];
    }

    /** Grado de matrícula según la promoción: aprobó → el siguiente; no aprobó → el mismo. */
    public static function gradoSegunPromocion(MatInscripcion $ins, ?string $promocion): ?int
    {
        [$grado] = self::actual($ins);
        if ($grado === null || $promocion === null) {
            return $ins->grado;
        }

        return $promocion === 'no_aprobo' ? $grado : min(11, $grado + 1);
    }

    /** "6°", "Transición"… como se escribe en la orden. */
    public static function gradoCorto(?int $grado): string
    {
        return $grado === null ? '—' : ($grado >= 1 ? "{$grado}°" : Inscripciones::gradoTexto($grado));
    }

    /**
     * Frase de la orden (formato CBI-FPSYOM001), sin el nombre:
     * "Aprobó el grado 6B y es promovido(a) a grado 7°." / "No aprobó el grado 6B y debe cursar nuevamente el grado 6°."
     */
    public static function frasePromocion(MatInscripcion $ins): ?string
    {
        if ($ins->tipo !== 'antiguo') {
            return 'fue admitido(a) para cursar el grado ' . self::gradoCorto($ins->grado) . ' en el año ' . $ins->anio . '.';
        }
        [$grado, $curso] = self::actual($ins);
        $curso = $curso ?: self::gradoCorto($grado);

        return match ($ins->promocion) {
            'aprobo'    => "aprobó el grado {$curso} y es promovido(a) a grado " . self::gradoCorto($ins->grado) . '.',
            'no_aprobo' => "no aprobó el grado {$curso} y debe cursar nuevamente el grado " . self::gradoCorto($ins->grado) . '.',
            default     => null,
        };
    }

    /**
     * Lo que hay que tener en cuenta antes de enviar la orden de un estudiante:
     * [[titulo, texto, nivel(ok|atencion|alerta)], …]. Sirve para nuevos y antiguos.
     */
    public static function indicios(MatInscripcion $ins): array
    {
        $out = [];

        if ($ins->tipo === 'antiguo') {
            $e = DB::table('ESTUDIANTES')->where('CODIGO', $ins->CODIGO)->first();
            if (!$e) {
                return [['Estudiante', 'No está en la lista oficial de estudiantes (estudiante de prueba).', 'atencion']];
            }
            $ret = self::retencionesDe($e);
            $out[] = $ret
                ? ['Retenciones', 'Tiene retención por: ' . implode(', ', $ret) . '. Solo SuperAd puede emitirle la orden mientras no se levante.', 'alerta']
                : ['Retenciones', 'Sin retenciones de cartera, académica, convivencia ni rectoría.', 'ok'];
            $out[] = ['Curso actual', trim((string) $e->CURSO) . ' → matrícula en ' . $ins->gradoTexto(), 'ok'];
            $saldo = self::saldoCartera((int) $ins->CODIGO);
            $out[] = ['Cartera', $saldo <= 0 ? 'Paz y salvo.' : 'Saldo pendiente: ' . self::textoSaldo($saldo) . '.', $saldo <= 0 ? 'ok' : 'atencion'];
            $res = self::resultadoAcademico((int) $ins->CODIGO);
            $out[] = match ($res['tipo'] ?? null) {
                null        => ['Notas ' . ($ins->anio - 1), 'Aún no hay notas registradas.', 'atencion'],
                'promovido' => ['Notas ' . ($ins->anio - 1), 'Según las notas definitivas de hoy no pierde ninguna materia: es promovido(a).', 'ok'],
                'habilita'  => ['Notas ' . ($ins->anio - 1), 'Según las notas definitivas de hoy debe habilitar: ' . implode(', ', $res['materias'] ?: $res['areas']) . '.', 'atencion'],
                'reprobado' => ['Notas ' . ($ins->anio - 1), 'Según las notas definitivas de hoy NO es promovido(a): pierde las áreas ' . implode(', ', $res['areas']) . '.', 'alerta'],
            };
            if ($obs = trim((string) $e->OBSERV_FINAL)) {
                $out[] = ['Observación final', $obs, 'atencion'];
            }

            return $out;
        }

        // Nuevos: lo que dijeron la entrevista y rectoría
        $en = $ins->entrevistas()->latest()->first();
        if (!$en) {
            return [['Admisión', 'No tiene entrevista de admisión registrada.', 'atencion']];
        }
        $nivel = ['admitido' => 'ok', 'condicionado' => 'atencion', 'aplazado' => 'atencion', 'no_admitido' => 'alerta'][$en->rectoria_decision] ?? 'atencion';
        $out[] = ['Decisión de rectoría', $en->rectoria_decision ? $en->decisionTexto() . ($en->rectoria_observaciones ? ': ' . $en->rectoria_observaciones : '') : 'Sin decisión registrada.', $nivel];
        if ($en->viabilidad) {
            $out[] = ['Concepto de orientación', $en->viabilidadTexto(), $en->viabilidad === 'viable' ? 'ok' : 'atencion'];
        }
        if ($c = trim((string) $en->compromisos)) {
            $out[] = ['Compromisos de la entrevista', $c, 'atencion'];
        }
        if ($criticas = $en->areasCriticas()) {
            $out[] = ['Áreas a vigilar (entrevista)', implode(', ', array_map(fn ($a) => is_array($a) ? ($a['titulo'] ?? '') : $a, $criticas)), 'atencion'];
        }

        return $out;
    }

    /**
     * Nuevos admitidos frente a su orden de matrícula, con la misma forma de fila
     * que el listado de antiguos: admitido sin orden → «Puede recibir orden».
     */
    public static function listadoNuevos(int $anio): Collection
    {
        return MatInscripcion::where('anio', $anio)->where('tipo', 'nuevo')
            ->where(fn ($q) => $q->where('estado', 'admitido')->orWhereNotNull('codigo_orden'))
            ->whereNotIn('estado', ['no_admitido', 'desistio'])
            ->orderBy('nombre_completo')->get()
            ->map(function (MatInscripcion $ins) {
                $correos = self::correos([$ins->dato('EMAIL_MADRE'), $ins->dato('EMAIL_PADRE'), $ins->dato('EMAIL_ACUD')]);

                return [
                    'CODIGO'          => null,
                    'etiqueta'        => $ins->etiquetaCodigo(),
                    'nombre'          => $ins->nombre_completo,
                    'grado'           => null,
                    'grado_siguiente' => $ins->grado,
                    'curso'           => '',
                    'documento'       => $ins->documento,
                    'correos'         => $correos,
                    'retenciones'     => [],
                    'faltan'          => array_values(array_filter([!$ins->documento ? 'documento del estudiante' : null])),
                    'prueba'          => $ins->creado_por === 'prueba',
                    'inscripcion'     => $ins,
                    'situacion'       => $ins->orden_enviada_at ? 'enviada' : ($ins->codigo_orden ? 'sin_enviar' : (!$ins->documento ? 'sin_datos' : 'habilitado')),
                ];
            });
    }

    /** Explicación entendible de por qué no salió un correo. */
    public static function motivoFallo(\Throwable $e): string
    {
        return str_contains($e->getMessage(), 'unauthorized_client')
            ? 'falta autorizar en Google el permiso de Gmail para la cuenta del colegio'
            : mb_substr($e->getMessage(), 0, 150);
    }

    /** Correos válidos y sin repetir. */
    public static function correos(array $lista): array
    {
        return collect($lista)->map(fn ($c) => mb_strtolower(trim((string) $c)))
            ->filter(fn ($c) => filter_var($c, FILTER_VALIDATE_EMAIL))->unique()->values()->all();
    }

    /** Quita vacíos y los "0"/"NULL"/"NA" que trae la base legacy. */
    private static function limpio($valor): ?string
    {
        $v = trim((string) $valor);

        return in_array(mb_strtoupper($v), ['', '0', 'NULL', 'NA', 'N/A', '-'], true) ? null : $v;
    }
}
