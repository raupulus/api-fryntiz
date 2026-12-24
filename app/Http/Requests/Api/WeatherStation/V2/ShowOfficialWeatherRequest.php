<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\WeatherStation\V2;

use App\Http\Requests\Api\BaseFormRequest;
use Illuminate\Validation\Rule;

/**
 * Validación de parámetros de consulta para los endpoints de parte
 * meteorológico oficial (`/api/v2/weather-station-official/cities/{city}` y
 * `/provinces/{province}`).
 */
class ShowOfficialWeatherRequest extends BaseFormRequest
{
    /**
     * Secciones seleccionables mediante `?sections=...`.
     *
     * @var list<string>
     */
    public const ALLOWED_SECTIONS = [
        'weather',
        'observation',
        'warnings',
        'daily_forecast',
        'hourly_forecast',
        'maritime',
        'tides',
        'narrative',
        'earthquakes',
        'attribution',
    ];

    public function authorize(): bool
    {
        return true;
    }

    /**
     * Normaliza `?sections=observation,warnings` a lista de cadenas limpias
     * antes de ejecutar las reglas de validación.
     */
    protected function prepareForValidation(): void
    {
        $raw = $this->query('sections');

        if ($raw === null) {
            return;
        }

        if (is_string($raw)) {
            $trimmed = trim($raw);

            if ($trimmed === '') {
                $this->merge(['sections' => null]);

                return;
            }

            $parts = array_values(array_filter(
                array_map(static fn (string $item): string => mb_strtolower(trim($item)), explode(',', $trimmed)),
                static fn (string $item): bool => $item !== ''
            ));

            $this->merge(['sections' => $parts === [] ? null : array_values(array_unique($parts))]);

            return;
        }

        if (is_array($raw)) {
            $parts = [];
            foreach ($raw as $item) {
                if (is_string($item)) {
                    $clean = mb_strtolower(trim($item));
                    if ($clean !== '') {
                        $parts[] = $clean;
                    }
                } else {
                    $parts[] = $item;
                }
            }

            $this->merge(['sections' => $parts === [] ? null : $parts]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'sections' => ['nullable', 'array'],
            'sections.*' => ['required', 'string', Rule::in(self::ALLOWED_SECTIONS)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        $allowedList = implode(', ', self::ALLOWED_SECTIONS);

        return [
            'sections.array' => 'El parámetro sections debe ser una lista separada por comas.',
            'sections.*.string' => 'Cada sección indicada en sections debe ser una cadena de texto.',
            'sections.*.in' => "La sección solicitada no es válida. Valores permitidos: {$allowedList}.",
        ];
    }

    /**
     * Devuelve la lista validada de secciones pedidas, o `null` si el cliente
     * no filtró y deben incluirse todas.
     *
     * @return list<string>|null
     */
    public function requestedSections(): ?array
    {
        $sections = $this->validated('sections');

        if (! is_array($sections) || $sections === []) {
            return null;
        }

        return array_values(array_map(static fn (mixed $section): string => (string) $section, $sections));
    }

    /**
     * Metadatos de parámetros de consulta para Scribe (evita documentar un body JSON en GET).
     *
     * @return array<string, array<string, mixed>>
     */
    public function queryParameters(): array
    {
        return [
            'sections' => [
                'description' => 'Lista separada por comas de bloques a incluir (si se omite, se devuelven todos): '.implode(', ', self::ALLOWED_SECTIONS).'.',
                'example' => 'observation,warnings',
            ],
        ];
    }

    /**
     * Sin cuerpo JSON en peticiones GET (evita que Scribe genere un requestBody obligatorio).
     *
     * @return array<string, array<string, mixed>>
     */
    public function bodyParameters(): array
    {
        return [];
    }
}
