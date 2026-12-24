<?php

declare(strict_types=1);

namespace App\Support\WeatherStation;

use Illuminate\Support\Carbon;
use RuntimeException;

/**
 * Parser puro (sin red) para los feeds sísmicos oficiales del Instituto
 * Geográfico Nacional (IGN):
 * - GeoJSON del visor (`todos_visualizadores.js`, fuente principal)
 * - GeoRSS XML (`sismologia.xml`, respaldo degradado)
 *
 * Todas las fechas se interpretan y devuelven estrictamente en UTC (`occurred_at`).
 */
final class IgnEarthquakeFeedParser
{
    /**
     * Parsea el contenido de `todos_visualizadores.js` (`var tproximos = {...};`).
     *
     * @return list<array{
     *     event_id: string,
     *     occurred_at: Carbon,
     *     magnitude: float,
     *     magnitude_type: string|null,
     *     depth_km: float|null,
     *     max_intensity: string|null,
     *     is_felt: bool,
     *     lat: float,
     *     lon: float,
     *     location_raw: string,
     *     source: string
     * }>
     *
     * @throws RuntimeException Si el contenido no es un GeoJSON válido del visor.
     */
    public function parseViewerJs(string $rawJs): array
    {
        $json = $this->extractTproximosJson($rawJs);

        if ($json === null) {
            throw new RuntimeException('Invalid IGN viewer GeoJSON payload.');
        }

        /** @var mixed $decoded */
        $decoded = json_decode($json, true);

        if (! is_array($decoded) || ! isset($decoded['features']) || ! is_array($decoded['features'])) {
            throw new RuntimeException('Invalid IGN viewer GeoJSON payload.');
        }

        $events = [];

        foreach ($decoded['features'] as $feature) {
            if (! is_array($feature)) {
                continue;
            }

            $properties = is_array($feature['properties'] ?? null) ? $feature['properties'] : [];
            $geometry = is_array($feature['geometry'] ?? null) ? $feature['geometry'] : [];
            $coordinates = is_array($geometry['coordinates'] ?? null) ? $geometry['coordinates'] : [];

            $eventId = trim((string) ($properties['evid'] ?? $feature['id'] ?? ''));
            $rawMag = trim((string) ($properties['mag'] ?? $properties['magnitude'] ?? ''));
            $rawFecha = trim((string) ($properties['fecha'] ?? ''));
            $locationRaw = trim((string) ($properties['loc'] ?? ''));

            if ($eventId === '' || $rawMag === '' || ! is_numeric($rawMag) || $rawFecha === '' || count($coordinates) < 2) {
                continue;
            }

            if (! is_numeric($coordinates[0]) || ! is_numeric($coordinates[1])) {
                continue;
            }

            $occurredAt = $this->parseUtcTimestamp($rawFecha);
            if ($occurredAt === null) {
                continue;
            }

            $rawDepth = trim((string) ($properties['depth'] ?? ''));
            $depthKm = ($rawDepth !== '' && is_numeric($rawDepth)) ? round((float) $rawDepth, 2) : null;

            $rawMagType = trim((string) ($properties['magtype'] ?? ''));
            $magnitudeType = $rawMagType !== '' ? $rawMagType : null;

            $rawIntensity = trim((string) ($properties['intensidad'] ?? ''));
            $maxIntensity = $rawIntensity !== '' ? $rawIntensity : null;

            $events[] = [
                'event_id' => $eventId,
                'occurred_at' => $occurredAt,
                'magnitude' => round((float) $rawMag, 2),
                'magnitude_type' => $magnitudeType,
                'depth_km' => $depthKm,
                'max_intensity' => $maxIntensity,
                'is_felt' => $maxIntensity !== null,
                'lat' => round((float) $coordinates[1], 6),
                'lon' => round((float) $coordinates[0], 6),
                'location_raw' => $locationRaw !== '' ? $locationRaw : 'DESCONOCIDA',
                'source' => 'ign_viewer',
            ];
        }

        return $events;
    }

    /**
     * Parsea el feed de respaldo `sismologia.xml` (GeoRSS 2.0) sin acceso a red
     * externa en libxml (`LIBXML_NONET`).
     *
     * @return list<array{
     *     event_id: string,
     *     occurred_at: Carbon,
     *     magnitude: float,
     *     magnitude_type: string|null,
     *     depth_km: float|null,
     *     max_intensity: string|null,
     *     is_felt: bool,
     *     lat: float,
     *     lon: float,
     *     location_raw: string,
     *     source: string
     * }>
     *
     * @throws RuntimeException Si el XML es inválido o no tiene `<channel>`.
     */
    public function parseRssXml(string $rawXml): array
    {
        $previousErrors = libxml_use_internal_errors(true);

        try {
            $xml = simplexml_load_string($rawXml, 'SimpleXMLElement', LIBXML_NONET | LIBXML_NOCDATA);
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previousErrors);
        }

        if ($xml === false || ! isset($xml->channel)) {
            throw new RuntimeException('Invalid IGN RSS XML payload.');
        }

        $events = [];

        foreach ($xml->channel->item as $item) {
            $link = trim((string) $item->link);
            $description = trim((string) $item->description);
            $title = trim((string) $item->title);

            $eventId = $this->extractEventIdFromUrl($link);
            if ($eventId === null) {
                continue;
            }

            // Extrae magnitud y lugar desde la descripción oficial:
            // "Se ha producido un terremoto de magnitud 2.8 en ALBORÁN SUR en la fecha 23/12/2026 8:24:41 en la siguiente localización: 35.4623,-3.7449"
            if (preg_match('/magnitud\s+([0-9]+(?:[.,][0-9]+)?)\s+en\s+(.+?)\s+en\s+la\s+fecha\s+(\d{1,2}\/\d{1,2}\/\d{4}\s+\d{1,2}:\d{2}:\d{2})/iu', $description, $descMatches) !== 1) {
                continue;
            }

            $magnitude = round((float) str_replace(',', '.', $descMatches[1]), 2);
            $locationRaw = trim($descMatches[2]);
            $occurredAt = $this->parseUtcTimestamp($descMatches[3]);

            if ($occurredAt === null && preg_match('/(\d{1,2}\/\d{1,2}\/\d{4}\s+\d{1,2}:\d{2}:\d{2})/', $title, $titleMatches) === 1) {
                $occurredAt = $this->parseUtcTimestamp($titleMatches[1]);
            }

            if ($occurredAt === null) {
                continue;
            }

            $geo = $item->children('http://www.w3.org/2003/01/geo/wgs84_pos#');
            $rawLat = isset($geo->lat) ? trim((string) $geo->lat) : '';
            $rawLon = isset($geo->long) ? trim((string) $geo->long) : '';

            if (($rawLat === '' || $rawLon === '')
                && preg_match('/localizaci[oó]n:\s*(-?\d+(?:\.\d+)?)\s*,\s*(-?\d+(?:\.\d+)?)/iu', $description, $coordMatches) === 1
            ) {
                $rawLat = $coordMatches[1];
                $rawLon = $coordMatches[2];
            }

            if (! is_numeric($rawLat) || ! is_numeric($rawLon)) {
                continue;
            }

            $events[] = [
                'event_id' => $eventId,
                'occurred_at' => $occurredAt,
                'magnitude' => $magnitude,
                'magnitude_type' => null,
                'depth_km' => null,
                'max_intensity' => null,
                'is_felt' => false,
                'lat' => round((float) $rawLat, 6),
                'lon' => round((float) $rawLon, 6),
                'location_raw' => $locationRaw !== '' ? $locationRaw : 'DESCONOCIDA',
                'source' => 'ign_rss',
            ];
        }

        return $events;
    }

    /**
     * Extrae el objeto JSON balanceado asignado a `var tproximos = {...};`
     * (ignorando otras variables posteriores del mismo archivo como
     * `tproximos_canarias`, `tmundiales` o `tproximos_antartida`), o devuelve
     * el JSON directo si la entrada ya comienza por `{`.
     */
    private function extractTproximosJson(string $rawJs): ?string
    {
        $trimmed = ltrim($rawJs);
        if ($trimmed === '') {
            return null;
        }

        $startPos = 0;

        if ($trimmed[0] !== '{') {
            if (preg_match('/\b(?:var|let|const)\s+tproximos\s*=\s*/', $trimmed, $matches, PREG_OFFSET_CAPTURE) === 1) {
                $startPos = $matches[0][1] + strlen($matches[0][0]);
            } elseif (preg_match('/^\s*(?:var|let|const)\s+[a-zA-Z0-9_]+\s*=\s*/', $trimmed, $matches, PREG_OFFSET_CAPTURE) === 1) {
                $startPos = $matches[0][1] + strlen($matches[0][0]);
            } else {
                return null;
            }
        }

        $bracePos = strpos($trimmed, '{', $startPos);
        if ($bracePos === false) {
            return null;
        }

        $length = strlen($trimmed);
        $depth = 0;
        $inString = false;
        $escaped = false;

        for ($i = $bracePos; $i < $length; $i++) {
            $ch = $trimmed[$i];

            if ($inString) {
                if ($escaped) {
                    $escaped = false;
                } elseif ($ch === '\\') {
                    $escaped = true;
                } elseif ($ch === '"') {
                    $inString = false;
                }

                continue;
            }

            if ($ch === '"') {
                $inString = true;

                continue;
            }

            if ($ch === '{') {
                $depth++;
            } elseif ($ch === '}') {
                $depth--;
                if ($depth === 0) {
                    return substr($trimmed, $bracePos, $i - $bracePos + 1);
                }
            }
        }

        return null;
    }

    /**
     * Interpreta fechas UTC en formatos usados por el IGN (`Y-m-d H:i:s` y `d/m/Y G:i:s`).
     */
    private function parseUtcTimestamp(string $raw): ?Carbon
    {
        $clean = trim($raw);
        if ($clean === '') {
            return null;
        }

        $formats = [
            'Y-m-d H:i:s',
            'Y-m-d G:i:s',
            'd/m/Y H:i:s',
            'd/m/Y G:i:s',
            'Y-m-d\TH:i:s',
            'Y-m-d\TH:i:s\Z',
        ];

        foreach ($formats as $format) {
            try {
                $parsed = Carbon::createFromFormat($format, $clean, 'UTC');
                if ($parsed instanceof Carbon) {
                    return $parsed->utc();
                }
            } catch (\Throwable) {
                // Probamos el siguiente formato.
            }
        }

        return null;
    }

    /**
     * Extrae el parámetro `evid` de la URL oficial del detalle del terremoto.
     */
    private function extractEventIdFromUrl(string $url): ?string
    {
        $query = parse_url($url, PHP_URL_QUERY);
        if (! is_string($query) || $query === '') {
            return null;
        }

        parse_str($query, $params);
        $evid = isset($params['evid']) && is_string($params['evid']) ? trim($params['evid']) : '';

        return $evid !== '' ? $evid : null;
    }
}
