<?php

namespace App\Support;

use App\Models\MatInscripcion;

/**
 * Qué tan avanzada va la matrícula de una inscripción: pasos del formulario,
 * campos que faltan y documentos que le corresponden. Usa las mismas reglas
 * del subdominio (config/matriculas.php: req, req_si, mostrar_si, aplica,
 * grado_min/max, edad_min/max, si).
 */
class AvanceMatricula
{
    const ETAPAS = [
        'admision'   => 'Admisión',
        'orden'      => 'Orden de matrícula',
        'formulario' => 'Formulario',
        'documentos' => 'Documentos',
        'autorizada' => 'Autorizada',
        'firmada'    => 'Firmada',
    ];

    /** Estados en los que la familia ya está (o estuvo) diligenciando la matrícula. */
    const ESTADOS_MATRICULA = ['orden_matricula', 'enviada', 'en_revision', 'lista_firma', 'matriculado'];

    /** Etapas del seguimiento, en el orden en que se muestran: [etiqueta, clases, ayuda]. */
    const ETAPAS_SEGUIMIENTO = [
        'por_revisar'   => ['Documentos por revisar', 'bg-orange-100 text-orange-700', 'La familia subió documentos: secretaría debe aprobarlos o rechazarlos.'],
        'por_autorizar' => ['Listos para autorizar', 'bg-blue-100 text-blue-700', 'Todo aprobado: autorizar la matrícula para asignar código y generar los documentos.'],
        'lista_firma'   => ['Listos para firma', 'bg-teal-100 text-teal-700', 'Imprimir contrato, pagaré y ficha, y registrar la firma cuando vengan.'],
        'sin_enviar'    => ['Orden sin enviar', 'bg-amber-100 text-amber-700', 'Tiene orden pero no se le ha enviado el correo con el código: la familia no puede entrar.'],
        'correcciones'  => ['Esperando correcciones', 'bg-red-100 text-red-700', 'Se rechazó algún documento: la familia debe cargarlo de nuevo.'],
        'diligenciando' => ['Familia diligenciando', 'bg-indigo-100 text-indigo-700', 'La familia ya entró y está llenando la matrícula.'],
        'sin_ingresar'  => ['Familia sin ingresar', 'bg-gray-100 text-gray-600', 'Se envió la orden pero la familia aún no ha entrado.'],
        'matriculado'   => ['Matriculados', 'bg-emerald-600 text-white', 'Firmaron: matrícula completa.'],
    ];

    private array $datos;

    public function __construct(private MatInscripcion $ins)
    {
        $this->datos = $ins->datos ?? [];
    }

    public static function de(MatInscripcion $ins): self
    {
        return new self($ins);
    }

    // ─── Formulario ──────────────────────────────────────────────────────────

    /** Pasos con campos: [clave => titulo, requeridos, llenos, faltan[], completo]. */
    public function pasos(): array
    {
        $pasos = [];
        foreach (config('matriculas.orden', []) as $clave) {
            $paso = config("matriculas.pasos.$clave");
            if (!$paso) {
                continue;   // historial y documentos tienen su propio control
            }
            $faltan = [];
            $requeridos = 0;
            foreach ($paso['campos'] as $campo => $def) {
                if (!$this->visible($def) || !$this->requerido($def)) {
                    continue;
                }
                $requeridos++;
                if ($this->vacio($campo)) {
                    $faltan[] = $def['label'];
                }
            }
            $pasos[$clave] = [
                'titulo'     => $paso['titulo'],
                'requeridos' => $requeridos,
                'llenos'     => $requeridos - count($faltan),
                'faltan'     => $faltan,
                'completo'   => !$faltan,
            ];
        }

        // Regla del colegio: no puede haber un niño sin papás registrados.
        if (isset($pasos['madre'], $pasos['padre'])
            && ($this->datos['REG_MADRE'] ?? '') !== 'SÍ' && ($this->datos['REG_PADRE'] ?? '') !== 'SÍ'
            && !$this->vacio('REG_MADRE') && !$this->vacio('REG_PADRE')) {
            $pasos['padre']['faltan'][] = 'Registrar al menos a la madre o al padre';
            $pasos['padre']['completo'] = false;
        }

        // Quién firma el contrato y el pagaré (se elige en el paso Documentos)
        $faltan = array_values(array_filter([
            $this->vacio('FIRMA_CONTRATO') ? 'Quién firma el contrato' : null,
            $this->vacio('FIRMA_VINCULACION') ? 'Situación laboral de quien firma' : null,
        ]));
        $pasos['firma'] = [
            'titulo' => 'Firmante del contrato', 'requeridos' => 2, 'llenos' => 2 - count($faltan),
            'faltan' => $faltan, 'completo' => !$faltan,
        ];

        return $pasos;
    }

    /** Totales del formulario: porcentaje de campos obligatorios llenos y pasos completos. */
    public function formulario(): array
    {
        $pasos = $this->pasos();
        $req   = array_sum(array_column($pasos, 'requeridos'));
        $ok    = array_sum(array_column($pasos, 'llenos'));

        return [
            'porcentaje' => $req ? (int) floor($ok * 100 / $req) : 0,
            'pasos_ok'   => count(array_filter($pasos, fn ($p) => $p['completo'])),
            'pasos'      => count($pasos),
            'completo'   => collect($pasos)->every(fn ($p) => $p['completo']),
        ];
    }

    // ─── Documentos ──────────────────────────────────────────────────────────

    /**
     * Documentos que aplican, con su estado: falta | pendiente | aprobado | rechazado.
     * Las claves de los del firmante van con prefijo "firmante_" (igual que el subdominio).
     */
    public function documentos(): array
    {
        $tipo  = $this->ins->tipo;
        $grado = $this->ins->grado;
        $edad  = $this->ins->fecha_nacimiento?->age;

        $candidatos = [];
        foreach (config('matriculas.documentos', []) as $clave => $d) {
            $candidatos[$clave] = $d + ['grupo' => $d['grupo'] ?? 'Estudiante'];
        }
        if (!$this->vacio('FIRMA_CONTRATO')) {
            foreach (config('matriculas.documentos_firmante', []) as $clave => $d) {
                $candidatos["firmante_$clave"] = $d + ['grupo' => 'Firmante'];
            }
        }

        $subidos = $this->ins->relationLoaded('documentos')
            ? $this->ins->documentos->keyBy('clave')
            : $this->ins->documentos()->get()->keyBy('clave');

        $docs = [];
        foreach ($candidatos as $clave => $d) {
            if (!in_array($tipo, $d['aplica'] ?? ['nuevo', 'antiguo'], true)
                || (isset($d['grado_min']) && $grado !== null && $grado < $d['grado_min'])
                || (isset($d['grado_max']) && $grado !== null && $grado > $d['grado_max'])
                || (isset($d['edad_min']) && $edad !== null && $edad < $d['edad_min'])
                || (isset($d['edad_max']) && $edad !== null && $edad > $d['edad_max'])) {
                continue;
            }
            foreach ($d['si'] ?? [] as $campo => $valor) {
                if (($this->datos[$campo] ?? '') !== $valor) {
                    continue 2;
                }
            }
            $req = $d['req'] ?? false;
            $doc = $subidos[$clave] ?? null;
            $docs[$clave] = [
                'nombre'    => $d['nombre'],
                'grupo'     => $d['grupo'],
                'ayuda'     => $d['ayuda'] ?? null,
                'formatos'  => $d['formatos'] ?? config('matriculas.formatos_documento', ['pdf', 'jpg', 'jpeg', 'png']),
                'req'       => is_array($req) ? in_array($tipo, $req, true) : (bool) $req,
                'estado'    => $doc ? $doc->estado : 'falta',
                'documento' => $doc,
            ];
        }

        return $docs;
    }

    /** Conteo de los documentos obligatorios por estado. */
    public function resumenDocumentos(): array
    {
        $req = array_filter($this->documentos(), fn ($d) => $d['req']);
        $n = ['requeridos' => count($req), 'falta' => 0, 'pendiente' => 0, 'aprobado' => 0, 'rechazado' => 0];
        foreach ($req as $d) {
            $n[$d['estado']]++;
        }
        // Pendientes de revisión también pueden ser opcionales subidos
        $n['por_revisar'] = count(array_filter($this->documentos(), fn ($d) => $d['estado'] === 'pendiente'));
        $n['completo'] = $n['requeridos'] > 0 && $n['aprobado'] === $n['requeridos'];

        return $n;
    }

    /** Etapa de seguimiento (clave de ETAPAS_SEGUIMIENTO) o null si aún no tiene orden. */
    public function etapaSeguimiento(): ?string
    {
        $i = $this->ins;
        if (!in_array($i->estado, self::ESTADOS_MATRICULA, true)) {
            return null;
        }
        if ($i->estado === 'matriculado') {
            return 'matriculado';
        }
        if ($i->estado === 'lista_firma') {
            return 'lista_firma';
        }
        if ($i->estado === 'orden_matricula') {
            return $i->familia_ingreso_at ? 'diligenciando' : ($i->orden_enviada_at ? 'sin_ingresar' : 'sin_enviar');
        }
        // Enviada / en revisión
        $d = $this->resumenDocumentos();
        if ($d['por_revisar'] > 0) {
            return 'por_revisar';
        }

        return $d['completo'] && $this->formulario()['completo'] ? 'por_autorizar' : 'correcciones';
    }

    // ─── Ruta del proceso ────────────────────────────────────────────────────

    /** Estado de cada etapa: hecho | actual | pendiente | detenido. */
    public function etapas(): array
    {
        $estado = $this->ins->estado;
        $enMatricula = in_array($estado, self::ESTADOS_MATRICULA, true);
        $f = $this->formulario();
        $d = $this->resumenDocumentos();

        $hecho = [
            'admision'   => $enMatricula || $estado === 'admitido',
            'orden'      => $enMatricula,
            'formulario' => $enMatricula && $f['completo'],
            'documentos' => $enMatricula && $d['completo'],
            'autorizada' => in_array($estado, ['lista_firma', 'matriculado'], true),
            'firmada'    => $estado === 'matriculado',
        ];

        $out = [];
        $actualMarcada = false;
        foreach (self::ETAPAS as $k => $titulo) {
            if ($hecho[$k]) {
                $e = 'hecho';
            } elseif (!$actualMarcada) {
                $e = in_array($estado, ['no_admitido', 'desistio', 'aplazado'], true) ? 'detenido' : 'actual';
                $actualMarcada = true;
            } else {
                $e = 'pendiente';
            }
            $out[$k] = ['titulo' => $titulo, 'estado' => $e, 'detalle' => $this->detalleEtapa($k, $f, $d)];
        }

        return $out;
    }

    /** Siguiente paso en palabras, para la bandeja y la ficha. */
    public function siguientePaso(): string
    {
        $i = $this->ins;

        return match ($i->estado) {
            'inscrito'        => ($i->entrevistas_count ?? $i->entrevistas()->count())
                                    ? 'Esperando decisión de rectoría'
                                    : 'Pendiente entrevista de admisión',
            'aplazado'        => 'Aplazado por rectoría',
            'no_admitido'     => 'No admitido',
            'admitido'        => 'Emitir orden de matrícula',
            'orden_matricula' => $this->textoFamilia(),
            'enviada', 'en_revision' => ($n = $this->resumenDocumentos()['por_revisar'])
                                    ? "Revisar {$n} documento" . ($n > 1 ? 's' : '')
                                    : ($this->resumenDocumentos()['completo'] ? 'Autorizar matrícula' : 'Esperando correcciones de la familia'),
            'lista_firma'     => 'Firmar contrato en el colegio',
            'matriculado'     => 'Matriculado',
            'desistio'        => 'Desistió',
            default           => '—',
        };
    }

    private function textoFamilia(): string
    {
        if (!$this->ins->familia_ingreso_at) {
            return $this->ins->orden_enviada_at ? 'La familia aún no ha ingresado' : 'Enviar la orden a la familia';
        }
        $f = $this->formulario();
        $d = $this->resumenDocumentos();
        if (!$f['completo']) {
            return "Familia diligenciando ({$f['porcentaje']}%)";
        }

        return $d['falta'] ? "Faltan {$d['falta']} documentos por subir" : 'Pendiente que la familia envíe';
    }

    private function detalleEtapa(string $k, array $f, array $d): ?string
    {
        $i = $this->ins;

        return match ($k) {
            'admision'   => $i->estado === 'admitido' || in_array($i->estado, self::ESTADOS_MATRICULA, true)
                                ? 'Admitido' : Inscripciones::estadoTexto($i->estado),
            'orden'      => $i->orden_at ? $i->orden_at->format('d/m/Y') : null,
            'formulario' => in_array($i->estado, self::ESTADOS_MATRICULA, true) ? "{$f['porcentaje']}%" : "{$f['porcentaje']}% prellenado",
            'documentos' => $d['requeridos'] ? "{$d['aprobado']}/{$d['requeridos']} aprobados" : null,
            'autorizada' => $i->autorizado_at ? 'Código ' . $i->CODIGO : null,
            'firmada'    => $i->firmado_at?->format('d/m/Y'),
        };
    }

    // ─── Reglas de campos ────────────────────────────────────────────────────

    private function vacio(string $campo): bool
    {
        return trim((string) ($this->datos[$campo] ?? '')) === '';
    }

    private function visible(array $def): bool
    {
        if (empty($def['mostrar_si'])) {
            return true;
        }
        foreach ($def['mostrar_si'] as $campo => $valores) {
            if (in_array($this->datos[$campo] ?? '', (array) $valores, true)) {
                return true;
            }
        }

        return false;
    }

    private function requerido(array $def): bool
    {
        if (!empty($def['req'])) {
            return true;
        }
        if (!empty($def['req_si'])) {
            [$campo, $valor] = $def['req_si'];

            return ($this->datos[$campo] ?? '') === $valor;
        }

        return false;
    }
}
