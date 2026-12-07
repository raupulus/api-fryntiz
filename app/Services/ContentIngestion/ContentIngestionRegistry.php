<?php

declare(strict_types=1);

namespace App\Services\ContentIngestion;

use App\Contracts\ContentCollectionHandler;
use App\Models\Platform;
use App\Services\Content\ContentFileUsageService;
use App\Services\Content\ContentFormatConverter;
use App\Services\Content\ContentMarkdownSanitizer;
use App\Services\Content\ContentPageFormatService;
use App\Services\Content\ContentPageLockService;

/**
 * Registro central de colecciones habilitadas en `config/content_ingestion.php`.
 *
 * Permite descubrir las colecciones y plataformas activas en la instancia y resolver
 * dinámicamente cada endpoint `{collection}` (incluyendo sus alias).
 */
class ContentIngestionRegistry
{
    public function __construct(
        private readonly TaxonomyResolver $taxonomyResolver,
        private readonly ContentPageFormatService $pageFormatService,
        private readonly ContentPageLockService $lockService,
        private readonly ContentMarkdownSanitizer $markdownSanitizer,
        private readonly ContentFormatConverter $formatConverter,
        private readonly ContentFileUsageService $fileUsageService,
    ) {}

    /**
     * Resuelve el handler registrado para una colección o alias.
     */
    public function resolve(string $collection): ?ContentCollectionHandler
    {
        $normalized = strtolower(trim($collection));
        if ($normalized === '') {
            return null;
        }

        /** @var array<string, array{type_slug: string, label: string, aliases?: list<string>}> $collections */
        $collections = (array) config('content_ingestion.collections', []);
        /** @var array<string, string> $aliases */
        $aliases = (array) config('content_ingestion.aliases', []);

        $canonical = $aliases[$normalized] ?? $normalized;
        if (! isset($collections[$canonical]) || ! is_array($collections[$canonical])) {
            return null;
        }

        $definition = $collections[$canonical];

        return new ContentCollectionIngestionHandler(
            collectionKey: $canonical,
            typeSlug: (string) ($definition['type_slug'] ?? $canonical),
            label: (string) ($definition['label'] ?? ucfirst($canonical)),
            aliases: array_values(array_map('strval', (array) ($definition['aliases'] ?? []))),
            taxonomyResolver: $this->taxonomyResolver,
            pageFormatService: $this->pageFormatService,
            lockService: $this->lockService,
            markdownSanitizer: $this->markdownSanitizer,
            formatConverter: $this->formatConverter,
            fileUsageService: $this->fileUsageService,
        );
    }

    /**
     * Devuelve el catálogo de colecciones activas junto con las plataformas disponibles
     * para el endpoint de descubrimiento `GET /api/v2/content/collections`.
     *
     * @return array{collections: list<array<string, mixed>>, platforms: list<array{slug: string, name: string}>}
     */
    public function describe(): array
    {
        /** @var array<string, array{type_slug: string, label: string, aliases?: list<string>}> $collections */
        $collections = (array) config('content_ingestion.collections', []);
        $availableLocales = array_values(array_map('strval', (array) config('content_ingestion.available_locales', ['es'])));

        $describedCollections = [];
        foreach ($collections as $key => $definition) {
            $describedCollections[] = [
                'key' => (string) $key,
                'label' => (string) ($definition['label'] ?? ucfirst((string) $key)),
                'type_slug' => (string) ($definition['type_slug'] ?? $key),
                'aliases' => array_values(array_map('strval', (array) ($definition['aliases'] ?? []))),
                'content_format' => 'markdown',
                'supports_translations' => false,
                'available_locales' => $availableLocales,
                'requires_platform' => true,
            ];
        }

        $platforms = Platform::query()
            ->orderBy('slug')
            ->get(['slug', 'title'])
            ->map(static fn (Platform $platform): array => [
                'slug' => $platform->slug,
                'name' => $platform->title,
            ])
            ->values()
            ->all();

        return [
            'collections' => $describedCollections,
            'platforms' => $platforms,
        ];
    }
}
