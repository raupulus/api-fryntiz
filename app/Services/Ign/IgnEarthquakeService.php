<?php

declare(strict_types=1);

namespace App\Services\Ign;

use App\Enums\IgnEarthquakeAlertLevelEnum;
use App\Models\Ign\IgnEarthquake;
use App\Services\WeatherStation\OfficialWeatherService;
use App\Support\WeatherStation\IgnEarthquakeFeedParser;
use App\Support\WeatherStation\SpanishProvinceCatalog;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Servicio de sincronización y consulta de terremotos del Instituto Geográfico
 * Nacional (IGN), filtrados por magnitud mínima y provincias configuradas
 * (Andalucía y sus mares cercanos por defecto).
 */
class IgnEarthquakeService
{
    public function __construct(
        private readonly IgnEarthquakeFeedParser $parser,
    ) {}

    /**
     * Sincroniza los terremotos recientes del IGN en base de datos.
     *
     * Usa `todos_visualizadores.js` con cabecera condicional `If-None-Match`
     * (ETag -> 304 Not Modified) como fuente principal y cae automáticamente a
     * `sismologia.xml` si el visor no responde o devuelve datos inválidos.
     *
     * @return array{
     *     source: string,
     *     status: string,
     *     fetched: int,
     *     kept: int,
     *     created: int,
     *     updated: int,
     *     skipped_magnitude: int,
     *     skipped_region: int,
     *     etag_hit: bool
     * }
     */
    public function sync(bool $force = false): array
    {
        $nowUtc = Carbon::now('UTC');
        $fetched = $this->fetchEvents($force);

        if ($fetched['status'] === 'not_modified') {
            $this->recordLastSyncedAt($nowUtc);

            return [
                'source' => 'ign_viewer',
                'status' => 'not_modified',
                'fetched' => 0,
                'kept' => 0,
                'created' => 0,
                'updated' => 0,
                'skipped_magnitude' => 0,
                'skipped_region' => 0,
                'etag_hit' => true,
            ];
        }

        if ($fetched['status'] === 'error') {
            return [
                'source' => 'none',
                'status' => 'error',
                'fetched' => 0,
                'kept' => 0,
                'created' => 0,
                'updated' => 0,
                'skipped_magnitude' => 0,
                'skipped_region' => 0,
                'etag_hit' => false,
            ];
        }

        $minMagnitude = (float) config('ign_earthquakes.min_magnitude_store', 1.5);
        $maxOffshoreKm = (float) config('ign_earthquakes.offshore_max_distance_km', 180.0);
        $allowedCodes = SpanishProvinceCatalog::allowedProvinceCodes();
        $detailTemplate = (string) config(
            'ign_earthquakes.detail_url_template',
            'https://www.ign.es/web/ign/portal/sis-catalogo-terremotos/-/catalogo-terremotos/detailTerremoto?evid={event_id}'
        );

        $kept = 0;
        $created = 0;
        $updated = 0;
        $skippedMagnitude = 0;
        $skippedRegion = 0;

        foreach ($fetched['events'] as $item) {
            if ($item['magnitude'] < $minMagnitude) {
                $skippedMagnitude++;

                continue;
            }

            $location = SpanishProvinceCatalog::resolveLocation(
                locationRaw: $item['location_raw'],
                lat: $item['lat'],
                lon: $item['lon'],
                maxOffshoreKm: $maxOffshoreKm,
            );

            $matchingCodes = array_values(array_intersect($location['affected_province_codes'], $allowedCodes));

            if ($matchingCodes === []) {
                $skippedRegion++;

                continue;
            }

            $alertLevel = IgnEarthquakeAlertLevelEnum::fromMagnitude($item['magnitude']);
            $detailUrl = str_replace('{event_id}', rawurlencode($item['event_id']), $detailTemplate);

            $existing = IgnEarthquake::query()->where('event_id', $item['event_id'])->first();

            $isRssFallback = $item['source'] === 'ign_rss';

            $attributes = [
                'occurred_at' => $item['occurred_at'],
                'magnitude' => $item['magnitude'],
                'magnitude_type' => ($isRssFallback && $existing?->magnitude_type !== null)
                    ? $existing->magnitude_type
                    : $item['magnitude_type'],
                'alert_level' => $alertLevel,
                'depth_km' => ($isRssFallback && $existing?->depth_km !== null)
                    ? $existing->depth_km
                    : $item['depth_km'],
                'max_intensity' => ($isRssFallback && $existing?->max_intensity !== null)
                    ? $existing->max_intensity
                    : $item['max_intensity'],
                'lat' => $item['lat'],
                'lon' => $item['lon'],
                'location_raw' => $item['location_raw'],
                'province_code' => $location['province_code'],
                'province_slug' => $location['province_slug'],
                'province_name' => $location['province_name'],
                'affected_province_codes' => $matchingCodes,
                'is_offshore' => $location['is_offshore'],
                'is_felt' => ($isRssFallback && $existing !== null)
                    ? (bool) $existing->is_felt
                    : $item['is_felt'],
                'source' => ($isRssFallback && $existing?->source === 'ign_viewer')
                    ? 'ign_viewer'
                    : $item['source'],
                'detail_url' => $detailUrl,
                'last_synced_at' => $nowUtc,
            ];

            if ($existing === null) {
                IgnEarthquake::query()->create(array_merge(['event_id' => $item['event_id']], $attributes));
                $created++;
            } else {
                $existing->fill($attributes);
                $hasMeaningfulChanges = $existing->isDirty([
                    'occurred_at',
                    'magnitude',
                    'magnitude_type',
                    'alert_level',
                    'depth_km',
                    'max_intensity',
                    'lat',
                    'lon',
                    'location_raw',
                    'province_code',
                    'affected_province_codes',
                    'is_offshore',
                    'is_felt',
                ]);
                $existing->save();

                if ($hasMeaningfulChanges) {
                    $updated++;
                }
            }

            $kept++;
        }

        $this->recordLastSyncedAt($nowUtc);

        if ($created > 0 || $updated > 0) {
            OfficialWeatherService::invalidateCache();
        }

        return [
            'source' => $fetched['source'],
            'status' => 'ok',
            'fetched' => count($fetched['events']),
            'kept' => $kept,
            'created' => $created,
            'updated' => $updated,
            'skipped_magnitude' => $skippedMagnitude,
            'skipped_region' => $skippedRegion,
            'etag_hit' => false,
        ];
    }

    /**
     * Consulta paginada de terremotos con filtros de provincia, nivel de alerta,
     * magnitud, fechas, coordenadas y ordenación.
     *
     * @param  array<string, mixed>  $filters
     * @return LengthAwarePaginator<int, IgnEarthquake>
     */
    public function paginate(array $filters, ?string $forcedProvinceCode = null): LengthAwarePaginator
    {
        $query = IgnEarthquake::query();

        $provinceCode = $forcedProvinceCode;
        if ($provinceCode === null && isset($filters['province']) && is_string($filters['province']) && trim($filters['province']) !== '') {
            $resolved = SpanishProvinceCatalog::find($filters['province']);
            $provinceCode = $resolved['code'] ?? '__none__';
        }

        if ($provinceCode !== null) {
            if ($provinceCode === '__none__') {
                $query->whereRaw('1 = 0');
            } else {
                $query->affectingProvince($provinceCode);
            }
        }

        if (isset($filters['alert_level']) && is_array($filters['alert_level']) && $filters['alert_level'] !== []) {
            $query->whereIn('alert_level', $filters['alert_level']);
        }

        if (isset($filters['min_alert_level']) && is_string($filters['min_alert_level'])) {
            $minLevel = IgnEarthquakeAlertLevelEnum::tryFrom($filters['min_alert_level']);
            if ($minLevel !== null) {
                $query->withMinAlertLevel($minLevel);
            }
        }

        if (isset($filters['min_magnitude']) && is_numeric($filters['min_magnitude'])) {
            $query->where('magnitude', '>=', (float) $filters['min_magnitude']);
        }

        if (isset($filters['max_magnitude']) && is_numeric($filters['max_magnitude'])) {
            $query->where('magnitude', '<=', (float) $filters['max_magnitude']);
        }

        if (isset($filters['offshore']) && is_bool($filters['offshore'])) {
            $query->where('is_offshore', $filters['offshore']);
        }

        if (isset($filters['felt_only']) && $filters['felt_only'] === true) {
            $query->where('is_felt', true);
        }

        if (isset($filters['days']) && is_numeric($filters['days'])) {
            $cutoff = Carbon::now('UTC')->subDays((int) $filters['days']);
            $query->where('occurred_at', '>=', $cutoff);
        }

        if (isset($filters['from']) && is_string($filters['from'])) {
            $query->where('occurred_at', '>=', Carbon::parse($filters['from'])->utc());
        }

        if (isset($filters['to']) && is_string($filters['to'])) {
            $query->where('occurred_at', '<=', Carbon::parse($filters['to'])->utc());
        }

        if (
            isset($filters['lat'], $filters['lon'], $filters['radius_km'])
            && is_numeric($filters['lat'])
            && is_numeric($filters['lon'])
            && is_numeric($filters['radius_km'])
        ) {
            $this->applyRadiusFilter(
                query: $query,
                lat: (float) $filters['lat'],
                lon: (float) $filters['lon'],
                radiusKm: (float) $filters['radius_km'],
            );
        }

        $sort = is_string($filters['sort'] ?? null) ? $filters['sort'] : '-occurred_at';
        match ($sort) {
            'occurred_at' => $query->orderBy('occurred_at')->orderBy('id'),
            '-magnitude' => $query->orderByDesc('magnitude')->orderByDesc('occurred_at'),
            'magnitude' => $query->orderBy('magnitude')->orderByDesc('occurred_at'),
            default => $query->orderByDesc('occurred_at')->orderByDesc('id'),
        };

        $perPage = isset($filters['per_page']) && is_numeric($filters['per_page'])
            ? max(1, min(100, (int) $filters['per_page']))
            : 25;

        return $query->paginate($perPage);
    }

    /**
     * Busca un terremoto almacenado por su identificador oficial `evid`.
     */
    public function findByEventId(string $eventId): ?IgnEarthquake
    {
        return IgnEarthquake::query()
            ->where('event_id', trim($eventId))
            ->first();
    }

    /**
     * Construye el bloque `earthquakes` embebido dentro de los informes
     * `/api/v2/weather-station-official/cities/{city}` y `/provinces/{province}`.
     *
     * @return array<string, mixed>
     */
    public function buildOfficialSummaryForProvince(string $provinceCode): array
    {
        $windowDays = max(1, (int) config('ign_earthquakes.official_report_window_days', 10));
        $limit = max(1, (int) config('ign_earthquakes.official_report_limit', 10));
        $cutoff = Carbon::now('UTC')->subDays($windowDays);

        $windowEvents = IgnEarthquake::query()
            ->affectingProvince($provinceCode)
            ->where('occurred_at', '>=', $cutoff)
            ->orderByDesc('occurred_at')
            ->orderByDesc('id')
            ->get();

        $countsByLevel = [
            IgnEarthquakeAlertLevelEnum::Low->value => 0,
            IgnEarthquakeAlertLevelEnum::Medium->value => 0,
            IgnEarthquakeAlertLevelEnum::High->value => 0,
        ];

        $highestLevel = null;
        $maxMagnitude = null;

        foreach ($windowEvents as $event) {
            $level = $event->alert_level;
            $countsByLevel[$level->value]++;

            if ($highestLevel === null || $level->rank() > $highestLevel->rank()) {
                $highestLevel = $level;
            }

            if ($maxMagnitude === null || (float) $event->magnitude > $maxMagnitude) {
                $maxMagnitude = round((float) $event->magnitude, 2);
            }
        }

        $serializedEvents = $windowEvents
            ->take($limit)
            ->map(fn (IgnEarthquake $earthquake): array => $this->formatSummaryItem($earthquake, $provinceCode))
            ->values()
            ->all();

        $lastSyncedAt = $this->resolveLastSyncedAtIso();

        return [
            'window_days' => $windowDays,
            'min_magnitude_store' => (float) config('ign_earthquakes.min_magnitude_store', 1.5),
            'thresholds' => [
                'low' => (float) config('ign_earthquakes.min_magnitude_store', 1.5),
                'medium' => (float) config('ign_earthquakes.alert_thresholds.medium', 2.5),
                'high' => (float) config('ign_earthquakes.alert_thresholds.high', 4.0),
            ],
            'total' => $windowEvents->count(),
            'counts_by_level' => $countsByLevel,
            'highest_alert_level' => $highestLevel?->value,
            'max_magnitude' => $maxMagnitude,
            'last_synced_at' => $lastSyncedAt,
            'latest' => $serializedEvents[0] ?? null,
            'events' => $serializedEvents,
        ];
    }

    /**
     * Formatea un terremoto para el bloque resumido del informe oficial.
     *
     * @return array<string, mixed>
     */
    private function formatSummaryItem(IgnEarthquake $earthquake, string $provinceCode): array
    {
        return [
            'event_id' => $earthquake->event_id,
            'occurred_at' => $earthquake->occurred_at->copy()->utc()->toIso8601String(),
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
            'distance_km' => $earthquake->distanceKmToProvince($provinceCode),
            'detail_url' => $earthquake->detail_url,
            'source' => $earthquake->source,
        ];
    }

    /**
     * Descarga los eventos del visor principal (con ETag) y cae al RSS si falla.
     *
     * @return array{
     *     status: 'ok'|'not_modified'|'error',
     *     source: string,
     *     events: list<array{
     *         event_id: string,
     *         occurred_at: Carbon,
     *         magnitude: float,
     *         magnitude_type: string|null,
     *         depth_km: float|null,
     *         max_intensity: string|null,
     *         is_felt: bool,
     *         lat: float,
     *         lon: float,
     *         location_raw: string,
     *         source: string
     *     }>
     * }
     */
    private function fetchEvents(bool $force): array
    {
        $viewerUrl = (string) config('ign_earthquakes.viewer_url');
        $rssUrl = (string) config('ign_earthquakes.rss_url');
        $timeout = (int) config('ign_earthquakes.timeout_seconds', 20);
        $userAgent = (string) config('ign_earthquakes.user_agent', 'ApiRaupulus/1.0 (+https://raupulus.dev)');
        $etagCacheKey = (string) config('ign_earthquakes.etag_cache_key', 'ign:earthquakes:viewer_etag');

        $headers = [
            'User-Agent' => $userAgent,
            'Accept' => '*/*',
        ];

        $cachedEtag = ! $force ? Cache::get($etagCacheKey) : null;
        if (is_string($cachedEtag) && trim($cachedEtag) !== '') {
            $headers['If-None-Match'] = trim($cachedEtag);
        }

        try {
            $response = Http::timeout($timeout)->withHeaders($headers)->get($viewerUrl);

            if ($response->status() === 304) {
                return [
                    'status' => 'not_modified',
                    'source' => 'ign_viewer',
                    'events' => [],
                ];
            }

            if ($response->successful()) {
                $events = $this->parser->parseViewerJs($response->body());
                $etag = $response->header('ETag');
                if (is_string($etag) && trim($etag) !== '') {
                    Cache::put($etagCacheKey, trim($etag), now()->addDay());
                }

                return [
                    'status' => 'ok',
                    'source' => 'ign_viewer',
                    'events' => $events,
                ];
            }

            Log::warning('IGN earthquakes viewer feed returned unexpected HTTP status, trying RSS fallback.', [
                'status' => $response->status(),
                'url' => $viewerUrl,
            ]);
        } catch (Throwable $exception) {
            Log::warning('IGN earthquakes viewer feed failed, trying RSS fallback.', [
                'url' => $viewerUrl,
                'error' => $exception->getMessage(),
            ]);
        }

        // Respaldo degradado: RSS oficial (solo >= 2.6 y ~10 días).
        try {
            $rssResponse = Http::timeout($timeout)
                ->withHeaders([
                    'User-Agent' => $userAgent,
                    'Accept' => 'application/rss+xml, application/xml, text/xml, */*',
                ])
                ->get($rssUrl);

            if ($rssResponse->successful()) {
                return [
                    'status' => 'ok',
                    'source' => 'ign_rss',
                    'events' => $this->parser->parseRssXml($rssResponse->body()),
                ];
            }

            Log::error('IGN earthquakes RSS fallback returned unexpected HTTP status.', [
                'status' => $rssResponse->status(),
                'url' => $rssUrl,
            ]);
        } catch (Throwable $exception) {
            Log::error('IGN earthquakes RSS fallback failed.', [
                'url' => $rssUrl,
                'error' => $exception->getMessage(),
            ]);
        }

        return [
            'status' => 'error',
            'source' => 'none',
            'events' => [],
        ];
    }

    /**
     * Filtra por distancia geodésica (bounding box + Haversine en SQL) para
     * mantener la paginación exacta directamente en base de datos.
     *
     * @param  Builder<IgnEarthquake>  $query
     */
    private function applyRadiusFilter(Builder $query, float $lat, float $lon, float $radiusKm): void
    {
        $latDelta = $radiusKm / 111.0;
        $cosLat = max(0.01, abs(cos(deg2rad($lat))));
        $lonDelta = $radiusKm / (111.0 * $cosLat);

        $query->whereBetween('lat', [$lat - $latDelta, $lat + $latDelta])
            ->whereBetween('lon', [$lon - $lonDelta, $lon + $lonDelta])
            ->whereRaw(
                '(6371.0 * acos(LEAST(1.0, GREATEST(-1.0, cos(radians(?)) * cos(radians(lat)) * cos(radians(lon) - radians(?)) + sin(radians(?)) * sin(radians(lat)))))) <= ?',
                [$lat, $lon, $lat, $radiusKm]
            );
    }

    private function recordLastSyncedAt(Carbon $nowUtc): void
    {
        $cacheKey = (string) config('ign_earthquakes.last_synced_cache_key', 'ign:earthquakes:last_synced_at');
        Cache::put($cacheKey, $nowUtc->toIso8601String(), now()->addDay());
    }

    private function resolveLastSyncedAtIso(): ?string
    {
        $cacheKey = (string) config('ign_earthquakes.last_synced_cache_key', 'ign:earthquakes:last_synced_at');
        $cached = Cache::get($cacheKey);

        if (is_string($cached) && trim($cached) !== '') {
            return $cached;
        }

        $latest = IgnEarthquake::query()->max('last_synced_at');
        if ($latest === null) {
            return null;
        }

        return Carbon::parse((string) $latest, 'UTC')->utc()->toIso8601String();
    }
}
