<?php

declare(strict_types=1);

namespace App\Http\Resources\V2\WeatherStation;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Serializa el parte meteorológico oficial, observación en estación, avisos CAP,
 * predicciones diaria/horaria, boletín marítimo costero, mareas y predicción
 * narrativa para una ciudad o provincia (`/api/v2/weather-station-official/cities/{city}`
 * y `/api/v2/weather-station-official/provinces/{province}`).
 */
class OfficialWeatherResource extends JsonResource
{
    /**
     * @param  array<string, mixed>  $resource
     * @param  list<string>|null  $sections  Secciones a incluir; null devuelve todas.
     */
    public function __construct(mixed $resource, private readonly ?array $sections = null)
    {
        parent::__construct($resource);
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var array<string, mixed> $data */
        $data = $this->resource;

        $payload = [
            'municipality' => $data['municipality'],
            'province' => $data['province'],
            'province_code' => $data['province_code'],
            'aemet_code' => $data['aemet_code'],
            'updated_at' => $data['updated_at'],
            'updated_at_iso' => $data['updated_at_iso'],
        ];

        if ($this->shouldInclude('weather')) {
            $payload['weather'] = $data['weather'] === null ? null : [
                'source' => $data['weather']['source'],
                'current_temp' => $data['weather']['current_temp'],
                'temp_max' => $data['weather']['temp_max'],
                'temp_min' => $data['weather']['temp_min'],
                'sky_state' => $data['weather']['sky_state'],
                'wind_direction' => $data['weather']['wind_direction'],
                'wind_speed_kmh' => $data['weather']['wind_speed_kmh'],
                'uv_max' => $data['weather']['uv_max'],
                'rain_prob' => $data['weather']['rain_prob'],
                'sea_temp' => $data['weather']['sea_temp'],
            ];
        }

        if ($this->shouldInclude('observation')) {
            $payload['observation'] = $data['observation'] === null ? null : [
                'station_id' => $data['observation']['station_id'],
                'station_zone' => $data['observation']['station_zone'],
                'station_name' => $data['observation']['station_name'],
                'observed_at' => $data['observation']['observed_at'],
                'temp' => $data['observation']['temp'],
                'temp_min' => $data['observation']['temp_min'],
                'temp_max' => $data['observation']['temp_max'],
                'wind_speed_kmh' => $data['observation']['wind_speed_kmh'],
                'wind_gust_kmh' => $data['observation']['wind_gust_kmh'],
                'wind_direction' => $data['observation']['wind_direction'],
                'wind_direction_label' => $data['observation']['wind_direction_label'],
                'wind_direction_degrees' => $data['observation']['wind_direction_degrees'],
                'humidity' => $data['observation']['humidity'],
                'precipitation_mm' => $data['observation']['precipitation_mm'],
                'pressure_hpa' => $data['observation']['pressure_hpa'],
                'pressure_source' => $data['observation']['pressure_source'],
            ];
        }

        if ($this->shouldInclude('warnings')) {
            $payload['warnings'] = $data['warnings'];
        }

        if ($this->shouldInclude('daily_forecast')) {
            $payload['daily_forecast'] = $data['daily_forecast'];
        }

        if ($this->shouldInclude('hourly_forecast')) {
            $payload['hourly_forecast'] = $data['hourly_forecast'];
        }

        if ($this->shouldInclude('maritime')) {
            $payload['maritime'] = $data['maritime'] === null ? null : [
                'coast_code' => $data['maritime']['coast_code'],
                'zone_id' => $data['maritime']['zone_id'],
                'zone_name' => $data['maritime']['zone_name'],
                'subzone_id' => $data['maritime']['subzone_id'],
                'subzone_name' => $data['maritime']['subzone_name'],
                'sea_state' => $data['maritime']['sea_state'],
                'text' => $data['maritime']['text'],
                'general_situation' => $data['maritime']['general_situation'],
                'valid_from' => $data['maritime']['valid_from'],
                'valid_until' => $data['maritime']['valid_until'],
                'is_valid' => $data['maritime']['is_valid'],
            ];
        }

        if ($this->shouldInclude('tides')) {
            $payload['tides'] = $data['tides'] === null ? null : [
                'source' => $data['tides']['source'],
                'attribution' => $data['tides']['attribution'],
                'attribution_url' => $data['tides']['attribution_url'],
                'reference_datum' => $data['tides']['reference_datum'],
                'forecast_generated_at' => $data['tides']['forecast_generated_at'],
                'coefficient' => $data['tides']['coefficient'],
                'is_aguaje' => $data['tides']['is_aguaje'],
                'type_label' => $data['tides']['type_label'],
                'lunar_day' => $data['tides']['lunar_day'],
                'events' => $data['tides']['events'],
                'upcoming_events' => $data['tides']['upcoming_events'],
            ];
        }

        if ($this->shouldInclude('narrative')) {
            $payload['narrative'] = [
                'province_code' => $data['narrative']['province_code'],
                'province_name' => $data['narrative']['province_name'],
                'today' => $data['narrative']['today'],
                'tomorrow' => $data['narrative']['tomorrow'],
            ];
        }

        if ($this->shouldInclude('earthquakes')) {
            $payload['earthquakes'] = $data['earthquakes'];
        }

        if ($this->shouldInclude('attribution')) {
            $payload['attribution'] = [
                'aemet' => $data['attribution']['aemet'],
                'tides' => $data['attribution']['tides'],
                'ign' => $data['attribution']['ign'],
            ];
        }

        return $payload;
    }

    private function shouldInclude(string $section): bool
    {
        return $this->sections === null || in_array($section, $this->sections, true);
    }
}
