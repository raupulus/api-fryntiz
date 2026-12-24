<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Ign\IgnEarthquakes\Pages;

use App\Filament\Admin\Resources\Ign\IgnEarthquakes\IgnEarthquakeResource;
use Filament\Resources\Pages\ListRecords;

class ListIgnEarthquakes extends ListRecords
{
    protected static string $resource = IgnEarthquakeResource::class;

    /**
     * Solo lectura: `ign:sync-earthquakes` es el único proceso que escribe aquí.
     */
    protected function getHeaderActions(): array
    {
        return [];
    }
}
