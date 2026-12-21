<?php

declare(strict_types=1);

namespace App\Models\WeatherStation\AEMET;

use App\Enums\AemetNarrativeHorizonEnum;
use App\Models\BaseModels\BaseModel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

/**
 * Predicción narrativa oficial en texto plano de AEMET para una provincia y
 * un horizonte (`today` o `tomorrow`).
 *
 * @property int $id
 * @property string $province_code Código oficial de provincia AEMET/INE (ej. 11)
 * @property string $province_slug Slug normalizado en minúsculas sin tildes (ej. cadiz)
 * @property string $province_name Nombre legible de la provincia (ej. Cádiz)
 * @property AemetNarrativeHorizonEnum $horizon Horizonte temporal (today | tomorrow)
 * @property string $text Texto íntegro normalizado en UTF-8 del boletín
 * @property string|null $valid_label Línea de validez de la cabecera del boletín
 * @property Carbon|null $elaborated_at Momento de elaboración oficial en UTC
 * @property Carbon $fetched_at Momento de descarga desde AEMET en UTC
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @method static Builder<static> newModelQuery()
 * @method static Builder<static> newQuery()
 * @method static Builder<static> query()
 * @method static Builder<static> forProvinceSlug(string $slug)
 * @method static Builder<static> forProvinceCode(string $code)
 * @method static Builder<static> forHorizon(AemetNarrativeHorizonEnum|string $horizon)
 *
 * @mixin \Eloquent
 */
class AEMETProvincePrediction extends BaseModel
{
    use HasFactory;

    protected $table = 'meteorology_aemet_province_predictions';

    protected $fillable = [
        'province_code',
        'province_slug',
        'province_name',
        'horizon',
        'text',
        'valid_label',
        'elaborated_at',
        'fetched_at',
    ];

    protected $casts = [
        'horizon' => AemetNarrativeHorizonEnum::class,
        'elaborated_at' => 'datetime',
        'fetched_at' => 'datetime',
    ];

    /**
     * Filtra las predicciones por slug normalizado de provincia.
     *
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeForProvinceSlug(Builder $query, string $slug): Builder
    {
        return $query->where('province_slug', $slug);
    }

    /**
     * Filtra las predicciones por código oficial de provincia.
     *
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeForProvinceCode(Builder $query, string $code): Builder
    {
        return $query->where('province_code', $code);
    }

    /**
     * Filtra las predicciones por horizonte temporal (`today` o `tomorrow`).
     *
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeForHorizon(Builder $query, AemetNarrativeHorizonEnum|string $horizon): Builder
    {
        $value = $horizon instanceof AemetNarrativeHorizonEnum ? $horizon->value : $horizon;

        return $query->where('horizon', $value);
    }

    /**
     * Valida una fila de predicción narrativa provincial antes de persistirla.
     *
     * @param  array<string, mixed>  $data
     */
    public static function validation(array $data): \Illuminate\Validation\Validator
    {
        $horizonValues = array_map(
            static fn (AemetNarrativeHorizonEnum $case): string => $case->value,
            AemetNarrativeHorizonEnum::cases()
        );

        return Validator::make($data, [
            'province_code' => 'required|string|max:3',
            'province_slug' => 'required|string|max:64',
            'province_name' => 'required|string|max:120',
            'horizon' => ['required', 'string', Rule::in($horizonValues)],
            'text' => 'required|string',
            'valid_label' => 'nullable|string|max:255',
            'elaborated_at' => 'nullable|date',
            'fetched_at' => 'required|date',
        ]);
    }

    /**
     * Comprueba si una fila supera las reglas de validación.
     *
     * @param  array<string, mixed>  $data
     */
    public static function isValid(array $data): bool
    {
        return ! self::validation($data)->fails();
    }

    /**
     * Persiste una o varias filas ya parseadas de predicción narrativa provincial.
     * Una sincronización repetida sobre la misma `(province_code, horizon)` actualiza
     * el registro en lugar de duplicarlo.
     *
     * @param  array<int, array<string, mixed>>  $rows
     * @return array<int, self>
     */
    public static function saveFromApi(array $rows): array
    {
        $result = [];

        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }

            if (isset($row['horizon']) && $row['horizon'] instanceof AemetNarrativeHorizonEnum) {
                $row['horizon'] = $row['horizon']->value;
            }

            $validator = self::validation($row);

            if ($validator->fails()) {
                continue;
            }

            $validated = $validator->validated();

            $result[] = self::updateOrCreate(
                [
                    'province_code' => $validated['province_code'],
                    'horizon' => $validated['horizon'],
                ],
                $validated,
            );
        }

        return $result;
    }
}
