<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Nivel de alerta sísmica asignado a un terremoto del IGN según su magnitud.
 *
 * Permite a los clientes consumidores (bot de Meshtastic, panel web, etc.)
 * decidir de forma uniforme cuándo notificar, tanto por nivel de riesgo como
 * por magnitud numérica:
 * - `low`: 1.5 <= M < 2.5 (microsismos registrados para histórico)
 * - `medium`: 2.5 <= M < 4.0 (nivel habitual de aviso, pueden sentirse cerca)
 * - `high`: M >= 4.0 (sismos notables sentidos con claridad)
 */
enum IgnEarthquakeAlertLevelEnum: string
{
    case Low = 'low';
    case Medium = 'medium';
    case High = 'high';

    /**
     * Etiqueta legible en español para vistas y panel Filament.
     */
    public function label(): string
    {
        return match ($this) {
            self::Low => 'Bajo',
            self::Medium => 'Medio',
            self::High => 'Alto',
        };
    }

    /**
     * Color semántico de Filament para badges e indicadores.
     */
    public function color(): string
    {
        return match ($this) {
            self::Low => 'gray',
            self::Medium => 'warning',
            self::High => 'danger',
        };
    }

    /**
     * Rango numérico ascendente para comparaciones de severidad mínima.
     */
    public function rank(): int
    {
        return match ($this) {
            self::Low => 1,
            self::Medium => 2,
            self::High => 3,
        };
    }

    /**
     * Calcula el nivel de alerta a partir de la magnitud y los umbrales configurados.
     */
    public static function fromMagnitude(
        float $magnitude,
        ?float $mediumThreshold = null,
        ?float $highThreshold = null,
    ): self {
        $medium = $mediumThreshold ?? (float) config('ign_earthquakes.alert_thresholds.medium', 2.5);
        $high = $highThreshold ?? (float) config('ign_earthquakes.alert_thresholds.high', 4.0);

        if ($magnitude >= $high) {
            return self::High;
        }

        if ($magnitude >= $medium) {
            return self::Medium;
        }

        return self::Low;
    }

    /**
     * Devuelve todos los valores de nivel iguales o superiores al indicado.
     *
     * @return list<string>
     */
    public static function valuesAtLeast(self $minimum): array
    {
        return array_values(array_map(
            static fn (self $level): string => $level->value,
            array_filter(
                self::cases(),
                static fn (self $level): bool => $level->rank() >= $minimum->rank()
            )
        ));
    }
}
