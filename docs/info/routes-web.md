# Mapa de rutas Web (frontend, auth y paneles)

> Mapa completo de las rutas que **no** son la API V2 REST: frontend público, autenticación
> web (Fortify) y paneles de administración (Filament). El mapa de la API V2 (`/api/v2/...`)
> vive aparte en [api/v2/README.md](api/v2/README.md) y no se duplica aquí.

## 1. Frontend Web Público (`routes/web.php` y submódulos)
- `GET  /`: Portada corporativa con presentación de servicios y métricas (`home`).
- `GET  /about`: Página propia con la información del proyecto (`about`). **Ya no
  redirige** — hasta el 2026-09-14 era un `302` a la portada; ahora es contenido real
  en `resources/views/about.blade.php`, enlazado desde el footer.
- `GET  /docs`: Documentación interactiva de la API con Swagger/OpenAPI (requiere sesión).
- `GET  /languages/ajax/get/languages`: Consulta asíncrona de idiomas soportados (protegida con `same-origin` y parámetros de paginación/orden acotados).
- `GET  /file/get/{module}/{id}/{slug?}`: Streaming dinámico de ficheros públicos y privados (sin `PreventRequestForgery` ni arranque incondicional de sesión vía `StartSessionIfCookiePresent`: cero `Set-Cookie` en peticiones anónimas/cross-site).
- `GET  /file/thumbnail/get/{module}/{id}/{slug?}`: Entrega de miniaturas WebP (mismo middleware `StartSessionIfCookiePresent`, cero `Set-Cookie` cross-site).
- `GET  /file/download/{module}/{id}/{slug?}`: Descarga con nombre original y misma política de privacidad/cookies.
- `GET  /file/resize/{module}/{id}/{width}/{slug?}`: Redimensionado bajo demanda sobre anchos del catálogo (`throttle:file-resize` + `StartSessionIfCookiePresent`).
- `POST /file/delete/{id}`: Eliminación segura y autenticada de archivos y sus miniaturas asociadas (`web`, `auth`, `active` + CSRF).
- `GET  /weatherstation`: Interfaz pública de la estación meteorológica (`weather_station.index`).
- `GET  /weatherstation/sensor/{type}`: Consulta visual de historial y gráficas por sensor meteorológico (paginación mediante `DeferredPaginator` con *Deferred Join* + conteo cacheado 1 h y middleware `same-origin-pagination` en `?page > 1`).
- `GET  /weatherstation/gdacs`: Listado paginado de alertas GDACS cerca de Chipiona (`DeferredPaginator` + `same-origin-pagination` en `?page > 1`).
- `GET  /smartplant`: Listado de plantas inteligentes monitorizadas.
- `GET  /smartplant/{smartplant}`: Detalle de sensores de suelo, luz y riego de una planta.
- `GET  /hardware`: Catálogo público de dispositivos hardware y telemetría de salud (`hardware.index`).
- `GET  /hardware/{device:slug}`: Ficha técnica y telemetría en tiempo real de un dispositivo público por slug (`hardware.show`).
- `GET  /hardware/energy`: Monitorización en tiempo real de balance fotovoltaico y consumos (`hardware.energy.index`).
- `GET  /keycounter`: Estadísticas agregadas de pulsaciones y actividad de periféricos (rango de `year`/`month` validado + `same-origin-pagination`).
- `GET  /airflight`: Mapa y radar visual de tráfico aéreo ADS-B (colección de última hora cacheada 20 s + `same-origin-pagination` en `?page > 1`).
- `GET  /cv`: Listado de currículums públicos, en tarjetas horizontales (`cv.index`).
  Enlazado desde el home en la tarjeta que antes llevaba a `/panel`.
- `GET  /cv/{slug}`: Vista pública de un currículum, con botón de descarga del PDF
  (`cv.show`).
- `GET  /cv/pdf`: Descarga del currículum predeterminado en PDF (`cv.pdf.default`).
- `GET  /cv/{slug}/pdf`: Descarga de un currículum público concreto en PDF (`cv.pdf`).
  **La ruta antigua `/cv/get/pdf/raupulus/default` ya no existe** — ver `docs/info/cv.md`.
- `ANY  /register*`, `/panel/register*`: **Bloqueo explícito** con respuesta `404 Not Found`.
- `ANY  /dashboard*`: Redirección `301 Moved Permanently` a `/panel`.

## 2. Autenticación Web (Laravel Fortify)
- `GET|POST /login`: Formulario y autenticación web para sesiones de usuario (`login`).
- `POST     /logout`: Cierre de sesión web.
- `GET|POST /two-factor-challenge`: Desafío de autenticación de doble factor.
- `GET|POST /user/two-factor-*`: Gestión de claves de recuperación y códigos QR 2FA.

El registro público está bloqueado: `/register`, `/register/*`, `/panel/register` y
`/panel/register/*` devuelven 404 desde `routes/web.php`. El alta de usuarios es manual
desde el panel admin. `/dashboard` y `/dashboard/*` redirigen a `/panel` (301).

## 3. Paneles de Administración (Filament 5)
- **Panel Admin (`/admin`):** SuperAdmin, Admin y Editor (`AdminPanelProvider`,
  `User::canAccessPanel()`).
  - Login dedicado en `/admin/login` y perfil en `/admin/profile`.
  - 24 Recursos administrativos: Usuarios, Tokens API, Plataformas, Contenidos, Categorías, Tags,
    Tecnologías, Dispositivos Hardware, Componentes, Tipos de Hardware, Tipos de archivo,
    Dispositivos de Energía + Registros de Energía (dos Resources distintos, uno por
    `HardwareDevice` filtrado a energía y otro por `HardwareEnergy`), Plantas Inteligentes
    (Plants + Registers), Vuelos ADS-B (Aviones + Rutas), Currículum, Tipos de repositorio de CV,
    Emails de contacto, Impresoras, Galerías, Teclado y Ratón (KeyCounter). **No hay Resource de
    Estación Meteorológica** — pese a lo que decía una versión anterior de este fichero, ese
    módulo no tiene panel de administración propio hoy.
- **Panel Tenant / Usuario (`/panel`):** Panel para usuarios autenticados (`TenantPanelProvider`).
  - Dashboard de cliente y visualización de recursos propios.

## 4. Endpoints Internos de Soporte Web / Admin
- `POST /admin/contents/{content}/editor/files`, `POST …/editor/files/by-url` y `GET …/editor/url-metadata` (`admin.contents.editor.*`): subidas, imagen por URL y metadatos de enlaces del editor de un contenido. Protegidos con `auth`, Gate `access-editorjs`, la política `update` sobre ese contenido y el límite `content-editor` (30 por minuto y usuario). Sustituyen a las antiguas `/admin/editorjs/upload` y `/admin/editorjs/url-metadata`. Detalle en [`content.md`](content.md).
- `GET /admin/contents/{content}/editor/csrf-token` (`admin.contents.editor.csrf-token`): el token CSRF vigente, que el editor pide antes de cada subida (el de la página deja de valer si la sesión se renueva). Y `POST /admin/contents/{content}/pages/{page}/lock/release` (`admin.contents.pages.lock.release`): suelta el bloqueo de una página al cerrar la pestaña (`navigator.sendBeacon`, con el token de la pestaña). Las dos con `auth`, Gate `access-editorjs` y la política `update` sobre el contenido, sin el límite del editor. Detalle en [`content.md`](content.md#la-pantalla-de-páginas-managecontentpages).
- `POST /admin/contents/{content}/pages/ai/stream` (`admin.contents.pages.ai.stream`): el asistente IA del editor de páginas, en streaming (SSE), con el proveedor elegido en el modal (`provider`: uno activo y con clave de Configuración → Proveedores de IA). Con `auth`, Gate `access-editorjs`, la política `update` sobre el contenido y su propio límite `content-ai` (por usuario y sumando todos los proveedores, 20 por minuto y 300 por hora), porque cada petición gasta saldo de la cuenta del proveedor. Detalle en [`content.md`](content.md#asistente-ia-en-el-editor-de-páginas).
- `POST /admin/contents/{content}/ai/images` (`admin.contents.ai.images`): portadas con IA (generar de 1 a 5 o mejorar la que hay), en SSE con un latido mientras espera. Mismo middleware y mismo límite `content-ai`. Detalle en [`content.md`](content.md#portadas-con-ia).
- `GET  /admin/youtube/search`: Endpoint proxy para búsqueda de vídeos de YouTube (`admin.youtube.search`). Protegido con `auth`, Gate `access-youtube-search` (SuperAdmin, Admin, Editor) y `throttle:30,1`. Resuelve llamadas de `YoutubeVideoField` sin exponer la API key de Google en el cliente.

---

> Fuente original: `AGENTS.md` §6-bis (movido aquí el 2026-09-15 para no cargarlo en
> consultas que no tocan el frontend). Mantener actualizado en el mismo commit que
> cualquier cambio en `routes/web.php`, Fortify o los paneles Filament.

---

> Creado: 2026-09-15 · Última revisión: 2026-12-11
