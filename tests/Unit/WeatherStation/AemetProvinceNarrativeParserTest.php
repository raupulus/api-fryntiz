<?php

declare(strict_types=1);

namespace Tests\Unit\WeatherStation;

use App\Support\WeatherStation\AemetProvinceNarrativeParser;
use Illuminate\Support\Carbon;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class AemetProvinceNarrativeParserTest extends TestCase
{
    #[Test]
    public function it_parses_winter_header_and_valid_label_converting_to_utc(): void
    {
        $raw = "AGENCIA ESTATAL DE METEOROLOGÍA   \r\n"
            ."PREDICCIÓN PARA LA PROVINCIA DE CÁDIZ\r\n"
            ."DÍA 21 DE DICIEMBRE DE 2026 A LAS 08:30 HORA OFICIAL\r\n"
            ."PREDICCIÓN VÁLIDA PARA EL LUNES 21  \r\n"
            ."\r\n"
            ."Cielos poco nubosos o despejados.   \r\n";

        $parsed = AemetProvinceNarrativeParser::parse(
            $raw,
            Carbon::create(2026, 12, 21, 10, 0, 0, 'UTC')
        );

        $this->assertNotNull($parsed);
        $this->assertSame('PREDICCIÓN VÁLIDA PARA EL LUNES 21', $parsed['valid_label']);
        // 08:30 CET (+01:00) en diciembre = 07:30 UTC
        $this->assertNotNull($parsed['elaborated_at']);
        $this->assertSame('2026-12-21T07:30:00+00:00', $parsed['elaborated_at']->toIso8601String());
        $this->assertFalse($parsed['is_stale']);
        $this->assertStringNotContainsString("\r", $parsed['text']);
        $this->assertStringEndsWith('Cielos poco nubosos o despejados.', $parsed['text']);
    }

    #[Test]
    public function it_parses_summer_cest_header_with_two_hour_offset(): void
    {
        $raw = "AGENCIA ESTATAL DE METEOROLOGÍA\n"
            ."PREDICCIÓN PARA LA PROVINCIA DE SEVILLA\n"
            ."DÍA 25 DE AGOSTO DE 2026 A LAS 14:12 HORA OFICIAL\n"
            ."PREDICCIÓN VÁLIDA PARA EL MARTES 25\n\n"
            .'Temperaturas en ascenso.';

        $parsed = AemetProvinceNarrativeParser::parse(
            $raw,
            Carbon::create(2026, 8, 25, 13, 0, 0, 'UTC')
        );

        $this->assertNotNull($parsed);
        // 14:12 CEST (+02:00) en agosto = 12:12 UTC
        $this->assertNotNull($parsed['elaborated_at']);
        $this->assertSame('2026-08-25T12:12:00+00:00', $parsed['elaborated_at']->toIso8601String());
        $this->assertFalse($parsed['is_stale']);
    }

    #[Test]
    public function it_flags_stale_bulletins_older_than_configured_max_age(): void
    {
        $raw = "AGENCIA ESTATAL DE METEOROLOGÍA\n"
            ."PREDICCIÓN PARA LA PROVINCIA DE PONTEVEDRA\n"
            ."DÍA 3 DE NOVIEMBRE DE 2022 A LAS 14:00 HORA OFICIAL\n"
            ."PREDICCIÓN VÁLIDA PARA EL JUEVES 3\n\n"
            .'Texto antiguo.';

        $parsed = AemetProvinceNarrativeParser::parse(
            $raw,
            Carbon::create(2026, 12, 21, 10, 0, 0, 'UTC')
        );

        $this->assertNotNull($parsed);
        $this->assertTrue($parsed['is_stale']);
        $this->assertSame('2022-11-03T13:00:00+00:00', $parsed['elaborated_at']?->toIso8601String());
    }

    #[Test]
    public function it_returns_null_for_blank_input_and_handles_missing_headers(): void
    {
        $this->assertNull(AemetProvinceNarrativeParser::parse("   \r\n\t  "));

        $parsed = AemetProvinceNarrativeParser::parse('Boletín sin cabecera estándar.');

        $this->assertNotNull($parsed);
        $this->assertSame('Boletín sin cabecera estándar.', $parsed['text']);
        $this->assertNull($parsed['valid_label']);
        $this->assertNull($parsed['elaborated_at']);
        $this->assertFalse($parsed['is_stale']);
    }

    #[Test]
    public function it_truncates_overly_long_valid_label_to_fit_database_column(): void
    {
        $longLabel = 'PREDICCIÓN VÁLIDA PARA '.str_repeat('EL LUNES ', 40);
        $parsed = AemetProvinceNarrativeParser::parse($longLabel."\nTexto del boletín.");

        $this->assertNotNull($parsed);
        $this->assertNotNull($parsed['valid_label']);
        $this->assertSame(255, mb_strlen($parsed['valid_label']));
    }
}
