<?php

declare(strict_types=1);

namespace App\Support\WeatherStation;

use Illuminate\Support\Carbon;

/**
 * Parser puro (sin red) para las predicciones narrativas oficiales en texto
 * plano de AEMET (`/prediccion/provincia/{hoy|manana}/{cod}`).
 *
 * Normaliza saltos de línea y extrae de la cabecera en español:
 * - `elaborated_at`: fecha/hora de elaboración en UTC (a partir de hora oficial peninsular).
 * - `valid_label`: línea `PREDICCIÓN VÁLIDA PARA ...`.
 * - `is_stale`: indicador de frescura frente a `config('aemet.max_age_days', 3)`.
 */
final class AemetProvinceNarrativeParser
{
    /**
     * Zona horaria oficial peninsular en la que AEMET redacta la cabecera.
     */
    private const AEMET_TIMEZONE = 'Europe/Madrid';

    /**
     * Meses en español (en mayúsculas, sin tildes) mapeados a su número de mes.
     *
     * @var array<string, int>
     */
    private const SPANISH_MONTHS = [
        'ENERO' => 1,
        'FEBRERO' => 2,
        'MARZO' => 3,
        'ABRIL' => 4,
        'MAYO' => 5,
        'JUNIO' => 6,
        'JULIO' => 7,
        'AGOSTO' => 8,
        'SEPTIEMBRE' => 9,
        'SETIEMBRE' => 9,
        'OCTUBRE' => 10,
        'NOVIEMBRE' => 11,
        'DICIEMBRE' => 12,
    ];

    /**
     * Parsea un boletín narrativo provincial en texto plano (ya en UTF-8).
     *
     * @return array{
     *     text: string,
     *     valid_label: string|null,
     *     elaborated_at: Carbon|null,
     *     is_stale: bool
     * }|null Null si el texto está vacío tras normalizarlo.
     */
    public static function parse(string $rawText, ?Carbon $referenceNow = null): ?array
    {
        $normalized = self::normalizeText($rawText);

        if ($normalized === '') {
            return null;
        }

        $elaboratedAt = self::extractElaboratedAt($normalized);
        $validLabel = self::extractValidLabel($normalized);
        $maxAgeDays = max(1, (int) config('aemet.max_age_days', 3));
        $nowUtc = ($referenceNow ?? Carbon::now('UTC'))->copy()->utc();

        $isStale = $elaboratedAt !== null
            && $elaboratedAt->lt($nowUtc->copy()->subDays($maxAgeDays));

        return [
            'text' => $normalized,
            'valid_label' => $validLabel,
            'elaborated_at' => $elaboratedAt,
            'is_stale' => $isStale,
        ];
    }

    /**
     * Normaliza saltos de línea a `\n`, elimina espacios finales por línea y
     * recorta líneas vacías sobrantes al principio y al final.
     */
    private static function normalizeText(string $rawText): string
    {
        $unixLines = str_replace(["\r\n", "\r"], "\n", $rawText);
        $lines = explode("\n", $unixLines);
        $cleaned = array_map(static fn (string $line): string => rtrim($line, " \t"), $lines);

        return trim(implode("\n", $cleaned));
    }

    /**
     * Extrae la fecha y hora de elaboración de la cabecera estándar de AEMET:
     * `DÍA 25 DE AGOSTO DE 2026 A LAS 14:12 HORA OFICIAL`.
     *
     * Se interpreta en `Europe/Madrid` (respetando CET/CEST) y se devuelve en UTC.
     */
    private static function extractElaboratedAt(string $text): ?Carbon
    {
        $pattern = '/D[IÍ]A\s+(\d{1,2})\s+DE\s+([A-ZÁÉÍÓÚÑ]+)\s+DE\s+(\d{4})\s+A\s+LAS\s+(\d{1,2}):(\d{2})(?::(\d{2}))?\s+HORA\s+OFICIAL/iu';

        if (! preg_match($pattern, $text, $matches)) {
            return null;
        }

        $day = (int) $matches[1];
        $monthName = mb_strtoupper(trim($matches[2]));
        $year = (int) $matches[3];
        $hour = (int) $matches[4];
        $minute = (int) $matches[5];
        $second = isset($matches[6]) ? (int) $matches[6] : 0;

        $month = self::SPANISH_MONTHS[$monthName] ?? null;

        if ($month === null || ! checkdate($month, $day, $year) || $hour > 23 || $minute > 59 || $second > 59) {
            return null;
        }

        return Carbon::create($year, $month, $day, $hour, $minute, $second, self::AEMET_TIMEZONE)->utc();
    }

    /**
     * Extrae la línea de validez del boletín (`PREDICCIÓN VÁLIDA PARA ...`).
     */
    private static function extractValidLabel(string $text): ?string
    {
        foreach (explode("\n", $text) as $line) {
            $trimmed = trim($line);

            if (preg_match('/^PREDICCI[OÓ]N\s+V[AÁ]LIDA\s+PARA\b/iu', $trimmed) === 1) {
                $clean = preg_replace('/\s+/', ' ', $trimmed) ?? $trimmed;

                return mb_substr($clean, 0, 255);
            }
        }

        return null;
    }
}
