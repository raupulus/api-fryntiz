<?php

declare(strict_types=1);

namespace Tests\Feature\Api\V2;

use App\Enums\AemetNarrativeHorizonEnum;
use App\Models\Ign\IgnEarthquake;
use App\Models\WeatherStation\AEMET\AEMETProvincePrediction;
use App\Support\Auth\TokenAbilities;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use PHPUnit\Framework\Attributes\Test;
use Tests\Feature\Api\ApiTestCase;

class IgnEarthquakesTest extends ApiTestCase
{
    protected string $apiPrefix = 'api/v2';

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow(Carbon::create(2026, 12, 24, 12, 0, 0, 'UTC'));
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
    public function earthquakes_endpoints_require_authentication_and_weatherstation_read_ability(): void
    {
        $this->assertErrorResponse(
            $this->getJson($this->apiUrl('weather-station-official/earthquakes'), $this->guestHeaders()),
            401
        );

        $wrongAbility = $this->moduleHeaders($this->createAuthenticatedUser(), TokenAbilities::HARDWARE_READ);

        $this->assertErrorResponse(
            $this->getJson($this->apiUrl('weather-station-official/earthquakes'), $wrongAbility),
            403
        );

        $this->assertErrorResponse(
            $this->getJson($this->apiUrl('weather-station-official/provinces/cadiz/earthquakes'), $wrongAbility),
            403
        );
    }

    #[Test]
    public function earthquakes_index_filters_by_alert_level_magnitude_province_and_sorts(): void
    {
        IgnEarthquake::factory()->granada(4.6)->create([
            'event_id' => 'es2026yzzyw',
            'occurred_at' => Carbon::now('UTC')->subHours(5),
        ]);
        IgnEarthquake::factory()->gulfOfCadiz(3.6)->create([
            'event_id' => 'es2026yqbbc',
            'occurred_at' => Carbon::now('UTC')->subHours(2),
        ]);
        IgnEarthquake::factory()->gulfOfCadiz(1.9)->create([
            'event_id' => 'es2026low01',
            'occurred_at' => Carbon::now('UTC')->subHour(),
            'is_felt' => false,
            'max_intensity' => null,
        ]);

        // Filtro por min_alert_level=medium y ordenado por magnitud desc
        $response = $this->getJson(
            $this->apiUrl('weather-station-official/earthquakes?min_alert_level=medium&sort=-magnitude'),
            $this->readHeaders()
        );

        $this->assertSuccessResponse($response);
        $this->assertSame(2, $response->json('meta.total'));
        $this->assertSame('es2026yzzyw', $response->json('data.0.event_id'));
        $this->assertSame('high', $response->json('data.0.alert_level'));
        $this->assertSame('es2026yqbbc', $response->json('data.1.event_id'));
        $this->assertSame('medium', $response->json('data.1.alert_level'));
        // Ningún elemento del listado (ni el índice 0 ni los siguientes) debe inflar el JSON con attribution.
        $this->assertArrayNotHasKey('attribution', $response->json('data.0'));
        $this->assertArrayNotHasKey('attribution', $response->json('data.1'));

        // Filtro por alert_level múltiple separado por comas
        $levelsRes = $this->getJson(
            $this->apiUrl('weather-station-official/earthquakes?alert_level=low,high'),
            $this->readHeaders()
        );
        $this->assertSuccessResponse($levelsRes);
        $this->assertSame(2, $levelsRes->json('meta.total'));

        // Filtro por provincia + offshore=false
        $onshoreRes = $this->getJson(
            $this->apiUrl('weather-station-official/earthquakes?province=granada&offshore=false'),
            $this->readHeaders()
        );
        $this->assertSuccessResponse($onshoreRes);
        $this->assertSame(1, $onshoreRes->json('meta.total'));
        $this->assertSame('es2026yzzyw', $onshoreRes->json('data.0.event_id'));
        $this->assertNotNull($onshoreRes->json('data.0.distance_km'));
    }

    #[Test]
    public function earthquakes_by_province_endpoint_filters_and_computes_distance(): void
    {
        IgnEarthquake::factory()->granada(4.6)->create(['event_id' => 'es2026gr001']);
        IgnEarthquake::factory()->gulfOfCadiz(3.1)->create([
            'event_id' => 'es2026ca001',
            'lat' => 36.6812,
            'lon' => -6.8901,
        ]);

        $cadizRes = $this->getJson(
            $this->apiUrl('weather-station-official/provinces/Cádiz/earthquakes'),
            $this->readHeaders()
        );

        $this->assertSuccessResponse($cadizRes);
        $this->assertSame(1, $cadizRes->json('meta.total'));
        $this->assertSame('es2026ca001', $cadizRes->json('data.0.event_id'));
        $this->assertSame(['11', '21'], $cadizRes->json('data.0.affected_province_codes'));
        $this->assertSame(['Cádiz', 'Huelva'], $cadizRes->json('data.0.affected_provinces'));
        $this->assertNotNull($cadizRes->json('data.0.distance_km'));
        $this->assertLessThan(60.0, $cadizRes->json('data.0.distance_km'));

        // Provincia fuera del catálogo configurado (Andalucía) -> 404
        $madridRes = $this->getJson(
            $this->apiUrl('weather-station-official/provinces/madrid/earthquakes'),
            $this->readHeaders()
        );
        $this->assertErrorResponse($madridRes, 404);
    }

    #[Test]
    public function earthquake_detail_endpoint_returns_event_with_ign_attribution(): void
    {
        IgnEarthquake::factory()->granada(4.6)->create(['event_id' => 'es2026yzzyw']);

        $response = $this->getJson(
            $this->apiUrl('weather-station-official/earthquakes/es2026yzzyw'),
            $this->readHeaders()
        );

        $this->assertSuccessResponse($response);
        $this->assertSame('es2026yzzyw', $response->json('data.event_id'));
        $this->assertSame('high', $response->json('data.alert_level'));
        $this->assertSame('CC BY 4.0', $response->json('data.attribution.license'));

        $missing = $this->getJson(
            $this->apiUrl('weather-station-official/earthquakes/es2026nope9'),
            $this->readHeaders()
        );
        $this->assertErrorResponse($missing, 404);
    }

    #[Test]
    public function earthquakes_index_validates_query_parameters_in_spanish(): void
    {
        $response = $this->getJson(
            $this->apiUrl('weather-station-official/earthquakes?alert_level=critical&lat=36.7'),
            $this->readHeaders()
        );

        $this->assertErrorResponse($response, 422);
        $this->assertArrayHasKey('alert_level.0', $response->json('errors'));
        $this->assertArrayHasKey('lon', $response->json('errors'));
        $this->assertArrayHasKey('radius_km', $response->json('errors'));
    }

    #[Test]
    public function official_province_endpoint_now_supports_all_andalusian_provinces_with_narrative_and_earthquakes(): void
    {
        AEMETProvincePrediction::create([
            'province_code' => '18',
            'province_slug' => 'granada',
            'province_name' => 'Granada',
            'horizon' => AemetNarrativeHorizonEnum::Today,
            'valid_label' => 'PREDICCIÓN VÁLIDA PARA EL JUEVES 24 DE DICIEMBRE DE 2026',
            'elaborated_at' => Carbon::now('UTC')->subHours(2),
            'fetched_at' => Carbon::now('UTC')->subHour(),
            'text' => 'Cielos poco nubosos en la provincia de Granada.',
        ]);

        IgnEarthquake::factory()->granada(4.6)->create([
            'event_id' => 'es2026yzzyw',
            'occurred_at' => Carbon::now('UTC')->subDays(2),
        ]);
        IgnEarthquake::factory()->gulfOfCadiz(3.6)->create([
            'event_id' => 'es2026yqbbc',
            'occurred_at' => Carbon::now('UTC')->subDay(),
        ]);

        // Granada: narrativa + terremotos, resto de bloques no disponibles a null / []
        $granadaRes = $this->getJson(
            $this->apiUrl('weather-station-official/provinces/granada'),
            $this->readHeaders()
        );

        $this->assertSuccessResponse($granadaRes);
        $data = $granadaRes->json('data');
        $this->assertSame('Granada', $data['province']);
        $this->assertSame('18', $data['province_code']);
        $this->assertNull($data['weather']);
        $this->assertNull($data['observation']);
        $this->assertNull($data['maritime']);
        $this->assertNull($data['tides']);
        $this->assertSame([], $data['warnings']);
        $this->assertSame([], $data['daily_forecast']);
        $this->assertSame([], $data['hourly_forecast']);
        $this->assertSame('Cielos poco nubosos en la provincia de Granada.', $data['narrative']['today']['text']);
        $this->assertSame(1, $data['earthquakes']['total']);
        $this->assertSame('high', $data['earthquakes']['highest_alert_level']);
        $this->assertSame(4.6, $data['earthquakes']['max_magnitude']);
        $this->assertSame('es2026yzzyw', $data['earthquakes']['latest']['event_id']);
        $this->assertSame('CC BY 4.0', $data['attribution']['ign']['license']);
        $this->assertNull($data['attribution']['tides']);

        // ?sections=earthquakes funciona también para Granada y para Chipiona
        $filtered = $this->getJson(
            $this->apiUrl('weather-station-official/provinces/granada?sections=earthquakes'),
            $this->readHeaders()
        );
        $this->assertSuccessResponse($filtered);
        $this->assertArrayHasKey('earthquakes', $filtered->json('data'));
        $this->assertArrayNotHasKey('narrative', $filtered->json('data'));

        // Cádiz mantiene todos sus bloques + earthquakes del Golfo de Cádiz
        $cadizRes = $this->getJson(
            $this->apiUrl('weather-station-official/provinces/cadiz'),
            $this->readHeaders()
        );
        $this->assertSuccessResponse($cadizRes);
        $this->assertNotNull($cadizRes->json('data.weather'));
        $this->assertNotNull($cadizRes->json('data.tides'));
        $this->assertSame(1, $cadizRes->json('data.earthquakes.total'));
        $this->assertSame('medium', $cadizRes->json('data.earthquakes.highest_alert_level'));
        $this->assertSame('es2026yqbbc', $cadizRes->json('data.earthquakes.latest.event_id'));

        // Provincia fuera de Andalucía sigue respondiendo 404
        $madridRes = $this->getJson(
            $this->apiUrl('weather-station-official/provinces/madrid'),
            $this->readHeaders()
        );
        $this->assertErrorResponse($madridRes, 404);
    }
}
