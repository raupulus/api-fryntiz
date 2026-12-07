<?php

declare(strict_types=1);

namespace App\Http\Resources\V2\ContentIngestion;

use App\Models\Content\Content;
use App\Models\Content\ContentCategory;
use App\Models\Content\ContentTag;
use App\Models\File;
use App\Models\Gallery;
use App\Models\GalleryImage;
use App\Models\Technology;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Collection;

/**
 * Resource V2 para respuestas de detalle de la API de ingesta (`/api/v2/content/{collection}/{slug}`).
 *
 * Lee únicamente relaciones previamente cargadas para cumplir `Model::preventLazyLoading()`.
 *
 * @mixin Content
 */
class ContentIngestionEntryResource extends JsonResource
{
    /**
     * @param  Collection<int, File>  $inlineFiles
     */
    public function __construct(
        Content $resource,
        private readonly string $collectionKey,
        private readonly string $publicUrl,
        private readonly string $markdownContent,
        private readonly Collection $inlineFiles,
        private readonly ?Gallery $primaryGallery = null,
    ) {
        parent::__construct($resource);
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Content $model */
        $model = $this->resource;
        $locale = (string) config('content_ingestion.locale', 'es');
        $availableLocales = array_values(array_map('strval', (array) config('content_ingestion.available_locales', ['es'])));

        $galleryItems = [];
        $primaryGallery = $this->primaryGallery ?? $model->galleries->first();
        if ($primaryGallery !== null) {
            foreach ($primaryGallery->images->sortBy('order')->values() as $galleryImage) {
                /** @var GalleryImage $galleryImage */
                if (! $galleryImage->image instanceof File) {
                    continue;
                }

                $media = (new ContentIngestionMediaResource($galleryImage->image))->resolve($request);
                $galleryItems[] = array_merge($media, [
                    'caption' => $galleryImage->caption,
                    'position' => (int) $galleryImage->order,
                ]);
            }
        }

        $categories = $model->categoriesJoin
            ->filter(static fn (ContentCategory $join): bool => $join->platformCategory !== null
                && (int) $join->platformCategory->platform_id === (int) $model->platform_id
                && $join->platformCategory->category !== null)
            ->sortByDesc(static fn (ContentCategory $join): int => $join->is_main ? 1 : 0)
            ->values()
            ->map(static fn (ContentCategory $join): array => [
                'id' => (int) $join->platformCategory->category->id,
                'slug' => $join->platformCategory->category->slug,
                'name' => $join->platformCategory->category->name,
                'parent_id' => $join->platformCategory->category->parent_id !== null
                    ? (int) $join->platformCategory->category->parent_id
                    : null,
                'is_main' => (bool) $join->is_main,
            ])
            ->all();

        $tags = $model->tagsJoin
            ->filter(static fn (ContentTag $join): bool => $join->platformTag !== null
                && (int) $join->platformTag->platform_id === (int) $model->platform_id
                && $join->platformTag->tag !== null)
            ->values()
            ->map(static fn (ContentTag $join): array => [
                'id' => (int) $join->platformTag->tag->id,
                'slug' => $join->platformTag->tag->slug,
                'name' => $join->platformTag->tag->name,
            ])
            ->all();

        $technologies = $model->technologies
            ->values()
            ->map(static fn (Technology $technology): array => [
                'id' => (int) $technology->id,
                'slug' => $technology->slug,
                'name' => $technology->name,
            ])
            ->all();

        return [
            'collection' => $this->collectionKey,
            'platform' => $model->platform === null ? null : [
                'id' => (int) $model->platform->id,
                'slug' => $model->platform->slug,
                'name' => $model->platform->title,
            ],
            'id' => (int) $model->id,
            'slug' => $model->slug,
            'type' => $model->type?->slug,
            'locale' => $locale,
            'available_locales' => $availableLocales,
            'title' => $model->title,
            'description' => $model->excerpt,
            'content' => $this->markdownContent,
            'status' => $model->statusEnum()?->slug(),
            'is_active' => (bool) $model->is_active,
            'featured' => (bool) $model->is_featured,
            'is_obsolete' => (bool) $model->is_obsolete,
            'public_url' => $this->publicUrl,
            'youtube_url' => $model->metadata?->youtube_video_url,
            'youtube_embed_url' => $model->metadata?->youtube_video_iframe_url,
            'cover' => $model->image !== null
                ? (new ContentIngestionMediaResource($model->image))->resolve($request)
                : null,
            'gallery' => $galleryItems,
            'inline_files' => $this->inlineFiles
                ->map(static fn (File $file): array => (new ContentIngestionMediaResource($file))->resolve($request))
                ->values()
                ->all(),
            'categories' => $categories,
            'tags' => $tags,
            'technologies' => $technologies,
            'seo' => [
                'title' => $model->seo?->og_title,
                'description' => $model->seo?->description,
                'keywords' => $model->seo?->keywords,
                'image_id' => $model->seo?->image_id !== null ? (int) $model->seo->image_id : null,
                'image_alt' => $model->seo?->image_alt,
                'distribution' => $model->seo?->distribution,
                'revisit_after' => $model->seo?->revisit_after,
                'robots' => $model->seo?->robots,
                'og_type' => $model->seo?->og_type,
                'twitter_card' => $model->seo?->twitter_card,
                'twitter_creator' => $model->seo?->twitter_creator,
            ],
            'metadata' => [
                'web' => $model->metadata?->web,
                'telegram_channel' => $model->metadata?->telegram_channel,
                'youtube_channel' => $model->metadata?->youtube_channel,
                'youtube_video' => $model->metadata?->youtube_video_url,
                'youtube_video_id' => $model->metadata?->youtube_video_id,
                'gitlab' => $model->metadata?->gitlab,
                'github' => $model->metadata?->github,
                'mastodon' => $model->metadata?->mastodon,
                'twitter' => $model->metadata?->twitter,
            ],
            'visibility' => [
                'home' => (bool) $model->is_visible_on_home,
                'menu' => (bool) $model->is_visible_on_menu,
                'footer' => (bool) $model->is_visible_on_footer,
                'sidebar' => (bool) $model->is_visible_on_sidebar,
                'search' => (bool) $model->is_visible_on_search,
                'archive' => (bool) $model->is_visible_on_archive,
                'rss' => (bool) $model->is_visible_on_rss,
                'sitemap' => (bool) $model->is_visible_on_sitemap,
                'sitemap_news' => (bool) $model->is_visible_on_sitemap_news,
            ],
            'comments' => [
                'enabled' => (bool) $model->is_comment_enabled,
                'anonymous' => (bool) $model->is_comment_anonymous,
            ],
            'scheduled_at' => $model->scheduled_at?->toISOString(),
            'published_at' => $model->published_at?->toISOString(),
            'created_at' => $model->created_at?->toISOString(),
            'updated_at' => $model->updated_at?->toISOString(),
        ];
    }
}
