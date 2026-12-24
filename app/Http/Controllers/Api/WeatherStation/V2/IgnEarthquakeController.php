<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\WeatherStation\V2;

use App\Http\Controllers\Api\V2\BaseApiController;
use App\Http\Requests\Api\WeatherStation\V2\ListEarthquakesRequest;
use App\Http\Resources\V2\WeatherStation\EarthquakeResource;
use App\Models\Ign\IgnEarthquake;
use App\Services\Ign\IgnEarthquakeService;
use App\Support\WeatherStation\SpanishProvinceCatalog;
use Illuminate\Http\JsonResponse;

/**
 * Controlador de terremotos del Instituto Geográfico Nacional (IGN) dentro del
 * módulo oficial (`/api/v2/weather-station-official/earthquakes` y
 * `/api/v2/weather-station-official/provinces/{province}/earthquakes`).
 */
class IgnEarthquakeController extends BaseApiController
{
    public function __construct(private readonly IgnEarthquakeService $service) {}

    /**
     * Listado paginado de terremotos almacenados desde el IGN con filtros por
     * provincia, nivel de alerta (`low|medium|high`), magnitud, fechas y radio.
     */
    public function index(ListEarthquakesRequest $request): JsonResponse
    {
        $filters = $request->filters();
        $paginator = $this->service->paginate($filters);

        $this->attachReferenceDistances($paginator->items(), $filters);

        return $this->paginatedResponse($paginator, EarthquakeResource::class);
    }

    /**
     * Listado paginado de terremotos (terrestres y marítimos cercanos) que
     * afectan a una provincia configurada (Andalucía por defecto).
     *
     * @urlParam province string required Slug, nombre o código INE de la provincia (ej. cadiz, granada, 11). Example: cadiz
     */
    public function byProvince(ListEarthquakesRequest $request, string $province): JsonResponse
    {
        $resolved = SpanishProvinceCatalog::findAllowed($province);

        if ($resolved === null) {
            return $this->notFoundResponse('Provincia no disponible en el catálogo sísmico configurado');
        }

        $filters = $request->filters();
        $paginator = $this->service->paginate($filters, forcedProvinceCode: $resolved['code']);

        foreach ($paginator->items() as $item) {
            if ($item instanceof IgnEarthquake) {
                $item->setAttribute('reference_distance_km', $item->distanceKmToProvince($resolved['code']));
            }
        }

        return $this->paginatedResponse($paginator, EarthquakeResource::class);
    }

    /**
     * Detalle de un terremoto concreto por su identificador oficial del IGN (`evid`).
     *
     * @urlParam eventId string required Identificador oficial del evento en el IGN. Example: es2026yrcdx
     */
    public function show(string $eventId): JsonResponse
    {
        $earthquake = $this->service->findByEventId($eventId);

        if ($earthquake === null) {
            return $this->notFoundResponse('Terremoto no encontrado');
        }

        return $this->successResponse(new EarthquakeResource($earthquake, includeAttribution: true));
    }

    /**
     * Calcula la distancia de referencia en cada item cuando se filtra por
     * coordenadas `(lat, lon)` o por `province` en el listado general.
     *
     * @param  array<int, mixed>  $items
     * @param  array<string, mixed>  $filters
     */
    private function attachReferenceDistances(array $items, array $filters): void
    {
        if (isset($filters['lat'], $filters['lon']) && is_numeric($filters['lat']) && is_numeric($filters['lon'])) {
            $refLat = (float) $filters['lat'];
            $refLon = (float) $filters['lon'];

            foreach ($items as $item) {
                if ($item instanceof IgnEarthquake) {
                    $distance = SpanishProvinceCatalog::haversineKm(
                        $refLat,
                        $refLon,
                        (float) $item->lat,
                        (float) $item->lon,
                    );
                    $item->setAttribute('reference_distance_km', round($distance, 1));
                }
            }

            return;
        }

        if (isset($filters['province']) && is_string($filters['province']) && trim($filters['province']) !== '') {
            $resolved = SpanishProvinceCatalog::find($filters['province']);
            if ($resolved !== null) {
                foreach ($items as $item) {
                    if ($item instanceof IgnEarthquake) {
                        $item->setAttribute('reference_distance_km', $item->distanceKmToProvince($resolved['code']));
                    }
                }
            }
        }
    }
}
