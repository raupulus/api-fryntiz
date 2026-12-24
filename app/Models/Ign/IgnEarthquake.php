<?php

declare(strict_types=1);

namespace App\Models\Ign;

use App\Enums\IgnEarthquakeAlertLevelEnum;
use App\Models\BaseModels\BaseModel;
use App\Support\WeatherStation\SpanishProvinceCatalog;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Carbon;

/**
 * Terremoto registrado desde el catálogo oficial del Instituto Geográfico
 * Nacional (IGN), filtrado por magnitud mínima y provincias configuradas.
 *
 * @property int $id
 * @property string $event_id Identificador oficial del evento en el IGN (evid)
 * @property Carbon $occurred_at Fecha y hora UTC de origen del terremoto
 * @property float $magnitude Magnitud sísmica
 * @property string|null $magnitude_type Tipo de magnitud (mbLg, Mw, mb...)
 * @property IgnEarthquakeAlertLevelEnum $alert_level Nivel de alerta (low, medium, high)
 * @property float|null $depth_km Profundidad hipocentral en km
 * @property string|null $max_intensity Intensidad máxima percibida en escala EMS
 * @property float $lat Latitud del epicentro
 * @property float $lon Longitud del epicentro
 * @property string $location_raw Localización textual publicada por el IGN
 * @property string|null $province_code Código INE de la provincia terrestre (null si es marítimo)
 * @property string|null $province_slug Slug de la provincia terrestre
 * @property string|null $province_name Nombre legible de la provincia terrestre
 * @property list<string> $affected_province_codes Códigos INE de provincias afectadas
 * @property bool $is_offshore Si el epicentro está en zona marítima
 * @property bool $is_felt Si tiene intensidad percibida
 * @property string $source Fuente del IGN (ign_viewer o ign_rss)
 * @property string $detail_url Enlace a la ficha oficial del IGN
 * @property Carbon $last_synced_at Última sincronización que confirmó el registro
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @method static Builder<static>|IgnEarthquake affectingProvince(string $provinceCode)
 * @method static Builder<static>|IgnEarthquake withMinAlertLevel(IgnEarthquakeAlertLevelEnum $level)
 * @method static Builder<static>|IgnEarthquake newModelQuery()
 * @method static Builder<static>|IgnEarthquake newQuery()
 * @method static Builder<static>|IgnEarthquake query()
 *
 * @mixin \Eloquent
 */
class IgnEarthquake extends BaseModel
{
    use HasFactory;

    protected $table = 'ign_earthquakes';

    protected $fillable = [
        'event_id',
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
        'province_slug',
        'province_name',
        'affected_province_codes',
        'is_offshore',
        'is_felt',
        'source',
        'detail_url',
        'last_synced_at',
    ];

    protected $casts = [
        'occurred_at' => 'datetime',
        'magnitude' => 'float',
        'alert_level' => IgnEarthquakeAlertLevelEnum::class,
        'depth_km' => 'float',
        'lat' => 'float',
        'lon' => 'float',
        'affected_province_codes' => 'array',
        'is_offshore' => 'boolean',
        'is_felt' => 'boolean',
        'last_synced_at' => 'datetime',
    ];

    /**
     * Filtra terremotos cuya provincia terrestre o lista de provincias afectadas
     * incluya el código INE indicado (consulta indexada por GIN en PostgreSQL).
     *
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeAffectingProvince(Builder $query, string $provinceCode): Builder
    {
        $normalized = str_pad(trim($provinceCode), 2, '0', STR_PAD_LEFT);

        return $query->whereJsonContains('affected_province_codes', $normalized);
    }

    /**
     * Filtra terremotos cuyo nivel de alerta sea igual o superior al indicado.
     *
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeWithMinAlertLevel(Builder $query, IgnEarthquakeAlertLevelEnum $level): Builder
    {
        return $query->whereIn('alert_level', IgnEarthquakeAlertLevelEnum::valuesAtLeast($level));
    }

    /**
     * Devuelve los nombres legibles de las provincias afectadas en orden de relevancia.
     *
     * @return list<string>
     */
    public function affectedProvinceNames(): array
    {
        $codes = is_array($this->affected_province_codes) ? $this->affected_province_codes : [];
        $names = [];

        foreach ($codes as $code) {
            $name = SpanishProvinceCatalog::nameForCode((string) $code);
            if ($name !== null) {
                $names[] = $name;
            }
        }

        return $names;
    }

    /**
     * Calcula la distancia en kilómetros respecto a una provincia concreta.
     */
    public function distanceKmToProvince(string $provinceCode): ?float
    {
        return SpanishProvinceCatalog::distanceKmToProvince(
            provinceCode: $provinceCode,
            lat: (float) $this->lat,
            lon: (float) $this->lon,
            isOffshore: (bool) $this->is_offshore,
        );
    }
}
