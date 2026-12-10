# Contrato Copy-Paste para Agentes IA — Consumo de la API V2 de Ingesta de Contenidos (Api Raupulus)

> **Instrucciones de uso:** Copia y pega TODO el bloque siguiente en el prompt o contexto de
> cualquier agente de IA que vaya a implementar un cliente, CLI, pipeline CI/CD o sincronizador
> contra la API V2 de ingesta de contenidos de **Api Raupulus**. Contiene el contrato completo,
> reglas obligatorias, flujo paso a paso, ejemplos reales y manejo de errores; el agente no
> necesita acceso al código fuente del servidor.

````markdown
# CONTRATO DE INTEGRACIÓN — API V2 DE INGESTA DE CONTENIDOS (API RAUPULUS)

Vas a implementar un cliente consumidor de la **API V2 administrativa de ingesta de contenidos** de Api Raupulus. Cumple estrictamente todas las reglas de este contrato.

## 1. Configuración base y autenticación

- **Base URL:** `https://api.raupulus.dev/api/v2/content` (configurable por variable de entorno, p. ej. `API_BASE_URL`).
- **NO usar `/api/v1/*`**: la V1 fue eliminada y devuelve siempre `410 Gone`.
- **Autenticación:** Laravel Sanctum Bearer Token con ability `content:write`, emitido para un usuario `Admin` o `SuperAdmin` activo.
- **Cabeceras obligatorias en todas las peticiones:**
  - `Authorization: Bearer <API_TOKEN>`
  - `Accept: application/json`
  - `Accept-Language: es`
  - En JSON: `Content-Type: application/json`
  - En subidas de archivos: `multipart/form-data` (NO fijar `Content-Type: application/json`)

## 2. Formato del envelope de respuesta (inmutable)

Todas las respuestas (excepto `204 No Content`, que tiene cuerpo vacío) usan este sobre JSON:

```json
// Éxito simple (200 / 201)
{
  "success": true,
  "message": "Operación exitosa",
  "data": { }
}

// Colección paginada (200)
{
  "success": true,
  "message": "Operación exitosa",
  "data": [ ],
  "meta": {
    "total": 42,
    "per_page": 25,
    "current_page": 1,
    "last_page": 2,
    "from": 1,
    "to": 25
  }
}

// Error (401, 403, 404, 409, 429, 500)
{
  "success": false,
  "message": "Descripción del error"
}

// Error de validación (422)
{
  "success": false,
  "message": "Los datos proporcionados no son válidos.",
  "errors": {
    "platform": ["El parámetro platform es obligatorio."]
  }
}
```

## 3. Invariantes críticas (NO violar nunca)

1. **`platform` es SIEMPRE obligatorio (sin valor por defecto):**
   - En `GET /{collection}`, `GET /{collection}/{slug}` y `DELETE /{collection}/{slug}`: enviar `?platform=<slug>`.
   - En `POST /{collection}`, `PUT /{collection}/{slug}` y `PATCH /{collection}/{slug}`: enviar `"platform": "<slug>"` en el body JSON (en `PUT`/`PATCH` también se admite `?platform=<slug>` en query si no va en body).
   - Si falta o el slug no existe en `platforms`, el servidor devuelve `422` con `errors.platform`.
2. **Idioma único `'es'`:** `supports_translations` es `false`. Enviar `"locale": "es"` u omitirlo; cualquier otro idioma (`"en"`, `"fr"`, etc.) devuelve `422`.
3. **Slugs:** solo minúsculas kebab-case (`^[a-z0-9]+(?:-[a-z0-9]+)*$`). Nunca usar el slug reservado `highlights` (`422`). El slug es único por plataforma incluso si fue eliminado lógicamente (`409 Conflict`).
4. **Publicación irreversible:** un contenido en estado `published` NO puede volver a `draft` (`422` en `errors.status_id`). Para ocultarlo públicamente, envía `PATCH` con `{"platform": "...", "is_active": false}`; para eliminarlo, usa `DELETE`.
5. **Markdown puro y XSS:** el servidor almacena Markdown nativo y aplica saneado XSS obligatorio (`<script>`, `<iframe>`, `onerror`, `javascript:` son eliminados). No envíes HTML crudo peligroso; escribe Markdown estándar (títulos, párrafos, listas, tablas, bloques de código, imágenes con URLs de `/api/v2/content/media`).
6. **Imágenes y archivos en 2 pasos:** primero sube los binarios en `POST /api/v2/content/media`, obtén `data.id` y `data.url`, y luego enlázalos en la entrada (`cover_file_id`, `inline_file_ids`, `gallery`, y en el Markdown como `![alt](url)`).
7. **Textos accesibles (`alt` y `title`) en medios:** el atributo `alt` de las imágenes de galería vive en `files.alt` (se define en `POST /media` o `PATCH /media/{file}`), NO en cada elemento de `gallery[]`. Si envías `null` en `alt` o `title` de `/media`, el servidor guarda `""`.
8. **Límites de longitud críticos:**
   - `title`: máx. `255`
   - `description` (extracto): máx. `1023`
   - `seo.title`: máx. `255`
   - `seo.description`: **máx. `255`** (¡no 320!)
   - `seo.keywords`: máx. `511`
   - `gallery[].caption`: máx. `511`
9. **Rate limits por token:** `60 req/min` en ingesta general y `30 req/min` en escrituras `/media`. Ante `429`, leer cabecera `Retry-After` (segundos) y aplicar backoff antes de reintentar.

## 4. Flujo paso a paso recomendado para un cliente/sincronizador

### Paso 0 — Descubrir colecciones y plataformas válidas

```http
GET /api/v2/content/collections
Authorization: Bearer <TOKEN>
Accept: application/json
```

Respuesta `200`:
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
      }
    ],
    "platforms": [
      { "slug": "portfolio", "name": "Portfolio" },
      { "slug": "chipiona", "name": "Chipiona" }
    ]
  }
}
```

Colecciones disponibles dinámicamente desde `content_available_types` (cualquier tipo existente en BD funciona por su `slug` o plural; habituales con alias): `blog` (`posts`), `guides` (`guide`), `pages` (`page`), `projects` (`project`), `news` (`new`), `documentation` (`docs`), `sections` (`section`), `devices` (`device`), `products` (`product`), `advertising`, `sponsored`.

### Paso 1 — Subir archivos multimedia (portada, inline, galería o PDFs)

```http
POST /api/v2/content/media
Authorization: Bearer <TOKEN>
Accept: application/json
Content-Type: multipart/form-data

file=@./portada.png
module=content
alt=Esquema de antena LoRa 868 MHz
title=Portada guía LoRa
is_private=false
```

- Acepta: JPEG, PNG, GIF, WebP, BMP, HEIC/HEIF/AVIF (si Imagick está habilitado), PDF. Máx. 20 MB. **NO acepta SVG.**
- Imágenes convertibles → convertidas automáticamente a WebP (sin EXIF) + hasta 5 miniaturas (`micro`, `small`, `medium`, `normal`, `large`).
- GIF y PDF → almacenados tal cual sin miniaturas WebP (`thumbnails: []`).
- `is_private` acepta `"true"`, `"false"`, `"1"`, `"0"`.

Respuesta `201 Created`:
```json
{
  "success": true,
  "message": "Archivo multimedia subido correctamente.",
  "data": {
    "id": 42,
    "module": "content",
    "name": "x9k2m1.webp",
    "original_name": "portada.png",
    "mime_type": "image/webp",
    "is_image": true,
    "extension": "webp",
    "size": 48210,
    "width": 1280,
    "height": 720,
    "alt": "Esquema de antena LoRa 868 MHz",
    "title": "Portada guía LoRa",
    "is_private": false,
    "url": "https://api.raupulus.dev/file/get/content/42/x9k2m1.webp",
    "download_url": "https://api.raupulus.dev/file/download/content/42/x9k2m1.webp",
    "thumbnails": {
      "micro": "https://api.raupulus.dev/file/thumbnail/get/content/101/x9k2m1.webp",
      "small": "https://api.raupulus.dev/file/thumbnail/get/content/102/x9k2m1.webp",
      "medium": "https://api.raupulus.dev/file/thumbnail/get/content/103/x9k2m1.webp",
      "normal": "https://api.raupulus.dev/file/thumbnail/get/content/104/x9k2m1.webp"
    },
    "created_at": "2026-12-07T09:00:00.000000Z",
    "updated_at": "2026-12-07T09:00:00.000000Z"
  }
}
```

Operaciones adicionales sobre medios:
- Consultar: `GET /api/v2/content/media/{file_id}` (`200`)
- Editar `alt`/`title` sin cambiar el archivo: `PATCH /api/v2/content/media/{file_id}` con JSON `{"alt": "...", "title": "..."}` (`200`)
- Reemplazar imagen **manteniendo el mismo `id` y URLs** (sin romper Markdown publicado): `POST /api/v2/content/media/{file_id}/replace` (`multipart/form-data` con `file=@./nueva.png`, solo imágenes convertibles; sobre PDF o GIF responde `422`)
- Eliminar: `DELETE /api/v2/content/media/{file_id}` (`204 No Content`)

### Paso 2 — Comprobar si la entrada ya existe (decidir `POST` vs `PATCH`/`PUT`)

```http
GET /api/v2/content/blog/guia-antenas-lora?platform=portfolio
Authorization: Bearer <TOKEN>
Accept: application/json
```

- `200 OK` → la entrada existe (incluso si es borrador o inactiva). Usar `PATCH` o `PUT`.
- `404 Not Found` → no existe en esa plataforma/colección. Usar `POST`.
- Para sincronización incremental de una colección completa:
  `GET /api/v2/content/blog?platform=portfolio&updated_since=2026-12-01T00:00:00Z&per_page=50&page=1`
  (filtros opcionales: `status`, `locale=es`, `updated_since`, `q`, `per_page` 1–100, `page`).

### Paso 3A — Crear entrada (`POST /api/v2/content/{collection}`)

```http
POST /api/v2/content/blog
Authorization: Bearer <TOKEN>
Accept: application/json
Content-Type: application/json
```

```json
{
  "platform": "portfolio",
  "locale": "es",
  "slug": "guia-antenas-lora",
  "title": "Guía práctica de antenas LoRa",
  "status": "draft",
  "is_active": true,
  "featured": false,
  "description": "Cómo elegir antenas y calcular ganancia en bandas ISM.",
  "content": "## Introducción\n\nContenido en **Markdown** nativo.\n\n![Esquema](https://api.raupulus.dev/file/get/content/43/esquema.webp)",
  "category": "Electrónica",
  "subcategory": "Radiofrecuencia",
  "categories": ["Hardware"],
  "tag": "LoRa",
  "tags": ["Antenas", "Programación"],
  "cover_file_id": 42,
  "inline_file_ids": [43, 44],
  "gallery": [
    { "file_id": 45, "caption": "Mástil en azotea", "position": 0 },
    { "file_id": 46, "caption": "Conector SMA", "position": 1 }
  ],
  "youtube_url": "https://youtu.be/dQw4w9WgXcQ",
  "seo": {
    "title": "Guía práctica de antenas LoRa",
    "description": "Cómo elegir antenas y calcular ganancia en redes LoRa.",
    "keywords": "lora, antenas, radiofrecuencia"
  },
  "published_at": null,
  "created_at": "2026-12-01T09:00:00+01:00",
  "updated_at": "2026-12-07T10:00:00+01:00",
  "extra": {
    "technologies": ["ESP32", "LoRaWAN"],
    "is_obsolete": false,
    "scheduled_at": null,
    "visibility": {
      "home": true,
      "menu": false,
      "footer": false,
      "sidebar": true,
      "search": true,
      "archive": true,
      "rss": true,
      "sitemap": true,
      "sitemap_news": false
    },
    "comments": {
      "enabled": true,
      "anonymous": false
    },
    "metadata": {
      "web": "https://raupulus.dev",
      "github": "https://github.com/raupulus/lora-guide",
      "gitlab": null,
      "telegram_channel": null,
      "youtube_channel": null,
      "mastodon": null,
      "twitter": null
    },
    "seo": {
      "image_alt": "Esquema de antena LoRa",
      "distribution": "global",
      "robots": "index, follow",
      "og_type": "article",
      "twitter_card": "summary_large_image",
      "twitter_creator": "@raupulus"
    }
  }
}
```

Estados válidos en `status`: `draft`, `programmed` (alias `scheduled`, requiere `extra.scheduled_at`), `published`, `not-published`, `copyright-protected`, `to-remove`.
Valores válidos en `extra.seo.distribution`: `global`, `local`, `ui`.
Nota sobre `extra.seo.image_id`: omite esta clave para heredar automáticamente `cover_file_id`; envíala con un ID de imagen para usar una imagen SEO distinta, o con `null` para desvincularla explícitamente.

Respuesta `201 Created`:
```json
{
  "success": true,
  "message": "Contenido creado correctamente.",
  "data": {
    "collection": "blog",
    "platform": { "id": 1, "slug": "portfolio", "name": "Portfolio" },
    "id": 105,
    "slug": "guia-antenas-lora",
    "type": "blog",
    "locale": "es",
    "available_locales": ["es"],
    "title": "Guía práctica de antenas LoRa",
    "description": "Cómo elegir antenas y calcular ganancia en bandas ISM.",
    "content": "## Introducción\n\nContenido en **Markdown** nativo.\n\n![Esquema](https://api.raupulus.dev/file/get/content/43/esquema.webp)",
    "status": "draft",
    "is_active": true,
    "featured": false,
    "is_obsolete": false,
    "public_url": "https://api.raupulus.dev/api/v2/platforms/portfolio/contents/guia-antenas-lora",
    "youtube_url": "https://www.youtube.com/watch?v=dQw4w9WgXcQ",
    "youtube_embed_url": "https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ",
    "cover": { "id": 42, "url": "...", "alt": "Esquema de antena LoRa 868 MHz", "thumbnails": { } },
    "gallery": [
      { "id": 45, "url": "...", "alt": "...", "caption": "Mástil en azotea", "position": 0 }
    ],
    "inline_files": [
      { "id": 43, "url": "...", "is_image": true }
    ],
    "categories": [
      { "id": 10, "slug": "electronica", "name": "Electrónica", "parent_id": null, "is_main": true }
    ],
    "tags": [
      { "id": 20, "slug": "lora", "name": "LoRa" }
    ],
    "technologies": [
      { "id": 5, "slug": "esp32", "name": "ESP32" }
    ],
    "seo": {
      "title": "Guía práctica de antenas LoRa",
      "description": "Cómo elegir antenas y calcular ganancia en redes LoRa.",
      "keywords": "lora, antenas, radiofrecuencia",
      "image_id": 42,
      "image_alt": "Esquema de antena LoRa",
      "distribution": "global",
      "revisit_after": "7 days",
      "robots": "index, follow",
      "og_type": "article",
      "twitter_card": "summary_large_image",
      "twitter_creator": "@raupulus"
    },
    "metadata": {
      "web": "https://raupulus.dev",
      "telegram_channel": null,
      "youtube_channel": null,
      "youtube_video": "https://www.youtube.com/watch?v=dQw4w9WgXcQ",
      "youtube_video_id": "dQw4w9WgXcQ",
      "gitlab": null,
      "github": "https://github.com/raupulus/lora-guide",
      "mastodon": null,
      "twitter": null
    },
    "visibility": {
      "home": true, "menu": false, "footer": false, "sidebar": true,
      "search": true, "archive": true, "rss": true, "sitemap": true, "sitemap_news": false
    },
    "comments": { "enabled": true, "anonymous": false },
    "scheduled_at": null,
    "published_at": null,
    "created_at": "2026-12-01T08:00:00.000000Z",
    "updated_at": "2026-12-07T09:00:00.000000Z"
  }
}
```

### Paso 3B — Actualizar parcialmente (`PATCH /api/v2/content/{collection}/{slug}`)

Ideal para publicar un borrador o modificar solo campos concretos sin pisar el resto (las subclaves omitidas de `seo` se conservan intactas y `"status": null` nunca degrada el estado):

```http
PATCH /api/v2/content/blog/guia-antenas-lora
Authorization: Bearer <TOKEN>
Accept: application/json
Content-Type: application/json
```

```json
{
  "platform": "portfolio",
  "status": "published",
  "seo": {
    "description": "Nueva meta descripción de máximo 255 caracteres."
  }
}
```

Para reemplazo completo de todos los campos, usar `PUT /api/v2/content/{collection}/{slug}` (requiere `platform`, `title` y `content`).

### Paso 3C — Eliminar lógicamente (`DELETE /api/v2/content/{collection}/{slug}?platform=<slug>`)

```http
DELETE /api/v2/content/blog/guia-antenas-lora?platform=portfolio
Authorization: Bearer <TOKEN>
Accept: application/json
```

Responde `204 No Content` (cuerpo vacío).

## 5. Estrategia obligatoria de manejo de errores en el cliente

| HTTP | Significado | Acción del cliente |
|---|---|---|
| `401` | Token ausente, revocado, expirado o cuenta inactiva | Abortar y reportar fallo de credenciales (no reintentar en bucle) |
| `403` | Token sin `content:write`, rol no admin, o recurso propiedad de `SuperAdmin` con token `Admin` | Abortar esa operación y registrar permiso insuficiente |
| `404` | Colección inválida o entrada inexistente en esa plataforma | Si era `GET` previo a sincronizar, proceder con `POST` |
| `409` | Slug duplicado en la plataforma (incluso en papelera) O página bloqueada por otro editor | Si es slug duplicado en `POST`, comprobar con `GET` o elegir otro slug; si es bloqueo de editor, esperar y reintentar más tarde |
| `422` | Error de validación (`errors.{campo}`) o regla de negocio (p. ej. pasar `published` → `draft`) | NO reintentar igual; mostrar/corregir los campos indicados en `errors` |
| `429` | Rate limit superado | Esperar `Retry-After` segundos (o backoff exponencial) y reintentar |
| `5xx` | Error transitorio del servidor | Reintentar con backoff exponencial (máx. 3 intentos) |
````

---

> Creado: 2026-12-07 · Última revisión: 2026-12-10
