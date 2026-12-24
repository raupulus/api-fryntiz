<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\WeatherStation\V2;

use App\Enums\IgnEarthquakeAlertLevelEnum;
use App\Http\Requests\Api\BaseFormRequest;
use Illuminate\Validation\Rule;

/**
 * Validación de parámetros de consulta para los endpoints paginados de
 * terremotos del IGN (`/api/v2/weather-station-official/earthquakes` y
 * `/api/v2/weather-station-official/provinces/{province}/earthquakes`).
 */
class ListEarthquakesRequest extends BaseFormRequest
{
    /**
     * Criterios de ordenación permitidos.
     *
     * @var list<string>
     */
    public const ALLOWED_SORTS = [
        '-occurred_at',
        'occurred_at',
        '-magnitude',
        'magnitude',
    ];

    public function authorize(): bool
    {
        return true;
    }

    /**
     * Normaliza parámetros de query (`alert_level` separado por comas y
     * booleanos tipo `true`/`false`/`1`/`0`) antes de validar.
     */
    protected function prepareForValidation(): void
    {
        $merged = [];

        $rawLevels = $this->query('alert_level');
        if (is_string($rawLevels)) {
            $trimmed = trim($rawLevels);
            if ($trimmed === '') {
                $merged['alert_level'] = null;
            } else {
                $parts = array_values(array_filter(
                    array_map(static fn (string $v): string => mb_strtolower(trim($v)), explode(',', $trimmed)),
                    static fn (string $v): bool => $v !== ''
                ));
                $merged['alert_level'] = $parts === [] ? null : array_values(array_unique($parts));
            }
        } elseif (is_array($rawLevels)) {
            $parts = [];
            foreach ($rawLevels as $item) {
                $parts[] = is_string($item) ? mb_strtolower(trim($item)) : $item;
            }
            $merged['alert_level'] = $parts === [] ? null : $parts;
        }

        if (is_string($this->query('min_alert_level'))) {
            $trimmedMin = mb_strtolower(trim((string) $this->query('min_alert_level')));
            $merged['min_alert_level'] = $trimmedMin === '' ? null : $trimmedMin;
        }

        foreach (['offshore', 'felt_only'] as $boolParam) {
            $rawBool = $this->query($boolParam);
            if ($rawBool === null || $rawBool === '') {
                continue;
            }

            if (is_string($rawBool)) {
                $parsed = filter_var($rawBool, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
                if ($parsed !== null) {
                    $merged[$boolParam] = $parsed;
                }
            }
        }

        if ($merged !== []) {
            $this->merge($merged);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $levels = array_map(static fn (IgnEarthquakeAlertLevelEnum $c): string => $c->value, IgnEarthquakeAlertLevelEnum::cases());

        return [
            'province' => ['nullable', 'string', 'max:64'],
            'alert_level' => ['nullable', 'array'],
            'alert_level.*' => ['required', 'string', Rule::in($levels)],
            'min_alert_level' => ['nullable', 'string', Rule::in($levels)],
            'min_magnitude' => ['nullable', 'numeric', 'min:0', 'max:10'],
            'max_magnitude' => ['nullable', 'numeric', 'min:0', 'max:10', 'gte:min_magnitude'],
            'offshore' => ['nullable', 'boolean'],
            'felt_only' => ['nullable', 'boolean'],
            'days' => ['nullable', 'integer', 'min:1', 'max:3650'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'lat' => ['nullable', 'numeric', 'between:-90,90', 'required_with:lon,radius_km'],
            'lon' => ['nullable', 'numeric', 'between:-180,180', 'required_with:lat,radius_km'],
            'radius_km' => ['nullable', 'numeric', 'min:1', 'max:1000', 'required_with:lat,lon'],
            'sort' => ['nullable', 'string', Rule::in(self::ALLOWED_SORTS)],
            'page' => ['nullable', 'integer', 'min:1', 'max:100000'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'province.string' => 'El parámetro province debe ser una cadena de texto.',
            'alert_level.array' => 'El parámetro alert_level debe ser una lista separada por comas (low, medium, high).',
            'alert_level.*.in' => 'Cada nivel de alerta debe ser uno de: low, medium, high.',
            'min_alert_level.in' => 'El nivel mínimo de alerta debe ser uno de: low, medium, high.',
            'min_magnitude.numeric' => 'La magnitud mínima debe ser un número.',
            'min_magnitude.min' => 'La magnitud mínima no puede ser negativa.',
            'min_magnitude.max' => 'La magnitud mínima no puede superar 10.',
            'max_magnitude.numeric' => 'La magnitud máxima debe ser un número.',
            'max_magnitude.gte' => 'La magnitud máxima debe ser mayor o igual que la magnitud mínima.',
            'offshore.boolean' => 'El parámetro offshore debe ser verdadero o falso.',
            'felt_only.boolean' => 'El parámetro felt_only debe ser verdadero o falso.',
            'days.integer' => 'El parámetro days debe ser un número entero de días.',
            'days.min' => 'El parámetro days debe ser al menos 1.',
            'days.max' => 'El parámetro days no puede superar 3650.',
            'from.date' => 'El parámetro from debe ser una fecha válida.',
            'to.date' => 'El parámetro to debe ser una fecha válida.',
            'to.after_or_equal' => 'La fecha to debe ser igual o posterior a from.',
            'lat.numeric' => 'La latitud debe ser un valor numérico.',
            'lat.between' => 'La latitud debe estar entre -90 y 90.',
            'lat.required_with' => 'Si filtras por coordenadas debes indicar lat, lon y radius_km.',
            'lon.numeric' => 'La longitud debe ser un valor numérico.',
            'lon.between' => 'La longitud debe estar entre -180 y 180.',
            'lon.required_with' => 'Si filtras por coordenadas debes indicar lat, lon y radius_km.',
            'radius_km.numeric' => 'El radio en kilómetros debe ser un valor numérico.',
            'radius_km.min' => 'El radio mínimo es de 1 km.',
            'radius_km.max' => 'El radio máximo permitido es de 1000 km.',
            'radius_km.required_with' => 'Si filtras por coordenadas debes indicar lat, lon y radius_km.',
            'sort.in' => 'El orden solicitado no es válido. Valores permitidos: '.implode(', ', self::ALLOWED_SORTS).'.',
            'page.integer' => 'El número de página debe ser un entero positivo.',
            'page.min' => 'El número de página debe ser al menos 1.',
            'per_page.integer' => 'El parámetro per_page debe ser un número entero.',
            'per_page.min' => 'El parámetro per_page debe ser al menos 1.',
            'per_page.max' => 'El parámetro per_page no puede superar 100.',
        ];
    }

    /**
     * Devuelve los filtros validados listos para pasar a `IgnEarthquakeService::paginate()`.
     *
     * @return array<string, mixed>
     */
    public function filters(): array
    {
        /** @var array<string, mixed> $validated */
        $validated = $this->validated();

        return $validated;
    }

    /**
     * Metadatos de parámetros de consulta para Scribe.
     *
     * @return array<string, array<string, mixed>>
     */
    public function queryParameters(): array
    {
        return [
            'province' => [
                'description' => 'Slug, nombre o código INE de la provincia (ej. cadiz, granada, 11).',
                'example' => 'cadiz',
            ],
            'alert_level' => [
                'description' => 'Lista separada por comas de niveles de alerta: low, medium, high.',
                'example' => 'medium,high',
            ],
            'min_alert_level' => [
                'description' => 'Nivel mínimo de alerta inclusivo (low, medium o high).',
                'example' => 'medium',
            ],
            'min_magnitude' => [
                'description' => 'Magnitud mínima inclusiva (0–10).',
                'example' => 2.5,
            ],
            'max_magnitude' => [
                'description' => 'Magnitud máxima inclusiva (0–10).',
                'example' => 6.0,
            ],
            'offshore' => [
                'description' => 'Filtra terremotos marítimos (true) o terrestres (false).',
                'example' => true,
            ],
            'felt_only' => [
                'description' => 'Si es true, devuelve solo sismos con intensidad percibida por la población.',
                'example' => false,
            ],
            'days' => [
                'description' => 'Limita los resultados a los últimos N días desde el momento actual (UTC).',
                'example' => 10,
            ],
            'from' => [
                'description' => 'Fecha/hora mínima de origen del terremoto (ISO 8601 o YYYY-MM-DD).',
                'example' => '2026-12-01',
            ],
            'to' => [
                'description' => 'Fecha/hora máxima de origen del terremoto (ISO 8601 o YYYY-MM-DD).',
                'example' => '2026-12-31',
            ],
            'lat' => [
                'description' => 'Latitud del punto de referencia para filtro por radio (requiere lon y radius_km).',
                'example' => 36.7371,
            ],
            'lon' => [
                'description' => 'Longitud del punto de referencia para filtro por radio (requiere lat y radius_km).',
                'example' => -6.4348,
            ],
            'radius_km' => [
                'description' => 'Radio en kilómetros alrededor de (lat, lon) (1–1000).',
                'example' => 120,
            ],
            'sort' => [
                'description' => 'Ordenación: -occurred_at (defecto), occurred_at, -magnitude o magnitude.',
                'example' => '-occurred_at',
            ],
            'page' => [
                'description' => 'Número de página.',
                'example' => 1,
            ],
            'per_page' => [
                'description' => 'Resultados por página (1–100, por defecto 25).',
                'example' => 25,
            ],
        ];
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public function bodyParameters(): array
    {
        return [];
    }
}
