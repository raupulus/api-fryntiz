# Módulo: CMS / Contenidos (Content)

Sistema de gestión de contenidos multi-plataforma y multi-tipo. Soporta artículos, tutoriales, proyectos, páginas y reseñas con páginas paginadas, SEO, metadata, categorías, tags, tecnologías, contribuidores, archivos, galerías y contenido relacionado.

## Archivos principales

### Modelos
| Archivo | Tabla | Descripción |
|---------|-------|-------------|
| `app/Models/Content/Content.php` | `contents` | Contenido principal |
| `app/Models/Content/ContentPage.php` | `content_pages` | Páginas del contenido |
| `app/Models/Content/ContentPageRaw.php` | `content_page_raw` | Contenido raw (HTML/Markdown/JSON) de páginas |
| `app/Models/Content/ContentPageVersion.php` | `content_page_versions` | Historial: lo que tenía una página antes de cada cambio |
| `app/Models/Content/ContentPageDraft.php` | `content_page_drafts` | Borradores sin guardar, uno por usuario y página |
| `app/Models/Content/ContentAvailablePageRaw.php` | `content_available_page_raw` | Tipos de raw disponibles |
| `app/Models/Content/ContentAvailableType.php` | `content_available_types` | Tipos de contenido disponibles |
| `app/Models/Content/ContentAvailableStatus.php` | — | Estados disponibles |
| `app/Models/Content/ContentCategory.php` | `content_categories` | Pivot contenido ↔ categoría |
| `app/Models/Content/ContentTag.php` | `content_tags` | Pivot contenido ↔ tag |
| `app/Models/Content/ContentTechnology.php` | `content_technologies` | Pivot contenido ↔ tecnología |
| `app/Models/Content/ContentContributor.php` | `content_contributors` | Pivot contenido ↔ usuario contribuidor |
| `app/Models/Content/ContentFile.php` | `content_files` | Pivot contenido ↔ archivo |
| `app/Traits/HasGalleries.php` | `galleryables` | Relación polimórfica contenido ↔ galería (vía trait) |
| `app/Models/Gallery.php` | `galleries` | Galería reutilizable de imágenes (no exclusiva de Content) |
| `app/Models/GalleryImage.php` | `gallery_images` | Imagen (FK a `files`) perteneciente a una `Gallery` |
| `app/Models/Content/ContentRelated.php` | `content_related` | Relación contenido ↔ contenido |
| `app/Models/Content/ContentSeo.php` | `content_seo` | Datos SEO del contenido |
| `app/Models/Content/ContentMetadata.php` | `content_metadata` | Metadata externa (repos, redes sociales) |
| `app/Models/ContentDailyView.php` | `content_daily_views` | Vistas diarias |
| `app/Models/PlatformEditorProfile.php` | `platform_editor_profiles` | Perfiles de editor del asistente IA de cada plataforma (ver [platform.md](platform.md)) |
| `app/Models/AiProvider.php` | `ai_providers` | Proveedores del asistente IA: modelo y clave cifrada (sólo superadmin) |

### Controladores
| Archivo | Versión | Descripción |
|---------|---------|-------------|
| `app/Http/Controllers/Api/Content/V2/ContentController.php` | API V2 | index (filtros), highlights, show (detalle con `include`), pages, page, pageBySlug, related, seo, galleries, files |
| `app/Http/Controllers/Admin/ContentPageAiStreamController.php` | Web/Admin | Streaming SSE del asistente IA del editor de páginas, con el proveedor elegido en el modal |
| `app/Http/Controllers/Content/*.php` | Web | Controladores frontend (12 archivos) |

### Servicios
| Archivo | Descripción |
|---------|-------------|
| `app/Services/Content/ContentApiService.php` | Lo que sirve la API: detalle en caché con `include`, índice de páginas sin texto, partes, relacionados (elegidos primero), destacados/últimos/tendencia |
| `app/Services/Content/ContentAiService.php` | Asistente IA: instrucción de sistema, contexto del contenido, la página en Markdown con marcas para los bloques que la IA no ve, y el resultado al formato de la página. La petición la hace el conector del proveedor (`app/Services/Ai`) |
| `app/Services/Ai/` | Conectores del asistente IA (`AiTextProvider`): `GeminiTextProvider`, `ResponsesTextProvider` (OpenAI y Grok) y `MistralTextProvider`, sobre `HttpTextProvider` |
| `app/Services/Content/ContentSeoService.php` | Lógica SEO del contenido |
| `app/Services/Content/ContentFormatConverter.php` | Conversión de páginas entre Editor.js, Markdown y HTML, y el HTML que se sirve |
| `app/Services/Content/ContentPageFormatService.php` | Fuente única de cada página: guardar, regenerar derivados; al guardar, historial, bloqueo, fecha de apertura, borrador y ficheros sin usar |
| `app/Services/Content/ContentPageHistoryService.php` | Historial de versiones de las páginas (50 por página, 30 días) |
| `app/Services/Content/ContentPageDraftService.php` | Borradores de las páginas en el servidor, uno por usuario y página |
| `app/Services/Content/ContentPageLockService.php` | Bloqueo de cada página a un usuario mientras la edita (`ContentPageLockState`: cómo está para quien pregunta) |
| `app/Services/Content/ContentFileUsageService.php` | Marca los ficheros de contenido que ya no usa nada y borra los que llevan 30 días así |
| `app/Services/Content/ContentContributorService.php` | Añadir y quitar colaboradores, y el colaborador automático por plataforma |

### Resources API V2
| Archivo | Descripción |
|---------|-------------|
| `app/Http/Resources/V2/Content/ContentResource.php` | El contenido: tipo y estado compactos, imagen, SEO básico, plataforma, visibilidad, comentarios, copyright, páginas y visitas |
| `app/Http/Resources/V2/Content/ContentPageResource.php` | Una página con su texto en el formato pedido |
| `app/Http/Resources/V2/Content/ContentPageIndexResource.php` | Una página en el índice del detalle, sin texto |
| `app/Http/Resources/V2/Content/ContentRelatedResource.php` | Contenido compacto (relacionados, destacados, páginas de la plataforma) |
| `app/Http/Resources/V2/Content/ContentSeoResource.php` | SEO completo |
| `app/Http/Resources/V2/Content/ContentMetadataResource.php` | Enlaces externos (web, repositorios, redes, vídeo) |
| `app/Http/Resources/V2/Content/ContentGalleryResource.php` | Galería con portada y fotos en orden |
| `app/Http/Resources/V2/Content/ContentFileResource.php` | Fichero en uso, con enlace de descarga |
| `app/Http/Resources/V2/Content/ContentContributorResource.php` | Colaborador: nombre, apodo y foto |

Ninguno usa `whenLoaded()`: qué parte va en la respuesta lo decide `include`,
y `ContentApiService` carga exactamente eso (D9).

### Enums
| Archivo | Descripción |
|---------|-------------|
| `app/Enums/ContentStatusEnum.php` | Estados con el id de la base: 1 borrador, 2 programado, 3 publicado, 4 no publicado, 5 copyright, 6 para eliminar (ver «Estados y publicación») |
| `app/Enums/ContentTypeEnum.php` | Tipos: artículo, tutorial, proyecto, página, reseña |
| `app/Enums/ContentPageRawTypeEnum.php` | Tipos raw: HTML, Markdown, JSON (sin uso) |
| `app/Enums/ContentPageFormatEnum.php` | Formatos de edición de una página: `editorjs`, `markdown`, `html` (el tipo en BD de Editor.js es `json`) |
| `app/Enums/ContentPageVersionReasonEnum.php` | Por qué una versión pasó al historial: `save`, `format_change`, `restore`, `draft_restore`, `emptied` |
| `app/Enums/AiProviderEnum.php` | Proveedores del asistente IA: `gemini`, `mistral`, `xai` (Grok), `openai`, `minimax`, con su API y su conector |
| `app/Enums/AiReasoningLevelEnum.php` | Razonamiento del asistente: `low`, `medium` (por defecto), `high` |
| `app/Enums/AiModeEnum.php` | Modos de operación del asistente IA: `create`, `edit`, `correct` |

### Otros
| Archivo | Descripción |
|---------|-------------|
| `app/Policies/ContentPolicy.php` | Política de autorización (ver «Permisos») |
| `app/Policies/ContentPagePolicy.php` | Las páginas siguen a la política de su contenido |
| `app/Models/PlatformUser.php` | Plataformas de un Editor (`platform_user`) y su interruptor de colaborador automático |
| `app/Console/Commands/ContentPublishCommand.php` + `app/Actions/PublishContentAction.php` | `content:publish`: publica los programados cuya fecha ha llegado (cada 5 minutos) |
| `app/Console/Commands/ContentPruneDraftsAndVersionsCommand.php` | `content:prune-drafts-and-versions`: borradores y versiones de más de 30 días, y versiones que pasan de 50 por página (diaria) |
| `app/Console/Commands/ContentPurgeUnusedFilesCommand.php` | `content:purge-unused-files`: ficheros de contenido que llevan 30 días sin usar (diaria) |
| `app/Console/Commands/SitemapGeneratorCommand.php` | Generar sitemap XML |

## Campos del modelo Content

| Campo | Tipo | Descripción |
|-------|------|-------------|
| `id` | bigint | PK |
| `author_id` | int | FK → `users.id` — autor |
| `platform_id` | int | FK → `platforms.id` — plataforma |
| `status_id` | int | FK → `content_available_status.id` (`ContentStatusEnum`). Vacío en los contenidos que vienen de la v1 |
| `type_id` | int | FK → `content_available_types.id` |
| `image_id` | int | FK → `files.id` — imagen principal |
| `editor_profile_id` | int | FK → `platform_editor_profiles.id`, nullable — perfil de editor del asistente IA; vacío, la instrucción de la plataforma. Al borrar el perfil, `SET NULL` |
| `title` | string | Título del contenido |
| `slug` | string | Slug URL único |
| `excerpt` | text | Extracto/resumen |
| `is_copyright_valid` | boolean | Copyright válido |
| `is_comment_enabled` | boolean | Comentarios habilitados |
| `is_comment_anonymous` | boolean | Comentarios anónimos |
| `is_active` | boolean | Contenido activo |
| `is_featured` | boolean | Contenido destacado |
| `is_obsolete` | boolean | Obsoleto: sigue publicado, pero va al final de los listados de la API (D52) |
| `is_visible` | boolean | Visible públicamente |
| `is_visible_on_home` | boolean | Visible en home |
| `is_visible_on_menu` | boolean | Visible en menú |
| `is_visible_on_footer` | boolean | Visible en footer |
| `is_visible_on_sidebar` | boolean | Visible en sidebar |
| `is_visible_on_search` | boolean | Indexable en búsqueda |
| `is_visible_on_archive` | boolean | Visible en archivo |
| `is_visible_on_rss` | boolean | Incluir en RSS |
| `is_visible_on_sitemap` | boolean | Incluir en sitemap |
| `is_visible_on_sitemap_news` | boolean | Incluir en sitemap news |
| `processed_at` | timestamp | Fecha de procesamiento |
| `published_at` | timestamp | Fecha de publicación |
| `scheduled_at` | timestamp | Fecha de publicación programada |

## Estados y publicación

**Los ids son los de la base real**, que vienen de la v1: 1 borrador, 2
programado, 3 publicado, 4 no publicado, 5 protegido por copyright, 6 para
eliminar. En mayo de 2026 la v2 cambió el orden en el seeder (2 = publicado) y
el código se escribió encima: la API buscaba los publicados con el id de
«programado» y no servía nada. `ContentStatusEnum`, el seeder y
`tests/Traits/SeedsProductionContentStatuses` tienen el mismo orden, y lo
comprueban `ContentStatusOrderTest` y `project:check-config` (que falla si la
base no casa con el enum).

**Una sola definición de «publicado»:** `Content::scopePublished()` = estado
3 **y** «Activo». La usan la API, `Platform::contentsActive()` (fichas y
estadísticas de plataforma) y `ContentAvailableType::contentsActive()`. Antes
había dos que no coincidían (`status_id = 2` y «activo y con fecha»).

**Reglas** (`Content::applyPublicationRules()`, en el evento `saving`, así
que valen igual desde el panel, la acción masiva o el cron):

| Al pasar a… | Pasa |
|---|---|
| Publicado (desde donde sea) | Fecha de publicación de ese momento si no tenía, y «Activo» marcado |
| Otro estado, estando publicado | **Se rechaza** (`ValidationException`): publicado es definitivo. Se retira de las webs desmarcando «Activo», o se elimina |
| Borrador | Sin fecha de publicación |
| Programado | Fecha programada obligatoria. El formulario exige además que sea futura |
| 4, 5 o 6 | No toca las fechas |

`Content::publish()` publica y deja visible (también uno publicado y oculto).
Lo usan la acción masiva «Publicar» del panel (sólo sobre los que el usuario
puede publicar, ver «Permisos») y el cron.

**Cron:** `content:publish` cada 5 minutos, `withoutOverlapping`. Recorre los
programados vencidos de uno en uno con `publish()` (no un `update` masivo), así
que pasan por las reglas y saltan los eventos del modelo, que invalidan las
respuestas guardadas de la API.

**Panel:** el estado se elige de una lista con los nombres del enum; si el
contenido está publicado, el selector queda bloqueado y explica cómo retirarlo.
Al elegir «Programado» aparece «Publicar el», obligatoria y futura. La fecha de
publicación es de sólo lectura. La tabla enseña «Sin estado» en los contenidos
de la v1 (en producción, todos: no se tocan; se publican a mano cuando toque).

## Campos del modelo ContentPage

| Campo | Tipo | Descripción |
|-------|------|-------------|
| `id` | bigint | PK |
| `content_id` | int | FK → `contents.id` |
| `current_page_raw_id` | int | FK → `content_available_page_raw.id`: formato fuente de la página, el que se edita (ver «Páginas: un formato por página») |
| `image_id` | int | FK → `files.id` |
| `title` | string | Título de la página |
| `slug` | string | Slug |
| `content` | text | HTML que se sirve a la web; se regenera desde la fuente al guardar |
| `order` | int | Orden de la página |
| `locked_by_user_id` | int | FK → `users.id` (SET NULL): quién la tiene bloqueada |
| `locked_since` | timestamp | Desde cuándo la tiene bloqueada ese usuario (para el aviso) |
| `locked_at` | timestamp | Última renovación del bloqueo: caduca a los 2 minutos |
| `lock_token` | string(64) | Pestaña que tiene el bloqueo |

`content_page_raw` guarda la página en cada formato: la fuente y las versiones
derivadas en Editor.js y Markdown. Hasta F6 del plan de contenidos, las filas
con `deleted_at` eran las copias de antes de un cambio de formato; ahora lo
anterior va al historial (`content_page_versions`) y ya no se crean.

Índices (migración del 2026-09-29): el slug de una página es único dentro de
su contenido, también en la papelera (`content_pages_content_id_slug_unique`,
lo mismo que pide el formulario); `(content_id, order)` para listar las
páginas; y en `content_page_raw`, `content_page_id` y un único parcial
`(content_page_id, available_page_raw_id) WHERE deleted_at IS NULL`: un formato
por página. Antes esta tabla no tenía más índice que la clave primaria.

## Campos del modelo ContentSeo

| Campo | Tipo | Descripción |
|-------|------|-------------|
| `content_id` | int | FK → `contents.id` |
| `image_id` | int | FK → `files.id` — imagen SEO |
| `image_alt` | string | Alt de la imagen |
| `distribution` | string | Distribución |
| `keywords` | string | Palabras clave |
| `revisit_after` | string | Revisita |
| `description` | text | Meta description |
| `robots` | string | Robots meta |
| `og_title` | string | Open Graph title |
| `og_type` | string | Open Graph type |
| `twitter_card` | string | Twitter card type |
| `twitter_creator` | string | Twitter creator |

## Campos del modelo ContentMetadata

| Campo | Tipo | Descripción |
|-------|------|-------------|
| `content_id` | int | FK → `contents.id` |
| `web` | string | URL web |
| `telegram_channel` | string | Canal Telegram |
| `youtube_channel` | string | Canal YouTube |
| `youtube_video` | string | Video YouTube |
| `youtube_video_id` | string | ID del video YouTube |
| `gitlab` | string | URL GitLab |
| `github` | string | URL GitHub |
| `mastodon` | string | URL Mastodon |
| `twitter` | string | URL Twitter |

## Relaciones principales (Content)

- `Content` → `BelongsTo` → `User` (vía `author_id`)
- `Content` → `BelongsTo` → `Platform` (vía `platform_id`)
- `Content` → `BelongsTo` → `ContentAvailableType` (vía `type_id`)
- `Content` → `BelongsTo` → `File` (vía `image_id`)
- `Content` → `HasMany` → `ContentPage` (vía `content_id`)
- `Content` → `HasMany` → `ContentCategory` (vía `content_id`)
- `Content` → `HasMany` → `ContentTag` (vía `content_id`)
- `Content` → `HasMany` → `ContentTechnology` (vía `content_id`)
- `Content` → `HasMany` → `ContentFile` (vía `content_id`)
- `Content` → `MorphToMany` → `Gallery` (vía tabla polimórfica `galleryables` con trait `HasGalleries`; inversa `Gallery::contents()`)
- `Content` → `HasMany` → `ContentRelated` (vía `content_id`)
- `Content` → `HasOne` → `ContentSeo` (vía `content_id`)
- `Content` → `HasOne` → `ContentMetadata` (vía `content_id`)
- `ContentPage` → `HasMany` → `ContentPageRaw` (`raws()`, vía `content_page_id`)
- `ContentPage` → `BelongsTo` → `ContentAvailablePageRaw` (`currentRawType()`, vía `current_page_raw_id`)
- `ContentPageRaw` → `BelongsTo` → `ContentAvailablePageRaw` (`availableType()`, vía `available_page_raw_id`)
- `ContentPage` → `HasMany` → `ContentPageVersion` (`versions()`) y `ContentPageDraft` (`drafts()`)
- `ContentPage` → `BelongsTo` → `User` (`lockedBy()`, vía `locked_by_user_id`)
- `Content` → `BelongsToMany` → `User` (`contributors()`, pivote `content_contributors`; inversa `User::contributedContents()`)

Las relaciones con pivote (`contributors()`, `technologies()`, `tagsPlatform()`,
`contentsRelated*()`) y las consultas de categorías y etiquetas **ignoran las
filas borradas** del pivote (`wherePivotNull('deleted_at')`). Todas esas tablas
tienen borrado lógico y antes no se filtraba: un colaborador quitado seguía
contando como colaborador.

## Permisos

Admin y SuperAdmin hacen todo. Un Editor trabaja en los contenidos donde es
**autor** (control completo) o **colaborador** (edita). Sus plataformas sólo
dicen **dónde puede crear**, no qué puede editar (D35).

| Acción | Admin | Editor autor | Editor colaborador | Otro Editor |
|---|---|---|---|---|
| Verlo en la lista, abrirlo, editar datos y páginas, subir ficheros, vincular relacionados y galerías | Sí | Sí | Sí | No (404) |
| Eliminar y restaurar | Sí | Sí | No | No |
| Cambiar autor, plataforma y colaboradores (`manage`) | Sí | Sí | No | No |
| Publicar al momento | Sí | Sí | No | No |
| Programar | Cualquier fecha futura | Cualquier fecha futura | Con al menos 7 días de margen | No |

- **Crear:** un Admin, en cualquier plataforma; un Editor, sólo si tiene alguna
  plataforma asignada, sólo en ésas y siempre como autor (`createIn()`). Al
  crearlo se va directo a «Páginas», con una página nueva abierta.
- **Borrar definitivamente:** sólo el SuperAdmin.
- Un contenido sin plataforma sólo lo alcanzan los administradores y su autor.
- Las páginas siguen al contenido: `ContentPagePolicy` delega en `update` de
  `ContentPolicy`.

Fijado por `tests/Unit/Policies/ContentPolicyTest.php` (la matriz: cada perfil
por cada acción, incluido el colaborador quitado) y
`tests/Feature/Filament/ContentPermissionsPanelTest.php` (el panel).

### Dónde se aplica

- **Lista:** `ContentResource::getEloquentQuery()` le deja a un Editor sólo los
  contenidos donde es autor o colaborador. Uno ajeno, abierto por URL, da 404.
- **Plataforma:** al crear, sólo las suyas (validado en el servidor con `in`,
  no sólo en el desplegable). Bloqueada para quien no tiene `manage`.
- **Autor:** un Editor que crea es el autor; el campo sale bloqueado y
  `CreateContent` lo fija por si llegara otro valor. Al cambiarlo, sólo vale un
  usuario activo Admin o Editor (un autor antiguo de otro rol se conserva).
- **Estado:** quien no puede publicar no tiene «Publicado» en la lista, y
  «Publicar el» se valida con `schedule()`, con el aviso de los 7 días.
- **Acciones masivas** «Publicar» y «Eliminar»: `authorizeIndividualRecords()`,
  contenido a contenido. Los que no puede se saltan y Filament lo avisa.
- **Relaciones:** Colaboradores (añadir y quitar sólo con `manage`), Relacionados
  y Galerías (vincular y desvincular con `update`). Las tres se ocultan a quien
  no puede ver el contenido.
- **Rutas del editor:** `can:update,content` (ver «Guardar una página»).
- **Secciones de la ficha y vista previa:** cada sección pide `update` (la
  vista previa, `view`); un contenido ajeno da 404, como la ficha, porque la
  consulta del listado ya no lo encuentra. La pantalla propia de páginas (F8)
  usará la misma política.

### Colaboradores

- Quitar un colaborador **borra su fila** de `content_contributors` (borrado
  lógico). Esa fila es la marca de «quitado a mano» y se respeta siempre.
- `App\Services\Content\ContentContributorService`: `add()` (recupera la fila
  borrada en vez de duplicarla; el autor nunca es colaborador de lo suyo),
  `remove()`, `applyToNewContent()` y `applyToExistingContents()`.
- **Colaborador automático** (`platform_user.auto_contributor`, modelo
  `App\Models\PlatformUser`):
  - al crear un contenido en la plataforma entran los Editores activos con el
    interruptor encendido, menos el autor;
  - al encenderlo, entra en los contenidos que ya existen en esa plataforma,
    salvo en los que tenga fila (activa o quitada a mano);
  - al apagarlo no sale de ninguno: sólo deja de entrar en los nuevos.
- Se gestiona en la ficha del usuario (Sistema → Usuarios → «Plataformas»,
  visible con el rol Editor): plataforma + interruptor «Colaborador automático».
- `Content::saveContributors()` sólo toca la relación. Antes, con una lista
  vacía, `contributors()->delete()` **borraba los usuarios**. `saveTags()` y
  `saveCategories()` guardan la etiqueta o categoría de la plataforma, quitan
  (fila borrada) las que sobran y recuperan las que vuelven.

### Selectores de vincular

Autor, colaboradores, relacionados y galerías buscan al escribir, desde dos
letras, 50 resultados como mucho y sin precargar la tabla entera, y enseñan
sólo nombres. Los colaboradores posibles son Editores activos que no sean el
autor ni colaboren ya (un administrador no necesita serlo); en la tabla de
colaboradores, la columna de email es sólo para administradores. Los
relacionados son sólo contenidos de la misma plataforma que el usuario alcanza.

## Rutas API V2

Contrato completo en [`api/v2/content.md`](api/v2/content.md).

| Método | Ruta | Auth | Descripción |
|--------|------|------|-------------|
| GET | `/api/v2/platforms/{platform:slug}/contents` | No | Publicados y activos; `?featured=1`, `?type=`, `?category=` (una raíz incluye sus subcategorías), `?tag=`, `?technology=`, `?q=` |
| GET | `/api/v2/platforms/{platform:slug}/contents/highlights` | No | Destacados, últimos y tendencia (3 días) por tipo; `?type=featured\|latest\|trend\|all`, `?limit=` |
| GET | `/api/v2/platforms/{platform:slug}/contents/{content:slug}` | No | Detalle: datos, índice de páginas sin texto y primera página; `?include=…\|all`, `?format=` |
| GET | `/api/v2/platforms/{platform:slug}/contents/{content:slug}/pages` | No | Páginas con su texto; `?format=`, `?from=`, `?limit=` |
| GET | `/api/v2/platforms/{platform:slug}/contents/{content:slug}/pages/{order}` | No | Una página por su número (numérico); `?format=` |
| GET | `/api/v2/platforms/{platform:slug}/contents/{content:slug}/pages/slug/{pageSlug}` | No | Una página por su slug; `?format=` |
| GET | `/api/v2/platforms/{platform:slug}/contents/{content:slug}/related` | No | Relacionados: elegidos a mano primero; `?limit=` |
| GET | `/api/v2/platforms/{platform:slug}/contents/{content:slug}/seo` | No | SEO completo |
| GET | `/api/v2/platforms/{platform:slug}/contents/{content:slug}/galleries` | No | Galerías con sus fotos |
| GET | `/api/v2/platforms/{platform:slug}/contents/{content:slug}/files` | No | Ficheros en uso |

`highlights` es una ruta, así que el slug `highlights` está reservado:
`ContentResource` (panel) y la API de ingesta no dejan ponérselo a un contenido
(`ContentApiService::RESERVED_SLUGS`).

### API V2 de ingesta administrativa (`/api/v2/content/*`)

Además de las rutas públicas de lectura anteriores, el módulo dispone de una
API administrativa de escritura y sincronización en Markdown nativo bajo
`/api/v2/content/*` (descubrimiento de colecciones/plataformas, gestión
multimedia y CRUD completo con `platform` obligatorio, token `content:write`
aislado de IoT y saneado XSS obligatorio):

- Diseño interno y mantenimiento: [`content-ingestion.md`](content-ingestion.md)
- Contrato HTTP completo: [`api/v2/content-ingestion.md`](api/v2/content-ingestion.md)
- Contrato copy-paste para agentes IA: [`api/v2/content-ingestion-agent-contract.md`](api/v2/content-ingestion-agent-contract.md)

## Comando de debug

```bash
php artisan debug:seed-content --count=10
```

> El comando ya **no crea categorías** (deben existir vía `CategoriesSeeder`) y
> ahora genera registros en `content_daily_views` (últimos 7 días + hoy).

## Blog de ejemplo del portfolio (solo desarrollo)

Para desarrollar un cliente de la API sin inventar datos, el seeder
`PortfolioBlogSeeder` crea 20 entradas de tipo «Blog» en la plataforma
`portfolio`, con el texto en Editor.js (cada una pasa de 500 caracteres) y todo
lo que un contenido puede tener:

```bash
php artisan db:seed --class=PortfolioBlogSeeder
```

| Qué | Cómo queda |
|---|---|
| Estados | 17 publicadas, 1 publicada pero **oculta** («Activo» desmarcado), 1 **borrador** y 1 **programada** a unos días vista: la API sólo sirve las 17 primeras |
| Destacadas | 4 (`is_featured`, y las visibles en portada y barra lateral) |
| Páginas | De 1 a 2 por entrada, guardadas con `ContentPageFormatService` (HTML servido, Markdown derivado e historial como en el panel) |
| Bloques | Título, párrafo, lista (con sublistas), numerada, tareas, cita, código, tabla, alerta, separador, tarjeta de enlace, vídeo de YouTube e imagen |
| Taxonomías | Categorías (una principal), etiquetas y tecnologías que ya existen en la base |
| Extras | Imagen de portada, SEO, metadatos (repositorios, web, vídeo), ficheros en uso, 5 galerías, colaboradores (usuarios 3 y 5 si existen), 3 relacionados elegidos a mano y 10 días de visitas |

Las imágenes y sus miniaturas son **ficheros que ya hay en la base**: no sube ni
copia nada. Si no hay ninguno, los bloques de imagen se omiten.

Es idempotente por slug y **no borra nada**: una entrada que ya existe se salta
(para recrearla, bórrala antes desde el panel). Se niega a correr en
producción. Los textos viven en `database/seeders/Data/PortfolioBlogPosts.php`.
Lo comprueba `tests/Feature/Content/PortfolioBlogSeederTest.php`.

## Estadísticas de vistas (fix_11)

- Modelo `ContentDailyView` (`content_daily_views`): vistas diarias por contenido.
- Relaciones: `Content::dailyViews()` (hasMany) y `ContentDailyView::content()` (belongsTo).
- Cada petición del detalle por API v2 (`ContentController::show`) suma una
  visita del día (upsert de `ProcessContentViewJob`), también si se responde
  desde la caché o con `304`. Se ejecuta con `defer()`, después de enviar la
  respuesta y en el mismo proceso: no depende de que haya un trabajador de la
  cola (antes se encolaba y, sin trabajador, no se contaba). No suman las
  páginas, las partes ni los relacionados (D39).
- La FK `content_daily_views.content_id` tiene `onDelete('cascade')`: al hacer
  `forceDelete` de un contenido se eliminan sus vistas; el soft delete las conserva.

## Buscador de vídeos de YouTube

Recupera el plugin JS original (`resources/js/dashboard/youtube_video_search.js`
en `main`) para el panel Filament v2, y a lo largo de la migración se fueron
encontrando y arreglando varios problemas de raíz distinta. Queda documentado
aquí porque ninguno era obvio y todos volvieron a aparecer en revisiones
posteriores.

### Archivos

| Archivo | Descripción |
|---------|-------------|
| `app/Filament/Components/YoutubeVideoField.php` | Componente Filament: `searchEndpoint()`, `channels()`, `platformNames()`, `platformStatePath()` |
| `app/Http/Controllers/Admin/YouTubeSearchController.php` | Endpoint proxy `/admin/youtube/search` con Gate `access-youtube-search` y rate limiting |
| `app/Services/YouTube/YouTubeService.php` | Servicio backend que consulta la API de YouTube v3 y cachea respuestas 30 min |
| `resources/views/filament/components/youtube-video-field.blade.php` | Vista + componente Alpine (`youtubeVideoField`) con inyección de `searchEndpoint` |
| `resources/js/youtube-video-search.js` | Clase `YoutubeVideoSearch` (modal de búsqueda vanilla JS, consume endpoint local) |
| `resources/css/youtube-video-search-tailwind.css` | CSS del modal **y** del layout del campo (ver «Por qué CSS llano» abajo) |
| `resources/css/youtube-video-search.css` | Copia intacta del CSS original de `main` (Bootstrap/AdminLTE), sin usar — se deja como referencia histórica, no la importa nada |

- Integrado en `ContentResource`, pestaña **«Vídeo y enlaces»**, dentro de un
  `Group->relationship('metadata')` (tabla `content_metadata`).
- El estado del campo es `youtube_video_id`. La URL `youtube_video` se deriva
  automáticamente al guardar (hook `saving` en `ContentMetadata`).
- El canal de búsqueda se resuelve según la plataforma seleccionada
  (`Platform.youtube_channel_id`); `platformNames()` mapea `platform_id => title`
  (columna real de `platforms`, no `name`) para la insignia del canal.
- **Seguridad y Quota**: La clave de API de Google (`config('google.api_key')`) **nunca se envía al cliente**. El frontend llama a `/admin/youtube/search`, protegido por sesión de Filament (`auth`), Gate `access-youtube-search` (SuperAdmin, Admin, Editor) y rate limiting (`throttle:30,1`). Las respuestas se cachean 30 minutos en Redis/DB para no quemar la cuota de YouTube (100 unidades por búsqueda). Documentación técnica completa y guía de portabilidad en [`youtube-video-search.md`](youtube-video-search.md).
- El JS/CSS se inyectan por `@vite('resources/js/youtube-video-search.js')`
  dentro de un `@push('scripts')` en la propia vista del campo, no por un
  render hook de Filament.

### Bugs de la migración a Filament (todos verificados con Alpine.js/Chrome
### headless real antes de darlos por corregidos, no solo leyendo el código)

- **Input de búsqueda invisible**: el CSS nunca declaraba `border`/
  `background-color` propios para el `<input>` del modal —confiaba en el
  estilo por defecto del navegador—, y el Preflight de Tailwind 4 los deja
  transparentes para cualquier `<input>` sin excepción. Se podía escribir a
  ciegas sin ver nada. Corregido añadiéndolos explícitos.
- **El modal se abría solo**: en `main` el contenedor del modal llevaba
  `class="modal-youtube-video-search-hidden"` directamente en el HTML; se
  perdió al migrar. El modal quedaba visible en cuanto se instanciaba
  `YoutubeVideoSearch` (al montar el campo), y como la pestaña «Vídeo y
  enlaces» está oculta hasta seleccionarla, el efecto era que el buscador se
  abría solo al entrar en la pestaña.
- **Enter enviaba el formulario**: en `main` el input nunca vivía dentro de
  un `<form>`; en Filament todo el recurso es un único
  `<form wire:submit="save">`. `preventDefault()` solo frena la acción nativa
  del navegador —Filament escucha Enter a nivel de formulario para saltar de
  campo (evita envíos accidentales) y ese listener reacciona al evento
  burbujeado igualmente—, hace falta también `stopPropagation()`.
- **Doble montaje / búsqueda muda**: Livewire puede volver a llamar a
  `x-init` sobre el mismo nodo (`wire:ignore` protege a sus hijos de un
  morph, pero no siempre evita esto). Sin guard, la segunda instancia de
  `YoutubeVideoSearch` resolvía su input con `document.querySelector` por id
  global, que siempre devuelve el PRIMER elemento con ese id —el de la
  instancia vieja, invisible debajo—, así que la instancia nueva (la
  visible) enganchaba sus eventos al input equivocado: se podía escribir sin
  que nada reaccionara, con la consola y la pestaña Red completamente
  limpias. Arreglado con un guard de idempotencia
  (`$el.dataset.ytInitialized`) y resolviendo el botón/contenedor dentro de
  `this.$el` en vez de por id global.
- **`domModalGenerate()` llamaba dos veces a `domModalFooterGenerate()`**
  (código muerto ya presente en `main`, inofensivo allí). Al añadir la
  paginación por número, la segunda llamada sobreescribía la referencia real
  al contenedor de números de página con uno huérfano nunca insertado en el
  DOM: los números quedaban invisibles pese a que la lógica interna
  (`currentPage`, `maxKnownPage`, tokens) funcionaba bien. Se quitó la
  llamada duplicada.
- **Layout del campo (no del modal) con `display: block` en vez de
  `flex`**: los botones "Buscar"/"Quitar" y la vista previa usaban
  utilidades de Tailwind (`grid grid-cols-5`, `md:col-span-2`, `flex
  flex-col`) directamente en el blade. En el navegador real con el que se
  probó, `getComputedStyle` confirmaba `display: block` para el contenedor
  pese a que el HTML servido era exactamente el esperado (mismas clases,
  verificado carácter a carácter). Tailwind 4 compila los prefijos
  responsive (`md:`) con sintaxis de rango de Media Queries nivel 4
  (`@media (width >= 48rem)`) en vez del `@media (min-width: 48rem)`
  clásico; no se pudo aislar si era exactamente eso lo que fallaba. En vez
  de seguir dependiendo del pipeline de utilidades de Tailwind para este
  layout concreto, se reescribió con **CSS llano** en
  `youtube-video-search-tailwind.css` (clases `field-*-youtube-video-search`):
  flexbox con `flex-wrap` en vez de grid, `@media (min-width)` y
  `prefers-color-scheme` clásicos — nada que no soporte cualquier navegador
  desde hace más de una década. El resto del panel (Filament/Tailwind del
  vendor) no se toca; esto es solo para el layout propio de este campo.
- **Miniatura pixelada al recargar la página**: el `<iframe
  src="https://www.youtube.com/embed/{id}">` se montaba directamente. Recién
  elegido el vídeo se veía nítido, pero al recargar la página el embed
  arrancaba a intentar reproducir (autoplay del navegador) a la calidad más
  baja mientras bufferizaba, estirada a toda la caja del `aspect-video` —de
  ahí el pixelado, que no aparecía nada más elegir el vídeo porque en ese
  momento no había recarga de por medio. Se sustituyó por el patrón
  "lite embed": una `<img>` estática de `i.ytimg.com/vi/{id}/hqdefault.jpg`
  (resolución fija, siempre disponible) con botón de play superpuesto; el
  `<iframe>` real (con `?autoplay=1`) solo se monta al pulsar.

### Funciones añadidas sobre el original de `main`

- Insignia con el nombre del canal/plataforma (arriba a la izquierda del
  modal), enlaza al canal real de YouTube en pestaña nueva
  (`target="_blank" rel="noopener noreferrer"`).
- Botón de limpiar búsqueda (cuadrado rojo, icono, a la izquierda del
  input) que también vacía la lista de resultados — antes, borrar el texto
  dejaba la lista de la búsqueda anterior a la vista.
- Paginación por número encima de "Página Anterior"/"Página Siguiente",
  reutilizando los `pageToken` ya descubiertos (la API de YouTube solo da
  "siguiente"/"anterior", no salto directo a página N, así que solo se
  listan páginas ya alcanzadas).
- Botón "Quitar vídeo asociado" (rojo, debajo de "Buscar") con modal de
  confirmación propio — antes no había forma de desasociar un vídeo sin
  elegir otro.
- Layout en dos columnas: controles (botones + ID) a la izquierda, vista
  previa más grande a la derecha (antes vídeo debajo, a todo lo ancho).

## Editor.js en Filament (fix_11)

- Componente reutilizable `app/Filament/Components/EditorJsField.php` + vista
  `resources/views/filament/components/editorjs-field.blade.php`.
- **Editor.js 2.31.7 empaquetado por Vite** (desde el 2026-09-24): núcleo,
  herramientas, traducción y el componente Alpine `editorJsField` están en
  `resources/js/filament/` (`editorjs.js` es la entrada, `editorjs-i18n.js` los
  textos, `editorjs-code.js` el bloque de código). Antes eran ficheros sueltos
  en `public/vendor/editorjs` (Editor.js 2.29 y herramientas de versiones
  mezcladas), ya borrados. Las versiones están **fijadas** en `package.json`
  (sin `^`): una actualización puede cambiar el formato de los datos, como
  pasó con las listas, y se hace a propósito (ver «Actualizar el editor»).
- `resources/views/filament/components/editorjs-scripts.blade.php` carga con
  `@vite` el paquete del editor y el de la pantalla de páginas
  (`content-pages.js`). Se inyecta vía `renderHook(PanelsRenderHook::SCRIPTS_AFTER,
  ..., scopes: ManageContentPages::class)` en `AdminPanelProvider`. No usar
  `@push` desde la vista del campo: el campo se monta por Livewire y el push
  se descartaría. Si el campo se usa en otra página, añadir esa página a los
  `scopes` del hook. (Hasta F8 el ámbito era `EditContent`; al pasar las
  páginas a su sección en F7 el editor dejó de cargarse allí, y F8 lo corrigió.)
- **Todo en español**: el diccionario `i18n` cubre la interfaz del núcleo, los
  nombres de bloque, los ajustes y los textos de cada herramienta. El bloque de
  código escribe unos pocos textos directamente en el HTML sin pasar por
  `i18n` («Hide Numbers», «Copied!»…): se cambian en el DOM con un
  `MutationObserver` que no toca nada editable. Comprobado abriendo todos los
  menús en Chrome: 109 textos de interfaz, ninguno en inglés.
- **Títulos del 3 al 6** (3 por defecto): el h1 es el título del contenido y
  el h2 el de la página.
- **Sin atajos de teclado propios** (sólo los de Editor.js: negrita, cursiva,
  enlace, deshacer). Los cuatro de `main` chocaban con el navegador:
  `Cmd/Ctrl+Mayús+W` (aviso) cierra la ventana en Chrome y Firefox sin que la
  página pueda impedirlo, `+O` abre los marcadores, `+M` cambia de perfil o
  abre el modo adaptable y `+C` el inspector; y no queda ninguna
  `Cmd/Ctrl+Mayús+letra` libre. Los bloques se insertan escribiendo `/` en una
  línea vacía y filtrando por el nombre (`/cita`, `/aviso`); resaltar y código
  en línea (texto de ancho fijo dentro de un párrafo), desde la barra que sale
  al seleccionar texto (DUDA-7, decisión D43).
- **Bloque de código**: `@calumk/editorjs-codecup`, sucesor de
  `@calumk/editorjs-codeflask` (el de `main`, retirado de npm). Guarda
  `{code, language, showlinenumbers, showCopyButton}`, compatible con lo que
  ya pintaba `_code.blade.php`. El paquete trae Prism con sólo HTML, CSS y JS
  y un autoloader que **bajaba el resto de lenguajes de cdnjs**: los lenguajes
  del desplegable vienen de npm (`prismjs`) y el autoloader apunta a una ruta
  local, así que el panel no carga scripts de fuera.
- **`data-empty`**: desde la 2.30, Editor.js marca con
  `data-empty="true|false"` los elementos de bloque de cada zona editable y
  las herramientas que guardan `innerHTML` (la alerta) se lo llevaban al JSON
  y al HTML servido. `editorJsField` lo quita al volcar el contenido.
- Modo oscuro: `panel.css` da la paleta del panel a los menús del editor, la
  cabecera de la tabla, los botones de subir y el desplegable de lenguajes
  (quedaban blanco sobre blanco), y tamaño a los títulos.
- Fiabilidad del editor: Alpine llama `init()`/`destroy()`
  automáticamente (sin `x-init`), el `$watch` del state ignora los cambios
  generados por el propio editor (`lastSaved`) para no re-renderizar mientras
  se escribe, y un listener `focusout` vuelca el último cambio antes de pulsar
  «Guardar». `window.flushEditorJs()` vuelca todos los editores abiertos a
  demanda: la pantalla de páginas lo llama antes de guardar (con Ctrl/Cmd+S el
  foco sigue dentro) y antes de cada autoguardado.
- **Lectura**: si la pantalla pasa a lectura (bloqueo perdido), avisa con el
  evento `content-page-read-only` y el editor pasa a solo lectura; al volver a
  editar, al revés. El campo va con `wire:ignore` y no se enteraría solo.
- **Subidas con el token vigente** (D3): antes de cada subida se pide el token
  CSRF a `GET /admin/contents/{content}/editor/csrf-token`; el que se pintó al
  cargar la página deja de valer si la sesión se renueva mientras se escribe.
- Integrado en la pantalla de páginas como el editor del formato Editor.js
  (ver «Páginas: un formato por página»), con dos pestañas sobre **el mismo
  contenido**: «Editor visual» y «JSON en crudo».

  La primera se llamaba «Editor Visual (JSON)» y, con el `helperText`, daba a
  entender que el editor visual se había sustituido por un pegado de JSON. **El
  JSON es el formato de almacenamiento, no la interfaz.** La pestaña de JSON en
  crudo existe a propósito —pegar el contenido de otra página es cómodo cuando
  se sabe lo que se hace— y comparte estado con el editor visual: lo que se pega
  en una se ve en la otra. Valida que sea un objeto con clave `blocks`.
- La herramienta de alertas no cargaba en la v2 (el editor la buscaba en
  `window` con otro nombre) y las alertas de la v1 salían como «The block can
  not be displayed correctly». Con el paquete de Vite las herramientas se
  importan, no se buscan en `window`.
- Las imágenes que sube el editor de la v2 sólo traen `url`; la vista
  `editor.fields._image` pedía también `url_thumbnail` y `url_large` y
  reventaba al generar el HTML. `TextFormatParseHelper::getImageRaw()` usa
  ahora `url` para las que falten (las de la v1 traen las tres y salen igual).

## Páginas: un formato por página

Cada página se escribe en **un** formato —Editor.js, Markdown o HTML—, su
**fuente**, que marca `content_pages.current_page_raw_id`. En el panel sólo se
ve y se edita el editor de ese formato; los demás se regeneran a partir de él
al guardar. Una página nueva empieza en Editor.js, aunque las demás del
contenido estén en otro formato: es el formato por defecto del panel, y
cambiarlo es un clic en «Pasar a Markdown» o «Pasar a HTML».

### Qué se guarda (`ContentPageFormatService::save()`)

1. La fuente, en `content_page_raw` con su tipo (`json`, `markdown` o `html`).
2. `content_pages.content`: el HTML que se sirve, generado desde la fuente.
   En páginas Editor.js lo genera `TextFormatParseHelper`, el mismo de la v1:
   comprobado con las 19 páginas reales, sale **idéntico** al que ya había,
   salvo la sangría del código. Desde el 2026-10-17 se conserva: en los
   bloques de código, y dentro de `<pre>` en los de HTML libre, los
   tabuladores (a cuatro espacios), los grupos de espacios y el espacio con
   el que empieza una línea van como `&nbsp;`; un espacio suelto se queda,
   para que la línea pueda partirse. Antes `arrayToHtml()` los juntaba y el
   código salía pegado a la izquierda. Las páginas guardadas antes la
   recuperan al volver a guardarlas.
3. Las versiones derivadas en Editor.js y Markdown (la que no sea la fuente).
   El HTML no se guarda aparte: es `content`. Si una derivada falla, se
   registra en el log y no impide guardar la fuente; la API la convierte al
   vuelo.
4. Si el contenido cambia, lo que había pasa al **historial de versiones**
   (ver «Borradores, bloqueo, historial y ficheros sin usar»), con su motivo:
   cambio de formato, recuperación, página vaciada o guardado normal.
   `latestBackup()` devuelve la última versión.

**Vaciar una página la guarda vacía, en los tres formatos**, y lo que tenía
queda en el historial como «Página vaciada», recuperable desde «Historial».
Hasta el 2026-10-17 sólo Editor.js lo hacía: en Markdown y HTML no se vaciaba,
volvía el texto de antes sin avisar y salía «Página guardada». Lo que no toca
el contenido es que no llegue: el campo sin enviar (el HTML que un Editor no
puede cambiar va deshabilitado) o un Editor.js que no llegó a volcar nada
(vaciarlo a propósito manda `{"blocks":[]}`).

### Páginas sin `current_page_raw_id`

No se ha migrado nada. `sourceFormat()` decide así, y la próxima vez que se
guarda la página queda marcada:

- tiene JSON de Editor.js → Editor.js (así están las páginas de la v1);
- sólo tiene HTML en `content` → HTML;
- vacía → Editor.js.

### Listas: dos formatos

`@editorjs/list` 2.x (el del editor desde el 2026-09-24) guarda
`{style, meta, items: [{content, meta, items}]}`, con listas anidadas,
`style: checklist` y numeración con letras o romanos (`meta.counterType`,
`meta.start`). Las 24 listas de la v1 están en el formato viejo (`items` como
texto) y pasan al nuevo cuando se vuelve a guardar la página.

`TextFormatParseHelper::listItems()` lee los dos (y los de `checklist` y
NestedList) y las vistas `_list` / `_checkbox` pintan las sublistas dentro del
elemento padre (`_list_box`, `_checkbox_box`). Una lista de casillas se pinta
igual que el bloque `checklist`. Para una lista plana el HTML es **el mismo
byte a byte** que el de la v1.

Lo sujeta `ServedHtmlRegressionTest` con tres juegos de las 19 páginas reales:
tal cual, con las listas pasadas al formato nuevo, y **regrabadas por el
editor del panel** sin tocar nada (`tests/Fixtures/content-pages/editorjs-2.31.7`).
Al regrabar sólo cambian cosas que la web no ve: las listas (formato nuevo y
sin el `<br>` final de cada elemento), el pie de foto vacío (`null` → `""`),
`textVariant` (`null` → `""`) y los datos del separador (`[]` → `{}`). La vista
del párrafo pintaba una clase suelta `r-paragraph-` con `textVariant: ""`; ya
no.

### Actualizar el editor

1. Subir las versiones en `package.json` (exactas) y `pnpm install`.
2. Buscar en cada paquete sus `i18n.t(...)` y textos fijos nuevos y
   añadirlos a `editorjs-i18n.js`.
3. Abrir las páginas reales en el editor, regrabarlas con `editor.save()` sin
   tocar nada y pasar `ServedHtmlRegressionTest` con ese JSON (un juego nuevo
   de fixtures con la versión en el nombre de la carpeta).
4. `pnpm build` y commitear `public/build`.

### Conversiones (`ContentFormatConverter`)

| De → a | Cómo |
|---|---|
| Editor.js → Markdown | Bloque a bloque. Sólo pasa a Markdown «de verdad» lo que, al volver a leerlo, da el mismo bloque con el mismo texto, enlaces (y su `target`), imágenes, clases y estilos (`survivesRoundTrip()`). Lo demás va envuelto (ver abajo) |
| Editor.js → HTML | El HTML de cada bloque (el de la web), cada uno en su envoltorio |
| Markdown → HTML | CommonMark con tablas, listas de tareas, tachado y autoenlaces |
| Markdown / HTML → Editor.js | Se recorre el HTML: párrafos, títulos, listas (anidadas incluidas, en el formato de `@editorjs/list` 2.x), listas de tareas, citas (con pie si el último párrafo empieza por «—»), código, separadores, tablas e imágenes. Los títulos h1 y h2 pasan a h3, con aviso. Lo que no tiene bloque va como bloque `raw` (HTML), también una lista que mezcla numerada y con viñetas en sus niveles (en Editor.js todos los niveles son del mismo tipo) |
| HTML → Markdown | HTML → bloques → Markdown, con las mismas reglas |

**El envoltorio.** Un bloque que Markdown no sabe expresar (imagen del módulo
de ficheros, con pie o con estilos; alerta; vídeo; tarjeta de enlace; adjunto;
párrafo con variante; tabla sin cabecera…) va como HTML:

```html
<div data-editorjs-block="…base64 de {block, hash}…">
…el HTML que genera ese bloque…
</div>
```

La web ve el HTML del bloque (el envoltorio se quita al servir, también en
páginas HTML) y, al volver a Editor.js, el bloque se recupera **tal cual**. Si
se ha cambiado el HTML de dentro, la huella (`hash`) no coincide y lo que
vuelve es un bloque `raw` con esos cambios, nunca el bloque viejo pisando lo
editado. Comprobado con las 21 páginas de la copia local: Editor.js → Markdown →
Editor.js se ve igual en todas, y Editor.js → HTML → Editor.js devuelve los
bloques exactos.

Detalles que costaron:

- `Str::markdown()` usa el conversor de GitHub, que **escapa los `<iframe>`**:
  un vídeo dentro del Markdown salía como texto. Se usa un conversor propio
  con las mismas extensiones menos `DisallowedRawHtmlExtension`, y con
  `allow_unsafe_links: false` para los enlaces `javascript:` de Markdown.
- La v1 quita los saltos de línea del texto al generar el HTML (la web muestra
  «ahorrarmesubir»). El Markdown dice lo que ya ve la web, no lo que se ve en
  el editor.
- Dos listas seguidas son una sola en Markdown aunque las separe una línea en
  blanco: se separan con `<!-- -->`.
- Los bloques que pasan a Markdown de verdad se sirven como HTML estándar
  (`<h2>`, `<ul>`…), sin las clases `r-*` del HTML de Editor.js. El aviso de
  la conversión lo dice.

### Guardar una página

`ContentPageFormatService::savePage()` guarda los datos de la página (título,
slug, orden, imagen) y su contenido **en una sola transacción**: si algo falla,
no se guarda nada, la pantalla sigue con lo escrito y una notificación dice
por qué. Antes se guardaban por separado y un contenido que fallaba dejaba el
título cambiado y el contenido viejo.

Antes de escribir nada:

1. **Validación de bloques** (`ContentBlockValidator`): cada bloque trae su dato
   principal —imagen y adjunto con fichero, vídeo con dirección, tarjeta con
   enlace, tabla con filas, lista con elementos, código con texto, título con
   texto— y es de un tipo conocido. Si no, el campo del formulario enseña
   «Bloque 7 (imagen): no tiene fichero. Quítalo o vuelve a subir la imagen».
   Un párrafo vacío no es error.
2. **Limpieza del HTML** (`ContentHtmlSanitizer`, con `symfony/html-sanitizer`),
   para todo el mundo: en los textos de los bloques sólo quedan negrita,
   cursiva, subrayado, tachado, enlace (`http`, `https`, `mailto`), código en
   línea, resaltado y salto de línea; en el mensaje de la alerta, además `div` y
   `p`; en el título y la descripción de una tarjeta de enlace, sólo texto. Lo
   que ya estaba limpio se guarda **sin cambiar un carácter** (las 19 páginas
   reales no cambian). Los bloques `raw` y `code` no se tocan.
3. **HTML libre, sólo administradores** (Admin y SuperAdmin):
   - un Editor no ve el bloque de HTML ni «JSON en crudo», ni puede pasar una
     página a HTML; si la página ya está en HTML, cambia título, slug, orden e
     imagen, pero no el HTML;
   - en el servidor, a un Editor se le rechaza un bloque `raw` nuevo o cambiado
     (se compara con el HTML de los que ya tiene la página) y cualquier cambio de
     HTML. Los que puso un administrador se conservan: sin la herramienta, el
     editor los enseña como «no se puede mostrar» y los guarda tal cual;
   - el HTML que un Editor escribe dentro de un Markdown se limpia con la misma
     lista (`ContentMarkdownSanitizer`): etiqueta a etiqueta, sin tocar la
     sintaxis de Markdown ni el código. Los envoltorios
     `<div data-editorjs-block>` no se dan por buenos por su huella (no lleva
     secreto): se limpia el bloque que guardan y se vuelve a generar su HTML.

«JSON en crudo» se carga indentado y pasa por las mismas comprobaciones.

**Plantillas que aguantan datos incompletos** (`TextFormatParseHelper` y
`editor/fields/_*`): antes daban por hecho que cada bloque traía todo, y los
adjuntos subidos desde el editor de la v2, las tarjetas de enlace de webs que
no se dejan leer o un JSON pegado a mano reventaban el guardado. Ahora pintan lo
que hay: tarjeta sin datos → enlace normal; adjunto sin miniatura ni icono →
nombre y descarga; cita sin autor → sin línea de autor; alerta sin tipo →
informativa a la izquierda; vídeo sin medidas → 580×320; aviso sin título →
sólo el mensaje; título sin nivel → h3. El código de un bloque de código se
enseña como texto (antes un `<div>` dentro se interpretaba como HTML).

Queda una cosa: al pegar algo en «JSON en crudo», el editor visual lo pinta
antes de guardar, así que un `onerror` pegado se ejecuta en el navegador de
quien lo pega (sólo administradores ven esa pestaña). Al guardar se limpia y ya
no se ejecuta para nadie más.

### La pantalla de páginas (`ManageContentPages`)

F8 del plan de contenidos del 2026-09-24 (E1, P3, C6, C8, H2, G5, D1, P4, D3,
G4 y E3 de la auditoría). Sustituye a la ventana flotante del antiguo
`PagesRelationManager`, que desaparece. Es la sección «Páginas» de la ficha:
`/admin/content/contents/{id}/pages/{page?}` (`{page}` es el id de la página o
`new`; sin él, abre la primera).

La página que se edita se lee una vez por petición (`currentPage()`, en una
propiedad privada que Livewire no conserva): antes cada sitio que la
necesitaba la volvía a pedir y un autoguardado la leía 17 veces.

**Piezas:** `Pages/ManageContentPages.php` (estado, lista, guardar, autoguardado,
bloqueo, historial e imágenes), el rasgo `Pages/Concerns/ContentPageForm.php`
(el formulario y el camino de cambio de formato, trasladados tal cual), las
vistas `filament/admin/content/page-editor|page-history|page-images.blade.php`,
el componente Alpine `resources/js/filament/content-pages.js` y los estilos
`cpe-*` de `panel.css`.

- **Lista a la izquierda** (en el móvil, un desplegable arriba):
  - entre 1024 y 1439 px sale **plegada**: sólo el número de cada página (la
    abierta resaltada, un punto si tienes borrador, el candado si está en uso,
    y el título al pasar por encima) y un «+» para añadir. «Mostrar títulos»,
    arriba, la despliega; desde 1440 px sale desplegada y el mismo botón la
    pliega. Plegada no se reordena ni se ve la papelera. No se recuerda: cada
    página abre como toca a su ancho (D48);
  - cambiar de página pasa siempre por `saveBeforeLeaving()`: **guarda antes**
    si hay cambios (si el guardado falla, no se cambia) y suelta el bloqueo.
    Sin esto último, el aviso de `pagehide` llegaba después de pintar la otra
    página y su lista marcaba ésta como abierta en otra pestaña;
  - se reordena arrastrando (`x-sortable` de Filament) o con el teclado (foco
    en el asa y flechas arriba y abajo): se renumera 1, 2, 3… sin huecos y
    **sin tocar `updated_at`** (reordenar no es cambiar la página, y quien la
    tenga abierta no debe encontrarse un conflicto D4);
  - marca las páginas con un borrador tuyo («Borrador»; la abierta no, que ya
    lo dice la barra) y, con un candado, las que tiene otra persona u otra
    pestaña tuya, con quién al pasar por encima
    (`ContentPageLockService::lockedByOthers()`, una consulta para toda la
    lista). En el móvil, en el desplegable: «· borrador», «· en uso»;
  - «Añadir página» abre `/pages/new`: la página se crea al guardar, la
    última, y la dirección pasa a la suya. Así no queda una página vacía
    publicada;
  - «Eliminar página» la manda a la papelera (las de detrás suben un puesto,
    en bloque y también sin tocar su `updated_at`: antes se guardaban una a
    una y quien tuviera abierta una de ellas no podía guardar). La papelera de
    páginas está al pie de la lista (en el móvil, debajo del desplegable), con
    «Restaurar» (vuelve la última) y «Eliminar definitivamente» (sólo el
    SuperAdmin).
- **Barra** (fija arriba en escritorio): formato, estado («Editando», «En
  lectura»), «Guardado automáticamente hace 10 s», «Cambios sin guardar»,
  «Guardar» (también Ctrl/Cmd+S), «Historial», «Imágenes» y «Eliminar
  página». En el móvil las acciones quedan en icono.
- **Datos de la página** (plegable): título, slug e imagen. El slug vacío sale
  del título al dejar de escribir («-2», «-3»… si ya existe) y se comprueba al
  salir del campo: único dentro del contenido, contando la papelera. Si está
  ocupado: «Ese slug ya lo usa la página «X»» y no se guarda (C6).
- **Zona de edición**: el aviso de formato y las conversiones de siempre
  (abajo), Editor.js en una columna de unos 900 px, Markdown y HTML con su
  vista previa, y «JSON en crudo» sólo para administradores. La vista previa
  de lo que se está escribiendo pasa por `Str::sanitizeHtml()` (aún no ha
  pasado por la limpieza de guardar).
- **Autoguardado** (D1): cada 30 s, al perder el foco la ventana y antes de
  cada una, volcando Editor.js. Guarda un borrador si cambia algo (F6),
  renueva el bloqueo y mantiene viva la sesión (D3). Al abrir una página con
  borrador: «Tienes un borrador de hace N minutos: Recuperar / Descartar», con
  el aviso si la página cambió después. Recuperar lo guarda en la página y lo
  que había pasa al historial.
  Sólo cuenta como cambio lo que cambia de verdad. Editor.js reescribe el JSON
  al cargarlo (listas al formato nuevo, `tunes` vacíos, pie de foto `null` →
  `""`, `[]` → `{}`), así que el campo compara con lo que él mismo pintó al
  abrir y, si es igual, deja lo cargado tal cual. Y la portada se lee del
  estado del campo de subida (`[uuid => id]`). Antes, las 19 páginas de la v1
  daban «Cambios sin guardar» sin tocarlas y se guardaban solas, con una
  versión idéntica en el historial, al cambiar de página.
- **Bloqueo** (P4, F6): al abrir se coge con un token por pestaña.
  - Si lo tiene otro usuario: en lectura, con «Pepe la está editando desde
    hace N minutos» y, para administradores, «Forzar desbloqueo».
  - Si lo tiene otra pestaña del mismo usuario (o una que murió sin soltarlo,
    por ejemplo al cerrarse el navegador de golpe): en lectura con «Editar
    aquí», que se lo queda (`ContentPageLockService::takeOver()`); la otra
    pestaña pasa a lectura en su siguiente autoguardado, con su borrador.
  - En lectura, la pantalla vuelve a intentar coger el bloqueo a los 3 s de
    abrirse y en cada autoguardado, y si está libre pasa a edición releyendo
    la página. Es lo que pasa **al recargar**: la petición de la página nueva
    llega al servidor antes que el aviso de la vieja soltándolo.
  - Quien pierde el bloqueo (desbloqueo forzado) pasa a lectura en su
    siguiente autoguardado, con «Bloqueo perdido» y lo escrito en su borrador.
  - Al cerrar la pestaña se suelta con `navigator.sendBeacon` a
    `POST /admin/contents/{content}/pages/{page}/lock/release`.
- **Aviso al salir** (P3) con cambios sin guardar: al recargar o cerrar
  (`beforeunload`) y al pulsar cualquier enlace del panel (menú, pestañas de la
  ficha), con una confirmación propia. Cuentan como cambios lo que aún no ha
  salido del navegador y lo que sólo está en el borrador.
- **Sesión caducada** (D3): Livewire 4 no da un 419 aquí, sino que manda al
  inicio de sesión. La pantalla lo intercepta y avisa: «La sesión ha caducado
  y no se ha guardado nada. Vuelve a entrar: al abrir esta página se te
  ofrecerá recuperar tu borrador».
- **Historial** (G5): modal con fecha, usuario, formato y motivo de cada
  versión; «Ver» enseña el contenido y «Recuperar» la abre en el editor sin
  guardar, con el mismo aviso, «Deshacer» y casilla de confirmación que un
  cambio de formato. Al guardar, lo que había pasa al historial. Un Editor no
  ve «Recuperar» en las versiones en HTML («Sólo un administrador») y no carga
  ninguna que luego no podría guardar (`problems()`): antes la cargaba y el
  guardado fallaba.
- **Imágenes** (H2): las de los bloques y la portada, con miniatura, medidas,
  peso, «Bloque 7», los otros sitios donde se usa, título y `alt` editables
  (sin tocar el fichero), «Recortar» (Cropper.js 2; antes de aplicar avisa de
  los otros sitios donde cambiará) y «Sustituir». Recortar y sustituir
  conservan el fichero y sus URLs: los bloques la enseñan cambiada sin
  tocarlos. Sólo sobre imágenes de esa página y **de ese contenido**
  (`content_files`) o su portada: un id en el JSON o una URL pegada a mano no
  sirven para tocar un fichero ajeno, y la portada sólo puede ser una subida
  ahí o la que ya tenía (`ownCover()`, también en el borrador). Una imagen se
  reconoce por su `file_id` o, sin él (Markdown, HTML, URL pegada a mano), por
  su URL o la de una de sus miniaturas (`ContentImageService::blockFileId()`),
  y «También en» busca las dos cosas en todos los formatos guardados.
- **Límite de Livewire** (G4): `config/livewire.php` sube `payload.max_size`
  a 8 MB. Lo de antes de un cambio de formato, para «Deshacer», ya no viaja en
  el formulario: va a la caché del servidor, por pestaña y página (no al
  borrador, que el autoguardado sobrescribe). El editor del formato que se deja
  se vacía, así que la página viaja una sola vez.
- `Filament`: las acciones de la vista se pintan con `<x-filament::actions>`,
  no con `{{ $this->accion }}`: sólo el componente mira si cada acción es
  visible, y así se colaban acciones ocultas (eliminar en modo lectura).

Cambiar de formato, paso a paso:

1. «Pasar a Markdown» convierte lo que hay en pantalla y lo enseña en un modal
   con los avisos de lo que cambia. **No guarda nada.**
2. «Convertir y editar en Markdown» abre la página en Markdown con el
   resultado. El aviso pasa a «(sin guardar)» y aparece «Deshacer y volver a
   Editor.js», que la deja como estaba.
3. Para guardar hay que marcar la casilla «Entiendo que la página pasa de
   Editor.js a Markdown…». Al guardar, Markdown es el formato de la página, se
   regenera todo desde él y el Editor.js anterior pasa al historial.
4. Recuperar una versión del historial sigue el mismo camino.

Los campos ocultos del formulario (`source_format`, `stored_format`,
`original_format`, `pending_change`, `backup_id`) son el estado de ese camino,
no columnas. `backup_id` viene del formulario, así que se comprueba que la
versión sea de esa página antes de usarla. La fecha de la página al abrirla
(`openedAt`, propiedad del componente) se manda al guardar: si alguien la ha
guardado mientras tanto, no se pisa y lo escrito va al borrador (D4).

Fijado por `ContentPageEditorTest` (lista, slug, autoguardado, borradores,
bloqueo, imágenes, 300 KB), `ContentPageFormatsTest` y `ContentPageSavingTest`
(formatos y guardado, trasladados del modal), y probado en Chrome con dos
usuarios, matando el navegador y borrando el fichero de sesión a mitad de
edición.

### API

`GET …/pages` y `GET …/pages/{order}` devuelven `body` en el formato de cada
página y dicen cuál en `format` (y la fuente en `source_format`); con
`?format=editorjs|markdown|html` se pide otro. Contrato en
[`api/v2/content.md`](api/v2/content.md).

Una página antigua sin su versión en el formato pedido se convierte una vez y
se guarda en la caché, ligada a la fecha de la página
(`content-page-format:{id}:{updated_at}:{formato}`, una semana): sustituye al
comando de conversión que planteaba la F4.

**Qué sirve la API y cuándo se renueva (F9).** Todo lo de
`ContentApiService` y `PlatformApiService` va a la caché del servidor con la
clave ligada a `App\Support\ApiCacheVersion` (un contador en la caché, D39) y
a la hora. El contador sube:

- al guardar, borrar o restaurar un contenido o cualquiera de sus partes con
  modelo: páginas, SEO, metadatos, ficheros (`content_files`), categorías,
  etiquetas y colaboradores (`App\Models\Concerns\TouchesContent`, que además
  pone al día el `updated_at` del contenido con una consulta, sin cargarlo);
- al escribir en bloque, sin eventos, con `Content::markChanged()` explícito:
  vincular o desvincular relacionados y galerías, guardar categorías,
  etiquetas y tecnologías, reordenar páginas, quitar un colaborador y el
  repaso de ficheros en uso (`ContentFileUsageService::refresh()`);
- al cambiar un fichero (textos, recorte, sustitución), una galería o sus
  fotos, a los contenidos que los usan (`File`, `Gallery` y `GalleryImage`
  en su `booted()`);
- al guardar lo que se enseña sin ser del contenido: plataformas,
  categorías, etiquetas, tecnologías, sus pivotes de plataforma, datos y
  redes del autor (`App\Models\Concerns\BumpsApiCache`) y el nombre, apodo o
  foto de un usuario.

`ContentApiCacheTest` tiene una matriz con cada una de esas ediciones (las del
panel, por el panel) y falla si alguna no cambia la huella del detalle.

Consultas por ruta, fijadas en `ContentDetailApiTest`: el detalle sin caché
17 (31 con `include=all`), desde la caché 1; páginas 5, relacionados 7,
destacados 8 (con cualquier número de tipos), ficha de plataforma 8. El
detalle nunca lee el texto de las páginas salvo el de la primera.

### Las herramientas, y las que se habían perdido

Al migrar el editor de `main` a Filament se quedaron por el camino cinco
herramientas cuyos ficheros JS **seguían en el repositorio**, sin cargarse:
`paragraph`, `image`, `link`, `attaches` y `codebox` (hoy todas cargan, y el
bloque de código es `codecup`, ver arriba). La de imagen es la que más
duele: se sustituyó por `SimpleImage`, que guarda la imagen **incrustada en el
JSON como base64**, lo que hincha la fila de `content_page_raw` y no deja nada
en el módulo de ficheros.

`image`, `attaches` y `linkTool` necesitan endpoints, y ésa es la razón de que
se cayeran. Están en `App\Http\Controllers\Admin\EditorJsController` y
**cuelgan del contenido** (B5 de la auditoría del 2026-09-24):

| Ruta | Para qué |
|---|---|
| `POST /admin/contents/{content}/editor/files` | Sube una imagen o un adjunto (`ContentFileService::store()`) |
| `POST /admin/contents/{content}/editor/files/by-url` | Descarga una imagen pegada por URL y la guarda igual (C5) |
| `GET /admin/contents/{content}/editor/url-metadata` | Título, descripción e imagen de una página externa, para la tarjeta de `linkTool`. Si faltan las normales (`<title>`, `description`), usa las de redes sociales (`og:title`, `og:description`, `twitter:description`, `twitter:image`) |

Llevan `auth`, el gate **`access-editorjs`** (Admin, SuperAdmin o Editor, con la
cuenta activa), la política **`update` sobre ese contenido** y el límite
`content-editor`: 30 peticiones por minuto y usuario. El campo del editor recibe
estas rutas de su contenido (`EditorJsField::content()` → `getEndpoints()`); ya
no hay variable global. Devuelven el formato que exige Editor.js —`{success: 1,
file: {…}}` y `{success: 1, meta: {…}}`— y los errores como `{success: 0,
message}`, que el editor enseña (su cargador propio, `createUploader()`).

### Ficheros del editor (`ContentFileService`)

- **Vinculados al contenido:** cada fichero deja su fila en `content_files` y
  va al módulo `content`, como en `main`.
- **La respuesta tiene las claves de `main`**, que son las que ya guardan los
  bloques publicados: `url` (copia de 640 px), `url_thumbnail` (160),
  `url_large` (1280), `path`, `path-thumbnail`, `path-large`, `content_id`,
  `content_file_id`, `file_id`, `module`, `title`, `alt`, `name`, `size`,
  `extension`, `mime` y `file_type_image`. Si la imagen es más pequeña que una
  copia, sale la mayor de las que hay. Para lo que no es imagen, las tres URL
  son el propio fichero.
- **Imágenes → WebP** a calidad 85, sin metadatos (ni GPS ni modelo del móvil),
  giradas según su orientación y a 2560 px como mucho
  (`File::addFile(..., webpOriginal: true)`). Lo mismo para las portadas del
  contenido y de sus páginas. Los GIF se quedan como están (perderían la
  animación). El resto de módulos, más adelante (`docs/future/`).
- **HEIC, HEIF y AVIF** se abren con Imagick (`File::decodeImage()`) y pasan a
  WebP. Sin Imagick con ese formato, 422 con «Este servidor no puede leer fotos
  HEIC: conviértela a JPG». En producción hacen falta `php-imagick` y
  `libheif`; se comprueba con `php -r 'var_dump(Imagick::queryFormats("HEI*"));'`.
- **Límites:** 20 MB las imágenes (D12) y 50 MB el resto, con el motivo y el
  tamaño («La imagen pesa 21 MB y el máximo para imágenes es 20 MB»).
- **PDF y cualquier otro tipo, tal cual** (D13); los PDF conservan sus metadatos
  (D33).
- **Por URL:** mismo filtro que los metadatos (`PublicUrlFetcher`, abajo), tope
  de 20 MB, tiene que ser una imagen, y después el mismo procesado.

**Cómo se sirven** (`FileController`): sólo JPEG, PNG, WebP, GIF y PDF se
enseñan en el navegador (`File::INLINE_MIMES`); el resto, como descarga (D34).
Ficheros y miniaturas llevan `Cache-Control: public, max-age=300,
must-revalidate` (`private` si el fichero es privado) y `Last-Modified`, para
que un recorte se vea en cinco minutos como mucho.

**Pie de foto → texto alternativo** (C3): al guardar la página, el pie de cada
imagen (o el título de cada adjunto) pasa al título y al `alt` del fichero,
**sólo si el pie ha cambiado desde el último guardado**; así se respeta un `alt`
escrito a mano. Sólo para ficheros vinculados a ese contenido.

**Pestaña de imágenes, lado servidor** (`ContentImageService`, H2; la pantalla
llega con la de páginas): qué imágenes usa una página (bloques y portada), dónde
más se usa cada una (otras páginas por su `file_id`, portadas, imagen SEO y
galerías), editar título y `alt` sin tocar el fichero, y recortar o sustituir.
Recortar y sustituir conservan el `file_id` **y los ids de las copias
pequeñas** (`File::replacePixels()` y `regenerateThumbnailsInPlace()`): los
bloques guardan las URLs de esas copias, así que no hay que tocarlos.

### Peticiones a URLs ajenas (`PublicUrlFetcher`)

Los metadatos de un enlace y la imagen por URL hacen una petición saliente a una
dirección que elige quien escribe, o sea SSRF si se deja abierto:
`http://169.254.169.254/` es el servicio de metadatos de media nube y
`http://127.0.0.1:9200` el Elasticsearch de al lado. `App\Services\Http\PublicUrlFetcher`
lleva cinco cierres, y si se toca hay que mantenerlos:

1. sólo `http` y `https` —nada de `file://`, `gopher://` ni `dict://`— y sólo
   por los puertos 80 y 443: con cualquier otro, el VPS serviría para averiguar
   qué puertos tiene abiertos otra máquina (un enlace con otro puerto se queda
   sin tarjeta, que es válido);
2. el host se **resuelve** y ninguna de sus IPs puede ser privada, de bucle ni
   de enlace local (`interna.midominio.com` puede apuntar a 10.0.0.5);
3. la conexión va **a la IP comprobada** (`CURLOPT_RESOLVE`), no a lo que
   resuelva el DNS un instante después;
4. sin seguir redirecciones: una redirección es otra URL sin comprobar;
5. tiempo de espera corto y tope de bytes (128 KB para los metadatos, 20 MB
   para una imagen).

Ante la duda no se pide nada: los metadatos responden `success: 0` (la tarjeta
se queda en enlace, que es válido) y la imagen, 422 con el motivo. Fijado por
`tests/Feature/Filament/EditorJsTest.php`, que prueba las ocho URL que no debe
tocar, en las dos rutas, y comprueba que **no sale ninguna petición**.

## La ficha en el panel, por secciones

Fase F7 del plan de contenidos del 2026-09-24 (E2–E7, G3 y C7 de la
auditoría). Antes era un formulario largo con pestañas y, al final, otro bloque
de pestañas con las relaciones: las páginas, lo más usado, quedaban abajo del
todo, y no había dónde editar el SEO ni las categorías y etiquetas.

### Secciones (`ContentResource::getRecordSubNavigation()`, pestañas arriba)

| Sección | Página | Ruta |
|---|---|---|
| Datos | `EditContent` | `/admin/content/contents/{id}/edit` |
| Páginas | `ManageContentPages` (la pantalla propia de F8, ver «La pantalla de páginas») | `…/{id}/pages/{page?}` |
| SEO | `EditContentSeo` | `…/{id}/seo` |
| Categorías y etiquetas | `EditContentTaxonomies` | `…/{id}/taxonomies` |
| Relacionados | `ManageContentRelations` (galerías, colaboradores y contenidos relacionados) | `…/{id}/relations` |
| Visibilidad | `EditContentVisibility` | `…/{id}/visibility` |
| Vista previa | `PreviewContent` (desde la cabecera de cada sección y desde el listado) | `…/{id}/preview` |

- Todas son páginas del mismo registro; lo común está en el rasgo
  `Pages/Concerns/ContentSectionPage` (título con la sección, «Vista previa»
  en la cabecera, cada sección sólo con sus relaciones).
- Las de formulario llevan «Guardar cambios» arriba y abajo fijo al
  desplazarse (`$formActionsAreSticky`).
- «Relacionados» reutiliza los gestores de relación de F5 tal cual, con su
  autorización. «Páginas» es la pantalla propia de F8 (ver «La pantalla de
  páginas»).
- En el móvil la subnavegación es un desplegable; el listado enseña título y
  estado, y las acciones de cada fila van en un menú «⋮» (tocar la fila abre la
  ficha). En ese menú, «Páginas» lleva al texto sin pasar por la ficha. En la tabla de páginas, «Editar» queda a la vista y lo demás en el
  menú.

### Datos

Título, slug, plataforma, autor, estado (con la programación de F2), tipo,
extracto, imagen principal y, plegado, «Vídeo y enlaces» (`metadata`). Es
también el formulario de crear.

**Slug único dentro de su plataforma**, como el índice de la base
(`contents_platform_id_slug_unique`). El formulario lo pedía único entre todas
las plataformas. Un contenido de la papelera también lo ocupa, y el mensaje lo
dice: «Ese slug lo tiene «X», que está en la papelera: restáuralo, elimínalo
definitivamente o elige otro slug».

### SEO (`content_seo`)

Descripción, palabras clave, indexación (`robots`), «volver a pasar»
(`revisit_after`), alcance (`distribution`), título al compartir (`og_title`),
tipo (`og_type`), tarjeta de X (`twitter_card`), usuario del autor en X
(`twitter_creator`), imagen para redes y su texto alternativo.

- Contadores de la descripción (160) y del título al compartir (60): se ponen
  en naranja al pasarse, pero no impiden guardar.
- La imagen se recorta a 1200 × 630 (`ImageCropperUpload::socialCard()`) y se
  guarda en WebP, como las demás de los contenidos.
- Un contenido sin SEO empieza con los valores de la base, salvo el tipo, que
  es «artículo». Se guarda con `ContentSeoService::upsert()`; las columnas del
  contenido no se tocan.

### Categorías y etiquetas

Las de la plataforma del contenido (`platform_categories`,
`platform_tags`): categorías, categoría principal (`is_main`), subcategorías
de las categorías elegidas, etiquetas y tecnologías. Se puede crear una
categoría, subcategoría o etiqueta sin salir: si ya existe una con ese nombre
o slug (son únicos en toda la base) se reutiliza, y se añade a la plataforma.
Se guarda con `saveCategories()` y `saveTags()` (F5); sin categoría principal
se pasa `0` para que ninguna quede marcada. Al quitar una categoría se quitan
también sus subcategorías del formulario (antes seguían elegidas sin verse y el
guardado fallaba).

**Al cambiar de plataforma** (en «Datos»), `Content::moveTaxonomiesToItsPlatform()`
(evento `updated` del modelo) pasa a la nueva las etiquetas, todas (como al
elegirlas, la que la plataforma no tenía se le añade), y las categorías que la
nueva también tenga, con su marca de principal. Las demás se quedan ligadas a
la anterior: no se ven, pero vuelven si el contenido vuelve a ella; no se
añaden a la nueva porque de sus categorías sale el menú de la web. Los
relacionados de la plataforma anterior dejan de mostrarse (sólo se enlazan
contenidos de la misma). El panel avisa de todo eso al guardar.

### Visibilidad

«Activo», «Destacado», «Obsoleto» y la fecha de publicación (sólo lectura); dónde se
enseña (portada, menú, pie, barra lateral, buscador, archivo, RSS, sitemap y
sitemap de noticias); comentarios, comentarios anónimos y derechos de autor.
Cada uno con una línea de ayuda. «Derechos de autor» tiene tres estados
(comprobados, con material ajeno, o sin marcar = sin comprobar): un
interruptor convertía el «sin comprobar» de la base en «no» al guardar. La API
los enviará todos (F9).

«Obsoleto» es para lo desactualizado o de un programa que ya no existe que se
quiere dejar publicado: no es un estado (un publicado no cambia de estado,
D31). La API lo envía en `is_obsolete` y deja esos contenidos al final de los
listados sin pisar el orden que pida la web (D52). En el listado del panel hay
columna (oculta por defecto) y filtro.

### Papelera

- Listado: filtro «Papelera» (sin la papelera, todos o sólo la papelera),
  «Restaurar» y «Eliminar definitivamente», también en masa, cada uno
  autorizado contenido a contenido. Eliminar definitivamente es sólo del
  SuperAdmin (`ContentPolicy::forceDelete()`), y marca sus ficheros para la
  limpieza de F6.
- Las fichas abren también un contenido de la papelera
  (`getRecordRouteBindingEloquentQuery()` sin el filtro de borrados), para
  restaurarlo desde su cabecera.
- Páginas: el mismo filtro en su tabla. «Eliminar» usa `safeDelete()` (las de
  detrás suben un puesto); «Restaurar» la devuelve al final para no chocar con
  el orden de las demás; «Eliminar definitivamente» es sólo del SuperAdmin
  (`ContentPagePolicy::forceDelete()`).

### Vista previa (`PreviewContent`)

Todas las páginas seguidas, en orden, con el HTML que sirve la API
(`content_pages.content`), también de un borrador. Estilos básicos en
`panel.css` (sección «Contenidos · vista previa», clases `cp-preview*`),
partiendo de la vista previa de `main`: valen para las clases `r-*` de
Editor.js y para el HTML de Markdown y HTML, en claro y en oscuro. No es el
diseño de ninguna web. Enseña el HTML guardado **tal cual**, sin volver a
limpiarlo (D37).

## Borradores, bloqueo, historial y ficheros sin usar

Fase F6 del plan de contenidos del 2026-09-24 (D1, P4, D4, G5 y C2 de la
auditoría). Es el servidor; la pantalla que lo usa es la de F8 (ver «La
pantalla de páginas»).

### Historial (`ContentPageHistoryService`, tabla `content_page_versions`)

- Una versión es lo que tenía la página **antes** de un cambio, con su
  formato, título, contenido, huella, motivo (`ContentPageVersionReasonEnum`) y
  quién guardó el cambio.
- Sólo se crea si el contenido cambia. La huella (`hash()`) no cuenta el
  `time` de Editor.js (cambia en cada guardado del editor sin que cambie nada)
  ni la indentación del JSON, ni los saltos de línea de Windows. Cambiar sólo
  el título no crea versión.
- Como mucho 50 por página: al crear la 51 se borra la más antigua. Las de más
  de 30 días las borra `content:prune-drafts-and-versions`.
- Sustituye a las copias como filas borradas de `content_page_raw`.
- El modal «Historial» lista las versiones sin su texto (`all()` no lo lee); el
  de cada una se pide al pulsar «Ver» (`ManageContentPages::versionContent()`,
  sólo de versiones de esa página). Antes traía el de las 50 de golpe.

### Borradores (`ContentPageDraftService`, tabla `content_page_drafts`)

- Uno por usuario y página (y uno por usuario y contenido para una página
  nueva, con un índice único parcial). Cada borrador es sólo de quien lo
  escribió: `find()` nunca da el de otro, y `restore()` y `discard()` de otro
  dan `AuthorizationException`.
- `save()` sólo escribe si lo que llega es distinto del último borrador y de
  lo guardado (huella de formato, título, slug, imagen y contenido). Si es
  igual a lo guardado, borra el borrador que hubiera.
- `base_page_updated_at` es la fecha de la página al abrirla: `isOutdated()`
  dice si se ha guardado después («La página ha cambiado desde tu borrador»).
- `restore()` guarda el borrador en su página (o crea la página, si era nueva)
  con motivo `draft_restore`: lo que había queda en el historial.
- Al guardar una página se borra el borrador de quien guarda, no el de los
  demás. Los de más de 30 días sin tocar los borra la tarea diaria.

### Bloqueo (`ContentPageLockService`)

- `acquire()` con un `lock_token` por pestaña: la coge si está libre, caducada
  o ya era de esa pestaña. Si no, devuelve el estado sin tocar nada:
  «Ana la está editando desde hace 5 minutos…» u «Ya la tienes abierta en otra
  pestaña…».
- `renew()` con cada autoguardado; `false` es «bloqueo perdido» (caducó y la
  cogió otro, o un administrador forzó el desbloqueo). `release()` al salir.
- Caduca a los 2 minutos (`TTL_SECONDS`) sin renovar.
- `forceUnlock()`: sólo administradores. El borrador del desplazado sigue ahí.
- Todo se escribe con el constructor de consultas: el bloqueo **no toca
  `updated_at`**, que es la fecha que usa D4. `acquire()` lee la fila con
  `FOR UPDATE`, así que dos pestañas a la vez no se la quedan las dos.

### Al guardar (`ContentPageFormatService::savePage()`)

Dentro de la misma transacción, con la fila de la página leída con
`FOR UPDATE`:

1. Si otro tiene el bloqueo (otro usuario u otra pestaña), no guarda:
   `ContentPageLockedException` con el aviso de quién.
2. **D4, la última red:** si llega `openedAt` y la página se ha guardado
   después, no guarda: `ContentPageConflictException` («Esta página se ha
   modificado mientras la editabas. Tu versión está a salvo en el borrador;
   recarga para ver la otra»). Quien llama guarda lo escrito en el borrador;
   la pantalla de páginas ya lo hace. Con el bloqueo, sólo pasa tras un
   desbloqueo forzado. La fecha va al segundo, como `updated_at`.
3. Guarda, deja lo anterior en el historial y borra el borrador de quien
   guarda.
4. Marca y desmarca los ficheros del contenido (abajo).

### Ficheros sin usar (`ContentFileUsageService`, `content_files.unused_since`)

- **En uso** = aparece en alguna página del contenido (también las de la
  papelera, que se pueden restaurar, y sus formatos guardados), en una versión,
  en un borrador, o es portada del contenido, de una página, de su SEO o de un
  borrador. Se reconoce por su `file_id` en el JSON de Editor.js y por sus URLs
  (`/file/get|download|resize/{módulo}/{id}` y las de sus miniaturas,
  `/file/thumbnail/get/{módulo}/{id de la miniatura}`), también con las barras
  escapadas del JSON. Con la copia de producción, los 71 ficheros de contenido
  salen en uso.
- Cada guardado de página marca con `unused_since` los que no están en uso y
  desmarca los que vuelven. También la tarea de podar historial y borradores,
  en los contenidos donde ha borrado algo.
- A la papelera no se marca nada. **Eliminar definitivamente** una página
  vuelve a mirar los de su contenido; un contenido marca todos los suyos, y sus
  filas se quedan con `content_id` nulo (la clave pasó de CASCADE a SET NULL)
  para que la tarea los encuentre.
- `content:purge-unused-files` borra los marcados hace más de 30 días
  —fichero, miniaturas del disco y sus filas— después de comprobar en **toda**
  la base que nada los usa: otro contenido que lo tenga en uso, el texto de
  cualquier página, versión o borrador, o cualquier columna con clave foránea a
  `files` (portadas, galerías, usuarios…). Si algo lo usa, lo desmarca y no lo
  borra.
- `Content::safeDelete()` y `ContentPage::safeDelete()` ya no borran ficheros:
  borraban del disco las imágenes de un contenido o página que se quedaba en la
  papelera. (Ninguna pantalla los usaba.)

Tareas diarias (hora de Madrid): `content:prune-drafts-and-versions` a las
04:00 y `content:purge-unused-files` a las 04:15.

Fijado por `ContentPageDraftTest`, `ContentPageLockTest`,
`ContentPageHistoryTest`, `ContentFileUsageTest` (con ficheros de verdad en el
disco) y `ContentPageSavingTest` (conflicto en la pantalla de páginas).

## Galerías

Las tablas `galleries` y `gallery_images` existían desde 2019 sin modelo
Eloquent ni recurso Filament; `Content::galleries()` apuntaba a un `HasMany`
sobre `ContentGallery` con un formulario placeholder (un `TextInput` numérico
para escribir a mano el `gallery_id`). Implementado por completo:

- `App\Models\Gallery` (tabla `galleries`, top-level, no bajo `Content/`
  porque es un recurso de imágenes reutilizable, igual que `File`):
  `user()`, `image()` (portada, FK a `files`), `images()` (`HasMany` →
  `GalleryImage`), `contents()` (`MorphToMany` → `Content`, inversa de
  `Content::galleries()`). `safeDelete()` sobrescrito: borra primero cada
  `GalleryImage` (y su `File`) antes de borrarse a sí misma.
- `App\Models\GalleryImage` (tabla `gallery_images`): `gallery()`, `image()`
  (FK a `files`), `order`, `caption`.
- `Content::galleries()` utiliza el trait polimórfico `App\Traits\HasGalleries`
  (pivote universal `galleryables` con orden): una galería puede reutilizarse
  en varios contenidos, páginas, dispositivos hardware o componentes.
- Recurso Filament `app/Filament/Admin/Resources/Galleries/`: CRUD de galerías
  con selector de relación de aspecto, portada automática, subidas en lote y
  `ImagesRelationManager` con tarjeta visual responsiva, arrastrar y soltar,
  y borrado seguro.
- `GalleriesRelationManager` de `ContentResource` reescrito al patrón
  Attach/Detach de `RelatedRelationManager`: `AttachAction` +
  `->inverseRelationship('contents')` explícito (evita que Filament adivine
  mal el nombre del método inverso; ver el bug real que motivó esto en
  `RelatedRelationManager` y `ContributorsRelationManager`).
- `galleries.description` era `NOT NULL` sin default desde el origen de la
  tabla (2019), lo que impedía crear una galería sin descripción. Como el
  módulo se usa por primera vez ahora, se corrige antes de que produzca datos.
- **Estilos en línea a propósito** en `gallery-images-preview.blade.php` y en
  el HTML del selector de `GalleriesRelationManager` (Attach): el panel Admin
  **no** tiene registrado un tema Tailwind custom (`->viteTheme()` en
  `AdminPanelProvider` se probó y se revirtió — el `resources/css/filament/admin/theme.css`
  del repo estaba huérfano, nunca cargado, y sus reglas sin probar rompían el
  dropzone de FilePond en Hardware/Platforms/Technologies/Categories en cuanto
  se activaban). Mientras no exista un tema custom verificado, cualquier vista
  Blade propia del panel debe usar CSS en línea (`<style>`/`style=""`), no
  clases Tailwind: no hay ningún build que las genere.

## Asistente IA en el editor de páginas

Botón «Asistente IA» en la barra de `ManageContentPages` (`aiAssistantAction`).
Sólo aparece si hay algún proveedor activo con clave y la página no está en
lectura.

- **Proveedores** (Configuración → Proveedores de IA, `AiProviderResource`,
  **sólo superadmin**; tabla `ai_providers`, `AiProviderEnum`): Gemini, Mistral,
  Grok (xAI), OpenAI y MiniMax, uno de cada, con su modelo y su clave. Valen para todas
  las plataformas. Ninguna clave va en el `.env` ni en el código: se pegan en el
  panel.
  - **Clave:** cifrada con la `APP_KEY` (cast `EncryptedString`) y fuera de
    `toArray()`. La tabla sólo dice «Puesta», «Falta» o «Ilegible». Al editar
    llega al navegador del superadmin, para verla con el ojo; dejar el campo
    vacío conserva la que había. Si la `APP_KEY` cambia (en desarrollo
    `project:clear` la regenera), sale «Ilegible», el proveedor deja de estar
    disponible y hay que volver a pegarla: ver D49 en
    [decisiones-tecnicas.md](decisiones-tecnicas.md). Viaja en una cabecera
    (`x-goog-api-key` en Gemini, `Authorization: Bearer` en el resto), nunca en
    la URL: los errores de conexión llevan la URL completa y acababan en el
    modal y en el log.
  - **Modelo:** el identificador exacto de la API, que se escribe. Lo comprueba
    «Probar», que hace una llamada real mínima: Gemini da 200 en `GET models/…`
    aunque el modelo esté apagado, así que listar modelos no demuestra nada. El
    ejemplo del campo es un modelo comprobado el 2026-10-17
    (`gemini-3.8-flash`, `mistral-medium-3-5`, `grok-4.7`, `MiniMax-M3.1-Flash`).
  - **Modelo de imágenes** (`image_model`): para generar y mejorar portadas.
    Vacío, el proveedor no hace imágenes. Comprobados con una llamada real el
    2026-10-17: `gemini-nano-banana-2.1` y, en Mistral, `mistral-medium-3-5`
    (es un modelo de texto que usa su herramienta de imágenes). Grok
    (`grok-imagine-image-2.0`, de su documentación) y OpenAI, sin probar; MiniMax
    usa `image-01`.
    «Probar imágenes» genera una de verdad: cuesta unos céntimos y lo pregunta
    antes.
  - **Activo** (sale en el selector) y **predeterminado** (el que sale elegido;
    sólo uno).
  - **Razonamiento:** «Elegir el razonamiento en el asistente» (se manda como
    `thinkingLevel` en Gemini, `reasoning.effort` en Responses,
    `reasoning_effort` en Mistral y MiniMax; desmarcado, no se manda nada, porque a un
    modelo sin razonamiento le da error) y «Pedir el resumen»
    (`includeThoughts` en Gemini, `reasoning.summary: auto` en Responses; de
    serie en Gemini, OpenAI y MiniMax con `reasoning_content`, no en Grok, que sólo lo admite en algunos
    modelos). En Mistral el razonamiento llega solo cuando razona, en
    español.
- **Conectores** (`app/Services/Ai`, contrato `AiTextProvider`):
  `GeminiTextProvider` (`streamGenerateContent?alt=sse`),
  `ResponsesTextProvider` para OpenAI y Grok (`POST /responses`, con
  `store: false`; xAI da Chat Completions por obsoleta), `MistralTextProvider`
  (`POST /chat/completions`) y `MiniMaxTextProvider` (`POST /chat/completions` en streaming
  con separación de `reasoning_content` y `content`). Lo común (lectura del SSE, errores HTTP y
  «Probar») está en `HttpTextProvider`. Ver D50.
- **Conectores de imágenes** (contrato `AiImageProvider`, base
  `HttpImageProvider`; los mensajes de error, compartidos con los de texto en
  `Concerns\DescribesApiErrors`). JSON sin streaming, hasta 180 s por
  petición; mientras se espera, Guzzle avisa (`progress`) y quien pide puede
  dar señales de vida. Devuelven `GeneratedImage` (bytes, tipo y tamaño leídos
  de los propios bytes) o lanzan `AiImageException` con un mensaje para quien
  redacta:
  - `GeminiImageProvider`: `generateContent` con `responseModalities: [IMAGE]`
    e `imageConfig {aspectRatio: 16:9, imageSize: 1K|2K}`. Una imagen por
    petición: para varias, a la vez (`Http::pool`). La que se mejora va inline
    delante del texto. Sale en JPEG (2K: 2752 × 1536). Con razonamiento puede
    mandar borradores: vale la última que no es un pensamiento.
  - `OpenAiImageProvider`: `/images/generations` y `/images/edits` en JSON, con
    `n`, `1536x1024`, `quality` y PNG en base64.
  - `XaiImageProvider`: las mismas rutas, sólo JSON, con `n`, `aspect_ratio:
    16:9`, `resolution` y `response_format: b64_json`; la que se mejora, como
    data URI en `image.url`.
  - `MiniMaxImageProvider`: `POST /image_generation` (modelo `image-01`) con
    `n`, `aspect_ratio: 16:9` y `response_format: base64`; la imagen a mejorar va
    en `subject_reference` como data URI.
  - `MistralImageProvider`: no hay API de imágenes; `POST /conversations` con
    la herramienta `image_generation` (beta). La imagen llega como URL firmada
    de un blob de Azure (o como `tool_file`, que se baja de `/files/{id}`), y
    sólo se descarga por HTTPS de los dominios de Mistral y de ese
    almacenamiento. Sale en 1024 × 768 (no hace caso del 16:9) y no sabe
    mejorar una imagen.

  Los filtros de contenido (`IMAGE_SAFETY` de Gemini, `moderation_blocked` de
  OpenAI, `input/output sensitive` de MiniMax…) se dicen como tales. Si de varias peticiones fallan algunas, se
  quedan las imágenes que han llegado.
- **Gemini:** el 2.0 Flash lo apagó Google el 2026-06-01 y los 2.5 sólo se
  sirven a proyectos que ya los usaban. Gemini 3.8 razona siempre: no hay
  «apagado», y `minimal` da error. Google escribe los resúmenes del
  razonamiento en inglés aunque se le pidan en español (probado); el texto de
  la página sí sale en español. No se manda `temperature`: los modelos 3.x lo
  ignoran.
- **Modal:** proveedor (selector si hay más de uno) y razonamiento, que se
  elige en cada petición con las opciones del proveedor
  (`AiProviderEnum::reasoningLevels()`, valores de `AiReasoningLevelEnum`):
  - Gemini, OpenAI, Grok y MiniMax: bajo, medio (por defecto) o alto.
  - Mistral: **razonar o no razonar** (por defecto, razonar). Sus modelos sólo
    admiten `reasoning_effort` `high` o `none`: `mistral-medium-3-5` rechaza
    `low` con un 400 (probado). Razonar manda `high`; no razonar no manda
    `reasoning_effort`.

  Un nivel que el proveedor no admite da 422. El navegador recuerda el último
  proveedor y, de cada uno, el último razonamiento elegido; si ya no están en la
  lista, usa los de por defecto.

  La instrucción admite hasta 50 000 caracteres: cabe una noticia o una guía
  pegada. Dos sugerencias rellenan la plantilla, cambian el modo y dejan el
  cursor al final para pegar el original:
  - **«Noticia propia a partir de otra»** (crear): los mismos hechos, datos,
    fechas y nombres, con otras palabras, otra estructura y otro titular, sin
    copiar frases ni añadir nada.
  - **«Actualizar una guía antigua»** (editar la abierta; en una página nueva,
    crear a partir de la que se pegue): versiones, comandos, rutas y paquetes
    al día, fuera lo que ya no exista, y una nota en lo que no pueda
    confirmar, en vez de inventarlo.
- **Instrucción de sistema** (`ContentAiService::buildSystemInstruction()`):
  primero la editorial, después el contexto (plataforma y título) y al final
  las reglas fijas, que no se editan desde el panel (D50):
  - las del modo: el resultado se lee con ellas (el bloque `---` con título y
    slug al crear, las marcas de bloque al editar o corregir);
  - **títulos**: nada de h1 ni h2 (son el título del contenido y el de la
    página, y los pone la web), los del texto desde h3, y sin repetir el título
    de la página al principio;
  - **estilo**: sin emojis ni símbolos decorativos salvo que se pidan (al
    corregir se conservan los del original, sin añadir otros), sin negrita en
    cada frase ni listas de «**Etiqueta:** texto» por sistema, sin cierres de
    relleno ni preguntas al lector, y sin abusar de la raya.

  La editorial (`editorialInstruction()`) es, por este orden:
  1. la del **perfil de editor** de la entrada («Perfil de editor (IA)» en la
     ficha, junto a «Tipo»; `contents.editor_profile_id`), que **sustituye** a la
     de la plataforma. Los perfiles (guía, noticia, blog…) se crean en la ficha
     de la plataforma, pestaña «Perfiles de editor», y sólo valen en su
     plataforma: la ficha sólo ofrece los suyos, al cambiar de plataforma se
     vacía, y el modelo quita uno ajeno al guardar
     (`Content::dropForeignEditorProfile()`). Se elige a mano: el tipo de la
     entrada no influye. Borrar un perfil devuelve sus entradas a la
     instrucción de la plataforma;
  2. la de la **plataforma** (`platforms.system_instruction`, sección
     «Asistente IA» de su ficha);
  3. la genérica, `DEFAULT_EDITORIAL_INSTRUCTION`.

  El modal dice cuál se aplica («Perfil de editor»). Ninguna sale por la API.
  Ver D51. Hay instrucciones y perfiles de ejemplo para copiar y pegar en
  [ia-instrucciones-de-ejemplo.md](ia-instrucciones-de-ejemplo.md).
- **Modos** (`AiModeEnum`):
  1. `create`: título, slug y cuerpo de una página nueva. En «Añadir página»
     rellena el formulario sin guardar. Con una página abierta, antes la guarda
     (si no se puede, no sigue), crea la nueva al final con su contenido de una
     vez (si se rechaza, no queda una página vacía), suelta el bloqueo de la
     actual y abre la nueva. Para cambiar la página abierta está `edit`.
  2. `edit`: reescribe o amplía la página abierta. «Reemplazar contenido actual»
     o «Añadir al final».
  3. `correct`: sólo ortografía, puntuación y estilo.
- **Qué recibe la IA:** la página en Markdown (Editor.js se convierte antes) o
  en HTML si es HTML. Nunca el JSON de Editor.js. Los bloques sin equivalente
  en Markdown (imágenes subidas, avisos, vídeos, tarjetas de enlace…) le llegan
  como marcas `[[BLOQUE_1]]` que no debe tocar; al volver se pone en cada una el
  bloque original, intacto. En el modal se ven como «[bloque 1: se conserva
  tal cual]». Si la IA quita alguna, el resultado lo avisa. Ver
  [decisiones-tecnicas.md](decisiones-tecnicas.md) D44. Mientras escribe, el
  autoguardado sigue funcionando (D46).
- **Títulos del resultado** (`fixHeadings()`, `fixHtmlHeadings()`), aunque la
  regla ya se lo pida: si empieza repitiendo el título de la página, se quita
  y lo que colgaba de él sube para empezar en h3; si usa h1 o h2, todo baja lo
  justo para empezar en h3. En los dos casos se conserva la jerarquía (hasta
  h6) y sale un aviso. No se tocan las líneas de los bloques de código (un
  `# comentario` no es un título) ni los bloques que la IA no ve: se arregla
  antes de volver a ponerlos. El conversor a Editor.js aplanaba todo a h3; sólo
  queda como red de seguridad.
- **Aplicar:** el resultado entra en el editor sin guardar. «Deshacer lo de
  la IA» (`undoAiAction`, aviso encima del formulario) lo devuelve a como
  estaba antes de aplicarlo, desde la caché del servidor (un día, por pestaña
  y página). Guardar lo olvida.
- **Stream** `POST /admin/contents/{content}/pages/ai/stream`
  (`ContentPageAiStreamController`), con `provider` (uno activo y con clave
  legible; si no, 422) y `reasoning_level`: `thought` y `content` mientras
  escribe; al terminar, `complete` (ya en el formato de la página, con avisos)
  y `done`. Si algo falla, sólo `error`: sin saldo o con el límite de gasto
  alcanzado (402; 429 con `insufficient_quota` en OpenAI; 403 que habla de
  «credits» o «spending limit» en Grok), clave sin permiso, cuota agotada, modelo que
  no existe, petición bloqueada o negativa del modelo, respuesta vacía. Una
  respuesta cortada (`MAX_TOKENS` en Gemini, `response.incomplete` en
  Responses, `finish_reason: length` en Mistral, los filtros de seguridad…)
  llega con su aviso.
- **Límite:** `throttle:content-ai`, por usuario y sumando todos los
  proveedores: 20 por minuto y 300 por hora (`config/rate_limits.php`;
  `RATE_LIMIT_CONTENT_AI` y `RATE_LIMIT_CONTENT_AI_HOUR` en `.env`). Holgado a
  propósito para no cortar a quien redacta; corta bucles y scripts. Al pasarlo,
  el modal lo dice.
- **Cerrar el modal** mientras escribe detiene la petición.

### Portadas con IA

En el campo de portada de «Datos» de la entrada (al editarla; al crearla aún no
existe) y en el de cada página («Datos de la página»), tres acciones
(`AiCoverImageActions`, con la lógica en `HasAiCoverImages`):

- **Generar con IA**: si hay algún proveedor usable con modelo de imágenes.
- **Mejorar con IA**: además, con una imagen en el campo (la guardada o una
  recién subida) y un proveedor que sepa mejorar (todos menos Mistral).
- **Deshacer**: tras poner una imagen de la IA y hasta guardar. Devuelve el
  campo a como estaba antes de la primera (`takeAiCoverUndo()`); una subida
  sin guardar no se puede devolver, y el campo queda vacío.

El modal (`partials/ai-image-modal.blade.php`, componente Alpine
`contentAiImages` de `resources/js/filament/ai-images.js`) pide en cada
petición el proveedor, cuántas (de 1 a 5), la calidad del proveedor
(`AiProviderEnum::imageQualities()`), la casilla «Usar los colores de la
plataforma» (si la plataforma los tiene, `platforms.theme_colors`) y qué tiene
que salir. El navegador recuerda proveedor, cantidad, calidad y casilla.

- **El prompt** (`ContentAiImageService::buildPrompt()`) lleva lo que se
  escribe y, sin que se vea, la plataforma, el título, el extracto y la página;
  portada apaisada 16:9 con el motivo en el centro; sin texto, letras ni
  logotipos salvo que se pidan; sin el aspecto genérico de imagen de IA; y, con
  la casilla, los colores con su papel («#0F172A (fondo)…») para que la imagen
  se integre en la web y cuide el contraste con el fondo.
- **La petición** `POST /admin/contents/{content}/ai/images`
  (`ContentAiImageController`, límite `content-ai`): SSE con `image` por cada
  una, `done`, o sólo `error`. Una imagen puede tardar hasta un par de minutos
  y nginx corta a los 60 s sin datos: mientras espera manda `: ping` cada 5 s
  (con la opción `progress` de Guzzle).
- **Las candidatas** se recortan al centro a 16:9 y se guardan como subida
  temporal de Livewire, sólo para enseñarlas; las que no se eligen las borra
  Livewire a las 24 h.
- **Elegir una** («Usar esta»): el navegador la descarga y se la da al campo
  como una subida más, sustituyendo a la que hubiera. Así pasa por el mismo
  recorte del campo (1600 × 900) y se guarda con el formulario por el camino de
  siempre, en WebP (D40). Hasta guardar no cambia nada.
- **Mejorar**: la imagen del campo no la manda el navegador; al abrir el modal
  se apunta en la caché (un token de esa persona y ese contenido, 24 h) y el
  servidor la lee de ahí, en JPEG de 2048 px como mucho.

Ver D53 en [decisiones-tecnicas.md](decisiones-tecnicas.md). **Probado con la
API real el 2026-10-17** con Gemini (`gemini-nano-banana-2.1`: generar 2 en
unos 20 s, mejorar, deshacer y guardar, en la entrada y en una página) y con el
conector de Mistral (generar). Grok y OpenAI, sólo con simulaciones.

**Probado con la API real el 2026-10-17:** Gemini (`gemini-3.8-flash`) y Mistral
(`mistral-medium-3-5`, con razonamiento y sin él), también las dos sugerencias
nuevas: ninguno puso h1, h2 ni emojis; Mistral repitió el título de la página
en h3 con los apartados en h4, y el arreglo lo dejó en h3. Grok: la clave
responde, pero la cuenta estaba sin saldo. OpenAI: sin clave todavía.

*Fijado por `tests/Feature/Content/ContentPageAiAssistantTest.php`,
`tests/Feature/Content/ContentAiCoverImagesTest.php`,
`tests/Feature/Ai/AiImageProvidersTest.php`,
`tests/Feature/Content/EditorProfileTest.php`,
`tests/Feature/Ai/AiTextProvidersTest.php` y
`tests/Feature/Filament/AiProviderResourceTest.php`.*

---

> Creado: 2026-05-25 · Última revisión: 2026-12-07
