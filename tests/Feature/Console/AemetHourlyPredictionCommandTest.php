<?php

declare(strict_types=1);

namespace Tests\Feature\Console;

use App\Models\WeatherStation\AEMET\AEMETPrediction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class AemetHourlyPredictionCommandTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_normalizes_inappreciable_precipitation_ip_to_zero_without_dropping_the_hour(): void
    {
        config(['aemet.api_key' => 'test-key']);

        $dataUrl = 'https://opendata.aemet.es/opendata/sh/fake-hourly';
        $body = json_encode([[
            'elaborado' => '2026-12-21T08:00:00',
            'nombre' => 'Chipiona',
            'provincia' => 'Cádiz',
            'prediccion' => [
                'dia' => [[
                    'fecha' => '2026-12-21T00:00:00',
                    'orto' => '08:27',
                    'ocaso' => '18:09',
                    'estadoCielo' => [
                        ['value' => '14', 'periodo' => '12', 'descripcion' => 'Nuboso'],
                    ],
                    'precipitacion' => [
                        ['value' => 'Ip', 'periodo' => '12'],
                    ],
                    'probPrecipitacion' => [
                        ['value' => '45', 'periodo' => '1218'],
                    ],
                    'temperatura' => [
                        ['value' => '17', 'periodo' => '12'],
                    ],
                    'sensTermica' => [
                        ['value' => '16', 'periodo' => '12'],
                    ],
                    'humedadRelativa' => [
                        ['value' => '72', 'periodo' => '12'],
                    ],
                ]],
            ],
        ]]);

        Http::fake([
            'https://opendata.aemet.es/opendata/api/prediccion/especifica/municipio/horaria/11016' => Http::response(
                json_encode(['descripcion' => 'exito', 'estado' => 200, 'datos' => $dataUrl]),
                200,
                ['Content-Type' => 'application/json']
            ),
            $dataUrl => Http::response($body, 200, ['Content-Type' => 'application/json;charset=ISO-8859-15']),
        ]);

        $this->artisan('aemet:hourly-prediction')->assertExitCode(0);

        $row = AEMETPrediction::query()->where('start_at', '2026-12-21 12:00:00')->first();

        $this->assertNotNull($row);
        $this->assertEquals(0.0, (float) $row->rain);
        $this->assertSame(45, $row->rain_prob);
        $this->assertEquals(17.0, (float) $row->temperature);
        $this->assertSame('Nuboso', $row->sky_status);

        // El bloque de 6 horas `1218` cubre 12..17 (no debe derramarse a las 18:00)
        $this->assertNull(AEMETPrediction::query()->where('start_at', '2026-12-21 18:00:00')->first());
    }

    #[Test]
    public function it_normalizes_non_numeric_sentinels_like_dash_to_null_without_dropping_the_hour(): void
    {
        config(['aemet.api_key' => 'test-key']);

        $dataUrl = 'https://opendata.aemet.es/opendata/sh/fake-hourly-dash';
        $body = json_encode([[
            'elaborado' => '2026-12-21T08:00:00',
            'nombre' => 'Chipiona',
            'provincia' => 'Cádiz',
            'prediccion' => [
                'dia' => [[
                    'fecha' => '2026-12-21T00:00:00',
                    'orto' => '08:27',
                    'ocaso' => '18:09',
                    'estadoCielo' => [
                        ['value' => '12', 'periodo' => '14', 'descripcion' => 'Poco nuboso'],
                    ],
                    'precipitacion' => [
                        ['value' => '-', 'periodo' => '14'],
                    ],
                    'temperatura' => [
                        ['value' => '19', 'periodo' => '14'],
                    ],
                ]],
            ],
        ]]);

        Http::fake([
            'https://opendata.aemet.es/opendata/api/prediccion/especifica/municipio/horaria/11016' => Http::response(
                json_encode(['descripcion' => 'exito', 'estado' => 200, 'datos' => $dataUrl]),
                200,
                ['Content-Type' => 'application/json']
            ),
            $dataUrl => Http::response($body, 200, ['Content-Type' => 'application/json;charset=ISO-8859-15']),
        ]);

        $this->artisan('aemet:hourly-prediction')->assertExitCode(0);

        $row = AEMETPrediction::query()->where('start_at', '2026-12-21 14:00:00')->first();
        $this->assertNotNull($row);
        $this->assertNull($row->rain);
        $this->assertEquals(19.0, (float) $row->temperature);
    }

    #[Test]
    public function it_persists_all_24_consecutive_day_and_night_hours_without_dropping_numeric_sky_codes(): void
    {
        config(['aemet.api_key' => 'test-key']);

        $dataUrl = 'https://opendata.aemet.es/opendata/sh/fake-hourly-24h';
        $estadoCielo = [];
        $temperatura = [];
        $humedad = [];

        for ($hour = 0; $hour < 24; $hour++) {
            $period = str_pad((string) $hour, 2, '0', STR_PAD_LEFT);
            $isDaylight = $hour >= 9 && $hour <= 18;

            $estadoCielo[] = [
                'value' => $isDaylight ? '12' : '12n',
                'periodo' => $period,
                'descripcion' => 'Poco nuboso',
            ];
            $temperatura[] = [
                'value' => (string) (10 + ($hour % 8)),
                'periodo' => $period,
            ];
            $humedad[] = [
                'value' => '70',
                'periodo' => $period,
            ];
        }

        $body = json_encode([[
            'elaborado' => '2026-12-21T16:00:00',
            'nombre' => 'Chipiona',
            'provincia' => 'Cádiz',
            'prediccion' => [
                'dia' => [[
                    'fecha' => '2026-12-22T00:00:00',
                    'orto' => '08:28',
                    'ocaso' => '18:10',
                    'estadoCielo' => $estadoCielo,
                    'temperatura' => $temperatura,
                    'humedadRelativa' => $humedad,
                    'probPrecipitacion' => [
                        ['value' => '0', 'periodo' => '0006'],
                        ['value' => '10', 'periodo' => '0612'],
                        ['value' => '15', 'periodo' => '1218'],
                        ['value' => '5', 'periodo' => '1824'],
                    ],
                ]],
            ],
        ]]);

        Http::fake([
            'https://opendata.aemet.es/opendata/api/prediccion/especifica/municipio/horaria/11016' => Http::response(
                json_encode(['descripcion' => 'exito', 'estado' => 200, 'datos' => $dataUrl]),
                200,
                ['Content-Type' => 'application/json']
            ),
            $dataUrl => Http::response($body, 200, ['Content-Type' => 'application/json;charset=ISO-8859-15']),
        ]);

        $this->artisan('aemet:hourly-prediction')->assertExitCode(0);

        $rows = AEMETPrediction::query()
            ->whereDate('day_start_at', '2026-12-22')
            ->orderBy('start_at')
            ->get();

        $this->assertCount(24, $rows);
        $this->assertSame('12', $rows[9]->sky_status_code);
        $this->assertSame('12', $rows[18]->sky_status_code);
        $this->assertSame('12n', $rows[19]->sky_status_code);
    }
}
