<?php

declare(strict_types=1);

namespace App\Services\ContentIngestion;

use App\Contracts\ContentCollectionHandler;
use App\Models\Content\ContentAvailableType;
use App\Models\Platform;
use App\Services\Content\ContentFileUsageService;
use App\Services\Content\ContentFormatConverter;
use App\Services\Content\ContentMarkdownSanitizer;
use App\Services\Content\ContentPageFormatService;
use App\Services\Content\ContentPageLockService;
use Illuminate\Support\Str;

/**
 * Registro dinámico de colecciones para la API V2 de ingesta (`/api/v2/content/*`).
 *
 * La fuente de verdad de los tipos admitidos es la tabla `content_available_types`:
 * cualquier tipo registrado en base de datos queda expuesto automáticamente por su `slug`
 * (y por su plural o los alias configurados en `config/content_ingestion.php`).
 */
class ContentIngestionRegistry
{
    /**
     * Segmentos reservados del prefijo `/api/v2/content/*` que nunca se resuelven como colección.
     *
     * @var list<string>
     */
    private const RESERVED_SEGMENTS = ['collections', 'media'];

    public function __construct(
        private readonly TaxonomyResolver $taxonomyResolver,
        private readonly ContentPageFormatService $pageFormatService,
        private readonly ContentPageLockService $lockService,
        private readonly ContentMarkdownSanitizer $markdownSanitizer,
        private readonly ContentFormatConverter $formatConverter,
        private readonly ContentFileUsageService $fileUsageService,
    ) {}

    /**
     * Resuelve el handler para cualquier tipo presente en `content_available_types`,
     * aceptando tanto claves canónicas y alias configurados como cualquier `slug` (o su plural)
     * registrado dinámicamente en base de datos.
     */
    public function resolve(string $collection): ?ContentCollectionHandler
    {
        $normalized = strtolower(trim($collection));
        if ($normalized === '' || in_array($normalized, self::RESERVED_SEGMENTS, true)) {
            return null;
        }

        $configByTypeSlug = $this->configuredByTypeSlug();
        $candidateTypeSlug = $this->resolveConfiguredTypeSlug($normalized);

        $availableType = null;
        if ($candidateTypeSlug !== null) {
            $availableType = ContentAvailableType::query()
                ->where('slug', $candidateTypeSlug)
                ->first();
        }

        if ($availableType === null) {
            $availableType = ContentAvailableType::query()
                ->where('slug', $normalized)
                ->first();
        }

        if ($availableType === null) {
            $singular = strtolower(Str::singular($normalized));
            if ($singular !== $normalized && $singular !== '') {
                $availableType = ContentAvailableType::query()
                    ->where('slug', $singular)
                    ->first();
            }
        }

        if (! $availableType instanceof ContentAvailableType) {
            return null;
        }

        $descriptor = $this->buildDescriptor($availableType, $configByTypeSlug);

        return new ContentCollectionIngestionHandler(
            collectionKey: $descriptor['key'],
            typeSlug: $descriptor['type_slug'],
            label: $descriptor['label'],
            aliases: $descriptor['aliases'],
            taxonomyResolver: $this->taxonomyResolver,
            pageFormatService: $this->pageFormatService,
            lockService: $this->lockService,
            markdownSanitizer: $this->markdownSanitizer,
            formatConverter: $this->formatConverter,
            fileUsageService: $this->fileUsageService,
        );
    }

    /**
     * Devuelve el catálogo completo de tipos de contenido disponibles en `content_available_types`
     * junto con las plataformas activas para el endpoint `GET /api/v2/content/collections`.
     *
     * @return array{collections: list<array<string, mixed>>, platforms: list<array{slug: string, name: string}>}
     */
    public function describe(): array
    {
        $configByTypeSlug = $this->configuredByTypeSlug();
        $availableLocales = array_values(array_map('strval', (array) config('content_ingestion.available_locales', ['es'])));

        $availableTypes = ContentAvailableType::query()
            ->orderBy('id')
            ->get(['id', 'slug', 'name', 'plural_name']);

        $existingSlugs = $availableTypes
            ->pluck('slug')
            ->map(static fn ($slug): string => strtolower(trim((string) $slug)))
            ->filter()
            ->values()
            ->all();

        $describedCollections = [];
        foreach ($availableTypes as $availableType) {
            $slug = strtolower(trim((string) $availableType->slug));
            if ($slug === '' || in_array($slug, self::RESERVED_SEGMENTS, true)) {
                continue;
            }

            $descriptor = $this->buildDescriptor($availableType, $configByTypeSlug, $existingSlugs);

            $describedCollections[] = [
                'key' => $descriptor['key'],
                'label' => $descriptor['label'],
                'type_slug' => $descriptor['type_slug'],
                'aliases' => $descriptor['aliases'],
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

    /**
     * Indexa los metadatos opcionales de `config/content_ingestion.php` por `type_slug`.
     *
     * @return array<string, array{key: string, label: string, aliases: list<string>}>
     */
    private function configuredByTypeSlug(): array
    {
        /** @var array<string, array{type_slug?: string, label?: string, aliases?: list<string>}> $collections */
        $collections = (array) config('content_ingestion.collections', []);
        $indexed = [];

        foreach ($collections as $key => $definition) {
            if (! is_array($definition)) {
                continue;
            }

            $typeSlug = strtolower(trim((string) ($definition['type_slug'] ?? $key)));
            if ($typeSlug === '') {
                continue;
            }

            $canonicalKey = strtolower(trim((string) $key));
            $aliases = array_values(array_unique(array_filter(
                array_map(static fn ($alias): string => strtolower(trim((string) $alias)), (array) ($definition['aliases'] ?? [])),
                static fn (string $alias): bool => $alias !== '' && $alias !== $canonicalKey && ! in_array($alias, self::RESERVED_SEGMENTS, true),
            )));

            $indexed[$typeSlug] = [
                'key' => $canonicalKey,
                'label' => (string) ($definition['label'] ?? ucfirst($canonicalKey)),
                'aliases' => $aliases,
            ];
        }

        return $indexed;
    }

    /**
     * Resuelve el `type_slug` configurado para una clave o alias explícito en `config/content_ingestion.php`.
     */
    private function resolveConfiguredTypeSlug(string $normalized): ?string
    {
        /** @var array<string, array{type_slug?: string}> $collections */
        $collections = (array) config('content_ingestion.collections', []);
        /** @var array<string, string> $aliases */
        $aliases = (array) config('content_ingestion.aliases', []);

        $canonical = strtolower(trim((string) ($aliases[$normalized] ?? $normalized)));

        if (isset($collections[$canonical]) && is_array($collections[$canonical])) {
            $typeSlug = strtolower(trim((string) ($collections[$canonical]['type_slug'] ?? $canonical)));

            return $typeSlug !== '' ? $typeSlug : null;
        }

        return null;
    }

    /**
     * Construye el descriptor normalizado de una colección a partir de su fila en `content_available_types`.
     *
     * @param  array<string, array{key: string, label: string, aliases: list<string>}>  $configByTypeSlug
     * @param  list<string>  $existingSlugs
     * @return array{key: string, type_slug: string, label: string, aliases: list<string>}
     */
    private function buildDescriptor(ContentAvailableType $availableType, array $configByTypeSlug, array $existingSlugs = []): array
    {
        $typeSlug = strtolower(trim((string) $availableType->slug));
        $override = $configByTypeSlug[$typeSlug] ?? null;

        if ($override !== null) {
            $aliases = $override['aliases'];
            if ($override['key'] !== $typeSlug && ! in_array($typeSlug, $aliases, true)) {
                $aliases[] = $typeSlug;
            }

            return [
                'key' => $override['key'],
                'type_slug' => $typeSlug,
                'label' => $override['label'],
                'aliases' => array_values(array_unique($aliases)),
            ];
        }

        $label = trim((string) ($availableType->plural_name ?: $availableType->name));
        $pluralAlias = strtolower(Str::plural($typeSlug));
        $aliases = [];
        if (
            $pluralAlias !== $typeSlug
            && ! in_array($pluralAlias, self::RESERVED_SEGMENTS, true)
            && ! in_array($pluralAlias, $existingSlugs, true)
        ) {
            $aliases[] = $pluralAlias;
        }

        return [
            'key' => $typeSlug,
            'type_slug' => $typeSlug,
            'label' => $label !== '' ? $label : ucfirst($typeSlug),
            'aliases' => $aliases,
        ];
    }
}
