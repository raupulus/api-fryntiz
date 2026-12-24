<?php

declare(strict_types=1);

namespace Database\Factories\Ign;

use App\Enums\IgnEarthquakeAlertLevelEnum;
use App\Models\Ign\IgnEarthquake;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<IgnEarthquake>
 */
class IgnEarthquakeFactory extends Factory
{
    protected $model = IgnEarthquake::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $eventId = 'es2026'.strtolower($this->faker->unique()->lexify('?????'));
        $magnitude = $this->faker->randomFloat(1, 1.5, 4.8);

        return [
            'event_id' => $eventId,
            'occurred_at' => now()->utc()->subHours($this->faker->numberBetween(1, 72)),
            'magnitude' => $magnitude,
            'magnitude_type' => 'mbLg',
            'alert_level' => IgnEarthquakeAlertLevelEnum::fromMagnitude($magnitude),
            'depth_km' => $this->faker->randomFloat(1, 2.0, 35.0),
            'max_intensity' => $magnitude >= 3.0 ? 'III' : null,
            'lat' => 36.6812,
            'lon' => -6.8901,
            'location_raw' => 'GOLFO DE CÁDIZ',
            'province_code' => null,
            'province_slug' => null,
            'province_name' => null,
            'affected_province_codes' => ['11', '21'],
            'is_offshore' => true,
            'is_felt' => $magnitude >= 3.0,
            'source' => 'ign_viewer',
            'detail_url' => "https://www.ign.es/web/ign/portal/sis-catalogo-terremotos/-/catalogo-terremotos/detailTerremoto?evid={$eventId}",
            'last_synced_at' => now()->utc(),
        ];
    }

    /**
     * Terremoto terrestre en Granada (ej. M 4.6).
     */
    public function granada(float $magnitude = 4.6): static
    {
        return $this->state(fn (): array => [
            'magnitude' => $magnitude,
            'alert_level' => IgnEarthquakeAlertLevelEnum::fromMagnitude($magnitude),
            'depth_km' => 5.0,
            'max_intensity' => $magnitude >= 4.0 ? 'IV' : null,
            'lat' => 37.0589,
            'lon' => -3.9167,
            'location_raw' => 'S CACÍN.GR',
            'province_code' => '18',
            'province_slug' => 'granada',
            'province_name' => 'Granada',
            'affected_province_codes' => ['18'],
            'is_offshore' => false,
            'is_felt' => $magnitude >= 3.5,
        ]);
    }

    /**
     * Terremoto marítimo en el Golfo de Cádiz.
     */
    public function gulfOfCadiz(float $magnitude = 3.6): static
    {
        return $this->state(fn (): array => [
            'magnitude' => $magnitude,
            'alert_level' => IgnEarthquakeAlertLevelEnum::fromMagnitude($magnitude),
            'depth_km' => 17.0,
            'max_intensity' => $magnitude >= 3.0 ? 'I-II' : null,
            'lat' => 36.5768,
            'lon' => -7.4985,
            'location_raw' => 'GOLFO DE CÁDIZ',
            'province_code' => null,
            'province_slug' => null,
            'province_name' => null,
            'affected_province_codes' => ['11', '21'],
            'is_offshore' => true,
            'is_felt' => $magnitude >= 3.0,
        ]);
    }
}
