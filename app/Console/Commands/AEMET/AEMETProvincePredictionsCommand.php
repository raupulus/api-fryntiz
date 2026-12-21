<?php

declare(strict_types=1);

namespace App\Console\Commands\AEMET;

use App\Console\Commands\AEMET\Concerns\ValidatesAemetPayload;
use App\Enums\AemetNarrativeHorizonEnum;
use App\Models\WeatherStation\AEMET\AEMETProvincePrediction;
use App\Services\WeatherStation\OfficialWeatherService;
use Illuminate\Console\Command;

/**
 * Sincroniza las predicciones narrativas oficiales en texto plano de AEMET
 * para las provincias configuradas en `config('aemet.province_narratives')`
 * (las 8 provincias de Andalucía para hoy, y Cádiz también para mañana).
 */
class AEMETProvincePredictionsCommand extends Command
{
    use ValidatesAemetPayload;

    protected $signature = 'aemet:province-predictions
        {--no-delay : Omite la pausa entre peticiones (solo pruebas)}
        {--delay= : Segundos de pausa entre peticiones (por defecto el configurado en aemet.rate_limit.seconds_between_requests)}';

    protected $description = 'Predicciones narrativas oficiales de AEMET por provincia (Andalucía)';

    public function handle(): int
    {
        $this->info('AEMET · predicciones narrativas provinciales: comenzando.');

        /** @var array<string, array{slug: string, name: string, horizons: list<string>}> $provinces */
        $provinces = (array) config('aemet.province_narratives', []);
        $delayOption = $this->option('delay');
        $delaySeconds = match (true) {
            (bool) $this->option('no-delay') => 0,
            $delayOption !== null && is_numeric($delayOption) => max(0, (int) $delayOption),
            default => max(0, (int) config('aemet.rate_limit.seconds_between_requests', 5)),
        };

        $tasks = [];
        foreach ($provinces as $provinceCode => $meta) {
            foreach ($meta['horizons'] ?? [] as $horizonValue) {
                $horizon = AemetNarrativeHorizonEnum::tryFrom((string) $horizonValue);

                if ($horizon === null) {
                    continue;
                }

                $tasks[] = [
                    'province_code' => (string) $provinceCode,
                    'province_slug' => (string) $meta['slug'],
                    'province_name' => (string) $meta['name'],
                    'horizon' => $horizon,
                ];
            }
        }

        $totalTasks = count($tasks);

        foreach ($tasks as $index => $task) {
            $label = sprintf('province-prediction:%s:%s', $task['province_slug'], $task['horizon']->value);

            $this->guardedSave(
                $label,
                static function () use ($task): ?array {
                    $payload = \AEMETHelper::getProvincePrediction($task['province_code'], $task['horizon']);

                    if ($payload === null) {
                        return null;
                    }

                    return [[
                        'province_code' => $task['province_code'],
                        'province_slug' => $task['province_slug'],
                        'province_name' => $task['province_name'],
                        'horizon' => $task['horizon']->value,
                        'text' => $payload['text'],
                        'valid_label' => $payload['valid_label'],
                        'elaborated_at' => $payload['elaborated_at'],
                        'fetched_at' => $payload['fetched_at'],
                    ]];
                },
                [AEMETProvincePrediction::class, 'saveFromApi'],
            );

            if ($delaySeconds > 0 && $index < $totalTasks - 1) {
                sleep($delaySeconds);
            }
        }

        OfficialWeatherService::invalidateCache();

        $this->info('AEMET · predicciones narrativas provinciales: terminado.');

        return self::SUCCESS;
    }
}
