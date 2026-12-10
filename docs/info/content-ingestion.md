# Módulo: Ingesta Administrativa de Contenidos (API V2)

Sistema administrativo de ingesta y sincronización bidireccional de contenidos y medios bajo `/api/v2/content/*`, construido sobre el esquema existente de PostgreSQL (**cero migraciones**). Permite que clientes externos, scripts editoriales y agentes de IA descubran colecciones y plataformas, suban o reemplacen archivos multimedia, y creen, consulten (incluidos borradores), actualicen y eliminen publicaciones en Markdown nativo.

> Para el contrato HTTP de consumo externo ver [`docs/info/api/v2/content-ingestion.md`](api/v2/content-ingestion.md) y el contrato autocontenido para copiar y pegar a agentes en [`docs/info/api/v2/content-ingestion-agent-contract.md`](api/v2/content-ingestion-agent-contract.md).

---

## Arquitectura y archivos principales

| Pieza | Archivo | Responsabilidad |
|---|---|---|
| Configuración | `config/content_ingestion.php` | Alias amigables opcionales, idioma único (`es`) y políticas de taxonomías (`create` \| `ignore`); los tipos se descubren dinámicamente desde `content_available_types` |
| Rutas V2 | `routes/content/v2.php` (incluido en `routes/api/v2.php`) | Grupo `/api/v2/content/*` protegido con `auth:sanctum`, `ability:content:write`, `admin.active` y throttles |
| Controlador de entradas | `app/Http/Controllers/Api/Content/V2/ContentIngestionApiController.php` | Descubrimiento (`collections`), listado paginado, detalle, creación, actualización (`PUT`/`PATCH`) y borrado lógico |
| Controlador multimedia | `app/Http/Controllers/Api/Content/V2/ContentMediaApiController.php` | Subida, consulta, metadatos (`alt`/`title`), reemplazo in-place y borrado físico de `File` |
| FormRequests | `app/Http/Requests/Api/Content/V2/{Base,Store,Update}ContentEntryRequest.php` y `{Upload,Update,Replace}ContentMediaRequest.php` | Validación estricta con mensajes en español, normalización de `is_private` y precarga anti-N+1 de `File` |
| Resources V2 | `app/Http/Resources/V2/ContentIngestion/ContentIngestion{Entry,Media}Resource.php` | Serialización explícita compatible con `Model::preventLazyLoading()` |
| DTO y contrato | `app/DTOs/ContentEntryData.php`, `app/Contracts/ContentCollectionHandler.php` | Transporte inmutable distinguiendo campos omitidos frente a `null` (clave en `PATCH`) |
| Servicios | `app/Services/ContentIngestion/{ContentIngestionRegistry,ContentCollectionIngestionHandler,ContentMediaService,TaxonomyResolver}.php` | Orquestación de colecciones, Markdown + XSS, media atómico, galería propia y taxonomías |
| Regla y utilidades | `app/Rules/ValidContentFile.php`, `app/Support/YouTubeUrl.php` | Validación de `file_id` con `FilePolicy` y presencia en disco; normalización de URLs de YouTube |
| Seguridad | `app/Support/Auth/TokenAbilities.php`, `app/Http/Middleware/EnsureUserIsActiveAdmin.php`, `routes/channels.php` | Ability administrativa aislada `content:write`, middleware `admin.active` y aislamiento de canales broadcast |
| Emisión de tokens | `app/Console/Commands/Auth/CreateApiTokenCommand.php`, `app/Filament/Admin/Resources/ApiTokens/` | Comando CLI `api:token:create` y selector en el panel Filament Admin |

---

## Seguridad, tokens y políticas

### Aislamiento de `content:write`

- `TokenAbilities::CONTENT_WRITE = 'content:write'` vive exclusivamente en `TokenAbilities::ADMIN_ABILITIES` y **nunca** en `TokenAbilities::MODULE_ABILITIES`.
- Por diseño, `TokenAbilities::deviceRequest()` devuelve `false` para tokens `content:write`, y ni el panel Tenant ni el flujo IoT (`DeviceTokenService`, `iot:device-token`) pueden emitirlo.
- `EnsureUserIsActiveAdmin` (`admin.active`) exige usuario autenticado, `is_active = true`, no eliminado lógicamente (`! trashed()`) y `$user->isAdmin()` (`SuperAdmin` o `Admin`). Los roles `User` y `Editor` reciben `403`.
- En `routes/channels.php`, el canal privado `printer.{printerId}` rechaza explícitamente cualquier token Sanctum que no posea `session`, `printers:read` o `printers:write` (un token `content:write` de un `SuperAdmin` nunca autoriza WebSockets de impresoras).

### Emisión de tokens

1. **Consola Artisan:**
   ```bash
   php artisan api:token:create admin@raupulus.dev "agente-editorial" --abilities=content:write --expires-days=90
   ```
   Valida existencia, cuenta activa, no borrada y rol `Admin`/`SuperAdmin`; rechaza `*`, `session` y abilities IoT.
2. **Panel Filament Admin (`/admin/api-tokens/create`):**
   Selector **Tipo de token** (`Dispositivo IoT` vs `Ingesta de contenidos (content:write)`). Al elegir ingesta oculta `device_id`, filtra usuarios destino a administradores activos y mantiene la frontera `Admin` vs `SuperAdmin` (un `Admin` nunca puede emitir tokens para un `SuperAdmin`).

### Frontera de autorización (`ContentPolicy` y `FilePolicy`)

- **`ContentPolicy` en lecturas y escrituras:** un `Admin` no ve en `GET /{collection}` ni puede consultar, editar ni eliminar (`403`) contenidos cuyo `author_id` pertenezca a un `SuperAdmin`.
- **`FilePolicy` en medios y referencias:** todas las operaciones `/media/{file}*` y la regla `ValidContentFile` al vincular `cover_file_id`, `inline_file_ids[]`, `gallery[].file_id` y `extra.seo.image_id` respetan la privacidad y propiedad del archivo.

### Rate limiting

Configurado en `config/rate_limits.php` y `AppServiceProvider` (repartido por token Sanctum; `Limit::none()` en entorno `testing`):

| Limitador | Variable `.env` | Defecto | Uso |
|---|---|---|---|
| `content-ingestion` | `RATE_LIMIT_CONTENT_INGESTION` | `60/min` | Todas las rutas `/api/v2/content/*` |
| `content-ingestion-media` | `RATE_LIMIT_CONTENT_INGESTION_MEDIA` | `30/min` | Escrituras multimedia (`POST /media`, `PATCH /media/{file}`, `POST /media/{file}/replace`, `DELETE /media/{file}`) |

---

## Colecciones, plataforma obligatoria e idioma

- **Sin plataforma por defecto:** `platform` es obligatorio en todas las operaciones sobre entradas (`?platform=<slug>` en `GET`/`DELETE`, `platform` en body en `POST`/`PUT`/`PATCH`, admitiendo fallback a query en `PUT`/`PATCH`).
- **Colecciones dinámicas desde `content_available_types`**: todos los tipos de contenido existentes en la tabla `content_available_types` quedan expuestos automáticamente por su `slug` (y su plural) sin tocar código ni configuración. Además, `config/content_ingestion.php` define alias amigables para los tipos habituales:
  `blog` (`posts`), `guides` (`guide`), `pages` (`page`), `projects` (`project`), `news` (`new`), `documentation` (`docs`), `sections` (`section`), `devices` (`device`), `products` (`product`), `advertising` y `sponsored`.
- **Monolingüe `es`:** `supports_translations: false`, `available_locales: ['es']`. Cualquier `locale` distinto de `'es'` o `null` responde `422`.
- **Slugs reservados y unicidad:** se rechazan `ContentApiService::RESERVED_SLUGS` (`highlights`) con `422` y se responde `409 Conflict` si el slug ya existe en la misma plataforma incluso estando en papelera (`withTrashed()`).

---

## Reglas de negocio editoriales

### Markdown y saneado XSS obligatorio

- El cuerpo Markdown se guarda en la página primaria (`content_pages`, `order = 1`, `slug = $content->slug`) a través de `ContentPageFormatService::savePage()` en formato `ContentPageFormatEnum::Markdown`.
- Aunque el actor sea `Admin` o `SuperAdmin`, el handler ejecuta **siempre** tres defensas XSS en cadena:
  1. `ContentMarkdownSanitizer::sanitize($markdown, [])` antes de persistir (bloqueando `<script>`, `<iframe>`, `onerror`, HTML libre `raw` no permitido, etc.).
  2. Neutralización guiada por el AST de CommonMark de esquemas peligrosos (`javascript:`, `vbscript:`, `data:`) en enlaces e imágenes nativos de Markdown (respetando bloques y spans de código), para que tampoco persistan en `content_page_raw` ni en respuestas `GET`.
  3. `Symfony\Component\HtmlSanitizer\HtmlSanitizer` sobre el HTML renderizado en `content_pages.content`.
- Si otro editor mantiene un bloqueo activo sobre la página primaria, `ContentPageLockedException` se captura y responde **`409 Conflict`**.
- Las `ValidationException` de dominio (como intentar sacar un contenido publicado de `published` en `Content::applyPublicationRules()` o programar sin `scheduled_at`) se renderizan globalmente en `bootstrap/app.php` como **`422 Unprocessable Entity`** con el envelope V2 (nunca `500`).

### Portada, archivos inline y galería

- **Portada (`cover_file_id`):** actualiza `contents.image_id` y sincroniza `content_seo.image_id` cuando el SEO no tiene imagen propia. Si al cambiar de portada en `PUT`/`PATCH` la imagen anterior queda completamente huérfana (`ContentFileUsageService::isFileReferenced() === false`), se elimina automáticamente con `File::safeDelete()`.
- **Archivos inline (`inline_file_ids[]`):** se vinculan en `content_files` con `unused_since = null`; los archivos incrustados en el Markdown siguen siendo gestionados por `ContentFileUsageService::refresh()`.
- **Galería (`gallery[]`):** sincroniza sobre una galería exclusiva de la publicación (`aspect_ratio = free`, comprobando pertenencia SQL exclusiva en `galleryables`). Al retirar imágenes de la galería se llama a `GalleryImage::delete()` directo —**nunca `safeDelete()`**— para no destruir registros `File` compartidos. El texto `alt` vive en `files.alt` (sin columna extra en `gallery_images`).

### Medios (`/api/v2/content/media*`)

- Reutiliza las defensas reales de `File`: `SAFE_MIMES`, `MAX_FILE_SIZE` (20 MB), `exceedsPixelLimit()`, `configureImagickLimits()`, `stripMetadata()`, conversión a WebP y hasta 5 miniaturas (`micro`, `small`, `medium`, `normal`, `large`).
- **GIF y PDF** se almacenan sin conversión ni miniaturas WebP; intentar `POST /media/{file}/replace` sobre PDF o GIF responde `422`.
- **`POST /media/{file}/replace`:** mantiene el mismo `file.id` y las mismas URLs, respalda en temporales tanto la imagen principal como todas las miniaturas antes de sobrescribir (restaurándolas ante cualquier error) y purga rutas obsoletas en `DB::afterCommit()`.
- Si `alt` o `title` llegan como `null` en `POST`/`PATCH /media`, se guardan como `''` (respetando `NOT NULL` en PostgreSQL).
- Toda mutación multimedia (`PATCH /media/{file}`, `POST /media/{file}/replace` y `DELETE /media/{file}`) ejecuta `ApiCacheVersion::bump()` para invalidar de inmediato las cachés de la API pública que referencien el archivo.

### Taxonomías, YouTube, SEO y timestamps

- **Taxonomías (`TaxonomyResolver`):** busca por `slug` o `LOWER(name)`, aplica `CONTENT_INGESTION_UNKNOWN_CATEGORIES` / `CONTENT_INGESTION_UNKNOWN_TAGS` (`create` \| `ignore`), preserva tildes al crear, garantiza filas en `platform_categories`, nunca reparenta categorías raíz existentes y pasa siempre `$mainCategoryId` a `Content::saveCategories()`.
- **YouTube (`App\Support\YouTubeUrl`):** normaliza a `https://www.youtube.com/watch?v={id}` y expone `youtube_embed_url` (`https://www.youtube-nocookie.com/embed/{id}`) sobre `content_metadata` (`withTrashed()->firstOrNew(...)`).
- **SEO (`content_seo`):** upsert con `withTrashed()->firstOrNew(...)`. `seo.description` se valida a `max:255` y `seo.keywords` a `max:511`. En `PATCH`, solo se modifican las subclaves presentes.
- **Timestamps:** `published_at`, `created_at`, `updated_at`, `extra.scheduled_at` y `updated_since` se normalizan a **UTC**. `created_at` y `updated_at` explícitos se aplican al final de la transacción (tras `TouchesContent`) y se ejecuta `ApiCacheVersion::bump()`.

---

## Verificación y tests

- `tests/Feature/Api/V2/ContentIngestionApiTest.php`: seguridad, canales broadcast, descubrimiento, `platform` obligatorio, ciclo multimedia completo, ingesta integral, XSS, taxonomías, galería/portada, bloqueo 409, frontera Admin/SuperAdmin y reglas de publicación 422.
- `tests/Feature/Commands/CreateApiTokenCommandTest.php`: comando CLI `api:token:create` y creación desde Filament Admin (`CreateApiToken`).
- `tests/Feature/Api/V2/RouteContractTest.php`: invariantes de seguridad en las 12 rutas `/api/v2/content/*`.

---

> Creado: 2026-12-07 · Última revisión: 2026-12-10
