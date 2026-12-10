<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Content\V2;

use App\Contracts\ContentCollectionHandler;
use App\DTOs\ContentEntryData;
use App\Exceptions\ContentPageLockedException;
use App\Http\Controllers\Api\V2\BaseApiController;
use App\Http\Requests\Api\Content\V2\StoreContentEntryRequest;
use App\Http\Requests\Api\Content\V2\UpdateContentEntryRequest;
use App\Models\Content\Content;
use App\Models\Platform;
use App\Models\User;
use App\Services\ContentIngestion\ContentIngestionRegistry;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Validation\Rule;

/**
 * Controlador API V2 para descubrir colecciones y plataformas e ingerir, consultar,
 * actualizar y eliminar contenidos editoriales en Markdown nativo (`/api/v2/content/*`).
 *
 * @group Ingesta de Contenidos
 *
 * @authenticated
 */
class ContentIngestionApiController extends BaseApiController
{
    public function __construct(
        private readonly ContentIngestionRegistry $registry,
    ) {}

    /**
     * Descubre las colecciones habilitadas, sus alias, el idioma soportado (`es`)
     * y las plataformas disponibles para el parámetro obligatorio `platform`.
     *
     * @response 200 scenario="Colecciones y plataformas activas" {"success":true,"message":"Operación exitosa","data":{"collections":[{"key":"blog","label":"Blog / Artículos","type_slug":"blog","aliases":["posts"],"content_format":"markdown","supports_translations":false,"available_locales":["es"],"requires_platform":true}],"platforms":[{"slug":"portfolio","name":"Portfolio"}]}}
     */
    public function collections(): JsonResponse
    {
        return $this->successResponse($this->registry->describe());
    }

    /**
     * Lista de forma paginada las entradas de la colección indicada para una plataforma
     * obligatoria (incluyendo borradores e inactivas) con filtros incrementales.
     *
     * @urlParam collection string required Colección destino o alias: cualquier tipo existente en `content_available_types` (p. ej. `blog`/`posts`, `guides`/`guide`, `pages`/`page`, `projects`/`project`, `news`/`new`, `documentation`/`docs`, `sections`, `devices`, `products`, `advertising`, `sponsored` o cualquier tipo nuevo creado en BD). Example: guides
     *
     * @queryParam platform string required Slug de la plataforma destino (sin valor por defecto). Example: portfolio
     * @queryParam per_page int Elementos por página (1 a 100, por defecto 25). Example: 25
     * @queryParam status string Filtrar por estado (`draft`, `programmed`, `scheduled`, `published`, `not-published`, `copyright-protected`, `to-remove`). Example: draft
     * @queryParam locale string Idioma (`es`). Example: es
     * @queryParam updated_since string Fecha ISO 8601 mínima de `updated_at` (normalizada a UTC). Example: 2026-12-01T00:00:00Z
     * @queryParam q string Búsqueda parcial por slug o título. Example: lora
     *
     * @response 200 scenario="Listado paginado" {"success":true,"message":"Operación exitosa","data":[{"collection":"blog","platform":{"id":1,"slug":"portfolio","name":"Portfolio"},"id":10,"slug":"guia-antenas-lora","type":"blog","locale":"es","available_locales":["es"],"title":"Guía práctica de antenas LoRa","status":"draft","is_active":true,"featured":false,"is_obsolete":false,"public_url":"https://api.raupulus.dev/api/v2/platforms/portfolio/contents/guia-antenas-lora","scheduled_at":null,"published_at":null,"created_at":"2026-12-07T09:00:00.000000Z","updated_at":"2026-12-07T09:00:00.000000Z"}],"meta":{"total":1,"per_page":25,"current_page":1,"last_page":1,"from":1,"to":1}}
     * @response 404 scenario="Colección no registrada" {"success":false,"message":"La colección solicitada no está registrada en esta instancia."}
     * @response 422 scenario="Falta platform o filtros inválidos" {"success":false,"message":"Los datos proporcionados no son válidos.","errors":{"platform":["El parámetro platform es obligatorio."]}}
     */
    public function index(Request $request, string $collection): JsonResponse
    {
        $handler = $this->resolveCollection($collection);
        if ($handler === null) {
            return $this->notFoundResponse(__('api.content_collection_not_found'));
        }

        $availableLocales = (array) config('content_ingestion.available_locales', ['es']);

        $validated = $request->validate([
            'platform' => ['required', 'string', 'max:255', Rule::exists('platforms', 'slug')->whereNull('deleted_at')],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
            'status' => ['nullable', 'string', Rule::in(ContentEntryData::acceptedStatusValues())],
            'locale' => ['nullable', 'string', Rule::in($availableLocales)],
            'updated_since' => ['nullable', 'date'],
            'q' => ['nullable', 'string', 'max:120'],
        ], [
            'platform.required' => 'El parámetro platform es obligatorio.',
            'platform.exists' => 'La plataforma especificada no existe.',
            'locale.in' => 'El idioma solicitado no está soportado; el único idioma disponible es «es».',
        ]);

        /** @var Platform $platform */
        $platform = Platform::query()->where('slug', (string) $validated['platform'])->firstOrFail();

        /** @var User $actor */
        $actor = $request->user();

        $paginator = $handler->paginate($platform, $actor, [
            'status' => isset($validated['status']) ? (string) $validated['status'] : null,
            'locale' => isset($validated['locale']) ? (string) $validated['locale'] : null,
            'updated_since' => ContentEntryData::parseUtcDate($validated['updated_since'] ?? null),
            'q' => isset($validated['q']) ? (string) $validated['q'] : null,
            'per_page' => isset($validated['per_page']) ? (int) $validated['per_page'] : 25,
        ]);

        $items = array_map(
            static fn (Content $record): array => $handler->toSummaryArray($record, $request),
            $paginator->items(),
        );

        $mappedPaginator = new LengthAwarePaginator(
            items: $items,
            total: $paginator->total(),
            perPage: $paginator->perPage(),
            currentPage: $paginator->currentPage(),
            options: ['path' => $request->url(), 'query' => $request->query()],
        );

        return $this->paginatedResponse($mappedPaginator);
    }

    /**
     * Consulta una entrada por colección, slug y plataforma obligatoria (incluyendo borradores e inactivas).
     *
     * @urlParam collection string required Colección destino o alias. Example: blog
     * @urlParam slug string required Slug de la entrada. Example: guia-antenas-lora
     *
     * @queryParam platform string required Slug de la plataforma destino. Example: portfolio
     * @queryParam locale string Idioma (`es`). Example: es
     *
     * @response 200 scenario="Detalle de entrada" {"success":true,"message":"Operación exitosa","data":{"collection":"blog","platform":{"id":1,"slug":"portfolio","name":"Portfolio"},"id":10,"slug":"guia-antenas-lora","type":"blog","locale":"es","available_locales":["es"],"title":"Guía práctica de antenas LoRa","description":"Resumen conciso.","content":"## Introducción\n\nContenido en **Markdown**.","status":"draft","is_active":true,"featured":false,"is_obsolete":false,"public_url":"https://api.raupulus.dev/api/v2/platforms/portfolio/contents/guia-antenas-lora","youtube_url":null,"youtube_embed_url":null,"cover":null,"gallery":[],"inline_files":[],"categories":[],"tags":[],"technologies":[],"seo":{"title":"Guía práctica de antenas LoRa","description":"Resumen conciso.","keywords":null,"image_id":null,"image_alt":null,"distribution":"global","revisit_after":"7 days","robots":"index, follow","og_type":"website","twitter_card":"summary","twitter_creator":null},"metadata":{"web":null,"telegram_channel":null,"youtube_channel":null,"youtube_video":null,"youtube_video_id":null,"gitlab":null,"github":null,"mastodon":null,"twitter":null},"visibility":{"home":false,"menu":false,"footer":false,"sidebar":false,"search":true,"archive":false,"rss":false,"sitemap":false,"sitemap_news":false},"comments":{"enabled":false,"anonymous":false},"scheduled_at":null,"published_at":null,"created_at":"2026-12-07T09:00:00.000000Z","updated_at":"2026-12-07T09:00:00.000000Z"}}
     * @response 403 scenario="Sin permisos (Admin sobre contenido de SuperAdmin)" {"success":false,"message":"No autorizado para realizar esta acción"}
     * @response 404 scenario="Colección o entrada no encontrada" {"success":false,"message":"Recurso no encontrado"}
     * @response 422 scenario="Falta platform o locale inválido" {"success":false,"message":"Los datos proporcionados no son válidos.","errors":{"platform":["El parámetro platform es obligatorio."]}}
     */
    public function show(Request $request, string $collection, string $slug): JsonResponse
    {
        $handler = $this->resolveCollection($collection);
        if ($handler === null) {
            return $this->notFoundResponse(__('api.content_collection_not_found'));
        }

        $availableLocales = (array) config('content_ingestion.available_locales', ['es']);

        $validated = $request->validate([
            'platform' => ['required', 'string', 'max:255', Rule::exists('platforms', 'slug')->whereNull('deleted_at')],
            'locale' => ['nullable', 'string', Rule::in($availableLocales)],
        ], [
            'platform.required' => 'El parámetro platform es obligatorio.',
            'platform.exists' => 'La plataforma especificada no existe.',
            'locale.in' => 'El idioma solicitado no está soportado; el único idioma disponible es «es».',
        ]);

        /** @var Platform $platform */
        $platform = Platform::query()->where('slug', (string) $validated['platform'])->firstOrFail();

        $record = $handler->findBySlug($platform, $slug);
        if ($record === null) {
            return $this->notFoundResponse(__('api.not_found'));
        }

        /** @var User $actor */
        $actor = $request->user();
        if (! $actor->can('view', $record)) {
            return $this->forbiddenResponse(__('api.forbidden'));
        }

        return $this->successResponse($handler->toResponseArray($record, $request));
    }

    /**
     * Crea una nueva entrada en la colección y plataforma indicadas.
     * Devuelve `409 Conflict` si el slug ya existe en esa plataforma (incluso en papelera).
     *
     * @urlParam collection string required Colección destino o alias. Example: blog
     *
     * @response 201 scenario="Contenido creado" {"success":true,"message":"Contenido creado correctamente.","data":{"collection":"blog","platform":{"id":1,"slug":"portfolio","name":"Portfolio"},"id":10,"slug":"guia-antenas-lora","type":"blog","locale":"es","available_locales":["es"],"title":"Guía práctica de antenas LoRa","description":"Resumen conciso.","content":"## Introducción\n\nContenido en **Markdown**.","status":"draft","is_active":true,"featured":false,"is_obsolete":false,"public_url":"https://api.raupulus.dev/api/v2/platforms/portfolio/contents/guia-antenas-lora","youtube_url":null,"youtube_embed_url":null,"cover":null,"gallery":[],"inline_files":[],"categories":[],"tags":[],"technologies":[],"seo":{"title":"Guía práctica de antenas LoRa","description":"Resumen conciso.","keywords":null,"image_id":null,"image_alt":null,"distribution":"global","revisit_after":"7 days","robots":"index, follow","og_type":"website","twitter_card":"summary","twitter_creator":null},"metadata":{"web":null,"telegram_channel":null,"youtube_channel":null,"youtube_video":null,"youtube_video_id":null,"gitlab":null,"github":null,"mastodon":null,"twitter":null},"visibility":{"home":false,"menu":false,"footer":false,"sidebar":false,"search":true,"archive":false,"rss":false,"sitemap":false,"sitemap_news":false},"comments":{"enabled":false,"anonymous":false},"scheduled_at":null,"published_at":null,"created_at":"2026-12-07T09:00:00.000000Z","updated_at":"2026-12-07T09:00:00.000000Z"}}
     * @response 409 scenario="Slug duplicado en la plataforma" {"success":false,"message":"Ya existe un contenido con ese slug en la plataforma indicada."}
     * @response 422 scenario="Datos inválidos" {"success":false,"message":"Los datos proporcionados no son válidos.","errors":{"platform":["El parámetro platform es obligatorio."]}}
     */
    public function store(StoreContentEntryRequest $request, string $collection): JsonResponse
    {
        $handler = $this->resolveCollection($collection);
        if ($handler === null) {
            return $this->notFoundResponse(__('api.content_collection_not_found'));
        }

        $dto = $request->toDto();

        /** @var Platform $platform */
        $platform = Platform::query()->where('slug', $dto->platformSlug)->firstOrFail();

        /** @var User $actor */
        $actor = $request->user();
        if (! $actor->can('createIn', [Content::class, $platform->id])) {
            return $this->forbiddenResponse(__('api.forbidden'));
        }

        if ($dto->slug !== null && $handler->slugExistsInPlatform($platform, $dto->slug)) {
            return $this->conflictResponse(__('api.content_conflict'));
        }

        try {
            $record = $handler->create($platform, $dto, $actor);
        } catch (UniqueConstraintViolationException) {
            return $this->conflictResponse(__('api.content_conflict'));
        } catch (ContentPageLockedException $e) {
            return $this->conflictResponse($e->getMessage() ?: __('api.content_page_locked'));
        }

        $location = route('api.v2.content.show', [
            'collection' => $handler->key(),
            'slug' => $record->slug,
            'platform' => $platform->slug,
        ]);

        return $this->createdResponse(
            data: $handler->toResponseArray($record, $request),
            message: __('api.content_created'),
            location: $location,
        );
    }

    /**
     * Actualiza una entrada existente (`PUT` actualización completa o `PATCH` actualización parcial
     * sin pisar subclaves SEO omitidas ni degradar `status` si llega `null`).
     *
     * @urlParam collection string required Colección destino o alias. Example: blog
     * @urlParam slug string required Slug de la entrada existente. Example: guia-antenas-lora
     *
     * @response 200 scenario="Contenido actualizado" {"success":true,"message":"Contenido actualizado correctamente.","data":{"collection":"blog","platform":{"id":1,"slug":"portfolio","name":"Portfolio"},"id":10,"slug":"guia-antenas-lora","type":"blog","locale":"es","available_locales":["es"],"title":"Guía actualizada","description":"Resumen actualizado.","content":"## Introducción\n\nContenido actualizado.","status":"published","is_active":true,"featured":true,"is_obsolete":false,"public_url":"https://api.raupulus.dev/api/v2/platforms/portfolio/contents/guia-antenas-lora","youtube_url":null,"youtube_embed_url":null,"cover":null,"gallery":[],"inline_files":[],"categories":[],"tags":[],"technologies":[],"seo":{"title":"Guía actualizada","description":"Resumen actualizado.","keywords":null,"image_id":null,"image_alt":null,"distribution":"global","revisit_after":"7 days","robots":"index, follow","og_type":"website","twitter_card":"summary","twitter_creator":null},"metadata":{"web":null,"telegram_channel":null,"youtube_channel":null,"youtube_video":null,"youtube_video_id":null,"gitlab":null,"github":null,"mastodon":null,"twitter":null},"visibility":{"home":false,"menu":false,"footer":false,"sidebar":false,"search":true,"archive":false,"rss":false,"sitemap":false,"sitemap_news":false},"comments":{"enabled":false,"anonymous":false},"scheduled_at":null,"published_at":"2026-12-07T09:05:00.000000Z","created_at":"2026-12-07T09:00:00.000000Z","updated_at":"2026-12-07T09:05:00.000000Z"}}
     * @response 403 scenario="Sin permisos sobre la entrada" {"success":false,"message":"No autorizado para realizar esta acción"}
     * @response 404 scenario="Colección o entrada no encontrada" {"success":false,"message":"Recurso no encontrado"}
     * @response 409 scenario="Página bloqueada por otro editor" {"success":false,"message":"La página está bloqueada por otro editor en este momento."}
     * @response 422 scenario="Validación o transición de estado inválida" {"success":false,"message":"Los datos proporcionados no son válidos.","errors":{"status_id":["Un contenido publicado no cambia de estado. Para retirarlo de las webs, desmarca «Activo»; para quitarlo del todo, elimínalo."]}}
     */
    public function update(UpdateContentEntryRequest $request, string $collection, string $slug): JsonResponse
    {
        $handler = $this->resolveCollection($collection);
        if ($handler === null) {
            return $this->notFoundResponse(__('api.content_collection_not_found'));
        }

        $dto = $request->toDto();

        /** @var Platform $platform */
        $platform = Platform::query()->where('slug', $dto->platformSlug)->firstOrFail();

        $record = $handler->findBySlug($platform, $slug);
        if ($record === null) {
            return $this->notFoundResponse(__('api.not_found'));
        }

        /** @var User $actor */
        $actor = $request->user();
        if (! $actor->can('update', $record)) {
            return $this->forbiddenResponse(__('api.forbidden'));
        }

        try {
            $updated = $handler->update(
                record: $record,
                data: $dto,
                actor: $actor,
                isPatch: $request->isMethod('PATCH'),
            );
        } catch (ContentPageLockedException $e) {
            return $this->conflictResponse($e->getMessage() ?: __('api.content_page_locked'));
        }

        return $this->successResponse(
            data: $handler->toResponseArray($updated, $request),
            message: __('api.content_updated'),
        );
    }

    /**
     * Elimina lógicamente (`SoftDeletes`) la entrada indicada para la plataforma obligatoria.
     *
     * @urlParam collection string required Colección destino o alias. Example: blog
     * @urlParam slug string required Slug de la entrada a eliminar. Example: guia-antenas-lora
     *
     * @queryParam platform string required Slug de la plataforma destino. Example: portfolio
     *
     * @response 204 scenario="Entrada eliminada" {}
     * @response 403 scenario="Sin permisos sobre la entrada" {"success":false,"message":"No autorizado para realizar esta acción"}
     * @response 404 scenario="Entrada no encontrada" {"success":false,"message":"Recurso no encontrado"}
     * @response 422 scenario="Falta platform" {"success":false,"message":"Los datos proporcionados no son válidos.","errors":{"platform":["El parámetro platform es obligatorio."]}}
     */
    public function destroy(Request $request, string $collection, string $slug): JsonResponse
    {
        $handler = $this->resolveCollection($collection);
        if ($handler === null) {
            return $this->notFoundResponse(__('api.content_collection_not_found'));
        }

        $validated = $request->validate([
            'platform' => ['required', 'string', 'max:255', Rule::exists('platforms', 'slug')->whereNull('deleted_at')],
        ], [
            'platform.required' => 'El parámetro platform es obligatorio.',
            'platform.exists' => 'La plataforma especificada no existe.',
        ]);

        /** @var Platform $platform */
        $platform = Platform::query()->where('slug', (string) $validated['platform'])->firstOrFail();

        $record = $handler->findBySlug($platform, $slug);
        if ($record === null) {
            return $this->notFoundResponse(__('api.not_found'));
        }

        /** @var User $actor */
        $actor = $request->user();
        if (! $actor->can('delete', $record)) {
            return $this->forbiddenResponse(__('api.forbidden'));
        }

        $handler->delete($record);

        return $this->deletedResponse();
    }

    private function resolveCollection(string $collection): ?ContentCollectionHandler
    {
        return $this->registry->resolve($collection);
    }
}
