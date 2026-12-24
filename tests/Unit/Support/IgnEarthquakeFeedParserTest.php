<?php

declare(strict_types=1);

namespace Tests\Unit\Support;

use App\Support\WeatherStation\IgnEarthquakeFeedParser;
use PHPUnit\Framework\Attributes\Test;
use RuntimeException;
use Tests\TestCase;

class IgnEarthquakeFeedParserTest extends TestCase
{
    private IgnEarthquakeFeedParser $parser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->parser = new IgnEarthquakeFeedParser;
    }

    #[Test]
    public function it_parses_tproximos_from_multi_variable_viewer_js(): void
    {
        $js = <<<'JS'
var tproximos = {"type":"FeatureCollection","features":[
{"type":"Feature","geometry":{"type":"Point","coordinates":[-3.9043, 37.0559]},"properties":{"evid":"es2026yzzyw","typeplot":0,"mag":"4.6","magtype":"Mw","intensidad":"IV      ","depth":"11","fecha":"2026-12-20 10:44:31","fechalocal":"2026-12-20 11:44:31","loc":"S CACÍN.GR","tipoint":" "}},
{"type":"Feature","geometry":{"type":"Point","coordinates":[-6.8901, 36.6812]},"properties":{"evid":"es2026yrcdx","typeplot":0,"mag":"3.1","magtype":"mbLg","intensidad":"        ","depth":"48","fecha":"2026-12-19 14:22:10","fechalocal":"2026-12-19 15:22:10","loc":"GOLFO DE CÁDIZ","tipoint":" "}}
]};

var tproximos_canarias = {"type":"FeatureCollection","features":[]};
var tmundiales = {"type":"FeatureCollection","features":[]};
JS;

        $events = $this->parser->parseViewerJs($js);

        $this->assertCount(2, $events);

        $first = $events[0];
        $this->assertSame('es2026yzzyw', $first['event_id']);
        $this->assertSame('2026-12-20T10:44:31+00:00', $first['occurred_at']->toIso8601String());
        $this->assertSame(4.6, $first['magnitude']);
        $this->assertSame('Mw', $first['magnitude_type']);
        $this->assertSame(11.0, $first['depth_km']);
        $this->assertSame('IV', $first['max_intensity']);
        $this->assertTrue($first['is_felt']);
        $this->assertSame(37.0559, $first['lat']);
        $this->assertSame(-3.9043, $first['lon']);
        $this->assertSame('S CACÍN.GR', $first['location_raw']);
        $this->assertSame('ign_viewer', $first['source']);

        $second = $events[1];
        $this->assertSame('es2026yrcdx', $second['event_id']);
        $this->assertNull($second['max_intensity']);
        $this->assertFalse($second['is_felt']);
        $this->assertSame(48.0, $second['depth_km']);
    }

    #[Test]
    public function it_parses_rss_xml_with_single_digit_hours_in_utc(): void
    {
        $xml = <<<'XML'
<?xml version="1.0" encoding="UTF-8"?>
<rss xmlns:geo="http://www.w3.org/2003/01/geo/wgs84_pos#" version="2.0">
  <channel>
    <title>GeoRSS Sismología IGN</title>
    <item>
      <title>-Info.terremoto: 23/12/2026 8:24:41</title>
      <link>http://www.ign.es/web/ign/portal/sis-catalogo-terremotos/-/catalogo-terremotos/detailTerremoto?evid=es2026zbfjq</link>
      <description>Se ha producido un terremoto de magnitud 2.8 en ALBORÁN SUR en la fecha 23/12/2026 8:24:41 en la siguiente localización: 35.4623,-3.7449</description>
      <geo:lat>35.4623</geo:lat>
      <geo:long>-3.7449</geo:long>
    </item>
  </channel>
</rss>
XML;

        $events = $this->parser->parseRssXml($xml);

        $this->assertCount(1, $events);
        $this->assertSame('es2026zbfjq', $events[0]['event_id']);
        $this->assertSame('2026-12-23T08:24:41+00:00', $events[0]['occurred_at']->toIso8601String());
        $this->assertSame(2.8, $events[0]['magnitude']);
        $this->assertNull($events[0]['depth_km']);
        $this->assertNull($events[0]['magnitude_type']);
        $this->assertNull($events[0]['max_intensity']);
        $this->assertFalse($events[0]['is_felt']);
        $this->assertSame(35.4623, $events[0]['lat']);
        $this->assertSame(-3.7449, $events[0]['lon']);
        $this->assertSame('ALBORÁN SUR', $events[0]['location_raw']);
        $this->assertSame('ign_rss', $events[0]['source']);
    }

    #[Test]
    public function it_throws_on_invalid_viewer_payload(): void
    {
        $this->expectException(RuntimeException::class);

        $this->parser->parseViewerJs('<html>Error 503</html>');
    }

    #[Test]
    public function it_throws_on_invalid_rss_payload(): void
    {
        $this->expectException(RuntimeException::class);

        $this->parser->parseRssXml('not-xml-at-all');
    }
}
