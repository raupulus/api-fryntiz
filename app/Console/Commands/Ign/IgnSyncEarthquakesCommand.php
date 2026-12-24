<?php

declare(strict_types=1);

namespace App\Console\Commands\Ign;

use App\Services\Ign\IgnEarthquakeService;
use Illuminate\Console\Command;

/**
 * Sincroniza terremotos recientes del Instituto Geográfico Nacional (IGN)
 * filtrados por magnitud mínima y provincias configuradas (Andalucía por defecto).
 *
 * Programado cada 10 minutos en `routes/console.php`.
 */
class IgnSyncEarthquakesCommand extends Command
{
    protected $signature = 'ign:sync-earthquakes
        {--force : Ignora la caché ETag para forzar la descarga completa del feed del IGN}';

    protected $description = 'Sincroniza terremotos del IGN (>= magnitud configurada) para las provincias permitidas';

    public function handle(IgnEarthquakeService $service): int
    {
        $force = (bool) $this->option('force');

        $this->info('IGN: iniciando sincronización de terremotos.');

        $result = $service->sync(force: $force);

        if ($result['status'] === 'not_modified') {
            $this->info('IGN: sin cambios desde la última sincronización (HTTP 304 Not Modified).');

            return self::SUCCESS;
        }

        if ($result['status'] === 'error') {
            $this->warn('IGN: no se pudo descargar ninguno de los feeds oficiales (revisa los logs).');

            return self::SUCCESS;
        }

        $this->info(sprintf(
            'IGN (%s): %d recibidos, %d guardados (%d nuevos, %d actualizados), %d descartados por magnitud, %d fuera de provincias configuradas.',
            $result['source'],
            $result['fetched'],
            $result['kept'],
            $result['created'],
            $result['updated'],
            $result['skipped_magnitude'],
            $result['skipped_region'],
        ));

        return self::SUCCESS;
    }
}
