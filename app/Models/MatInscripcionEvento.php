<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MatInscripcionEvento extends Model
{
    protected $table = 'mat_inscripcion_eventos';

    const UPDATED_AT = null;

    protected $fillable = ['inscripcion_id', 'accion', 'estado_anterior', 'estado_nuevo', 'observacion', 'usuario'];

    protected $casts = ['created_at' => 'datetime'];
}
