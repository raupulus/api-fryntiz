<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Configuración de terremotos del IGN (Instituto Geográfico Nacional)
|--------------------------------------------------------------------------
|
| Feed público y gratuito del visor oficial de sismología del IGN (CC BY 4.0,
| Orden FOM/2807/2015), sin API key. Usa `todos_visualizadores.js` como fuente
| principal (últimos 30 días, con magnitud >= 1.5, profundidad, magtype e
| intensidad EMS y soporte ETag/304) y `sismologia.xml` como respaldo
| degradado en caso de indisponibilidad.
|
*/

$rawAllowedProvinces = env('IGN_EARTHQUAKES_ALLOWED_PROVINCES');
$allowedProvinceCodes = is_string($rawAllowedProvinces) && trim($rawAllowedProvinces) !== ''
    ? array_values(array_filter(
        array_map(static fn (string $code): string => str_pad(trim($code), 2, '0', STR_PAD_LEFT), explode(',', $rawAllowedProvinces)),
        static fn (string $code): bool => preg_match('/^\d{2}$/', $code) === 1
    ))
    : [
        '04', // Almería
        '11', // Cádiz
        '14', // Córdoba
        '18', // Granada
        '21', // Huelva
        '23', // Jaén
        '29', // Málaga
        '41', // Sevilla
    ];

return [

    // Fuente principal: GeoJSON oficial del visor de terremotos próximos del IGN (30 días).
    'viewer_url' => env(
        'IGN_EARTHQUAKES_VIEWER_URL',
        'https://www.ign.es/web/resources/sismologia/tproximos/todos_visualizadores.js'
    ),

    // Fuente de respaldo degradada: RSS oficial (solo >= 2.6 y ~10 días, sin profundidad ni intensidad).
    'rss_url' => env(
        'IGN_EARTHQUAKES_RSS_URL',
        'https://www.ign.es/ign/RssTools/sismologia.xml'
    ),

    // Plantilla oficial de la ficha web detallada por evento (`evid`).
    'detail_url_template' => env(
        'IGN_EARTHQUAKES_DETAIL_URL',
        'https://www.ign.es/web/ign/portal/sis-catalogo-terremotos/-/catalogo-terremotos/detailTerremoto?evid={event_id}'
    ),

    // Tiempo máximo de espera HTTP (en segundos).
    'timeout_seconds' => (int) env('IGN_EARTHQUAKES_TIMEOUT_SECONDS', 20),

    // User-Agent explícito requerido para no ser rechazado por el WAF de ign.es.
    'user_agent' => env('IGN_EARTHQUAKES_USER_AGENT', 'ApiRaupulus/1.0 (+https://raupulus.dev)'),

    // Magnitud mínima inclusiva (>=) para almacenar un terremoto en base de datos.
    'min_magnitude_store' => (float) env('IGN_EARTHQUAKES_MIN_MAGNITUDE_STORE', 1.5),

    // Umbrales inclusivos (>=) para calcular `alert_level` (low | medium | high).
    // Por debajo de `medium` (pero >= min_magnitude_store) se clasifica como `low`.
    'alert_thresholds' => [
        'medium' => (float) env('IGN_EARTHQUAKES_MEDIUM_THRESHOLD', 2.5),
        'high' => (float) env('IGN_EARTHQUAKES_HIGH_THRESHOLD', 4.0),
    ],

    // Radio máximo (en km) desde los puntos costeros de referencia de una provincia
    // para asociarle terremotos marítimos (Golfo de Cádiz, Estrecho, Alborán, etc.).
    'offshore_max_distance_km' => (float) env('IGN_EARTHQUAKES_OFFSHORE_MAX_DISTANCE_KM', 180.0),

    // Lista de códigos INE (2 dígitos) de provincias permitidas para almacenar.
    // Por defecto: las 8 provincias de Andalucía.
    'allowed_province_codes' => $allowedProvinceCodes,

    // Ventana (en días) y límite de eventos incluidos en el bloque `earthquakes`
    // de `/api/v2/weather-station-official/{cities|provinces}/...`.
    'official_report_window_days' => (int) env('IGN_EARTHQUAKES_REPORT_WINDOW_DAYS', 10),
    'official_report_limit' => (int) env('IGN_EARTHQUAKES_REPORT_LIMIT', 10),

    // Claves de caché para ETag condicional y marca de última sincronización.
    'etag_cache_key' => 'ign:earthquakes:viewer_etag',
    'last_synced_cache_key' => 'ign:earthquakes:last_synced_at',

    // Atribución legal obligatoria (CC BY 4.0, Orden FOM/2807/2015).
    'attribution' => [
        'short' => 'Fuente: Instituto Geográfico Nacional (IGN)',
        'full' => 'Instituto Geográfico Nacional (IGN) — Ministerio de Transportes y Movilidad Sostenible (CC BY 4.0)',
        'license' => 'CC BY 4.0',
        'url' => 'https://www.ign.es/web/ign/portal/sis-area-sismicidad',
    ],

];
