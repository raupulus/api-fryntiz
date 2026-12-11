# Módulo: Gestión de Archivos (Files)

Módulo transversal para subida, almacenamiento, redimensión y gestión de archivos e imágenes con sistema de thumbnails automáticos en múltiples tamaños.

## Archivos principales

### Modelos
| Archivo | Tabla | Descripción |
|---------|-------|-------------|
| `app/Models/File.php` | `files` | Archivo principal |
| `app/Models/FileThumbnail.php` | — | Thumbnails generados |
| `app/Models/FileType.php` | — | Tipos de archivo disponibles |

### Controladores
| Archivo | Versión | Descripción |
|---------|---------|-------------|
| `app/Http/Controllers/FileController.php` | Web | Upload, download, get, resize, delete |
| `app/Http/Controllers/FileThumbnailController.php` | Web | Obtener thumbnails |

### Enums
| Archivo | Descripción |
|---------|-------------|
| `app/Enums/FileTypeEnum.php` | Tipos de archivo |

## Campos del modelo File

| Campo | Tipo | Descripción |
|-------|------|-------------|
| `id` | bigint | PK |
| `file_type_id` | int | FK → `file_types.id` |
| Otros campos | — | Gestionados vía `$guarded = ['id']` |

## Tamaños de thumbnails

```php
$thumbnailsSizeWidth = [
    'micro'  => 50,
    'small'  => 160,
    'medium' => 320,
    'normal' => 640,
    'large'  => 1280,
];
```

## MIME types editables

```php
$imageMimeCanEdit = [
    'image/jpeg', 'image/pjpeg', 'image/png',
    'image/gif', 'image/webp', 'image/x-windows-bmp',
    'image/x-ms-bmp', 'image/bmp',
];
```

Decide si una imagen se **puede reprocesar** (rotar, escalar, generar miniaturas). No decide si se
**acepta**: para eso está `SAFE_MIMES`.

## Política de subida

`File::addFile()` recibe `bool $validate = true` y `bool $webpOriginal = true` por defecto.

| Parámetro | Valor por defecto | Qué hace |
|---|---|---|
| `$validate` | `true` | El MIME real tiene que estar en `File::SAFE_MIMES` y el tamaño por debajo de `File::MAX_FILE_SIZE` (20 MB). Valida soporte Imagick para HEIC/AVIF. |
| `$webpOriginal` | `true` | Convierte cualquier imagen compatible a WebP original (calidad 85), elimina metadatos EXIF/GPS y acota su ancho a `File::MAX_IMAGE_WIDTH` (1920 px) y su alto a `File::MAX_IMAGE_HEIGHT` (1080 px), limitando las imágenes maestras a 1080p. |

⚠️ **`SAFE_MIMES` no sale de la tabla `file_types`, y no debe salir nunca.** `file_types` es un
catálogo de metadatos (icono, extensión, tipo legible) que se rellena desde el panel con toda clase
de formatos — impresión 3D, vectores, proyectos de edición, documentos. Es entrada de usuario:
usarla como lista de tipos seguros sería validar el input contra el propio input. Para aceptar un
tipo nuevo se añade a la constante del modelo, a mano.

`SAFE_MIMES` incluye:
- Imágenes estándar: JPEG, PNG, WebP, BMP.
- Formatos Apple y modernos: HEIC, HEIF, AVIF (procesados con `Imagick` + `libheif`).
- Formatos no convertibles respetados: GIF (mantiene animación original) y PDF (documento).

El tope de 20 MB es el techo del modelo, no el de la interfaz: cada campo de Filament pone el suyo
(`ImageCropperUpload` está configurado en 20 MB).

La validación ocurre **antes de `store()`**: si se comprobara después, el archivo rechazado ya
estaría escrito en el disco.

## Metadatos y dimensiones de las imágenes

Al almacenar o convertir una imagen, el motor realiza las siguientes operaciones:

1. **Giro según orientación real (EXIF)**: Las fotos de móvil se rotan antes de retirar los metadatos para que no queden tumbadas.
2. **Acotado por su lado más grande a `File::MAX_IMAGE_WIDTH` (2560 px)**: Mediante `scaleDown(2560, 2560)` manteniendo la relación de aspecto exacta, protegiendo imágenes tanto horizontales como verticales y panorámicas.
3. **Limpieza estricta de metadatos**: `stripMetadata()` vacía el EXIF y quita el perfil ICC, y además se guarda con `strip: true` en el encoder de WebP.
4. **Conversión a WebP original**: A calidad 85 (fijada en `File::WEBP_QUALITY`), reduciendo drásticamente el espacio en disco sin pérdida visual.

## Comando de migración de imágenes (`files:convert-to-webp`)

Para migrar imágenes antiguas (JPEG, PNG, BMP) que se hubieran subido previamente:

```bash
# Simulación sin modificar ficheros ni base de datos
php artisan files:convert-to-webp --dry-run

# Migración real
php artisan files:convert-to-webp
```

El comando convierte el original a WebP, actualiza los registros de la tabla `files`, regenera las miniaturas y migra también las fotos de perfil de usuario (`profile_photo_path`).

## Redimensionado bajo demanda (`/file/resize`)

El ancho no se acepta tal cual: se resuelve contra `File::$thumbnailsSizeWidth`, los tamaños que el
proyecto ya genera. Un ancho fuera de esa lista cae al mayor permitido que no lo supere.

Con la lista cerrada el número de variantes es finito, así que el resultado **se cachea en disco**,
en la misma ruta donde `createThumbnails()` escribe las miniaturas. Para los anchos del catálogo la
imagen suele existir ya y se sirve sin tocar la librería de imagen.

Antes el ancho llegaba libre y sin caché: cada petición reprocesaba la imagen entera, y un ancho
enorme era una forma gratuita de agotar la memoria del servidor. La ruta lleva ahora `throttle:api`.

## Imágenes genéricas

Se definen en `File::$genericImages`:
- `error`, `default`, `not_found`, `not_image`, `not_authorized`
- `not_allowed`, `not_allowed_extension`, `not_allowed_size`, `not_allowed_type`, `not_available`

## Relaciones

- `File` → `BelongsTo` → `FileType` (vía `file_type_id`)
- `File` → `HasMany` → `FileThumbnail`

## Traits relacionados

- `ImageTrait` — Usado por modelos que tienen imagen (Platform, Category, Technology, Content, User)
  - Proporciona métodos para acceder a URLs de imágenes en distintos tamaños

## Rutas Web

| Método | Ruta | Middleware | Comprobación de propiedad | Qué hace |
|--------|------|-----------|---------------------------|----------|
| GET | `/file/get/{module}/{id}/{slug?}` | `StartSessionIfCookiePresent` *(sin `StartSession` incondicional ni `PreventRequestForgery`)* | En el controlador: si `is_private`, el dueño o un administrador | Sirve el archivo |
| GET | `/file/download/{module}/{id}/{slug?}` | Ídem | Ídem | Descarga con el nombre original |
| GET | `/file/resize/{module}/{id}/{width}/{slug?}` | Ídem + `throttle:file-resize` | Ídem | Redimensiona y sirve |
| GET | `/file/thumbnail/get/{module}/{id}/{slug?}` | Ídem | Ídem | Sirve la miniatura |
| POST | `/file/delete/{id}` | `web`, `auth`, `active` | En el controlador: el dueño **o un administrador** (N27, AR-SEC-05) | Borra el archivo, sus miniaturas y la fila |

> **Esta tabla no tenía columna de permisos** (**N260**), justo en el módulo cuyo
> problema era la falta de permisos. Sin esa columna no se ve lo único que
> importa aquí: que las cuatro rutas de lectura son **públicas a propósito** —un
> archivo público se sirve a cualquiera— y que lo que separa un archivo privado
> de uno público **no es un middleware, es una comprobación dentro del
> controlador**. Si alguien añade una ruta nueva y se le olvida esa
> comprobación, no hay nada más que lo pare.

Cuando un archivo no se puede servir se devuelve una imagen genérica en su
lugar, nunca un error: `not_found`, `not_authorized` o `not_image` según el caso.

### La imagen genérica no exime de comprobar el disco

Estas rutas sirven las ilustraciones de las webs, así que devolver un marcador
mantiene la maqueta en pie — pero **el código HTTP tiene que decir la verdad**,
para que ni el cliente ni una caché se queden un 200 sobre algo que no existe.

Y hay una trampa concreta: `response()->file()` sobre una ruta que no existe
lanza `FileNotFoundException`, que sin capturar es un **500 público**. La fila y
el fichero se separan con facilidad —storage sin migrar al servidor,
sincronización a medias, una caché borrada a mano, o `storage_path` a null y el
accessor devolviendo cadena vacía—, así que **toda ruta que sirva un fichero
comprueba antes `is_file()`**:

```php
$path = (string) $modelo->storagePathFile;

if ($path === '' || ! is_file($path)) {
    return $this->missing();          // imagen genérica CON 404
}

return response()->file($path);
```

`response()->file()` no admite código de estado —su firma es
`file($file, array $headers = [])`—, de ahí el `setStatusCode(404)` posterior.

Le faltaba a `FileController::get()` y `resizeAndGet()` (AR-E04) y, después, a
`FileThumbnailController::get()` (AR-ERR-01). Fijado en
`tests/Feature/Files/FileServingTest.php`.

### Quién borra un fichero

El dueño, **o un administrador**. La comprobación de propiedad estaba bien
—antes de N27 no había ninguna y cualquiera barría los ficheros de otro
recorriendo ids— pero dejaba fuera la moderación: si alguien subía algo que
infringe las normas, o el fichero quedaba huérfano, no había manera de retirarlo
desde la web (AR-SEC-05).

Los identificadores se comparan **con cast a entero**. `user_id` no está en
`$casts`, así que basta que el driver devuelva el `bigint` como cadena para que
`'7' !== 7` y el dueño de su propio fichero privado se lleve un «no autorizado»
que nadie sabría explicar. El helper es `FileController::canAccess()`.

Fijado en `tests/Feature/Files/FileDeletionTest.php`.

### Quién ve la miniatura de un fichero privado

El dueño, **o un administrador** — el mismo criterio que `get()`,
`download()` y `resize()` (`FileController::canAccess()`).

`FileThumbnailController::get()` tenía su propia comprobación, sin el bypass
de administrador: comparaba sólo `user_id`, así que un administrador que no
fuera el dueño literal del fichero veía el marcador de «no encontrado» en vez
de la miniatura real. Es justo lo que sirve `ImageCropperUpload::asFileRecord()`
(y `ImageTrait::urlThumbnail()`) para pintar la imagen ya guardada en los
formularios de Filament, así que el panel enseñaba el hueco vacío del
uploader en cualquier ficha cuyo fichero fuera de otro usuario —el caso
normal cuando un admin distinto del que subió las imágenes de la v1 revisa el
panel.

Fijado en `tests/Feature/Files/FileServingTest.php` (mismo `canAccess()` que
`FileController`, ahora también en `FileThumbnailController`).

## Uso en la aplicación

El módulo File es referenciado por:
- `Content.image_id` — Imagen principal del contenido
- `ContentPage.image_id` — Imagen de la página
- `ContentSeo.image_id` — Imagen SEO
- `Category.image_id` — Imagen de categoría
- `ContentAvailableType.file_id` — Icono del tipo
- `Technology.image_id` — Icono de la tecnología
- Múltiples modelos vía `ImageTrait`

## Subida de imágenes en Filament (fix_11, revisado 2026-09-10)

- Componente centralizado `app/Filament/Components/ImageCropperUpload.php` (extiende
  `FileUpload`). Métodos: `makeImage()` (disco `public`, cropper, jpeg/png/webp) y
  presets `avatar()`, `cover16x9()`, `logo()`, `icon($size)`.
- Todos los Resources de imágenes usan este componente en lugar de `FileUpload`
  directo (User, Profile, Content, Category, Platform, Technology, HardwareDevice,
  FileType, páginas de contenido, CV).
- Para campos `*_id` que son FK a `files` (diez recursos: HardwareDevice, Platform,
  Technology, Content, páginas de contenido, Curriculum, tipos de repositorio de CV,
  Category, Gallery, imágenes de galería), el campo encadena
  `ImageCropperUpload::makeImage('image_id')->asFileRecord()`, y las Pages usan el
  trait `app/Filament/Concerns/HasImageFileUpload.php` (`resolveImageUpload`), que
  convierte el upload temporal en un registro `File` vía `File::addFile()` y guarda
  su id. El campo usa `->storeFiles(false)` para conservar el `UploadedFile`.

  **`asFileRecord()` es lo que hace que el campo enseñe, recorte y permita quitar la
  imagen ya guardada** con los controles nativos de Filament. Sin él, el estado del
  campo es un id numérico y `FileUpload` lo trata como una ruta dentro del disco
  configurado: nunca la encuentra, y el campo se enseña siempre vacío aunque el
  registro sí tenga imagen — el bug que reportó el usuario (AR-N310). El método
  quita la comprobación de disco (`fetchFileInformation(false)`) y resuelve la
  vista previa a mano desde el propio modelo `File` (`getUploadedFileUsing()`).

  Antes de esto existía `CurrentImage`, un componente aparte que pintaba la imagen
  guardada **encima** del uploader —que seguía vacío— a base de resolver la
  relación como en el frontend. Tapaba que no se viera la imagen, pero no que no se
  pudiera editar, recortar ni quitar desde el propio campo, y guardar sin tocar
  nada daba la sensación de que no pasaba nada porque la miniatura de arriba no
  cambiaba. Se ha retirado: ya no hace falta con `asFileRecord()`.

  Cada `Edit*Page` tenía además un `mutateFormDataBeforeFill()` que hacía
  `unset($data['image_id'])`, porque sin `asFileRecord()` dejar el id ahí rompía el
  campo. Ya no hace falta: el id tiene que llegar para que el campo lo resuelva.

  `resolveImageUpload()` también cambió: antes, un campo vacío se ignoraba
  (`unset`) para no pisar la FK, porque un campo vacío no se distinguía de uno que
  nunca había llegado a rellenarse. Con el campo enseñando de verdad la imagen
  actual, un estado vacío ya no es ambiguo: significa que el usuario la ha quitado
  con el botón nativo de Filament, así que ahora pone la FK a `null`.

  Fijado en `tests/Feature/Filament/ExistingImagePreloadTest.php` (antes
  `CurrentImageTest.php`).

### Gestión de tipos de archivo en Filament (`FileTypeResource`)

`FileTypeResource` (`Configuración → Tipos de Archivos`) permite administrar el catálogo de extensiones, tipos MIME e iconos asociados:

- **Listado (`ListFileTypes`)**: la columna `ImageColumn::make('icon32')` especifica de forma explícita el disco `disk('public')` y una imagen de respaldo `defaultImageUrl(fn (FileType $record) => $record->url_image)`. Al estar el disco por defecto del framework configurado en `local`, omitir el disco provocaba que Filament comprobase la existencia del fichero en `storage/app/` en lugar de `storage/app/public/`, devolviendo `null` y dejando las miniaturas vacías.
- **Formulario (`EditFileType`, `CreateFileType`)**:
  - Ambas páginas definen `getMaxContentWidth(): Width|string|null => Width::Full` para ocupar todo el ancho disponible del contenedor.
  - Las secciones `Identificación` e `Iconos` aplican `columnSpanFull()` y rejillas responsivas de 4 columnas (`columns(['sm' => 2, 'lg' => 4])`) para que los bloques no se compriman al 50% en paralelo.
  - Los campos de iconos (`icon16`, `icon32`, `icon64`, `icon128`) aplican `itemPanelAspectRatio('1:1')`, `panelAspectRatio('1:1')`, `imagePreviewHeight('150')`, alineación centrada y la clase `.ft-icon-field` (estilizada en `resources/css/filament/admin/panel.css`), manteniendo los contenedores de subida acotados a un ancho limpio y cuadrado con etiquetas centradas.
- Cobertura de pruebas automatizadas: `tests/Feature/Filament/FileTypeResourceTest.php`.

### Optimización global WebP y límite 1080p

- **Límite máximo de resolución:** se acota el tamaño de los originales en `File` a un estándar de 1080p (`MAX_IMAGE_WIDTH = 1920`, `MAX_IMAGE_HEIGHT = 1080`). Se aplica en `addFile()`, `convertStoredImageToWebp()`, `processStoredImage()` y `replacePixels()`.
- **Tarjetas sociales (`content_seo`):** `ImageCropperUpload::socialCard()` fuerza el recorte y redimensionado estricto a 1200 × 630 WebP para Open Graph y Twitter Cards (`imageCropAspectRatio('1200:630')`, `imageResizeTargetWidth('1200')`, `imageResizeTargetHeight('630')`).
- **Migración total a WebP:** el 100% de las imágenes existentes en la plataforma fueron convertidas a WebP y reducidas a ≤ 1080p, liberando más de 312 MB de almacenamiento en el servidor (`odin`) y eliminando el consumo de formatos pesados (PNG/JPEG) en el almacenamiento y frontend.
- **SmartPlant:** la imagen por defecto `smartplant/default.jpg` fue convertida a WebP optimizado en 1280p (`smartplant/default.webp`), reduciendo su huella de 4.2 MB a 340 KB, y actualizando modelos, recursos de Filament y pruebas automáticas.

---

## Estado de las rutas de ficheros

| Ruta | Estado |
|------|--------|
| `GET /file/get/...`, `/thumbnail/get/...`, `/resize/...` | ✅ Públicas por diseño. Las privadas devuelven la imagen de «no autorizado» |
| `GET /file/download/{module}/{id}/{slug?}` | ✅ Implementada en la fase 8. Misma comprobación de privacidad que `get()`, y descarga con el nombre original |
| `POST /file/delete/{id}` | ✅ Con `auth` y comprobación de propiedad dentro del controlador: el dueño o un administrador (N27, AR-SEC-05) |
| `POST /file/upload` | 🗑️ **Retirada** en la fase 8 |

### Por qué se retira la subida por HTTP

`FileController::upload()` tenía **el cuerpo vacío** y la ruta estaba viva: la
petición respondía **200 sin subir nada**. Un endpoint que no hace nada es peor
que uno que no existe, porque el cliente cree que funcionó.

Lo mismo le pasaba a `download()`, pero ese sí se ha implementado: bajaba un
fichero de **cero bytes** y ahora devuelve el fichero de verdad, con la misma
comprobación de privacidad que `get()` y con el nombre con el que se subió.

La subida no se implementa porque **ya se hace bien en otro sitio**: el panel,
con `ImageCropperUpload` y `HasImageFileUpload`, que valida tipo y tamaño,
recorta, genera las miniaturas y deja la propiedad asignada. Un `POST /file/upload`
genérico tendría que replicar todo eso o quedarse corto. Cuando haga falta subir
por HTTP se escribirá entera, con su contrato y sus límites.

### Endurecimiento y control de caché (2026-11-23 · actualizado 2026-12-11)

- **Mitigación de Pixel Flood / Decompression Bombs:** `File::exceedsPixelLimit()` inspecciona las dimensiones antes de decodificar píxeles en RAM (`Imagick::pingImage()` para HEIC/AVIF y `getimagesize()` para el resto) rechazando imágenes `> 8192×8192 px` o `> 25 MP` en `File::addFile()`, `ContentFileService::store()` y `FileController::resizeAndGet()`. `File::configureImagickLimits()` y `docker/app/imagemagick-policy.xml` acotan memoria/área/tiempo y bloquean coders/delegates de riesgo.
- **Caché y privacidad:** `FileController::resizeAndGet()` cachea las variantes del catálogo en disco y aplica `File::cacheHeaders((bool) $file->is_private)` junto a `->setPrivate()` + `Vary: Cookie` cuando el fichero es privado. Las denegaciones de acceso responden `403 Forbidden` con `Cache-Control: no-store, private`. `File::stripMetadata()` retira EXIF/GPS y perfiles ICC en las imágenes procesadas (públicas y privadas).
- **Entrega sin cookies cross-site (`StartSessionIfCookiePresent`, 2026-12-11):** las 4 rutas `GET` de entrega de ficheros (`/file/get`, `/file/thumbnail/get`, `/file/download`, `/file/resize`) excluyen `StartSession`, `ShareErrorsFromSession` y `PreventRequestForgery`, sustituyéndolos por `App\Http\Middleware\StartSessionIfCookiePresent`. En peticiones anónimas o cross-site (como imágenes cargadas desde `news.laguialinux.com` u otras webs consumidoras), no se inicia ninguna sesión ni se emiten cabeceras `Set-Cookie` (`XSRF-TOKEN` ni `api_raupulus_session`), eliminando los rechazos `SameSite=Lax` del navegador, evitando crear sesiones vacías por imagen y habilitando el cacheo en CDN/proxies. Cuando un usuario autenticado navega en el mismo origen (`/admin` o `/panel`), el navegador sí envía la cookie de sesión y el middleware la carga normalmente para autorizar ficheros con `is_private = true`. `POST /file/delete/{id}` mantiene intacto el stack `web`, `auth`, `active` y protección CSRF.

---

> Creado: 2026-05-25 · Última revisión: 2026-12-11
