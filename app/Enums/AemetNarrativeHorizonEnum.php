<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Horizonte temporal de las predicciones narrativas por provincia de AEMET.
 */
enum AemetNarrativeHorizonEnum: string
{
    case Today = 'today';
    case Tomorrow = 'tomorrow';

    /**
     * Segmento de ruta que espera la API OpenData de AEMET (`/prediccion/provincia/{segmento}/{cod}`).
     */
    public function aemetPathSegment(): string
    {
        return match ($this) {
            self::Today => 'hoy',
            self::Tomorrow => 'manana',
        };
    }

    /**
     * Etiqueta legible en español.
     */
    public function label(): string
    {
        return match ($this) {
            self::Today => 'Hoy',
            self::Tomorrow => 'Mañana',
        };
    }
}
