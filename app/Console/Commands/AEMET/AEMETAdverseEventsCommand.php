<?php

declare(strict_types=1);

namespace App\Console\Commands\AEMET;

use App\Models\WeatherStation\AEMET\AEMETAdverseEvents;
use App\Services\WeatherStation\OfficialWeatherService;
use App\Support\WeatherStation\AemetApiKey;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

/**
 * Avisos de fenómenos meteorológicos adversos.
 *
 * Es el único producto que justifica una cadencia corta: cuando hay aviso, AEMET
 * lo emite en momentos concretos (09:00, 11:30, 23:00 y 23:50) y conviene
 * recogerlo pronto. Cada media hora.
 */
class AEMETAdverseEventsCommand extends Command
{
    protected $signature = 'aemet:adverse-events';

    protected $description = 'Avisos de fenómenos meteorológicos adversos (CAP) de Andalucía';

    public function handle(): int
    {
        $this->info('AEMET · avisos adversos: comenzando.');

        try {
            $snapshot = \AEMETHelper::getAvisosCap();
        } catch (\Throwable $e) {
            Log::error('AEMET [avisos_cap]: exception fetching CAP warnings payload.', [
                'message' => $e->getMessage(),
            ]);
            $this->warn('[avisos_cap] error al obtener datos. Ver logs.');
            OfficialWeatherService::invalidateCache();
            $this->info('AEMET · avisos adversos: terminado.');

            return self::SUCCESS;
        }

        // `null` indica fallo de descarga, clave caducada o paquete corrupto:
        // NO se reconcilia la BD para no retirar avisos reales por un error de red.
        if ($snapshot === null) {
            $key = AemetApiKey::status();
            $hint = $key['status'] === AemetApiKey::OK ? '' : ' '.$key['message'];

            Log::warning('AEMET [avisos_cap]: unable to obtain a valid CAP package; keeping current active warnings.'.$hint, [
                'api_key_status' => $key['status'],
            ]);
            $this->warn('[avisos_cap] descarga fallida o paquete inválido. Se conservan los avisos actuales.'.$hint);
            OfficialWeatherService::invalidateCache();
            $this->info('AEMET · avisos adversos: terminado.');

            return self::SUCCESS;
        }

        // Snapshot válido (incluso vacío `[]`): el .tar de AEMET es el estado
        // completo vigente, así que reconciliamos avisos nuevos y retirados/sustituidos.
        try {
            $result = AEMETAdverseEvents::syncFromApi($snapshot);

            if ($result['saved'] === [] && $result['superseded_count'] === 0) {
                $this->info('[avisos_cap] sin novedades.');
            } else {
                $this->info(sprintf(
                    '[avisos_cap] %d vigentes sincronizados, %d sustituidos/retirados.',
                    count($result['saved']),
                    $result['superseded_count'],
                ));
            }
        } catch (\Throwable $e) {
            Log::error('AEMET [avisos_cap]: exception persisting CAP warnings payload.', [
                'message' => $e->getMessage(),
            ]);
            $this->error('[avisos_cap] error al guardar. Ver logs.');
        }

        OfficialWeatherService::invalidateCache();

        $this->info('AEMET · avisos adversos: terminado.');

        return self::SUCCESS;
    }
}
