<?php

declare(strict_types=1);

namespace App\Http\Resources\V2\WeatherStation;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Serializa la predicción narrativa oficial de una provincia de Andalucía
 * (`/api/v2/weather-station-official/provinces/{province}/narrative` y cada
 * elemento de `/api/v2/weather-station-official/provinces/narratives`).
 */
class ProvinceNarrativeResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var array<string, mixed> $data */
        $data = $this->resource;

        $payload = [
            'province_slug' => $data['province_slug'],
            'province_code' => $data['province_code'],
            'province_name' => $data['province_name'],
            'today' => $data['today'],
            'tomorrow' => $data['tomorrow'],
        ];

        if (array_key_exists('attribution', $data)) {
            $payload['attribution'] = $data['attribution'];
        }

        return $payload;
    }
}
