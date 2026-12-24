<?php

declare(strict_types=1);

namespace App\Services\WeatherStation;

use App\Enums\AemetNarrativeHorizonEnum;
use App\Enums\HardwareLocationTypeEnum;
use App\Enums\TideExtremeTypeEnum;
use App\Models\Hardware\HardwareDevice;
use App\Models\WeatherStation\AEMET\AEMETAdverseEvents;
use App\Models\WeatherStation\AEMET\AEMETCoast;
use App\Models\WeatherStation\AEMET\AEMETDailyPrediction;
use App\Models\WeatherStation\AEMET\AEMETPrediction;
use App\Models\WeatherStation\AEMET\AEMETPredictionBeach;
use App\Models\WeatherStation\AEMET\AEMETProvincePrediction;
use App\Models\WeatherStation\AEMET\AEMETStationObservation;
use App\Models\WeatherStation\AEMET\AEMETUvi;
use App\Models\WeatherStation\Light;
use App\Models\WeatherStation\OpenMeteo\OpenMeteoMarineTide;
use App\Models\WeatherStation\Pressure;
use App\Models\WeatherStation\Temperature;
use App\Models\WeatherStation\Wind;
use App\Models\WeatherStation\WindDirection;
use App\Services\Ign\IgnEarthquakeService;
use App\Support\WeatherStation\MoonPhase;
use App\Support\WeatherStation\OfficialWeatherLocationCatalog;
use App\Support\WeatherStation\SeaStateExtractor;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

/**
 * Servicio que construye el parte meteorológico oficial y la tabla diaria de
 * mareas a partir de los datos ya sincronizados en base de datos (AEMET,
 * Open-Meteo Marine y estaciones locales de referencia), sin realizar nuevas
 * peticiones HTTP externas por cada consulta.
 */
class OfficialWeatherService
{
    /**
     * Segundos de caché para la respuesta compilada de una localidad o provincia.
     */
    private const CACHE_TTL_SECONDS = 300;

    /**
     * Zona horaria oficial peninsular usada por AEMET y Open-Meteo Marine para
     * las marcas de tiempo locales almacenadas sin zona en PostgreSQL.
     */
    private const OFFICIAL_TIMEZONE = 'Europe/Madrid';

    /**
     * Antigüedad máxima (en horas) para considerar válida una lectura local de
     * presión barométrica como respaldo de `observation.pressure_hpa`.
     */
    private const LOCAL_PRESSURE_MAX_AGE_HOURS = 2;

    /**
     * Antigüedad máxima (en horas) para considerar válida una lectura exterior
     * local (temperatura, viento, dirección y UV) dentro del bloque `weather`.
     */
    private const LOCAL_OUTDOOR_MAX_AGE_HOURS = 2;

    /**
     * Antigüedad máxima (en horas) para usar la observación convencional de
     * AEMET como temperatura/viento actual dentro de `weather` antes de caer a
     * la predicción horaria vigente.
     */
    private const AEMET_OBSERVATION_MAX_AGE_HOURS = 6;

    /**
     * Máximo de tramos horarios futuros expuestos en `hourly_forecast`.
     */
    private const HOURLY_FORECAST_LIMIT = 24;

    /**
     * Máximo de días expuestos en `daily_forecast`.
     */
    private const DAILY_FORECAST_LIMIT = 7;

    /**
     * Máximo de extremos futuros expuestos en `tides.upcoming_events`.
     */
    private const UPCOMING_TIDES_LIMIT = 6;

    public function __construct(
        private readonly WeatherStationService $weatherStationService,
        private readonly IgnEarthquakeService $ignEarthquakeService,
    ) {}

    /**
     * Obtiene el parte meteorológico y de mareas para una ciudad del catálogo.
     *
     * @return array<string, mixed>|null Null si la ciudad no está soportada en el catálogo.
     */
    public function getForCity(string $citySlug): ?array
    {
        $location = OfficialWeatherLocationCatalog::findCity($citySlug);

        if ($location === null) {
            return null;
        }

        return $this->rememberReport($location);
    }

    /**
     * Obtiene el parte meteorológico y de mareas para una provincia del catálogo.
     *
     * @return array<string, mixed>|null Null si la provincia no está soportada en el catálogo.
     */
    public function getForProvince(string $provinceSlug): ?array
    {
        $location = OfficialWeatherLocationCatalog::findProvince($provinceSlug);

        if ($location === null) {
            return null;
        }

        return $this->rememberReport($location);
    }

    /**
     * Obtiene la predicción narrativa oficial en texto plano de AEMET para una
     * de las 8 provincias de Andalucía.
     *
     * @return array<string, mixed>|null Null si la provincia no está en el catálogo andaluz.
     */
    public function getProvinceNarrative(string $provinceSlug): ?array
    {
        $province = OfficialWeatherLocationCatalog::findNarrativeProvince($provinceSlug);

        if ($province === null) {
            return null;
        }

        $cacheKey = sprintf('weather:official:narrative:%s', $province['province_slug']);

        return Cache::remember($cacheKey, self::CACHE_TTL_SECONDS, function () use ($province): array {
            $predictions = AEMETProvincePrediction::query()
                ->forProvinceCode($province['province_code'])
                ->get()
                ->keyBy(static fn (AEMETProvincePrediction $item): string => $item->horizon->value);

            return [
                'province_slug' => $province['province_slug'],
                'province_code' => $province['province_code'],
                'province_name' => $province['province_name'],
                'today' => $this->formatProvinceNarrativeEntry($predictions->get(AemetNarrativeHorizonEnum::Today->value)),
                'tomorrow' => $this->formatProvinceNarrativeEntry($predictions->get(AemetNarrativeHorizonEnum::Tomorrow->value)),
                'attribution' => config('aemet.attribution'),
            ];
        });
    }

    /**
     * Obtiene las predicciones narrativas oficiales de las 8 provincias de Andalucía.
     *
     * @return list<array<string, mixed>>
     */
    public function getAllProvinceNarratives(): array
    {
        return Cache::remember('weather:official:narratives:all', self::CACHE_TTL_SECONDS, function (): array {
            $grouped = AEMETProvincePrediction::query()
                ->get()
                ->groupBy('province_code');

            $items = [];

            foreach (OfficialWeatherLocationCatalog::allNarrativeProvinces() as $province) {
                /** @var Collection<int, AEMETProvincePrediction> $provinceRows */
                $provinceRows = $grouped->get($province['province_code'], new Collection);
                $byHorizon = $provinceRows->keyBy(
                    static fn (AEMETProvincePrediction $item): string => $item->horizon->value
                );

                $items[] = [
                    'province_slug' => $province['province_slug'],
                    'province_code' => $province['province_code'],
                    'province_name' => $province['province_name'],
                    'today' => $this->formatProvinceNarrativeEntry($byHorizon->get(AemetNarrativeHorizonEnum::Today->value)),
                    'tomorrow' => $this->formatProvinceNarrativeEntry($byHorizon->get(AemetNarrativeHorizonEnum::Tomorrow->value)),
                ];
            }

            return $items;
        });
    }

    /**
     * Invalida la caché compilada del módulo oficial tras sincronizaciones
     * críticas (p. ej. nuevos avisos CAP o predicciones narrativas).
     */
    public static function invalidateCache(): void
    {
        $dates = array_values(array_unique([
            Carbon::yesterday('UTC')->toDateString(),
            Carbon::today('UTC')->toDateString(),
            Carbon::tomorrow('UTC')->toDateString(),
            Carbon::yesterday(self::OFFICIAL_TIMEZONE)->toDateString(),
            Carbon::today(self::OFFICIAL_TIMEZONE)->toDateString(),
            Carbon::tomorrow(self::OFFICIAL_TIMEZONE)->toDateString(),
        ]));

        foreach (OfficialWeatherLocationCatalog::allCitySlugs() as $slug) {
            foreach ($dates as $date) {
                Cache::forget(sprintf('weather:official:city:%s:%s', $slug, $date));
            }
        }

        foreach (OfficialWeatherLocationCatalog::allProvinceSlugs() as $slug) {
            foreach ($dates as $date) {
                Cache::forget(sprintf('weather:official:province:%s:%s', $slug, $date));
            }
        }

        foreach (OfficialWeatherLocationCatalog::allNarrativeProvinces() as $province) {
            Cache::forget(sprintf('weather:official:narrative:%s', $province['province_slug']));
        }

        Cache::forget('weather:official:narratives:all');
    }

    /**
     * Cachea el informe durante 5 minutos por tipo y slug para evitar consultas
     * repetitivas cuando múltiples portales consumen el endpoint.
     *
     * @param  array<string, mixed>  $location
     * @return array<string, mixed>
     */
    private function rememberReport(array $location): array
    {
        $todayOfficial = Carbon::now(self::OFFICIAL_TIMEZONE)->toDateString();
        $cacheKey = sprintf('weather:official:%s:%s:%s', $location['type'], $location['slug'], $todayOfficial);

        return Cache::remember($cacheKey, self::CACHE_TTL_SECONDS, fn (): array => $this->buildReport($location));
    }

    /**
     * Ensambla todos los bloques del parte meteorológico oficial, observación,
     * avisos CAP, predicciones diaria/horaria, boletín marítimo, mareas y narrativa.
     *
     * @param  array<string, mixed>  $location
     * @return array<string, mixed>
     */
    public function buildReport(array $location): array
    {
        $now = Carbon::now('UTC');
        $nowOfficial = $now->copy()->setTimezone(self::OFFICIAL_TIMEZONE);
        $hasFullWeather = (bool) ($location['has_full_weather'] ?? true);

        $narrative = $this->buildNarrativeBlock(
            provinceCode: (string) $location['province_code'],
            provinceName: (string) $location['province'],
        );

        $earthquakes = $this->ignEarthquakeService->buildOfficialSummaryForProvince(
            (string) $location['province_code']
        );

        if (! $hasFullWeather) {
            $updatedAt = $this->resolveNarrativeLatestTimestamp($narrative) ?? $now;

            return [
                'municipality' => $location['municipality'],
                'province' => $location['province'],
                'province_code' => $location['province_code'],
                'aemet_code' => $location['aemet_code'],
                'updated_at' => $updatedAt->copy()->setTimezone(self::OFFICIAL_TIMEZONE)->format('d/m/Y H:i'),
                'updated_at_iso' => $updatedAt->copy()->utc()->toISOString(),
                'weather' => null,
                'observation' => null,
                'warnings' => [],
                'daily_forecast' => [],
                'hourly_forecast' => [],
                'maritime' => null,
                'tides' => null,
                'narrative' => $narrative,
                'earthquakes' => $earthquakes,
                'attribution' => $this->buildAttributionBlock(includeTides: false),
            ];
        }

        $todayDate = $nowOfficial->toDateString();
        $nowOfficialWallClock = $nowOfficial->format('Y-m-d H:i:s');

        $daily = AEMETDailyPrediction::query()
            ->whereDate('date', $todayDate)
            ->first()
            ?? AEMETDailyPrediction::query()->latest('date')->first();

        $hourly = AEMETPrediction::query()
            ->where('start_at', '<=', $nowOfficialWallClock)
            ->where('end_at', '>', $nowOfficialWallClock)
            ->latest('start_at')
            ->first()
            ?? AEMETPrediction::query()
                ->whereDate('day_start_at', $todayDate)
                ->latest('start_at')
                ->first()
            ?? AEMETPrediction::query()->latest('start_at')->first();

        $observation = AEMETStationObservation::query()
            ->forZone((string) $location['station_zone'])
            ->latest('observed_at')
            ->latest('id')
            ->first();

        $beach = $this->resolveBeach($location, $todayDate);

        $uvi = AEMETUvi::query()
            ->whereDate('valid_date', $todayDate)
            ->first()
            ?? AEMETUvi::query()->latest('valid_date')->first();

        $localZone = isset($location['local_zone']) && is_string($location['local_zone']) && trim($location['local_zone']) !== ''
            ? trim($location['local_zone'])
            : null;
        $localReadings = $this->resolveRecentOutdoorReadings($localZone, $now);
        $freshObservation = $this->isFreshObservation($observation, $now) ? $observation : null;

        $weather = $this->buildWeatherBlock(
            location: $location,
            daily: $daily,
            hourly: $hourly,
            observation: $freshObservation,
            beach: $beach,
            uvi: $uvi,
            localReadings: $localReadings,
        );

        $observationBlock = $this->buildObservationBlock(
            observation: $observation,
            localZone: $localZone,
            nowUtc: $now,
        );

        $warnings = $this->buildWarningsBlock((string) $location['warning_zone_prefix']);
        $dailyForecast = $this->buildDailyForecastBlock($todayDate, $hourly, $freshObservation);
        $hourlyForecast = $this->buildHourlyForecastBlock($nowOfficial);
        $maritime = $this->buildMaritimeBlock($location, $nowOfficial);

        $tides = $this->buildTidesBlock(
            nowUtc: $now,
            hasCorrales: (bool) $location['has_corrales'],
        );

        $attribution = $this->buildAttributionBlock(includeTides: true);

        $updatedAt = $this->resolveLatestTimestamp($daily, $hourly, $observation, $beach) ?? $now;

        return [
            'municipality' => $location['municipality'],
            'province' => $location['province'],
            'province_code' => $location['province_code'],
            'aemet_code' => $location['aemet_code'],
            'updated_at' => $updatedAt->copy()->setTimezone(self::OFFICIAL_TIMEZONE)->format('d/m/Y H:i'),
            'updated_at_iso' => $updatedAt->copy()->utc()->toISOString(),
            'weather' => $weather,
            'observation' => $observationBlock,
            'warnings' => $warnings,
            'daily_forecast' => $dailyForecast,
            'hourly_forecast' => $hourlyForecast,
            'maritime' => $maritime,
            'tides' => $tides,
            'narrative' => $narrative,
            'earthquakes' => $earthquakes,
            'attribution' => $attribution,
        ];
    }

    /**
     * Resuelve el registro de predicción de playa consultando los identificadores
     * configurados en orden de prioridad (hoy primero; si no, el más reciente).
     *
     * @param  array<string, mixed>  $location
     */
    private function resolveBeach(array $location, string $todayDate): ?AEMETPredictionBeach
    {
        /** @var list<int> $beachIds */
        $beachIds = $location['beach_ids'] ?? [(int) $location['beach_id']];

        foreach ($beachIds as $beachId) {
            $todayBeach = AEMETPredictionBeach::query()
                ->where('beach_id', $beachId)
                ->whereDate('date', $todayDate)
                ->first();

            if ($todayBeach !== null) {
                return $todayBeach;
            }
        }

        foreach ($beachIds as $beachId) {
            $latestBeach = AEMETPredictionBeach::query()
                ->where('beach_id', $beachId)
                ->latest('date')
                ->latest('id')
                ->first();

            if ($latestBeach !== null) {
                return $latestBeach;
            }
        }

        return null;
    }

    /**
     * Indica si una observación convencional de AEMET es lo bastante reciente
     * como para usarse en el bloque `weather` antes de caer a la predicción horaria.
     */
    private function isFreshObservation(?AEMETStationObservation $observation, Carbon $nowUtc): bool
    {
        if ($observation?->observed_at === null) {
            return false;
        }

        return $observation->observed_at
            ->copy()
            ->utc()
            ->greaterThanOrEqualTo($nowUtc->copy()->subHours(self::AEMET_OBSERVATION_MAX_AGE_HOURS));
    }

    /**
     * Obtiene lecturas recientes (<= 2 h) exclusivamente de estaciones físicas
     * locales de EXTERIOR (`outdoor`). Nunca recurre a sensores de interior ni
     * a lecturas caducadas.
     *
     * Prioriza las estaciones `outdoor` de `$localZone` y, si una magnitud no
     * tiene dato reciente ahí, respalda con el resto de estaciones `outdoor`.
     * Si `$localZone` es nulo/vacío, devuelve `null` para no mezclar estaciones
     * ajenas en futuras localidades sin hardware propio.
     *
     * @return array<string, mixed>|null
     */
    private function resolveRecentOutdoorReadings(?string $localZone, Carbon $nowUtc): ?array
    {
        if ($localZone === null || trim($localZone) === '') {
            return null;
        }

        $cutoff = $nowUtc->copy()->subHours(self::LOCAL_OUTDOOR_MAX_AGE_HOURS);

        $zoneOutdoorIds = $this->weatherStationService
            ->getZoneStations($localZone, HardwareLocationTypeEnum::Outdoor->value)
            ->pluck('id')
            ->all();

        $allOutdoorIds = HardwareDevice::weatherStations()
            ->where('location_type', HardwareLocationTypeEnum::Outdoor->value)
            ->pluck('id')
            ->all();

        if ($zoneOutdoorIds === [] && $allOutdoorIds === []) {
            return null;
        }

        $temperature = $this->findRecentOutdoorTemperature($zoneOutdoorIds, $allOutdoorIds, $cutoff);
        $windAverage = $this->findRecentOutdoorWindAverage($zoneOutdoorIds, $allOutdoorIds, $cutoff);
        $windDirection = $this->findRecentOutdoorWindDirection($zoneOutdoorIds, $allOutdoorIds, $cutoff);
        $uvIndex = $this->findRecentOutdoorUvIndex($zoneOutdoorIds, $allOutdoorIds, $cutoff);

        if ($temperature === null && $windAverage === null && $windDirection === null && $uvIndex === null) {
            return null;
        }

        return [
            'temperature' => $temperature,
            'wind' => [
                'average' => $windAverage,
                'direction' => $windDirection,
            ],
            'light' => [
                'uv_index' => $uvIndex,
            ],
        ];
    }

    /**
     * @param  list<int>  $zoneIds
     * @param  list<int>  $fallbackIds
     */
    private function findRecentOutdoorTemperature(array $zoneIds, array $fallbackIds, Carbon $cutoff): ?float
    {
        foreach ([$zoneIds, $fallbackIds] as $ids) {
            if ($ids === []) {
                continue;
            }

            $reading = Temperature::query()
                ->whereIn('hardware_device_id', $ids)
                ->whereNotNull('value')
                ->where('created_at', '>=', $cutoff)
                ->latest('created_at')
                ->latest('id')
                ->first();

            if ($reading !== null && is_numeric($reading->value)) {
                return (float) $reading->value;
            }
        }

        return null;
    }

    /**
     * @param  list<int>  $zoneIds
     * @param  list<int>  $fallbackIds
     */
    private function findRecentOutdoorWindAverage(array $zoneIds, array $fallbackIds, Carbon $cutoff): ?float
    {
        foreach ([$zoneIds, $fallbackIds] as $ids) {
            if ($ids === []) {
                continue;
            }

            $reading = Wind::query()
                ->whereIn('hardware_device_id', $ids)
                ->whereNotNull('average')
                ->where('created_at', '>=', $cutoff)
                ->latest('created_at')
                ->latest('id')
                ->first();

            if ($reading !== null && is_numeric($reading->average)) {
                return (float) $reading->average;
            }
        }

        return null;
    }

    /**
     * @param  list<int>  $zoneIds
     * @param  list<int>  $fallbackIds
     */
    private function findRecentOutdoorWindDirection(array $zoneIds, array $fallbackIds, Carbon $cutoff): ?string
    {
        foreach ([$zoneIds, $fallbackIds] as $ids) {
            if ($ids === []) {
                continue;
            }

            $reading = WindDirection::query()
                ->whereIn('hardware_device_id', $ids)
                ->whereNotNull('direction')
                ->where('direction', '!=', '')
                ->whereRaw('UPPER(TRIM(direction)) != ?', ['N/A'])
                ->where('created_at', '>=', $cutoff)
                ->latest('created_at')
                ->latest('id')
                ->first();

            if ($reading !== null && is_string($reading->direction)) {
                $clean = trim($reading->direction);

                if ($clean !== '' && mb_strtoupper($clean) !== 'N/A') {
                    return $clean;
                }
            }
        }

        return null;
    }

    /**
     * @param  list<int>  $zoneIds
     * @param  list<int>  $fallbackIds
     */
    private function findRecentOutdoorUvIndex(array $zoneIds, array $fallbackIds, Carbon $cutoff): ?float
    {
        foreach ([$zoneIds, $fallbackIds] as $ids) {
            if ($ids === []) {
                continue;
            }

            $reading = Light::query()
                ->whereIn('hardware_device_id', $ids)
                ->whereNotNull('index')
                ->where('created_at', '>=', $cutoff)
                ->latest('created_at')
                ->latest('id')
                ->first();

            if ($reading !== null && is_numeric($reading->index)) {
                return (float) $reading->index;
            }
        }

        return null;
    }

    /**
     * Construye el bloque `weather` combinando datos locales, observación de AEMET y predicción.
     *
     * @param  array<string, mixed>  $location
     * @param  array<string, mixed>|null  $localReadings
     * @return array<string, mixed>
     */
    private function buildWeatherBlock(
        array $location,
        ?AEMETDailyPrediction $daily,
        ?AEMETPrediction $hourly,
        ?AEMETStationObservation $observation,
        ?AEMETPredictionBeach $beach,
        ?AEMETUvi $uvi,
        ?array $localReadings,
    ): array {
        $hasLocalTemp = isset($localReadings['temperature']) && is_numeric($localReadings['temperature']);

        $currentTemp = match (true) {
            $hasLocalTemp => round((float) $localReadings['temperature'], 1),
            $observation?->temperature !== null => round((float) $observation->temperature, 1),
            $hourly?->temperature !== null => round((float) $hourly->temperature, 1),
            default => null,
        };

        $tempMax = match (true) {
            $daily?->temperature_max !== null => round((float) $daily->temperature_max, 1),
            $beach?->temperature_max !== null => round((float) $beach->temperature_max, 1),
            $observation?->temperature_max !== null => round((float) $observation->temperature_max, 1),
            default => $currentTemp,
        };

        $tempMin = match (true) {
            $daily?->temperature_min !== null => round((float) $daily->temperature_min, 1),
            $observation?->temperature_min !== null => round((float) $observation->temperature_min, 1),
            default => $currentTemp,
        };

        $windSpeedKmh = $this->resolveWindSpeedKmh($localReadings, $observation, $daily);
        $cardinalCode = $this->resolveWindCardinalCode($localReadings, $observation, $daily);
        $windDirection = $this->formatWindDirectionLabel($cardinalCode);

        $rawSkyState = $hourly?->sky_status
            ?: $daily?->sky_status
            ?: $beach?->sky_morning_status
            ?: 'Despejado';

        $skyState = $this->enrichSkyState($rawSkyState, $cardinalCode, $windSpeedKmh);

        $rainProb = (int) ($daily->rain_prob ?? $hourly->rain_prob ?? 0);

        $uvMax = (int) ($daily->uv_max
            ?? $uvi->uv_index
            ?? $beach->uv_max
            ?? (isset($localReadings['light']['uv_index']) ? round((float) $localReadings['light']['uv_index']) : 0));

        $seaTemp = $beach?->water_temperature !== null
            ? (float) $beach->water_temperature
            : null;

        $hasLocalWind = isset($localReadings['wind']['average']) && is_numeric($localReadings['wind']['average']);
        $hasLocalWindDirection = ! empty($localReadings['wind']['direction']) && is_string($localReadings['wind']['direction']);
        $hasLocalData = $hasLocalTemp || $hasLocalWind || $hasLocalWindDirection;

        $sourcePrefix = $hasLocalData
            ? 'Estación Meteorológica Chipiona + AEMET OpenData'
            : 'AEMET OpenData';

        return [
            'source' => sprintf('%s (%s)', $sourcePrefix, $location['aemet_code']),
            'current_temp' => $currentTemp,
            'temp_max' => $tempMax,
            'temp_min' => $tempMin,
            'sky_state' => $skyState,
            'wind_direction' => $windDirection,
            'wind_speed_kmh' => $windSpeedKmh,
            'uv_max' => $uvMax,
            'rain_prob' => max(0, min(100, $rainProb)),
            'sea_temp' => $seaTemp,
        ];
    }

    /**
     * Construye el bloque `observation` con los datos reales de la estación
     * convencional AEMET (separados de la predicción), velocidades en km/h y
     * resolución jerárquica de presión barométrica:
     * 1. AEMET (`aemet`)
     * 2. Estaciones locales de exterior recientes (`local_outdoor`)
     * 3. Estaciones locales de interior recientes (`local_indoor`)
     * 4. `null` si no existe lectura reciente.
     *
     * @return array<string, mixed>|null
     */
    private function buildObservationBlock(
        ?AEMETStationObservation $observation,
        ?string $localZone,
        Carbon $nowUtc,
    ): ?array {
        if ($observation === null) {
            return null;
        }

        $stationName = ($observation->station_name !== null && trim($observation->station_name) !== '')
            ? trim($observation->station_name)
            : OfficialWeatherLocationCatalog::stationNameForZone($observation->station_zone);

        $windDirectionDegrees = $observation->wind_direction !== null
            ? round((float) $observation->wind_direction, 1)
            : null;
        $windDirection = $windDirectionDegrees !== null
            ? $this->degreesToSpanishCardinal($windDirectionDegrees)
            : null;
        $windDirectionLabel = $windDirection !== null
            ? $this->formatWindDirectionLabel($windDirection)
            : null;

        ['pressure_hpa' => $pressureHpa, 'pressure_source' => $pressureSource] = $this->resolveObservationPressure(
            observation: $observation,
            localZone: $localZone,
            nowUtc: $nowUtc,
        );

        return [
            'station_id' => $observation->station_id,
            'station_zone' => $observation->station_zone,
            'station_name' => $stationName,
            'observed_at' => $observation->observed_at?->copy()->utc()->toIso8601String(),
            'temp' => $observation->temperature !== null ? round((float) $observation->temperature, 1) : null,
            'temp_min' => $observation->temperature_min !== null ? round((float) $observation->temperature_min, 1) : null,
            'temp_max' => $observation->temperature_max !== null ? round((float) $observation->temperature_max, 1) : null,
            'wind_speed_kmh' => $observation->wind_speed !== null ? Wind::msToKmh($observation->wind_speed) : null,
            'wind_gust_kmh' => $observation->wind_gust !== null ? Wind::msToKmh($observation->wind_gust) : null,
            'wind_direction' => $windDirection,
            'wind_direction_label' => $windDirectionLabel,
            'wind_direction_degrees' => $windDirectionDegrees,
            'humidity' => $observation->humidity !== null ? round((float) $observation->humidity, 1) : null,
            'precipitation_mm' => $observation->precipitation_mm !== null ? round((float) $observation->precipitation_mm, 1) : null,
            'pressure_hpa' => $pressureHpa,
            'pressure_source' => $pressureSource,
        ];
    }

    /**
     * Resuelve la presión barométrica en hPa con prioridad estricta:
     * 1. Estación oficial AEMET (`aemet`).
     * 2. Estaciones propias de exterior con lectura reciente (< 2 h) (`local_outdoor`).
     * 3. Estaciones propias de interior con lectura reciente (< 2 h) (`local_indoor`).
     *
     * @return array{pressure_hpa: float|null, pressure_source: string|null}
     */
    private function resolveObservationPressure(
        AEMETStationObservation $observation,
        ?string $localZone,
        Carbon $nowUtc,
    ): array {
        if ($observation->pressure !== null) {
            return [
                'pressure_hpa' => round((float) $observation->pressure, 1),
                'pressure_source' => 'aemet',
            ];
        }

        $outdoorPressure = $this->findRecentLocalPressure($localZone, HardwareLocationTypeEnum::Outdoor, $nowUtc);
        if ($outdoorPressure !== null) {
            return [
                'pressure_hpa' => round($outdoorPressure, 1),
                'pressure_source' => 'local_outdoor',
            ];
        }

        $indoorPressure = $this->findRecentLocalPressure($localZone, HardwareLocationTypeEnum::Indoor, $nowUtc);
        if ($indoorPressure !== null) {
            return [
                'pressure_hpa' => round($indoorPressure, 1),
                'pressure_source' => 'local_indoor',
            ];
        }

        return [
            'pressure_hpa' => null,
            'pressure_source' => null,
        ];
    }

    /**
     * Busca la lectura de presión más reciente (< 2 h) entre las estaciones
     * meteorológicas locales de un tipo de ubicación (`outdoor` o `indoor`),
     * priorizando las de la zona consultada y cayendo al resto de estaciones
     * del mismo tipo si la zona no dispone de barómetro.
     */
    private function findRecentLocalPressure(
        ?string $localZone,
        HardwareLocationTypeEnum $locationType,
        Carbon $nowUtc,
    ): ?float {
        if ($localZone === null || trim($localZone) === '') {
            return null;
        }

        $cutoff = $nowUtc->copy()->subHours(self::LOCAL_PRESSURE_MAX_AGE_HOURS);

        $zoneStationIds = $this->weatherStationService
            ->getZoneStations($localZone, $locationType->value)
            ->pluck('id')
            ->all();

        if ($zoneStationIds !== []) {
            $zoneReading = Pressure::query()
                ->whereIn('hardware_device_id', $zoneStationIds)
                ->where('value', '>', 0)
                ->where('created_at', '>=', $cutoff)
                ->latest('created_at')
                ->latest('id')
                ->first();

            if ($zoneReading !== null && is_numeric($zoneReading->value)) {
                return (float) $zoneReading->value;
            }
        }

        $allStationIds = HardwareDevice::weatherStations()
            ->where('location_type', $locationType->value)
            ->pluck('id')
            ->all();

        if ($allStationIds === []) {
            return null;
        }

        $fallbackReading = Pressure::query()
            ->whereIn('hardware_device_id', $allStationIds)
            ->where('value', '>', 0)
            ->where('created_at', '>=', $cutoff)
            ->latest('created_at')
            ->latest('id')
            ->first();

        return ($fallbackReading !== null && is_numeric($fallbackReading->value))
            ? (float) $fallbackReading->value
            : null;
    }

    /**
     * Construye el bloque `warnings` con los avisos meteorológicos adversos CAP
     * actualmente vigentes para el prefijo de zona de la ubicación consultada.
     *
     * @return list<array<string, mixed>>
     */
    private function buildWarningsBlock(string $zonePrefix): array
    {
        $validStatuses = (array) config('aemet.warnings.valid_statuses', ['Actual']);
        $discardSeverities = (array) config('aemet.warnings.discard_severity', ['Minor']);

        /** @var Collection<int, AEMETAdverseEvents> $rows */
        $rows = AEMETAdverseEvents::query()
            ->current()
            ->inZone($zonePrefix)
            ->where(static function ($query) use ($validStatuses): void {
                $query->whereNull('status')->orWhereIn('status', $validStatuses);
            })
            ->where(static function ($query): void {
                $query->whereNull('msg_type')->orWhere('msg_type', '!=', 'Cancel');
            })
            ->where(static function ($query) use ($discardSeverities): void {
                $query->whereNull('severity')->orWhereNotIn('severity', $discardSeverities);
            })
            ->where(static function ($query): void {
                $query->whereNull('level')->orWhereRaw('LOWER(level) != ?', ['verde']);
            })
            ->get();

        $sorted = $rows->sort(static function (AEMETAdverseEvents $a, AEMETAdverseEvents $b): int {
            $rankA = AEMETAdverseEvents::SEVERITY[(string) $a->severity] ?? -1;
            $rankB = AEMETAdverseEvents::SEVERITY[(string) $b->severity] ?? -1;

            if ($rankA !== $rankB) {
                return $rankB <=> $rankA;
            }

            $onsetA = $a->onset_at?->getTimestamp() ?? PHP_INT_MAX;
            $onsetB = $b->onset_at?->getTimestamp() ?? PHP_INT_MAX;

            if ($onsetA !== $onsetB) {
                return $onsetA <=> $onsetB;
            }

            return strcmp((string) $a->geocode, (string) $b->geocode)
                ?: strcmp((string) $a->identifier, (string) $b->identifier);
        })->values();

        return $sorted->map(static fn (AEMETAdverseEvents $warning): array => [
            'identifier' => $warning->identifier,
            'geocode' => $warning->geocode,
            'area_name' => $warning->name,
            'event' => $warning->event,
            'event_code' => $warning->event_code,
            'level' => $warning->level,
            'severity' => $warning->severity,
            'urgency' => $warning->urgency,
            'certainty' => $warning->certainty,
            'probability' => $warning->probability,
            'parameter' => $warning->parameter,
            'headline' => $warning->headline,
            'description' => $warning->description,
            'instruction' => $warning->instruction,
            'effective_at' => $warning->effective_at?->copy()->utc()->toIso8601String(),
            'onset_at' => $warning->onset_at?->copy()->utc()->toIso8601String(),
            'expires_at' => $warning->expires_at?->copy()->utc()->toIso8601String(),
            'issued_at' => $warning->read_at?->copy()->utc()->toIso8601String(),
            'is_active_now' => $warning->isRunning(),
        ])->all();
    }

    /**
     * Construye el bloque `daily_forecast` con la serie diaria desde hoy (hasta 7 días).
     *
     * Para el día actual (`$todayDate`), aplica un fallback defensivo hacia la
     * predicción horaria vigente (`$hourly`) y la observación AEMET reciente
     * (`$freshObservation`) si AEMET entregó vacíos los tramos del día en curso.
     *
     * @return list<array<string, mixed>>
     */
    private function buildDailyForecastBlock(
        string $todayDate,
        ?AEMETPrediction $hourly = null,
        ?AEMETStationObservation $freshObservation = null,
    ): array {
        $days = AEMETDailyPrediction::query()
            ->whereDate('date', '>=', $todayDate)
            ->orderBy('date')
            ->limit(self::DAILY_FORECAST_LIMIT)
            ->get();

        return $days->map(function (AEMETDailyPrediction $day) use ($todayDate, $hourly, $freshObservation): array {
            $dateString = $day->date instanceof Carbon
                ? $day->date->toDateString()
                : Carbon::parse((string) $day->date)->toDateString();

            $isToday = $dateString === $todayDate;

            $skyState = ($day->sky_status !== null && trim($day->sky_status) !== '')
                ? $day->sky_status
                : ($isToday && $hourly?->sky_status !== null && trim($hourly->sky_status) !== '' ? $hourly->sky_status : null);

            $skyStateCode = ($day->sky_status_code !== null && trim($day->sky_status_code) !== '')
                ? $day->sky_status_code
                : ($isToday && $hourly?->sky_status_code !== null && trim($hourly->sky_status_code) !== '' ? $hourly->sky_status_code : null);

            $rawCardinal = ($day->wind_direction !== null && trim($day->wind_direction) !== '')
                ? $this->normalizeSpanishCardinal($day->wind_direction)
                : null;

            $cardinal = $rawCardinal;
            $windSpeedKmh = $day->wind_speed !== null ? round((float) $day->wind_speed, 1) : null;

            // Compatibilidad con filas antiguas donde `direccion` vino vacía y `velocidad` quedó en 0.0.
            if ($rawCardinal === null && $windSpeedKmh === 0.0) {
                $windSpeedKmh = null;
            }

            if ($isToday && $cardinal === null && $freshObservation?->wind_direction !== null) {
                $cardinal = $this->degreesToSpanishCardinal((float) $freshObservation->wind_direction);
            }

            if ($isToday && $windSpeedKmh === null && $freshObservation?->wind_speed !== null) {
                $windSpeedKmh = Wind::msToKmh($freshObservation->wind_speed);
            }

            $rainProb = $day->rain_prob !== null
                ? max(0, min(100, (int) $day->rain_prob))
                : ($isToday && $hourly?->rain_prob !== null ? max(0, min(100, (int) $hourly->rain_prob)) : null);

            $elaborated = $this->parseOfficialTimestamp($day->getRawOriginal('elaborated_at') ?? $day->elaborated_at);

            return [
                'date' => $dateString,
                'temp_min' => $day->temperature_min !== null ? round((float) $day->temperature_min, 1) : null,
                'temp_max' => $day->temperature_max !== null ? round((float) $day->temperature_max, 1) : null,
                'sky_state' => $skyState,
                'sky_state_code' => $skyStateCode,
                'rain_prob' => $rainProb,
                'wind_direction' => $cardinal,
                'wind_direction_label' => $cardinal !== null ? $this->formatWindDirectionLabel($cardinal) : null,
                'wind_speed_kmh' => $windSpeedKmh,
                'wind_gust_kmh' => $day->wind_gust !== null ? round((float) $day->wind_gust, 1) : null,
                'uv_max' => $day->uv_max !== null ? (int) $day->uv_max : null,
                'humidity_min' => $day->humidity_min !== null ? round((float) $day->humidity_min, 1) : null,
                'humidity_max' => $day->humidity_max !== null ? round((float) $day->humidity_max, 1) : null,
                'elaborated_at' => $elaborated?->toIso8601String(),
            ];
        })->values()->all();
    }

    /**
     * Construye el bloque `hourly_forecast` con los próximos 24 tramos horarios
     * vigentes/futuros interpretados en hora oficial peninsular (`Europe/Madrid`).
     *
     * @return list<array<string, mixed>>
     */
    private function buildHourlyForecastBlock(Carbon $nowOfficial): array
    {
        $cutoffWallClock = $nowOfficial->format('Y-m-d H:i:s');

        $slots = AEMETPrediction::query()
            ->where('end_at', '>', $cutoffWallClock)
            ->where(static function ($query): void {
                $query->whereNotNull('temperature')->orWhereNotNull('sky_status');
            })
            ->orderBy('start_at')
            ->limit(self::HOURLY_FORECAST_LIMIT)
            ->get();

        return $slots->map(function (AEMETPrediction $slot): array {
            $startsAt = $this->parseOfficialTimestamp($slot->getRawOriginal('start_at') ?? $slot->start_at);
            $endsAt = $this->parseOfficialTimestamp($slot->getRawOriginal('end_at') ?? $slot->end_at);

            return [
                'starts_at' => $startsAt?->toIso8601String(),
                'ends_at' => $endsAt?->toIso8601String(),
                'temp' => $slot->temperature !== null ? round((float) $slot->temperature, 1) : null,
                'thermal_sensation' => $slot->thermal_sensation !== null ? round((float) $slot->thermal_sensation, 1) : null,
                'sky_state' => $slot->sky_status,
                'sky_state_code' => $slot->sky_status_code,
                'rain_prob' => $slot->rain_prob !== null ? max(0, min(100, (int) $slot->rain_prob)) : null,
                'rain_mm' => $slot->rain !== null ? round((float) $slot->rain, 1) : null,
                'humidity' => $slot->humidity !== null ? (int) $slot->humidity : null,
            ];
        })->values()->all();
    }

    /**
     * Construye el bloque `maritime` con el boletín marítimo costero oficial
     * vigente para la subzona de la ubicación consultada.
     *
     * @param  array<string, mixed>  $location
     * @return array<string, mixed>|null
     */
    private function buildMaritimeBlock(array $location, Carbon $nowOfficial): ?array
    {
        $subzoneId = (string) $location['coast_subzone_id'];
        $nowWallClock = $nowOfficial->format('Y-m-d H:i:s');

        $coast = AEMETCoast::query()
            ->where('subzone_id', $subzoneId)
            ->where('end_at', '>=', $nowWallClock)
            ->orderByDesc('end_at')
            ->orderByDesc('updated_at')
            ->first()
            ?? AEMETCoast::query()
                ->where('subzone_id', $subzoneId)
                ->orderByDesc('end_at')
                ->orderByDesc('updated_at')
                ->first();

        if ($coast === null) {
            return null;
        }

        $validFrom = $this->parseOfficialTimestamp($coast->getRawOriginal('start_at') ?? $coast->start_at);
        $validUntil = $this->parseOfficialTimestamp($coast->getRawOriginal('end_at') ?? $coast->end_at);

        return [
            'coast_code' => (string) $location['coast_code'],
            'zone_id' => $coast->zone_id !== null ? (string) $coast->zone_id : null,
            'zone_name' => $coast->zone_name,
            'subzone_id' => (string) $coast->subzone_id,
            'subzone_name' => $coast->subzone_name,
            'sea_state' => SeaStateExtractor::extract($coast->subzone_text),
            'text' => $coast->subzone_text,
            'general_situation' => $coast->general_text,
            'valid_from' => $validFrom?->toIso8601String(),
            'valid_until' => $validUntil?->toIso8601String(),
            'is_valid' => $validUntil !== null && $validUntil->greaterThanOrEqualTo($nowOfficial),
        ];
    }

    /**
     * Construye el bloque `narrative` para la provincia del parte principal.
     *
     * @return array<string, mixed>
     */
    private function buildNarrativeBlock(string $provinceCode, string $provinceName): array
    {
        $predictions = AEMETProvincePrediction::query()
            ->forProvinceCode($provinceCode)
            ->get()
            ->keyBy(static fn (AEMETProvincePrediction $item): string => $item->horizon->value);

        return [
            'province_code' => $provinceCode,
            'province_name' => $provinceName,
            'today' => $this->formatProvinceNarrativeEntry($predictions->get(AemetNarrativeHorizonEnum::Today->value)),
            'tomorrow' => $this->formatProvinceNarrativeEntry($predictions->get(AemetNarrativeHorizonEnum::Tomorrow->value)),
        ];
    }

    /**
     * Serializa un registro de `AEMETProvincePrediction` para los bloques narrativos.
     *
     * @return array<string, mixed>|null
     */
    private function formatProvinceNarrativeEntry(?AEMETProvincePrediction $prediction): ?array
    {
        if ($prediction === null) {
            return null;
        }

        return [
            'horizon' => $prediction->horizon->value,
            'valid_label' => $prediction->valid_label,
            'elaborated_at' => $prediction->elaborated_at?->copy()->utc()->toIso8601String(),
            'fetched_at' => $prediction->fetched_at?->copy()->utc()->toIso8601String(),
            'text' => $prediction->text,
        ];
    }

    /**
     * Construye el bloque `attribution` con los avisos legales obligatorios de
     * AEMET (Ley 18/2015), Open-Meteo Marine (CC BY 4.0) e IGN (CC BY 4.0).
     *
     * @return array<string, mixed>
     */
    private function buildAttributionBlock(bool $includeTides = true): array
    {
        return [
            'aemet' => config('aemet.attribution'),
            'tides' => $includeTides ? [
                'source' => 'Open-Meteo Marine',
                'license' => 'CC BY 4.0',
                'url' => 'https://open-meteo.com/',
            ] : null,
            'ign' => config('ign_earthquakes.attribution'),
        ];
    }

    /**
     * Determina la marca de actualización más reciente para provincias que sólo
     * publican predicción narrativa oficial (sin estación/mareas).
     *
     * @param  array<string, mixed>  $narrative
     */
    private function resolveNarrativeLatestTimestamp(array $narrative): ?Carbon
    {
        $candidates = [];

        foreach (['today', 'tomorrow'] as $horizon) {
            $entry = $narrative[$horizon] ?? null;
            if (! is_array($entry)) {
                continue;
            }

            foreach (['fetched_at', 'elaborated_at'] as $field) {
                $raw = $entry[$field] ?? null;
                if (is_string($raw) && trim($raw) !== '') {
                    $candidates[] = Carbon::parse($raw)->utc();
                }
            }
        }

        if ($candidates === []) {
            return null;
        }

        usort($candidates, static fn (Carbon $a, Carbon $b): int => $b->getTimestamp() <=> $a->getTimestamp());

        return $candidates[0];
    }

    /**
     * Resuelve la velocidad del viento en km/h priorizando la estación local,
     * luego la observación oficial de AEMET (almacenada en m/s) y por último la
     * predicción diaria (ya en km/h).
     *
     * @param  array<string, mixed>|null  $localReadings
     */
    private function resolveWindSpeedKmh(
        ?array $localReadings,
        ?AEMETStationObservation $observation,
        ?AEMETDailyPrediction $daily,
    ): float {
        if (isset($localReadings['wind']['average']) && is_numeric($localReadings['wind']['average'])) {
            return (float) (Wind::msToKmh($localReadings['wind']['average']) ?? 0.0);
        }

        if ($observation?->wind_speed !== null) {
            return (float) (Wind::msToKmh($observation->wind_speed) ?? 0.0);
        }

        if ($daily?->wind_speed !== null) {
            return round((float) $daily->wind_speed, 1);
        }

        return 0.0;
    }

    /**
     * Determina el código cardinal en español (N, NE, E, SE, S, SO, O, NO, etc.)
     * a partir de la estación local, los grados de observación de AEMET o la predicción diaria.
     *
     * @param  array<string, mixed>|null  $localReadings
     */
    private function resolveWindCardinalCode(
        ?array $localReadings,
        ?AEMETStationObservation $observation,
        ?AEMETDailyPrediction $daily,
    ): string {
        if (! empty($localReadings['wind']['direction'])
            && is_string($localReadings['wind']['direction'])
            && mb_strtoupper(trim($localReadings['wind']['direction'])) !== 'N/A'
        ) {
            return $this->normalizeSpanishCardinal($localReadings['wind']['direction']);
        }

        if ($observation?->wind_direction !== null) {
            return $this->degreesToSpanishCardinal((float) $observation->wind_direction);
        }

        if (! empty($daily->wind_direction)) {
            return $this->normalizeSpanishCardinal($daily->wind_direction);
        }

        return 'O';
    }

    /**
     * Normaliza siglas anglosajonas (W, SW, NW) a las españolas (O, SO, NO).
     */
    private function normalizeSpanishCardinal(string $code): string
    {
        $upper = mb_strtoupper(trim($code));

        return str_replace('W', 'O', $upper);
    }

    /**
     * Convierte grados meteorológicos (0–360) a siglas cardinales en español.
     */
    private function degreesToSpanishCardinal(float $degrees): string
    {
        $normalized = fmod($degrees, 360.0);

        if ($normalized < 0) {
            $normalized += 360.0;
        }

        $sectors = ['N', 'NNE', 'NE', 'ENE', 'E', 'ESE', 'SE', 'SSE', 'S', 'SSO', 'SO', 'OSO', 'O', 'ONO', 'NO', 'NNO'];
        $index = (int) round($normalized / 22.5) % 16;

        return $sectors[$index];
    }

    /**
     * Formatea la dirección del viento con su denominación marinera de la costa gaditana.
     */
    public function formatWindDirectionLabel(string $cardinal): string
    {
        if ($cardinal === 'C' || $cardinal === 'CALMA') {
            return 'Calma';
        }

        $windName = match ($cardinal) {
            'O', 'OSO', 'ONO' => 'Poniente',
            'E', 'ESE', 'ENE' => 'Levante',
            'N', 'NNE', 'NNO' => 'Norte',
            'S', 'SSE', 'SSO' => 'Sur',
            'SO' => 'Lebeche / Suroeste',
            'NO' => 'Norazo / Noroeste',
            'SE' => 'Sureste',
            'NE' => 'Noreste',
            default => $cardinal,
        };

        return sprintf('%s (%s)', $windName, $cardinal);
    }

    /**
     * Enriquecer la descripción del estado del cielo con el matiz de brisa si aplica.
     */
    private function enrichSkyState(string $skyStatus, string $cardinal, float $windSpeedKmh): string
    {
        $clean = trim($skyStatus);

        if ($windSpeedKmh <= 0.0 || $cardinal === 'C') {
            return $clean;
        }

        if (in_array($cardinal, ['O', 'OSO', 'ONO', 'SO'], true) && $windSpeedKmh <= 28.0) {
            return sprintf('%s con brisa atlántica de Poniente', $clean);
        }

        if (in_array($cardinal, ['E', 'ESE', 'ENE', 'SE'], true) && $windSpeedKmh >= 20.0) {
            return sprintf('%s con viento de Levante', $clean);
        }

        return $clean;
    }

    /**
     * Construye el bloque `tides` con atribución, coeficiente, indicador de aguaje,
     * día lunar, los hitos diarios (`events`) con fecha/hora ISO 8601 y los próximos
     * extremos futuros (`upcoming_events`, cubriendo hoy y mañana).
     *
     * @return array<string, mixed>
     */
    private function buildTidesBlock(Carbon $nowUtc, bool $hasCorrales): array
    {
        $marineTimezone = (string) config('open_meteo_marine.timezone', self::OFFICIAL_TIMEZONE);
        $nowMarine = $nowUtc->copy()->setTimezone($marineTimezone);

        $moon = MoonPhase::forDate($nowMarine);
        $lunarDay = max(1, min(30, (int) floor($moon['age_days']) + 1));

        $dayExtremes = $this->deduplicateDayExtremes(
            OpenMeteoMarineTide::query()
                ->whereDate('happens_at', $nowMarine->toDateString())
                ->orderBy('happens_at')
                ->get()
        );

        $upcomingExtremes = $this->deduplicateDayExtremes(
            OpenMeteoMarineTide::query()
                ->where('happens_at', '>=', $nowMarine->format('Y-m-d H:i:s'))
                ->where('happens_at', '<=', $nowMarine->copy()->addDays(4)->format('Y-m-d H:i:s'))
                ->orderBy('happens_at')
                ->limit(96)
                ->get()
        )->take(self::UPCOMING_TIDES_LIMIT)->values();

        $coefficient = $this->calculateTideCoefficient($dayExtremes, (float) $moon['age_days']);
        $isAguaje = $coefficient >= 85;
        $typeLabel = $this->resolveTideTypeLabel($coefficient, $hasCorrales);

        $events = $this->formatTideEvents($dayExtremes, $hasCorrales, $marineTimezone);
        $upcomingEvents = $this->formatUpcomingTideEvents($upcomingExtremes, $marineTimezone);

        /** @var Carbon|null $forecastGeneratedAt */
        $forecastGeneratedAt = $dayExtremes
            ->concat($upcomingExtremes)
            ->map(static fn (OpenMeteoMarineTide $item): Carbon => $item->forecast_generated_at)
            ->sortByDesc(static fn (Carbon $dt): int => $dt->getTimestamp())
            ->first();

        return [
            'source' => 'Open-Meteo Marine',
            'attribution' => 'Datos de marea: Open-Meteo.com (CC BY 4.0)',
            'attribution_url' => 'https://open-meteo.com/',
            'reference_datum' => 'Cero Hidrográfico (LAT)',
            'forecast_generated_at' => $forecastGeneratedAt?->copy()->utc()->toIso8601String(),
            'coefficient' => $coefficient,
            'is_aguaje' => $isAguaje,
            'type_label' => $typeLabel,
            'lunar_day' => $lunarDay,
            'events' => $events,
            'upcoming_events' => $upcomingEvents,
        ];
    }

    /**
     * Funde extremos consecutivos del mismo tipo separados por menos de 3 horas
     * (producidos por sucesivas ejecuciones de `marine:sync` cuando el modelo de
     * Open-Meteo ajusta 1 o 2 minutos el instante de una marea). En empate de
     * ventana, conserva la predicción generada más recientemente.
     *
     * @param  Collection<int, OpenMeteoMarineTide>  $extremes
     * @return Collection<int, OpenMeteoMarineTide>
     */
    private function deduplicateDayExtremes(Collection $extremes): Collection
    {
        $minMinutes = (int) round((float) config('open_meteo_marine.min_hours_between_same_type', 3) * 60);
        $merged = [];

        foreach ($extremes as $extreme) {
            $lastIndex = array_key_last($merged);
            $last = $lastIndex !== null ? $merged[$lastIndex] : null;

            if ($last !== null
                && $last->type === $extreme->type
                && abs($extreme->happens_at->diffInMinutes($last->happens_at)) < $minMinutes
            ) {
                $extremeForecastAt = $extreme->forecast_generated_at?->getTimestamp() ?? 0;
                $lastForecastAt = $last->forecast_generated_at?->getTimestamp() ?? 0;

                if ($extremeForecastAt >= $lastForecastAt) {
                    $merged[$lastIndex] = $extreme;
                }

                continue;
            }

            $merged[] = $extreme;
        }

        /** @var Collection<int, OpenMeteoMarineTide> $collection */
        $collection = new Collection(array_values($merged));

        return $collection;
    }

    /**
     * Calcula el coeficiente de marea en la escala estándar francesa/española (35 a 115).
     *
     * @param  Collection<int, OpenMeteoMarineTide>  $extremes
     */
    private function calculateTideCoefficient(Collection $extremes, float $moonAgeDays): int
    {
        $synodicMonth = 29.53058868;
        $phaseShiftDays = 1.5;
        $angle = 2 * M_PI * ($moonAgeDays - $phaseShiftDays) / ($synodicMonth / 2);
        $astronomicalFactor = (cos($angle) + 1) / 2;
        $astronomicalCoeff = (int) round(40 + $astronomicalFactor * 65);

        $highs = $extremes->filter(fn (OpenMeteoMarineTide $t): bool => $t->type === TideExtremeTypeEnum::HighTide);
        $lows = $extremes->filter(fn (OpenMeteoMarineTide $t): bool => $t->type === TideExtremeTypeEnum::LowTide);

        if ($highs->isEmpty() || $lows->isEmpty()) {
            return max(35, min(115, $astronomicalCoeff));
        }

        $maxHigh = (float) $highs->max('height_m');
        $minLow = (float) $lows->min('height_m');
        $amplitude = max(0.5, $maxHigh - $minLow);

        $amplitudeCoeff = (int) round(($amplitude / OfficialWeatherLocationCatalog::EQUINOCTIAL_SPRING_RANGE_M) * 100);

        return max(35, min(115, $amplitudeCoeff));
    }

    /**
     * Devuelve la descripción legible del tipo de marea según su coeficiente.
     */
    private function resolveTideTypeLabel(int $coefficient, bool $hasCorrales): string
    {
        if ($coefficient >= 85) {
            return $hasCorrales
                ? 'Marea Viva / Aguaje Grande (Ideal para ver los corrales en bajamar)'
                : 'Marea Viva / Coeficiente Alto (Gran amplitud de marea)';
        }

        if ($coefficient >= 70) {
            return $hasCorrales
                ? 'Marea Media-Viva (Buena visibilidad de los muros de los corrales en bajamar)'
                : 'Marea Media-Viva';
        }

        if ($coefficient >= 55) {
            return 'Marea Media (Amplitud moderada en la costa)';
        }

        return $hasCorrales
            ? 'Marea Muerta / Secano (Poca amplitud; los corrales apenas descubren por completo)'
            : 'Marea Muerta (Baja amplitud de marea)';
    }

    /**
     * Formatea los extremos del día en la estructura de eventos ordenada por hora,
     * añadiendo `happens_at` en ISO 8601 con zona horaria y convirtiendo la cota
     * MSL de Open-Meteo al Cero Hidrográfico local.
     *
     * @param  Collection<int, OpenMeteoMarineTide>  $extremes
     * @return list<array{type: string, label: string, time: string, happens_at: string, height_m: float, corrales_note: string}>
     */
    private function formatTideEvents(Collection $extremes, bool $hasCorrales, string $timezone): array
    {
        $highOrder = 0;
        $lowOrder = 0;
        $events = [];

        foreach ($extremes as $extreme) {
            $isHigh = $extreme->type === TideExtremeTypeEnum::HighTide;

            if ($isHigh) {
                $highOrder++;
                $order = $highOrder;
                $type = 'pleamar';
                $label = sprintf('%d.ª Pleamar (Marea llena)', $order);
            } else {
                $lowOrder++;
                $order = $lowOrder;
                $type = 'bajamar';
                $label = sprintf('%d.ª Bajamar (Marea vacía)', $order);
            }

            $happensAt = $this->parseWallClockInTimezone($extreme->happens_at, $timezone);

            $events[] = [
                'type' => $type,
                'label' => $label,
                'time' => $happensAt->format('H:i'),
                'happens_at' => $happensAt->toIso8601String(),
                'height_m' => $this->toChartHeight((float) $extreme->height_m),
                'corrales_note' => $this->resolveCorralesNote($isHigh, $order, $hasCorrales),
            ];
        }

        return $events;
    }

    /**
     * Formatea los próximos extremos futuros (hoy + mañana) con fecha completa
     * en ISO 8601 y altura referida al Cero Hidrográfico (LAT).
     *
     * @param  Collection<int, OpenMeteoMarineTide>  $extremes
     * @return list<array{type: string, label: string, date: string, time: string, happens_at: string, height_m: float}>
     */
    private function formatUpcomingTideEvents(Collection $extremes, string $timezone): array
    {
        $events = [];

        foreach ($extremes as $extreme) {
            $isHigh = $extreme->type === TideExtremeTypeEnum::HighTide;
            $happensAt = $this->parseWallClockInTimezone($extreme->happens_at, $timezone);

            $events[] = [
                'type' => $isHigh ? 'pleamar' : 'bajamar',
                'label' => $isHigh ? 'Pleamar' : 'Bajamar',
                'date' => $happensAt->toDateString(),
                'time' => $happensAt->format('H:i'),
                'happens_at' => $happensAt->toIso8601String(),
                'height_m' => $this->toChartHeight((float) $extreme->height_m),
            ];
        }

        return $events;
    }

    /**
     * Convierte una altura MSL de Open-Meteo al Cero Hidrográfico local (LAT).
     */
    private function toChartHeight(float $rawHeight): float
    {
        return $rawHeight < 1.80
            ? round(max(0.05, $rawHeight + OfficialWeatherLocationCatalog::HYDROGRAPHIC_ZERO_OFFSET_M), 2)
            : round($rawHeight, 2);
    }

    /**
     * Reconstruye un `Carbon` en la zona horaria real a partir de un timestamp
     * almacenado como hora de pared sin zona horaria en PostgreSQL.
     */
    private function parseOfficialTimestamp(Carbon|string|null $value): ?Carbon
    {
        if ($value === null) {
            return null;
        }

        if ($value instanceof Carbon) {
            return $this->parseWallClockInTimezone($value, self::OFFICIAL_TIMEZONE);
        }

        $trimmed = trim($value);
        if ($trimmed === '') {
            return null;
        }

        // Si ya trae offset explícito (`+01:00`, `Z`, etc.), respetarlo y convertir a Europe/Madrid.
        if (preg_match('/(?:Z|[+-]\d{2}:?\d{2})$/i', $trimmed) === 1) {
            return Carbon::parse($trimmed)->setTimezone(self::OFFICIAL_TIMEZONE);
        }

        return Carbon::parse($trimmed, self::OFFICIAL_TIMEZONE);
    }

    /**
     * Interpreta la hora de pared (`Y-m-d H:i:s`) de un Carbon proveniente de una
     * columna `timestamp` sin zona en la zona horaria indicada.
     */
    private function parseWallClockInTimezone(Carbon $value, string $timezone): Carbon
    {
        return Carbon::createFromFormat('Y-m-d H:i:s', $value->format('Y-m-d H:i:s'), $timezone);
    }

    /**
     * Nota interpretativa sobre el estado de los corrales de pesca para cada hito.
     */
    private function resolveCorralesNote(bool $isHigh, int $order, bool $hasCorrales): string
    {
        if (! $hasCorrales) {
            return $isHigh
                ? 'Pleamar: nivel máximo de agua en el litoral.'
                : 'Bajamar: máxima amplitud de arena descubierta en playa.';
        }

        if ($isHigh) {
            return $order === 1
                ? 'Corrales cubiertos por el Atlántico.'
                : 'Entrada de pescado y marisco a los corrales.';
        }

        return $order === 1
            ? 'Momento óptimo para observar la piedra ostionera sin pisar el escaramujo.'
            : 'Descubierta la restinga de Salmedina y muros de pesca.';
    }

    /**
     * Determina la fecha de actualización más reciente entre las fuentes consultadas.
     */
    private function resolveLatestTimestamp(
        ?AEMETDailyPrediction $daily,
        ?AEMETPrediction $hourly,
        ?AEMETStationObservation $observation,
        ?AEMETPredictionBeach $beach,
    ): ?Carbon {
        $candidates = array_filter([
            $observation?->observed_at?->copy()->utc(),
            $observation?->updated_at?->copy()->utc(),
            $daily?->updated_at?->copy()->utc(),
            $this->parseOfficialTimestamp($daily?->getRawOriginal('elaborated_at') ?? $daily?->elaborated_at)?->utc(),
            $hourly?->updated_at?->copy()->utc(),
            $beach?->updated_at?->copy()->utc(),
        ]);

        if ($candidates === []) {
            return null;
        }

        usort($candidates, static fn (Carbon $a, Carbon $b): int => $b->getTimestamp() <=> $a->getTimestamp());

        return $candidates[0];
    }
}
