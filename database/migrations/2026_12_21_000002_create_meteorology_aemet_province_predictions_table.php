<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Predicciones narrativas oficiales en texto plano por provincia de Andalucía
 * (`/prediccion/provincia/hoy/{cod}` y `/prediccion/provincia/manana/{cod}`).
 *
 * Se almacena una única fila vigente por `(province_code, horizon)` para servir
 * al bot de Meshtastic y al panel web sin re-consultar a AEMET en cada petición.
 */
return new class extends Migration
{
    private string $tableName = 'meteorology_aemet_province_predictions';

    public function up(): void
    {
        Schema::create($this->tableName, function (Blueprint $table) {
            $table->comment('Predicciones narrativas oficiales de AEMET en texto plano por provincia (hoy y mañana)');

            $table->bigIncrements('id')->comment('Identificador único');

            $table->string('province_code', 3)
                ->comment('Código oficial de provincia AEMET/INE (ej. 11 para Cádiz, 41 para Sevilla)');

            $table->string('province_slug', 64)
                ->comment('Slug normalizado en minúsculas sin tildes de la provincia (ej. cadiz, malaga)');

            $table->string('province_name', 120)
                ->comment('Nombre oficial legible de la provincia en español (ej. Cádiz, Málaga)');

            $table->string('horizon', 16)
                ->comment('Horizonte temporal de la predicción narrativa: today o tomorrow');

            $table->text('text')
                ->comment('Texto íntegro normalizado en UTF-8 del boletín narrativo oficial de AEMET');

            $table->string('valid_label', 255)
                ->nullable()
                ->comment('Línea de validez extraída de la cabecera del boletín (PREDICCIÓN VÁLIDA PARA...)');

            $table->timestamp('elaborated_at')
                ->nullable()
                ->comment('Fecha y hora de elaboración extraída de la cabecera oficial de AEMET (almacenada en UTC)');

            $table->timestamp('fetched_at')
                ->comment('Fecha y hora en la que el servidor descargó el boletín desde AEMET (UTC)');

            $table->timestamps();

            $table->unique(['province_code', 'horizon'], 'meteorology_aemet_province_predictions_code_horizon_unique');
            $table->index('province_slug', 'meteorology_aemet_province_predictions_slug_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists($this->tableName);
    }
};
