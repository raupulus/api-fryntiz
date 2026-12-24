<?php

declare(strict_types=1);

namespace Tests\Unit\Services\Ign;

use App\Enums\IgnEarthquakeAlertLevelEnum;
use App\Models\Ign\IgnEarthquake;
use App\Services\Ign\IgnEarthquakeService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class IgnEarthquakeServiceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();
    }

    #[Test]
    public function it_syncs_only_andalusia_earthquakes_at_or_above_minimum_magnitude_and_classifies_alert_level(): void
    {
        $payload = <<<'JS'
var tproximos = {"type":"FeatureCollection","features":[
{"type":"Feature","geometry":{"type":"Point","coordinates":[-3.9167, 37.0589]},"properties":{"evid":"es2026gran1","mag":"4.6","magtype":"Mw","intensidad":"IV","depth":"11","fecha":"2026-12-20 10:44:31","loc":"S CACÍN.GR"}},
{"type":"Feature","geometry":{"type":"Point","coordinates":[-6.8901, 36.6812]},"properties":{"evid":"es2026cadz1","mag":"3.1","magtype":"mbLg","intensidad":"I-II","depth":"48","fecha":"2026-12-19 14:22:10","loc":"GOLFO DE CÁDIZ"}},
{"type":"Feature","geometry":{"type":"Point","coordinates":[-7.4985, 36.5768]},"properties":{"evid":"es2026cadz2","mag":"1.5","magtype":"mbLg","intensidad":"   ","depth":"17","fecha":"2026-12-18 08:48:19","loc":"GOLFO DE CÁDIZ"}},
{"type":"Feature","geometry":{"type":"Point","coordinates":[-3.9043, 37.0559]},"properties":{"evid":"es2026small","mag":"1.4","magtype":"mbLg","intensidad":"   ","depth":"9","fecha":"2026-12-24 10:44:31","loc":"E CACÍN.GR"}},
{"type":"Feature","geometry":{"type":"Point","coordinates":[-1.5829, 37.6500]},"properties":{"evid":"es2026murc1","mag":"3.5","magtype":"mbLg","intensidad":"III","depth":"8","fecha":"2026-12-22 12:00:00","loc":"S LORCA.MU"}},
{"type":"Feature","geometry":{"type":"Point","coordinates":[-10.5000, 36.2000]},"properties":{"evid":"es2026azor1","mag":"4.2","magtype":"mb","intensidad":"   ","depth":"20","fecha":"2026-12-22 13:00:00","loc":"AZORES-CABO DE SAN VICENTE"}}
]};
JS;

        Http::fake([
            config('ign_earthquakes.viewer_url') => Http::response($payload, 200, ['ETag' => '"ign-etag-1"']),
        ]);

        $service = app(IgnEarthquakeService::class);
        $result = $service->sync();

        $this->assertSame('ign_viewer', $result['source']);
        $this->assertSame('ok', $result['status']);
        $this->assertSame(6, $result['fetched']);
        $this->assertSame(3, $result['kept']);
        $this->assertSame(3, $result['created']);
        $this->assertSame(1, $result['skipped_magnitude']);
        $this->assertSame(2, $result['skipped_region']);

        $granada = IgnEarthquake::where('event_id', 'es2026gran1')->firstOrFail();
        $this->assertSame(IgnEarthquakeAlertLevelEnum::High, $granada->alert_level);
        $this->assertSame('18', $granada->province_code);
        $this->assertFalse($granada->is_offshore);
        $this->assertTrue($granada->is_felt);

        $cadizMedium = IgnEarthquake::where('event_id', 'es2026cadz1')->firstOrFail();
        $this->assertSame(IgnEarthquakeAlertLevelEnum::Medium, $cadizMedium->alert_level);
        $this->assertTrue($cadizMedium->is_offshore);
        $this->assertSame(['11', '21'], $cadizMedium->affected_province_codes);

        $cadizLow = IgnEarthquake::where('event_id', 'es2026cadz2')->firstOrFail();
        $this->assertSame(IgnEarthquakeAlertLevelEnum::Low, $cadizLow->alert_level);

        $this->assertDatabaseMissing('ign_earthquakes', ['event_id' => 'es2026small']);
        $this->assertDatabaseMissing('ign_earthquakes', ['event_id' => 'es2026murc1']);
        $this->assertDatabaseMissing('ign_earthquakes', ['event_id' => 'es2026azor1']);
    }

    #[Test]
    public function it_respects_etag_304_and_bypasses_it_when_forced(): void
    {
        $payload = 'var tproximos = {"type":"FeatureCollection","features":[]};';

        Http::fakeSequence()
            ->push($payload, 200, ['ETag' => '"etag-v1"'])
            ->push('', 304)
            ->push($payload, 200, ['ETag' => '"etag-v2"']);

        $service = app(IgnEarthquakeService::class);

        $first = $service->sync();
        $this->assertSame('ok', $first['status']);

        $second = $service->sync();
        $this->assertSame('not_modified', $second['status']);
        $this->assertTrue($second['etag_hit']);

        $third = $service->sync(force: true);
        $this->assertSame('ok', $third['status']);
        $this->assertFalse($third['etag_hit']);
    }

    #[Test]
    public function rss_fallback_works_and_never_overwrites_richer_viewer_fields_with_null(): void
    {
        IgnEarthquake::factory()->gulfOfCadiz(3.6)->create([
            'event_id' => 'es2026yqbbc',
            'depth_km' => 35.0,
            'magnitude_type' => 'mbLg',
            'max_intensity' => 'I-II',
            'is_felt' => true,
            'source' => 'ign_viewer',
        ]);

        $rss = <<<'XML'
<?xml version="1.0" encoding="UTF-8"?>
<rss xmlns:geo="http://www.w3.org/2003/01/geo/wgs84_pos#" version="2.0">
  <channel>
    <item>
      <title>-Info.terremoto: 23/12/2026 8:24:41</title>
      <link>http://www.ign.es/web/ign/portal/sis-catalogo-terremotos/-/catalogo-terremotos/detailTerremoto?evid=es2026yqbbc</link>
      <description>Se ha producido un terremoto de magnitud 3.7 en GOLFO DE CÁDIZ en la fecha 23/12/2026 8:24:41 en la siguiente localización: 36.5768,-7.4985</description>
      <geo:lat>36.5768</geo:lat>
      <geo:long>-7.4985</geo:long>
    </item>
  </channel>
</rss>
XML;

        Http::fake([
            config('ign_earthquakes.viewer_url') => Http::response('Server Error', 503),
            config('ign_earthquakes.rss_url') => Http::response($rss, 200),
        ]);

        $result = app(IgnEarthquakeService::class)->sync();

        $this->assertSame('ign_rss', $result['source']);
        $this->assertSame(1, $result['kept']);

        $updated = IgnEarthquake::where('event_id', 'es2026yqbbc')->firstOrFail();
        $this->assertSame(3.7, $updated->magnitude);
        $this->assertSame(35.0, $updated->depth_km);
        $this->assertSame('mbLg', $updated->magnitude_type);
        $this->assertSame('I-II', $updated->max_intensity);
        $this->assertTrue($updated->is_felt);
        $this->assertSame('ign_viewer', $updated->source);
    }

    #[Test]
    public function it_handles_total_outage_gracefully(): void
    {
        Http::fake([
            config('ign_earthquakes.viewer_url') => Http::response('Forbidden', 403),
            config('ign_earthquakes.rss_url') => Http::response('Error', 500),
        ]);

        $result = app(IgnEarthquakeService::class)->sync();

        $this->assertSame('error', $result['status']);
        $this->assertSame('none', $result['source']);
        $this->assertSame(0, $result['kept']);
    }
}
