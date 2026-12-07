<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\Content\V2;

use App\Contracts\ContentCollectionHandler;
use App\DTOs\ContentEntryData;
use App\Http\Requests\Api\BaseFormRequest;
use App\Models\File;
use App\Models\User;
use App\Rules\ValidContentFile;
use App\Services\Content\ContentApiService;
use App\Services\ContentIngestion\ContentIngestionRegistry;
use App\Support\YouTubeUrl;
use Illuminate\Validation\Rule;

/**
 * FormRequest base compartido para validar el contrato JSON de ingesta y actualización
 * de entradas en `/api/v2/content/{collection}`.
 */
abstract class BaseContentEntryRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Construye el DTO tipado a partir de la carga validada y los campos enviados.
     */
    public function toDto(): ContentEntryData
    {
        return ContentEntryData::fromValidated(
            validated: $this->validated(),
            rawInput: $this->all(),
        );
    }

    /**
     * Reglas compartidas del contrato de contenido, adaptadas a creación, PUT o PATCH.
     *
     * @return array<string, mixed>
     */
    protected function contractRules(bool $isCreate, bool $isPatch): array
    {
        $availableLocales = (array) config('content_ingestion.available_locales', ['es']);
        $requiredOrSometimes = $isPatch ? 'sometimes' : 'required';

        $actor = $this->user();
        $actorUser = $actor instanceof User ? $actor : null;
        $preloadedFiles = $this->preloadReferencedFiles();

        $rules = [
            'platform' => [
                'required',
                'string',
                'max:255',
                Rule::exists('platforms', 'slug')->whereNull('deleted_at'),
            ],
            'locale' => ['nullable', 'string', Rule::in($availableLocales)],
            'slug' => $isCreate
                ? [
                    'required',
                    'string',
                    'max:255',
                    'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                    Rule::notIn(ContentApiService::RESERVED_SLUGS),
                ]
                : [
                    'nullable',
                    'string',
                    'max:255',
                    'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                    Rule::notIn(ContentApiService::RESERVED_SLUGS),
                ],
            'title' => [$requiredOrSometimes, 'string', 'max:255'],
            'status' => ['nullable', 'string', Rule::in(ContentEntryData::acceptedStatusValues())],
            'is_active' => ['nullable', 'boolean'],
            'featured' => ['nullable', 'boolean'],
            'description' => ['nullable', 'string', 'max:1023'],
            'content' => [$requiredOrSometimes, 'string'],
            'category' => ['nullable', 'string', 'max:100'],
            'subcategory' => ['nullable', 'string', 'max:100'],
            'categories' => ['nullable', 'array', 'max:20'],
            'categories.*' => ['string', 'max:100'],
            'tag' => ['nullable', 'string', 'max:100'],
            'tags' => ['nullable', 'array', 'max:30'],
            'tags.*' => ['string', 'max:100'],
            'cover_file_id' => ['nullable', 'integer', new ValidContentFile($actorUser, requireImage: true, preloadedFiles: $preloadedFiles)],
            'inline_file_ids' => ['nullable', 'array', 'max:50'],
            'inline_file_ids.*' => ['integer', new ValidContentFile($actorUser, requireImage: false, preloadedFiles: $preloadedFiles)],
            'gallery' => ['nullable', 'array', 'max:30'],
            'gallery.*.file_id' => ['required', 'integer', new ValidContentFile($actorUser, requireImage: true, preloadedFiles: $preloadedFiles)],
            'gallery.*.caption' => ['nullable', 'string', 'max:511'],
            'gallery.*.position' => ['nullable', 'integer', 'min:0', 'max:1000'],
            'youtube_url' => ['nullable', 'string', 'max:255', 'regex:'.YouTubeUrl::VALIDATION_REGEX],
            'seo' => ['nullable', 'array'],
            'seo.title' => ['nullable', 'string', 'max:255'],
            'seo.description' => ['nullable', 'string', 'max:255'],
            'seo.keywords' => ['nullable', 'string', 'max:511'],
            'published_at' => ['nullable', 'date'],
            'created_at' => ['nullable', 'date'],
            'updated_at' => ['nullable', 'date'],
            'extra' => ['nullable', 'array'],
            'extra.seo.image_id' => ['nullable', 'integer', new ValidContentFile($actorUser, requireImage: true, preloadedFiles: $preloadedFiles)],
        ];

        $handler = $this->resolveHandlerSafely();
        if ($handler !== null) {
            $rules = array_merge($rules, $handler->extraRules($isPatch));
        }

        return $rules;
    }

    /**
     * Mensajes de validación en español con tildes.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'platform.required' => 'El parámetro platform es obligatorio.',
            'platform.exists' => 'La plataforma especificada no existe.',
            'locale.in' => 'El idioma solicitado no está soportado; el único idioma disponible es «es».',
            'slug.required' => 'El campo slug es obligatorio.',
            'slug.regex' => 'El slug debe estar en minúsculas y kebab-case (solo letras, números y guiones).',
            'slug.not_in' => 'El slug indicado está reservado por la API y no puede utilizarse.',
            'title.required' => 'El título es obligatorio.',
            'content.required' => 'El contenido en Markdown es obligatorio.',
            'status.in' => 'El estado indicado no es válido.',
            'youtube_url.regex' => 'La URL de YouTube no tiene un formato válido.',
            'seo.description.max' => 'La meta descripción SEO no puede superar los 255 caracteres.',
            'seo.keywords.max' => 'Las palabras clave SEO no pueden superar los 511 caracteres.',
        ];
    }

    /**
     * Definición descriptiva de parámetros del contrato JSON para Scribe/OpenAPI.
     *
     * @return array<string, array<string, mixed>>
     */
    protected function contractBodyParameters(bool $isCreate, bool $isPatch): array
    {
        return [
            'platform' => [
                'description' => 'Slug obligatorio de la plataforma destino (sin plataforma por defecto; consultar `GET /api/v2/content/collections`).',
                'example' => 'portfolio',
            ],
            'locale' => [
                'description' => 'Idioma del contenido (instancia monolingüe; solo acepta `es` o `null`).',
                'example' => 'es',
            ],
            'slug' => [
                'description' => $isCreate
                    ? 'Identificador URL único por plataforma en kebab-case (obligatorio en POST; no admite slugs reservados como `highlights`).'
                    : 'Slug URL opcional; se utiliza el de la ruta.',
                'example' => 'guia-antenas-lora',
            ],
            'title' => [
                'description' => $isPatch
                    ? 'Título de la entrada (máx. 255 caracteres; opcional en PATCH).'
                    : 'Título de la entrada (máx. 255 caracteres).',
                'example' => 'Guía práctica de antenas LoRa',
            ],
            'status' => [
                'description' => 'Estado de publicación (`draft`, `programmed`, `scheduled`, `published`, `not-published`, `copyright-protected`, `to-remove`). Por defecto `draft` al crear; nunca se degrada si llega `null` en PATCH. Un contenido publicado no puede retroceder a otro estado.',
                'example' => 'draft',
            ],
            'is_active' => [
                'description' => 'Indica si el contenido está activo. Un contenido se sirve públicamente cuando `status = published` e `is_active = true`.',
                'example' => true,
            ],
            'featured' => [
                'description' => 'Marca si el contenido es destacado (`is_featured`). Por defecto `false`.',
                'example' => false,
            ],
            'description' => [
                'description' => 'Extracto o resumen editorial (`contents.excerpt`, máx. 1023 caracteres).',
                'example' => 'Resumen conciso sobre ganancia dBi y línea de visión en bandas ISM.',
            ],
            'content' => [
                'description' => $isPatch
                    ? 'Cuerpo principal en Markdown nativo (opcional en PATCH; saneado obligatoriamente contra XSS).'
                    : 'Cuerpo principal en Markdown nativo (saneado obligatoriamente contra XSS).',
                'example' => "## Introducción\n\nContenido en **Markdown** nativo.",
            ],
            'category' => [
                'description' => 'Nombre o slug de la categoría principal (`is_main = true`).',
                'example' => 'Electrónica',
            ],
            'subcategory' => [
                'description' => 'Nombre o slug de la subcategoría secundaria (se crea como hija de `category` si no existe; nunca reparenta categorías raíz existentes).',
                'example' => 'Radiofrecuencia',
            ],
            'categories' => [
                'description' => 'Lista de categorías adicionales (máx. 20 elementos).',
                'example' => ['Hardware', 'IoT'],
            ],
            'categories.*' => [
                'description' => 'Nombre o slug de cada categoría adicional (máx. 100 caracteres).',
                'example' => 'Hardware',
            ],
            'tag' => [
                'description' => 'Nombre o slug de la etiqueta principal.',
                'example' => 'LoRa',
            ],
            'tags' => [
                'description' => 'Lista de etiquetas adicionales (máx. 30 elementos).',
                'example' => ['Antenas', 'Programación'],
            ],
            'tags.*' => [
                'description' => 'Nombre o slug de cada etiqueta adicional (máx. 100 caracteres).',
                'example' => 'Programación',
            ],
            'cover_file_id' => [
                'description' => 'ID de un archivo de imagen subido previamente vía `POST /api/v2/content/media`.',
                'example' => 41,
            ],
            'inline_file_ids' => [
                'description' => 'IDs de archivos vinculados a la publicación en `content_files` (imágenes o PDFs, máx. 50).',
                'example' => [42],
            ],
            'inline_file_ids.*' => [
                'description' => 'ID numérico de un registro `File` existente en disco y autorizado para el actor.',
                'example' => 42,
            ],
            'gallery' => [
                'description' => 'Imágenes ordenadas de la galería propia (`aspect_ratio = free`, máx. 30). El texto `alt` vive en `files.alt`.',
                'example' => [
                    [
                        'file_id' => 43,
                        'caption' => 'Mástil en azotea despejada',
                        'position' => 0,
                    ],
                ],
            ],
            'gallery.*.file_id' => [
                'description' => 'ID de un registro `File` de tipo imagen válido en BD y disco.',
                'example' => 43,
            ],
            'gallery.*.caption' => [
                'description' => 'Pie de foto opcional en la galería (máx. 511 caracteres).',
                'example' => 'Mástil en azotea despejada',
            ],
            'gallery.*.position' => [
                'description' => 'Posición de ordenación en la galería (`0` a `1000`).',
                'example' => 0,
            ],
            'youtube_url' => [
                'description' => 'URL opcional de vídeo de YouTube (`watch?v=`, `youtu.be/`, `embed/`, `shorts/`). Se normaliza en `content_metadata`.',
                'example' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            ],
            'seo' => [
                'description' => 'Metadatos SEO (`content_seo`). En PATCH solo se actualizan las subclaves enviadas.',
                'example' => [
                    'title' => 'Guía de antenas LoRa',
                    'description' => 'Cómo elegir antenas y calcular ganancia en redes LoRa.',
                    'keywords' => 'lora, antenas, dbi',
                ],
            ],
            'seo.title' => [
                'description' => 'Título Open Graph / SEO (`content_seo.og_title`, máx. 255 caracteres).',
                'example' => 'Guía de antenas LoRa',
            ],
            'seo.description' => [
                'description' => 'Meta descripción SEO (`content_seo.description`, máx. 255 caracteres).',
                'example' => 'Cómo elegir antenas y calcular ganancia en redes LoRa.',
            ],
            'seo.keywords' => [
                'description' => 'Palabras clave SEO separadas por comas (`content_seo.keywords`, máx. 511 caracteres).',
                'example' => 'lora, antenas, dbi',
            ],
            'published_at' => [
                'description' => 'Fecha de publicación ISO 8601 (normalizada a UTC).',
                'example' => '2026-12-07T10:00:00+01:00',
            ],
            'created_at' => [
                'description' => 'Fecha original de creación ISO 8601 (normalizada a UTC).',
                'example' => '2026-12-01T09:00:00+01:00',
            ],
            'updated_at' => [
                'description' => 'Fecha de última edición ISO 8601 (normalizada a UTC).',
                'example' => '2026-12-07T10:00:00+01:00',
            ],
            'extra' => [
                'description' => 'Opciones extendidas de `Content`: `technologies`, `visibility`, `comments`, `is_obsolete`, `scheduled_at`, `metadata` y campos avanzados de `seo`.',
                'example' => [
                    'technologies' => ['Laravel', 'ESP32'],
                    'is_obsolete' => false,
                    'visibility' => ['home' => true, 'search' => true],
                    'comments' => ['enabled' => true, 'anonymous' => false],
                ],
            ],
        ];
    }

    /**
     * Resuelve el handler de la colección de la ruta actual sin fallar cuando Scribe inspecciona la clase.
     */
    private function resolveHandlerSafely(): ?ContentCollectionHandler
    {
        $collection = $this->route('collection');
        if (! is_string($collection) || $collection === '') {
            return null;
        }

        return app(ContentIngestionRegistry::class)->resolve($collection);
    }

    /**
     * Precarga en una única consulta los registros `File` referenciados para evitar N+1.
     *
     * @return array<int, File>
     */
    private function preloadReferencedFiles(): array
    {
        $ids = [];

        $cover = $this->input('cover_file_id');
        if (is_int($cover) || (is_string($cover) && ctype_digit($cover))) {
            $ids[] = (int) $cover;
        }

        $seoImage = $this->input('extra.seo.image_id');
        if (is_int($seoImage) || (is_string($seoImage) && ctype_digit($seoImage))) {
            $ids[] = (int) $seoImage;
        }

        $inline = $this->input('inline_file_ids');
        if (is_array($inline)) {
            foreach ($inline as $item) {
                if (is_int($item) || (is_string($item) && ctype_digit($item))) {
                    $ids[] = (int) $item;
                }
            }
        }

        $gallery = $this->input('gallery');
        if (is_array($gallery)) {
            foreach ($gallery as $item) {
                $fileId = is_array($item) ? ($item['file_id'] ?? null) : null;
                if (is_int($fileId) || (is_string($fileId) && ctype_digit($fileId))) {
                    $ids[] = (int) $fileId;
                }
            }
        }

        $ids = array_values(array_unique($ids));
        if ($ids === []) {
            return [];
        }

        /** @var array<int, File> $files */
        $files = File::query()
            ->with(['user:id,role_id', 'fileType'])
            ->whereIn('id', $ids)
            ->get()
            ->keyBy('id')
            ->all();

        return $files;
    }
}
