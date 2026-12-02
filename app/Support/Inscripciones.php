<?php

namespace App\Support;

use App\Models\AdmisionEntrevista;
use App\Models\AdmisionEvaluacion;
use App\Models\MatInscripcion;
use Illuminate\Support\Facades\DB;

/**
 * Reglas del proceso de inscripción → admisión → matrícula.
 *
 * La inscripción (mat_inscripciones) es el expediente del aspirante: el examen
 * y la entrevista cuelgan de ella, y sus datos son los mismos que la familia
 * verá prellenados en el subdominio de matrículas.
 */
class Inscripciones
{
    /** Estados en el orden en que avanza el proceso: [etiqueta, clases del badge]. */
    const ESTADOS = [
        'inscrito'        => ['Inscrito',                'bg-gray-100 text-gray-600'],
        'aplazado'        => ['Aplazado',                'bg-amber-100 text-amber-700'],
        'admitido'        => ['Admitido',                'bg-green-100 text-green-700'],
        'no_admitido'     => ['No admitido',             'bg-red-100 text-red-700'],
        'orden_matricula' => ['Orden de matrícula',      'bg-blue-100 text-blue-700'],
        'enviada'         => ['Enviada por la familia',  'bg-indigo-100 text-indigo-700'],
        'en_revision'     => ['En revisión',             'bg-purple-100 text-purple-700'],
        'lista_firma'     => ['Lista para firma',        'bg-teal-100 text-teal-700'],
        'matriculado'     => ['Matriculado',             'bg-emerald-600 text-white'],
        'desistio'        => ['Desistió',                'bg-gray-200 text-gray-500'],
    ];

    /** Estados en los que la decisión de rectoría todavía puede cambiar el estado. */
    const ESTADOS_ADMISION = ['inscrito', 'aplazado', 'admitido', 'no_admitido'];

    /** Decisión de rectoría (entrevista) → estado de la inscripción. */
    const DECISION_A_ESTADO = [
        'admitido'     => 'admitido',
        'condicionado' => 'admitido',
        'aplazado'     => 'aplazado',
        'no_admitido'  => 'no_admitido',
    ];

    const TIPOS_DOCUMENTO = ['RC' => 'Registro civil', 'TI' => 'Tarjeta de identidad', 'CE' => 'Cédula de extranjería',
                             'PEP' => 'PEP / PPT', 'PAS' => 'Pasaporte', 'CC' => 'Cédula de ciudadanía'];

    public static function estadoTexto(?string $estado): string
    {
        return self::ESTADOS[$estado][0] ?? ($estado ?: '—');
    }

    public static function estadoClase(?string $estado): string
    {
        return self::ESTADOS[$estado][1] ?? 'bg-gray-100 text-gray-500';
    }

    public static function anioActual(): int
    {
        return (int) config('matriculas.anio', now()->year + 1);
    }

    /** Grados de matrícula: -2 Pre-Jardín … 11 Undécimo. */
    public static function grados(): array
    {
        return config('matriculas.grados', []);
    }

    public static function gradoTexto(?int $grado): string
    {
        return $grado === null ? '—' : (self::grados()[$grado] ?? (string) $grado);
    }

    /** Llave de examen de admisión (PREJARDIN…ONCE) → grado de matrícula (-2…11). */
    public static function gradoDesdeAdmision(?string $key): ?int
    {
        $i = array_search(strtoupper((string) $key), ExamenesAdmision::ORDEN, true);

        return $i === false ? null : $i - 2;
    }

    /** Grado de matrícula (-2…11) → llave del examen de admisión. */
    public static function gradoAAdmision(?int $grado): ?string
    {
        return $grado === null ? null : (ExamenesAdmision::ORDEN[$grado + 2] ?? null);
    }

    /** Siguiente código libre del año: AA000, AA001… (máximo + 1, nunca por conteo). */
    public static function siguienteCodigo(int $anio): int
    {
        $base = ($anio % 100) * 1000;
        $tope = $base + 999;

        $max = max(
            (int) DB::table('ESTUDIANTES')->whereBetween('CODIGO', [$base, $tope])->max('CODIGO'),
            (int) MatInscripcion::whereBetween('CODIGO', [$base, $tope])->max('CODIGO'),
        );

        $siguiente = $max ? $max + 1 : $base;
        if ($siguiente > $tope) {
            throw new \RuntimeException("Se agotaron los códigos del año {$anio}.");
        }

        return $siguiente;
    }

    /**
     * Código para un estudiante de prueba (creado_por = 'prueba'): rango 99000-99999,
     * aparte del año, para que las pruebas de secretaría no gasten el AA000 real.
     */
    public static function siguienteCodigoPrueba(): int
    {
        $max = (int) MatInscripcion::whereBetween('CODIGO', [99000, 99999])->max('CODIGO');

        return $max ? $max + 1 : 99000;
    }

    /** Letras y números sin los que se confunden al dictar o copiar (0/O, 1/I/L). */
    const ALFABETO_ORDEN = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789';

    /** Código de orden de matrícula al azar y único: K7QM-4TZP. */
    public static function nuevoCodigoOrden(): string
    {
        do {
            $c = '';
            for ($i = 0; $i < 8; $i++) {
                $c .= self::ALFABETO_ORDEN[random_int(0, strlen(self::ALFABETO_ORDEN) - 1)];
            }
            $codigo = substr($c, 0, 4) . '-' . substr($c, 4);
        } while (MatInscripcion::where('codigo_orden', $codigo)->exists());

        return $codigo;
    }

    /** Normaliza lo que escribe la familia: "k7qm 4tzp" → "K7QM-4TZP". */
    public static function normalizarCodigoOrden(?string $codigo): string
    {
        $c = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string) $codigo));

        return strlen($c) === 8 ? substr($c, 0, 4) . '-' . substr($c, 4) : $c;
    }

    /**
     * Parte "NOMBRES APELLIDOS" (así se escriben en admisión) en los cuatro campos
     * oficiales. Es una suposición: secretaría debe verificarlo en la pestaña Datos.
     */
    public static function partirNombre(string $completo): array
    {
        $p = preg_split('/\s+/', trim(mb_strtoupper($completo)), -1, PREG_SPLIT_NO_EMPTY);

        return match (count($p)) {
            0       => [],
            1       => ['NOMBRE1' => $p[0]],
            2       => ['NOMBRE1' => $p[0], 'APELLIDO1' => $p[1]],
            3       => ['NOMBRE1' => $p[0], 'APELLIDO1' => $p[1], 'APELLIDO2' => $p[2]],
            default => ['NOMBRE1' => $p[0], 'NOMBRE2' => implode(' ', array_slice($p, 1, count($p) - 3)),
                        'APELLIDO1' => $p[count($p) - 2], 'APELLIDO2' => $p[count($p) - 1]],
        };
    }

    /** ¿El parentesco escrito en la entrevista corresponde a madre, padre u otro? */
    public static function rolParentesco(?string $parentesco): ?string
    {
        $p = mb_strtoupper(trim((string) $parentesco));
        if ($p === '') {
            return null;
        }
        if (in_array($p, ['MADRE', 'MAMA', 'MAMÁ'], true)) {
            return 'madre';
        }
        if (in_array($p, ['PADRE', 'PAPA', 'PAPÁ'], true)) {
            return 'padre';
        }
        if (str_starts_with($p, 'PROGENIT')) {
            return str_ends_with($p, 'A') ? 'madre' : 'padre';
        }

        return 'otro';
    }

    /**
     * Datos de matrícula que ya se conocen por el examen o la entrevista.
     * Solo llena lo que esté vacío en $datos.
     */
    public static function datosDesdeAdmision(?AdmisionEvaluacion $ev, ?AdmisionEntrevista $en, array $datos = []): array
    {
        $nuevos = [];
        $nombre = $en->aspirante_nombre ?? $ev->aspirante_nombre ?? '';
        $nuevos += self::partirNombre($nombre);

        if ($en) {
            $nuevos += array_filter([
                'FECH_NACIMIENTO' => optional($en->fecha_nacimiento)->toDateString(),
                'LUG_NACIMIENTO'  => $en->lugar_nacimiento,
                'DIRECCION'       => $en->direccion,
            ]);

            $rol = self::rolParentesco($en->acudiente_parentesco);
            $acudiente = array_filter([
                'nombre' => $en->acudiente,
                'cel'    => $en->acudiente_telefono ?: $en->telefono,
                'email'  => $en->acudiente_correo,
            ]);
            if ($acudiente && $rol === 'madre') {
                $nuevos += array_filter(['REG_MADRE' => 'SÍ', 'MADRE' => $acudiente['nombre'] ?? null,
                    'CEL_MADRE' => $acudiente['cel'] ?? null, 'EMAIL_MADRE' => $acudiente['email'] ?? null,
                    'ACUDIENTE' => 'MAMÁ']);
            } elseif ($acudiente && $rol === 'padre') {
                $nuevos += array_filter(['REG_PADRE' => 'SÍ', 'PADRE' => $acudiente['nombre'] ?? null,
                    'CEL_PADRE' => $acudiente['cel'] ?? null, 'EMAIL_PADRE' => $acudiente['email'] ?? null,
                    'ACUDIENTE' => 'PAPÁ']);
            } elseif ($acudiente && $rol === 'otro') {
                $parentesco = mb_strtoupper($en->acudiente_parentesco);
                $nuevos += array_filter(['REGISTRA_ACUD' => 'SÍ', 'ACUD' => $acudiente['nombre'] ?? null,
                    'PARENTESCO_ACUD' => in_array($parentesco, config('matriculas.catalogos.parentesco', []), true) ? $parentesco : 'OTRO',
                    'CEL_ACUD' => $acudiente['cel'] ?? null, 'EMAIL_ACUD' => $acudiente['email'] ?? null,
                    'ACUDIENTE' => 'OTRO']);
            }
        } elseif ($ev && $ev->acudiente) {
            // El examen solo trae nombre y teléfono del acudiente, sin parentesco:
            // queda como nota para que secretaría lo ubique.
            $nuevos['OBS_ADMISION'] = trim("Acudiente en el examen: {$ev->acudiente} {$ev->telefono}");
        }

        foreach ($nuevos as $campo => $valor) {
            if (($datos[$campo] ?? '') === '' && $valor !== null && $valor !== '') {
                $datos[$campo] = $valor;
            }
        }

        return $datos;
    }

    /**
     * Busca la inscripción del aspirante en el año (por documento) o la crea.
     * La usan el examen y la entrevista al guardarse sin inscripción.
     */
    public static function paraAspirante(?AdmisionEvaluacion $ev, ?AdmisionEntrevista $en, ?string $usuario): MatInscripcion
    {
        $anio      = self::anioActual();
        $documento = self::limpiarDocumento($en->aspirante_documento ?? $ev->aspirante_documento ?? null);

        $nombre = $en->aspirante_nombre ?? $ev->aspirante_nombre ?? '';

        if ($documento) {
            $ins = MatInscripcion::where('anio', $anio)->where('documento', $documento)->first();
        } else {
            // Sin documento: mismo nombre (APELLIDOS NOMBRES) en el año
            $p = self::partirNombre($nombre);
            $clave = implode(' ', array_filter([$p['APELLIDO1'] ?? null, $p['APELLIDO2'] ?? null, $p['NOMBRE1'] ?? null, $p['NOMBRE2'] ?? null]));
            $ins = $clave !== '' ? MatInscripcion::where('anio', $anio)->where('nombre_completo', $clave)->first() : null;
        }

        if (!$ins) {
            $ins = new MatInscripcion([
                'anio'           => $anio,
                'tipo'           => 'nuevo',
                'documento'      => $documento,
                'documento_tipo' => $en->documento_tipo ?? null,
                'grado'          => self::gradoDesdeAdmision($en->grado_key ?? $ev->grado_key ?? null),
                'estado'         => 'inscrito',
                'creado_por'     => $usuario,
            ]);
        }

        $ins->datos = self::datosDesdeAdmision($ev, $en, $ins->datos ?? []);
        if (!$ins->documento && $documento) {
            $ins->documento = $documento;
        }
        if (!$ins->documento_tipo && ($en->documento_tipo ?? null)) {
            $ins->documento_tipo = $en->documento_tipo;
        }
        $ins->sincronizarResumen($nombre ?: null);
        $nueva = !$ins->exists;
        $ins->save();

        if ($nueva) {
            $ins->registrar('creada', 'Creada desde ' . ($en ? 'la entrevista' : 'el examen') . ' de admisión.', null, $usuario);
        }

        return $ins;
    }

    /** Lleva el estado de la inscripción según la decisión de rectoría. */
    public static function aplicarDecision(MatInscripcion $ins, ?string $decision, ?string $usuario): void
    {
        $nuevo = self::DECISION_A_ESTADO[$decision ?? ''] ?? null;
        if (!$nuevo || $ins->estado === $nuevo || !in_array($ins->estado, self::ESTADOS_ADMISION, true)) {
            return;
        }
        $ins->cambiarEstado($nuevo, 'Decisión de rectoría: ' . (EntrevistaAdmision::DECISION_RECTORIA[$decision] ?? $decision) . '.', $usuario, 'decision_rectoria');
    }

    public static function limpiarDocumento(?string $doc): ?string
    {
        $doc = preg_replace('/[^0-9A-Za-z]/', '', (string) $doc);

        return $doc === '' ? null : strtoupper($doc);
    }
}
