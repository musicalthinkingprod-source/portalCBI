<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Requiere en el servidor: * * * * * php /ruta/artisan schedule:run
        // Al cerrar la sustentación de recuperaciones del P4 (R4 en Control de Fechas)
        // arma la lista de habilitaciones pendientes. Una sola vez por año.
        $schedule->command('habilitaciones:generar --auto')
            ->hourly()->timezone('America/Bogota')->withoutOverlapping();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
