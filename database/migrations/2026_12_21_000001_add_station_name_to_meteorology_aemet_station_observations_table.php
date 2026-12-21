<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Añade el nombre legible de la estación meteorológica (`ubi` en AEMET) a la
 * tabla de observaciones convencionales.
 */
return new class extends Migration
{
    private string $tableName = 'meteorology_aemet_station_observations';

    public function up(): void
    {
        Schema::table($this->tableName, function (Blueprint $table) {
            $table->string('station_name', 120)
                ->nullable()
                ->after('station_id')
                ->comment('Nombre legible de la estación meteorológica según AEMET (ubi)');
        });
    }

    public function down(): void
    {
        Schema::table($this->tableName, function (Blueprint $table) {
            $table->dropColumn('station_name');
        });
    }
};
