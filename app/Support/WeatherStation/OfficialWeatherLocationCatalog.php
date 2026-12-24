<?php

declare(strict_types=1);

namespace App\Support\WeatherStation;

/**
 * Catálogo de localidades y provincias soportadas por el módulo de información
 * meteorológica y mareas de fuentes oficiales (`/api/v2/weather-station-official`).
 *
 * Centraliza los códigos de AEMET (municipio INE, playas, estación de observación,
 * prefijo de avisos CAP, subzona costera y códigos provinciales de Andalucía)
 * y los parámetros marinos de referencia para no dispersar literales ni requerir
 * peticiones adicionales a APIs externas.
 */
final class OfficialWeatherLocationCatalog
{
    /**
     * Offset en metros entre el Nivel Medio del Mar (MSL, que es la referencia
     * de Open-Meteo Marine `sea_level_height_msl`) y el Cero Hidrográfico (LAT)
     * en la costa atlántica gaditana (Bonanza / Chipiona / Cádiz).
     */
    public const HYDROGRAPHIC_ZERO_OFFSET_M = 1.90;

    /**
     * Amplitud media en marea viva equinoccial (coeficiente 100) en la costa de
     * Chipiona / Golfo de Cádiz (en metros), usada como referencia cuando se
     * dispone de extremos reales en base de datos.
     */
    public const EQUINOCTIAL_SPRING_RANGE_M = 3.20;

    /**
     * Nombres legibles de respaldo por `station_zone` cuando una fila histórica
     * de observación AEMET todavía no tiene `station_name` (`ubi`) almacenado.
     *
     * @var array<string, string>
     */
    private const STATION_NAMES = [
        'chipiona_eca' => 'Chipiona ECA',
        'rota_base_naval' => 'Rota Base Naval',
        'almonte' => 'Almonte Doñana',
    ];

    /**
     * Definición de ciudades/municipios soportados (clave = slug en minúsculas).
     *
     * Códigos verificados contra INE y `docs/apis/aemet/src/catalogos/Playas_codigos.csv`:
     * - Municipio Chipiona: INE `11016` (`11015` es Chiclana de la Frontera).
     * - Playas Chipiona: `1101604` (Playa de Regla) y `1101602` (Cruz del Mar).
     *
     * @var array<string, array{
     *     slug: string,
     *     type: string,
     *     municipality: string,
     *     province: string,
     *     province_code: string,
     *     aemet_code: string,
     *     beach_id: int,
     *     beach_ids: list<int>,
     *     station_zone: string,
     *     local_zone: string,
     *     warning_zone_prefix: string,
     *     coast_code: string,
     *     coast_subzone_id: int,
     *     lat: float,
     *     lon: float,
     *     has_corrales: bool
     * }>
     */
    private const CITIES = [
        'chipiona' => [
            'slug' => 'chipiona',
            'type' => 'city',
            'has_full_weather' => true,
            'municipality' => 'Chipiona (Cádiz)',
            'province' => 'Cádiz',
            'province_code' => '11',
            'aemet_code' => '11016',
            'beach_id' => 1101604,
            'beach_ids' => [1101604, 1101602],
            'station_zone' => 'chipiona_eca',
            'local_zone' => 'Chipiona',
            'warning_zone_prefix' => '6111',
            'coast_code' => '42',
            'coast_subzone_id' => 8011111,
            'lat' => 36.7371,
            'lon' => -6.4348,
            'has_corrales' => true,
        ],
    ];

    /**
     * Definición de provincias soportadas en el informe completo (clave = slug en minúsculas).
     *
     * @var array<string, array{
     *     slug: string,
     *     type: string,
     *     municipality: string,
     *     province: string,
     *     province_code: string,
     *     aemet_code: string,
     *     beach_id: int,
     *     beach_ids: list<int>,
     *     station_zone: string,
     *     local_zone: string,
     *     warning_zone_prefix: string,
     *     coast_code: string,
     *     coast_subzone_id: int,
     *     lat: float,
     *     lon: float,
     *     has_corrales: bool
     * }>
     */
    private const PROVINCES = [
        'cadiz' => [
            'slug' => 'cadiz',
            'type' => 'province',
            'has_full_weather' => true,
            'municipality' => 'Cádiz',
            'province' => 'Cádiz',
            'province_code' => '11',
            'aemet_code' => '11012',
            'beach_id' => 1101604,
            'beach_ids' => [1101604, 1101602],
            'station_zone' => 'chipiona_eca',
            'local_zone' => 'Chipiona',
            'warning_zone_prefix' => '6111',
            'coast_code' => '42',
            'coast_subzone_id' => 8011111,
            'lat' => 36.5271,
            'lon' => -6.2886,
            'has_corrales' => false,
        ],
    ];

    /**
     * Catálogo de las 8 provincias de Andalucía para predicciones narrativas
     * oficiales de AEMET (`/api/v2/weather-station-official/provinces/{province}/narrative`
     * y `/api/v2/weather-station-official/provinces/narratives`).
     *
     * @var array<string, array{
     *     province_slug: string,
     *     province_code: string,
     *     province_name: string,
     *     horizons: list<string>
     * }>
     */
    private const ANDALUSIA_PROVINCES = [
        'almeria' => [
            'province_slug' => 'almeria',
            'province_code' => '04',
            'province_name' => 'Almería',
            'horizons' => ['today'],
        ],
        'cadiz' => [
            'province_slug' => 'cadiz',
            'province_code' => '11',
            'province_name' => 'Cádiz',
            'horizons' => ['today', 'tomorrow'],
        ],
        'cordoba' => [
            'province_slug' => 'cordoba',
            'province_code' => '14',
            'province_name' => 'Córdoba',
            'horizons' => ['today'],
        ],
        'granada' => [
            'province_slug' => 'granada',
            'province_code' => '18',
            'province_name' => 'Granada',
            'horizons' => ['today'],
        ],
        'huelva' => [
            'province_slug' => 'huelva',
            'province_code' => '21',
            'province_name' => 'Huelva',
            'horizons' => ['today'],
        ],
        'jaen' => [
            'province_slug' => 'jaen',
            'province_code' => '23',
            'province_name' => 'Jaén',
            'horizons' => ['today'],
        ],
        'malaga' => [
            'province_slug' => 'malaga',
            'province_code' => '29',
            'province_name' => 'Málaga',
            'horizons' => ['today'],
        ],
        'sevilla' => [
            'province_slug' => 'sevilla',
            'province_code' => '41',
            'province_name' => 'Sevilla',
            'horizons' => ['today'],
        ],
    ];

    /**
     * Resuelve los metadatos de una ciudad por su slug (insensible a mayúsculas y tildes).
     *
     * @return array<string, mixed>|null
     */
    public static function findCity(string $slug): ?array
    {
        $normalized = self::normalizeSlug($slug);

        return self::CITIES[$normalized] ?? null;
    }

    /**
     * Resuelve los metadatos de una provincia de Andalucía por slug, nombre o
     * código INE (insensible a mayúsculas y tildes).
     *
     * Cádiz devuelve la configuración completa (`has_full_weather = true`:
     * meteo, observación, avisos, mareas, marítimo, narrativa y terremotos);
     * el resto de provincias andaluzas devuelven perfil ligero con narrativa
     * oficial de AEMET y bloque sísmico del IGN (`has_full_weather = false`).
     *
     * @return array<string, mixed>|null
     */
    public static function findProvince(string $slug): ?array
    {
        $normalized = self::normalizeSlug($slug);

        if (isset(self::PROVINCES[$normalized])) {
            return self::PROVINCES[$normalized];
        }

        $narrativeProvince = self::findNarrativeProvince($slug);

        if ($narrativeProvince === null) {
            return null;
        }

        if (isset(self::PROVINCES[$narrativeProvince['province_slug']])) {
            return self::PROVINCES[$narrativeProvince['province_slug']];
        }

        $geo = SpanishProvinceCatalog::find($narrativeProvince['province_code']);

        return [
            'slug' => $narrativeProvince['province_slug'],
            'type' => 'province',
            'has_full_weather' => false,
            'municipality' => $narrativeProvince['province_name'],
            'province' => $narrativeProvince['province_name'],
            'province_code' => $narrativeProvince['province_code'],
            'aemet_code' => null,
            'beach_id' => null,
            'beach_ids' => [],
            'station_zone' => null,
            'local_zone' => null,
            'warning_zone_prefix' => null,
            'coast_code' => null,
            'coast_subzone_id' => null,
            'lat' => $geo['lat'] ?? null,
            'lon' => $geo['lon'] ?? null,
            'has_corrales' => false,
        ];
    }

    /**
     * Resuelve una provincia de Andalucía para el endpoint de predicción narrativa
     * (acepta slug, nombre con tildes o código provincial de 2 dígitos).
     *
     * @return array{province_slug: string, province_code: string, province_name: string, horizons: list<string>}|null
     */
    public static function findNarrativeProvince(string $identifier): ?array
    {
        $normalized = self::normalizeSlug($identifier);

        if (isset(self::ANDALUSIA_PROVINCES[$normalized])) {
            return self::ANDALUSIA_PROVINCES[$normalized];
        }

        foreach (self::ANDALUSIA_PROVINCES as $province) {
            if ($province['province_code'] === $normalized) {
                return $province;
            }
        }

        return null;
    }

    /**
     * Devuelve las 8 provincias de Andalucía ordenadas alfabéticamente por slug.
     *
     * @return list<array{province_slug: string, province_code: string, province_name: string, horizons: list<string>}>
     */
    public static function allNarrativeProvinces(): array
    {
        return array_values(self::ANDALUSIA_PROVINCES);
    }

    /**
     * Devuelve todos los slugs de ciudades registrados (usado para invalidación de caché).
     *
     * @return list<string>
     */
    public static function allCitySlugs(): array
    {
        return array_keys(self::CITIES);
    }

    /**
     * Devuelve todos los slugs de provincias soportadas en `/provinces/{province}`
     * (las 8 provincias de Andalucía, usado para invalidación de caché).
     *
     * @return list<string>
     */
    public static function allProvinceSlugs(): array
    {
        return array_keys(self::ANDALUSIA_PROVINCES);
    }

    /**
     * Devuelve un nombre legible para una zona de estación AEMET.
     */
    public static function stationNameForZone(string $stationZone): string
    {
        return self::STATION_NAMES[$stationZone]
            ?? ucwords(str_replace('_', ' ', trim($stationZone)));
    }

    /**
     * Normaliza un slug de entrada quitando espacios y tildes comunes.
     */
    private static function normalizeSlug(string $slug): string
    {
        $lower = mb_strtolower(trim($slug));

        return strtr($lower, [
            'á' => 'a',
            'é' => 'e',
            'í' => 'i',
            'ó' => 'o',
            'ú' => 'u',
            'ü' => 'u',
        ]);
    }
}
