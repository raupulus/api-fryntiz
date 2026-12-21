<?php

declare(strict_types=1);

namespace Tests\Feature\Console;

use App\Enums\AemetNarrativeHorizonEnum;
use App\Models\WeatherStation\AEMET\AEMETProvincePrediction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class AemetProvincePredictionsCommandTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Genera un cuerpo de texto plano codificado en ISO-8859-15 (tal como lo
     * entrega realmente AEMET OpenData) para comprobar que los acentos sobreviven.
     */
    private function isoBody(string $provinceName, string $validLabel, string $summary): string
    {
        $utf8 = "AGENCIA ESTATAL DE METEOROLOGÍA\r\n"
            ."PREDICCIÓN PARA LA PROVINCIA DE {$provinceName}\r\n"
            ."DÍA 21 DE DICIEMBRE DE 2026 A LAS 08:30 HORA OFICIAL\r\n"
            ."{$validLabel}\r\n\r\n"
            .$summary;

        return mb_convert_encoding($utf8, 'ISO-8859-15', 'UTF-8');
    }

    /**
     * Registra respuestas simuladas para las 8 provincias andaluzas (hoy) y Cádiz (mañana).
     *
     * @param  list<string>  $failingEndpoints  Subcadenas de endpoint que devolverán estado 404.
     */
    private function fakeAndalusiaProvinces(array $failingEndpoints = []): void
    {
        $fakes = [];

        /** @var array<string, array{slug: string, name: string, horizons: list<string>}> $provinces */
        $provinces = config('aemet.province_narratives');

        foreach ($provinces as $code => $meta) {
            foreach ($meta['horizons'] as $horizonValue) {
                $horizon = AemetNarrativeHorizonEnum::from($horizonValue);
                $segment = $horizon->aemetPathSegment();
                $apiUrl = "https://opendata.aemet.es/opendata/api/prediccion/provincia/{$segment}/{$code}";
                $dataUrl = "https://opendata.aemet.es/opendata/sh/fake-{$segment}-{$code}";

                $shouldFail = false;
                foreach ($failingEndpoints as $needle) {
                    if (str_contains($apiUrl, $needle)) {
                        $shouldFail = true;
                        break;
                    }
                }

                if ($shouldFail) {
                    $fakes[$apiUrl] = Http::response(
                        json_encode(['descripcion' => 'No hay datos', 'estado' => 404]),
                        200,
                        ['Content-Type' => 'application/json']
                    );

                    continue;
                }

                $validLabel = $horizon === AemetNarrativeHorizonEnum::Today
                    ? 'PREDICCIÓN VÁLIDA PARA EL LUNES 21'
                    : 'PREDICCIÓN VÁLIDA PARA EL MARTES 22';

                $fakes[$apiUrl] = Http::response(
                    json_encode(['descripcion' => 'exito', 'estado' => 200, 'datos' => $dataUrl]),
                    200,
                    ['Content-Type' => 'application/json']
                );

                $fakes[$dataUrl] = Http::response(
                    $this->isoBody(
                        mb_strtoupper($meta['name']),
                        $validLabel,
                        "Predicción oficial para {$meta['name']} con lluvias débiles y vientos húmedos."
                    ),
                    200,
                    ['Content-Type' => 'text/plain;charset=ISO-8859-15']
                );
            }
        }

        Http::fake($fakes);
    }

    #[Test]
    public function it_syncs_all_eight_andalusian_provinces_today_and_cadiz_tomorrow_preserving_utf8_accents(): void
    {
        config(['aemet.api_key' => 'test-key']);
        $this->fakeAndalusiaProvinces();

        $this->artisan('aemet:province-predictions', ['--no-delay' => true])
            ->assertExitCode(0);

        $this->assertSame(9, AEMETProvincePrediction::count());

        $cadizToday = AEMETProvincePrediction::forProvinceCode('11')
            ->forHorizon(AemetNarrativeHorizonEnum::Today)
            ->first();
        $cadizTomorrow = AEMETProvincePrediction::forProvinceCode('11')
            ->forHorizon(AemetNarrativeHorizonEnum::Tomorrow)
            ->first();
        $malagaToday = AEMETProvincePrediction::forProvinceSlug('malaga')
            ->forHorizon(AemetNarrativeHorizonEnum::Today)
            ->first();

        $this->assertNotNull($cadizToday);
        $this->assertSame('Cádiz', $cadizToday->province_name);
        $this->assertSame('PREDICCIÓN VÁLIDA PARA EL LUNES 21', $cadizToday->valid_label);
        $this->assertStringContainsString('AGENCIA ESTATAL DE METEOROLOGÍA', $cadizToday->text);
        $this->assertStringContainsString('Cádiz', $cadizToday->text);
        $this->assertSame('2026-12-21T07:30:00+00:00', $cadizToday->elaborated_at?->copy()->utc()->toIso8601String());

        $this->assertNotNull($cadizTomorrow);
        $this->assertSame('PREDICCIÓN VÁLIDA PARA EL MARTES 22', $cadizTomorrow->valid_label);

        $this->assertNotNull($malagaToday);
        $this->assertStringContainsString('Málaga', $malagaToday->text);
        $this->assertNull(
            AEMETProvincePrediction::forProvinceSlug('malaga')
                ->forHorizon(AemetNarrativeHorizonEnum::Tomorrow)
                ->first()
        );
    }

    #[Test]
    public function running_the_command_twice_updates_instead_of_duplicating(): void
    {
        config(['aemet.api_key' => 'test-key']);
        $this->fakeAndalusiaProvinces();

        $this->artisan('aemet:province-predictions', ['--no-delay' => true])->assertExitCode(0);
        $this->artisan('aemet:province-predictions', ['--no-delay' => true])->assertExitCode(0);

        $this->assertSame(9, AEMETProvincePrediction::count());
    }

    #[Test]
    public function one_province_failing_does_not_block_the_remaining_provinces(): void
    {
        config(['aemet.api_key' => 'test-key']);
        $this->fakeAndalusiaProvinces(['/hoy/29']);

        $this->artisan('aemet:province-predictions', ['--no-delay' => true])->assertExitCode(0);

        $this->assertSame(8, AEMETProvincePrediction::count());
        $this->assertDatabaseMissing('meteorology_aemet_province_predictions', [
            'province_code' => '29',
            'horizon' => 'today',
        ]);
        $this->assertDatabaseHas('meteorology_aemet_province_predictions', [
            'province_code' => '11',
            'horizon' => 'tomorrow',
        ]);
    }
}
