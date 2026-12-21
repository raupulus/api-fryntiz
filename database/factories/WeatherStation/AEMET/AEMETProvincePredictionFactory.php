<?php

declare(strict_types=1);

namespace Database\Factories\WeatherStation\AEMET;

use App\Enums\AemetNarrativeHorizonEnum;
use App\Models\WeatherStation\AEMET\AEMETProvincePrediction;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Factory para predicciones narrativas oficiales por provincia de AEMET.
 *
 * @extends Factory<AEMETProvincePrediction>
 */
class AEMETProvincePredictionFactory extends Factory
{
    protected $model = AEMETProvincePrediction::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'province_code' => '11',
            'province_slug' => 'cadiz',
            'province_name' => 'Cádiz',
            'horizon' => AemetNarrativeHorizonEnum::Today,
            'text' => "AGENCIA ESTATAL DE METEOROLOGÍA\nPREDICCIÓN PARA LA PROVINCIA DE CÁDIZ\nDÍA 21 DE DICIEMBRE DE 2026 A LAS 08:30 HORA OFICIAL\nPREDICCIÓN VÁLIDA PARA EL LUNES 21\n\nCielos poco nubosos o despejados.",
            'valid_label' => 'PREDICCIÓN VÁLIDA PARA EL LUNES 21',
            'elaborated_at' => now()->subHour(),
            'fetched_at' => now(),
        ];
    }

    /**
     * Configura la predicción para el horizonte de mañana.
     */
    public function tomorrow(): static
    {
        return $this->state(fn (): array => [
            'horizon' => AemetNarrativeHorizonEnum::Tomorrow,
            'valid_label' => 'PREDICCIÓN VÁLIDA PARA EL MARTES 22',
        ]);
    }
}
