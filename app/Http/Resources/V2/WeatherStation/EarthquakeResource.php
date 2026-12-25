<?php

declare(strict_types=1);

namespace App\Http\Resources\V2\WeatherStation;

use App\Models\Ign\IgnEarthquake;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Serializa un terremoto registrado desde el Instituto Geográfico Nacional (IGN).
 *
 * @mixin IgnEarthquake
 */
class EarthquakeResource extends JsonResource
{
    private bool $includeAttribution = false;

    /**
     * Incluye el bloque de atribución legal del IGN en la respuesta de detalle.
     *
     * No se pasa por constructor porque `JsonResource::collection()` instancia
     * cada elemento vía `Collection::mapInto()` pasando `($item, $index)` como
     * segundo argumento, lo que convertiría los índices >= 1 en `true`.
     */
    public function withAttribution(): self
    {
        $this->includeAttribution = true;

        return $this;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var IgnEarthquake $earthquake */
        $earthquake = $this->resource;

        $referenceDistance = $earthquake->getAttribute('reference_distance_km');

        $payload = [
            'event_id' => $earthquake->event_id,
            'occurred_at' => $earthquake->occurred_at?->copy()->utc()->toIso8601String(),
            'magnitude' => round((float) $earthquake->magnitude, 2),
            'magnitude_type' => $earthquake->magnitude_type,
            'alert_level' => $earthquake->alert_level->value,
            'depth_km' => $earthquake->depth_km !== null ? round((float) $earthquake->depth_km, 2) : null,
            'max_intensity' => $earthquake->max_intensity,
            'is_felt' => (bool) $earthquake->is_felt,
            'is_offshore' => (bool) $earthquake->is_offshore,
            'location' => $earthquake->location_raw,
            'province_code' => $earthquake->province_code,
            'province_slug' => $earthquake->province_slug,
            'province_name' => $earthquake->province_name,
            'affected_province_codes' => $earthquake->affected_province_codes,
            'affected_provinces' => $earthquake->affectedProvinceNames(),
            'lat' => round((float) $earthquake->lat, 6),
            'lon' => round((float) $earthquake->lon, 6),
            'distance_km' => is_numeric($referenceDistance) ? round((float) $referenceDistance, 1) : null,
            'detail_url' => $earthquake->detail_url,
            'source' => $earthquake->source,
            'last_synced_at' => $earthquake->last_synced_at?->copy()->utc()->toIso8601String(),
        ];

        if ($this->includeAttribution) {
            $payload['attribution'] = config('ign_earthquakes.attribution');
        }

        return $payload;
    }
}
