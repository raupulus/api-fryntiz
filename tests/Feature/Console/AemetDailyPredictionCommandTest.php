<?php

declare(strict_types=1);

namespace Tests\Feature\Console;

use App\Models\WeatherStation\AEMET\AEMETDailyPrediction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Factory;
use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * `aemet:daily-prediction`.
 *
 * El fixture es real, capturado en directo el 2026-09-16 (ejecutado desde un
 * VPS: la máquina de desarrollo tenía la cuota de este endpoint agotada — ver
 * docs/future/archived/revisar-aemet.md). Recorta a tres de los siete días de la
 * respuesta real para cubrir los tres patrones de tramos que trae AEMET:
 *
 *  - 2026-09-16: 7 tramos (día más próximo), con `uvMax`.
 *  - 2026-09-19: 3 tramos, con `uvMax`.
 *  - 2026-09-22: sin `periodo` (un único elemento por campo), sin `uvMax`
 *    (verificado: AEMET no lo manda para los días más lejanos del rango).
 */
class AemetDailyPredictionCommandTest extends TestCase
{
    use RefreshDatabase;

    private const DAILY_BODY = <<<'JSON'
        [ {
          "origen" : {
            "productor" : "AEMET",
            "copyright" : "AEMET",
            "notaLegal" : "https://www.aemet.es/es/nota_legal"
          },
          "elaborado" : "2026-09-16T12:39:07",
          "nombre" : "Chipiona",
          "provincia" : "Cádiz",
          "prediccion" : {
            "dia" : [ {
              "probPrecipitacion" : [
                {"value": 0, "periodo": "00-24"},
                {"value": 0, "periodo": "00-12"},
                {"value": 0, "periodo": "12-24"},
                {"value": 0, "periodo": "00-06"},
                {"value": 0, "periodo": "06-12"},
                {"value": 0, "periodo": "12-18"},
                {"value": 0, "periodo": "18-24"}
              ],
              "cotaNieveProv" : [
                {"value": "", "periodo": "00-24"},
                {"value": "", "periodo": "00-12"},
                {"value": "", "periodo": "12-24"},
                {"value": "", "periodo": "00-06"},
                {"value": "", "periodo": "06-12"},
                {"value": "", "periodo": "12-18"},
                {"value": "", "periodo": "18-24"}
              ],
              "estadoCielo" : [
                {"value": "", "periodo": "00-24", "descripcion": ""},
                {"value": "", "periodo": "00-12", "descripcion": ""},
                {"value": "12", "periodo": "12-24", "descripcion": "Poco nuboso"},
                {"value": "", "periodo": "00-06", "descripcion": ""},
                {"value": "11", "periodo": "06-12", "descripcion": "Despejado"},
                {"value": "12", "periodo": "12-18", "descripcion": "Poco nuboso"},
                {"value": "12", "periodo": "18-24", "descripcion": "Poco nuboso"}
              ],
              "viento" : [
                {"direccion": "", "velocidad": 0, "periodo": "00-24"},
                {"direccion": "", "velocidad": 0, "periodo": "00-12"},
                {"direccion": "O", "velocidad": 25, "periodo": "12-24"},
                {"direccion": "NO", "velocidad": 20, "periodo": "00-06"},
                {"direccion": "O", "velocidad": 25, "periodo": "06-12"},
                {"direccion": "SO", "velocidad": 25, "periodo": "12-18"},
                {"direccion": "S", "velocidad": 15, "periodo": "18-24"}
              ],
              "rachaMax" : [
                {"value": "", "periodo": "00-24"},
                {"value": "", "periodo": "00-12"},
                {"value": "40", "periodo": "12-24"},
                {"value": "", "periodo": "00-06"},
                {"value": "40", "periodo": "06-12"},
                {"value": "35", "periodo": "12-18"},
                {"value": "", "periodo": "18-24"}
              ],
              "temperatura" : {"maxima": 27, "minima": 20, "dato": []},
              "sensTermica" : {"maxima": 27, "minima": 20, "dato": []},
              "humedadRelativa" : {"maxima": 90, "minima": 65, "dato": []},
              "uvMax" : 6,
              "fecha" : "2026-09-16T00:00:00"
            }, {
              "probPrecipitacion" : [
                {"value": 10, "periodo": "00-24"},
                {"value": 0, "periodo": "00-12"},
                {"value": 10, "periodo": "12-24"}
              ],
              "cotaNieveProv" : [
                {"value": "", "periodo": "00-24"},
                {"value": "", "periodo": "00-12"},
                {"value": "", "periodo": "12-24"}
              ],
              "estadoCielo" : [
                {"value": "13", "periodo": "00-24", "descripcion": "Intervalos nubosos"},
                {"value": "12", "periodo": "00-12", "descripcion": "Poco nuboso"},
                {"value": "13", "periodo": "12-24", "descripcion": "Intervalos nubosos"}
              ],
              "viento" : [
                {"direccion": "E", "velocidad": 20, "periodo": "00-24"},
                {"direccion": "E", "velocidad": 20, "periodo": "00-12"},
                {"direccion": "SE", "velocidad": 20, "periodo": "12-24"}
              ],
              "rachaMax" : [
                {"value": "", "periodo": "00-24"},
                {"value": "", "periodo": "00-12"},
                {"value": "", "periodo": "12-24"}
              ],
              "temperatura" : {"maxima": 31, "minima": 20, "dato": []},
              "sensTermica" : {"maxima": 31, "minima": 20, "dato": []},
              "humedadRelativa" : {"maxima": 90, "minima": 40, "dato": []},
              "uvMax" : 6,
              "fecha" : "2026-09-19T00:00:00"
            }, {
              "probPrecipitacion" : [{"value": 0}],
              "cotaNieveProv" : [{"value": ""}],
              "estadoCielo" : [{"value": "11", "descripcion": "Despejado"}],
              "viento" : [{"direccion": "C", "velocidad": 0}],
              "rachaMax" : [{"value": ""}],
              "temperatura" : {"maxima": 29, "minima": 20, "dato": []},
              "sensTermica" : {"maxima": 29, "minima": 20, "dato": []},
              "humedadRelativa" : {"maxima": 75, "minima": 35, "dato": []},
              "fecha" : "2026-09-22T00:00:00"
            } ]
          },
          "id" : 11016,
          "version" : 1.0
        } ]
        JSON;

    private function fakeDailyPrediction(string $body): void
    {
        $dataUrl = 'https://opendata.aemet.es/opendata/sh/fake-daily';

        Http::fake([
            'https://opendata.aemet.es/opendata/api/prediccion/especifica/municipio/diaria/11016' => Http::response(
                json_encode(['descripcion' => 'exito', 'estado' => 200, 'datos' => $dataUrl]),
                200,
                ['Content-Type' => 'application/json']
            ),
            $dataUrl => Http::response($body, 200, ['Content-Type' => 'application/json;charset=ISO-8859-15']),
        ]);
    }

    #[Test]
    public function it_saves_one_row_per_day_with_the_whole_day_tramo(): void
    {
        $this->fakeDailyPrediction(self::DAILY_BODY);

        $this->artisan('aemet:daily-prediction')->assertExitCode(0);

        $this->assertSame(3, AEMETDailyPrediction::count());

        // Día con 7 tramos: cuando el tramo "00-24" viene vacío en cielo, viento
        // o racha (habitual tras el mediodía), se hace fallback al tramo restante
        // con dato (`12-24`) en lugar de perder la predicción del día actual.
        $day1 = AEMETDailyPrediction::where('date', '2026-09-16')->first();
        $this->assertNotNull($day1);
        $this->assertSame(0, $day1->rain_prob);
        $this->assertSame('Poco nuboso', $day1->sky_status);
        $this->assertSame('12', $day1->sky_status_code);
        $this->assertSame('O', $day1->wind_direction);
        $this->assertSame(25.0, $day1->wind_speed);
        $this->assertSame(40.0, $day1->wind_gust);
        $this->assertSame(27.0, $day1->temperature_max);
        $this->assertSame(20.0, $day1->temperature_min);
        $this->assertSame(6, $day1->uv_max);
    }

    #[Test]
    public function a_day_with_three_tramos_also_resolves_to_the_whole_day_value(): void
    {
        $this->fakeDailyPrediction(self::DAILY_BODY);

        $this->artisan('aemet:daily-prediction');

        $day4 = AEMETDailyPrediction::where('date', '2026-09-19')->first();
        $this->assertNotNull($day4);
        $this->assertSame(10, $day4->rain_prob);
        $this->assertSame('Intervalos nubosos', $day4->sky_status);
        $this->assertSame('E', $day4->wind_direction);
        $this->assertSame(20.0, $day4->wind_speed);
        $this->assertNull($day4->wind_gust);
    }

    /**
     * Día sin `periodo` (un único elemento) y sin `uvMax` — verificado que
     * AEMET no lo manda para los días más lejanos del rango.
     */
    #[Test]
    public function a_day_without_periodo_or_uv_max_is_handled(): void
    {
        $this->fakeDailyPrediction(self::DAILY_BODY);

        $this->artisan('aemet:daily-prediction');

        $day7 = AEMETDailyPrediction::where('date', '2026-09-22')->first();
        $this->assertNotNull($day7);
        $this->assertSame(0, $day7->rain_prob);
        $this->assertSame('Despejado', $day7->sky_status);
        $this->assertSame('C', $day7->wind_direction);
        $this->assertNull($day7->uv_max);
    }

    #[Test]
    public function running_it_twice_updates_instead_of_duplicating(): void
    {
        $this->fakeDailyPrediction(self::DAILY_BODY);

        $this->artisan('aemet:daily-prediction')->assertExitCode(0);
        $this->artisan('aemet:daily-prediction')->assertExitCode(0);

        $this->assertSame(3, AEMETDailyPrediction::count());
    }

    #[Test]
    public function evening_fallback_prefers_18_24_over_past_tramos_and_preserves_previous_values_when_night_bulletin_is_empty(): void
    {
        $eveningBody = json_encode([[
            'elaborado' => '2026-12-21T16:45:11',
            'nombre' => 'Chipiona',
            'provincia' => 'Cádiz',
            'prediccion' => [
                'dia' => [[
                    'probPrecipitacion' => [
                        ['value' => 15, 'periodo' => '00-24'],
                    ],
                    'cotaNieveProv' => [['value' => '', 'periodo' => '00-24']],
                    'estadoCielo' => [
                        ['value' => '', 'periodo' => '00-24', 'descripcion' => ''],
                        ['value' => '11', 'periodo' => '00-12', 'descripcion' => 'Despejado'],
                        ['value' => '', 'periodo' => '12-24', 'descripcion' => ''],
                        ['value' => '13', 'periodo' => '12-18', 'descripcion' => 'Intervalos nubosos'],
                        ['value' => '14', 'periodo' => '18-24', 'descripcion' => 'Nuboso'],
                    ],
                    'viento' => [
                        ['direccion' => '', 'velocidad' => 0, 'periodo' => '00-24'],
                        ['direccion' => 'E', 'velocidad' => 10, 'periodo' => '00-12'],
                        ['direccion' => '', 'velocidad' => 0, 'periodo' => '12-24'],
                        ['direccion' => 'SE', 'velocidad' => 15, 'periodo' => '12-18'],
                        ['direccion' => 'O', 'velocidad' => 20, 'periodo' => '18-24'],
                    ],
                    'rachaMax' => [['value' => '', 'periodo' => '00-24']],
                    'temperatura' => ['maxima' => 16, 'minima' => 11],
                    'sensTermica' => ['maxima' => 16, 'minima' => 11],
                    'humedadRelativa' => ['maxima' => 85, 'minima' => 60],
                    'uvMax' => 2,
                    'fecha' => '2026-12-21T00:00:00',
                ]],
            ],
        ]]);

        $this->fakeDailyPrediction((string) $eveningBody);
        $this->artisan('aemet:daily-prediction')->assertExitCode(0);

        $day = AEMETDailyPrediction::whereDate('date', '2026-12-21')->first();
        $this->assertNotNull($day);
        $this->assertSame('Nuboso', $day->sky_status);
        $this->assertSame('14', $day->sky_status_code);
        $this->assertSame('O', $day->wind_direction);
        $this->assertSame(20.0, $day->wind_speed);

        // Ahora llega un boletín nocturno con todos los tramos de cielo y viento vacíos:
        // no debe sobrescribir con null ni con wind_speed=0 los valores válidos previos.
        $emptyNightBody = json_encode([[
            'elaborado' => '2026-12-21T22:10:00',
            'nombre' => 'Chipiona',
            'provincia' => 'Cádiz',
            'prediccion' => [
                'dia' => [[
                    'probPrecipitacion' => [['value' => '', 'periodo' => '00-24']],
                    'cotaNieveProv' => [['value' => '', 'periodo' => '00-24']],
                    'estadoCielo' => [['value' => '', 'periodo' => '00-24', 'descripcion' => '']],
                    'viento' => [['direccion' => '', 'velocidad' => 0, 'periodo' => '00-24']],
                    'rachaMax' => [['value' => '', 'periodo' => '00-24']],
                    'temperatura' => ['maxima' => 16, 'minima' => 11],
                    'sensTermica' => ['maxima' => 16, 'minima' => 11],
                    'humedadRelativa' => ['maxima' => 85, 'minima' => 60],
                    'fecha' => '2026-12-21T00:00:00',
                ]],
            ],
        ]]);

        Http::swap(new Factory);
        $this->fakeDailyPrediction((string) $emptyNightBody);
        $this->artisan('aemet:daily-prediction')->assertExitCode(0);

        $day->refresh();
        $this->assertSame('Nuboso', $day->sky_status);
        $this->assertSame('14', $day->sky_status_code);
        $this->assertSame('O', $day->wind_direction);
        $this->assertSame(20.0, $day->wind_speed);
        $this->assertSame(15, $day->rain_prob);

        // Y en un día nuevo donde todos los tramos de viento vengan vacíos, `wind_speed` queda null (no 0.0)
        $emptyNewDayBody = json_encode([[
            'elaborado' => '2026-12-22T22:10:00',
            'nombre' => 'Chipiona',
            'provincia' => 'Cádiz',
            'prediccion' => [
                'dia' => [[
                    'probPrecipitacion' => [['value' => '', 'periodo' => '00-24']],
                    'cotaNieveProv' => [['value' => '', 'periodo' => '00-24']],
                    'estadoCielo' => [['value' => '', 'periodo' => '00-24', 'descripcion' => '']],
                    'viento' => [['direccion' => '', 'velocidad' => 0, 'periodo' => '00-24']],
                    'rachaMax' => [['value' => '', 'periodo' => '00-24']],
                    'temperatura' => ['maxima' => 17, 'minima' => 10],
                    'sensTermica' => ['maxima' => 17, 'minima' => 10],
                    'humedadRelativa' => ['maxima' => 80, 'minima' => 55],
                    'fecha' => '2026-12-22T00:00:00',
                ]],
            ],
        ]]);

        Http::swap(new Factory);
        $this->fakeDailyPrediction((string) $emptyNewDayBody);
        $this->artisan('aemet:daily-prediction')->assertExitCode(0);

        $emptyDay = AEMETDailyPrediction::whereDate('date', '2026-12-22')->first();
        $this->assertNotNull($emptyDay);
        $this->assertNull($emptyDay->wind_direction);
        $this->assertNull($emptyDay->wind_speed);
    }
}
