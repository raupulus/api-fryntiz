<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\WeatherStation\V2;

use App\Http\Api\CollectionQuery;
use App\Http\Requests\Api\BaseFormRequest;

/**
 * Validación de paginación para el listado de predicciones narrativas oficiales
 * de Andalucía (`/api/v2/weather-station-official/provinces/narratives`).
 */
class ListProvinceNarrativesRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'page' => ['nullable', 'integer', 'min:1', 'max:'.CollectionQuery::MAX_PAGE],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:'.CollectionQuery::MAX_PER_PAGE],
        ];
    }

    /**
     * Página solicitada (por defecto 1).
     */
    public function page(): int
    {
        $page = $this->validated('page');

        return $page !== null ? (int) $page : 1;
    }

    /**
     * Tamaño de página solicitado (por defecto 25).
     */
    public function perPage(): int
    {
        $perPage = $this->validated('per_page');

        return $perPage !== null ? (int) $perPage : CollectionQuery::DEFAULT_PER_PAGE;
    }

    /**
     * Metadatos de parámetros de consulta para Scribe.
     *
     * @return array<string, array<string, mixed>>
     */
    public function queryParameters(): array
    {
        return [
            'page' => [
                'description' => 'Número de página (entre 1 y '.CollectionQuery::MAX_PAGE.').',
                'example' => 1,
            ],
            'per_page' => [
                'description' => 'Elementos por página (entre 1 y '.CollectionQuery::MAX_PER_PAGE.', por defecto '.CollectionQuery::DEFAULT_PER_PAGE.').',
                'example' => 25,
            ],
        ];
    }

    /**
     * Sin cuerpo JSON en peticiones GET.
     *
     * @return array<string, array<string, mixed>>
     */
    public function bodyParameters(): array
    {
        return [];
    }
}
