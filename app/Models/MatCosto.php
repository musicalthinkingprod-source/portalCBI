<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Costos del contrato de matrícula de un estudiante en un año. */
class MatCosto extends Model
{
    protected $table = 'mat_costos';

    protected $fillable = [
        'anio', 'tipo', 'CODIGO', 'inscripcion_id', 'nombre', 'grado',
        'matricula', 'pension', 'bibliobanco', 'archivo',
    ];

    protected $casts = [
        'CODIGO'      => 'integer',
        'matricula'   => 'integer',
        'pension'     => 'integer',
        'bibliobanco' => 'integer',
    ];

    /** Costos de la inscripción: los nuevos por inscripción, los antiguos por CODIGO. */
    public static function de(MatInscripcion $ins): ?self
    {
        return static::where('anio', $ins->anio)->where('inscripcion_id', $ins->id)->first()
            ?? ($ins->CODIGO ? static::where('anio', $ins->anio)->where('CODIGO', $ins->CODIGO)->first() : null);
    }
}
