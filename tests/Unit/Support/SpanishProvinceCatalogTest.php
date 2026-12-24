<?php

declare(strict_types=1);

namespace Tests\Unit\Support;

use App\Support\WeatherStation\SpanishProvinceCatalog;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class SpanishProvinceCatalogTest extends TestCase
{
    #[Test]
    public function it_resolves_andalusian_onshore_suffixes_including_single_letter_codes(): void
    {
        $granada = SpanishProvinceCatalog::resolveLocation('S CACÍN.GR', 37.0589, -3.9167);
        $this->assertSame('18', $granada['province_code']);
        $this->assertSame('granada', $granada['province_slug']);
        $this->assertSame('Granada', $granada['province_name']);
        $this->assertSame(['18'], $granada['affected_province_codes']);
        $this->assertFalse($granada['is_offshore']);
        $this->assertFalse($granada['is_foreign']);

        $huelva = SpanishProvinceCatalog::resolveLocation('NE LEPE.H', 37.28, -7.19);
        $this->assertSame('21', $huelva['province_code']);
        $this->assertSame(['21'], $huelva['affected_province_codes']);

        $jaen = SpanishProvinceCatalog::resolveLocation('SW TORREPEROGIL.J', 38.01, -3.30);
        $this->assertSame('23', $jaen['province_code']);
        $this->assertSame(['23'], $jaen['affected_province_codes']);
    }

    #[Test]
    public function it_resolves_gulf_of_cadiz_offshore_to_cadiz_and_huelva_never_seville(): void
    {
        $resolved = SpanishProvinceCatalog::resolveLocation('GOLFO DE CÁDIZ', 36.6812, -6.8901, 180.0);

        $this->assertTrue($resolved['is_offshore']);
        $this->assertFalse($resolved['is_foreign']);
        $this->assertNull($resolved['province_code']);
        $this->assertContains('11', $resolved['affected_province_codes']);
        $this->assertContains('21', $resolved['affected_province_codes']);
        $this->assertNotContains('41', $resolved['affected_province_codes']);
    }

    #[Test]
    public function it_rejects_foreign_onshore_and_foreign_maritime_zones(): void
    {
        $portugal = SpanishProvinceCatalog::resolveLocation('NW FARO.POR', 37.05, -7.95);
        $this->assertTrue($portugal['is_foreign']);
        $this->assertSame([], $portugal['affected_province_codes']);

        $azores = SpanishProvinceCatalog::resolveLocation('AZORES-CABO DE SAN VICENTE', 36.2, -10.5);
        $this->assertTrue($azores['is_foreign']);
        $this->assertSame([], $azores['affected_province_codes']);
    }

    #[Test]
    public function it_matches_provinces_by_slug_accented_name_and_ine_code(): void
    {
        $this->assertSame('11', SpanishProvinceCatalog::find('Cádiz')['code'] ?? null);
        $this->assertSame('11', SpanishProvinceCatalog::find('cadiz')['code'] ?? null);
        $this->assertSame('11', SpanishProvinceCatalog::find('11')['code'] ?? null);
        $this->assertSame('29', SpanishProvinceCatalog::findAllowed('Málaga')['code'] ?? null);
        $this->assertNull(SpanishProvinceCatalog::findAllowed('madrid'));
    }
}
