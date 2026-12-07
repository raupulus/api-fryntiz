<?php

declare(strict_types=1);

namespace App\Services\ContentIngestion;

use App\Contracts\ContentCollectionHandler;
use App\DTOs\ContentEntryData;
use App\Enums\ContentPageFormatEnum;
use App\Enums\ContentStatusEnum;
use App\Enums\GalleryAspectRatioEnum;
use App\Enums\UserRoleEnum;
use App\Http\Resources\V2\ContentIngestion\ContentIngestionEntryResource;
use App\Models\Content\Content;
use App\Models\Content\ContentAvailableType;
use App\Models\Content\ContentFile;
use App\Models\Content\ContentMetadata;
use App\Models\Content\ContentPage;
use App\Models\Content\ContentSeo;
use App\Models\Content\ContentTechnology;
use App\Models\File;
use App\Models\Gallery;
use App\Models\GalleryImage;
use App\Models\Platform;
use App\Models\User;
use App\Services\Content\ContentFileUsageService;
use App\Services\Content\ContentFormatConverter;
use App\Services\Content\ContentMarkdownSanitizer;
use App\Services\Content\ContentPageFormatService;
use App\Services\Content\ContentPageLockService;
use App\Support\ApiCacheVersion;
use App\Support\YouTubeUrl;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use League\CommonMark\Extension\CommonMark\Node\Block\FencedCode;
use League\CommonMark\Extension\CommonMark\Node\Block\IndentedCode;
use League\CommonMark\Extension\CommonMark\Node\Inline\Image;
use League\CommonMark\Extension\CommonMark\Node\Inline\Link;
use RuntimeException;
use Symfony\Component\HtmlSanitizer\HtmlSanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerAction;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;

/**
 * Manejador unificado de ingesta para todas las colecciones editoriales sobre `Content`
 * filtradas por `content_available_types.slug`.
 *
 * Garantiza:
 * - aislamiento estricto por plataforma y frontera `Admin` vs `SuperAdmin`;
 * - saneado XSS obligatorio en Markdown y HTML servido incluso cuando el actor es Admin/SuperAdmin;
 * - sincronización atómica de página primaria, portada (con limpieza de huérfanas), ficheros
 *   inline, galería propia, taxonomías, tecnologías, YouTube, SEO y timestamps UTC;
 * - eager loading estricto compatible con `Model::preventLazyLoading()`.
 */
class ContentCollectionIngestionHandler implements ContentCollectionHandler
{
    /**
     * Relaciones necesarias para serializar el detalle sin lazy loading.
     *
     * @var list<string>
     */
    private const DETAIL_RELATIONS = [
        'platform',
        'type',
        'status',
        'image.fileType',
        'image.thumbnails',
        'seo',
        'metadata',
        'pages.currentRawType',
        'pages.raws.availableType',
        'galleries.images.image.fileType',
        'galleries.images.image.thumbnails',
        'categoriesJoin.platformCategory.category',
        'tagsJoin.platformTag.tag',
        'technologies',
    ];

    /**
     * Relaciones necesarias para serializar el resumen paginado.
     *
     * @var list<string>
     */
    private const SUMMARY_RELATIONS = [
        'platform',
        'type',
        'status',
    ];

    /**
     * Mapa `extra.visibility.*` => columna real de `contents`.
     *
     * @var array<string, string>
     */
    private const VISIBILITY_MAP = [
        'home' => 'is_visible_on_home',
        'menu' => 'is_visible_on_menu',
        'footer' => 'is_visible_on_footer',
        'sidebar' => 'is_visible_on_sidebar',
        'search' => 'is_visible_on_search',
        'archive' => 'is_visible_on_archive',
        'rss' => 'is_visible_on_rss',
        'sitemap' => 'is_visible_on_sitemap',
        'sitemap_news' => 'is_visible_on_sitemap_news',
    ];

    /**
     * Etiquetas sin texto útil que deben descartarse junto con su contenido en HTML servido.
     *
     * @var list<string>
     */
    private const DROPPED_HTML_TAGS = [
        'script', 'style', 'template', 'noscript', 'iframe', 'frame', 'frameset',
        'object', 'embed', 'svg', 'math', 'textarea', 'select', 'option',
        'button', 'form', 'head', 'title',
    ];

    private ?HtmlSanitizer $servedHtmlSanitizer = null;

    /**
     * @param  list<string>  $aliases
     */
    public function __construct(
        private readonly string $collectionKey,
        private readonly string $typeSlug,
        private readonly string $label,
        private readonly array $aliases,
        private readonly TaxonomyResolver $taxonomyResolver,
        private readonly ContentPageFormatService $pageFormatService,
        private readonly ContentPageLockService $lockService,
        private readonly ContentMarkdownSanitizer $markdownSanitizer,
        private readonly ContentFormatConverter $formatConverter,
        private readonly ContentFileUsageService $fileUsageService,
    ) {}

    public function key(): string
    {
        return $this->collectionKey;
    }

    public function label(): string
    {
        return $this->label;
    }

    public function typeSlug(): string
    {
        return $this->typeSlug;
    }

    public function aliases(): array
    {
        return $this->aliases;
    }

    public function extraRules(bool $isPatch): array
    {
        return [
            'extra.technologies' => ['nullable', 'array', 'max:30'],
            'extra.technologies.*' => ['string', 'max:100'],
            'extra.visibility' => ['nullable', 'array'],
            'extra.visibility.home' => ['nullable', 'boolean'],
            'extra.visibility.menu' => ['nullable', 'boolean'],
            'extra.visibility.footer' => ['nullable', 'boolean'],
            'extra.visibility.sidebar' => ['nullable', 'boolean'],
            'extra.visibility.search' => ['nullable', 'boolean'],
            'extra.visibility.archive' => ['nullable', 'boolean'],
            'extra.visibility.rss' => ['nullable', 'boolean'],
            'extra.visibility.sitemap' => ['nullable', 'boolean'],
            'extra.visibility.sitemap_news' => ['nullable', 'boolean'],
            'extra.comments' => ['nullable', 'array'],
            'extra.comments.enabled' => ['nullable', 'boolean'],
            'extra.comments.anonymous' => ['nullable', 'boolean'],
            'extra.is_obsolete' => ['nullable', 'boolean'],
            'extra.scheduled_at' => ['nullable', 'date'],
            'extra.metadata' => ['nullable', 'array'],
            'extra.metadata.web' => ['nullable', 'string', 'max:255'],
            'extra.metadata.telegram_channel' => ['nullable', 'string', 'max:255'],
            'extra.metadata.youtube_channel' => ['nullable', 'string', 'max:255'],
            'extra.metadata.gitlab' => ['nullable', 'string', 'max:255'],
            'extra.metadata.github' => ['nullable', 'string', 'max:255'],
            'extra.metadata.mastodon' => ['nullable', 'string', 'max:255'],
            'extra.metadata.twitter' => ['nullable', 'string', 'max:255'],
            'extra.seo' => ['nullable', 'array'],
            'extra.seo.image_alt' => ['nullable', 'string', 'max:255'],
            'extra.seo.distribution' => ['nullable', 'string', Rule::in(['global', 'local', 'ui'])],
            'extra.seo.revisit_after' => ['nullable', 'string', 'max:32'],
            'extra.seo.robots' => ['nullable', 'string', 'max:30'],
            'extra.seo.og_type' => ['nullable', 'string', 'max:50'],
            'extra.seo.twitter_card' => ['nullable', 'string', 'max:50'],
            'extra.seo.twitter_creator' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function findBySlug(Platform $platform, string $slug): ?Content
    {
        $type = $this->resolveAvailableType(required: false);
        if ($type === null) {
            return null;
        }

        return Content::query()
            ->where('platform_id', $platform->id)
            ->where('type_id', $type->id)
            ->where('slug', $slug)
            ->with(self::DETAIL_RELATIONS)
            ->first();
    }

    public function slugExistsInPlatform(Platform $platform, string $slug): bool
    {
        return Content::withTrashed()
            ->where('platform_id', $platform->id)
            ->where('slug', $slug)
            ->exists();
    }

    public function paginate(Platform $platform, User $actor, array $filters): LengthAwarePaginator
    {
        $type = $this->resolveAvailableType(required: false);

        $query = Content::query()
            ->where('platform_id', $platform->id)
            ->when($type !== null, fn (Builder $q) => $q->where('type_id', $type->id))
            ->when($type === null, fn (Builder $q) => $q->whereRaw('1 = 0'))
            ->with(self::SUMMARY_RELATIONS)
            ->orderByDesc('updated_at')
            ->orderByDesc('id');

        // Frontera Admin vs SuperAdmin: un Admin no lista contenidos cuyo autor sea SuperAdmin.
        if (! $actor->isSuperAdmin()) {
            $query->where(static function (Builder $sub): void {
                $sub->whereNull('author_id')
                    ->orWhereNotIn(
                        'author_id',
                        User::query()
                            ->where('role_id', UserRoleEnum::SuperAdmin->value)
                            ->select('id')
                    );
            });
        }

        if (! empty($filters['status'])) {
            $statusEnum = ContentEntryData::parseStatus($filters['status']);
            if ($statusEnum !== null) {
                $query->where('status_id', $statusEnum->value);
            }
        }

        if (isset($filters['updated_since'])) {
            $query->where('updated_at', '>=', $filters['updated_since']->copy()->utc());
        }

        if (! empty($filters['q'])) {
            $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], trim((string) $filters['q']));
            $query->where(static function (Builder $sub) use ($escaped): void {
                $sub->where('slug', 'ILIKE', "%{$escaped}%")
                    ->orWhere('title', 'ILIKE', "%{$escaped}%");
            });
        }

        $perPage = max(1, min(100, (int) ($filters['per_page'] ?? 25)));

        /** @var LengthAwarePaginator<int, Content> $paginator */
        $paginator = $query->paginate($perPage);

        return $paginator;
    }

    public function toSummaryArray(Content $record, Request $request): array
    {
        $locale = (string) config('content_ingestion.locale', 'es');
        $availableLocales = array_values(array_map('strval', (array) config('content_ingestion.available_locales', ['es'])));

        return [
            'collection' => $this->key(),
            'platform' => $record->platform === null ? null : [
                'id' => (int) $record->platform->id,
                'slug' => $record->platform->slug,
                'name' => $record->platform->title,
            ],
            'id' => (int) $record->id,
            'slug' => $record->slug,
            'type' => $record->type?->slug,
            'locale' => $locale,
            'available_locales' => $availableLocales,
            'title' => $record->title,
            'status' => $record->statusEnum()?->slug(),
            'is_active' => (bool) $record->is_active,
            'featured' => (bool) $record->is_featured,
            'is_obsolete' => (bool) $record->is_obsolete,
            'public_url' => $this->publicUrl($record),
            'scheduled_at' => $record->scheduled_at?->toISOString(),
            'published_at' => $record->published_at?->toISOString(),
            'created_at' => $record->created_at?->toISOString(),
            'updated_at' => $record->updated_at?->toISOString(),
        ];
    }

    public function create(Platform $platform, ContentEntryData $data, User $actor): Content
    {
        $type = $this->resolveAvailableType(required: true);

        return DB::transaction(function () use ($platform, $type, $data, $actor): Content {
            $status = $data->status ?? ContentStatusEnum::Draft;

            $content = new Content;
            $content->author_id = $actor->id;
            $content->platform_id = $platform->id;
            $content->type_id = $type->id;
            $content->status_id = $status->value;
            $content->slug = (string) $data->slug;
            $content->title = (string) $data->title;
            $content->excerpt = $data->description;
            $content->image_id = $data->coverFileId;
            $content->is_active = $data->isActive ?? true;
            $content->is_featured = $data->featured ?? false;
            $content->published_at = $data->publishedAt;

            $this->applyExtraContentAttributes($content, $data, isPatch: false);

            $content->save();

            $this->syncPrimaryPage($content, $data->content ?? '', $actor);
            $this->syncTaxonomies($platform, $content, $data, isPatch: false);
            $this->syncTechnologies($content, $data, isPatch: false);
            $this->syncInlineFiles($content, $data, isPatch: false);
            $this->syncGallery($content, $data, $actor, isPatch: false);
            $this->syncMetadata($content, $data, isPatch: false);
            $this->syncSeo($content, $data, previousCoverId: null, isPatch: false);

            $this->applyExplicitTimestamps($content, $data, isPatch: false);
            ApiCacheVersion::bump();

            return $content->refresh()->load(self::DETAIL_RELATIONS);
        });
    }

    public function update(Content $record, ContentEntryData $data, User $actor, bool $isPatch): Content
    {
        $previousCoverId = $record->image_id !== null ? (int) $record->image_id : null;
        $coverChanged = false;

        $updated = DB::transaction(function () use ($record, $data, $actor, $isPatch, $previousCoverId, &$coverChanged): Content {
            $platform = $record->platform ?? Platform::query()->findOrFail((int) $record->platform_id);

            if (! $isPatch || $data->hasField('title')) {
                if ($data->title !== null) {
                    $record->title = $data->title;
                }
            }

            if (! $isPatch || $data->hasField('description')) {
                $record->excerpt = $data->description;
            }

            // En PATCH y PUT nunca degradamos el estado cuando `status` llega omitido o `null`.
            if ($data->status !== null) {
                $record->status_id = $data->status->value;
            }

            if ($data->isActive !== null && (! $isPatch || $data->hasField('is_active'))) {
                $record->is_active = $data->isActive;
            }

            if ($data->featured !== null && (! $isPatch || $data->hasField('featured'))) {
                $record->is_featured = $data->featured;
            }

            if ($data->hasField('published_at')) {
                $record->published_at = $data->publishedAt;
            }

            if (! $isPatch || $data->hasField('cover_file_id')) {
                $newCoverId = $data->coverFileId;
                $coverChanged = $previousCoverId !== null && $previousCoverId !== $newCoverId;
                $record->image_id = $newCoverId;
            }

            $this->applyExtraContentAttributes($record, $data, isPatch: $isPatch);

            $record->save();

            // Si en PATCH se actualiza el contenido sin enviar `inline_file_ids`,
            // capturamos los archivos declarados explícitamente (activos en `content_files`
            // pero no incrustados por URL en textos/portadas) para que el `refresh()` interno
            // de `ContentPageFormatService::savePage()` no los marque como no usados.
            $preservedDeclaredFileIds = [];
            if ($isPatch && $data->hasField('content') && ! $data->hasField('inline_file_ids')) {
                $previouslyActiveIds = ContentFile::query()
                    ->where('content_id', $record->id)
                    ->whereNull('unused_since')
                    ->pluck('file_id')
                    ->map(static fn ($id): int => (int) $id)
                    ->all();

                if ($previouslyActiveIds !== []) {
                    $previouslyUsedIds = $this->fileUsageService->usedFileIds((int) $record->id);
                    $preservedDeclaredFileIds = array_values(array_diff($previouslyActiveIds, $previouslyUsedIds));
                }
            }

            if (! $isPatch || $data->hasField('content')) {
                $this->syncPrimaryPage($record, $data->content ?? '', $actor);

                if ($preservedDeclaredFileIds !== []) {
                    ContentFile::query()
                        ->where('content_id', $record->id)
                        ->whereIn('file_id', $preservedDeclaredFileIds)
                        ->update(['unused_since' => null]);
                }
            } elseif ($data->hasField('title')) {
                $primaryPage = $record->pages()->orderBy('order')->orderBy('id')->first();
                if ($primaryPage instanceof ContentPage) {
                    $this->lockService->assertCanSave($primaryPage, $actor, null);
                    $primaryPage->update(['title' => Str::limit($record->title, 255, '')]);
                }
            }

            $this->syncTaxonomies($platform, $record, $data, isPatch: $isPatch);
            $this->syncTechnologies($record, $data, isPatch: $isPatch);
            $this->syncInlineFiles($record, $data, isPatch: $isPatch);
            $this->syncGallery($record, $data, $actor, isPatch: $isPatch);
            $this->syncMetadata($record, $data, isPatch: $isPatch);
            $this->syncSeo($record, $data, previousCoverId: $previousCoverId, isPatch: $isPatch);

            $this->applyExplicitTimestamps($record, $data, isPatch: $isPatch);
            ApiCacheVersion::bump();

            return $record->refresh()->load(self::DETAIL_RELATIONS);
        });

        // Limpieza de portada anterior solo tras confirmar la transacción, únicamente si quedó
        // huérfana y siempre respetando `FilePolicy::delete` (un Admin nunca borra un archivo de SuperAdmin).
        if ($coverChanged && $previousCoverId !== null && ! $this->fileUsageService->isFileReferenced($previousCoverId)) {
            $oldCover = File::query()->find($previousCoverId);
            if ($oldCover instanceof File && $actor->can('delete', $oldCover)) {
                $oldCover->safeDelete();
            }
        }

        return $updated;
    }

    public function delete(Content $record): void
    {
        $record->safeDelete();
    }

    public function toResponseArray(Content $record, Request $request): array
    {
        $record->loadMissing(self::DETAIL_RELATIONS);

        $primaryPage = $record->pages->sortBy([['order', 'asc'], ['id', 'asc']])->first();
        $markdown = $primaryPage instanceof ContentPage
            ? $this->pageFormatService->contentIn($primaryPage, ContentPageFormatEnum::Markdown)
            : '';

        $inlineFiles = $this->loadActiveInlineFiles($record);
        $ownGalleryId = $this->findExclusiveOwnGalleryId($record);
        $primaryGallery = $ownGalleryId !== null
            ? $record->galleries->firstWhere('id', $ownGalleryId)
            : $record->galleries->first();

        return (new ContentIngestionEntryResource(
            resource: $record,
            collectionKey: $this->key(),
            publicUrl: $this->publicUrl($record),
            markdownContent: $markdown,
            inlineFiles: $inlineFiles,
            primaryGallery: $primaryGallery,
        ))->resolve($request);
    }

    /**
     * Guarda el Markdown saneado obligatoriamente contra XSS en la página primaria (`order = 1`).
     */
    private function syncPrimaryPage(Content $content, string $markdown, User $actor): void
    {
        // Saneado XSS obligatorio incluso cuando el actor es Admin o SuperAdmin:
        // primero HTML embebido/bloques raw, luego esquemas peligrosos en enlaces/imágenes Markdown.
        $sanitizedMarkdown = $this->markdownSanitizer->sanitize($markdown, []);
        $sanitizedMarkdown = $this->sanitizeMarkdownUnsafeUrls($sanitizedMarkdown);

        $page = $content->pages()->orderBy('order')->orderBy('id')->first();
        if (! $page instanceof ContentPage) {
            $page = new ContentPage;
            $page->content_id = $content->id;
        }

        $attributes = [
            'content_id' => $content->id,
            'title' => Str::limit($content->title, 255, ''),
            'slug' => $page->exists && filled($page->slug) ? $page->slug : $content->slug,
            'order' => $page->exists && $page->order !== null ? $page->order : 1,
        ];

        $this->pageFormatService->savePage(
            page: $page,
            attributes: $attributes,
            format: ContentPageFormatEnum::Markdown,
            content: $sanitizedMarkdown,
            reason: null,
            author: $actor,
        );

        // Segunda capa de defensa con Symfony HtmlSanitizer sobre el HTML servido almacenado.
        $servedHtml = (string) $page->content;
        if ($servedHtml !== '') {
            $cleanHtml = $this->servedHtmlSanitizer()->sanitize($servedHtml);
            if ($cleanHtml !== $servedHtml) {
                $page->forceFill(['content' => $cleanHtml])->saveQuietly();
            }
        }
    }

    /**
     * Sincroniza categorías, subcategorías y etiquetas de la entrada.
     */
    private function syncTaxonomies(Platform $platform, Content $content, ContentEntryData $data, bool $isPatch): void
    {
        if (! $isPatch || $data->hasField('category') || $data->hasField('subcategory') || $data->hasField('categories')) {
            $resolved = $this->taxonomyResolver->resolveCategories($platform, $data);
            $content->saveCategories(
                categories: $resolved['category_ids'],
                subcategories: $resolved['subcategory_ids'],
                mainCategoryId: $resolved['main_category_id'],
            );
        }

        if (! $isPatch || $data->hasField('tag') || $data->hasField('tags')) {
            $tagIds = $this->taxonomyResolver->resolveTags($data);
            $content->saveTags($tagIds);
        }
    }

    /**
     * Sincroniza tecnologías opcionales en `extra.technologies`.
     */
    private function syncTechnologies(Content $content, ContentEntryData $data, bool $isPatch): void
    {
        if ($isPatch && ! $data->hasExtraField('technologies')) {
            return;
        }

        $rawTechnologies = array_values(array_map('strval', (array) ($data->extra['technologies'] ?? [])));
        $technologyIds = $this->taxonomyResolver->resolveTechnologies($rawTechnologies);

        ContentTechnology::query()
            ->where('content_id', $content->id)
            ->whereNotIn('technology_id', $technologyIds)
            ->delete();

        foreach ($technologyIds as $technologyId) {
            $row = ContentTechnology::withTrashed()->firstOrNew([
                'content_id' => $content->id,
                'technology_id' => $technologyId,
            ]);

            if ($row->trashed()) {
                $row->restore();
            } elseif (! $row->exists) {
                $row->save();
            }
        }
    }

    /**
     * Vincula los archivos declarados en `inline_file_ids[]` dentro de `content_files`
     * con `unused_since = null`, dejando que `ContentFileUsageService` gestione el ciclo
     * de vida de los archivos referenciados en Markdown.
     */
    private function syncInlineFiles(Content $content, ContentEntryData $data, bool $isPatch): void
    {
        if ($isPatch && ! $data->hasField('inline_file_ids')) {
            return;
        }

        $declaredIds = array_values(array_unique($data->inlineFileIds));

        foreach ($declaredIds as $fileId) {
            $row = ContentFile::withTrashed()->firstOrNew([
                'content_id' => $content->id,
                'file_id' => $fileId,
            ]);

            if ($row->trashed()) {
                $row->restore();
            }

            $row->unused_since = null;
            $row->save();
        }

        $usedInTextsOrCovers = $this->fileUsageService->usedFileIds((int) $content->id);
        $activeIds = array_values(array_unique([...$declaredIds, ...$usedInTextsOrCovers]));

        ContentFile::query()
            ->where('content_id', $content->id)
            ->whereNull('unused_since')
            ->when($activeIds !== [], fn (Builder $q) => $q->whereNotIn('file_id', $activeIds))
            ->update(['unused_since' => now()]);
    }

    /**
     * Sincroniza la galería propia de la entrada (`aspect_ratio = Free`, vía `galleryables`)
     * comprobando pertenencia SQL exclusiva y eliminando filas con `GalleryImage::delete()` directo.
     */
    private function syncGallery(Content $content, ContentEntryData $data, User $actor, bool $isPatch): void
    {
        if ($isPatch && ! $data->hasField('gallery')) {
            return;
        }

        // Deduplicar por file_id respetando el índice único (gallery_id, image_id).
        $items = [];
        $seen = [];
        foreach ($data->gallery as $index => $item) {
            $fileId = (int) $item['file_id'];
            if (isset($seen[$fileId])) {
                continue;
            }
            $seen[$fileId] = true;
            $items[] = [
                'file_id' => $fileId,
                'caption' => $item['caption'] ?? null,
                'position' => $item['position'] ?? $index,
            ];
        }

        $ownGallery = $this->findExclusiveOwnGallery($content);

        if ($items === []) {
            if ($ownGallery instanceof Gallery) {
                $existingImages = GalleryImage::query()
                    ->where('gallery_id', $ownGallery->id)
                    ->get();

                foreach ($existingImages as $galleryImage) {
                    // Borrado directo de la fila, nunca safeDelete() para no destruir archivos compartidos.
                    $galleryImage->delete();
                }

                $ownGallery->update(['image_id' => null]);
            }

            return;
        }

        if (! $ownGallery instanceof Gallery) {
            $ownGallery = Gallery::query()->create([
                'user_id' => $actor->id,
                'image_id' => $items[0]['file_id'],
                'name' => Str::limit($content->title, 500, ''),
                'description' => null,
                'aspect_ratio' => GalleryAspectRatioEnum::Free,
            ]);

            $content->galleries()->attach($ownGallery->id, ['order' => 0]);
        } else {
            $ownGallery->update([
                'image_id' => $items[0]['file_id'],
                'name' => Str::limit($content->title, 500, ''),
                'aspect_ratio' => GalleryAspectRatioEnum::Free,
            ]);
        }

        $incomingIds = array_column($items, 'file_id');

        $obsoleteImages = GalleryImage::query()
            ->where('gallery_id', $ownGallery->id)
            ->whereNotIn('image_id', $incomingIds)
            ->get();

        foreach ($obsoleteImages as $galleryImage) {
            // Nunca safeDelete(): el binario en `files` puede estar compartido o usarse en Markdown.
            $galleryImage->delete();
        }

        foreach ($items as $item) {
            GalleryImage::query()->updateOrCreate(
                [
                    'gallery_id' => $ownGallery->id,
                    'image_id' => $item['file_id'],
                ],
                [
                    'order' => (int) $item['position'],
                    'caption' => $item['caption'],
                ],
            );
        }
    }

    /**
     * Localiza la galería vinculada exclusivamente a esta publicación mediante `galleryables`.
     */
    private function findExclusiveOwnGallery(Content $content): ?Gallery
    {
        $galleryId = $this->findExclusiveOwnGalleryId($content);

        return $galleryId !== null ? Gallery::query()->find($galleryId) : null;
    }

    /**
     * Devuelve el ID de la galería exclusiva de esta publicación en `galleryables`, si existe.
     */
    private function findExclusiveOwnGalleryId(Content $content): ?int
    {
        $morphClass = $content->getMorphClass();

        $id = Gallery::query()
            ->whereExists(static function ($query) use ($content, $morphClass): void {
                $query->select(DB::raw(1))
                    ->from('galleryables')
                    ->whereColumn('galleryables.gallery_id', 'galleries.id')
                    ->where('galleryables.galleryable_type', $morphClass)
                    ->where('galleryables.galleryable_id', $content->id);
            })
            ->whereNotExists(static function ($query) use ($content, $morphClass): void {
                $query->select(DB::raw(1))
                    ->from('galleryables')
                    ->whereColumn('galleryables.gallery_id', 'galleries.id')
                    ->where(static function ($sub) use ($content, $morphClass): void {
                        $sub->where('galleryables.galleryable_type', '!=', $morphClass)
                            ->orWhere('galleryables.galleryable_id', '!=', $content->id);
                    });
            })
            ->orderBy('galleries.id')
            ->value('galleries.id');

        return $id !== null ? (int) $id : null;
    }

    /**
     * Sincroniza `content_metadata` (`youtube_url` normalizado y `extra.metadata.*`)
     * usando `withTrashed()->firstOrNew(...)`.
     */
    private function syncMetadata(Content $content, ContentEntryData $data, bool $isPatch): void
    {
        $hasYoutube = ! $isPatch || $data->hasField('youtube_url');
        $rawExtraMeta = is_array($data->extra['metadata'] ?? null) ? $data->extra['metadata'] : [];
        $hasExtraMeta = $data->hasExtraField('metadata');

        if (! $hasYoutube && ! $hasExtraMeta) {
            return;
        }

        $metadata = ContentMetadata::withTrashed()->firstOrNew([
            'content_id' => $content->id,
        ]);

        if ($metadata->trashed()) {
            $metadata->restore();
        }

        $dirty = false;

        if ($hasYoutube) {
            $videoId = YouTubeUrl::extractVideoId($data->youtubeUrl);
            $metadata->youtube_video_id = $videoId;
            $metadata->youtube_video = $videoId !== null ? 'https://www.youtube.com/watch?v='.$videoId : null;
            $dirty = true;
        }

        if (! $isPatch || $hasExtraMeta) {
            foreach (['web', 'telegram_channel', 'youtube_channel', 'gitlab', 'github', 'mastodon', 'twitter'] as $field) {
                if ($hasExtraMeta && array_key_exists($field, $rawExtraMeta)) {
                    $value = $rawExtraMeta[$field];
                    $metadata->{$field} = is_string($value) && trim($value) !== '' ? trim($value) : null;
                    $dirty = true;
                } elseif (! $isPatch) {
                    $metadata->{$field} = null;
                    $dirty = true;
                }
            }
        }

        if ($dirty && ($metadata->exists || $this->metadataHasAnyValue($metadata))) {
            $metadata->save();
        }
    }

    private function metadataHasAnyValue(ContentMetadata $metadata): bool
    {
        foreach (['web', 'telegram_channel', 'youtube_channel', 'youtube_video', 'youtube_video_id', 'gitlab', 'github', 'mastodon', 'twitter'] as $field) {
            if (filled($metadata->{$field})) {
                return true;
            }
        }

        return false;
    }

    /**
     * Sincroniza `content_seo` usando `withTrashed()->firstOrNew(...)`, respetando en PATCH
     * las subclaves SEO que no hayan sido enviadas.
     */
    private function syncSeo(Content $content, ContentEntryData $data, ?int $previousCoverId, bool $isPatch): void
    {
        $rawExtraSeo = is_array($data->extra['seo'] ?? null) ? $data->extra['seo'] : [];
        $hasSeoBlock = $data->hasField('seo');
        $hasExtraSeo = $data->hasExtraField('seo');
        $hasCoverChange = ! $isPatch || $data->hasField('cover_file_id');

        if ($isPatch && ! $hasSeoBlock && ! $hasExtraSeo && ! $hasCoverChange) {
            return;
        }

        $seo = ContentSeo::withTrashed()->firstOrNew([
            'content_id' => $content->id,
        ]);

        if ($seo->trashed()) {
            $seo->restore();
        }

        if (! $isPatch) {
            $seo->og_title = Str::limit($data->seoTitle ?? $content->title, 255, '');
            $fallbackDesc = $content->excerpt !== null ? Str::limit($content->excerpt, 255, '') : null;
            $seo->description = $data->seoDescription !== null
                ? Str::limit($data->seoDescription, 255, '')
                : $fallbackDesc;
            $keywords = $data->resolvedSeoKeywords();
            $seo->keywords = $keywords !== null ? Str::limit($keywords, 511, '') : null;
        } else {
            if ($data->hasSeoField('title')) {
                $seo->og_title = $data->seoTitle !== null ? Str::limit($data->seoTitle, 255, '') : null;
            }

            if ($data->hasSeoField('description')) {
                $seo->description = $data->seoDescription !== null ? Str::limit($data->seoDescription, 255, '') : null;
            }

            if ($data->hasSeoField('keywords')) {
                $seo->keywords = $data->seoKeywords !== null ? Str::limit($data->seoKeywords, 511, '') : null;
            }
        }

        // Imagen SEO: si se envía explícitamente en `extra.seo.image_id`, manda esa;
        // en caso contrario, si el SEO no tiene imagen propia (o apuntaba a la portada anterior),
        // se sincroniza con `contents.image_id`.
        if ($hasExtraSeo && array_key_exists('image_id', $rawExtraSeo)) {
            $seo->image_id = $rawExtraSeo['image_id'] !== null ? (int) $rawExtraSeo['image_id'] : null;
        } elseif ($hasCoverChange && ($seo->image_id === null || ($previousCoverId !== null && (int) $seo->image_id === $previousCoverId))) {
            $seo->image_id = $content->image_id;
        }

        if ($hasExtraSeo) {
            foreach (['image_alt', 'revisit_after', 'robots', 'twitter_card', 'twitter_creator'] as $nullableField) {
                if (array_key_exists($nullableField, $rawExtraSeo)) {
                    $value = $rawExtraSeo[$nullableField];
                    $seo->{$nullableField} = is_string($value) && trim($value) !== '' ? trim($value) : null;
                }
            }

            // Columnas NOT NULL en PostgreSQL con valor por defecto.
            if (array_key_exists('distribution', $rawExtraSeo) && is_string($rawExtraSeo['distribution']) && trim($rawExtraSeo['distribution']) !== '') {
                $seo->distribution = trim($rawExtraSeo['distribution']);
            }
            if (array_key_exists('og_type', $rawExtraSeo) && is_string($rawExtraSeo['og_type']) && trim($rawExtraSeo['og_type']) !== '') {
                $seo->og_type = trim($rawExtraSeo['og_type']);
            }
        }

        $seo->save();
    }

    /**
     * Aplica campos del bloque `extra` que viven directamente en `contents`.
     */
    private function applyExtraContentAttributes(Content $content, ContentEntryData $data, bool $isPatch): void
    {
        $extra = $data->extra;

        if ($data->hasExtraField('visibility') && is_array($extra['visibility'] ?? null)) {
            foreach (self::VISIBILITY_MAP as $key => $column) {
                if (array_key_exists($key, $extra['visibility']) && $extra['visibility'][$key] !== null) {
                    $content->{$column} = (bool) $extra['visibility'][$key];
                }
            }
        }

        if ($data->hasExtraField('comments') && is_array($extra['comments'] ?? null)) {
            if (array_key_exists('enabled', $extra['comments']) && $extra['comments']['enabled'] !== null) {
                $content->is_comment_enabled = (bool) $extra['comments']['enabled'];
            }
            if (array_key_exists('anonymous', $extra['comments']) && $extra['comments']['anonymous'] !== null) {
                $content->is_comment_anonymous = (bool) $extra['comments']['anonymous'];
            }
        }

        if ($data->hasExtraField('is_obsolete') && $extra['is_obsolete'] !== null) {
            $content->is_obsolete = (bool) $extra['is_obsolete'];
        } elseif (! $isPatch) {
            $content->is_obsolete = (bool) ($extra['is_obsolete'] ?? false);
        }

        if ($data->hasExtraField('scheduled_at')) {
            $content->scheduled_at = ContentEntryData::parseUtcDate($extra['scheduled_at'] ?? null);
        }
    }

    /**
     * Aplica `created_at` y `updated_at` normalizados a UTC al final de la transacción,
     * después de que `TouchesContent` haya ejecutado sus actualizaciones de hijos.
     */
    private function applyExplicitTimestamps(Content $content, ContentEntryData $data, bool $isPatch): void
    {
        $updates = [];

        if ($data->createdAt !== null && (! $isPatch || $data->hasField('created_at'))) {
            $updates['created_at'] = $data->createdAt->copy()->utc();
        }

        if ($data->updatedAt !== null && (! $isPatch || $data->hasField('updated_at'))) {
            $updates['updated_at'] = $data->updatedAt->copy()->utc();
        }

        if ($updates !== []) {
            DB::table('contents')->where('id', $content->id)->update($updates);
        }
    }

    /**
     * Carga los ficheros activos (`unused_since IS NULL`) vinculados al contenido en `content_files`.
     *
     * @return Collection<int, File>
     */
    private function loadActiveInlineFiles(Content $content): Collection
    {
        $fileIds = ContentFile::query()
            ->where('content_id', $content->id)
            ->whereNull('unused_since')
            ->orderBy('id')
            ->pluck('file_id')
            ->filter()
            ->map(static fn ($id): int => (int) $id)
            ->unique()
            ->values()
            ->all();

        if ($fileIds === []) {
            return collect();
        }

        $filesById = File::query()
            ->with(['fileType', 'thumbnails'])
            ->whereIn('id', $fileIds)
            ->get()
            ->keyBy('id');

        return collect($fileIds)
            ->map(static fn (int $id): ?File => $filesById->get($id))
            ->filter()
            ->values();
    }

    /**
     * Resuelve el registro de `content_available_types` asociado a esta colección.
     */
    private function resolveAvailableType(bool $required): ?ContentAvailableType
    {
        $type = ContentAvailableType::query()
            ->where('slug', $this->typeSlug)
            ->first();

        if ($type === null && $required) {
            throw new RuntimeException("Falta el tipo «{$this->typeSlug}» en content_available_types. Ejecuta ContentAvailableTypesSeeder.");
        }

        return $type;
    }

    /**
     * Calcula la URL pública canónica en la API V2 de lectura del contenido.
     */
    private function publicUrl(Content $record): string
    {
        $platformSlug = $record->platform?->slug;

        if ($platformSlug === null || $platformSlug === '') {
            return '';
        }

        return route('api.v2.platforms.contents.show', [
            'platform' => $platformSlug,
            'content' => $record->slug,
        ]);
    }

    /**
     * Sanitizador Symfony HTML de defensa en profundidad para el HTML generado desde Markdown.
     */
    private function servedHtmlSanitizer(): HtmlSanitizer
    {
        if ($this->servedHtmlSanitizer instanceof HtmlSanitizer) {
            return $this->servedHtmlSanitizer;
        }

        $config = (new HtmlSanitizerConfig)
            ->defaultAction(HtmlSanitizerAction::Block)
            ->withMaxInputLength(-1)
            ->allowElement('h1', ['id'])
            ->allowElement('h2', ['id'])
            ->allowElement('h3', ['id'])
            ->allowElement('h4', ['id'])
            ->allowElement('h5', ['id'])
            ->allowElement('h6', ['id'])
            ->allowElement('p')
            ->allowElement('br')
            ->allowElement('hr')
            ->allowElement('blockquote')
            ->allowElement('pre')
            ->allowElement('code', ['class'])
            ->allowElement('ul')
            ->allowElement('ol', ['start'])
            ->allowElement('li')
            ->allowElement('strong')
            ->allowElement('b')
            ->allowElement('em')
            ->allowElement('i')
            ->allowElement('u')
            ->allowElement('s')
            ->allowElement('del')
            ->allowElement('mark', ['class'])
            ->allowElement('a', ['href', 'title', 'target', 'rel'])
            ->allowElement('img', ['src', 'alt', 'title', 'width', 'height'])
            ->allowElement('table')
            ->allowElement('thead')
            ->allowElement('tbody')
            ->allowElement('tfoot')
            ->allowElement('tr')
            ->allowElement('th', ['align', 'colspan', 'rowspan'])
            ->allowElement('td', ['align', 'colspan', 'rowspan'])
            ->allowElement('input', ['type', 'checked', 'disabled'])
            ->allowLinkSchemes(['http', 'https', 'mailto'])
            ->allowMediaSchemes(['http', 'https'])
            ->allowRelativeLinks()
            ->allowRelativeMedias();

        foreach (self::DROPPED_HTML_TAGS as $tag) {
            $config = $config->dropElement($tag);
        }

        return $this->servedHtmlSanitizer = new HtmlSanitizer($config);
    }

    /**
     * Neutraliza esquemas de URL peligrosos (`javascript:`, `vbscript:`, `data:`, etc.)
     * en enlaces e imágenes nativos de Markdown para que tampoco persistan en
     * `content_page_raw` ni en la respuesta `GET`, respetando bloques y spans de código.
     *
     * @throws ValidationException si tras el saneado permanece algún enlace o imagen con esquema prohibido.
     */
    private function sanitizeMarkdownUnsafeUrls(string $markdown): string
    {
        if ($markdown === '') {
            return $markdown;
        }

        $inspection = $this->inspectMarkdownLinks($markdown);
        if (! $inspection['has_unsafe']) {
            return $markdown;
        }

        $normalized = str_replace(["\r\n", "\r"], "\n", $markdown);
        $lines = explode("\n", $normalized);
        $codeRanges = $inspection['code_ranges'];

        foreach ($lines as $index => $line) {
            $lineNumber = $index + 1;
            if ($this->isLineInRanges($lineNumber, $codeRanges)) {
                continue;
            }

            // Proteger código inline (`...`) para no alterar ejemplos técnicos.
            /** @var array<string, string> $codeSpans */
            $codeSpans = [];
            $working = (string) preg_replace_callback(
                '/(`+)(.+?)\1/',
                static function (array $match) use (&$codeSpans): string {
                    $token = "\x00CODESPAN".count($codeSpans)."\x00";
                    $codeSpans[$token] = $match[0];

                    return $token;
                },
                $line,
            );

            // 1. Definiciones de referencia `[ref]: javascript:...`
            if (preg_match('/^([ ]{0,3}\[[^\]]+\]:[ \t]*)(?:<([^>\n]+)>|([^\s]+))/', $working, $refMatch) === 1) {
                $refUrl = $refMatch[2] !== '' ? $refMatch[2] : ($refMatch[3] ?? '');
                if ($this->isUnsafeMarkdownUrl($refUrl, isImage: false)) {
                    $lines[$index] = '';

                    continue;
                }
            }

            // 2. Enlaces e imágenes inline `[texto](url)` / `![alt](url)` (admite paréntesis balanceados).
            $working = (string) preg_replace_callback(
                '/(!?\[(?:[^\[\]]|\[[^\]]*\])*\]\()\s*(?:<([^>\n]+)>|((?:\([^()\s]*\)|[^()\s])+))(?:\s+(?:"[^"]*"|\'[^\']*\'|\([^)]*\)))?\s*\)/',
                function (array $match): string {
                    $isImage = str_starts_with($match[1], '!');
                    $url = $match[2] !== '' ? $match[2] : ($match[3] ?? '');

                    if ($this->isUnsafeMarkdownUrl($url, isImage: $isImage)) {
                        return $match[1].')';
                    }

                    return $match[0];
                },
                $working,
            );

            // 3. Autoenlaces entre ángulos `<javascript:...>`
            $working = (string) preg_replace_callback(
                '/<([a-zA-Z][a-zA-Z0-9+.-]*:[^>\s]+)>/',
                function (array $match): string {
                    return $this->isUnsafeMarkdownUrl($match[1], isImage: false) ? '' : $match[0];
                },
                $working,
            );

            if ($codeSpans !== []) {
                $working = strtr($working, $codeSpans);
            }

            $lines[$index] = $working;
        }

        $cleaned = implode("\n", $lines);

        // Verificación final sobre el AST real de CommonMark para evitar evasiones multilínea.
        if ($this->inspectMarkdownLinks($cleaned)['has_unsafe']) {
            throw ValidationException::withMessages([
                'content' => 'El Markdown contiene enlaces o imágenes con esquemas de URL no permitidos.',
            ]);
        }

        return $cleaned;
    }

    /**
     * Inspecciona el AST de CommonMark para detectar enlaces/imágenes con esquemas prohibidos
     * y registrar los rangos de líneas de bloques de código que no deben alterarse.
     *
     * @return array{has_unsafe: bool, code_ranges: list<array{0: int, 1: int}>}
     */
    private function inspectMarkdownLinks(string $markdown): array
    {
        $hasUnsafe = false;
        /** @var list<array{0: int, 1: int}> $codeRanges */
        $codeRanges = [];

        $walker = $this->formatConverter->parseMarkdown($markdown)->walker();
        while ($event = $walker->next()) {
            if (! $event->isEntering()) {
                continue;
            }

            $node = $event->getNode();

            if ($node instanceof FencedCode || $node instanceof IndentedCode) {
                $start = $node->getStartLine();
                if ($start !== null) {
                    $codeRanges[] = [$start, $node->getEndLine() ?? $start];
                }

                continue;
            }

            if ($node instanceof Link && $this->isUnsafeMarkdownUrl($node->getUrl(), isImage: false)) {
                $hasUnsafe = true;
            } elseif ($node instanceof Image && $this->isUnsafeMarkdownUrl($node->getUrl(), isImage: true)) {
                $hasUnsafe = true;
            }
        }

        return [
            'has_unsafe' => $hasUnsafe,
            'code_ranges' => $codeRanges,
        ];
    }

    /**
     * Comprueba si una URL de Markdown utiliza un esquema no permitido.
     */
    private function isUnsafeMarkdownUrl(string $url, bool $isImage): bool
    {
        $decoded = html_entity_decode($url, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $normalized = (string) preg_replace('/[\x00-\x20\x7F]+/', '', $decoded);

        if ($normalized === '') {
            return false;
        }

        if (preg_match('/^([a-z][a-z0-9+.-]*):/i', $normalized, $match) !== 1) {
            return false;
        }

        $scheme = strtolower($match[1]);
        $allowed = $isImage ? ['http', 'https'] : ['http', 'https', 'mailto'];

        return ! in_array($scheme, $allowed, true);
    }

    /**
     * @param  list<array{0: int, 1: int}>  $ranges
     */
    private function isLineInRanges(int $lineNumber, array $ranges): bool
    {
        foreach ($ranges as [$start, $end]) {
            if ($lineNumber >= $start && $lineNumber <= $end) {
                return true;
            }
        }

        return false;
    }
}
