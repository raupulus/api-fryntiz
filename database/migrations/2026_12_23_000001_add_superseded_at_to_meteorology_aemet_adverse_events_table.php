<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Añade la marca temporal `superseded_at` a los avisos adversos CAP para
 * retirar del estado vigente los avisos sustituidos o cancelados por AEMET
 * en paquetes posteriores sin borrar el histórico ni alterar `expires_at`.
 */
return new class extends Migration
{
    private string $tableName = 'meteorology_aemet_adverse_events';

    public function up(): void
    {
        Schema::table($this->tableName, function (Blueprint $table) {
            $table->timestamp('superseded_at')
                ->nullable()
                ->after('expires_at')
                ->comment('Momento en que el aviso dejó de figurar en el último paquete vigente de AEMET (sustituido o retirado)');

            $table->index('superseded_at', 'meteorology_aemet_adverse_events_superseded_at_index');
        });
    }

    public function down(): void
    {
        Schema::table($this->tableName, function (Blueprint $table) {
            $table->dropIndex('meteorology_aemet_adverse_events_superseded_at_index');
            $table->dropColumn('superseded_at');
        });
    }
};
