<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla de terremotos sincronizados desde el catálogo oficial del Instituto
 * Geográfico Nacional (IGN), filtrados por magnitud mínima y provincias
 * configuradas (por defecto Andalucía y sus mares cercanos).
 */
return new class extends Migration
{
    private string $tableName = 'ign_earthquakes';

    public function up(): void
    {
        Schema::create($this->tableName, function (Blueprint $table) {
            $table->comment('Terremotos sincronizados del Instituto Geográfico Nacional (IGN) filtrados por magnitud y provincias configuradas');

            $table->bigIncrements('id')
                ->comment('Identificador único autoincremental');

            $table->string('event_id', 32)
                ->unique()
                ->comment('Identificador único oficial del terremoto en el IGN (evid, ej. es2026yrcdx)');

            $table->timestamp('occurred_at')
                ->comment('Fecha y hora exacta de origen del terremoto almacenada en UTC');

            $table->decimal('magnitude', 4, 2)
                ->comment('Magnitud sísmica publicada por el IGN');

            $table->string('magnitude_type', 16)
                ->nullable()
                ->comment('Tipo de magnitud oficial del IGN (mbLg, Mw, mb, etc.)');

            $table->string('alert_level', 16)
                ->comment('Nivel de alerta calculado según magnitud: low, medium o high');

            $table->decimal('depth_km', 6, 2)
                ->nullable()
                ->comment('Profundidad hipocentral en kilómetros');

            $table->string('max_intensity', 16)
                ->nullable()
                ->comment('Intensidad máxima percibida en escala EMS (I-II, III, IV, etc.)');

            $table->decimal('lat', 9, 6)
                ->comment('Latitud del epicentro en grados decimales WGS84');

            $table->decimal('lon', 9, 6)
                ->comment('Longitud del epicentro en grados decimales WGS84');

            $table->string('location_raw', 255)
                ->comment('Localización textual tal y como la publica el IGN');

            $table->string('province_code', 2)
                ->nullable()
                ->comment('Código INE de 2 dígitos de la provincia terrestre del epicentro (nulo si es marítimo)');

            $table->string('province_slug', 64)
                ->nullable()
                ->comment('Slug normalizado de la provincia terrestre del epicentro');

            $table->string('province_name', 100)
                ->nullable()
                ->comment('Nombre oficial legible de la provincia terrestre del epicentro');

            $table->jsonb('affected_province_codes')
                ->comment('Lista JSONB de códigos INE de provincias afectadas (terrestre o costeras cercanas)');

            $table->boolean('is_offshore')
                ->default(false)
                ->comment('Indica si el epicentro se sitúa en zona marítima (Golfo de Cádiz, Alborán, Estrecho, etc.)');

            $table->boolean('is_felt')
                ->default(false)
                ->comment('Indica si el terremoto tiene intensidad percibida por la población');

            $table->string('source', 32)
                ->default('ign_viewer')
                ->comment('Fuente del IGN usada en la última sincronización con datos completos (ign_viewer o ign_rss)');

            $table->string('detail_url', 512)
                ->comment('Enlace oficial a la ficha detallada del terremoto en ign.es');

            $table->timestamp('last_synced_at')
                ->comment('Fecha y hora UTC de la última sincronización que confirmó este registro');

            $table->timestamps();

            $table->index('occurred_at', 'ign_earthquakes_occurred_at_index');
            $table->index('magnitude', 'ign_earthquakes_magnitude_index');
            $table->index('alert_level', 'ign_earthquakes_alert_level_index');
            $table->index('province_code', 'ign_earthquakes_province_code_index');
            $table->index(['alert_level', 'occurred_at'], 'ign_earthquakes_alert_level_occurred_at_index');
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement(
                'CREATE INDEX ign_earthquakes_affected_province_codes_gin ON ign_earthquakes USING gin (affected_province_codes)'
            );
        }
    }

    public function down(): void
    {
        Schema::dropIfExists($this->tableName);
    }
};
