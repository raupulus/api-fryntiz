<?php

declare(strict_types=1);

namespace Tests\Feature\Console;

use App\Models\WeatherStation\AEMET\AEMETAdverseEvents;
use App\Support\Auth\TokenAbilities;
use Illuminate\Http\Client\Factory;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\Attributes\Test;
use Tests\Feature\Api\ApiTestCase;

class AemetAdverseEventsCommandTest extends ApiTestCase
{
    protected string $apiPrefix = 'api/v2';

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow(Carbon::create(2026, 12, 23, 12, 0, 0, 'UTC'));
        config()->set('aemet.api_key', 'test-key');
        config()->set('aemet.warnings.zones', ['611101', '611102', '611103', '611103C', '611104', '611104C']);
        config()->set('aemet.warnings.discard_severity', ['Minor']);
        config()->set('aemet.warnings.valid_statuses', ['Actual']);
        config()->set('aemet.warnings.language', 'es-ES');
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function xmlFixture(
        string $identifier,
        string $zone,
        string $areaName,
        string $onset,
        string $expires,
        string $sent,
        string $severity = 'Moderate',
        string $level = 'amarillo',
    ): string {
        return <<<XML
        <?xml version="1.0" encoding="UTF-8"?>
        <alert xmlns="urn:oasis:names:tc:emergency:cap:1.2">
          <identifier>{$identifier}</identifier>
          <sender>http://www.aemet.es</sender>
          <sent>{$sent}</sent>
          <status>Actual</status>
          <msgType>Update</msgType>
          <scope>Public</scope>
          <info>
            <language>es-ES</language>
            <category>Met</category>
            <event>Aviso de lluvias de nivel {$level}</event>
            <responseType>Monitor</responseType>
            <urgency>Expected</urgency>
            <severity>{$severity}</severity>
            <certainty>Likely</certainty>
            <eventCode>
              <valueName>AEMET-Meteoalerta fenomeno</valueName>
              <value>PR;Lluvias</value>
            </eventCode>
            <effective>{$sent}</effective>
            <onset>{$onset}</onset>
            <expires>{$expires}</expires>
            <headline>Aviso de lluvias de nivel {$level}. {$areaName}</headline>
            <description>Precipitación acumulada en una hora: 15 mm.</description>
            <instruction>Esté atento.</instruction>
            <parameter>
              <valueName>AEMET-Meteoalerta nivel</valueName>
              <value>{$level}</value>
            </parameter>
            <parameter>
              <valueName>AEMET-Meteoalerta probabilidad</valueName>
              <value>40%-70%</value>
            </parameter>
            <area>
              <areaDesc>{$areaName}</areaDesc>
              <polygon>36.7,-6.4 36.6,-6.3 36.7,-6.4</polygon>
              <geocode>
                <valueName>AEMET-Meteoalerta zona</valueName>
                <value>{$zone}</value>
              </geocode>
            </area>
          </info>
        </alert>
        XML;
    }

    /**
     * @param  array<string, string>  $files
     */
    private function tarFixture(array $files): string
    {
        $tar = '';

        foreach ($files as $name => $content) {
            $header = str_pad($name, 100, "\0");
            $header .= str_pad('0000644', 8, "\0");
            $header .= str_pad('0000000', 8, "\0");
            $header .= str_pad('0000000', 8, "\0");
            $header .= str_pad(decoct(strlen($content)), 11, '0', STR_PAD_LEFT)."\0";
            $header .= str_pad(decoct(time()), 11, '0', STR_PAD_LEFT)."\0";
            $header .= str_repeat(' ', 8);
            $header .= '0';
            $header .= str_repeat("\0", 100);
            $header .= "ustar\0";
            $header .= '00';
            $header .= str_repeat("\0", 32 + 32 + 8 + 8 + 155);
            $header = str_pad($header, 512, "\0");

            $checksum = 0;
            for ($i = 0; $i < 512; $i++) {
                $checksum += ord($header[$i]);
            }
            $header = substr_replace(
                $header,
                str_pad(decoct($checksum), 6, '0', STR_PAD_LEFT)."\0 ",
                148,
                8
            );

            $tar .= $header;
            $tar .= str_pad($content, (int) (ceil(strlen($content) / 512) * 512), "\0");
        }

        return $tar.str_repeat("\0", 1024);
    }

    private function fakeCapPackage(string $binaryPayload, string $dataUrl = 'https://opendata.aemet.es/opendata/sh/fake-cap'): void
    {
        Http::swap(new Factory);

        Http::fake([
            'https://opendata.aemet.es/opendata/api/avisos_cap/ultimoelaborado/area/61' => Http::response(
                json_encode(['descripcion' => 'exito', 'estado' => 200, 'datos' => $dataUrl]),
                200,
                ['Content-Type' => 'application/json']
            ),
            $dataUrl => Http::response($binaryPayload, 200, ['Content-Type' => 'application/x-gtar;charset=ISO-8859-15']),
        ]);
    }

    #[Test]
    public function it_supersedes_warnings_replaced_by_a_newer_tar_snapshot_without_losing_history(): void
    {
        // Paquete del día 22/12 con 2 avisos válidos hasta 23/12 22:59Z
        $tarDay22 = $this->tarFixture([
            'old-litoral.xml' => $this->xmlFixture(
                identifier: '2.49.0.0.724.0.ES.20261222050000.611103',
                zone: '611103',
                areaName: 'Litoral gaditano',
                onset: '2026-12-23T06:00:00+01:00',
                expires: '2026-12-23T23:59:59+01:00',
                sent: '2026-12-22T05:00:00+00:00',
            ),
            'old-estrecho.xml' => $this->xmlFixture(
                identifier: '2.49.0.0.724.0.ES.20261222050000.611104',
                zone: '611104',
                areaName: 'Estrecho',
                onset: '2026-12-23T06:00:00+01:00',
                expires: '2026-12-23T23:59:59+01:00',
                sent: '2026-12-22T05:00:00+00:00',
            ),
        ]);

        $this->fakeCapPackage($tarDay22, 'https://opendata.aemet.es/opendata/sh/cap-22');
        $this->artisan('aemet:adverse-events')->assertExitCode(0);
        $this->assertSame(2, AEMETAdverseEvents::query()->current()->count());

        // Paquete actualizado del día 23/12: AEMET sustituye ambos avisos con nuevos identifiers
        $tarDay23 = $this->tarFixture([
            'new-litoral.xml' => $this->xmlFixture(
                identifier: '2.49.0.0.724.0.ES.20261223030000.611103',
                zone: '611103',
                areaName: 'Litoral gaditano',
                onset: '2026-12-23T04:00:00+01:00',
                expires: '2026-12-23T23:59:59+01:00',
                sent: '2026-12-23T03:00:00+00:00',
            ),
            'new-estrecho.xml' => $this->xmlFixture(
                identifier: '2.49.0.0.724.0.ES.20261223030000.611104',
                zone: '611104',
                areaName: 'Estrecho',
                onset: '2026-12-23T04:00:00+01:00',
                expires: '2026-12-23T23:59:59+01:00',
                sent: '2026-12-23T03:00:00+00:00',
            ),
        ]);

        $this->fakeCapPackage($tarDay23, 'https://opendata.aemet.es/opendata/sh/cap-23');
        $this->artisan('aemet:adverse-events')->assertExitCode(0);

        // El histórico conserva las 4 filas, pero solo las 2 del día 23 siguen vigentes
        $this->assertSame(4, AEMETAdverseEvents::query()->count());
        $this->assertSame(2, AEMETAdverseEvents::query()->current()->count());

        $oldRow = AEMETAdverseEvents::query()
            ->where('identifier', '2.49.0.0.724.0.ES.20261222050000.611103')
            ->first();
        $this->assertNotNull($oldRow?->superseded_at);
        $this->assertFalse($oldRow->isRunning());

        // El endpoint oficial devuelve solo los 2 avisos vigentes del 23/12 (sin duplicar los del 22/12)
        $headers = $this->moduleHeaders($this->createAuthenticatedUser(), TokenAbilities::WEATHERSTATION_READ);
        $response = $this->getJson($this->apiUrl('weather-station-official/cities/chipiona?sections=warnings'), $headers);

        $this->assertSuccessResponse($response);
        $warnings = $response->json('data.warnings');
        $this->assertCount(2, $warnings);
        $this->assertSame(
            [
                '2.49.0.0.724.0.ES.20261223030000.611103',
                '2.49.0.0.724.0.ES.20261223030000.611104',
            ],
            array_column($warnings, 'identifier')
        );
    }

    #[Test]
    public function a_valid_empty_tar_supersedes_all_previously_active_warnings_in_managed_zones(): void
    {
        AEMETAdverseEvents::create([
            'identifier' => 'active-cadiz',
            'name' => 'Litoral gaditano',
            'slug' => 'litoral_gaditano',
            'geocode' => '611103',
            'status' => 'Actual',
            'severity' => 'Moderate',
            'level' => 'amarillo',
            'onset_at' => now()->subHour(),
            'expires_at' => now()->addHours(6),
            'read_at' => now()->subHour(),
        ]);

        // Aviso de otra zona fuera de `config('aemet.warnings.zones')` no debe tocarse
        AEMETAdverseEvents::create([
            'identifier' => 'active-unmanaged-zone',
            'name' => 'Litoral de Almería',
            'slug' => 'litoral_de_almeria',
            'geocode' => '610403',
            'status' => 'Actual',
            'severity' => 'Moderate',
            'level' => 'amarillo',
            'onset_at' => now()->subHour(),
            'expires_at' => now()->addHours(6),
            'read_at' => now()->subHour(),
        ]);

        // .tar válido sin avisos activos para nuestras zonas (solo un Minor verde)
        $emptyValidTar = $this->tarFixture([
            'green.xml' => $this->xmlFixture(
                identifier: '2.49.0.0.724.0.ES.20261223100000.611103',
                zone: '611103',
                areaName: 'Litoral gaditano',
                onset: '2026-12-23T10:00:00+01:00',
                expires: '2026-12-23T23:59:59+01:00',
                sent: '2026-12-23T10:00:00+00:00',
                severity: 'Minor',
                level: 'verde',
            ),
        ]);

        $this->fakeCapPackage($emptyValidTar);
        $this->artisan('aemet:adverse-events')->assertExitCode(0);

        $this->assertNotNull(AEMETAdverseEvents::where('identifier', 'active-cadiz')->value('superseded_at'));
        $this->assertNull(AEMETAdverseEvents::where('identifier', 'active-unmanaged-zone')->value('superseded_at'));
    }

    #[Test]
    public function a_failed_download_or_corrupt_payload_keeps_current_active_warnings_intact(): void
    {
        AEMETAdverseEvents::create([
            'identifier' => 'keep-me-active',
            'name' => 'Litoral gaditano',
            'slug' => 'litoral_gaditano',
            'geocode' => '611103',
            'status' => 'Actual',
            'severity' => 'Severe',
            'level' => 'naranja',
            'onset_at' => now()->subHour(),
            'expires_at' => now()->addHours(6),
            'read_at' => now()->subHour(),
        ]);

        // AEMET responde 200 con página HTML de error en lugar de .tar
        $this->fakeCapPackage('<html><body>503 Service Unavailable</body></html>');
        $this->artisan('aemet:adverse-events')->assertExitCode(0);

        $row = AEMETAdverseEvents::where('identifier', 'keep-me-active')->first();
        $this->assertNotNull($row);
        $this->assertNull($row->superseded_at);
        $this->assertSame(1, AEMETAdverseEvents::query()->current()->count());
    }
}
