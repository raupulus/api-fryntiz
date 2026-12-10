# Contrato API V2 — Ingesta y sincronización de contenidos (`/api/v2/content/*`)

> Este archivo documenta el **contrato HTTP completo** de la API V2 administrativa de
> ingesta de contenidos y medios.
>
> - **¿Vas a pasarle el contrato a un agente de IA para implementar un cliente?**
>   Usa el documento autocontenido listo para copiar y pegar:
>   [`content-ingestion-agent-contract.md`](content-ingestion-agent-contract.md).
> - **¿Necesitas el diseño interno (servicios, políticas, configuración)?**
>   Ver [`docs/info/content-ingestion.md`](../../content-ingestion.md).

---

## 1. Base, autenticación y reglas comunes

- **Base URL:** `https://api.raupulus.dev/api/v2/content` (en local: `{APP_URL}/api/v2/content`).
- **Autenticación obligatoria:** cabecera `Authorization: Bearer <token>` con un token Sanctum emitido para un usuario **activo** con rol **`Admin`** o **`SuperAdmin`** y ability **`content:write`**.
  - Un token de sesión (`session`) o de dispositivo IoT (`hardware:write`, etc.) responde `403`.
  - Un usuario `User`, `Editor`, inactivo o eliminado responde `401`/`403`.
  - Emisión por consola: `php artisan api:token:create <email> "<nombre>" --abilities=content:write [--expires-days=90]`.
  - Emisión por panel: `/admin/api-tokens/create` → tipo *Ingesta de contenidos (content:write)*.
- **Cabeceras recomendadas:**
  - `Authorization: Bearer <token>`
  - `Accept: application/json`
  - `Content-Type: application/json` (en endpoints JSON) o `multipart/form-data` (en `POST /media` y `POST /media/{file}/replace`)
  - `Accept-Language: es` (opcional; por defecto español)
- **Rate limits (por token):**
  - General de ingesta: **`60 req/min`** (`content-ingestion`)
  - Escrituras multimedia (`POST /media`, `PATCH /media/{file}`, `POST /media/{file}/replace`, `DELETE /media/{file}`): **`30 req/min`** (`content-ingestion-media`)
  - Si se supera, responde `429` con envelope JSON y cabecera `Retry-After`.
- **Envelope V2 estándar:**
  - Éxito: `{"success": true, "message": "...", "data": ...}`
  - Colección paginada: añade `"meta": {"total", "per_page", "current_page", "last_page", "from", "to"}`
  - Error: `{"success": false, "message": "..."}` (y `"errors": {"campo": ["..."]}` en `422`)
  - Borrado (`DELETE`): `204 No Content` con cuerpo vacío.
- **Parámetro `platform` SIEMPRE obligatorio:** nunca existe plataforma por defecto. Si falta o no existe en `platforms`, responde `422` con `errors.platform`.
- **Idioma único:** instancia monolingüe `'es'` (`supports_translations: false`). `locale` solo acepta `'es'` o `null` (cualquier otro valor responde `422`).
- **Fechas:** todas las fechas de entrada ISO 8601 (`published_at`, `created_at`, `updated_at`, `extra.scheduled_at`, `updated_since`) se normalizan a **UTC** y las respuestas siempre las devuelven en ISO 8601 UTC (`...Z`).
- **API V1:** eliminada (`410 Gone`).

---

## 2. Mapa de endpoints

| Método | Ruta | Throttle | Código éxito | Descripción |
|---|---|---|---|---|
| `GET` | `/api/v2/content/collections` | `60/min` | `200` | Descubre colecciones activas, alias y plataformas disponibles |
| `POST` | `/api/v2/content/media` | `30/min` | `201` | Sube imagen (WebP + miniaturas) o GIF/PDF |
| `GET` | `/api/v2/content/media/{file}` | `60/min` | `200` | Consulta metadatos y URLs de un archivo |
| `PATCH` | `/api/v2/content/media/{file}` | `30/min` | `200` | Actualiza `alt` y/o `title` sin tocar el binario |
| `POST` | `/api/v2/content/media/{file}/replace` | `30/min` | `200` | Sustituye píxeles manteniendo `id` y URLs (solo imágenes convertibles) |
| `DELETE` | `/api/v2/content/media/{file}` | `30/min` | `204` | Elimina el archivo, miniaturas y ficheros físicos |
| `GET` | `/api/v2/content/{collection}` | `60/min` | `200` | Lista paginada (incluye borradores e inactivas), `?platform=` obligatorio |
| `POST` | `/api/v2/content/{collection}` | `60/min` | `201` | Crea nueva entrada (`platform` obligatorio en body) |
| `GET` | `/api/v2/content/{collection}/{slug}` | `60/min` | `200` | Detalle completo en Markdown (incluye borradores), `?platform=` obligatorio |
| `PUT` | `/api/v2/content/{collection}/{slug}` | `60/min` | `200` | Actualización completa (`platform` obligatorio en body o `?platform=`) |
| `PATCH` | `/api/v2/content/{collection}/{slug}` | `60/min` | `200` | Actualización parcial segura (`platform` obligatorio en body o `?platform=`) |
| `DELETE` | `/api/v2/content/{collection}/{slug}` | `60/min` | `204` | Borrado lógico (`SoftDeletes`), `?platform=` obligatorio |

---

## 3. Descubrimiento

### `GET /api/v2/content/collections`

Devuelve todas las colecciones habilitadas, sus alias, capacidades y la lista real de plataformas de la instancia.

- **Respuesta `200`:**

```json
{
  "success": true,
  "message": "Operación exitosa",
  "data": {
    "collections": [
      {
        "key": "blog",
        "label": "Blog / Artículos",
        "type_slug": "blog",
        "aliases": ["posts"],
        "content_format": "markdown",
        "supports_translations": false,
        "available_locales": ["es"],
        "requires_platform": true
      },
      {
        "key": "pages",
        "label": "Páginas",
        "type_slug": "page",
        "aliases": ["page"],
        "content_format": "markdown",
        "supports_translations": false,
        "available_locales": ["es"],
        "requires_platform": true
      }
    ],
    "platforms": [
      { "slug": "portfolio", "name": "Portfolio" },
      { "slug": "chipiona", "name": "Chipiona" }
    ]
  }
}
```

Colecciones resueltas dinámicamente desde `content_available_types` (incluye cualquier tipo existente o nuevo creado en BD, además de los alias habituales): `blog` (`posts`), `guides` (`guide`), `pages` (`page`), `projects` (`project`), `news` (`new`), `documentation` (`docs`), `sections` (`section`), `devices` (`device`), `products` (`product`), `advertising`, `sponsored`, y cualquier otro `slug` (o su plural) presente en `content_available_types`.

---

## 4. Gestión multimedia (`/api/v2/content/media*`)

### `POST /api/v2/content/media`

Sube un archivo binario (`multipart/form-data`).

| Campo | Tipo | Reglas | Descripción |
|---|---|---|---|
| `file` | file | `required`, máx. 20 MB, `SAFE_MIMES` (JPEG, PNG, GIF, WebP, BMP, HEIC/HEIF/AVIF con Imagick, PDF; **sin SVG**) | Archivo a subir. Imágenes convertibles pasan a WebP (máx. 1920×1080, EXIF eliminado) con hasta 5 miniaturas (`micro`, `small`, `medium`, `normal`, `large`). GIF y PDF se guardan sin miniaturas WebP. |
| `module` | string | `nullable`, `max:64`, `/^[a-z0-9_-]+$/` | Subcarpeta lógica (por defecto `content`) |
| `alt` | string\|null | `nullable`, `max:511` | Texto alternativo (`null` se guarda como `""`) |
| `title` | string\|null | `nullable`, `max:511` | Título descriptivo (`null` se guarda como `""`) |
| `is_private` | boolean | `nullable`, acepta `"true"`, `"false"`, `"1"`, `"0"` | Privado protegido por `FilePolicy` (por defecto `false`) |

- **Respuesta `201 Created`** (cabecera `Location: .../api/v2/content/media/{id}`):

```json
{
  "success": true,
  "message": "Archivo multimedia subido correctamente.",
  "data": {
    "id": 42,
    "module": "content",
    "name": "abc123.webp",
    "original_name": "portada.png",
    "mime_type": "image/webp",
    "is_image": true,
    "extension": "webp",
    "size": 48210,
    "width": 1280,
    "height": 720,
    "alt": "Portada del artículo",
    "title": "Portada principal",
    "is_private": false,
    "url": "https://api.raupulus.dev/file/get/content/42/abc123.webp",
    "download_url": "https://api.raupulus.dev/file/download/content/42/abc123.webp",
    "thumbnails": {
      "micro": "https://api.raupulus.dev/file/thumbnail/get/content/101/abc123.webp",
      "small": "https://api.raupulus.dev/file/thumbnail/get/content/102/abc123.webp",
      "medium": "https://api.raupulus.dev/file/thumbnail/get/content/103/abc123.webp",
      "normal": "https://api.raupulus.dev/file/thumbnail/get/content/104/abc123.webp"
    },
    "created_at": "2026-12-07T09:00:00.000000Z",
    "updated_at": "2026-12-07T09:00:00.000000Z"
  }
}
```

### `GET /api/v2/content/media/{file}`

Consulta un archivo por su ID numérico (`200 OK`). Aplica `FilePolicy::view` (`403` si es privado y pertenece a un `SuperAdmin` consultado por un `Admin`).

### `PATCH /api/v2/content/media/{file}`

Actualiza `alt` (`nullable|string|max:511`) y/o `title` (`nullable|string|max:511`). Si un campo se envía como `null`, se guarda como `""`. Aplica `FilePolicy::update`.

### `POST /api/v2/content/media/{file}/replace`

Sustituye los píxeles de una imagen convertible existente (`multipart/form-data` con campo `file` requerido) **conservando exactamente el mismo `id` y las mismas URLs** (regenerando miniaturas in-place).

- Responde **`422`** si el archivo destino es un **PDF** o un **GIF**, si el archivo nuevo no es imagen convertible o excede límites de píxeles/tamaño.
- Aplica `FilePolicy::update`.

### `DELETE /api/v2/content/media/{file}`

Elimina el registro, sus miniaturas y los ficheros físicos en disco (`204 No Content`). Aplica `FilePolicy::delete`.

---

## 5. Entradas de contenido (`/api/v2/content/{collection}*`)

### `GET /api/v2/content/{collection}?platform=<slug>`

Listado paginado (incluye borradores e inactivas). Un `Admin` solo ve los contenidos que puede gestionar (se excluyen los de autores `SuperAdmin`).

| Query param | Tipo | Obligatorio | Descripción |
|---|---|---|---|
| `platform` | string | **Sí** | Slug de la plataforma destino |
| `status` | string | No | `draft`, `programmed` (`scheduled`), `published`, `not-published`, `copyright-protected`, `to-remove` |
| `locale` | string | No | Solo `es` |
| `updated_since` | string (ISO 8601) | No | Filtra `updated_at >= fecha` (normalizado a UTC) |
| `q` | string (máx. 120) | No | Búsqueda parcial `ILIKE` por `slug` o `title` |
| `per_page` | int (1–100) | No | Elementos por página (por defecto `25`) |
| `page` | int | No | Número de página |

### `GET /api/v2/content/{collection}/{slug}?platform=<slug>`

Devuelve el detalle completo de la entrada (incluyendo borradores e inactivas), con `content` en Markdown nativo. Aplica `ContentPolicy::view` (`403` si un `Admin` consulta una entrada de un `SuperAdmin`).

### `POST /api/v2/content/{collection}`

Crea una nueva entrada (`201 Created` + cabecera `Location`).

| Campo | Tipo | Reglas | Descripción |
|---|---|---|---|
| `platform` | string | **required**, existe en `platforms.slug` | Plataforma destino (obligatorio) |
| `slug` | string | **required**, `max:255`, `/^[a-z0-9]+(?:-[a-z0-9]+)*$/`, no reservado (`highlights`) | Único por plataforma (incluso en papelera; duplicado → `409`) |
| `title` | string | **required**, `max:255` | Título de la publicación |
| `content` | string | **required** | Cuerpo en Markdown nativo (saneado XSS obligatorio) |
| `locale` | string\|null | `nullable`, `in:es` | Idioma (`es`) |
| `status` | string\|null | `nullable`, `draft\|programmed\|scheduled\|published\|not-published\|copyright-protected\|to-remove` | Por defecto `draft` |
| `is_active` | bool\|null | `nullable` | Por defecto `true` |
| `featured` | bool\|null | `nullable` | Por defecto `false` |
| `description` | string\|null | `nullable`, `max:1023` | Extracto (`contents.excerpt`) |
| `category` | string\|null | `nullable`, `max:100` | Categoría principal (`is_main = true`) |
| `subcategory` | string\|null | `nullable`, `max:100` | Subcategoría (hija de `category` al crearse; nunca reparenta raíces existentes) |
| `categories` | string[] | `nullable`, `max:20`, cada item `max:100` | Categorías adicionales |
| `tag` | string\|null | `nullable`, `max:100` | Etiqueta principal |
| `tags` | string[] | `nullable`, `max:30`, cada item `max:100` | Etiquetas adicionales |
| `cover_file_id` | int\|null | `nullable`, `ValidContentFile(requireImage: true)` | Portada (`contents.image_id` y fallback de `content_seo.image_id`) |
| `inline_file_ids` | int[] | `nullable`, `max:50`, `ValidContentFile(requireImage: false)` | Archivos vinculados en `content_files` (imágenes o PDFs) |
| `gallery` | object[] | `nullable`, `max:30` | `[{file_id (req, imagen), caption (max:511), position (0–1000)}]` |
| `youtube_url` | string\|null | `nullable`, `max:255`, formato YouTube válido | Normalizado a `watch?v={id}` y expuesto con `youtube_embed_url` |
| `seo` | object\|null | `nullable` | `{title (max:255), description (max:255), keywords (max:511)}` |
| `published_at` | string\|null | `nullable`, `date` | Fecha ISO 8601 → UTC |
| `created_at` | string\|null | `nullable`, `date` | Fecha ISO 8601 → UTC |
| `updated_at` | string\|null | `nullable`, `date` | Fecha ISO 8601 → UTC |
| `extra` | object\|null | `nullable` | `{technologies[], visibility{}, comments{}, is_obsolete, scheduled_at, metadata{}, seo{image_id, image_alt, distribution (global\|local\|ui), revisit_after, robots, og_type, twitter_card, twitter_creator}}` |

### `PUT /api/v2/content/{collection}/{slug}` y `PATCH /api/v2/content/{collection}/{slug}`

- `platform` obligatorio en el body (se admite también en query `?platform=` si no viaja en el body).
- **`PUT`**: actualización completa (`title` y `content` obligatorios).
- **`PATCH`**: actualización parcial segura:
  - Los campos omitidos no se tocan.
  - Las subclaves omitidas dentro de `seo` no se pisan.
  - Enviar `"status": null` **nunca** degrada el estado actual.
  - Intentar retroceder un contenido `published` a otro estado (p. ej. `draft`) responde **`422`** (para ocultarlo, enviar `"is_active": false`; para eliminarlo, usar `DELETE`).
  - Si la página primaria está bloqueada por otro editor en el panel, responde **`409 Conflict`**.
  - Al sustituir `cover_file_id`, si la portada anterior queda huérfana se borra limpiamente; si sigue referenciada en otro contenido/galería se conserva.

### `DELETE /api/v2/content/{collection}/{slug}?platform=<slug>`

Borrado lógico (`SoftDeletes`). Responde **`204 No Content`** sin cuerpo. El slug sigue reservado en esa plataforma (`409` si se intenta recrear).

---

## 6. Códigos de estado HTTP

| Código | Cuándo ocurre |
|---|---|
| `200 OK` | Lectura o actualización exitosa |
| `201 Created` | Archivo subido o entrada creada (incluye cabecera `Location`) |
| `204 No Content` | Eliminación exitosa (cuerpo vacío) |
| `401 Unauthorized` | Sin token o token inválido/expirado/usuario desactivado |
| `403 Forbidden` | Token sin `content:write`, rol `User`/`Editor`, o `Admin` accediendo a recurso de `SuperAdmin` |
| `404 Not Found` | Colección no registrada, archivo inexistente o entrada no encontrada en esa plataforma |
| `409 Conflict` | Slug ya existente en la plataforma (incluso en papelera) o página bloqueada por otro editor |
| `410 Gone` | Intento de uso de `/api/v1/*` |
| `422 Unprocessable Entity` | Falta `platform`, `locale != 'es'`, slug reservado, archivo no seguro/PDF en replace, transición de estado prohibida o validación fallida |
| `429 Too Many Requests` | Rate limit excedido (respetar cabecera `Retry-After`) |

---

> Creado: 2026-12-07 · Última revisión: 2026-12-10
