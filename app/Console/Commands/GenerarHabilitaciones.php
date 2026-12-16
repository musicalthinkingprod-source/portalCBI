<?php

namespace App\Console\Commands;

use App\Support\AnioAcademico;
use App\Support\Habilitaciones;
use Illuminate\Console\Command;

/**
 * Arma el reporte de habilitaciones desde las notas definitivas: quien pierde
 * materias (sin llegar a 3 áreas) queda con cada una en P (pendiente). No toca
 * a los estudiantes que ya están en el reporte.
 *
 *   php artisan habilitaciones:generar              (simula)
 *   php artisan habilitaciones:generar --ejecutar
 *   php artisan habilitaciones:generar --auto       (tarea diaria: solo si ya cerró R4 y una vez por año)
 */
class GenerarHabilitaciones extends Command
{
    protected $signature = 'habilitaciones:generar {--anio= : Año lectivo (por defecto el activo)} {--ejecutar : Guardar; sin esto solo muestra} {--auto : Solo al cerrar R4, una vez por año}';

    protected $description = 'Genera las habilitaciones pendientes (P) a partir de las notas definitivas';

    public function handle(): int
    {
        $anio = (int) ($this->option('anio') ?: AnioAcademico::actual());

        if ($this->option('auto')) {
            $codigos = Habilitaciones::generarSiCerroR4($anio);
            $this->info($codigos === null
                ? "Habilitaciones {$anio}: todavía no toca (R4 sin cerrar o ya se generaron)."
                : "Habilitaciones {$anio}: " . count($codigos) . ' estudiantes agregados como pendientes.');
            return self::SUCCESS;
        }

        $ejecutar = (bool) $this->option('ejecutar');
        $codigos  = Habilitaciones::generarPendientes($anio, 'CONSOLA', $ejecutar);
        $this->info(($ejecutar ? 'Agregados' : 'Se agregarían') . ' como pendientes: ' . count($codigos) . ' estudiantes'
            . ($codigos ? ' → ' . implode(', ', $codigos) : ''));
        if (!$ejecutar) {
            $this->comment('Nada cambió. Para guardar: agregue --ejecutar');
        }

        return self::SUCCESS;
    }
}
