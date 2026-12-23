<?php

declare(strict_types=1);

namespace Tests\Feature\Api\V2;

use App\Enums\AemetNarrativeHorizonEnum;
use App\Enums\TideExtremeTypeEnum;
use App\Models\Hardware\HardwareDevice;
use App\Models\Hardware\HardwareType;
use App\Models\WeatherStation\AEMET\AEMETAdverseEvents;
use App\Models\WeatherStation\AEMET\AEMETCoast;
use App\Models\WeatherStation\AEMET\AEMETDailyPrediction;
use App\Models\WeatherStation\AEMET\AEMETPrediction;
use App\Models\WeatherStation\AEMET\AEMETPredictionBeach;
use App\Models\WeatherStation\AEMET\AEMETProvincePrediction;
use App\Models\WeatherStation\AEMET\AEMETStationObservation;
use App\Models\WeatherStation\OpenMeteo\OpenMeteoMarineTide;
use App\Models\WeatherStation\Pressure;
use App\Models\WeatherStation\Temperature;
use App\Models\WeatherStation\Wind;
use App\Models\WeatherStation\WindDirection;
use App\Services\WeatherStation\OfficialWeatherService;
use App\Support\Auth\TokenAbilities;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use PHPUnit\Framework\Attributes\Test;
use Tests\Feature\Api\ApiTestCase;

class OfficialWeatherTest extends ApiTestCase
{
    protected string $apiPrefix = 'api/v2';

    protected function setUp(): void
    {
        parent::setUp();

        // 2026-12-21 10:30:00 UTC = 2026-12-21 11:30:00 Europe/Madrid (CET, +01:00)
        Carbon::setTestNow(Carbon::create(2026, 12, 21, 10, 30, 0, 'UTC'));
        Cache::flush();
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    /**
     * @return array<string, string>
     */
    private function readHeaders(): array
    {
        return $this->moduleHeaders($this->createAuthenticatedUser(), TokenAbilities::WEATHERSTATION_READ);
    }

    #[Test]
    public function official_city_endpoint_requires_authentication(): void
    {
        $response = $this->getJson($this->apiUrl('weather-station-official/cities/chipiona'), $this->guestHeaders());

        $this->assertErrorResponse($response, 401);
    }

    #[Test]
    public function official_city_endpoint_requires_weatherstation_read_ability(): void
    {
        $headers = $this->moduleHeaders($this->createAuthenticatedUser(), TokenAbilities::HARDWARE_READ);

        $response = $this->getJson($this->apiUrl('weather-station-official/cities/chipiona'), $headers);

        $this->assertErrorResponse($response, 403);
    }

    #[Test]
    public function official_city_chipiona_returns_complete_backward_compatible_and_extended_contract(): void
    {
        $todayMadrid = Carbon::now('Europe/Madrid')->startOfDay();

        // 1. Estación física local exterior en Chipiona
        $type = HardwareType::firstOrCreate(['name' => HardwareType::WEATHER_STATION]);
        $station = HardwareDevice::create([
            'hardware_type_id' => $type->id,
            'name' => 'Estación Azotea Chipiona',
            'location_type' => 'outdoor',
            'zone' => 'Chipiona',
        ]);

        Temperature::create([
            'hardware_device_id' => $station->id,
            'value' => 20.8,
            'created_at' => now(),
        ]);

        Wind::create([
            'hardware_device_id' => $station->id,
            'speed' => 5.0,
            'average' => 5.0, // 5 m/s = 18 km/h
            'min' => 2.0,
            'max' => 8.0,
            'created_at' => now(),
        ]);

        WindDirection::create([
            'hardware_device_id' => $station->id,
            'direction' => 'OSO',
            'grades' => 248,
            'created_at' => now(),
        ]);

        // 2. Predicción diaria oficial AEMET (11016 - Chipiona)
        AEMETDailyPrediction::create([
            'date' => $todayMadrid->toDateString(),
            'sky_status' => 'Despejado',
            'sky_status_code' => '11',
            'rain_prob' => 0,
            'wind_direction' => 'OSO',
            'wind_speed' => 15.0,
            'temperature_max' => 23.0,
            'temperature_min' => 15.0,
            'uv_max' => 6,
            'elaborated_at' => '2026-12-21 06:30:00',
        ]);

        // 3. Predicción de playa AEMET (Playa de Regla: 1101604)
        AEMETPredictionBeach::create([
            'beach_id' => 1101604,
            'name' => 'Regla',
            'slug' => 'regla',
            'city_code' => 11016,
            'sky_morning_status_code' => 11,
            'sky_morning_status' => 'Despejado',
            'sky_afternoon_status_code' => 11,
            'sky_afternoon_status' => 'Despejado',
            'wind_morning_status_code' => 1,
            'wind_morning_status' => 'Flojo',
            'wind_afternoon_status_code' => 1,
            'wind_afternoon_status' => 'Flojo',
            'wave_morning_status_code' => 1,
            'wave_morning_status' => 'Débil',
            'wave_afternoon_status_code' => 1,
            'wave_afternoon_status' => 'Débil',
            'temperature_max' => 23,
            'thermal_sensation_status_code' => 1,
            'thermal_sensation_status' => 'Suave',
            'water_temperature' => 19,
            'uv_max' => 6,
            'date' => $todayMadrid->toDateString(),
            'read_at' => now()->toDateTimeString(),
        ]);

        // 4. Hitos de marea de hoy y mañana (OpenMeteoMarineTide en hora oficial peninsular)
        OpenMeteoMarineTide::create([
            'type' => TideExtremeTypeEnum::HighTide,
            'happens_at' => '2026-12-21 03:45:00',
            'height_m' => 1.52, // +1.90 offset = 3.42 m
            'forecast_generated_at' => now(),
        ]);
        OpenMeteoMarineTide::create([
            'type' => TideExtremeTypeEnum::LowTide,
            'happens_at' => '2026-12-21 09:58:00',
            'height_m' => -1.38, // +1.90 offset = 0.52 m
            'forecast_generated_at' => now(),
        ]);
        OpenMeteoMarineTide::create([
            'type' => TideExtremeTypeEnum::HighTide,
            'happens_at' => '2026-12-21 16:10:00',
            'height_m' => 1.45, // +1.90 offset = 3.35 m
            'forecast_generated_at' => now(),
        ]);
        OpenMeteoMarineTide::create([
            'type' => TideExtremeTypeEnum::LowTide,
            'happens_at' => '2026-12-21 22:25:00',
            'height_m' => -1.29, // +1.90 offset = 0.61 m
            'forecast_generated_at' => now(),
        ]);
        OpenMeteoMarineTide::create([
            'type' => TideExtremeTypeEnum::HighTide,
            'happens_at' => '2026-12-22 04:32:00',
            'height_m' => 1.58, // +1.90 offset = 3.48 m
            'forecast_generated_at' => now(),
        ]);
        OpenMeteoMarineTide::create([
            'type' => TideExtremeTypeEnum::LowTide,
            'happens_at' => '2026-12-22 10:44:00',
            'height_m' => -1.41, // +1.90 offset = 0.49 m
            'forecast_generated_at' => now(),
        ]);

        $response = $this->getJson($this->apiUrl('weather-station-official/cities/chipiona'), $this->readHeaders());

        $this->assertSuccessResponse($response);

        $data = $response->json('data');
        $this->assertSame('Chipiona (Cádiz)', $data['municipality']);
        $this->assertSame('Cádiz', $data['province']);
        $this->assertSame('11', $data['province_code']);
        $this->assertSame('11016', $data['aemet_code']);
        $this->assertMatchesRegularExpression('/^\d{2}\/\d{2}\/\d{4} \d{2}:\d{2}$/', $data['updated_at']);

        // Bloque weather (retrocompatible + código INE 11016 correcto)
        $this->assertSame('Estación Meteorológica Chipiona + AEMET OpenData (11016)', $data['weather']['source']);
        $this->assertSame(20.8, $data['weather']['current_temp']);
        $this->assertEquals(23, $data['weather']['temp_max']);
        $this->assertEquals(15, $data['weather']['temp_min']);
        $this->assertSame('Despejado con brisa atlántica de Poniente', $data['weather']['sky_state']);
        $this->assertSame('Poniente (OSO)', $data['weather']['wind_direction']);
        $this->assertEquals(18, $data['weather']['wind_speed_kmh']);
        $this->assertSame(6, $data['weather']['uv_max']);
        $this->assertSame(0, $data['weather']['rain_prob']);
        $this->assertEquals(19, $data['weather']['sea_temp']);

        // Bloque tides (retrocompatible + happens_at ISO 8601 + upcoming_events >= 4 + atribución)
        $this->assertSame('Open-Meteo Marine', $data['tides']['source']);
        $this->assertSame('Datos de marea: Open-Meteo.com (CC BY 4.0)', $data['tides']['attribution']);
        $this->assertSame('https://open-meteo.com/', $data['tides']['attribution_url']);
        $this->assertSame('Cero Hidrográfico (LAT)', $data['tides']['reference_datum']);
        $this->assertNotNull($data['tides']['forecast_generated_at']);
        $this->assertGreaterThanOrEqual(85, $data['tides']['coefficient']);
        $this->assertTrue($data['tides']['is_aguaje']);
        $this->assertSame('Marea Viva / Aguaje Grande (Ideal para ver los corrales en bajamar)', $data['tides']['type_label']);
        $this->assertIsInt($data['tides']['lunar_day']);
        $this->assertCount(4, $data['tides']['events']);

        $this->assertSame([
            'type' => 'pleamar',
            'label' => '1.ª Pleamar (Marea llena)',
            'time' => '03:45',
            'happens_at' => '2026-12-21T03:45:00+01:00',
            'height_m' => 3.42,
            'corrales_note' => 'Corrales cubiertos por el Atlántico.',
        ], $data['tides']['events'][0]);

        $this->assertSame([
            'type' => 'bajamar',
            'label' => '1.ª Bajamar (Marea vacía)',
            'time' => '09:58',
            'happens_at' => '2026-12-21T09:58:00+01:00',
            'height_m' => 0.52,
            'corrales_note' => 'Momento óptimo para observar la piedra ostionera sin pisar el escaramujo.',
        ], $data['tides']['events'][1]);

        $this->assertSame([
            'type' => 'pleamar',
            'label' => '2.ª Pleamar (Marea llena)',
            'time' => '16:10',
            'happens_at' => '2026-12-21T16:10:00+01:00',
            'height_m' => 3.35,
            'corrales_note' => 'Entrada de pescado y marisco a los corrales.',
        ], $data['tides']['events'][2]);

        $this->assertSame([
            'type' => 'bajamar',
            'label' => '2.ª Bajamar (Marea vacía)',
            'time' => '22:25',
            'happens_at' => '2026-12-21T22:25:00+01:00',
            'height_m' => 0.61,
            'corrales_note' => 'Descubierta la restinga de Salmedina y muros de pesca.',
        ], $data['tides']['events'][3]);

        // A las 11:30 Europe/Madrid, deben aparecer los 4 extremos futuros (2 hoy + 2 mañana)
        $this->assertCount(4, $data['tides']['upcoming_events']);
        $this->assertSame([
            'type' => 'pleamar',
            'label' => 'Pleamar',
            'date' => '2026-12-21',
            'time' => '16:10',
            'happens_at' => '2026-12-21T16:10:00+01:00',
            'height_m' => 3.35,
        ], $data['tides']['upcoming_events'][0]);
        $this->assertSame('2026-12-22', $data['tides']['upcoming_events'][2]['date']);
        $this->assertSame('2026-12-22T04:32:00+01:00', $data['tides']['upcoming_events'][2]['happens_at']);

        // Bloque attribution
        $this->assertSame('Fuente: AEMET', $data['attribution']['aemet']['short']);
        $this->assertSame('Open-Meteo Marine', $data['attribution']['tides']['source']);
    }

    #[Test]
    public function sea_temp_falls_back_to_cruz_del_mar_beach_when_regla_is_missing(): void
    {
        AEMETPredictionBeach::create([
            'beach_id' => 1101602,
            'name' => 'Cruz del Mar',
            'slug' => 'cruz_del_mar',
            'city_code' => 11016,
            'sky_morning_status_code' => 11,
            'sky_morning_status' => 'Despejado',
            'sky_afternoon_status_code' => 11,
            'sky_afternoon_status' => 'Despejado',
            'wind_morning_status_code' => 1,
            'wind_morning_status' => 'Flojo',
            'wind_afternoon_status_code' => 1,
            'wind_afternoon_status' => 'Flojo',
            'wave_morning_status_code' => 1,
            'wave_morning_status' => 'Débil',
            'wave_afternoon_status_code' => 1,
            'wave_afternoon_status' => 'Débil',
            'temperature_max' => 19,
            'thermal_sensation_status_code' => 4,
            'thermal_sensation_status' => 'Suave',
            'water_temperature' => 16,
            'uv_max' => 3,
            'date' => '2026-12-21',
            'read_at' => now()->toDateTimeString(),
        ]);

        $response = $this->getJson($this->apiUrl('weather-station-official/cities/chipiona'), $this->readHeaders());

        $this->assertSuccessResponse($response);
        $this->assertEquals(16, $response->json('data.weather.sea_temp'));
    }

    #[Test]
    public function warnings_block_filters_expired_minor_test_and_huelva_and_orders_by_severity(): void
    {
        // Vigente naranja en Grazalema (611101) — debe ir 1º
        AEMETAdverseEvents::create([
            'identifier' => 'id-grazalema-naranja',
            'name' => 'Grazalema',
            'slug' => 'grazalema',
            'geocode' => '611101',
            'language' => 'es-ES',
            'status' => 'Actual',
            'msg_type' => 'Alert',
            'event' => 'Aviso de lluvias de nivel naranja',
            'event_code' => 'PR;Lluvias',
            'severity' => 'Severe',
            'level' => 'naranja',
            'urgency' => 'Immediate',
            'certainty' => 'Observed',
            'probability' => '40%-70%',
            'parameter' => 'PR1;Precipitación acumulada en una hora: 30 mm',
            'headline' => 'Aviso naranja por lluvias en Grazalema',
            'description' => 'Lluvias intensas en la sierra.',
            'instruction' => 'Extreme la precaución.',
            'effective_at' => now()->subHours(2),
            'onset_at' => now()->subHour(),
            'expires_at' => now()->addHours(4),
            'read_at' => now()->subHours(2),
        ]);

        // Vigente amarillo costero en Litoral gaditano (611103C) — debe ir 2º (futuro)
        AEMETAdverseEvents::create([
            'identifier' => 'id-litoral-amarillo',
            'name' => 'Litoral gaditano',
            'slug' => 'litoral_gaditano',
            'geocode' => '611103C',
            'language' => 'es-ES',
            'status' => 'Actual',
            'msg_type' => 'Alert',
            'event' => 'Aviso de fenómenos costeros de nivel amarillo',
            'event_code' => 'FC;Fenómenos costeros',
            'severity' => 'Moderate',
            'level' => 'amarillo',
            'urgency' => 'Expected',
            'certainty' => 'Likely',
            'probability' => '40%-70%',
            'parameter' => 'FC1;Viento del oeste fuerza 7',
            'headline' => 'Aviso amarillo costero',
            'description' => 'Viento fuerza 7 mar adentro.',
            'instruction' => 'Manténgase informado.',
            'effective_at' => now()->subHour(),
            'onset_at' => now()->addHours(2),
            'expires_at' => now()->addHours(10),
            'read_at' => now()->subHour(),
        ]);

        // Descartado: caducado
        AEMETAdverseEvents::create([
            'identifier' => 'id-expired',
            'name' => 'Campiña gaditana',
            'slug' => 'campina_gaditana',
            'geocode' => '611102',
            'status' => 'Actual',
            'severity' => 'Extreme',
            'level' => 'rojo',
            'onset_at' => now()->subHours(6),
            'expires_at' => now()->subMinute(),
            'read_at' => now()->subHours(6),
        ]);

        // Descartado: nivel verde (Minor)
        AEMETAdverseEvents::create([
            'identifier' => 'id-minor',
            'name' => 'Litoral gaditano',
            'slug' => 'litoral_gaditano',
            'geocode' => '611103',
            'status' => 'Actual',
            'severity' => 'Minor',
            'level' => 'verde',
            'onset_at' => now()->subHour(),
            'expires_at' => now()->addHours(5),
            'read_at' => now()->subHour(),
        ]);

        // Descartado: mensaje de prueba (Test)
        AEMETAdverseEvents::create([
            'identifier' => 'id-test',
            'name' => 'Estrecho',
            'slug' => 'estrecho',
            'geocode' => '611104',
            'status' => 'Test',
            'severity' => 'Extreme',
            'level' => 'rojo',
            'onset_at' => now()->subHour(),
            'expires_at' => now()->addHours(5),
            'read_at' => now()->subHour(),
        ]);

        // Descartado: zona de Huelva (612103)
        AEMETAdverseEvents::create([
            'identifier' => 'id-huelva',
            'name' => 'Litoral de Huelva',
            'slug' => 'litoral_de_huelva',
            'geocode' => '612103',
            'status' => 'Actual',
            'severity' => 'Severe',
            'level' => 'naranja',
            'onset_at' => now()->subHour(),
            'expires_at' => now()->addHours(5),
            'read_at' => now()->subHour(),
        ]);

        $response = $this->getJson($this->apiUrl('weather-station-official/cities/chipiona'), $this->readHeaders());

        $this->assertSuccessResponse($response);

        $warnings = $response->json('data.warnings');
        $this->assertCount(2, $warnings);

        $this->assertSame('id-grazalema-naranja', $warnings[0]['identifier']);
        $this->assertSame('611101', $warnings[0]['geocode']);
        $this->assertSame('Grazalema', $warnings[0]['area_name']);
        $this->assertSame('naranja', $warnings[0]['level']);
        $this->assertSame('Severe', $warnings[0]['severity']);
        $this->assertTrue($warnings[0]['is_active_now']);
        $this->assertStringEndsWith('+00:00', $warnings[0]['onset_at']);
        $this->assertStringEndsWith('+00:00', $warnings[0]['expires_at']);
        $this->assertStringEndsWith('+00:00', $warnings[0]['issued_at']);

        $this->assertSame('id-litoral-amarillo', $warnings[1]['identifier']);
        $this->assertSame('611103C', $warnings[1]['geocode']);
        $this->assertFalse($warnings[1]['is_active_now']);
    }

    #[Test]
    public function daily_and_hourly_forecasts_and_maritime_bulletin_are_exposed_with_madrid_timezones(): void
    {
        // Día pasado (debe quedar fuera) + 8 días desde hoy (debe limitar a 7)
        AEMETDailyPrediction::create([
            'date' => '2026-12-20',
            'sky_status' => 'Cubierto',
            'temperature_min' => 9.0,
            'temperature_max' => 15.0,
            'elaborated_at' => '2026-12-20 06:30:00',
        ]);

        for ($i = 0; $i < 8; $i++) {
            AEMETDailyPrediction::create([
                'date' => Carbon::create(2026, 12, 21)->addDays($i)->toDateString(),
                'sky_status' => $i === 0 ? 'Poco nuboso' : 'Intervalos nubosos',
                'sky_status_code' => $i === 0 ? '12' : '13',
                'rain_prob' => $i * 10,
                'wind_direction' => 'W',
                'wind_speed' => 18.0 + $i,
                'wind_gust' => $i === 0 ? 35.0 : null,
                'temperature_min' => 10.0 + $i,
                'temperature_max' => 19.0 + $i,
                'humidity_min' => 55.0,
                'humidity_max' => 85.0,
                'uv_max' => $i < 5 ? 3 : null,
                'elaborated_at' => '2026-12-21 06:30:00',
            ]);
        }

        // Tramos horarios: 1 pasado (10:00-11:00) + 26 futuros desde las 11:00 Madrid (debe devolver 24)
        for ($h = -1; $h < 26; $h++) {
            $start = Carbon::create(2026, 12, 21, 11, 0, 0)->addHours($h);
            $end = $start->copy()->addHour();

            AEMETPrediction::create([
                'city' => 'Chipiona',
                'province' => 'Cádiz',
                'sky_status' => 'Poco nuboso',
                'sky_status_code' => '12',
                'rain' => $h === 0 ? 0.0 : 0.4,
                'rain_prob' => 15,
                'temperature' => 17.0 + ($h % 5),
                'thermal_sensation' => 16.5,
                'humidity' => 68,
                'sunrise' => '2026-12-21 08:27:00',
                'sunset' => '2026-12-21 18:09:00',
                'start_at' => $start->format('Y-m-d H:i:s'),
                'end_at' => $end->format('Y-m-d H:i:s'),
                'day_start_at' => $start->copy()->startOfDay()->format('Y-m-d H:i:s'),
                'day_end_at' => $start->copy()->endOfDay()->format('Y-m-d H:i:s'),
            ]);
        }

        // Boletín marítimo costero vigente para subzona 8011111
        AEMETCoast::create([
            'start_at' => '2026-12-21 12:00:00',
            'end_at' => '2026-12-22 12:00:00',
            'general_id' => '42',
            'general_name' => 'Situación general',
            'general_slug' => 'situacion-general',
            'general_text' => 'Altas presiones sobre el Atlántico.',
            'zone_id' => '80111',
            'zone_name' => 'Aguas costeras de Cádiz',
            'zone_slug' => 'aguas-costeras-de-cadiz',
            'subzone_id' => '8011111',
            'subzone_name' => 'Del Guadalquivir al Cabo Roche',
            'subzone_slug' => 'del-guadalquivir-al-cabo-roche',
            'subzone_text' => 'Componente W 3 o 4. Marejadilla aumentando a marejada. Visibilidad buena.',
        ]);

        $response = $this->getJson($this->apiUrl('weather-station-official/cities/chipiona'), $this->readHeaders());

        $this->assertSuccessResponse($response);

        // Daily forecast: exactamente 7 días desde 2026-12-21
        $daily = $response->json('data.daily_forecast');
        $this->assertCount(7, $daily);
        $this->assertSame('2026-12-21', $daily[0]['date']);
        $this->assertSame('O', $daily[0]['wind_direction']);
        $this->assertSame('Poniente (O)', $daily[0]['wind_direction_label']);
        $this->assertEquals(35.0, $daily[0]['wind_gust_kmh']);
        $this->assertSame(3, $daily[0]['uv_max']);
        $this->assertSame('2026-12-21T06:30:00+01:00', $daily[0]['elaborated_at']);
        $this->assertNull($daily[6]['uv_max']);

        // Hourly forecast: exactamente 24 tramos futuros a partir de 11:00+01:00
        $hourly = $response->json('data.hourly_forecast');
        $this->assertCount(24, $hourly);
        $this->assertSame('2026-12-21T11:00:00+01:00', $hourly[0]['starts_at']);
        $this->assertSame('2026-12-21T12:00:00+01:00', $hourly[0]['ends_at']);
        $this->assertEquals(0.0, $hourly[0]['rain_mm']);
        $this->assertSame(15, $hourly[0]['rain_prob']);
        $this->assertEquals(0.4, $hourly[1]['rain_mm']);

        // Maritime bulletin
        $maritime = $response->json('data.maritime');
        $this->assertSame('42', $maritime['coast_code']);
        $this->assertSame('8011111', $maritime['subzone_id']);
        $this->assertSame('Del Guadalquivir al Cabo Roche', $maritime['subzone_name']);
        $this->assertSame('Marejadilla', $maritime['sea_state']);
        $this->assertSame('2026-12-21T12:00:00+01:00', $maritime['valid_from']);
        $this->assertSame('2026-12-22T12:00:00+01:00', $maritime['valid_until']);
        $this->assertTrue($maritime['is_valid']);
    }

    #[Test]
    public function observation_converts_wind_to_kmh_and_follows_aemet_outdoor_indoor_pressure_priority(): void
    {
        $type = HardwareType::firstOrCreate(['name' => HardwareType::WEATHER_STATION]);

        $outdoorStation = HardwareDevice::create([
            'hardware_type_id' => $type->id,
            'name' => 'Estación Azotea',
            'location_type' => 'outdoor',
            'zone' => 'Chipiona',
        ]);

        $indoorStation = HardwareDevice::create([
            'hardware_type_id' => $type->id,
            'name' => 'Estación Salón',
            'location_type' => 'indoor',
            'zone' => 'Chipiona',
        ]);

        // Caso 1: AEMET tiene presión -> manda AEMET incluso si hay exterior e interior recientes
        $observation = AEMETStationObservation::create([
            'station_zone' => 'chipiona_eca',
            'station_id' => '5906X',
            'station_name' => 'CHIPIONA ECA',
            'observed_at' => now()->subMinutes(30),
            'temperature' => 17.2,
            'temperature_min' => 16.8,
            'temperature_max' => 17.5,
            'humidity' => 74.0,
            'precipitation_mm' => 0.2,
            'pressure' => 1018.5,
            'wind_speed' => 4.7, // 16.92 km/h
            'wind_gust' => 7.4,  // 26.64 km/h
            'wind_direction' => 271.0,
        ]);

        Pressure::create([
            'hardware_device_id' => $outdoorStation->id,
            'value' => 1020.4,
            'created_at' => now()->subMinutes(15),
        ]);

        Pressure::create([
            'hardware_device_id' => $indoorStation->id,
            'value' => 1021.9,
            'created_at' => now()->subMinutes(5), // más reciente que exterior
        ]);

        $res1 = $this->getJson($this->apiUrl('weather-station-official/cities/chipiona'), $this->readHeaders());
        $this->assertSuccessResponse($res1);
        $obs1 = $res1->json('data.observation');
        $this->assertSame('5906X', $obs1['station_id']);
        $this->assertSame('CHIPIONA ECA', $obs1['station_name']);
        $this->assertEquals(16.92, $obs1['wind_speed_kmh']);
        $this->assertEquals(26.64, $obs1['wind_gust_kmh']);
        $this->assertSame('O', $obs1['wind_direction']);
        $this->assertSame('Poniente (O)', $obs1['wind_direction_label']);
        $this->assertEquals(74.0, $obs1['humidity']);
        $this->assertEquals(0.2, $obs1['precipitation_mm']);
        $this->assertEquals(1018.5, $obs1['pressure_hpa']);
        $this->assertSame('aemet', $obs1['pressure_source']);

        // Caso 2: AEMET sin presión -> manda exterior sobre interior aunque interior sea más reciente
        $observation->update(['pressure' => null]);
        OfficialWeatherService::invalidateCache();

        $res2 = $this->getJson($this->apiUrl('weather-station-official/cities/chipiona'), $this->readHeaders());
        $this->assertSuccessResponse($res2);
        $this->assertEquals(1020.4, $res2->json('data.observation.pressure_hpa'));
        $this->assertSame('local_outdoor', $res2->json('data.observation.pressure_source'));

        // Caso 3: exterior caducada (> 2h) -> cae a interior reciente
        Pressure::where('hardware_device_id', $outdoorStation->id)->update(['created_at' => now()->subHours(3)]);
        OfficialWeatherService::invalidateCache();

        $res3 = $this->getJson($this->apiUrl('weather-station-official/cities/chipiona'), $this->readHeaders());
        $this->assertSuccessResponse($res3);
        $this->assertEquals(1021.9, $res3->json('data.observation.pressure_hpa'));
        $this->assertSame('local_indoor', $res3->json('data.observation.pressure_source'));

        // Caso 4: también interior caducada (> 2h) -> null
        Pressure::where('hardware_device_id', $indoorStation->id)->update(['created_at' => now()->subHours(4)]);
        OfficialWeatherService::invalidateCache();

        $res4 = $this->getJson($this->apiUrl('weather-station-official/cities/chipiona'), $this->readHeaders());
        $this->assertSuccessResponse($res4);
        $this->assertNull($res4->json('data.observation.pressure_hpa'));
        $this->assertNull($res4->json('data.observation.pressure_source'));
    }

    #[Test]
    public function sections_query_param_filters_blocks_and_validates_invalid_values(): void
    {
        $response = $this->getJson(
            $this->apiUrl('weather-station-official/cities/chipiona?sections=observation,warnings'),
            $this->readHeaders()
        );

        $this->assertSuccessResponse($response);

        $data = $response->json('data');
        $this->assertArrayHasKey('municipality', $data);
        $this->assertArrayHasKey('aemet_code', $data);
        $this->assertArrayHasKey('observation', $data);
        $this->assertArrayHasKey('warnings', $data);
        $this->assertArrayNotHasKey('weather', $data);
        $this->assertArrayNotHasKey('tides', $data);
        $this->assertArrayNotHasKey('daily_forecast', $data);
        $this->assertArrayNotHasKey('hourly_forecast', $data);
        $this->assertArrayNotHasKey('maritime', $data);
        $this->assertArrayNotHasKey('narrative', $data);
        $this->assertArrayNotHasKey('attribution', $data);

        $invalidResponse = $this->getJson(
            $this->apiUrl('weather-station-official/cities/chipiona?sections=weather,inexistente'),
            $this->readHeaders()
        );

        $this->assertErrorResponse($invalidResponse, 422);
        $invalidResponse->assertJsonValidationErrors(['sections.1']);
    }

    #[Test]
    public function province_narrative_endpoints_serve_all_eight_andalusian_provinces(): void
    {
        AEMETProvincePrediction::factory()->create([
            'province_code' => '11',
            'province_slug' => 'cadiz',
            'province_name' => 'Cádiz',
            'horizon' => AemetNarrativeHorizonEnum::Today,
            'text' => 'Predicción de hoy para Cádiz.',
        ]);

        AEMETProvincePrediction::factory()->tomorrow()->create([
            'province_code' => '11',
            'province_slug' => 'cadiz',
            'province_name' => 'Cádiz',
            'text' => 'Predicción de mañana para Cádiz.',
        ]);

        AEMETProvincePrediction::factory()->create([
            'province_code' => '29',
            'province_slug' => 'malaga',
            'province_name' => 'Málaga',
            'horizon' => AemetNarrativeHorizonEnum::Today,
            'text' => 'Predicción de hoy para Málaga.',
        ]);

        // Cádiz incluye hoy + mañana
        $cadizRes = $this->getJson(
            $this->apiUrl('weather-station-official/provinces/Cádiz/narrative'),
            $this->readHeaders()
        );
        $this->assertSuccessResponse($cadizRes);
        $this->assertSame('cadiz', $cadizRes->json('data.province_slug'));
        $this->assertSame('11', $cadizRes->json('data.province_code'));
        $this->assertSame('Predicción de hoy para Cádiz.', $cadizRes->json('data.today.text'));
        $this->assertSame('Predicción de mañana para Cádiz.', $cadizRes->json('data.tomorrow.text'));
        $this->assertSame('Fuente: AEMET', $cadizRes->json('data.attribution.short'));

        // Málaga (con tilde y mayúscula): hoy + tomorrow null
        $malagaRes = $this->getJson(
            $this->apiUrl('weather-station-official/provinces/Málaga/narrative'),
            $this->readHeaders()
        );
        $this->assertSuccessResponse($malagaRes);
        $this->assertSame('malaga', $malagaRes->json('data.province_slug'));
        $this->assertSame('29', $malagaRes->json('data.province_code'));
        $this->assertSame('Predicción de hoy para Málaga.', $malagaRes->json('data.today.text'));
        $this->assertNull($malagaRes->json('data.tomorrow'));

        // Provincia fuera de Andalucía -> 404
        $madridRes = $this->getJson(
            $this->apiUrl('weather-station-official/provinces/madrid/narrative'),
            $this->readHeaders()
        );
        $this->assertErrorResponse($madridRes, 404);

        // Colección paginada con las 8 provincias andaluzas
        $listRes = $this->getJson(
            $this->apiUrl('weather-station-official/provinces/narratives'),
            $this->readHeaders()
        );
        $this->assertSuccessResponse($listRes);
        $this->assertCount(8, $listRes->json('data'));
        $this->assertSame(8, $listRes->json('meta.total'));
        $this->assertSame(25, $listRes->json('meta.per_page'));
        $this->assertSame(1, $listRes->json('meta.current_page'));

        // Paginación explícita (?per_page=3&page=2)
        $pagedRes = $this->getJson(
            $this->apiUrl('weather-station-official/provinces/narratives?per_page=3&page=2'),
            $this->readHeaders()
        );
        $this->assertSuccessResponse($pagedRes);
        $this->assertCount(3, $pagedRes->json('data'));
        $this->assertSame(8, $pagedRes->json('meta.total'));
        $this->assertSame(3, $pagedRes->json('meta.per_page'));
        $this->assertSame(2, $pagedRes->json('meta.current_page'));
        $this->assertSame(3, $pagedRes->json('meta.last_page'));

        // Parámetros de paginación inválidos -> 422
        $badPagingRes = $this->getJson(
            $this->apiUrl('weather-station-official/provinces/narratives?per_page=abc'),
            $this->readHeaders()
        );
        $this->assertErrorResponse($badPagingRes, 422);

        // Protección de autenticación y ability en las nuevas rutas
        $guestRes = $this->getJson($this->apiUrl('weather-station-official/provinces/narratives'), $this->guestHeaders());
        $this->assertErrorResponse($guestRes, 401);

        $wrongAbility = $this->moduleHeaders($this->createAuthenticatedUser(), TokenAbilities::HARDWARE_READ);
        $forbiddenRes = $this->getJson($this->apiUrl('weather-station-official/provinces/cadiz/narrative'), $wrongAbility);
        $this->assertErrorResponse($forbiddenRes, 403);
    }

    #[Test]
    public function official_province_cadiz_returns_valid_response_and_handles_accents(): void
    {
        AEMETStationObservation::create([
            'station_zone' => 'chipiona_eca',
            'station_id' => '5906X',
            'observed_at' => now(),
            'temperature' => 21.4,
            'wind_speed' => 6.0,
            'wind_direction' => 90.0, // Este (Levante)
        ]);

        $response = $this->getJson($this->apiUrl('weather-station-official/provinces/cadiz'), $this->readHeaders());

        $this->assertSuccessResponse($response);
        $this->assertSame('Cádiz', $response->json('data.municipality'));
        $this->assertSame('11012', $response->json('data.aemet_code'));
        $this->assertSame(21.4, $response->json('data.weather.current_temp'));
        $this->assertSame('Levante (E)', $response->json('data.weather.wind_direction'));
        // Fallback del nombre legible cuando station_name es null en BD
        $this->assertSame('Chipiona ECA', $response->json('data.observation.station_name'));
    }

    #[Test]
    public function deduplicates_close_tide_extremes_from_successive_forecasts(): void
    {
        // Dos ejecuciones de marine:sync que ajustaron 2 minutos la misma bajamar
        OpenMeteoMarineTide::create([
            'type' => TideExtremeTypeEnum::LowTide,
            'happens_at' => '2026-12-21 04:42:00',
            'height_m' => -1.01,
            'forecast_generated_at' => now()->subHours(8),
        ]);
        OpenMeteoMarineTide::create([
            'type' => TideExtremeTypeEnum::LowTide,
            'happens_at' => '2026-12-21 04:44:00',
            'height_m' => -1.03,
            'forecast_generated_at' => now(),
        ]);

        $response = $this->getJson($this->apiUrl('weather-station-official/cities/chipiona'), $this->readHeaders());

        $this->assertSuccessResponse($response);
        $events = $response->json('data.tides.events');
        $this->assertCount(1, $events);
        $this->assertSame('04:44', $events[0]['time']);
        $this->assertSame('2026-12-21T04:44:00+01:00', $events[0]['happens_at']);
        $this->assertSame('1.ª Bajamar (Marea vacía)', $events[0]['label']);
    }

    #[Test]
    public function unknown_city_or_province_returns_404(): void
    {
        $cityResponse = $this->getJson($this->apiUrl('weather-station-official/cities/unknown-city'), $this->readHeaders());
        $this->assertErrorResponse($cityResponse, 404);

        $provinceResponse = $this->getJson($this->apiUrl('weather-station-official/provinces/unknown-province'), $this->readHeaders());
        $this->assertErrorResponse($provinceResponse, 404);
    }

    #[Test]
    public function expired_maritime_bulletin_is_flagged_invalid_and_empty_sections_returns_full_payload(): void
    {
        AEMETCoast::create([
            'start_at' => '2026-12-19 12:00:00',
            'end_at' => '2026-12-20 12:00:00',
            'general_id' => '42',
            'general_name' => 'Situación general',
            'general_slug' => 'situacion-general',
            'general_text' => 'Situación anterior.',
            'zone_id' => '80111',
            'zone_name' => 'Aguas costeras de Cádiz',
            'zone_slug' => 'aguas-costeras-de-cadiz',
            'subzone_id' => '8011111',
            'subzone_name' => 'Del Guadalquivir al Cabo Roche',
            'subzone_slug' => 'del-guadalquivir-al-cabo-roche',
            'subzone_text' => 'Marejada con mar de fondo.',
        ]);

        $response = $this->getJson(
            $this->apiUrl('weather-station-official/cities/chipiona?sections='),
            $this->readHeaders()
        );

        $this->assertSuccessResponse($response);
        $this->assertFalse($response->json('data.maritime.is_valid'));
        $this->assertSame('Marejada', $response->json('data.maritime.sea_state'));
        $this->assertArrayHasKey('weather', $response->json('data'));
        $this->assertArrayHasKey('tides', $response->json('data'));
    }

    #[Test]
    public function outdoor_pressure_in_another_zone_still_beats_indoor_pressure_and_adverse_command_invalidates_cache(): void
    {
        $type = HardwareType::firstOrCreate(['name' => HardwareType::WEATHER_STATION]);

        $outdoorOtherZone = HardwareDevice::create([
            'hardware_type_id' => $type->id,
            'name' => 'Azotea',
            'location_type' => 'outdoor',
            'zone' => 'Azotea',
        ]);

        $indoorChipiona = HardwareDevice::create([
            'hardware_type_id' => $type->id,
            'name' => 'Salón',
            'location_type' => 'indoor',
            'zone' => 'Chipiona',
        ]);

        AEMETStationObservation::create([
            'station_zone' => 'chipiona_eca',
            'station_id' => '5906X',
            'observed_at' => now()->subMinutes(10),
            'temperature' => 18.0,
            'pressure' => null,
        ]);

        Pressure::create([
            'hardware_device_id' => $outdoorOtherZone->id,
            'value' => 1019.3,
            'created_at' => now()->subMinutes(20),
        ]);

        Pressure::create([
            'hardware_device_id' => $indoorChipiona->id,
            'value' => 1022.1,
            'created_at' => now()->subMinutes(2),
        ]);

        // Primera petición: llena la caché y verifica prioridad exterior > interior
        $first = $this->getJson($this->apiUrl('weather-station-official/cities/chipiona'), $this->readHeaders());
        $this->assertSuccessResponse($first);
        $this->assertEquals(1019.3, $first->json('data.observation.pressure_hpa'));
        $this->assertSame('local_outdoor', $first->json('data.observation.pressure_source'));
        $this->assertSame([], $first->json('data.warnings'));

        // Insertamos un aviso vigente y verificamos que la caché se limpia al ejecutar `aemet:adverse-events`
        AEMETAdverseEvents::create([
            'identifier' => 'id-cache-check',
            'name' => 'Litoral gaditano',
            'slug' => 'litoral_gaditano',
            'geocode' => '611103',
            'status' => 'Actual',
            'severity' => 'Moderate',
            'level' => 'amarillo',
            'onset_at' => now()->subMinutes(5),
            'expires_at' => now()->addHours(2),
            'read_at' => now()->subMinutes(5),
        ]);

        config(['aemet.api_key' => '']);
        $this->artisan('aemet:adverse-events')->assertExitCode(0);

        $second = $this->getJson($this->apiUrl('weather-station-official/cities/chipiona'), $this->readHeaders());
        $this->assertSuccessResponse($second);
        $this->assertCount(1, $second->json('data.warnings'));
        $this->assertSame('id-cache-check', $second->json('data.warnings.0.identifier'));
    }

    #[Test]
    public function narratives_rejects_overflowing_page_number_with_422_instead_of_500(): void
    {
        $response = $this->getJson(
            $this->apiUrl('weather-station-official/provinces/narratives?page=999999999999999999'),
            $this->readHeaders()
        );

        $this->assertErrorResponse($response, 422);
        $response->assertJsonValidationErrors(['page']);
    }

    #[Test]
    public function invalid_sections_without_json_accept_header_still_returns_422_json_envelope(): void
    {
        $headers = $this->readHeaders();
        unset($headers['Accept']);

        $response = $this->get(
            $this->apiUrl('weather-station-official/cities/chipiona?sections=invalida'),
            $headers
        );

        $this->assertErrorResponse($response, 422);
        $response->assertJsonValidationErrors(['sections.0']);
    }

    #[Test]
    public function upcoming_tides_returns_at_least_four_extremes_even_with_many_close_duplicates(): void
    {
        // 4 extremos futuros con 5 filas casi duplicadas cada uno (20 filas brutas > antiguo limit(16))
        $baseExtremes = [
            ['type' => TideExtremeTypeEnum::HighTide, 'time' => '2026-12-21 16:10:00', 'height' => 1.45],
            ['type' => TideExtremeTypeEnum::LowTide, 'time' => '2026-12-21 22:25:00', 'height' => -1.29],
            ['type' => TideExtremeTypeEnum::HighTide, 'time' => '2026-12-22 04:32:00', 'height' => 1.58],
            ['type' => TideExtremeTypeEnum::LowTide, 'time' => '2026-12-22 10:44:00', 'height' => -1.41],
        ];

        foreach ($baseExtremes as $item) {
            $base = Carbon::parse($item['time']);

            for ($offset = 0; $offset < 5; $offset++) {
                OpenMeteoMarineTide::create([
                    'type' => $item['type'],
                    'happens_at' => $base->copy()->addMinutes($offset)->format('Y-m-d H:i:s'),
                    'height_m' => $item['height'],
                    'forecast_generated_at' => now()->subHours(5 - $offset),
                ]);
            }
        }

        $response = $this->getJson($this->apiUrl('weather-station-official/cities/chipiona'), $this->readHeaders());

        $this->assertSuccessResponse($response);
        $upcoming = $response->json('data.tides.upcoming_events');
        $this->assertCount(4, $upcoming);
        $this->assertSame('2026-12-21T16:14:00+01:00', $upcoming[0]['happens_at']);
        $this->assertSame('2026-12-22T10:48:00+01:00', $upcoming[3]['happens_at']);
    }

    #[Test]
    public function cancelled_warnings_skeleton_hourly_rows_and_zero_pressure_readings_are_ignored(): void
    {
        // Aviso cancelado con expires_at futuro -> debe descartarse
        AEMETAdverseEvents::create([
            'identifier' => 'id-cancelled',
            'name' => 'Litoral gaditano',
            'slug' => 'litoral_gaditano',
            'geocode' => '611103',
            'status' => 'Actual',
            'msg_type' => 'Cancel',
            'severity' => 'Severe',
            'level' => 'naranja',
            'onset_at' => now()->subHour(),
            'expires_at' => now()->addHours(4),
            'read_at' => now()->subHour(),
        ]);

        // Aviso sustituido por un paquete posterior con expires_at aún futuro -> debe descartarse
        AEMETAdverseEvents::create([
            'identifier' => 'id-superseded',
            'name' => 'Litoral gaditano',
            'slug' => 'litoral_gaditano',
            'geocode' => '611103',
            'status' => 'Actual',
            'msg_type' => 'Update',
            'severity' => 'Moderate',
            'level' => 'amarillo',
            'onset_at' => now()->subHour(),
            'expires_at' => now()->addHours(4),
            'superseded_at' => now()->subMinutes(10),
            'read_at' => now()->subHours(5),
        ]);

        // Fila horaria esqueleto (solo rain_prob, sin temperature ni sky_status) -> debe excluirse
        AEMETPrediction::create([
            'city' => 'Chipiona',
            'province' => 'Cádiz',
            'sky_status' => null,
            'temperature' => null,
            'rain_prob' => 30,
            'sunrise' => '2026-12-21 08:27:00',
            'sunset' => '2026-12-21 18:09:00',
            'start_at' => '2026-12-21 12:00:00',
            'end_at' => '2026-12-21 13:00:00',
            'day_start_at' => '2026-12-21 00:00:00',
            'day_end_at' => '2026-12-21 23:59:59',
        ]);

        // Fila horaria real -> debe aparecer
        AEMETPrediction::create([
            'city' => 'Chipiona',
            'province' => 'Cádiz',
            'sky_status' => 'Despejado',
            'temperature' => 18.0,
            'rain_prob' => 0,
            'sunrise' => '2026-12-21 08:27:00',
            'sunset' => '2026-12-21 18:09:00',
            'start_at' => '2026-12-21 13:00:00',
            'end_at' => '2026-12-21 14:00:00',
            'day_start_at' => '2026-12-21 00:00:00',
            'day_end_at' => '2026-12-21 23:59:59',
        ]);

        // Barómetro exterior con 0.0 (lectura defectuosa) debe ignorarse en favor de interior válido
        $type = HardwareType::firstOrCreate(['name' => HardwareType::WEATHER_STATION]);
        $outdoor = HardwareDevice::create([
            'hardware_type_id' => $type->id,
            'name' => 'Azotea',
            'location_type' => 'outdoor',
            'zone' => 'Chipiona',
        ]);
        $indoor = HardwareDevice::create([
            'hardware_type_id' => $type->id,
            'name' => 'Salón',
            'location_type' => 'indoor',
            'zone' => 'Chipiona',
        ]);

        AEMETStationObservation::create([
            'station_zone' => 'chipiona_eca',
            'station_id' => '5906X',
            'observed_at' => now()->subMinutes(10),
            'temperature' => 17.5,
            'pressure' => null,
        ]);

        Pressure::create([
            'hardware_device_id' => $outdoor->id,
            'value' => 0.0,
            'created_at' => now()->subMinutes(5),
        ]);
        Pressure::create([
            'hardware_device_id' => $indoor->id,
            'value' => 1016.2,
            'created_at' => now()->subMinutes(10),
        ]);

        $response = $this->getJson($this->apiUrl('weather-station-official/cities/chipiona'), $this->readHeaders());

        $this->assertSuccessResponse($response);
        $this->assertSame([], $response->json('data.warnings'));
        $this->assertCount(1, $response->json('data.hourly_forecast'));
        $this->assertSame('2026-12-21T13:00:00+01:00', $response->json('data.hourly_forecast.0.starts_at'));
        $this->assertEquals(1016.2, $response->json('data.observation.pressure_hpa'));
        $this->assertSame('local_indoor', $response->json('data.observation.pressure_source'));
    }

    #[Test]
    public function weather_ignores_indoor_and_stale_outdoor_sensors_and_falls_back_to_fresh_observation_then_hourly(): void
    {
        $type = HardwareType::firstOrCreate(['name' => HardwareType::WEATHER_STATION]);

        // Estación exterior caducada (> 2h) con lectura vieja de 22.8 °C y viento de Levante
        $staleOutdoor = HardwareDevice::create([
            'hardware_type_id' => $type->id,
            'name' => 'Esp32 D1 WS',
            'location_type' => 'outdoor',
            'zone' => 'Chipiona1',
        ]);
        Temperature::create([
            'hardware_device_id' => $staleOutdoor->id,
            'value' => 22.8,
            'created_at' => now()->subDays(10),
        ]);
        Wind::create([
            'hardware_device_id' => $staleOutdoor->id,
            'speed' => 8.0,
            'average' => 8.0,
            'min' => 5.0,
            'max' => 10.0,
            'created_at' => now()->subDays(10),
        ]);
        WindDirection::create([
            'hardware_device_id' => $staleOutdoor->id,
            'direction' => 'E',
            'grades' => 90,
            'created_at' => now()->subDays(10),
        ]);

        // Estación interior reciente (23.1 °C) — nunca debe entrar en `weather.current_temp`
        $freshIndoor = HardwareDevice::create([
            'hardware_type_id' => $type->id,
            'name' => 'Salón',
            'location_type' => 'indoor',
            'zone' => 'Chipiona',
        ]);
        Temperature::create([
            'hardware_device_id' => $freshIndoor->id,
            'value' => 23.1,
            'created_at' => now()->subMinutes(5),
        ]);

        // Observación AEMET reciente (14.3 °C, Poniente 3 m/s = 10.8 km/h)
        $observation = AEMETStationObservation::create([
            'station_zone' => 'chipiona_eca',
            'station_id' => '5906X',
            'station_name' => 'CHIPIONA ECA',
            'observed_at' => now()->subMinutes(40),
            'temperature' => 14.3,
            'wind_speed' => 3.0,
            'wind_direction' => 270.0,
        ]);

        // Predicción horaria vigente (16.5 °C)
        AEMETPrediction::create([
            'city' => 'Chipiona',
            'province' => 'Cádiz',
            'sky_status' => 'Despejado',
            'sky_status_code' => '11',
            'temperature' => 16.5,
            'rain_prob' => 0,
            'sunrise' => '2026-12-21 08:27:00',
            'sunset' => '2026-12-21 18:09:00',
            'start_at' => '2026-12-21 11:00:00',
            'end_at' => '2026-12-21 12:00:00',
            'day_start_at' => '2026-12-21 00:00:00',
            'day_end_at' => '2026-12-21 23:59:59',
        ]);

        // Caso 1: ignora exterior vieja e interior fresca -> cae a observación AEMET reciente
        $res1 = $this->getJson($this->apiUrl('weather-station-official/cities/chipiona'), $this->readHeaders());
        $this->assertSuccessResponse($res1);
        $this->assertSame('AEMET OpenData (11016)', $res1->json('data.weather.source'));
        $this->assertSame(14.3, $res1->json('data.weather.current_temp'));
        $this->assertSame('Poniente (O)', $res1->json('data.weather.wind_direction'));
        $this->assertSame('Despejado con brisa atlántica de Poniente', $res1->json('data.weather.sky_state'));

        // Caso 2: si también caduca la observación AEMET (> 6h) -> `weather` cae a `hourly`, `observation` conserva el dato
        $observation->update(['observed_at' => now()->subHours(8)]);
        OfficialWeatherService::invalidateCache();

        $res2 = $this->getJson($this->apiUrl('weather-station-official/cities/chipiona'), $this->readHeaders());
        $this->assertSuccessResponse($res2);
        $this->assertSame(16.5, $res2->json('data.weather.current_temp'));
        $this->assertSame(14.3, $res2->json('data.observation.temp'));

        // Caso 3: estación exterior fresca en otra zona con 0.0 °C, calma 0.0 m/s y dirección "N/A"
        Temperature::create([
            'hardware_device_id' => $staleOutdoor->id,
            'value' => 0.0,
            'created_at' => now()->subMinutes(10),
        ]);
        Wind::create([
            'hardware_device_id' => $staleOutdoor->id,
            'speed' => 0.0,
            'average' => 0.0,
            'min' => 0.0,
            'max' => 0.0,
            'created_at' => now()->subMinutes(10),
        ]);
        WindDirection::create([
            'hardware_device_id' => $staleOutdoor->id,
            'direction' => 'N/A',
            'grades' => 0,
            'created_at' => now()->subMinutes(10),
        ]);
        OfficialWeatherService::invalidateCache();

        $res3 = $this->getJson($this->apiUrl('weather-station-official/cities/chipiona'), $this->readHeaders());
        $this->assertSuccessResponse($res3);
        $this->assertSame('Estación Meteorológica Chipiona + AEMET OpenData (11016)', $res3->json('data.weather.source'));
        $this->assertEquals(0.0, $res3->json('data.weather.current_temp'));
        $this->assertEquals(0.0, $res3->json('data.weather.wind_speed_kmh'));
        $this->assertNotSame('N/A (N/A)', $res3->json('data.weather.wind_direction'));
    }

    #[Test]
    public function daily_forecast_today_falls_back_to_hourly_and_observation_when_aemet_daily_fields_are_empty(): void
    {
        // Hoy con tramos vacíos (simulando fila antigua pre-fix con sky_status=null, wind_direction=null, wind_speed=0)
        AEMETDailyPrediction::create([
            'date' => '2026-12-21',
            'sky_status' => null,
            'sky_status_code' => null,
            'rain_prob' => null,
            'wind_direction' => null,
            'wind_speed' => 0.0,
            'temperature_min' => 11.0,
            'temperature_max' => 16.0,
            'elaborated_at' => '2026-12-21 16:45:11',
        ]);

        // Mañana también con null para comprobar que el fallback NO contamina días futuros
        AEMETDailyPrediction::create([
            'date' => '2026-12-22',
            'sky_status' => null,
            'sky_status_code' => null,
            'wind_direction' => null,
            'wind_speed' => null,
            'temperature_min' => 10.0,
            'temperature_max' => 17.0,
            'elaborated_at' => '2026-12-21 16:45:11',
        ]);

        AEMETPrediction::create([
            'city' => 'Chipiona',
            'province' => 'Cádiz',
            'sky_status' => 'Poco nuboso',
            'sky_status_code' => '12',
            'temperature' => 15.0,
            'rain_prob' => 20,
            'sunrise' => '2026-12-21 08:27:00',
            'sunset' => '2026-12-21 18:09:00',
            'start_at' => '2026-12-21 11:00:00',
            'end_at' => '2026-12-21 12:00:00',
            'day_start_at' => '2026-12-21 00:00:00',
            'day_end_at' => '2026-12-21 23:59:59',
        ]);

        AEMETStationObservation::create([
            'station_zone' => 'chipiona_eca',
            'station_id' => '5906X',
            'observed_at' => now()->subMinutes(30),
            'temperature' => 14.3,
            'wind_speed' => 4.0, // 14.4 km/h
            'wind_direction' => 270.0, // Poniente (O)
        ]);

        $response = $this->getJson($this->apiUrl('weather-station-official/cities/chipiona'), $this->readHeaders());

        $this->assertSuccessResponse($response);

        $today = $response->json('data.daily_forecast.0');
        $this->assertSame('2026-12-21', $today['date']);
        $this->assertSame('Poco nuboso', $today['sky_state']);
        $this->assertSame('12', $today['sky_state_code']);
        $this->assertSame(20, $today['rain_prob']);
        $this->assertSame('O', $today['wind_direction']);
        $this->assertSame('Poniente (O)', $today['wind_direction_label']);
        $this->assertEquals(14.4, $today['wind_speed_kmh']);

        $tomorrow = $response->json('data.daily_forecast.1');
        $this->assertSame('2026-12-22', $tomorrow['date']);
        $this->assertNull($tomorrow['sky_state']);
        $this->assertNull($tomorrow['wind_direction']);
        $this->assertNull($tomorrow['wind_speed_kmh']);
    }
}
