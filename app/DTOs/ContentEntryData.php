<?php

declare(strict_types=1);

namespace App\DTOs;

use App\Enums\ContentStatusEnum;
use Illuminate\Support\Carbon;

/**
 * DTO inmutable que representa el contrato normalizado de entrada para ingesta
 * y actualización de contenidos mediante la API REST V2 (`/api/v2/content/*`).
 */
readonly class ContentEntryData
{
    /**
     * @param  list<string>  $categories
     * @param  list<string>  $tags
     * @param  list<int>  $inlineFileIds
     * @param  list<array{file_id: int, caption: string|null, position: int|null}>  $gallery
     * @param  array<string, mixed>  $extra
     * @param  list<string>  $presentFields
     * @param  list<string>  $presentSeoFields
     * @param  list<string>  $presentExtraFields
     */
    public function __construct(
        public string $platformSlug,
        public string $locale,
        public ?string $slug,
        public ?string $title,
        public ?ContentStatusEnum $status,
        public ?bool $isActive,
        public ?bool $featured,
        public ?string $description,
        public ?string $content,
        public ?string $category,
        public ?string $subcategory,
        public array $categories,
        public ?string $tag,
        public array $tags,
        public ?int $coverFileId,
        public array $inlineFileIds,
        public array $gallery,
        public ?string $youtubeUrl,
        public ?string $seoTitle,
        public ?string $seoDescription,
        public ?string $seoKeywords,
        public ?Carbon $publishedAt,
        public ?Carbon $createdAt,
        public ?Carbon $updatedAt,
        public array $extra,
        public array $presentFields,
        public array $presentSeoFields,
        public array $presentExtraFields,
    ) {}

    /**
     * Construye el DTO a partir de los datos validados por FormRequest y la carga cruda
     * para distinguir campos omitidos frente a nulos explícitos en peticiones PATCH.
     *
     * @param  array<string, mixed>  $validated
     * @param  array<string, mixed>  $rawInput
     */
    public static function fromValidated(array $validated, array $rawInput = []): self
    {
        $source = $rawInput !== [] ? $rawInput : $validated;

        $locale = is_string($validated['locale'] ?? null) && $validated['locale'] !== ''
            ? $validated['locale']
            : (string) config('content_ingestion.locale', 'es');

        $status = self::parseStatus($validated['status'] ?? null);

        $seo = is_array($validated['seo'] ?? null) ? $validated['seo'] : [];
        $rawSeo = is_array($source['seo'] ?? null) ? $source['seo'] : $seo;

        $extra = is_array($validated['extra'] ?? null) ? $validated['extra'] : [];
        $rawExtra = is_array($source['extra'] ?? null) ? $source['extra'] : $extra;

        $galleryItems = [];
        foreach ((array) ($validated['gallery'] ?? []) as $item) {
            if (! is_array($item) || ! isset($item['file_id'])) {
                continue;
            }

            $galleryItems[] = [
                'file_id' => (int) $item['file_id'],
                'caption' => array_key_exists('caption', $item) && $item['caption'] !== null ? (string) $item['caption'] : null,
                'position' => array_key_exists('position', $item) && $item['position'] !== null ? (int) $item['position'] : null,
            ];
        }

        return new self(
            platformSlug: trim((string) ($validated['platform'] ?? '')),
            locale: $locale,
            slug: isset($validated['slug']) ? (string) $validated['slug'] : null,
            title: isset($validated['title']) ? (string) $validated['title'] : null,
            status: $status,
            isActive: array_key_exists('is_active', $validated) && $validated['is_active'] !== null ? (bool) $validated['is_active'] : null,
            featured: array_key_exists('featured', $validated) && $validated['featured'] !== null ? (bool) $validated['featured'] : null,
            description: array_key_exists('description', $validated) && $validated['description'] !== null ? (string) $validated['description'] : null,
            content: array_key_exists('content', $validated) && $validated['content'] !== null ? (string) $validated['content'] : null,
            category: array_key_exists('category', $validated) && $validated['category'] !== null ? (string) $validated['category'] : null,
            subcategory: array_key_exists('subcategory', $validated) && $validated['subcategory'] !== null ? (string) $validated['subcategory'] : null,
            categories: array_values(array_map('strval', (array) ($validated['categories'] ?? []))),
            tag: array_key_exists('tag', $validated) && $validated['tag'] !== null ? (string) $validated['tag'] : null,
            tags: array_values(array_map('strval', (array) ($validated['tags'] ?? []))),
            coverFileId: isset($validated['cover_file_id']) ? (int) $validated['cover_file_id'] : null,
            inlineFileIds: array_values(array_map('intval', (array) ($validated['inline_file_ids'] ?? []))),
            gallery: $galleryItems,
            youtubeUrl: array_key_exists('youtube_url', $validated) && is_string($validated['youtube_url']) && trim($validated['youtube_url']) !== ''
                ? trim($validated['youtube_url'])
                : null,
            seoTitle: array_key_exists('title', $seo) && $seo['title'] !== null ? (string) $seo['title'] : null,
            seoDescription: array_key_exists('description', $seo) && $seo['description'] !== null ? (string) $seo['description'] : null,
            seoKeywords: array_key_exists('keywords', $seo) && $seo['keywords'] !== null ? (string) $seo['keywords'] : null,
            publishedAt: self::parseUtcDate($validated['published_at'] ?? null),
            createdAt: self::parseUtcDate($validated['created_at'] ?? null),
            updatedAt: self::parseUtcDate($validated['updated_at'] ?? null),
            extra: $extra,
            presentFields: array_map('strval', array_keys($source)),
            presentSeoFields: array_map('strval', array_keys($rawSeo)),
            presentExtraFields: array_map('strval', array_keys($rawExtra)),
        );
    }

    /**
     * Comprueba si un campo de primer nivel fue enviado explícitamente en la petición.
     */
    public function hasField(string $field): bool
    {
        return in_array($field, $this->presentFields, true);
    }

    /**
     * Comprueba si una subclave de `seo` fue enviada explícitamente en la petición.
     */
    public function hasSeoField(string $field): bool
    {
        return in_array($field, $this->presentSeoFields, true);
    }

    /**
     * Comprueba si una subclave de `extra` fue enviada explícitamente en la petición.
     */
    public function hasExtraField(string $field): bool
    {
        return in_array($field, $this->presentExtraFields, true);
    }

    /**
     * Devuelve la cadena de palabras clave SEO usando `tag` + `tags[]` como respaldo.
     */
    public function resolvedSeoKeywords(): ?string
    {
        if ($this->seoKeywords !== null && trim($this->seoKeywords) !== '') {
            return trim($this->seoKeywords);
        }

        $allTags = array_values(array_unique(array_filter(
            array_map('trim', array_merge(
                $this->tag !== null ? [$this->tag] : [],
                $this->tags,
            )),
            static fn (string $value): bool => $value !== ''
        )));

        return $allTags !== [] ? implode(', ', $allTags) : null;
    }

    /**
     * Convierte el estado textual de entrada en su enum real de base de datos.
     */
    public static function parseStatus(mixed $value): ?ContentStatusEnum
    {
        if (! is_string($value) || trim($value) === '') {
            return null;
        }

        return match (strtolower(trim($value))) {
            'draft' => ContentStatusEnum::Draft,
            'programmed', 'scheduled' => ContentStatusEnum::Scheduled,
            'published' => ContentStatusEnum::Published,
            'not-published' => ContentStatusEnum::NotPublished,
            'copyright-protected' => ContentStatusEnum::CopyrightProtected,
            'to-remove' => ContentStatusEnum::ToRemove,
            default => null,
        };
    }

    /**
     * Valores textuales aceptados en la validación del campo `status`.
     *
     * @return list<string>
     */
    public static function acceptedStatusValues(): array
    {
        return [
            'draft',
            'programmed',
            'scheduled',
            'published',
            'not-published',
            'copyright-protected',
            'to-remove',
        ];
    }

    /**
     * Parsea una fecha ISO 8601 y la normaliza siempre a UTC.
     */
    public static function parseUtcDate(mixed $value): ?Carbon
    {
        if (! is_string($value) || trim($value) === '') {
            return null;
        }

        return Carbon::parse($value)->utc();
    }
}
