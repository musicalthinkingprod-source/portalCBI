<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Soporte de matrícula (el archivo vive en Google Drive). */
class MatDocumento extends Model
{
    protected $table = 'mat_documentos';

    protected $fillable = [
        'inscripcion_id', 'clave', 'nombre_archivo', 'drive_file_id', 'mime', 'tamano',
        'estado', 'motivo_rechazo', 'revisado_por', 'revisado_at', 'subido_por',
    ];

    protected $casts = ['revisado_at' => 'datetime'];

    public function inscripcion(): BelongsTo
    {
        return $this->belongsTo(MatInscripcion::class, 'inscripcion_id');
    }
}
