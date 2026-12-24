<?php

declare(strict_types=1);

use App\Http\Controllers\Api\WeatherStation\V2\IgnEarthquakeController;
use App\Http\Controllers\Api\WeatherStation\V2\OfficialWeatherController;
use App\Http\Controllers\Api\WeatherStation\V2\SensorReadingController;
use App\Http\Controllers\Api\WeatherStation\V2\WeatherStationController;
use App\Support\Auth\TokenAbilities;
use App\Support\WeatherStation\SensorCatalog;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API V2 — Estación meteorológica
|--------------------------------------------------------------------------
|
| Las lecturas cuelgan de su estación. Antes la URL no decía de qué estación
| eran:
|
|   ANTES:  GET /weatherstation/temperature
|           → todas las temperaturas de todas las estaciones, mezcladas, sin
|             paginar y sin poder filtrar
|
|   AHORA:  GET /weather-stations/3/temperatures
|           → las de LA estación 3, paginadas
|
| Con una estación daba igual; con varias, la URL de antes no dejaba pedir la
| que quieres. Y sobre una tabla de serie temporal de millones de filas, un
| `->get()` sin acotar no es una respuesta lenta: es el servidor caído.
|
| Se mantiene un endpoint por sensor (D33): así se puede emitir un token que
| sólo suba luz y radiación y no el resto.
|
*/

$sensors = SensorCatalog::routePattern();

Route::prefix('weather-stations')->group(function () use ($sensors) {
    // # Lecturas: exigen `weatherstation:read`.
    //
    // Estaban abiertas a cualquiera porque el widget del clima las llamaba
    // desde el navegador. Eso dejaba la ability sin nada que proteger: una
    // casilla en el panel que no cambiaba nada. El widget se sirve ahora desde
    // el bloque web (`routes/weather_station/web.php`), ya resuelto y
    // cacheado, y aquí queda lo que es de verdad una integración: el histórico
    // por sensor, con filtros, orden y paginación.
    Route::middleware(['auth:sanctum', 'ability:'.TokenAbilities::WEATHERSTATION_READ, 'throttle:api'])
        ->group(function () use ($sensors) {
            Route::get('/', [WeatherStationController::class, 'index'])->name('api.v2.weather_stations.index');
            Route::get('/{station}', [WeatherStationController::class, 'show'])
                ->whereNumber('station')
                ->name('api.v2.weather_stations.show');

            // Lectura por zona: el dato más reciente de cada sensor entre todas
            // las estaciones de esa zona. Va antes que `/{station}/{sensor}`
            // para que «zone» no se coma como si fuera un id — de ahí el
            // `whereNumber` de la ruta de arriba, que ya lo impedía, y este
            // orden que lo deja explícito.
            Route::get('/zone/{zone}/{locationType?}', [WeatherStationController::class, 'zone'])
                ->where('locationType', 'indoor|outdoor')
                ->name('api.v2.weather_stations.zone');

            Route::get('/{station}/{sensor}', [SensorReadingController::class, 'index'])
                ->whereNumber('station')
                ->where('sensor', $sensors)
                ->name('api.v2.weather_stations.readings.index');
        });

    // # Escrituras IoT
    Route::middleware(['auth:sanctum', 'ability:'.TokenAbilities::WEATHERSTATION_WRITE])
        ->group(function () use ($sensors) {
            // Lote multi-sensor. Excepción consciente al REST: en REST puro
            // serían once peticiones, y para un microcontrolador con batería
            // once peticiones son once veces el coste de radio.
            Route::post('/{station}/readings', [SensorReadingController::class, 'storeReadings'])
                ->whereNumber('station')
                ->middleware('throttle:api-store-batch')
                ->name('api.v2.weather_stations.readings.store_batch');

            // Una lectura, o un lote de ese sensor con {"readings": [...]} (C2).
            Route::post('/{station}/{sensor}', [SensorReadingController::class, 'store'])
                ->whereNumber('station')
                ->where('sensor', $sensors)
                ->middleware('throttle:api-store')
                ->name('api.v2.weather_stations.readings.store');
        });
});

/*
|--------------------------------------------------------------------------
| API V2 — Información meteorológica y mareas de entidades oficiales
|--------------------------------------------------------------------------
|
| Grupo de rutas `/api/v2/weather-station-official` reservado para los datos
| procedentes de entidades y servicios meteorológicos/marinos dedicados (AEMET,
| Open-Meteo Marine, etc.) que ya se sincronizan en el servidor.
|
| No se usa `/aemet` como prefijo porque el origen de datos puede cambiar o
| combinar varios proveedores (ej. Open-Meteo para mareas + AEMET para meteo)
| manteniendo siempre el mismo contrato REST para todos los proyectos
| consumidores (como desdechipiona.es) sin duplicar peticiones salientes.
|
*/
Route::prefix('weather-station-official')
    ->middleware(['auth:sanctum', 'ability:'.TokenAbilities::WEATHERSTATION_READ, 'throttle:api'])
    ->group(function () {
        Route::get('/cities/{city}', [OfficialWeatherController::class, 'city'])
            ->name('api.v2.weather_station_official.cities.show');

        // Terremotos oficiales del IGN (dedicados + por provincia).
        // Van antes que `/provinces/{province}` para no colisionar con el comodín.
        Route::get('/earthquakes', [IgnEarthquakeController::class, 'index'])
            ->name('api.v2.weather_station_official.earthquakes.index');

        Route::get('/earthquakes/{eventId}', [IgnEarthquakeController::class, 'show'])
            ->where('eventId', '[A-Za-z0-9_-]+')
            ->name('api.v2.weather_station_official.earthquakes.show');

        // Va antes que `/provinces/{province}` para que «narratives» no se capture como provincia.
        Route::get('/provinces/narratives', [OfficialWeatherController::class, 'narratives'])
            ->name('api.v2.weather_station_official.provinces.narratives.index');

        Route::get('/provinces/{province}/narrative', [OfficialWeatherController::class, 'provinceNarrative'])
            ->name('api.v2.weather_station_official.provinces.narrative.show');

        Route::get('/provinces/{province}/earthquakes', [IgnEarthquakeController::class, 'byProvince'])
            ->name('api.v2.weather_station_official.provinces.earthquakes.index');

        Route::get('/provinces/{province}', [OfficialWeatherController::class, 'province'])
            ->name('api.v2.weather_station_official.provinces.show');
    });
