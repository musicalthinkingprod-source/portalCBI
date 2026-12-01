<?php

namespace App\Models;

use App\Support\Inscripciones;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Expediente de un estudiante en el proceso de admisión y matrícula de un año. */
class MatInscripcion extends Model
{
    protected $table = 'mat_inscripciones';

    protected $fillable = [
        'anio', 'tipo', 'formulario', 'formulario_fecha', 'CODIGO', 'observaciones', 'compromisos', 'promocion', 'bibliobanco', 'saldo_cartera',
        'documento_tipo', 'documento', 'fecha_nacimiento', 'nombre_completo', 'grado',
        'estado', 'datos', 'pasos', 'drive_folder_id',
        'orden_at', 'orden_por', 'codigo_orden', 'orden_enviada_at', 'orden_enviada_a', 'familia_ingreso_at', 'enviada_at',
        'autorizado_por', 'autorizado_at', 'firmado_por', 'firmado_at',
        'creado_por',
    ];

    protected $casts = [
        'datos'            => 'array',
        'pasos'            => 'array',
        'compromisos'      => 'array',
        'fecha_nacimiento' => 'date',
        'formulario_fecha' => 'date',
        'autorizado_at'    => 'datetime',
        'firmado_at'       => 'datetime',
        'orden_at'         => 'datetime',
        'orden_enviada_at' => 'datetime',
        'familia_ingreso_at' => 'datetime',
        'enviada_at'       => 'datetime',
        'grado'            => 'integer',
        'CODIGO'           => 'integer',
    ];

    public function evaluaciones(): HasMany
    {
        return $this->hasMany(AdmisionEvaluacion::class, 'inscripcion_id')->latest();
    }

    public function entrevistas(): HasMany
    {
        return $this->hasMany(AdmisionEntrevista::class, 'inscripcion_id')->latest();
    }

    public function documentos(): HasMany
    {
        return $this->hasMany(MatDocumento::class, 'inscripcion_id');
    }

    public function avance(): \App\Support\AvanceMatricula
    {
        return \App\Support\AvanceMatricula::de($this);
    }

    public function eventos(): HasMany
    {
        return $this->hasMany(MatInscripcionEvento::class, 'inscripcion_id')->orderByDesc('id');
    }

    /** Código oficial si ya lo tiene; si no, el número de inscripción. */
    public function etiquetaCodigo(): string
    {
        return $this->CODIGO ? (string) $this->CODIGO : $this->numeroInscripcion();
    }

    public function numeroInscripcion(): string
    {
        return 'INS-' . str_pad((string) $this->id, 4, '0', STR_PAD_LEFT);
    }

    /** "NOMBRES APELLIDOS", como se escribe en examen y entrevista. */
    public function nombreNatural(): string
    {
        $d = $this->datos ?? [];
        $partes = array_filter([$d['NOMBRE1'] ?? null, $d['NOMBRE2'] ?? null, $d['APELLIDO1'] ?? null, $d['APELLIDO2'] ?? null]);

        return $partes ? implode(' ', $partes) : (string) $this->nombre_completo;
    }

    public function dato(string $campo): ?string
    {
        $v = $this->datos[$campo] ?? null;

        return $v === null || $v === '' ? null : (string) $v;
    }

    /**
     * Actualiza las columnas de resumen (nombre, fecha, documento) desde `datos`.
     * $nombreRespaldo se usa si aún no hay nombres separados.
     */
    public function sincronizarResumen(?string $nombreRespaldo = null): void
    {
        $d = $this->datos ?? [];

        $partes = array_filter([$d['APELLIDO1'] ?? null, $d['APELLIDO2'] ?? null, $d['NOMBRE1'] ?? null, $d['NOMBRE2'] ?? null]);
        $nombre = $partes ? implode(' ', $partes) : ($nombreRespaldo ?: $this->nombre_completo);
        $this->nombre_completo = mb_substr(mb_strtoupper(trim((string) $nombre)), 0, 160) ?: 'SIN NOMBRE';

        if (!empty($d['FECH_NACIMIENTO'])) {
            $this->fecha_nacimiento = $d['FECH_NACIMIENTO'];
        }

        // Documento: el formulario (TIPO_DOC + NUM_DOC) manda; las columnas
        // documento / documento_tipo son su copia para buscar e ingresar.
        $codigos = config('matriculas.tipo_documento_codigo', []);
        if (!empty($d['NUM_DOC'])) {
            $this->documento = \App\Support\Inscripciones::limpiarDocumento($d['NUM_DOC']);
            $this->documento_tipo = $codigos[$d['TIPO_DOC'] ?? ''] ?? $this->documento_tipo;
        } elseif ($this->documento) {
            $d['NUM_DOC'] = $this->documento;
            if (empty($d['TIPO_DOC']) && ($tipo = array_search($this->documento_tipo, $codigos, true)) !== false) {
                $d['TIPO_DOC'] = $tipo;
            }
            $this->datos = $d;
        }
    }

    /** Deja constancia en el historial. */
    public function registrar(string $accion, ?string $observacion = null, ?string $estadoAnterior = null, ?string $usuario = null): void
    {
        $this->eventos()->create([
            'accion'          => $accion,
            'estado_anterior' => $estadoAnterior,
            'estado_nuevo'    => $this->estado,
            'observacion'     => $observacion,
            'usuario'         => $usuario,
        ]);
    }

    public function cambiarEstado(string $nuevo, ?string $observacion, ?string $usuario, string $accion = 'cambio_estado'): void
    {
        $anterior = $this->estado;
        $this->estado = $nuevo;
        $this->save();
        $this->registrar($accion, $observacion, $anterior, $usuario);
    }

    public function estadoTexto(): string
    {
        return Inscripciones::estadoTexto($this->estado);
    }

    public function estadoClase(): string
    {
        return Inscripciones::estadoClase($this->estado);
    }

    public function gradoTexto(): string
    {
        return Inscripciones::gradoTexto($this->grado);
    }
}
