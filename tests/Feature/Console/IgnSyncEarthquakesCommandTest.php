<?php

declare(strict_types=1);

namespace Tests\Feature\Console;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class IgnSyncEarthquakesCommandTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();
    }

    #[Test]
    public function command_syncs_and_reports_summary(): void
    {
        $payload = <<<'JS'
var tproximos = {"type":"FeatureCollection","features":[
{"type":"Feature","geometry":{"type":"Point","coordinates":[-3.9167, 37.0589]},"properties":{"evid":"es2026cmd01","mag":"3.2","magtype":"mbLg","intensidad":"III","depth":"10","fecha":"2026-12-23 12:00:00","loc":"S CACÍN.GR"}}
]};
JS;

        Http::fake([
            config('ign_earthquakes.viewer_url') => Http::response($payload, 200, ['ETag' => '"cmd-etag"']),
        ]);

        $this->artisan('ign:sync-earthquakes')
            ->expectsOutputToContain('1 recibidos, 1 guardados (1 nuevos, 0 actualizados)')
            ->assertExitCode(0);

        $this->assertDatabaseHas('ign_earthquakes', [
            'event_id' => 'es2026cmd01',
            'province_code' => '18',
            'alert_level' => 'medium',
        ]);
    }
}
