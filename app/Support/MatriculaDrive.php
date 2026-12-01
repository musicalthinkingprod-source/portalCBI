<?php

namespace App\Support;

use App\Models\MatDocumento;
use App\Models\MatInscripcion;
use App\Services\GoogleDriveService;

/**
 * Carpetas y documentos de matrícula en Google Drive.
 *
 *   Documentos matrículas / Matrículas 2027 / Nuevos / INS-0001 PARRA RICO SAMUEL FELIPE / …
 *
 * La carpeta se identifica por su ID (mat_inscripciones.drive_folder_id), así que
 * renombrarla al asignar el código (27001 …) no rompe nada. El subdominio de
 * matrículas usa esta misma clase para que la familia suba sus documentos.
 */
class MatriculaDrive
{
    public function __construct(private GoogleDriveService $drive) {}

    public static function make(): self
    {
        return new self(app(GoogleDriveService::class));
    }

    /** ID de la carpeta del estudiante; la crea (con su año y tipo) si aún no existe. */
    public function carpeta(MatInscripcion $ins): string
    {
        if ($ins->drive_folder_id) {
            return $ins->drive_folder_id;
        }

        $raiz = env('GOOGLE_DRIVE_MATRICULAS_FOLDER');
        if (!$raiz) {
            throw new \RuntimeException('Falta configurar GOOGLE_DRIVE_MATRICULAS_FOLDER en el .env.');
        }

        $anio = $this->drive->carpeta('Matrículas ' . $ins->anio, $raiz);
        $tipo = $this->drive->carpeta($ins->tipo === 'antiguo' ? 'Antiguos' : 'Nuevos', $anio);
        $id   = $this->drive->carpeta($this->nombreCarpeta($ins), $tipo);

        $ins->forceFill(['drive_folder_id' => $id])->save();

        return $id;
    }

    /** "INS-0001 PARRA RICO SAMUEL FELIPE" o, con código, "27001 PARRA RICO SAMUEL FELIPE". */
    public function nombreCarpeta(MatInscripcion $ins): string
    {
        return $ins->etiquetaCodigo() . ' ' . $ins->nombre_completo;
    }

    /** Pone a la carpeta el nombre actual (tras asignar código o corregir el nombre). */
    public function renombrarCarpeta(MatInscripcion $ins): void
    {
        if ($ins->drive_folder_id) {
            $this->drive->renombrar($ins->drive_folder_id, $this->nombreCarpeta($ins));
        }
    }

    /**
     * Sube (o reemplaza) el documento $clave. Si ya había uno, el archivo anterior
     * se borra de Drive para que en la carpeta solo quede la versión vigente.
     * Queda en estado "pendiente" para que secretaría lo revise.
     */
    public function subirDocumento(MatInscripcion $ins, string $clave, string $nombreDoc, string $contenido,
                                   string $nombreOriginal, string $mime, string $subidoPor): MatDocumento
    {
        $carpeta = $this->carpeta($ins);
        $ext = strtolower(pathinfo($nombreOriginal, PATHINFO_EXTENSION)) ?: 'pdf';
        $nombreDrive = mb_substr("{$clave} - {$nombreDoc}", 0, 150) . ".{$ext}";

        $nuevoId = $this->drive->subir($contenido, $nombreDrive, $mime, $carpeta);

        $doc = MatDocumento::firstOrNew(['inscripcion_id' => $ins->id, 'clave' => $clave]);
        $anterior = $doc->drive_file_id;

        try {
            $doc->fill([
                'nombre_archivo' => mb_substr($nombreOriginal, 0, 200),
                'drive_file_id'  => $nuevoId,
                'mime'           => $mime,
                'tamano'         => strlen($contenido),
                'estado'         => 'pendiente',
                'motivo_rechazo' => null,
                'revisado_por'   => null,
                'revisado_at'    => null,
                'subido_por'     => $subidoPor,
            ])->save();
        } catch (\Throwable $e) {
            try { $this->drive->borrar($nuevoId); } catch (\Throwable) {}
            throw $e;
        }

        if ($anterior && $anterior !== $nuevoId) {
            try { $this->drive->borrar($anterior); } catch (\Throwable) {}   // si ya no existe, no importa
        }

        return $doc;
    }

    /** Contenido del archivo, para mostrarlo dentro del portal sin exponer Drive. */
    public function contenido(MatDocumento $doc): string
    {
        return $this->drive->contenido($doc->drive_file_id);
    }
}
