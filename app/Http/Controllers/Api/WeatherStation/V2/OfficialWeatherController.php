<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\WeatherStation\V2;

use App\Http\Controllers\Api\V2\BaseApiController;
use App\Http\Requests\Api\WeatherStation\V2\ListProvinceNarrativesRequest;
use App\Http\Requests\Api\WeatherStation\V2\ShowOfficialWeatherRequest;
use App\Http\Resources\V2\WeatherStation\OfficialWeatherResource;
use App\Http\Resources\V2\WeatherStation\ProvinceNarrativeResource;
use App\Services\WeatherStation\OfficialWeatherService;
use Illuminate\Http\JsonResponse;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Controlador de información meteorológica y mareas de fuentes oficiales
 * (`/api/v2/weather-station-official`).
 *
 * Sirve los datos ya sincronizados en base de datos desde AEMET OpenData,
 * Open-Meteo Marine y las estaciones físicas de referencia sin lanzar nuevas
 * peticiones a terceros por cada proyecto o portal consumidor.
 */
class OfficialWeatherController extends BaseApiController
{
    public function __construct(private readonly OfficialWeatherService $service) {}

    /**
     * Parte meteorológico y tabla de mareas para una ciudad/municipio.
     *
     * @urlParam city string required Slug del municipio soportado. Example: chipiona
     */
    public function city(ShowOfficialWeatherRequest $request, string $city): JsonResponse
    {
        $report = $this->service->getForCity($city);

        if ($report === null) {
            return $this->notFoundResponse('Ciudad no disponible en el catálogo meteorológico oficial');
        }

        return $this->successResponse(new OfficialWeatherResource($report, $request->requestedSections()));
    }

    /**
     * Parte meteorológico y tabla de mareas para una provincia.
     *
     * @urlParam province string required Slug de la provincia soportada (insensible a tildes). Example: cadiz
     */
    public function province(ShowOfficialWeatherRequest $request, string $province): JsonResponse
    {
        $report = $this->service->getForProvince($province);

        if ($report === null) {
            return $this->notFoundResponse('Provincia no disponible en el catálogo meteorológico oficial');
        }

        return $this->successResponse(new OfficialWeatherResource($report, $request->requestedSections()));
    }

    /**
     * Predicción narrativa oficial en texto plano de AEMET para una de las
     * 8 provincias de Andalucía.
     *
     * @urlParam province string required Slug, nombre o código INE de una provincia andaluza. Example: sevilla
     */
    public function provinceNarrative(string $province): JsonResponse
    {
        $narrative = $this->service->getProvinceNarrative($province);

        if ($narrative === null) {
            return $this->notFoundResponse('Provincia no disponible en el catálogo de predicciones narrativas de Andalucía');
        }

        return $this->successResponse(new ProvinceNarrativeResource($narrative));
    }

    /**
     * Colección paginada de predicciones narrativas oficiales para las 8
     * provincias de Andalucía.
     */
    public function narratives(ListProvinceNarrativesRequest $request): JsonResponse
    {
        $perPage = $request->perPage();
        $page = $request->page();

        $all = $this->service->getAllProvinceNarratives();
        $total = count($all);
        $items = array_slice($all, ($page - 1) * $perPage, $perPage);

        $paginator = new LengthAwarePaginator(
            items: $items,
            total: $total,
            perPage: $perPage,
            currentPage: $page,
            options: ['path' => $request->url(), 'query' => $request->query()],
        );

        return $this->paginatedResponse($paginator, ProvinceNarrativeResource::class);
    }
}
