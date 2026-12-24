<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta content="IE=edge,chrome=1" http-equiv="X-UA-Compatible">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <title>Api Raupulus API Documentation</title>

    <link href="https://fonts.googleapis.com/css?family=Open+Sans&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset("/vendor/scribe/css/theme-default.style.css") }}" media="screen">
    <link rel="stylesheet" href="{{ asset("/vendor/scribe/css/theme-default.print.css") }}" media="print">

    <script src="https://cdn.jsdelivr.net/npm/lodash@4.17.10/lodash.min.js"></script>

    <link rel="stylesheet"
          href="https://unpkg.com/@highlightjs/cdn-assets@11.6.0/styles/obsidian.min.css">
    <script src="https://unpkg.com/@highlightjs/cdn-assets@11.6.0/highlight.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jets/0.14.1/jets.min.js"></script>

    <style id="language-style">
        /* starts out as display none and is replaced with js later  */
                    body .content .bash-example code { display: none; }
                    body .content .javascript-example code { display: none; }
            </style>

    <script>
        var tryItOutBaseUrl = "https://api.raupulus.dev";
        var useCsrf = Boolean();
        var csrfUrl = "/sanctum/csrf-cookie";
    </script>
    <script src="{{ asset("/vendor/scribe/js/tryitout-5.11.0.js") }}"></script>

    <script src="{{ asset("/vendor/scribe/js/theme-default-5.11.0.js") }}"></script>

</head>

<body data-languages="[&quot;bash&quot;,&quot;javascript&quot;]">

<a href="#" id="nav-button">
    <span>
        MENU
        <img src="{{ asset("/vendor/scribe/images/navbar.png") }}" alt="navbar-image"/>
    </span>
</a>
<div class="tocify-wrapper">
    
            <div class="lang-selector">
                                            <button type="button" class="lang-button" data-language-name="bash">bash</button>
                                            <button type="button" class="lang-button" data-language-name="javascript">javascript</button>
                    </div>
    
    <div class="search">
        <input type="text" class="search" id="input-search" placeholder="Search">
    </div>

    <div id="toc">
                    <ul id="tocify-header-introduction" class="tocify-header">
                <li class="tocify-item level-1" data-unique="introduction">
                    <a href="#introduction">Introduction</a>
                </li>
                            </ul>
                    <ul id="tocify-header-authenticating-requests" class="tocify-header">
                <li class="tocify-item level-1" data-unique="authenticating-requests">
                    <a href="#authenticating-requests">Authenticating requests</a>
                </li>
                            </ul>
                    <ul id="tocify-header-endpoints" class="tocify-header">
                <li class="tocify-item level-1" data-unique="endpoints">
                    <a href="#endpoints">Endpoints</a>
                </li>
                                    <ul id="tocify-subheader-endpoints" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="endpoints-POSTapi-v2-auth-tokens">
                                <a href="#endpoints-POSTapi-v2-auth-tokens">Crea un token de sesión a partir de las credenciales.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v2-auth-tokens">
                                <a href="#endpoints-GETapi-v2-auth-tokens">Lista los tokens del usuario autenticado.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-v2-auth-tokens-devices">
                                <a href="#endpoints-POSTapi-v2-auth-tokens-devices">Emite un token ligado a un dispositivo IoT.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-DELETEapi-v2-auth-tokens-current">
                                <a href="#endpoints-DELETEapi-v2-auth-tokens-current">Revoca el token con el que se ha hecho la petición.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-DELETEapi-v2-auth-tokens--id-">
                                <a href="#endpoints-DELETEapi-v2-auth-tokens--id-">Revoca un token concreto del usuario autenticado.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v2-users-me">
                                <a href="#endpoints-GETapi-v2-users-me">Datos del dueño del token con el que se llama.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-v2-contact-messages">
                                <a href="#endpoints-POSTapi-v2-contact-messages">POST api/v2/contact-messages</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-v2-newsletter-subscriptions">
                                <a href="#endpoints-POSTapi-v2-newsletter-subscriptions">Alta en la newsletter.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v2-newsletter-subscriptions-stats">
                                <a href="#endpoints-GETapi-v2-newsletter-subscriptions-stats">Estadísticas. La ruta exige `ability:session` y el gate `view-statistics`.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-v2-newsletter-subscriptions-verification">
                                <a href="#endpoints-POSTapi-v2-newsletter-subscriptions-verification">Reenvía el email de verificación.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-v2-newsletter-subscriptions--token--confirmation">
                                <a href="#endpoints-POSTapi-v2-newsletter-subscriptions--token--confirmation">Confirma la suscripción.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-v2-newsletter-subscriptions--token--unsubscription">
                                <a href="#endpoints-POSTapi-v2-newsletter-subscriptions--token--unsubscription">Baja de un clic (RFC 8058).</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-DELETEapi-v2-newsletter-subscriptions--token-">
                                <a href="#endpoints-DELETEapi-v2-newsletter-subscriptions--token-">Baja de la newsletter.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v2-platforms">
                                <a href="#endpoints-GETapi-v2-platforms">GET api/v2/platforms</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v2-platforms--slug-">
                                <a href="#endpoints-GETapi-v2-platforms--slug-">La ficha completa de la plataforma (P7): la de la v1, que el frontend
usa como primera carga y para los metadatos del SSR. Sin los `*_token`.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v2-platforms--platform_slug--categories">
                                <a href="#endpoints-GETapi-v2-platforms--platform_slug--categories">Categorías raíz de una plataforma con sus subcategorías y cuántos
contenidos publicados tiene cada una.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v2-platforms--platform_slug--tags">
                                <a href="#endpoints-GETapi-v2-platforms--platform_slug--tags">Etiquetas de una plataforma, con cuántos contenidos publicados las usan.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v2-platforms--platform_slug--contents">
                                <a href="#endpoints-GETapi-v2-platforms--platform_slug--contents">Contenidos publicados de una plataforma.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v2-platforms--platform_slug--contents-highlights">
                                <a href="#endpoints-GETapi-v2-platforms--platform_slug--contents-highlights">Destacados, últimos y tendencia, agrupados por tipo.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v2-platforms--platform_slug--contents--slug-">
                                <a href="#endpoints-GETapi-v2-platforms--platform_slug--contents--slug-">El detalle de un contenido: sus datos, el índice de páginas sin texto y
la primera página. Con `?include=` lo que se pida (`all`, todo).</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v2-platforms--platform_slug--contents--content_slug--pages">
                                <a href="#endpoints-GETapi-v2-platforms--platform_slug--contents--content_slug--pages">Las páginas con su texto. `?from=` (número de página) y `?limit=`.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v2-platforms--platform_slug--contents--content_slug--pages-slug--pageSlug-">
                                <a href="#endpoints-GETapi-v2-platforms--platform_slug--contents--content_slug--pages-slug--pageSlug-">Una página, por su slug.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v2-platforms--platform_slug--contents--content_slug--pages--order-">
                                <a href="#endpoints-GETapi-v2-platforms--platform_slug--contents--content_slug--pages--order-">Una página, por su número.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v2-platforms--platform_slug--contents--content_slug--related">
                                <a href="#endpoints-GETapi-v2-platforms--platform_slug--contents--content_slug--related">Relacionados: los elegidos a mano primero. `?limit=` de 1 a 20.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v2-platforms--platform_slug--contents--content_slug--seo">
                                <a href="#endpoints-GETapi-v2-platforms--platform_slug--contents--content_slug--seo">GET api/v2/platforms/{platform_slug}/contents/{content_slug}/seo</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v2-platforms--platform_slug--contents--content_slug--galleries">
                                <a href="#endpoints-GETapi-v2-platforms--platform_slug--contents--content_slug--galleries">GET api/v2/platforms/{platform_slug}/contents/{content_slug}/galleries</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v2-platforms--platform_slug--contents--content_slug--files">
                                <a href="#endpoints-GETapi-v2-platforms--platform_slug--contents--content_slug--files">GET api/v2/platforms/{platform_slug}/contents/{content_slug}/files</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v2-airflight-aircrafts">
                                <a href="#endpoints-GETapi-v2-airflight-aircrafts">Aviones detectados.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v2-airflight-receiver">
                                <a href="#endpoints-GETapi-v2-airflight-receiver">Información del receptor (posición, refresco, historial).</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-v2-airflight-aircrafts">
                                <a href="#endpoints-POSTapi-v2-airflight-aircrafts">Registra un avión detectado.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-v2-airflight-aircrafts-batch">
                                <a href="#endpoints-POSTapi-v2-airflight-aircrafts-batch">Registra un lote de aviones detectados.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v2-energy-readings">
                                <a href="#endpoints-GETapi-v2-energy-readings">Consulta paginada de lecturas de energía unificadas.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-v2-energy-readings">
                                <a href="#endpoints-POSTapi-v2-energy-readings">Ingesta universal de telemetría de energía.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v2-hardware-devices">
                                <a href="#endpoints-GETapi-v2-hardware-devices">Dispositivos del usuario autenticado.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v2-hardware-devices--id-">
                                <a href="#endpoints-GETapi-v2-hardware-devices--id-">Un dispositivo del usuario autenticado.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-PUTapi-v2-hardware-devices--device_id--status">
                                <a href="#endpoints-PUTapi-v2-hardware-devices--device_id--status">Sustituye el último estado conocido del dispositivo.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v2-keycounter-keyboard-sessions">
                                <a href="#endpoints-GETapi-v2-keycounter-keyboard-sessions">Sesiones de keyboard del usuario autenticado.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v2-keycounter-mouse-sessions">
                                <a href="#endpoints-GETapi-v2-keycounter-mouse-sessions">Sesiones de mouse del usuario autenticado.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v2-keycounter-stats">
                                <a href="#endpoints-GETapi-v2-keycounter-stats">Muestra las estadísticas agregadas de teclado y ratón del usuario autenticado.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v2-keycounter-summary">
                                <a href="#endpoints-GETapi-v2-keycounter-summary">Acumulado de un periodo.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-v2-keycounter-keyboard-sessions">
                                <a href="#endpoints-POSTapi-v2-keycounter-keyboard-sessions">Almacena un registro de pulsaciones de teclado.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-v2-keycounter-mouse-sessions">
                                <a href="#endpoints-POSTapi-v2-keycounter-mouse-sessions">Almacena un registro de clicks de ratón.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v2-smartplant-plants">
                                <a href="#endpoints-GETapi-v2-smartplant-plants">Plantas del usuario autenticado.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v2-smartplant-plants--plant_id--readings">
                                <a href="#endpoints-GETapi-v2-smartplant-plants--plant_id--readings">Lecturas de una planta.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-v2-smartplant-plants--plant_id--readings">
                                <a href="#endpoints-POSTapi-v2-smartplant-plants--plant_id--readings">Guarda una lectura en la planta indicada por la URL.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v2-weather-stations">
                                <a href="#endpoints-GETapi-v2-weather-stations">Estaciones, opcionalmente de una zona.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v2-weather-stations--station-">
                                <a href="#endpoints-GETapi-v2-weather-stations--station-">Una estación por id. Sin id, la principal (la primera de exterior).</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v2-weather-stations-zone--zone---locationType--">
                                <a href="#endpoints-GETapi-v2-weather-stations-zone--zone---locationType--">Lectura agregada de una zona.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v2-weather-stations--station---sensor-">
                                <a href="#endpoints-GETapi-v2-weather-stations--station---sensor-">Lecturas de un sensor de una estación, paginadas.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-v2-weather-stations--station--readings">
                                <a href="#endpoints-POSTapi-v2-weather-stations--station--readings">Lote multi-sensor: todos los sensores en una sola petición.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-v2-weather-stations--station---sensor-">
                                <a href="#endpoints-POSTapi-v2-weather-stations--station---sensor-">Guarda una lectura o un lote de lecturas de un sensor.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v2-weather-station-official-cities--id-">
                                <a href="#endpoints-GETapi-v2-weather-station-official-cities--id-">Parte meteorológico y tabla de mareas para una ciudad/municipio.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v2-weather-station-official-earthquakes">
                                <a href="#endpoints-GETapi-v2-weather-station-official-earthquakes">Listado paginado de terremotos almacenados desde el IGN con filtros por
provincia, nivel de alerta (`low|medium|high`), magnitud, fechas y radio.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v2-weather-station-official-earthquakes--eventId-">
                                <a href="#endpoints-GETapi-v2-weather-station-official-earthquakes--eventId-">Detalle de un terremoto concreto por su identificador oficial del IGN (`evid`).</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v2-weather-station-official-provinces-narratives">
                                <a href="#endpoints-GETapi-v2-weather-station-official-provinces-narratives">Colección paginada de predicciones narrativas oficiales para las 8
provincias de Andalucía.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v2-weather-station-official-provinces--province_id--narrative">
                                <a href="#endpoints-GETapi-v2-weather-station-official-provinces--province_id--narrative">Predicción narrativa oficial en texto plano de AEMET para una de las
8 provincias de Andalucía.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v2-weather-station-official-provinces--province_id--earthquakes">
                                <a href="#endpoints-GETapi-v2-weather-station-official-provinces--province_id--earthquakes">Listado paginado de terremotos (terrestres y marítimos cercanos) que
afectan a una provincia configurada (Andalucía por defecto).</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v2-weather-station-official-provinces--id-">
                                <a href="#endpoints-GETapi-v2-weather-station-official-provinces--id-">Parte meteorológico y tabla de mareas para una provincia.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v2-curriculum">
                                <a href="#endpoints-GETapi-v2-curriculum">Listado público. Sólo los marcados como públicos (B3).</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v2-curriculum-shared--shareToken-">
                                <a href="#endpoints-GETapi-v2-curriculum-shared--shareToken-">Un CV por su enlace privado.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v2-curriculum--slug-">
                                <a href="#endpoints-GETapi-v2-curriculum--slug-">Un CV completo por su slug. Sólo si es público.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v2-curriculum--slug---section-">
                                <a href="#endpoints-GETapi-v2-curriculum--slug---section-">Una sección concreta de un CV.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v2--any-">
                                <a href="#endpoints-GETapi-v2--any-">GET api/v2/{any}</a>
                            </li>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-impresoras" class="tocify-header">
                <li class="tocify-item level-1" data-unique="impresoras">
                    <a href="#impresoras">Impresoras</a>
                </li>
                                    <ul id="tocify-subheader-impresoras" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="impresoras-GETapi-v2-printers">
                                <a href="#impresoras-GETapi-v2-printers">Listar impresoras accesibles.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="impresoras-GETapi-v2-printers--id-">
                                <a href="#impresoras-GETapi-v2-printers--id-">Ficha de una impresora física.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="impresoras-GETapi-v2-printers--printer_id--jobs">
                                <a href="#impresoras-GETapi-v2-printers--printer_id--jobs">Listar trabajos de una impresora.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="impresoras-GETapi-v2-printers--printer_id--favorites">
                                <a href="#impresoras-GETapi-v2-printers--printer_id--favorites">Listar plantillas favoritas de una impresora.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="impresoras-GETapi-v2-printers-jobs--id-">
                                <a href="#impresoras-GETapi-v2-printers-jobs--id-">Detalle de un trabajo concreto.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="impresoras-POSTapi-v2-printers--printer_id--jobs">
                                <a href="#impresoras-POSTapi-v2-printers--printer_id--jobs">Encolar nuevo trabajo de impresión.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="impresoras-POSTapi-v2-printers-jobs--job_id--reprint">
                                <a href="#impresoras-POSTapi-v2-printers-jobs--job_id--reprint">Reimprimir un trabajo existente duplicándolo en la cola.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="impresoras-PATCHapi-v2-printers-jobs--job_id--favorite">
                                <a href="#impresoras-PATCHapi-v2-printers-jobs--job_id--favorite">Alternar o marcar trabajo como favorito / plantilla.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="impresoras-DELETEapi-v2-printers-jobs--id-">
                                <a href="#impresoras-DELETEapi-v2-printers-jobs--id-">Cancelar o eliminar trabajo de impresión.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="impresoras-POSTapi-v2-printers--printer_id--jobs-next">
                                <a href="#impresoras-POSTapi-v2-printers--printer_id--jobs-next">Reclamar siguiente trabajo disponible de forma atómica.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="impresoras-PATCHapi-v2-printers-jobs--job_id--status">
                                <a href="#impresoras-PATCHapi-v2-printers-jobs--job_id--status">Notificar resultado de la impresión física.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="impresoras-POSTapi-v2-printers--printer_id--heartbeat">
                                <a href="#impresoras-POSTapi-v2-printers--printer_id--heartbeat">Reportar latido y telemetría (Heartbeat).</a>
                            </li>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-ingesta-de-contenidos" class="tocify-header">
                <li class="tocify-item level-1" data-unique="ingesta-de-contenidos">
                    <a href="#ingesta-de-contenidos">Ingesta de Contenidos</a>
                </li>
                                    <ul id="tocify-subheader-ingesta-de-contenidos" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="ingesta-de-contenidos-GETapi-v2-content-collections">
                                <a href="#ingesta-de-contenidos-GETapi-v2-content-collections">Descubre las colecciones habilitadas, sus alias, el idioma soportado (`es`)
y las plataformas disponibles para el parámetro obligatorio `platform`.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="ingesta-de-contenidos-POSTapi-v2-content-media">
                                <a href="#ingesta-de-contenidos-POSTapi-v2-content-media">Sube una imagen segura o PDF, optimizando las imágenes convertibles a WebP sin EXIF
con hasta 5 miniaturas y conservando GIF/PDF sin miniaturas WebP.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="ingesta-de-contenidos-GETapi-v2-content-media--file_id-">
                                <a href="#ingesta-de-contenidos-GETapi-v2-content-media--file_id-">Consulta los metadatos, dimensiones y miniaturas de un archivo multimedia autorizado por `FilePolicy`.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="ingesta-de-contenidos-PATCHapi-v2-content-media--file_id-">
                                <a href="#ingesta-de-contenidos-PATCHapi-v2-content-media--file_id-">Actualiza los textos accesibles (`alt` y/o `title`) de un archivo autorizado sin alterar el binario.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="ingesta-de-contenidos-POSTapi-v2-content-media--file_id--replace">
                                <a href="#ingesta-de-contenidos-POSTapi-v2-content-media--file_id--replace">Sustituye los píxeles de una imagen convertible existente manteniendo exactamente su
mismo `id` y URLs y regenerando sus miniaturas in-place. Responde `422` sobre PDF o GIF.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="ingesta-de-contenidos-DELETEapi-v2-content-media--file_id-">
                                <a href="#ingesta-de-contenidos-DELETEapi-v2-content-media--file_id-">Elimina un archivo autorizado junto con sus miniaturas y ficheros físicos en disco.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="ingesta-de-contenidos-GETapi-v2-content--collection-">
                                <a href="#ingesta-de-contenidos-GETapi-v2-content--collection-">Lista de forma paginada las entradas de la colección indicada para una plataforma
obligatoria (incluyendo borradores e inactivas) con filtros incrementales.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="ingesta-de-contenidos-POSTapi-v2-content--collection-">
                                <a href="#ingesta-de-contenidos-POSTapi-v2-content--collection-">Crea una nueva entrada en la colección y plataforma indicadas.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="ingesta-de-contenidos-GETapi-v2-content--collection---slug-">
                                <a href="#ingesta-de-contenidos-GETapi-v2-content--collection---slug-">Consulta una entrada por colección, slug y plataforma obligatoria (incluyendo borradores e inactivas).</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="ingesta-de-contenidos-PUTapi-v2-content--collection---slug-">
                                <a href="#ingesta-de-contenidos-PUTapi-v2-content--collection---slug-">Actualiza una entrada existente (`PUT` actualización completa o `PATCH` actualización parcial
sin pisar subclaves SEO omitidas ni degradar `status` si llega `null`).</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="ingesta-de-contenidos-PATCHapi-v2-content--collection---slug-">
                                <a href="#ingesta-de-contenidos-PATCHapi-v2-content--collection---slug-">Actualiza una entrada existente (`PUT` actualización completa o `PATCH` actualización parcial
sin pisar subclaves SEO omitidas ni degradar `status` si llega `null`).</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="ingesta-de-contenidos-DELETEapi-v2-content--collection---slug-">
                                <a href="#ingesta-de-contenidos-DELETEapi-v2-content--collection---slug-">Elimina lógicamente (`SoftDeletes`) la entrada indicada para la plataforma obligatoria.</a>
                            </li>
                                                                        </ul>
                            </ul>
            </div>

    <ul class="toc-footer" id="toc-footer">
                    <li style="padding-bottom: 5px;"><a href="{{ route("scribe.postman") }}">View Postman collection</a></li>
                            <li style="padding-bottom: 5px;"><a href="{{ route("scribe.openapi") }}">View OpenAPI spec</a></li>
                <li><a href="http://github.com/knuckleswtf/scribe">Documentation powered by Scribe ✍</a></li>
    </ul>

    <ul class="toc-footer" id="last-updated">
        <li>Last updated: December 24, 2026</li>
    </ul>
</div>

<div class="page-wrapper">
    <div class="dark-box"></div>
    <div class="content">
        <h1 id="introduction">Introduction</h1>
<aside>
    <strong>Base URL</strong>: <code>https://api.raupulus.dev</code>
</aside>
<pre><code>This documentation aims to provide all the information you need to work with our API.

&lt;aside&gt;As you scroll, you'll see code examples for working with the API in different programming languages in the dark area to the right (or as part of the content on mobile).
You can switch the language used with the tabs at the top right (or from the nav menu at the top left on mobile).&lt;/aside&gt;</code></pre>

        <h1 id="authenticating-requests">Authenticating requests</h1>
<p>To authenticate requests, include an <strong><code>Authorization</code></strong> header with the value <strong><code>"Bearer {TU_TOKEN}"</code></strong>.</p>
<p>All authenticated endpoints are marked with a <code>requires authentication</code> badge in the documentation below.</p>
<p>Los tokens se obtienen con <code>POST /api/v2/auth/tokens</code> (sesión) o desde el panel de usuario, en <b>Tokens de API</b>, para los dispositivos. Un token de dispositivo lleva sólo las abilities del módulo que necesite: no existe comodín.</p>

        <h1 id="endpoints">Endpoints</h1>

    

                                <h2 id="endpoints-POSTapi-v2-auth-tokens">Crea un token de sesión a partir de las credenciales.</h2>

<p>
</p>

<p>Es lo que antes era <code>POST /auth/login</code>. Devuelve 201 porque crea un
recurso, y la cabecera <code>Location</code> apunta a la colección de tokens.</p>

<span id="example-requests-POSTapi-v2-auth-tokens">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "https://api.raupulus.dev/api/v2/auth/tokens" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"email\": \"gbailey@example.net\",
    \"password\": \"+-0pBNvYgxwmi\\/#iw\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/auth/tokens"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "email": "gbailey@example.net",
    "password": "+-0pBNvYgxwmi\/#iw"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v2-auth-tokens">
</span>
<span id="execution-results-POSTapi-v2-auth-tokens" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v2-auth-tokens"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v2-auth-tokens"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v2-auth-tokens" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v2-auth-tokens">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v2-auth-tokens" data-method="POST"
      data-path="api/v2/auth/tokens"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v2-auth-tokens', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v2-auth-tokens"
                    onclick="tryItOut('POSTapi-v2-auth-tokens');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v2-auth-tokens"
                    onclick="cancelTryOut('POSTapi-v2-auth-tokens');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v2-auth-tokens"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v2/auth/tokens</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v2-auth-tokens"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v2-auth-tokens"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>email</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="email"                data-endpoint="POSTapi-v2-auth-tokens"
               value="gbailey@example.net"
               data-component="body">
    <br>
<p>El campo value debe ser una dirección de correo válida. El campo value no debe tener más de 255 caracteres. Example: <code>gbailey@example.net</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>password</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="password"                data-endpoint="POSTapi-v2-auth-tokens"
               value="+-0pBNvYgxwmi/#iw"
               data-component="body">
    <br>
<p>El campo value debe tener al menos 6 caracteres. Example: <code>+-0pBNvYgxwmi/#iw</code></p>
        </div>
        </form>

                    <h2 id="endpoints-GETapi-v2-auth-tokens">Lista los tokens del usuario autenticado.</h2>

<p>
</p>

<p>Nunca devuelve el token en claro: sólo existe en el momento de crearlo.</p>

<span id="example-requests-GETapi-v2-auth-tokens">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "https://api.raupulus.dev/api/v2/auth/tokens" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/auth/tokens"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-auth-tokens">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
content-language: en
vary: Accept-Language, Origin
x-content-type-options: nosniff
x-frame-options: SAMEORIGIN
referrer-policy: strict-origin-when-cross-origin
permissions-policy: accelerometer=(), camera=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), payment=(), usb=()
cross-origin-opener-policy: same-origin
content-security-policy: default-src &#039;self&#039;; script-src &#039;self&#039; &#039;unsafe-inline&#039; &#039;unsafe-eval&#039;; worker-src &#039;self&#039; blob:; style-src &#039;self&#039; &#039;unsafe-inline&#039; https://fonts.googleapis.com; img-src &#039;self&#039; data: blob: https://tile.openstreetmap.org https://*.tile.openstreetmap.org https://i.ytimg.com; font-src &#039;self&#039; data: https://fonts.gstatic.com; connect-src &#039;self&#039; ws: wss:; frame-src &#039;self&#039; https://www.youtube-nocookie.com; object-src &#039;none&#039;; base-uri &#039;self&#039;; form-action &#039;self&#039;; frame-ancestors &#039;self&#039;
cross-origin-resource-policy: cross-origin
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Unauthenticated&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v2-auth-tokens" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v2-auth-tokens"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-auth-tokens"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-auth-tokens" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-auth-tokens">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v2-auth-tokens" data-method="GET"
      data-path="api/v2/auth/tokens"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v2-auth-tokens', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-auth-tokens"
                    onclick="tryItOut('GETapi-v2-auth-tokens');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-auth-tokens"
                    onclick="cancelTryOut('GETapi-v2-auth-tokens');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-auth-tokens"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/auth/tokens</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v2-auth-tokens"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v2-auth-tokens"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-POSTapi-v2-auth-tokens-devices">Emite un token ligado a un dispositivo IoT.</h2>

<p>
</p>

<p>Va por <code>DeviceTokenService</code>, que es la fuente única: comprueba que las
abilities están en el catálogo, que el dispositivo es del usuario, y
añade <code>device:{id}</code>. No emite nunca el comodín ni la ability de sesión.</p>

<span id="example-requests-POSTapi-v2-auth-tokens-devices">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "https://api.raupulus.dev/api/v2/auth/tokens/devices" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"device_id\": 16,
    \"abilities\": [
        \"airflight:read\"
    ],
    \"name\": \"n\",
    \"expires_at\": \"2053-01-17\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/auth/tokens/devices"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "device_id": 16,
    "abilities": [
        "airflight:read"
    ],
    "name": "n",
    "expires_at": "2053-01-17"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v2-auth-tokens-devices">
</span>
<span id="execution-results-POSTapi-v2-auth-tokens-devices" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v2-auth-tokens-devices"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v2-auth-tokens-devices"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v2-auth-tokens-devices" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v2-auth-tokens-devices">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v2-auth-tokens-devices" data-method="POST"
      data-path="api/v2/auth/tokens/devices"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v2-auth-tokens-devices', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v2-auth-tokens-devices"
                    onclick="tryItOut('POSTapi-v2-auth-tokens-devices');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v2-auth-tokens-devices"
                    onclick="cancelTryOut('POSTapi-v2-auth-tokens-devices');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v2-auth-tokens-devices"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v2/auth/tokens/devices</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v2-auth-tokens-devices"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v2-auth-tokens-devices"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>device_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="device_id"                data-endpoint="POSTapi-v2-auth-tokens-devices"
               value="16"
               data-component="body">
    <br>
<p>Must match an existing stored value. Example: <code>16</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>abilities</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="abilities[0]"                data-endpoint="POSTapi-v2-auth-tokens-devices"
               data-component="body">
        <input type="text" style="display: none"
               name="abilities[1]"                data-endpoint="POSTapi-v2-auth-tokens-devices"
               data-component="body">
    <br>

Must be one of:
<ul style="list-style-type: square;"><li><code>hardware:read</code></li> <li><code>hardware:write</code></li> <li><code>energy:read</code></li> <li><code>energy:write</code></li> <li><code>weatherstation:read</code></li> <li><code>weatherstation:write</code></li> <li><code>keycounter:read</code></li> <li><code>keycounter:write</code></li> <li><code>smartplant:read</code></li> <li><code>smartplant:write</code></li> <li><code>airflight:read</code></li> <li><code>airflight:write</code></li> <li><code>printers:read</code></li> <li><code>printers:write</code></li></ul>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>name</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="name"                data-endpoint="POSTapi-v2-auth-tokens-devices"
               value="n"
               data-component="body">
    <br>
<p>Must not be greater than 255 characters. Example: <code>n</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>expires_at</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="expires_at"                data-endpoint="POSTapi-v2-auth-tokens-devices"
               value="2053-01-17"
               data-component="body">
    <br>
<p>Must be a valid date. Must be a date after <code>now</code>. Example: <code>2053-01-17</code></p>
        </div>
        </form>

                    <h2 id="endpoints-DELETEapi-v2-auth-tokens-current">Revoca el token con el que se ha hecho la petición.</h2>

<p>
</p>

<p>Es el antiguo <code>POST /auth/logout</code>.</p>

<span id="example-requests-DELETEapi-v2-auth-tokens-current">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "https://api.raupulus.dev/api/v2/auth/tokens/current" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/auth/tokens/current"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-v2-auth-tokens-current">
</span>
<span id="execution-results-DELETEapi-v2-auth-tokens-current" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-v2-auth-tokens-current"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-v2-auth-tokens-current"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-v2-auth-tokens-current" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-v2-auth-tokens-current">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-v2-auth-tokens-current" data-method="DELETE"
      data-path="api/v2/auth/tokens/current"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-v2-auth-tokens-current', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-v2-auth-tokens-current"
                    onclick="tryItOut('DELETEapi-v2-auth-tokens-current');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-v2-auth-tokens-current"
                    onclick="cancelTryOut('DELETEapi-v2-auth-tokens-current');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-v2-auth-tokens-current"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/v2/auth/tokens/current</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-v2-auth-tokens-current"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-v2-auth-tokens-current"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-DELETEapi-v2-auth-tokens--id-">Revoca un token concreto del usuario autenticado.</h2>

<p>
</p>



<span id="example-requests-DELETEapi-v2-auth-tokens--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "https://api.raupulus.dev/api/v2/auth/tokens/architecto" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/auth/tokens/architecto"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-v2-auth-tokens--id-">
</span>
<span id="execution-results-DELETEapi-v2-auth-tokens--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-v2-auth-tokens--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-v2-auth-tokens--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-v2-auth-tokens--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-v2-auth-tokens--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-v2-auth-tokens--id-" data-method="DELETE"
      data-path="api/v2/auth/tokens/{id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-v2-auth-tokens--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-v2-auth-tokens--id-"
                    onclick="tryItOut('DELETEapi-v2-auth-tokens--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-v2-auth-tokens--id-"
                    onclick="cancelTryOut('DELETEapi-v2-auth-tokens--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-v2-auth-tokens--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/v2/auth/tokens/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-v2-auth-tokens--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-v2-auth-tokens--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="DELETEapi-v2-auth-tokens--id-"
               value="architecto"
               data-component="url">
    <br>
<p>The ID of the token. Example: <code>architecto</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-GETapi-v2-users-me">Datos del dueño del token con el que se llama.</h2>

<p>
</p>

<p>No acepta ningún identificador: siempre es el propio usuario.</p>

<span id="example-requests-GETapi-v2-users-me">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "https://api.raupulus.dev/api/v2/users/me" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/users/me"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-users-me">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
content-language: en
vary: Accept-Language, Origin
x-content-type-options: nosniff
x-frame-options: SAMEORIGIN
referrer-policy: strict-origin-when-cross-origin
permissions-policy: accelerometer=(), camera=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), payment=(), usb=()
cross-origin-opener-policy: same-origin
content-security-policy: default-src &#039;self&#039;; script-src &#039;self&#039; &#039;unsafe-inline&#039; &#039;unsafe-eval&#039;; worker-src &#039;self&#039; blob:; style-src &#039;self&#039; &#039;unsafe-inline&#039; https://fonts.googleapis.com; img-src &#039;self&#039; data: blob: https://tile.openstreetmap.org https://*.tile.openstreetmap.org https://i.ytimg.com; font-src &#039;self&#039; data: https://fonts.gstatic.com; connect-src &#039;self&#039; ws: wss:; frame-src &#039;self&#039; https://www.youtube-nocookie.com; object-src &#039;none&#039;; base-uri &#039;self&#039;; form-action &#039;self&#039;; frame-ancestors &#039;self&#039;
cross-origin-resource-policy: cross-origin
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Unauthenticated&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v2-users-me" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v2-users-me"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-users-me"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-users-me" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-users-me">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v2-users-me" data-method="GET"
      data-path="api/v2/users/me"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v2-users-me', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-users-me"
                    onclick="tryItOut('GETapi-v2-users-me');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-users-me"
                    onclick="cancelTryOut('GETapi-v2-users-me');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-users-me"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/users/me</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v2-users-me"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v2-users-me"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-POSTapi-v2-contact-messages">POST api/v2/contact-messages</h2>

<p>
</p>



<span id="example-requests-POSTapi-v2-contact-messages">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "https://api.raupulus.dev/api/v2/contact-messages" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"name\": \"b\",
    \"email\": \"zbailey@example.net\",
    \"subject\": \"i\",
    \"message\": \"y\",
    \"privacity\": true,
    \"contactme\": true,
    \"attributes\": [
        \"v\"
    ],
    \"g-recaptcha-response\": \"architecto\",
    \"recaptcha_token\": \"architecto\",
    \"cf-turnstile-response\": \"voluptas\",
    \"turnstile_token\": \"architecto\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/contact-messages"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "name": "b",
    "email": "zbailey@example.net",
    "subject": "i",
    "message": "y",
    "privacity": true,
    "contactme": true,
    "attributes": [
        "v"
    ],
    "g-recaptcha-response": "architecto",
    "recaptcha_token": "architecto",
    "cf-turnstile-response": "voluptas",
    "turnstile_token": "architecto"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v2-contact-messages">
</span>
<span id="execution-results-POSTapi-v2-contact-messages" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v2-contact-messages"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v2-contact-messages"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v2-contact-messages" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v2-contact-messages">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v2-contact-messages" data-method="POST"
      data-path="api/v2/contact-messages"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v2-contact-messages', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v2-contact-messages"
                    onclick="tryItOut('POSTapi-v2-contact-messages');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v2-contact-messages"
                    onclick="cancelTryOut('POSTapi-v2-contact-messages');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v2-contact-messages"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v2/contact-messages</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v2-contact-messages"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v2-contact-messages"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>name</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="name"                data-endpoint="POSTapi-v2-contact-messages"
               value="b"
               data-component="body">
    <br>
<p>Must not be greater than 255 characters. Example: <code>b</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>email</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="email"                data-endpoint="POSTapi-v2-contact-messages"
               value="zbailey@example.net"
               data-component="body">
    <br>
<p>Must be a valid email address. Must not be greater than 255 characters. Example: <code>zbailey@example.net</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>subject</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="subject"                data-endpoint="POSTapi-v2-contact-messages"
               value="i"
               data-component="body">
    <br>
<p>Must not be greater than 255 characters. Example: <code>i</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>message</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="message"                data-endpoint="POSTapi-v2-contact-messages"
               value="y"
               data-component="body">
    <br>
<p>Must be at least 10 characters. Must not be greater than 5000 characters. Example: <code>y</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>privacity</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
 &nbsp;
 &nbsp;
                <label data-endpoint="POSTapi-v2-contact-messages" style="display: none">
            <input type="radio" name="privacity"
                   value="true"
                   data-endpoint="POSTapi-v2-contact-messages"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="POSTapi-v2-contact-messages" style="display: none">
            <input type="radio" name="privacity"
                   value="false"
                   data-endpoint="POSTapi-v2-contact-messages"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Must be accepted. Example: <code>true</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>contactme</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="POSTapi-v2-contact-messages" style="display: none">
            <input type="radio" name="contactme"
                   value="true"
                   data-endpoint="POSTapi-v2-contact-messages"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="POSTapi-v2-contact-messages" style="display: none">
            <input type="radio" name="contactme"
                   value="false"
                   data-endpoint="POSTapi-v2-contact-messages"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Example: <code>true</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>attributes</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="attributes[0]"                data-endpoint="POSTapi-v2-contact-messages"
               data-component="body">
        <input type="text" style="display: none"
               name="attributes[1]"                data-endpoint="POSTapi-v2-contact-messages"
               data-component="body">
    <br>
<p>Must not be greater than 255 characters.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>g-recaptcha-response</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="g-recaptcha-response"                data-endpoint="POSTapi-v2-contact-messages"
               value="architecto"
               data-component="body">
    <br>
<p>Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>recaptcha_token</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="recaptcha_token"                data-endpoint="POSTapi-v2-contact-messages"
               value="architecto"
               data-component="body">
    <br>
<p>Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>cf-turnstile-response</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="cf-turnstile-response"                data-endpoint="POSTapi-v2-contact-messages"
               value="voluptas"
               data-component="body">
    <br>
<p>Example: <code>voluptas</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>turnstile_token</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="turnstile_token"                data-endpoint="POSTapi-v2-contact-messages"
               value="architecto"
               data-component="body">
    <br>
<p>Example: <code>architecto</code></p>
        </div>
        </form>

                    <h2 id="endpoints-POSTapi-v2-newsletter-subscriptions">Alta en la newsletter.</h2>

<p>
</p>



<span id="example-requests-POSTapi-v2-newsletter-subscriptions">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "https://api.raupulus.dev/api/v2/newsletter/subscriptions" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"email\": \"gbailey@example.net\",
    \"name\": \"m\",
    \"platform_id\": 16,
    \"privacy_accepted\": true,
    \"g-recaptcha-response\": \"architecto\",
    \"recaptcha_token\": \"architecto\",
    \"cf-turnstile-response\": \"architecto\",
    \"turnstile_token\": \"architecto\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/newsletter/subscriptions"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "email": "gbailey@example.net",
    "name": "m",
    "platform_id": 16,
    "privacy_accepted": true,
    "g-recaptcha-response": "architecto",
    "recaptcha_token": "architecto",
    "cf-turnstile-response": "architecto",
    "turnstile_token": "architecto"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v2-newsletter-subscriptions">
</span>
<span id="execution-results-POSTapi-v2-newsletter-subscriptions" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v2-newsletter-subscriptions"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v2-newsletter-subscriptions"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v2-newsletter-subscriptions" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v2-newsletter-subscriptions">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v2-newsletter-subscriptions" data-method="POST"
      data-path="api/v2/newsletter/subscriptions"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v2-newsletter-subscriptions', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v2-newsletter-subscriptions"
                    onclick="tryItOut('POSTapi-v2-newsletter-subscriptions');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v2-newsletter-subscriptions"
                    onclick="cancelTryOut('POSTapi-v2-newsletter-subscriptions');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v2-newsletter-subscriptions"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v2/newsletter/subscriptions</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v2-newsletter-subscriptions"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v2-newsletter-subscriptions"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>email</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="email"                data-endpoint="POSTapi-v2-newsletter-subscriptions"
               value="gbailey@example.net"
               data-component="body">
    <br>
<p>Must be a valid email address. Must not be greater than 255 characters. Example: <code>gbailey@example.net</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>name</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="name"                data-endpoint="POSTapi-v2-newsletter-subscriptions"
               value="m"
               data-component="body">
    <br>
<p>Must not be greater than 100 characters. Example: <code>m</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>platform_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="platform_id"                data-endpoint="POSTapi-v2-newsletter-subscriptions"
               value="16"
               data-component="body">
    <br>
<p>Must match an existing stored value. Example: <code>16</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>privacy_accepted</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
 &nbsp;
 &nbsp;
                <label data-endpoint="POSTapi-v2-newsletter-subscriptions" style="display: none">
            <input type="radio" name="privacy_accepted"
                   value="true"
                   data-endpoint="POSTapi-v2-newsletter-subscriptions"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="POSTapi-v2-newsletter-subscriptions" style="display: none">
            <input type="radio" name="privacy_accepted"
                   value="false"
                   data-endpoint="POSTapi-v2-newsletter-subscriptions"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Must be accepted. Example: <code>true</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>g-recaptcha-response</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="g-recaptcha-response"                data-endpoint="POSTapi-v2-newsletter-subscriptions"
               value="architecto"
               data-component="body">
    <br>
<p>Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>recaptcha_token</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="recaptcha_token"                data-endpoint="POSTapi-v2-newsletter-subscriptions"
               value="architecto"
               data-component="body">
    <br>
<p>Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>cf-turnstile-response</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="cf-turnstile-response"                data-endpoint="POSTapi-v2-newsletter-subscriptions"
               value="architecto"
               data-component="body">
    <br>
<p>Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>turnstile_token</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="turnstile_token"                data-endpoint="POSTapi-v2-newsletter-subscriptions"
               value="architecto"
               data-component="body">
    <br>
<p>Example: <code>architecto</code></p>
        </div>
        </form>

                    <h2 id="endpoints-GETapi-v2-newsletter-subscriptions-stats">Estadísticas. La ruta exige `ability:session` y el gate `view-statistics`.</h2>

<p>
</p>



<span id="example-requests-GETapi-v2-newsletter-subscriptions-stats">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "https://api.raupulus.dev/api/v2/newsletter/subscriptions/stats" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/newsletter/subscriptions/stats"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-newsletter-subscriptions-stats">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
content-language: en
vary: Accept-Language, Origin
x-content-type-options: nosniff
x-frame-options: SAMEORIGIN
referrer-policy: strict-origin-when-cross-origin
permissions-policy: accelerometer=(), camera=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), payment=(), usb=()
cross-origin-opener-policy: same-origin
content-security-policy: default-src &#039;self&#039;; script-src &#039;self&#039; &#039;unsafe-inline&#039; &#039;unsafe-eval&#039;; worker-src &#039;self&#039; blob:; style-src &#039;self&#039; &#039;unsafe-inline&#039; https://fonts.googleapis.com; img-src &#039;self&#039; data: blob: https://tile.openstreetmap.org https://*.tile.openstreetmap.org https://i.ytimg.com; font-src &#039;self&#039; data: https://fonts.gstatic.com; connect-src &#039;self&#039; ws: wss:; frame-src &#039;self&#039; https://www.youtube-nocookie.com; object-src &#039;none&#039;; base-uri &#039;self&#039;; form-action &#039;self&#039;; frame-ancestors &#039;self&#039;
cross-origin-resource-policy: cross-origin
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Unauthenticated&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v2-newsletter-subscriptions-stats" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v2-newsletter-subscriptions-stats"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-newsletter-subscriptions-stats"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-newsletter-subscriptions-stats" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-newsletter-subscriptions-stats">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v2-newsletter-subscriptions-stats" data-method="GET"
      data-path="api/v2/newsletter/subscriptions/stats"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v2-newsletter-subscriptions-stats', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-newsletter-subscriptions-stats"
                    onclick="tryItOut('GETapi-v2-newsletter-subscriptions-stats');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-newsletter-subscriptions-stats"
                    onclick="cancelTryOut('GETapi-v2-newsletter-subscriptions-stats');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-newsletter-subscriptions-stats"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/newsletter/subscriptions/stats</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v2-newsletter-subscriptions-stats"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v2-newsletter-subscriptions-stats"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-POSTapi-v2-newsletter-subscriptions-verification">Reenvía el email de verificación.</h2>

<p>
</p>

<p>Responde siempre lo mismo exista o no la suscripción: antes devolvía 404
si el email no estaba suscrito y 200 si sí, o sea un oráculo público para
comprobar si una dirección está en la lista (auditoría A6).</p>

<span id="example-requests-POSTapi-v2-newsletter-subscriptions-verification">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "https://api.raupulus.dev/api/v2/newsletter/subscriptions/verification" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"email\": \"gbailey@example.net\",
    \"platform_id\": 16,
    \"g-recaptcha-response\": \"architecto\",
    \"recaptcha_token\": \"architecto\",
    \"cf-turnstile-response\": \"architecto\",
    \"turnstile_token\": \"architecto\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/newsletter/subscriptions/verification"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "email": "gbailey@example.net",
    "platform_id": 16,
    "g-recaptcha-response": "architecto",
    "recaptcha_token": "architecto",
    "cf-turnstile-response": "architecto",
    "turnstile_token": "architecto"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v2-newsletter-subscriptions-verification">
</span>
<span id="execution-results-POSTapi-v2-newsletter-subscriptions-verification" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v2-newsletter-subscriptions-verification"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v2-newsletter-subscriptions-verification"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v2-newsletter-subscriptions-verification" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v2-newsletter-subscriptions-verification">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v2-newsletter-subscriptions-verification" data-method="POST"
      data-path="api/v2/newsletter/subscriptions/verification"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v2-newsletter-subscriptions-verification', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v2-newsletter-subscriptions-verification"
                    onclick="tryItOut('POSTapi-v2-newsletter-subscriptions-verification');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v2-newsletter-subscriptions-verification"
                    onclick="cancelTryOut('POSTapi-v2-newsletter-subscriptions-verification');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v2-newsletter-subscriptions-verification"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v2/newsletter/subscriptions/verification</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v2-newsletter-subscriptions-verification"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v2-newsletter-subscriptions-verification"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>email</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="email"                data-endpoint="POSTapi-v2-newsletter-subscriptions-verification"
               value="gbailey@example.net"
               data-component="body">
    <br>
<p>Must be a valid email address. Example: <code>gbailey@example.net</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>platform_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="platform_id"                data-endpoint="POSTapi-v2-newsletter-subscriptions-verification"
               value="16"
               data-component="body">
    <br>
<p>Must match an existing stored value. Example: <code>16</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>g-recaptcha-response</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="g-recaptcha-response"                data-endpoint="POSTapi-v2-newsletter-subscriptions-verification"
               value="architecto"
               data-component="body">
    <br>
<p>Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>recaptcha_token</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="recaptcha_token"                data-endpoint="POSTapi-v2-newsletter-subscriptions-verification"
               value="architecto"
               data-component="body">
    <br>
<p>Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>cf-turnstile-response</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="cf-turnstile-response"                data-endpoint="POSTapi-v2-newsletter-subscriptions-verification"
               value="architecto"
               data-component="body">
    <br>
<p>Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>turnstile_token</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="turnstile_token"                data-endpoint="POSTapi-v2-newsletter-subscriptions-verification"
               value="architecto"
               data-component="body">
    <br>
<p>Example: <code>architecto</code></p>
        </div>
        </form>

                    <h2 id="endpoints-POSTapi-v2-newsletter-subscriptions--token--confirmation">Confirma la suscripción.</h2>

<p>
</p>

<p>Antes era <code>GET /newsletter/verify/{token}</code>.</p>

<span id="example-requests-POSTapi-v2-newsletter-subscriptions--token--confirmation">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "https://api.raupulus.dev/api/v2/newsletter/subscriptions/architecto/confirmation" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/newsletter/subscriptions/architecto/confirmation"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v2-newsletter-subscriptions--token--confirmation">
</span>
<span id="execution-results-POSTapi-v2-newsletter-subscriptions--token--confirmation" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v2-newsletter-subscriptions--token--confirmation"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v2-newsletter-subscriptions--token--confirmation"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v2-newsletter-subscriptions--token--confirmation" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v2-newsletter-subscriptions--token--confirmation">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v2-newsletter-subscriptions--token--confirmation" data-method="POST"
      data-path="api/v2/newsletter/subscriptions/{token}/confirmation"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v2-newsletter-subscriptions--token--confirmation', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v2-newsletter-subscriptions--token--confirmation"
                    onclick="tryItOut('POSTapi-v2-newsletter-subscriptions--token--confirmation');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v2-newsletter-subscriptions--token--confirmation"
                    onclick="cancelTryOut('POSTapi-v2-newsletter-subscriptions--token--confirmation');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v2-newsletter-subscriptions--token--confirmation"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v2/newsletter/subscriptions/{token}/confirmation</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v2-newsletter-subscriptions--token--confirmation"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v2-newsletter-subscriptions--token--confirmation"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>token</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="token"                data-endpoint="POSTapi-v2-newsletter-subscriptions--token--confirmation"
               value="architecto"
               data-component="url">
    <br>
<p>Example: <code>architecto</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-POSTapi-v2-newsletter-subscriptions--token--unsubscription">Baja de un clic (RFC 8058).</h2>

<p>
</p>

<p>Es la misma operación que <code>destroy</code>, pero por POST y devolviendo 200 con
cuerpo, que es lo que espera el cliente de correo al procesar la cabecera
<code>List-Unsubscribe-Post: List-Unsubscribe=One-Click</code>. Un 204 sin cuerpo
confunde a algunos clientes.</p>

<span id="example-requests-POSTapi-v2-newsletter-subscriptions--token--unsubscription">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "https://api.raupulus.dev/api/v2/newsletter/subscriptions/architecto/unsubscription" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/newsletter/subscriptions/architecto/unsubscription"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v2-newsletter-subscriptions--token--unsubscription">
</span>
<span id="execution-results-POSTapi-v2-newsletter-subscriptions--token--unsubscription" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v2-newsletter-subscriptions--token--unsubscription"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v2-newsletter-subscriptions--token--unsubscription"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v2-newsletter-subscriptions--token--unsubscription" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v2-newsletter-subscriptions--token--unsubscription">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v2-newsletter-subscriptions--token--unsubscription" data-method="POST"
      data-path="api/v2/newsletter/subscriptions/{token}/unsubscription"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v2-newsletter-subscriptions--token--unsubscription', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v2-newsletter-subscriptions--token--unsubscription"
                    onclick="tryItOut('POSTapi-v2-newsletter-subscriptions--token--unsubscription');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v2-newsletter-subscriptions--token--unsubscription"
                    onclick="cancelTryOut('POSTapi-v2-newsletter-subscriptions--token--unsubscription');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v2-newsletter-subscriptions--token--unsubscription"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v2/newsletter/subscriptions/{token}/unsubscription</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v2-newsletter-subscriptions--token--unsubscription"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v2-newsletter-subscriptions--token--unsubscription"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>token</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="token"                data-endpoint="POSTapi-v2-newsletter-subscriptions--token--unsubscription"
               value="architecto"
               data-component="url">
    <br>
<p>Example: <code>architecto</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-DELETEapi-v2-newsletter-subscriptions--token-">Baja de la newsletter.</h2>

<p>
</p>

<p>Antes era <code>GET /newsletter/unsubscribe/{token}</code>.</p>

<span id="example-requests-DELETEapi-v2-newsletter-subscriptions--token-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "https://api.raupulus.dev/api/v2/newsletter/subscriptions/architecto" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/newsletter/subscriptions/architecto"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-v2-newsletter-subscriptions--token-">
</span>
<span id="execution-results-DELETEapi-v2-newsletter-subscriptions--token-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-v2-newsletter-subscriptions--token-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-v2-newsletter-subscriptions--token-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-v2-newsletter-subscriptions--token-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-v2-newsletter-subscriptions--token-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-v2-newsletter-subscriptions--token-" data-method="DELETE"
      data-path="api/v2/newsletter/subscriptions/{token}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-v2-newsletter-subscriptions--token-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-v2-newsletter-subscriptions--token-"
                    onclick="tryItOut('DELETEapi-v2-newsletter-subscriptions--token-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-v2-newsletter-subscriptions--token-"
                    onclick="cancelTryOut('DELETEapi-v2-newsletter-subscriptions--token-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-v2-newsletter-subscriptions--token-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/v2/newsletter/subscriptions/{token}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-v2-newsletter-subscriptions--token-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-v2-newsletter-subscriptions--token-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>token</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="token"                data-endpoint="DELETEapi-v2-newsletter-subscriptions--token-"
               value="architecto"
               data-component="url">
    <br>
<p>Example: <code>architecto</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-GETapi-v2-platforms">GET api/v2/platforms</h2>

<p>
</p>



<span id="example-requests-GETapi-v2-platforms">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "https://api.raupulus.dev/api/v2/platforms" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/platforms"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-platforms">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: max-age=60, public
content-type: application/json
x-ratelimit-limit: 300
x-ratelimit-remaining: 299
content-language: en
vary: Accept-Language, Origin
x-content-type-options: nosniff
x-frame-options: SAMEORIGIN
referrer-policy: strict-origin-when-cross-origin
permissions-policy: accelerometer=(), camera=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), payment=(), usb=()
cross-origin-opener-policy: same-origin
content-security-policy: default-src &#039;self&#039;; script-src &#039;self&#039; &#039;unsafe-inline&#039; &#039;unsafe-eval&#039;; worker-src &#039;self&#039; blob:; style-src &#039;self&#039; &#039;unsafe-inline&#039; https://fonts.googleapis.com; img-src &#039;self&#039; data: blob: https://tile.openstreetmap.org https://*.tile.openstreetmap.org https://i.ytimg.com; font-src &#039;self&#039; data: https://fonts.gstatic.com; connect-src &#039;self&#039; ws: wss:; frame-src &#039;self&#039; https://www.youtube-nocookie.com; object-src &#039;none&#039;; base-uri &#039;self&#039;; form-action &#039;self&#039;; frame-ancestors &#039;self&#039;
cross-origin-resource-policy: cross-origin
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Operaci&oacute;n exitosa&quot;,
    &quot;data&quot;: [
        {
            &quot;id&quot;: 4,
            &quot;name&quot;: &quot;Desde Chipiona&quot;,
            &quot;title&quot;: &quot;Desde Chipiona&quot;,
            &quot;slug&quot;: &quot;desde-chipiona&quot;,
            &quot;domain&quot;: null,
            &quot;description&quot;: &quot;Web de meteorolog&iacute;a, turismo e informaci&oacute;n sobre la ciudad de Chipiona&quot;,
            &quot;image&quot;: null,
            &quot;created_at&quot;: &quot;2023-08-04T22:12:41.000000Z&quot;
        },
        {
            &quot;id&quot;: 2,
            &quot;name&quot;: &quot;La Gu&iacute;a Linux&quot;,
            &quot;title&quot;: &quot;La Gu&iacute;a Linux&quot;,
            &quot;slug&quot;: &quot;laguialinux&quot;,
            &quot;domain&quot;: &quot;laguialinux.com&quot;,
            &quot;description&quot;: &quot;Gu&iacute;as, tutoriales y trucos de GNU/Linux&quot;,
            &quot;image&quot;: {
                &quot;url&quot;: &quot;http://api.raupulus.dev/file/get/platform/70/KkagiCXwbt9WFNBqTehg2XVEbCdeQXpvNgq55IhW.png&quot;,
                &quot;width&quot;: 840,
                &quot;height&quot;: 840,
                &quot;type&quot;: &quot;image/png&quot;,
                &quot;alt&quot;: &quot;La Gu&iacute;a Linux&quot;,
                &quot;thumbnails&quot;: {
                    &quot;micro&quot;: &quot;http://api.raupulus.dev/file/thumbnail/get/platform/311/KkagiCXwbt9WFNBqTehg2XVEbCdeQXpvNgq55IhW.webp&quot;,
                    &quot;small&quot;: &quot;http://api.raupulus.dev/file/thumbnail/get/platform/312/KkagiCXwbt9WFNBqTehg2XVEbCdeQXpvNgq55IhW.webp&quot;,
                    &quot;medium&quot;: &quot;http://api.raupulus.dev/file/thumbnail/get/platform/313/KkagiCXwbt9WFNBqTehg2XVEbCdeQXpvNgq55IhW.webp&quot;,
                    &quot;normal&quot;: &quot;http://api.raupulus.dev/file/thumbnail/get/platform/314/KkagiCXwbt9WFNBqTehg2XVEbCdeQXpvNgq55IhW.webp&quot;,
                    &quot;large&quot;: &quot;http://api.raupulus.dev/file/thumbnail/get/platform/314/KkagiCXwbt9WFNBqTehg2XVEbCdeQXpvNgq55IhW.webp&quot;
                }
            },
            &quot;created_at&quot;: &quot;2023-01-31T15:51:31.000000Z&quot;
        },
        {
            &quot;id&quot;: 5,
            &quot;name&quot;: &quot;Noticias La Gu&iacute;a Linux&quot;,
            &quot;title&quot;: &quot;Noticias La Gu&iacute;a Linux&quot;,
            &quot;slug&quot;: &quot;news&quot;,
            &quot;domain&quot;: &quot;news.laguialinux.com&quot;,
            &quot;description&quot;: &quot;Portal de Noticias de Linux, distribuciones y ciberseguridad&quot;,
            &quot;image&quot;: null,
            &quot;created_at&quot;: &quot;2026-10-12T10:55:04.000000Z&quot;
        },
        {
            &quot;id&quot;: 3,
            &quot;name&quot;: &quot;Porfolio&quot;,
            &quot;title&quot;: &quot;Porfolio&quot;,
            &quot;slug&quot;: &quot;portfolio&quot;,
            &quot;domain&quot;: &quot;raupulus.dev&quot;,
            &quot;description&quot;: &quot;Portfolio Personal con mis proyectos&quot;,
            &quot;image&quot;: {
                &quot;url&quot;: &quot;http://api.raupulus.dev/file/get/platform/69/yi4p843Sb4pdZoy1BXHDwSSoNlTB7W3FYi8dqZaQ.png&quot;,
                &quot;width&quot;: 4266,
                &quot;height&quot;: 4266,
                &quot;type&quot;: &quot;image/png&quot;,
                &quot;alt&quot;: &quot;Porfolio&quot;,
                &quot;thumbnails&quot;: {
                    &quot;micro&quot;: &quot;http://api.raupulus.dev/file/thumbnail/get/platform/306/yi4p843Sb4pdZoy1BXHDwSSoNlTB7W3FYi8dqZaQ.webp&quot;,
                    &quot;small&quot;: &quot;http://api.raupulus.dev/file/thumbnail/get/platform/307/yi4p843Sb4pdZoy1BXHDwSSoNlTB7W3FYi8dqZaQ.webp&quot;,
                    &quot;medium&quot;: &quot;http://api.raupulus.dev/file/thumbnail/get/platform/308/yi4p843Sb4pdZoy1BXHDwSSoNlTB7W3FYi8dqZaQ.webp&quot;,
                    &quot;normal&quot;: &quot;http://api.raupulus.dev/file/thumbnail/get/platform/309/yi4p843Sb4pdZoy1BXHDwSSoNlTB7W3FYi8dqZaQ.webp&quot;,
                    &quot;large&quot;: &quot;http://api.raupulus.dev/file/thumbnail/get/platform/310/yi4p843Sb4pdZoy1BXHDwSSoNlTB7W3FYi8dqZaQ.webp&quot;
                }
            },
            &quot;created_at&quot;: &quot;2023-08-04T22:00:05.000000Z&quot;
        }
    ],
    &quot;meta&quot;: {
        &quot;total&quot;: 4,
        &quot;per_page&quot;: 25,
        &quot;current_page&quot;: 1,
        &quot;last_page&quot;: 1,
        &quot;from&quot;: 1,
        &quot;to&quot;: 4
    }
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v2-platforms" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v2-platforms"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-platforms"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-platforms" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-platforms">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v2-platforms" data-method="GET"
      data-path="api/v2/platforms"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v2-platforms', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-platforms"
                    onclick="tryItOut('GETapi-v2-platforms');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-platforms"
                    onclick="cancelTryOut('GETapi-v2-platforms');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-platforms"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/platforms</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v2-platforms"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v2-platforms"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-GETapi-v2-platforms--slug-">La ficha completa de la plataforma (P7): la de la v1, que el frontend
usa como primera carga y para los metadatos del SSR. Sin los `*_token`.</h2>

<p>
</p>



<span id="example-requests-GETapi-v2-platforms--slug-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "https://api.raupulus.dev/api/v2/platforms/4" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/platforms/4"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-platforms--slug-">
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
x-ratelimit-limit: 300
x-ratelimit-remaining: 298
content-language: en
vary: Accept-Language, Origin
x-content-type-options: nosniff
x-frame-options: SAMEORIGIN
referrer-policy: strict-origin-when-cross-origin
permissions-policy: accelerometer=(), camera=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), payment=(), usb=()
cross-origin-opener-policy: same-origin
content-security-policy: default-src &#039;self&#039;; script-src &#039;self&#039; &#039;unsafe-inline&#039; &#039;unsafe-eval&#039;; worker-src &#039;self&#039; blob:; style-src &#039;self&#039; &#039;unsafe-inline&#039; https://fonts.googleapis.com; img-src &#039;self&#039; data: blob: https://tile.openstreetmap.org https://*.tile.openstreetmap.org https://i.ytimg.com; font-src &#039;self&#039; data: https://fonts.gstatic.com; connect-src &#039;self&#039; ws: wss:; frame-src &#039;self&#039; https://www.youtube-nocookie.com; object-src &#039;none&#039;; base-uri &#039;self&#039;; form-action &#039;self&#039;; frame-ancestors &#039;self&#039;
cross-origin-resource-policy: cross-origin
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Plataforma no encontrada&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v2-platforms--slug-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v2-platforms--slug-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-platforms--slug-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-platforms--slug-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-platforms--slug-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v2-platforms--slug-" data-method="GET"
      data-path="api/v2/platforms/{slug}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v2-platforms--slug-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-platforms--slug-"
                    onclick="tryItOut('GETapi-v2-platforms--slug-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-platforms--slug-"
                    onclick="cancelTryOut('GETapi-v2-platforms--slug-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-platforms--slug-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/platforms/{slug}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v2-platforms--slug-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v2-platforms--slug-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>slug</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="slug"                data-endpoint="GETapi-v2-platforms--slug-"
               value="4"
               data-component="url">
    <br>
<p>The slug of the platform. Example: <code>4</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-GETapi-v2-platforms--platform_slug--categories">Categorías raíz de una plataforma con sus subcategorías y cuántos
contenidos publicados tiene cada una.</h2>

<p>
</p>



<span id="example-requests-GETapi-v2-platforms--platform_slug--categories">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "https://api.raupulus.dev/api/v2/platforms/4/categories" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/platforms/4/categories"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-platforms--platform_slug--categories">
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
x-ratelimit-limit: 300
x-ratelimit-remaining: 297
content-language: en
vary: Accept-Language, Origin
x-content-type-options: nosniff
x-frame-options: SAMEORIGIN
referrer-policy: strict-origin-when-cross-origin
permissions-policy: accelerometer=(), camera=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), payment=(), usb=()
cross-origin-opener-policy: same-origin
content-security-policy: default-src &#039;self&#039;; script-src &#039;self&#039; &#039;unsafe-inline&#039; &#039;unsafe-eval&#039;; worker-src &#039;self&#039; blob:; style-src &#039;self&#039; &#039;unsafe-inline&#039; https://fonts.googleapis.com; img-src &#039;self&#039; data: blob: https://tile.openstreetmap.org https://*.tile.openstreetmap.org https://i.ytimg.com; font-src &#039;self&#039; data: https://fonts.gstatic.com; connect-src &#039;self&#039; ws: wss:; frame-src &#039;self&#039; https://www.youtube-nocookie.com; object-src &#039;none&#039;; base-uri &#039;self&#039;; form-action &#039;self&#039;; frame-ancestors &#039;self&#039;
cross-origin-resource-policy: cross-origin
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Plataforma no encontrada&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v2-platforms--platform_slug--categories" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v2-platforms--platform_slug--categories"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-platforms--platform_slug--categories"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-platforms--platform_slug--categories" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-platforms--platform_slug--categories">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v2-platforms--platform_slug--categories" data-method="GET"
      data-path="api/v2/platforms/{platform_slug}/categories"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v2-platforms--platform_slug--categories', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-platforms--platform_slug--categories"
                    onclick="tryItOut('GETapi-v2-platforms--platform_slug--categories');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-platforms--platform_slug--categories"
                    onclick="cancelTryOut('GETapi-v2-platforms--platform_slug--categories');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-platforms--platform_slug--categories"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/platforms/{platform_slug}/categories</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v2-platforms--platform_slug--categories"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v2-platforms--platform_slug--categories"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>platform_slug</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="platform_slug"                data-endpoint="GETapi-v2-platforms--platform_slug--categories"
               value="4"
               data-component="url">
    <br>
<p>The slug of the platform. Example: <code>4</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-GETapi-v2-platforms--platform_slug--tags">Etiquetas de una plataforma, con cuántos contenidos publicados las usan.</h2>

<p>
</p>



<span id="example-requests-GETapi-v2-platforms--platform_slug--tags">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "https://api.raupulus.dev/api/v2/platforms/4/tags" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/platforms/4/tags"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-platforms--platform_slug--tags">
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
x-ratelimit-limit: 300
x-ratelimit-remaining: 296
content-language: en
vary: Accept-Language, Origin
x-content-type-options: nosniff
x-frame-options: SAMEORIGIN
referrer-policy: strict-origin-when-cross-origin
permissions-policy: accelerometer=(), camera=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), payment=(), usb=()
cross-origin-opener-policy: same-origin
content-security-policy: default-src &#039;self&#039;; script-src &#039;self&#039; &#039;unsafe-inline&#039; &#039;unsafe-eval&#039;; worker-src &#039;self&#039; blob:; style-src &#039;self&#039; &#039;unsafe-inline&#039; https://fonts.googleapis.com; img-src &#039;self&#039; data: blob: https://tile.openstreetmap.org https://*.tile.openstreetmap.org https://i.ytimg.com; font-src &#039;self&#039; data: https://fonts.gstatic.com; connect-src &#039;self&#039; ws: wss:; frame-src &#039;self&#039; https://www.youtube-nocookie.com; object-src &#039;none&#039;; base-uri &#039;self&#039;; form-action &#039;self&#039;; frame-ancestors &#039;self&#039;
cross-origin-resource-policy: cross-origin
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Plataforma no encontrada&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v2-platforms--platform_slug--tags" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v2-platforms--platform_slug--tags"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-platforms--platform_slug--tags"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-platforms--platform_slug--tags" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-platforms--platform_slug--tags">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v2-platforms--platform_slug--tags" data-method="GET"
      data-path="api/v2/platforms/{platform_slug}/tags"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v2-platforms--platform_slug--tags', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-platforms--platform_slug--tags"
                    onclick="tryItOut('GETapi-v2-platforms--platform_slug--tags');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-platforms--platform_slug--tags"
                    onclick="cancelTryOut('GETapi-v2-platforms--platform_slug--tags');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-platforms--platform_slug--tags"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/platforms/{platform_slug}/tags</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v2-platforms--platform_slug--tags"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v2-platforms--platform_slug--tags"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>platform_slug</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="platform_slug"                data-endpoint="GETapi-v2-platforms--platform_slug--tags"
               value="4"
               data-component="url">
    <br>
<p>The slug of the platform. Example: <code>4</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-GETapi-v2-platforms--platform_slug--contents">Contenidos publicados de una plataforma.</h2>

<p>
</p>

<p>?featured=1              sólo destacados
?type=project            por slug del tipo de contenido
?category= ?tag= ?technology=   por slug
?q=texto                 en el título o el extracto, sin distinguir mayúsculas
?sort=-published_at      y los demás de <code>CollectionQuery</code></p>

<span id="example-requests-GETapi-v2-platforms--platform_slug--contents">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "https://api.raupulus.dev/api/v2/platforms/4/contents" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/platforms/4/contents"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-platforms--platform_slug--contents">
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
x-ratelimit-limit: 300
x-ratelimit-remaining: 295
content-language: en
vary: Accept-Language, Origin
x-content-type-options: nosniff
x-frame-options: SAMEORIGIN
referrer-policy: strict-origin-when-cross-origin
permissions-policy: accelerometer=(), camera=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), payment=(), usb=()
cross-origin-opener-policy: same-origin
content-security-policy: default-src &#039;self&#039;; script-src &#039;self&#039; &#039;unsafe-inline&#039; &#039;unsafe-eval&#039;; worker-src &#039;self&#039; blob:; style-src &#039;self&#039; &#039;unsafe-inline&#039; https://fonts.googleapis.com; img-src &#039;self&#039; data: blob: https://tile.openstreetmap.org https://*.tile.openstreetmap.org https://i.ytimg.com; font-src &#039;self&#039; data: https://fonts.gstatic.com; connect-src &#039;self&#039; ws: wss:; frame-src &#039;self&#039; https://www.youtube-nocookie.com; object-src &#039;none&#039;; base-uri &#039;self&#039;; form-action &#039;self&#039;; frame-ancestors &#039;self&#039;
cross-origin-resource-policy: cross-origin
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Plataforma no encontrada&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v2-platforms--platform_slug--contents" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v2-platforms--platform_slug--contents"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-platforms--platform_slug--contents"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-platforms--platform_slug--contents" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-platforms--platform_slug--contents">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v2-platforms--platform_slug--contents" data-method="GET"
      data-path="api/v2/platforms/{platform_slug}/contents"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v2-platforms--platform_slug--contents', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-platforms--platform_slug--contents"
                    onclick="tryItOut('GETapi-v2-platforms--platform_slug--contents');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-platforms--platform_slug--contents"
                    onclick="cancelTryOut('GETapi-v2-platforms--platform_slug--contents');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-platforms--platform_slug--contents"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/platforms/{platform_slug}/contents</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v2-platforms--platform_slug--contents"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v2-platforms--platform_slug--contents"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>platform_slug</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="platform_slug"                data-endpoint="GETapi-v2-platforms--platform_slug--contents"
               value="4"
               data-component="url">
    <br>
<p>The slug of the platform. Example: <code>4</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-GETapi-v2-platforms--platform_slug--contents-highlights">Destacados, últimos y tendencia, agrupados por tipo.</h2>

<p>
</p>

<p>?type=featured|latest|trend|all   (por defecto all)
?limit=6                          por tipo, de 1 a 24</p>

<span id="example-requests-GETapi-v2-platforms--platform_slug--contents-highlights">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "https://api.raupulus.dev/api/v2/platforms/4/contents/highlights" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/platforms/4/contents/highlights"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-platforms--platform_slug--contents-highlights">
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
x-ratelimit-limit: 300
x-ratelimit-remaining: 294
content-language: en
vary: Accept-Language, Origin
x-content-type-options: nosniff
x-frame-options: SAMEORIGIN
referrer-policy: strict-origin-when-cross-origin
permissions-policy: accelerometer=(), camera=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), payment=(), usb=()
cross-origin-opener-policy: same-origin
content-security-policy: default-src &#039;self&#039;; script-src &#039;self&#039; &#039;unsafe-inline&#039; &#039;unsafe-eval&#039;; worker-src &#039;self&#039; blob:; style-src &#039;self&#039; &#039;unsafe-inline&#039; https://fonts.googleapis.com; img-src &#039;self&#039; data: blob: https://tile.openstreetmap.org https://*.tile.openstreetmap.org https://i.ytimg.com; font-src &#039;self&#039; data: https://fonts.gstatic.com; connect-src &#039;self&#039; ws: wss:; frame-src &#039;self&#039; https://www.youtube-nocookie.com; object-src &#039;none&#039;; base-uri &#039;self&#039;; form-action &#039;self&#039;; frame-ancestors &#039;self&#039;
cross-origin-resource-policy: cross-origin
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Plataforma no encontrada&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v2-platforms--platform_slug--contents-highlights" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v2-platforms--platform_slug--contents-highlights"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-platforms--platform_slug--contents-highlights"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-platforms--platform_slug--contents-highlights" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-platforms--platform_slug--contents-highlights">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v2-platforms--platform_slug--contents-highlights" data-method="GET"
      data-path="api/v2/platforms/{platform_slug}/contents/highlights"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v2-platforms--platform_slug--contents-highlights', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-platforms--platform_slug--contents-highlights"
                    onclick="tryItOut('GETapi-v2-platforms--platform_slug--contents-highlights');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-platforms--platform_slug--contents-highlights"
                    onclick="cancelTryOut('GETapi-v2-platforms--platform_slug--contents-highlights');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-platforms--platform_slug--contents-highlights"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/platforms/{platform_slug}/contents/highlights</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v2-platforms--platform_slug--contents-highlights"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v2-platforms--platform_slug--contents-highlights"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>platform_slug</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="platform_slug"                data-endpoint="GETapi-v2-platforms--platform_slug--contents-highlights"
               value="4"
               data-component="url">
    <br>
<p>The slug of the platform. Example: <code>4</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-GETapi-v2-platforms--platform_slug--contents--slug-">El detalle de un contenido: sus datos, el índice de páginas sin texto y
la primera página. Con `?include=` lo que se pida (`all`, todo).</h2>

<p>
</p>

<p>Cada petición suma una visita, también si se responde desde la caché o
con 304: se cuenta después de enviar la respuesta, en el mismo proceso,
sin depender de la cola (H1). Con <code>defer()</code> y no con
<code>dispatchAfterResponse()</code>: ésa se queda registrada en la aplicación y,
si atiende más de una petición (tests, Octane), la repite en cada una.</p>

<span id="example-requests-GETapi-v2-platforms--platform_slug--contents--slug-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "https://api.raupulus.dev/api/v2/platforms/4/contents/architecto" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"format\": \"architecto\",
    \"from\": 22,
    \"limit\": 7
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/platforms/4/contents/architecto"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "format": "architecto",
    "from": 22,
    "limit": 7
};

fetch(url, {
    method: "GET",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-platforms--platform_slug--contents--slug-">
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
x-ratelimit-limit: 300
x-ratelimit-remaining: 293
content-language: en
vary: Accept-Language, Origin
x-content-type-options: nosniff
x-frame-options: SAMEORIGIN
referrer-policy: strict-origin-when-cross-origin
permissions-policy: accelerometer=(), camera=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), payment=(), usb=()
cross-origin-opener-policy: same-origin
content-security-policy: default-src &#039;self&#039;; script-src &#039;self&#039; &#039;unsafe-inline&#039; &#039;unsafe-eval&#039;; worker-src &#039;self&#039; blob:; style-src &#039;self&#039; &#039;unsafe-inline&#039; https://fonts.googleapis.com; img-src &#039;self&#039; data: blob: https://tile.openstreetmap.org https://*.tile.openstreetmap.org https://i.ytimg.com; font-src &#039;self&#039; data: https://fonts.gstatic.com; connect-src &#039;self&#039; ws: wss:; frame-src &#039;self&#039; https://www.youtube-nocookie.com; object-src &#039;none&#039;; base-uri &#039;self&#039;; form-action &#039;self&#039;; frame-ancestors &#039;self&#039;
cross-origin-resource-policy: cross-origin
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;The given data was invalid.&quot;,
    &quot;errors&quot;: {
        &quot;format&quot;: [
            &quot;El formato tiene que ser editorjs, markdown o html.&quot;
        ]
    }
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v2-platforms--platform_slug--contents--slug-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v2-platforms--platform_slug--contents--slug-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-platforms--platform_slug--contents--slug-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-platforms--platform_slug--contents--slug-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-platforms--platform_slug--contents--slug-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v2-platforms--platform_slug--contents--slug-" data-method="GET"
      data-path="api/v2/platforms/{platform_slug}/contents/{slug}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v2-platforms--platform_slug--contents--slug-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-platforms--platform_slug--contents--slug-"
                    onclick="tryItOut('GETapi-v2-platforms--platform_slug--contents--slug-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-platforms--platform_slug--contents--slug-"
                    onclick="cancelTryOut('GETapi-v2-platforms--platform_slug--contents--slug-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-platforms--platform_slug--contents--slug-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/platforms/{platform_slug}/contents/{slug}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v2-platforms--platform_slug--contents--slug-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v2-platforms--platform_slug--contents--slug-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>platform_slug</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="platform_slug"                data-endpoint="GETapi-v2-platforms--platform_slug--contents--slug-"
               value="4"
               data-component="url">
    <br>
<p>The slug of the platform. Example: <code>4</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>slug</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="slug"                data-endpoint="GETapi-v2-platforms--platform_slug--contents--slug-"
               value="architecto"
               data-component="url">
    <br>
<p>The slug of the content. Example: <code>architecto</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>format</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="format"                data-endpoint="GETapi-v2-platforms--platform_slug--contents--slug-"
               value="architecto"
               data-component="body">
    <br>
<p>Example: <code>architecto</code></p>
Must be one of:
<ul style="list-style-type: square;"><li><code>editorjs</code></li> <li><code>markdown</code></li> <li><code>html</code></li></ul>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>from</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="from"                data-endpoint="GETapi-v2-platforms--platform_slug--contents--slug-"
               value="22"
               data-component="body">
    <br>
<p>Must be at least 1. Example: <code>22</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>limit</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="limit"                data-endpoint="GETapi-v2-platforms--platform_slug--contents--slug-"
               value="7"
               data-component="body">
    <br>
<p>Must be at least 1. Must not be greater than 100. Example: <code>7</code></p>
        </div>
        </form>

                    <h2 id="endpoints-GETapi-v2-platforms--platform_slug--contents--content_slug--pages">Las páginas con su texto. `?from=` (número de página) y `?limit=`.</h2>

<p>
</p>



<span id="example-requests-GETapi-v2-platforms--platform_slug--contents--content_slug--pages">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "https://api.raupulus.dev/api/v2/platforms/4/contents/architecto/pages" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"format\": \"architecto\",
    \"from\": 22,
    \"limit\": 7
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/platforms/4/contents/architecto/pages"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "format": "architecto",
    "from": 22,
    "limit": 7
};

fetch(url, {
    method: "GET",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-platforms--platform_slug--contents--content_slug--pages">
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
x-ratelimit-limit: 300
x-ratelimit-remaining: 292
content-language: en
vary: Accept-Language, Origin
x-content-type-options: nosniff
x-frame-options: SAMEORIGIN
referrer-policy: strict-origin-when-cross-origin
permissions-policy: accelerometer=(), camera=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), payment=(), usb=()
cross-origin-opener-policy: same-origin
content-security-policy: default-src &#039;self&#039;; script-src &#039;self&#039; &#039;unsafe-inline&#039; &#039;unsafe-eval&#039;; worker-src &#039;self&#039; blob:; style-src &#039;self&#039; &#039;unsafe-inline&#039; https://fonts.googleapis.com; img-src &#039;self&#039; data: blob: https://tile.openstreetmap.org https://*.tile.openstreetmap.org https://i.ytimg.com; font-src &#039;self&#039; data: https://fonts.gstatic.com; connect-src &#039;self&#039; ws: wss:; frame-src &#039;self&#039; https://www.youtube-nocookie.com; object-src &#039;none&#039;; base-uri &#039;self&#039;; form-action &#039;self&#039;; frame-ancestors &#039;self&#039;
cross-origin-resource-policy: cross-origin
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;The given data was invalid.&quot;,
    &quot;errors&quot;: {
        &quot;format&quot;: [
            &quot;El formato tiene que ser editorjs, markdown o html.&quot;
        ]
    }
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v2-platforms--platform_slug--contents--content_slug--pages" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v2-platforms--platform_slug--contents--content_slug--pages"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-platforms--platform_slug--contents--content_slug--pages"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-platforms--platform_slug--contents--content_slug--pages" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-platforms--platform_slug--contents--content_slug--pages">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v2-platforms--platform_slug--contents--content_slug--pages" data-method="GET"
      data-path="api/v2/platforms/{platform_slug}/contents/{content_slug}/pages"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v2-platforms--platform_slug--contents--content_slug--pages', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-platforms--platform_slug--contents--content_slug--pages"
                    onclick="tryItOut('GETapi-v2-platforms--platform_slug--contents--content_slug--pages');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-platforms--platform_slug--contents--content_slug--pages"
                    onclick="cancelTryOut('GETapi-v2-platforms--platform_slug--contents--content_slug--pages');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-platforms--platform_slug--contents--content_slug--pages"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/platforms/{platform_slug}/contents/{content_slug}/pages</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v2-platforms--platform_slug--contents--content_slug--pages"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v2-platforms--platform_slug--contents--content_slug--pages"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>platform_slug</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="platform_slug"                data-endpoint="GETapi-v2-platforms--platform_slug--contents--content_slug--pages"
               value="4"
               data-component="url">
    <br>
<p>The slug of the platform. Example: <code>4</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>content_slug</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="content_slug"                data-endpoint="GETapi-v2-platforms--platform_slug--contents--content_slug--pages"
               value="architecto"
               data-component="url">
    <br>
<p>The slug of the content. Example: <code>architecto</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>format</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="format"                data-endpoint="GETapi-v2-platforms--platform_slug--contents--content_slug--pages"
               value="architecto"
               data-component="body">
    <br>
<p>Example: <code>architecto</code></p>
Must be one of:
<ul style="list-style-type: square;"><li><code>editorjs</code></li> <li><code>markdown</code></li> <li><code>html</code></li></ul>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>from</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="from"                data-endpoint="GETapi-v2-platforms--platform_slug--contents--content_slug--pages"
               value="22"
               data-component="body">
    <br>
<p>Must be at least 1. Example: <code>22</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>limit</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="limit"                data-endpoint="GETapi-v2-platforms--platform_slug--contents--content_slug--pages"
               value="7"
               data-component="body">
    <br>
<p>Must be at least 1. Must not be greater than 100. Example: <code>7</code></p>
        </div>
        </form>

                    <h2 id="endpoints-GETapi-v2-platforms--platform_slug--contents--content_slug--pages-slug--pageSlug-">Una página, por su slug.</h2>

<p>
</p>



<span id="example-requests-GETapi-v2-platforms--platform_slug--contents--content_slug--pages-slug--pageSlug-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "https://api.raupulus.dev/api/v2/platforms/4/contents/architecto/pages/slug/architecto" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"format\": \"architecto\",
    \"from\": 22,
    \"limit\": 7
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/platforms/4/contents/architecto/pages/slug/architecto"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "format": "architecto",
    "from": 22,
    "limit": 7
};

fetch(url, {
    method: "GET",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-platforms--platform_slug--contents--content_slug--pages-slug--pageSlug-">
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
x-ratelimit-limit: 300
x-ratelimit-remaining: 291
content-language: en
vary: Accept-Language, Origin
x-content-type-options: nosniff
x-frame-options: SAMEORIGIN
referrer-policy: strict-origin-when-cross-origin
permissions-policy: accelerometer=(), camera=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), payment=(), usb=()
cross-origin-opener-policy: same-origin
content-security-policy: default-src &#039;self&#039;; script-src &#039;self&#039; &#039;unsafe-inline&#039; &#039;unsafe-eval&#039;; worker-src &#039;self&#039; blob:; style-src &#039;self&#039; &#039;unsafe-inline&#039; https://fonts.googleapis.com; img-src &#039;self&#039; data: blob: https://tile.openstreetmap.org https://*.tile.openstreetmap.org https://i.ytimg.com; font-src &#039;self&#039; data: https://fonts.gstatic.com; connect-src &#039;self&#039; ws: wss:; frame-src &#039;self&#039; https://www.youtube-nocookie.com; object-src &#039;none&#039;; base-uri &#039;self&#039;; form-action &#039;self&#039;; frame-ancestors &#039;self&#039;
cross-origin-resource-policy: cross-origin
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;The given data was invalid.&quot;,
    &quot;errors&quot;: {
        &quot;format&quot;: [
            &quot;El formato tiene que ser editorjs, markdown o html.&quot;
        ]
    }
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v2-platforms--platform_slug--contents--content_slug--pages-slug--pageSlug-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v2-platforms--platform_slug--contents--content_slug--pages-slug--pageSlug-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-platforms--platform_slug--contents--content_slug--pages-slug--pageSlug-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-platforms--platform_slug--contents--content_slug--pages-slug--pageSlug-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-platforms--platform_slug--contents--content_slug--pages-slug--pageSlug-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v2-platforms--platform_slug--contents--content_slug--pages-slug--pageSlug-" data-method="GET"
      data-path="api/v2/platforms/{platform_slug}/contents/{content_slug}/pages/slug/{pageSlug}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v2-platforms--platform_slug--contents--content_slug--pages-slug--pageSlug-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-platforms--platform_slug--contents--content_slug--pages-slug--pageSlug-"
                    onclick="tryItOut('GETapi-v2-platforms--platform_slug--contents--content_slug--pages-slug--pageSlug-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-platforms--platform_slug--contents--content_slug--pages-slug--pageSlug-"
                    onclick="cancelTryOut('GETapi-v2-platforms--platform_slug--contents--content_slug--pages-slug--pageSlug-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-platforms--platform_slug--contents--content_slug--pages-slug--pageSlug-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/platforms/{platform_slug}/contents/{content_slug}/pages/slug/{pageSlug}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v2-platforms--platform_slug--contents--content_slug--pages-slug--pageSlug-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v2-platforms--platform_slug--contents--content_slug--pages-slug--pageSlug-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>platform_slug</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="platform_slug"                data-endpoint="GETapi-v2-platforms--platform_slug--contents--content_slug--pages-slug--pageSlug-"
               value="4"
               data-component="url">
    <br>
<p>The slug of the platform. Example: <code>4</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>content_slug</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="content_slug"                data-endpoint="GETapi-v2-platforms--platform_slug--contents--content_slug--pages-slug--pageSlug-"
               value="architecto"
               data-component="url">
    <br>
<p>The slug of the content. Example: <code>architecto</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>pageSlug</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="pageSlug"                data-endpoint="GETapi-v2-platforms--platform_slug--contents--content_slug--pages-slug--pageSlug-"
               value="architecto"
               data-component="url">
    <br>
<p>Example: <code>architecto</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>format</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="format"                data-endpoint="GETapi-v2-platforms--platform_slug--contents--content_slug--pages-slug--pageSlug-"
               value="architecto"
               data-component="body">
    <br>
<p>Example: <code>architecto</code></p>
Must be one of:
<ul style="list-style-type: square;"><li><code>editorjs</code></li> <li><code>markdown</code></li> <li><code>html</code></li></ul>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>from</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="from"                data-endpoint="GETapi-v2-platforms--platform_slug--contents--content_slug--pages-slug--pageSlug-"
               value="22"
               data-component="body">
    <br>
<p>Must be at least 1. Example: <code>22</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>limit</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="limit"                data-endpoint="GETapi-v2-platforms--platform_slug--contents--content_slug--pages-slug--pageSlug-"
               value="7"
               data-component="body">
    <br>
<p>Must be at least 1. Must not be greater than 100. Example: <code>7</code></p>
        </div>
        </form>

                    <h2 id="endpoints-GETapi-v2-platforms--platform_slug--contents--content_slug--pages--order-">Una página, por su número.</h2>

<p>
</p>



<span id="example-requests-GETapi-v2-platforms--platform_slug--contents--content_slug--pages--order-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "https://api.raupulus.dev/api/v2/platforms/4/contents/architecto/pages/564" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"format\": \"architecto\",
    \"from\": 22,
    \"limit\": 7
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/platforms/4/contents/architecto/pages/564"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "format": "architecto",
    "from": 22,
    "limit": 7
};

fetch(url, {
    method: "GET",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-platforms--platform_slug--contents--content_slug--pages--order-">
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
x-ratelimit-limit: 300
x-ratelimit-remaining: 290
content-language: en
vary: Accept-Language, Origin
x-content-type-options: nosniff
x-frame-options: SAMEORIGIN
referrer-policy: strict-origin-when-cross-origin
permissions-policy: accelerometer=(), camera=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), payment=(), usb=()
cross-origin-opener-policy: same-origin
content-security-policy: default-src &#039;self&#039;; script-src &#039;self&#039; &#039;unsafe-inline&#039; &#039;unsafe-eval&#039;; worker-src &#039;self&#039; blob:; style-src &#039;self&#039; &#039;unsafe-inline&#039; https://fonts.googleapis.com; img-src &#039;self&#039; data: blob: https://tile.openstreetmap.org https://*.tile.openstreetmap.org https://i.ytimg.com; font-src &#039;self&#039; data: https://fonts.gstatic.com; connect-src &#039;self&#039; ws: wss:; frame-src &#039;self&#039; https://www.youtube-nocookie.com; object-src &#039;none&#039;; base-uri &#039;self&#039;; form-action &#039;self&#039;; frame-ancestors &#039;self&#039;
cross-origin-resource-policy: cross-origin
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;The given data was invalid.&quot;,
    &quot;errors&quot;: {
        &quot;format&quot;: [
            &quot;El formato tiene que ser editorjs, markdown o html.&quot;
        ]
    }
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v2-platforms--platform_slug--contents--content_slug--pages--order-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v2-platforms--platform_slug--contents--content_slug--pages--order-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-platforms--platform_slug--contents--content_slug--pages--order-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-platforms--platform_slug--contents--content_slug--pages--order-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-platforms--platform_slug--contents--content_slug--pages--order-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v2-platforms--platform_slug--contents--content_slug--pages--order-" data-method="GET"
      data-path="api/v2/platforms/{platform_slug}/contents/{content_slug}/pages/{order}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v2-platforms--platform_slug--contents--content_slug--pages--order-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-platforms--platform_slug--contents--content_slug--pages--order-"
                    onclick="tryItOut('GETapi-v2-platforms--platform_slug--contents--content_slug--pages--order-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-platforms--platform_slug--contents--content_slug--pages--order-"
                    onclick="cancelTryOut('GETapi-v2-platforms--platform_slug--contents--content_slug--pages--order-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-platforms--platform_slug--contents--content_slug--pages--order-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/platforms/{platform_slug}/contents/{content_slug}/pages/{order}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v2-platforms--platform_slug--contents--content_slug--pages--order-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v2-platforms--platform_slug--contents--content_slug--pages--order-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>platform_slug</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="platform_slug"                data-endpoint="GETapi-v2-platforms--platform_slug--contents--content_slug--pages--order-"
               value="4"
               data-component="url">
    <br>
<p>The slug of the platform. Example: <code>4</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>content_slug</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="content_slug"                data-endpoint="GETapi-v2-platforms--platform_slug--contents--content_slug--pages--order-"
               value="architecto"
               data-component="url">
    <br>
<p>The slug of the content. Example: <code>architecto</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>order</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="order"                data-endpoint="GETapi-v2-platforms--platform_slug--contents--content_slug--pages--order-"
               value="564"
               data-component="url">
    <br>
<p>Example: <code>564</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>format</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="format"                data-endpoint="GETapi-v2-platforms--platform_slug--contents--content_slug--pages--order-"
               value="architecto"
               data-component="body">
    <br>
<p>Example: <code>architecto</code></p>
Must be one of:
<ul style="list-style-type: square;"><li><code>editorjs</code></li> <li><code>markdown</code></li> <li><code>html</code></li></ul>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>from</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="from"                data-endpoint="GETapi-v2-platforms--platform_slug--contents--content_slug--pages--order-"
               value="22"
               data-component="body">
    <br>
<p>Must be at least 1. Example: <code>22</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>limit</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="limit"                data-endpoint="GETapi-v2-platforms--platform_slug--contents--content_slug--pages--order-"
               value="7"
               data-component="body">
    <br>
<p>Must be at least 1. Must not be greater than 100. Example: <code>7</code></p>
        </div>
        </form>

                    <h2 id="endpoints-GETapi-v2-platforms--platform_slug--contents--content_slug--related">Relacionados: los elegidos a mano primero. `?limit=` de 1 a 20.</h2>

<p>
</p>



<span id="example-requests-GETapi-v2-platforms--platform_slug--contents--content_slug--related">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "https://api.raupulus.dev/api/v2/platforms/4/contents/architecto/related" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/platforms/4/contents/architecto/related"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-platforms--platform_slug--contents--content_slug--related">
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
x-ratelimit-limit: 300
x-ratelimit-remaining: 289
content-language: en
vary: Accept-Language, Origin
x-content-type-options: nosniff
x-frame-options: SAMEORIGIN
referrer-policy: strict-origin-when-cross-origin
permissions-policy: accelerometer=(), camera=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), payment=(), usb=()
cross-origin-opener-policy: same-origin
content-security-policy: default-src &#039;self&#039;; script-src &#039;self&#039; &#039;unsafe-inline&#039; &#039;unsafe-eval&#039;; worker-src &#039;self&#039; blob:; style-src &#039;self&#039; &#039;unsafe-inline&#039; https://fonts.googleapis.com; img-src &#039;self&#039; data: blob: https://tile.openstreetmap.org https://*.tile.openstreetmap.org https://i.ytimg.com; font-src &#039;self&#039; data: https://fonts.gstatic.com; connect-src &#039;self&#039; ws: wss:; frame-src &#039;self&#039; https://www.youtube-nocookie.com; object-src &#039;none&#039;; base-uri &#039;self&#039;; form-action &#039;self&#039;; frame-ancestors &#039;self&#039;
cross-origin-resource-policy: cross-origin
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Contenido no encontrado&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v2-platforms--platform_slug--contents--content_slug--related" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v2-platforms--platform_slug--contents--content_slug--related"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-platforms--platform_slug--contents--content_slug--related"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-platforms--platform_slug--contents--content_slug--related" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-platforms--platform_slug--contents--content_slug--related">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v2-platforms--platform_slug--contents--content_slug--related" data-method="GET"
      data-path="api/v2/platforms/{platform_slug}/contents/{content_slug}/related"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v2-platforms--platform_slug--contents--content_slug--related', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-platforms--platform_slug--contents--content_slug--related"
                    onclick="tryItOut('GETapi-v2-platforms--platform_slug--contents--content_slug--related');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-platforms--platform_slug--contents--content_slug--related"
                    onclick="cancelTryOut('GETapi-v2-platforms--platform_slug--contents--content_slug--related');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-platforms--platform_slug--contents--content_slug--related"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/platforms/{platform_slug}/contents/{content_slug}/related</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v2-platforms--platform_slug--contents--content_slug--related"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v2-platforms--platform_slug--contents--content_slug--related"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>platform_slug</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="platform_slug"                data-endpoint="GETapi-v2-platforms--platform_slug--contents--content_slug--related"
               value="4"
               data-component="url">
    <br>
<p>The slug of the platform. Example: <code>4</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>content_slug</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="content_slug"                data-endpoint="GETapi-v2-platforms--platform_slug--contents--content_slug--related"
               value="architecto"
               data-component="url">
    <br>
<p>The slug of the content. Example: <code>architecto</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-GETapi-v2-platforms--platform_slug--contents--content_slug--seo">GET api/v2/platforms/{platform_slug}/contents/{content_slug}/seo</h2>

<p>
</p>



<span id="example-requests-GETapi-v2-platforms--platform_slug--contents--content_slug--seo">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "https://api.raupulus.dev/api/v2/platforms/4/contents/architecto/seo" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/platforms/4/contents/architecto/seo"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-platforms--platform_slug--contents--content_slug--seo">
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
x-ratelimit-limit: 300
x-ratelimit-remaining: 288
content-language: en
vary: Accept-Language, Origin
x-content-type-options: nosniff
x-frame-options: SAMEORIGIN
referrer-policy: strict-origin-when-cross-origin
permissions-policy: accelerometer=(), camera=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), payment=(), usb=()
cross-origin-opener-policy: same-origin
content-security-policy: default-src &#039;self&#039;; script-src &#039;self&#039; &#039;unsafe-inline&#039; &#039;unsafe-eval&#039;; worker-src &#039;self&#039; blob:; style-src &#039;self&#039; &#039;unsafe-inline&#039; https://fonts.googleapis.com; img-src &#039;self&#039; data: blob: https://tile.openstreetmap.org https://*.tile.openstreetmap.org https://i.ytimg.com; font-src &#039;self&#039; data: https://fonts.gstatic.com; connect-src &#039;self&#039; ws: wss:; frame-src &#039;self&#039; https://www.youtube-nocookie.com; object-src &#039;none&#039;; base-uri &#039;self&#039;; form-action &#039;self&#039;; frame-ancestors &#039;self&#039;
cross-origin-resource-policy: cross-origin
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Contenido no encontrado&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v2-platforms--platform_slug--contents--content_slug--seo" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v2-platforms--platform_slug--contents--content_slug--seo"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-platforms--platform_slug--contents--content_slug--seo"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-platforms--platform_slug--contents--content_slug--seo" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-platforms--platform_slug--contents--content_slug--seo">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v2-platforms--platform_slug--contents--content_slug--seo" data-method="GET"
      data-path="api/v2/platforms/{platform_slug}/contents/{content_slug}/seo"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v2-platforms--platform_slug--contents--content_slug--seo', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-platforms--platform_slug--contents--content_slug--seo"
                    onclick="tryItOut('GETapi-v2-platforms--platform_slug--contents--content_slug--seo');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-platforms--platform_slug--contents--content_slug--seo"
                    onclick="cancelTryOut('GETapi-v2-platforms--platform_slug--contents--content_slug--seo');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-platforms--platform_slug--contents--content_slug--seo"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/platforms/{platform_slug}/contents/{content_slug}/seo</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v2-platforms--platform_slug--contents--content_slug--seo"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v2-platforms--platform_slug--contents--content_slug--seo"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>platform_slug</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="platform_slug"                data-endpoint="GETapi-v2-platforms--platform_slug--contents--content_slug--seo"
               value="4"
               data-component="url">
    <br>
<p>The slug of the platform. Example: <code>4</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>content_slug</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="content_slug"                data-endpoint="GETapi-v2-platforms--platform_slug--contents--content_slug--seo"
               value="architecto"
               data-component="url">
    <br>
<p>The slug of the content. Example: <code>architecto</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-GETapi-v2-platforms--platform_slug--contents--content_slug--galleries">GET api/v2/platforms/{platform_slug}/contents/{content_slug}/galleries</h2>

<p>
</p>



<span id="example-requests-GETapi-v2-platforms--platform_slug--contents--content_slug--galleries">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "https://api.raupulus.dev/api/v2/platforms/4/contents/architecto/galleries" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/platforms/4/contents/architecto/galleries"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-platforms--platform_slug--contents--content_slug--galleries">
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
x-ratelimit-limit: 300
x-ratelimit-remaining: 287
content-language: en
vary: Accept-Language, Origin
x-content-type-options: nosniff
x-frame-options: SAMEORIGIN
referrer-policy: strict-origin-when-cross-origin
permissions-policy: accelerometer=(), camera=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), payment=(), usb=()
cross-origin-opener-policy: same-origin
content-security-policy: default-src &#039;self&#039;; script-src &#039;self&#039; &#039;unsafe-inline&#039; &#039;unsafe-eval&#039;; worker-src &#039;self&#039; blob:; style-src &#039;self&#039; &#039;unsafe-inline&#039; https://fonts.googleapis.com; img-src &#039;self&#039; data: blob: https://tile.openstreetmap.org https://*.tile.openstreetmap.org https://i.ytimg.com; font-src &#039;self&#039; data: https://fonts.gstatic.com; connect-src &#039;self&#039; ws: wss:; frame-src &#039;self&#039; https://www.youtube-nocookie.com; object-src &#039;none&#039;; base-uri &#039;self&#039;; form-action &#039;self&#039;; frame-ancestors &#039;self&#039;
cross-origin-resource-policy: cross-origin
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Contenido no encontrado&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v2-platforms--platform_slug--contents--content_slug--galleries" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v2-platforms--platform_slug--contents--content_slug--galleries"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-platforms--platform_slug--contents--content_slug--galleries"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-platforms--platform_slug--contents--content_slug--galleries" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-platforms--platform_slug--contents--content_slug--galleries">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v2-platforms--platform_slug--contents--content_slug--galleries" data-method="GET"
      data-path="api/v2/platforms/{platform_slug}/contents/{content_slug}/galleries"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v2-platforms--platform_slug--contents--content_slug--galleries', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-platforms--platform_slug--contents--content_slug--galleries"
                    onclick="tryItOut('GETapi-v2-platforms--platform_slug--contents--content_slug--galleries');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-platforms--platform_slug--contents--content_slug--galleries"
                    onclick="cancelTryOut('GETapi-v2-platforms--platform_slug--contents--content_slug--galleries');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-platforms--platform_slug--contents--content_slug--galleries"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/platforms/{platform_slug}/contents/{content_slug}/galleries</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v2-platforms--platform_slug--contents--content_slug--galleries"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v2-platforms--platform_slug--contents--content_slug--galleries"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>platform_slug</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="platform_slug"                data-endpoint="GETapi-v2-platforms--platform_slug--contents--content_slug--galleries"
               value="4"
               data-component="url">
    <br>
<p>The slug of the platform. Example: <code>4</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>content_slug</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="content_slug"                data-endpoint="GETapi-v2-platforms--platform_slug--contents--content_slug--galleries"
               value="architecto"
               data-component="url">
    <br>
<p>The slug of the content. Example: <code>architecto</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-GETapi-v2-platforms--platform_slug--contents--content_slug--files">GET api/v2/platforms/{platform_slug}/contents/{content_slug}/files</h2>

<p>
</p>



<span id="example-requests-GETapi-v2-platforms--platform_slug--contents--content_slug--files">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "https://api.raupulus.dev/api/v2/platforms/4/contents/architecto/files" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/platforms/4/contents/architecto/files"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-platforms--platform_slug--contents--content_slug--files">
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
x-ratelimit-limit: 300
x-ratelimit-remaining: 286
content-language: en
vary: Accept-Language, Origin
x-content-type-options: nosniff
x-frame-options: SAMEORIGIN
referrer-policy: strict-origin-when-cross-origin
permissions-policy: accelerometer=(), camera=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), payment=(), usb=()
cross-origin-opener-policy: same-origin
content-security-policy: default-src &#039;self&#039;; script-src &#039;self&#039; &#039;unsafe-inline&#039; &#039;unsafe-eval&#039;; worker-src &#039;self&#039; blob:; style-src &#039;self&#039; &#039;unsafe-inline&#039; https://fonts.googleapis.com; img-src &#039;self&#039; data: blob: https://tile.openstreetmap.org https://*.tile.openstreetmap.org https://i.ytimg.com; font-src &#039;self&#039; data: https://fonts.gstatic.com; connect-src &#039;self&#039; ws: wss:; frame-src &#039;self&#039; https://www.youtube-nocookie.com; object-src &#039;none&#039;; base-uri &#039;self&#039;; form-action &#039;self&#039;; frame-ancestors &#039;self&#039;
cross-origin-resource-policy: cross-origin
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Contenido no encontrado&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v2-platforms--platform_slug--contents--content_slug--files" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v2-platforms--platform_slug--contents--content_slug--files"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-platforms--platform_slug--contents--content_slug--files"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-platforms--platform_slug--contents--content_slug--files" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-platforms--platform_slug--contents--content_slug--files">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v2-platforms--platform_slug--contents--content_slug--files" data-method="GET"
      data-path="api/v2/platforms/{platform_slug}/contents/{content_slug}/files"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v2-platforms--platform_slug--contents--content_slug--files', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-platforms--platform_slug--contents--content_slug--files"
                    onclick="tryItOut('GETapi-v2-platforms--platform_slug--contents--content_slug--files');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-platforms--platform_slug--contents--content_slug--files"
                    onclick="cancelTryOut('GETapi-v2-platforms--platform_slug--contents--content_slug--files');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-platforms--platform_slug--contents--content_slug--files"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/platforms/{platform_slug}/contents/{content_slug}/files</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v2-platforms--platform_slug--contents--content_slug--files"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v2-platforms--platform_slug--contents--content_slug--files"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>platform_slug</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="platform_slug"                data-endpoint="GETapi-v2-platforms--platform_slug--contents--content_slug--files"
               value="4"
               data-component="url">
    <br>
<p>The slug of the platform. Example: <code>4</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>content_slug</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="content_slug"                data-endpoint="GETapi-v2-platforms--platform_slug--contents--content_slug--files"
               value="architecto"
               data-component="url">
    <br>
<p>The slug of the content. Example: <code>architecto</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-GETapi-v2-airflight-aircrafts">Aviones detectados.</h2>

<p>
</p>

<p>Absorbe lo que era <code>GET /airflight/history</code>: el historial no es otro
recurso, es la misma colección sin la ventana de actividad reciente.</p>
<p>(sin parámetros)      los vistos en los últimos 10 minutos — el mapa en vivo
?minutes=60           ventana de actividad a medida
?from=&amp;to=            historial por fechas, paginado</p>

<span id="example-requests-GETapi-v2-airflight-aircrafts">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "https://api.raupulus.dev/api/v2/airflight/aircrafts" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/airflight/aircrafts"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-airflight-aircrafts">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
content-language: en
vary: Accept-Language, Origin
x-content-type-options: nosniff
x-frame-options: SAMEORIGIN
referrer-policy: strict-origin-when-cross-origin
permissions-policy: accelerometer=(), camera=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), payment=(), usb=()
cross-origin-opener-policy: same-origin
content-security-policy: default-src &#039;self&#039;; script-src &#039;self&#039; &#039;unsafe-inline&#039; &#039;unsafe-eval&#039;; worker-src &#039;self&#039; blob:; style-src &#039;self&#039; &#039;unsafe-inline&#039; https://fonts.googleapis.com; img-src &#039;self&#039; data: blob: https://tile.openstreetmap.org https://*.tile.openstreetmap.org https://i.ytimg.com; font-src &#039;self&#039; data: https://fonts.gstatic.com; connect-src &#039;self&#039; ws: wss:; frame-src &#039;self&#039; https://www.youtube-nocookie.com; object-src &#039;none&#039;; base-uri &#039;self&#039;; form-action &#039;self&#039;; frame-ancestors &#039;self&#039;
cross-origin-resource-policy: cross-origin
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Unauthenticated&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v2-airflight-aircrafts" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v2-airflight-aircrafts"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-airflight-aircrafts"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-airflight-aircrafts" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-airflight-aircrafts">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v2-airflight-aircrafts" data-method="GET"
      data-path="api/v2/airflight/aircrafts"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v2-airflight-aircrafts', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-airflight-aircrafts"
                    onclick="tryItOut('GETapi-v2-airflight-aircrafts');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-airflight-aircrafts"
                    onclick="cancelTryOut('GETapi-v2-airflight-aircrafts');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-airflight-aircrafts"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/airflight/aircrafts</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v2-airflight-aircrafts"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v2-airflight-aircrafts"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-GETapi-v2-airflight-receiver">Información del receptor (posición, refresco, historial).</h2>

<p>
</p>



<span id="example-requests-GETapi-v2-airflight-receiver">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "https://api.raupulus.dev/api/v2/airflight/receiver" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/airflight/receiver"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-airflight-receiver">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
content-language: en
vary: Accept-Language, Origin
x-content-type-options: nosniff
x-frame-options: SAMEORIGIN
referrer-policy: strict-origin-when-cross-origin
permissions-policy: accelerometer=(), camera=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), payment=(), usb=()
cross-origin-opener-policy: same-origin
content-security-policy: default-src &#039;self&#039;; script-src &#039;self&#039; &#039;unsafe-inline&#039; &#039;unsafe-eval&#039;; worker-src &#039;self&#039; blob:; style-src &#039;self&#039; &#039;unsafe-inline&#039; https://fonts.googleapis.com; img-src &#039;self&#039; data: blob: https://tile.openstreetmap.org https://*.tile.openstreetmap.org https://i.ytimg.com; font-src &#039;self&#039; data: https://fonts.gstatic.com; connect-src &#039;self&#039; ws: wss:; frame-src &#039;self&#039; https://www.youtube-nocookie.com; object-src &#039;none&#039;; base-uri &#039;self&#039;; form-action &#039;self&#039;; frame-ancestors &#039;self&#039;
cross-origin-resource-policy: cross-origin
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Unauthenticated&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v2-airflight-receiver" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v2-airflight-receiver"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-airflight-receiver"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-airflight-receiver" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-airflight-receiver">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v2-airflight-receiver" data-method="GET"
      data-path="api/v2/airflight/receiver"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v2-airflight-receiver', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-airflight-receiver"
                    onclick="tryItOut('GETapi-v2-airflight-receiver');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-airflight-receiver"
                    onclick="cancelTryOut('GETapi-v2-airflight-receiver');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-airflight-receiver"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/airflight/receiver</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v2-airflight-receiver"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v2-airflight-receiver"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-POSTapi-v2-airflight-aircrafts">Registra un avión detectado.</h2>

<p>
</p>



<span id="example-requests-POSTapi-v2-airflight-aircrafts">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "https://api.raupulus.dev/api/v2/airflight/aircrafts" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"hardware_device_id\": 16,
    \"icao\": \"ngzmiy\",
    \"registration\": \"vdljnikhwaykcmyu\",
    \"aircraft_type\": \"wpwlvq\",
    \"category\": \"wrsitc\",
    \"wtc\": \"p\",
    \"aircraft_desc\": \"s\",
    \"flight\": \"cqldzsnrwtujwvlx\",
    \"squawk\": \"jklqpp\",
    \"lat\": -90,
    \"lon\": -180,
    \"altitude\": 4,
    \"speed\": 25,
    \"track\": 0,
    \"vert_rate\": -99,
    \"seen\": 4326.41688,
    \"seen_pos\": 4326.41688,
    \"messages\": 77,
    \"rssi\": -100,
    \"nic\": 0,
    \"rc\": 60,
    \"emergency\": \"dljnikhwaykcmyuw\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/airflight/aircrafts"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "hardware_device_id": 16,
    "icao": "ngzmiy",
    "registration": "vdljnikhwaykcmyu",
    "aircraft_type": "wpwlvq",
    "category": "wrsitc",
    "wtc": "p",
    "aircraft_desc": "s",
    "flight": "cqldzsnrwtujwvlx",
    "squawk": "jklqpp",
    "lat": -90,
    "lon": -180,
    "altitude": 4,
    "speed": 25,
    "track": 0,
    "vert_rate": -99,
    "seen": 4326.41688,
    "seen_pos": 4326.41688,
    "messages": 77,
    "rssi": -100,
    "nic": 0,
    "rc": 60,
    "emergency": "dljnikhwaykcmyuw"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v2-airflight-aircrafts">
</span>
<span id="execution-results-POSTapi-v2-airflight-aircrafts" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v2-airflight-aircrafts"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v2-airflight-aircrafts"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v2-airflight-aircrafts" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v2-airflight-aircrafts">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v2-airflight-aircrafts" data-method="POST"
      data-path="api/v2/airflight/aircrafts"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v2-airflight-aircrafts', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v2-airflight-aircrafts"
                    onclick="tryItOut('POSTapi-v2-airflight-aircrafts');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v2-airflight-aircrafts"
                    onclick="cancelTryOut('POSTapi-v2-airflight-aircrafts');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v2-airflight-aircrafts"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v2/airflight/aircrafts</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v2-airflight-aircrafts"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v2-airflight-aircrafts"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>hardware_device_info</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="hardware_device_info"                data-endpoint="POSTapi-v2-airflight-aircrafts"
               value=""
               data-component="body">
    <br>

        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>hardware_device_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="hardware_device_id"                data-endpoint="POSTapi-v2-airflight-aircrafts"
               value="16"
               data-component="body">
    <br>
<p>Must match an existing stored value. Example: <code>16</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>icao</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="icao"                data-endpoint="POSTapi-v2-airflight-aircrafts"
               value="ngzmiy"
               data-component="body">
    <br>
<p>Must not be greater than 10 characters. Example: <code>ngzmiy</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>registration</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="registration"                data-endpoint="POSTapi-v2-airflight-aircrafts"
               value="vdljnikhwaykcmyu"
               data-component="body">
    <br>
<p>Must not be greater than 20 characters. Example: <code>vdljnikhwaykcmyu</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>aircraft_type</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="aircraft_type"                data-endpoint="POSTapi-v2-airflight-aircrafts"
               value="wpwlvq"
               data-component="body">
    <br>
<p>Must not be greater than 10 characters. Example: <code>wpwlvq</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>category</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="category"                data-endpoint="POSTapi-v2-airflight-aircrafts"
               value="wrsitc"
               data-component="body">
    <br>
<p>Must not be greater than 10 characters. Example: <code>wrsitc</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>wtc</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="wtc"                data-endpoint="POSTapi-v2-airflight-aircrafts"
               value="p"
               data-component="body">
    <br>
<p>Must not be greater than 1 character. Example: <code>p</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>aircraft_desc</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="aircraft_desc"                data-endpoint="POSTapi-v2-airflight-aircrafts"
               value="s"
               data-component="body">
    <br>
<p>Must not be greater than 5 characters. Example: <code>s</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>flight</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="flight"                data-endpoint="POSTapi-v2-airflight-aircrafts"
               value="cqldzsnrwtujwvlx"
               data-component="body">
    <br>
<p>Must not be greater than 20 characters. Example: <code>cqldzsnrwtujwvlx</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>squawk</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="squawk"                data-endpoint="POSTapi-v2-airflight-aircrafts"
               value="jklqpp"
               data-component="body">
    <br>
<p>Must not be greater than 10 characters. Example: <code>jklqpp</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>lat</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="lat"                data-endpoint="POSTapi-v2-airflight-aircrafts"
               value="-90"
               data-component="body">
    <br>
<p>Must be between -90 and 90. Example: <code>-90</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>lon</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="lon"                data-endpoint="POSTapi-v2-airflight-aircrafts"
               value="-180"
               data-component="body">
    <br>
<p>Must be between -180 and 180. Example: <code>-180</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>altitude</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="altitude"                data-endpoint="POSTapi-v2-airflight-aircrafts"
               value="4"
               data-component="body">
    <br>
<p>Must be at least 0. Must not be greater than 60000. Example: <code>4</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>speed</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="speed"                data-endpoint="POSTapi-v2-airflight-aircrafts"
               value="25"
               data-component="body">
    <br>
<p>Must be at least 0. Must not be greater than 1000. Example: <code>25</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>track</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="track"                data-endpoint="POSTapi-v2-airflight-aircrafts"
               value="0"
               data-component="body">
    <br>
<p>Must be between 0 and 360. Example: <code>0</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>vert_rate</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="vert_rate"                data-endpoint="POSTapi-v2-airflight-aircrafts"
               value="-99"
               data-component="body">
    <br>
<p>Must be between -100 and 100. Example: <code>-99</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>seen</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="seen"                data-endpoint="POSTapi-v2-airflight-aircrafts"
               value="4326.41688"
               data-component="body">
    <br>
<p>Example: <code>4326.41688</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>seen_pos</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="seen_pos"                data-endpoint="POSTapi-v2-airflight-aircrafts"
               value="4326.41688"
               data-component="body">
    <br>
<p>Example: <code>4326.41688</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>messages</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="messages"                data-endpoint="POSTapi-v2-airflight-aircrafts"
               value="77"
               data-component="body">
    <br>
<p>Must be at least 0. Example: <code>77</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>rssi</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="rssi"                data-endpoint="POSTapi-v2-airflight-aircrafts"
               value="-100"
               data-component="body">
    <br>
<p>Must be between -100 and 0. Example: <code>-100</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>nic</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="nic"                data-endpoint="POSTapi-v2-airflight-aircrafts"
               value="0"
               data-component="body">
    <br>
<p>Must be between 0 and 11. Example: <code>0</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>rc</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="rc"                data-endpoint="POSTapi-v2-airflight-aircrafts"
               value="60"
               data-component="body">
    <br>
<p>Must be at least 0. Example: <code>60</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>emergency</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="emergency"                data-endpoint="POSTapi-v2-airflight-aircrafts"
               value="dljnikhwaykcmyuw"
               data-component="body">
    <br>
<p>Must not be greater than 20 characters. Example: <code>dljnikhwaykcmyuw</code></p>
        </div>
        </form>

                    <h2 id="endpoints-POSTapi-v2-airflight-aircrafts-batch">Registra un lote de aviones detectados.</h2>

<p>
</p>



<span id="example-requests-POSTapi-v2-airflight-aircrafts-batch">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "https://api.raupulus.dev/api/v2/airflight/aircrafts/batch" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"hardware_device_id\": 16,
    \"data\": [
        {
            \"icao\": \"bngzmi\",
            \"registration\": \"yvdljnikhwaykcmy\",
            \"aircraft_type\": \"uwpwlv\",
            \"category\": \"qwrsit\",
            \"wtc\": \"c\",
            \"aircraft_desc\": \"p\",
            \"flight\": \"scqldzsnrwtujwvl\",
            \"squawk\": \"xjklqp\",
            \"lat\": -89,
            \"lon\": -180,
            \"altitude\": 7,
            \"speed\": 4,
            \"track\": 0,
            \"vert_rate\": -100,
            \"seen\": 4326.41688,
            \"seen_pos\": 4326.41688,
            \"messages\": 77,
            \"rssi\": -100,
            \"nic\": 0,
            \"rc\": 60,
            \"emergency\": \"dljnikhwaykcmyuw\"
        }
    ]
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/airflight/aircrafts/batch"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "hardware_device_id": 16,
    "data": [
        {
            "icao": "bngzmi",
            "registration": "yvdljnikhwaykcmy",
            "aircraft_type": "uwpwlv",
            "category": "qwrsit",
            "wtc": "c",
            "aircraft_desc": "p",
            "flight": "scqldzsnrwtujwvl",
            "squawk": "xjklqp",
            "lat": -89,
            "lon": -180,
            "altitude": 7,
            "speed": 4,
            "track": 0,
            "vert_rate": -100,
            "seen": 4326.41688,
            "seen_pos": 4326.41688,
            "messages": 77,
            "rssi": -100,
            "nic": 0,
            "rc": 60,
            "emergency": "dljnikhwaykcmyuw"
        }
    ]
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v2-airflight-aircrafts-batch">
</span>
<span id="execution-results-POSTapi-v2-airflight-aircrafts-batch" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v2-airflight-aircrafts-batch"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v2-airflight-aircrafts-batch"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v2-airflight-aircrafts-batch" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v2-airflight-aircrafts-batch">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v2-airflight-aircrafts-batch" data-method="POST"
      data-path="api/v2/airflight/aircrafts/batch"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v2-airflight-aircrafts-batch', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v2-airflight-aircrafts-batch"
                    onclick="tryItOut('POSTapi-v2-airflight-aircrafts-batch');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v2-airflight-aircrafts-batch"
                    onclick="cancelTryOut('POSTapi-v2-airflight-aircrafts-batch');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v2-airflight-aircrafts-batch"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v2/airflight/aircrafts/batch</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v2-airflight-aircrafts-batch"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v2-airflight-aircrafts-batch"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>hardware_device_info</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="hardware_device_info"                data-endpoint="POSTapi-v2-airflight-aircrafts-batch"
               value=""
               data-component="body">
    <br>

        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>hardware_device_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="hardware_device_id"                data-endpoint="POSTapi-v2-airflight-aircrafts-batch"
               value="16"
               data-component="body">
    <br>
<p>Must match an existing stored value. Example: <code>16</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
        <details>
            <summary style="padding-bottom: 10px;">
                <b style="line-height: 2;"><code>data</code></b>&nbsp;&nbsp;
<small>object[]</small>&nbsp;
 &nbsp;
 &nbsp;
<br>
<p>Must have at least 1 items. Must not have more than 500 items.</p>
            </summary>
                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>icao</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="data.0.icao"                data-endpoint="POSTapi-v2-airflight-aircrafts-batch"
               value="bngzmi"
               data-component="body">
    <br>
<p>Must not be greater than 10 characters. Example: <code>bngzmi</code></p>
                    </div>
                                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>registration</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="data.0.registration"                data-endpoint="POSTapi-v2-airflight-aircrafts-batch"
               value="yvdljnikhwaykcmy"
               data-component="body">
    <br>
<p>Must not be greater than 20 characters. Example: <code>yvdljnikhwaykcmy</code></p>
                    </div>
                                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>aircraft_type</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="data.0.aircraft_type"                data-endpoint="POSTapi-v2-airflight-aircrafts-batch"
               value="uwpwlv"
               data-component="body">
    <br>
<p>Must not be greater than 10 characters. Example: <code>uwpwlv</code></p>
                    </div>
                                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>category</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="data.0.category"                data-endpoint="POSTapi-v2-airflight-aircrafts-batch"
               value="qwrsit"
               data-component="body">
    <br>
<p>Must not be greater than 10 characters. Example: <code>qwrsit</code></p>
                    </div>
                                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>wtc</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="data.0.wtc"                data-endpoint="POSTapi-v2-airflight-aircrafts-batch"
               value="c"
               data-component="body">
    <br>
<p>Must not be greater than 1 character. Example: <code>c</code></p>
                    </div>
                                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>aircraft_desc</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="data.0.aircraft_desc"                data-endpoint="POSTapi-v2-airflight-aircrafts-batch"
               value="p"
               data-component="body">
    <br>
<p>Must not be greater than 5 characters. Example: <code>p</code></p>
                    </div>
                                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>flight</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="data.0.flight"                data-endpoint="POSTapi-v2-airflight-aircrafts-batch"
               value="scqldzsnrwtujwvl"
               data-component="body">
    <br>
<p>Must not be greater than 20 characters. Example: <code>scqldzsnrwtujwvl</code></p>
                    </div>
                                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>squawk</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="data.0.squawk"                data-endpoint="POSTapi-v2-airflight-aircrafts-batch"
               value="xjklqp"
               data-component="body">
    <br>
<p>Must not be greater than 10 characters. Example: <code>xjklqp</code></p>
                    </div>
                                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>lat</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="data.0.lat"                data-endpoint="POSTapi-v2-airflight-aircrafts-batch"
               value="-89"
               data-component="body">
    <br>
<p>Must be between -90 and 90. Example: <code>-89</code></p>
                    </div>
                                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>lon</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="data.0.lon"                data-endpoint="POSTapi-v2-airflight-aircrafts-batch"
               value="-180"
               data-component="body">
    <br>
<p>Must be between -180 and 180. Example: <code>-180</code></p>
                    </div>
                                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>altitude</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="data.0.altitude"                data-endpoint="POSTapi-v2-airflight-aircrafts-batch"
               value="7"
               data-component="body">
    <br>
<p>Must be at least 0. Must not be greater than 60000. Example: <code>7</code></p>
                    </div>
                                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>speed</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="data.0.speed"                data-endpoint="POSTapi-v2-airflight-aircrafts-batch"
               value="4"
               data-component="body">
    <br>
<p>Must be at least 0. Must not be greater than 1000. Example: <code>4</code></p>
                    </div>
                                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>track</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="data.0.track"                data-endpoint="POSTapi-v2-airflight-aircrafts-batch"
               value="0"
               data-component="body">
    <br>
<p>Must be between 0 and 360. Example: <code>0</code></p>
                    </div>
                                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>vert_rate</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="data.0.vert_rate"                data-endpoint="POSTapi-v2-airflight-aircrafts-batch"
               value="-100"
               data-component="body">
    <br>
<p>Must be between -100 and 100. Example: <code>-100</code></p>
                    </div>
                                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>seen</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="data.0.seen"                data-endpoint="POSTapi-v2-airflight-aircrafts-batch"
               value="4326.41688"
               data-component="body">
    <br>
<p>Example: <code>4326.41688</code></p>
                    </div>
                                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>seen_pos</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="data.0.seen_pos"                data-endpoint="POSTapi-v2-airflight-aircrafts-batch"
               value="4326.41688"
               data-component="body">
    <br>
<p>Example: <code>4326.41688</code></p>
                    </div>
                                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>messages</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="data.0.messages"                data-endpoint="POSTapi-v2-airflight-aircrafts-batch"
               value="77"
               data-component="body">
    <br>
<p>Must be at least 0. Example: <code>77</code></p>
                    </div>
                                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>rssi</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="data.0.rssi"                data-endpoint="POSTapi-v2-airflight-aircrafts-batch"
               value="-100"
               data-component="body">
    <br>
<p>Must be between -100 and 0. Example: <code>-100</code></p>
                    </div>
                                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>nic</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="data.0.nic"                data-endpoint="POSTapi-v2-airflight-aircrafts-batch"
               value="0"
               data-component="body">
    <br>
<p>Must be between 0 and 11. Example: <code>0</code></p>
                    </div>
                                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>rc</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="data.0.rc"                data-endpoint="POSTapi-v2-airflight-aircrafts-batch"
               value="60"
               data-component="body">
    <br>
<p>Must be at least 0. Example: <code>60</code></p>
                    </div>
                                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>emergency</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="data.0.emergency"                data-endpoint="POSTapi-v2-airflight-aircrafts-batch"
               value="dljnikhwaykcmyuw"
               data-component="body">
    <br>
<p>Must not be greater than 20 characters. Example: <code>dljnikhwaykcmyuw</code></p>
                    </div>
                                    </details>
        </div>
        </form>

                    <h2 id="endpoints-GETapi-v2-energy-readings">Consulta paginada de lecturas de energía unificadas.</h2>

<p>
</p>

<p>Requiere ability <code>energy:read</code>. Filtra por dispositivo, elemento o rango temporal.</p>

<span id="example-requests-GETapi-v2-energy-readings">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "https://api.raupulus.dev/api/v2/energy/readings" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/energy/readings"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-energy-readings">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
content-language: en
vary: Accept-Language, Origin
x-content-type-options: nosniff
x-frame-options: SAMEORIGIN
referrer-policy: strict-origin-when-cross-origin
permissions-policy: accelerometer=(), camera=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), payment=(), usb=()
cross-origin-opener-policy: same-origin
content-security-policy: default-src &#039;self&#039;; script-src &#039;self&#039; &#039;unsafe-inline&#039; &#039;unsafe-eval&#039;; worker-src &#039;self&#039; blob:; style-src &#039;self&#039; &#039;unsafe-inline&#039; https://fonts.googleapis.com; img-src &#039;self&#039; data: blob: https://tile.openstreetmap.org https://*.tile.openstreetmap.org https://i.ytimg.com; font-src &#039;self&#039; data: https://fonts.gstatic.com; connect-src &#039;self&#039; ws: wss:; frame-src &#039;self&#039; https://www.youtube-nocookie.com; object-src &#039;none&#039;; base-uri &#039;self&#039;; form-action &#039;self&#039;; frame-ancestors &#039;self&#039;
cross-origin-resource-policy: cross-origin
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Unauthenticated&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v2-energy-readings" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v2-energy-readings"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-energy-readings"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-energy-readings" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-energy-readings">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v2-energy-readings" data-method="GET"
      data-path="api/v2/energy/readings"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v2-energy-readings', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-energy-readings"
                    onclick="tryItOut('GETapi-v2-energy-readings');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-energy-readings"
                    onclick="cancelTryOut('GETapi-v2-energy-readings');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-energy-readings"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/energy/readings</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v2-energy-readings"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v2-energy-readings"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-POSTapi-v2-energy-readings">Ingesta universal de telemetría de energía.</h2>

<p>
</p>

<p>Requiere ability <code>energy:write</code>. Procesa subsistemas de generador, batería y consumos.</p>

<span id="example-requests-POSTapi-v2-energy-readings">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "https://api.raupulus.dev/api/v2/energy/readings" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"hardware_device_id\": 16,
    \"duration\": 22,
    \"read_at\": \"2023-01-18\",
    \"energy\": []
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/energy/readings"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "hardware_device_id": 16,
    "duration": 22,
    "read_at": "2023-01-18",
    "energy": []
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v2-energy-readings">
</span>
<span id="execution-results-POSTapi-v2-energy-readings" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v2-energy-readings"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v2-energy-readings"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v2-energy-readings" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v2-energy-readings">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v2-energy-readings" data-method="POST"
      data-path="api/v2/energy/readings"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v2-energy-readings', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v2-energy-readings"
                    onclick="tryItOut('POSTapi-v2-energy-readings');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v2-energy-readings"
                    onclick="cancelTryOut('POSTapi-v2-energy-readings');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v2-energy-readings"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v2/energy/readings</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v2-energy-readings"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v2-energy-readings"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>hardware_device_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="hardware_device_id"                data-endpoint="POSTapi-v2-energy-readings"
               value="16"
               data-component="body">
    <br>
<p>Must match an existing stored value. Example: <code>16</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>device</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="device"                data-endpoint="POSTapi-v2-energy-readings"
               value=""
               data-component="body">
    <br>

        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>hardware_device_info</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="hardware_device_info"                data-endpoint="POSTapi-v2-energy-readings"
               value=""
               data-component="body">
    <br>

        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>duration</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="duration"                data-endpoint="POSTapi-v2-energy-readings"
               value="22"
               data-component="body">
    <br>
<p>Must be at least 1. Example: <code>22</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>read_at</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="read_at"                data-endpoint="POSTapi-v2-energy-readings"
               value="2023-01-18"
               data-component="body">
    <br>
<p>Must be a valid date. Must be a date after or equal to <code>2000-01-01</code>. Must be a date before or equal to <code>2026-12-24 15:20:40</code>. Example: <code>2023-01-18</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>energy</code></b>&nbsp;&nbsp;
<small>object</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="energy"                data-endpoint="POSTapi-v2-energy-readings"
               value=""
               data-component="body">
    <br>

        </div>
        </form>

                    <h2 id="endpoints-GETapi-v2-hardware-devices">Dispositivos del usuario autenticado.</h2>

<p>
</p>

<p>?type=laptop,raspberry</p>

<span id="example-requests-GETapi-v2-hardware-devices">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "https://api.raupulus.dev/api/v2/hardware/devices" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/hardware/devices"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-hardware-devices">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
content-language: en
vary: Accept-Language, Origin
x-content-type-options: nosniff
x-frame-options: SAMEORIGIN
referrer-policy: strict-origin-when-cross-origin
permissions-policy: accelerometer=(), camera=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), payment=(), usb=()
cross-origin-opener-policy: same-origin
content-security-policy: default-src &#039;self&#039;; script-src &#039;self&#039; &#039;unsafe-inline&#039; &#039;unsafe-eval&#039;; worker-src &#039;self&#039; blob:; style-src &#039;self&#039; &#039;unsafe-inline&#039; https://fonts.googleapis.com; img-src &#039;self&#039; data: blob: https://tile.openstreetmap.org https://*.tile.openstreetmap.org https://i.ytimg.com; font-src &#039;self&#039; data: https://fonts.gstatic.com; connect-src &#039;self&#039; ws: wss:; frame-src &#039;self&#039; https://www.youtube-nocookie.com; object-src &#039;none&#039;; base-uri &#039;self&#039;; form-action &#039;self&#039;; frame-ancestors &#039;self&#039;
cross-origin-resource-policy: cross-origin
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Unauthenticated&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v2-hardware-devices" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v2-hardware-devices"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-hardware-devices"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-hardware-devices" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-hardware-devices">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v2-hardware-devices" data-method="GET"
      data-path="api/v2/hardware/devices"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v2-hardware-devices', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-hardware-devices"
                    onclick="tryItOut('GETapi-v2-hardware-devices');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-hardware-devices"
                    onclick="cancelTryOut('GETapi-v2-hardware-devices');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-hardware-devices"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/hardware/devices</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v2-hardware-devices"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v2-hardware-devices"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-GETapi-v2-hardware-devices--id-">Un dispositivo del usuario autenticado.</h2>

<p>
</p>



<span id="example-requests-GETapi-v2-hardware-devices--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "https://api.raupulus.dev/api/v2/hardware/devices/architecto" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"include\": [
        \"status\"
    ]
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/hardware/devices/architecto"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "include": [
        "status"
    ]
};

fetch(url, {
    method: "GET",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-hardware-devices--id-">
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
x-ratelimit-limit: 30
x-ratelimit-remaining: 29
content-language: en
vary: Accept-Language, Origin
x-content-type-options: nosniff
x-frame-options: SAMEORIGIN
referrer-policy: strict-origin-when-cross-origin
permissions-policy: accelerometer=(), camera=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), payment=(), usb=()
cross-origin-opener-policy: same-origin
content-security-policy: default-src &#039;self&#039;; script-src &#039;self&#039; &#039;unsafe-inline&#039; &#039;unsafe-eval&#039;; worker-src &#039;self&#039; blob:; style-src &#039;self&#039; &#039;unsafe-inline&#039; https://fonts.googleapis.com; img-src &#039;self&#039; data: blob: https://tile.openstreetmap.org https://*.tile.openstreetmap.org https://i.ytimg.com; font-src &#039;self&#039; data: https://fonts.gstatic.com; connect-src &#039;self&#039; ws: wss:; frame-src &#039;self&#039; https://www.youtube-nocookie.com; object-src &#039;none&#039;; base-uri &#039;self&#039;; form-action &#039;self&#039;; frame-ancestors &#039;self&#039;
cross-origin-resource-policy: cross-origin
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;API V2 - Endpoint not found&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v2-hardware-devices--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v2-hardware-devices--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-hardware-devices--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-hardware-devices--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-hardware-devices--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v2-hardware-devices--id-" data-method="GET"
      data-path="api/v2/hardware/devices/{id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v2-hardware-devices--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-hardware-devices--id-"
                    onclick="tryItOut('GETapi-v2-hardware-devices--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-hardware-devices--id-"
                    onclick="cancelTryOut('GETapi-v2-hardware-devices--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-hardware-devices--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/hardware/devices/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v2-hardware-devices--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v2-hardware-devices--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="GETapi-v2-hardware-devices--id-"
               value="architecto"
               data-component="url">
    <br>
<p>The ID of the device. Example: <code>architecto</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>include</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="include[0]"                data-endpoint="GETapi-v2-hardware-devices--id-"
               data-component="body">
        <input type="text" style="display: none"
               name="include[1]"                data-endpoint="GETapi-v2-hardware-devices--id-"
               data-component="body">
    <br>

Must be one of:
<ul style="list-style-type: square;"><li><code>status</code></li></ul>
        </div>
        </form>

                    <h2 id="endpoints-PUTapi-v2-hardware-devices--device_id--status">Sustituye el último estado conocido del dispositivo.</h2>

<p>
</p>

<p>PUT y no POST: no se está creando un recurso nuevo cada vez, se está
sobrescribiendo el mismo. Repetir la petición deja el sistema igual.</p>

<span id="example-requests-PUTapi-v2-hardware-devices--device_id--status">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "https://api.raupulus.dev/api/v2/hardware/devices/architecto/status" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"hardware_device_id\": 16,
    \"temp\": -99,
    \"voltage\": 0,
    \"battery_level\": 1,
    \"battery_voltage\": 0,
    \"software_version\": \"i\",
    \"cpu\": 0,
    \"disk\": 1,
    \"ram\": 1,
    \"uptime\": 37,
    \"ip_local\": \"1.102.226.211\",
    \"ip_public\": \"1.102.226.211\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/hardware/devices/architecto/status"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "hardware_device_id": 16,
    "temp": -99,
    "voltage": 0,
    "battery_level": 1,
    "battery_voltage": 0,
    "software_version": "i",
    "cpu": 0,
    "disk": 1,
    "ram": 1,
    "uptime": 37,
    "ip_local": "1.102.226.211",
    "ip_public": "1.102.226.211"
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v2-hardware-devices--device_id--status">
</span>
<span id="execution-results-PUTapi-v2-hardware-devices--device_id--status" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v2-hardware-devices--device_id--status"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v2-hardware-devices--device_id--status"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v2-hardware-devices--device_id--status" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v2-hardware-devices--device_id--status">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v2-hardware-devices--device_id--status" data-method="PUT"
      data-path="api/v2/hardware/devices/{device_id}/status"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v2-hardware-devices--device_id--status', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v2-hardware-devices--device_id--status"
                    onclick="tryItOut('PUTapi-v2-hardware-devices--device_id--status');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v2-hardware-devices--device_id--status"
                    onclick="cancelTryOut('PUTapi-v2-hardware-devices--device_id--status');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v2-hardware-devices--device_id--status"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v2/hardware/devices/{device_id}/status</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v2-hardware-devices--device_id--status"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v2-hardware-devices--device_id--status"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>device_id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="device_id"                data-endpoint="PUTapi-v2-hardware-devices--device_id--status"
               value="architecto"
               data-component="url">
    <br>
<p>The ID of the device. Example: <code>architecto</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>hardware_device_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="hardware_device_id"                data-endpoint="PUTapi-v2-hardware-devices--device_id--status"
               value="16"
               data-component="body">
    <br>
<p>Must match an existing stored value. Example: <code>16</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>temp</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="temp"                data-endpoint="PUTapi-v2-hardware-devices--device_id--status"
               value="-99"
               data-component="body">
    <br>
<p>Must be between -100 and 200. Example: <code>-99</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>voltage</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="voltage"                data-endpoint="PUTapi-v2-hardware-devices--device_id--status"
               value="0"
               data-component="body">
    <br>
<p>Must be between 0 and 1000. Example: <code>0</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>battery_level</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="battery_level"                data-endpoint="PUTapi-v2-hardware-devices--device_id--status"
               value="1"
               data-component="body">
    <br>
<p>Must be between 0 and 100. Example: <code>1</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>battery_voltage</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="battery_voltage"                data-endpoint="PUTapi-v2-hardware-devices--device_id--status"
               value="0"
               data-component="body">
    <br>
<p>Must be between 0 and 1000. Example: <code>0</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>software_version</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="software_version"                data-endpoint="PUTapi-v2-hardware-devices--device_id--status"
               value="i"
               data-component="body">
    <br>
<p>Must not be greater than 50 characters. Example: <code>i</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>cpu</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="cpu"                data-endpoint="PUTapi-v2-hardware-devices--device_id--status"
               value="0"
               data-component="body">
    <br>
<p>Must be between 0 and 100. Example: <code>0</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>disk</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="disk"                data-endpoint="PUTapi-v2-hardware-devices--device_id--status"
               value="1"
               data-component="body">
    <br>
<p>Must be between 0 and 100. Example: <code>1</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>ram</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="ram"                data-endpoint="PUTapi-v2-hardware-devices--device_id--status"
               value="1"
               data-component="body">
    <br>
<p>Must be between 0 and 100. Example: <code>1</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>uptime</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="uptime"                data-endpoint="PUTapi-v2-hardware-devices--device_id--status"
               value="37"
               data-component="body">
    <br>
<p>Must be at least 0. Example: <code>37</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>ip_local</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="ip_local"                data-endpoint="PUTapi-v2-hardware-devices--device_id--status"
               value="1.102.226.211"
               data-component="body">
    <br>
<p>Must be a valid IP address. Example: <code>1.102.226.211</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>ip_public</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="ip_public"                data-endpoint="PUTapi-v2-hardware-devices--device_id--status"
               value="1.102.226.211"
               data-component="body">
    <br>
<p>Must be a valid IP address. Example: <code>1.102.226.211</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>extra</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="extra[0]"                data-endpoint="PUTapi-v2-hardware-devices--device_id--status"
               data-component="body">
        <input type="text" style="display: none"
               name="extra[1]"                data-endpoint="PUTapi-v2-hardware-devices--device_id--status"
               data-component="body">
    <br>

        </div>
        </form>

                    <h2 id="endpoints-GETapi-v2-keycounter-keyboard-sessions">Sesiones de keyboard del usuario autenticado.</h2>

<p>
</p>

<p>No existía: el módulo sólo tenía escritura y los datos se veían por
Blade. Una API que sólo deja escribir obliga a que cualquier cliente que
quiera pintarlos se meta en la base de datos por su cuenta.</p>

<span id="example-requests-GETapi-v2-keycounter-keyboard-sessions">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "https://api.raupulus.dev/api/v2/keycounter/keyboard-sessions" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/keycounter/keyboard-sessions"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-keycounter-keyboard-sessions">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
content-language: en
vary: Accept-Language, Origin
x-content-type-options: nosniff
x-frame-options: SAMEORIGIN
referrer-policy: strict-origin-when-cross-origin
permissions-policy: accelerometer=(), camera=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), payment=(), usb=()
cross-origin-opener-policy: same-origin
content-security-policy: default-src &#039;self&#039;; script-src &#039;self&#039; &#039;unsafe-inline&#039; &#039;unsafe-eval&#039;; worker-src &#039;self&#039; blob:; style-src &#039;self&#039; &#039;unsafe-inline&#039; https://fonts.googleapis.com; img-src &#039;self&#039; data: blob: https://tile.openstreetmap.org https://*.tile.openstreetmap.org https://i.ytimg.com; font-src &#039;self&#039; data: https://fonts.gstatic.com; connect-src &#039;self&#039; ws: wss:; frame-src &#039;self&#039; https://www.youtube-nocookie.com; object-src &#039;none&#039;; base-uri &#039;self&#039;; form-action &#039;self&#039;; frame-ancestors &#039;self&#039;
cross-origin-resource-policy: cross-origin
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Unauthenticated&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v2-keycounter-keyboard-sessions" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v2-keycounter-keyboard-sessions"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-keycounter-keyboard-sessions"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-keycounter-keyboard-sessions" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-keycounter-keyboard-sessions">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v2-keycounter-keyboard-sessions" data-method="GET"
      data-path="api/v2/keycounter/keyboard-sessions"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v2-keycounter-keyboard-sessions', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-keycounter-keyboard-sessions"
                    onclick="tryItOut('GETapi-v2-keycounter-keyboard-sessions');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-keycounter-keyboard-sessions"
                    onclick="cancelTryOut('GETapi-v2-keycounter-keyboard-sessions');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-keycounter-keyboard-sessions"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/keycounter/keyboard-sessions</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v2-keycounter-keyboard-sessions"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v2-keycounter-keyboard-sessions"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-GETapi-v2-keycounter-mouse-sessions">Sesiones de mouse del usuario autenticado.</h2>

<p>
</p>

<p>No existía: el módulo sólo tenía escritura y los datos se veían por
Blade. Una API que sólo deja escribir obliga a que cualquier cliente que
quiera pintarlos se meta en la base de datos por su cuenta.</p>

<span id="example-requests-GETapi-v2-keycounter-mouse-sessions">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "https://api.raupulus.dev/api/v2/keycounter/mouse-sessions" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/keycounter/mouse-sessions"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-keycounter-mouse-sessions">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
content-language: en
vary: Accept-Language, Origin
x-content-type-options: nosniff
x-frame-options: SAMEORIGIN
referrer-policy: strict-origin-when-cross-origin
permissions-policy: accelerometer=(), camera=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), payment=(), usb=()
cross-origin-opener-policy: same-origin
content-security-policy: default-src &#039;self&#039;; script-src &#039;self&#039; &#039;unsafe-inline&#039; &#039;unsafe-eval&#039;; worker-src &#039;self&#039; blob:; style-src &#039;self&#039; &#039;unsafe-inline&#039; https://fonts.googleapis.com; img-src &#039;self&#039; data: blob: https://tile.openstreetmap.org https://*.tile.openstreetmap.org https://i.ytimg.com; font-src &#039;self&#039; data: https://fonts.gstatic.com; connect-src &#039;self&#039; ws: wss:; frame-src &#039;self&#039; https://www.youtube-nocookie.com; object-src &#039;none&#039;; base-uri &#039;self&#039;; form-action &#039;self&#039;; frame-ancestors &#039;self&#039;
cross-origin-resource-policy: cross-origin
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Unauthenticated&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v2-keycounter-mouse-sessions" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v2-keycounter-mouse-sessions"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-keycounter-mouse-sessions"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-keycounter-mouse-sessions" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-keycounter-mouse-sessions">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v2-keycounter-mouse-sessions" data-method="GET"
      data-path="api/v2/keycounter/mouse-sessions"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v2-keycounter-mouse-sessions', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-keycounter-mouse-sessions"
                    onclick="tryItOut('GETapi-v2-keycounter-mouse-sessions');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-keycounter-mouse-sessions"
                    onclick="cancelTryOut('GETapi-v2-keycounter-mouse-sessions');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-keycounter-mouse-sessions"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/keycounter/mouse-sessions</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v2-keycounter-mouse-sessions"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v2-keycounter-mouse-sessions"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-GETapi-v2-keycounter-stats">Muestra las estadísticas agregadas de teclado y ratón del usuario autenticado.</h2>

<p>
</p>



<span id="example-requests-GETapi-v2-keycounter-stats">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "https://api.raupulus.dev/api/v2/keycounter/stats" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/keycounter/stats"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-keycounter-stats">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
content-language: en
vary: Accept-Language, Origin
x-content-type-options: nosniff
x-frame-options: SAMEORIGIN
referrer-policy: strict-origin-when-cross-origin
permissions-policy: accelerometer=(), camera=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), payment=(), usb=()
cross-origin-opener-policy: same-origin
content-security-policy: default-src &#039;self&#039;; script-src &#039;self&#039; &#039;unsafe-inline&#039; &#039;unsafe-eval&#039;; worker-src &#039;self&#039; blob:; style-src &#039;self&#039; &#039;unsafe-inline&#039; https://fonts.googleapis.com; img-src &#039;self&#039; data: blob: https://tile.openstreetmap.org https://*.tile.openstreetmap.org https://i.ytimg.com; font-src &#039;self&#039; data: https://fonts.gstatic.com; connect-src &#039;self&#039; ws: wss:; frame-src &#039;self&#039; https://www.youtube-nocookie.com; object-src &#039;none&#039;; base-uri &#039;self&#039;; form-action &#039;self&#039;; frame-ancestors &#039;self&#039;
cross-origin-resource-policy: cross-origin
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Unauthenticated&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v2-keycounter-stats" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v2-keycounter-stats"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-keycounter-stats"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-keycounter-stats" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-keycounter-stats">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v2-keycounter-stats" data-method="GET"
      data-path="api/v2/keycounter/stats"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v2-keycounter-stats', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-keycounter-stats"
                    onclick="tryItOut('GETapi-v2-keycounter-stats');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-keycounter-stats"
                    onclick="cancelTryOut('GETapi-v2-keycounter-stats');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-keycounter-stats"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/keycounter/stats</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v2-keycounter-stats"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v2-keycounter-stats"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-GETapi-v2-keycounter-summary">Acumulado de un periodo.</h2>

<p>
</p>

<p>?device_id=9       el cacharro que pregunta (obligatorio)
?date=today        el día de hoy (por defecto)
?date=month        el mes en curso
?date=2026-09-07   ese día
?date=2026-09      ese mes entero</p>

<span id="example-requests-GETapi-v2-keycounter-summary">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "https://api.raupulus.dev/api/v2/keycounter/summary" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"device_id\": 16,
    \"date\": \")\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/keycounter/summary"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "device_id": 16,
    "date": ")"
};

fetch(url, {
    method: "GET",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-keycounter-summary">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
content-language: en
vary: Accept-Language, Origin
x-content-type-options: nosniff
x-frame-options: SAMEORIGIN
referrer-policy: strict-origin-when-cross-origin
permissions-policy: accelerometer=(), camera=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), payment=(), usb=()
cross-origin-opener-policy: same-origin
content-security-policy: default-src &#039;self&#039;; script-src &#039;self&#039; &#039;unsafe-inline&#039; &#039;unsafe-eval&#039;; worker-src &#039;self&#039; blob:; style-src &#039;self&#039; &#039;unsafe-inline&#039; https://fonts.googleapis.com; img-src &#039;self&#039; data: blob: https://tile.openstreetmap.org https://*.tile.openstreetmap.org https://i.ytimg.com; font-src &#039;self&#039; data: https://fonts.gstatic.com; connect-src &#039;self&#039; ws: wss:; frame-src &#039;self&#039; https://www.youtube-nocookie.com; object-src &#039;none&#039;; base-uri &#039;self&#039;; form-action &#039;self&#039;; frame-ancestors &#039;self&#039;
cross-origin-resource-policy: cross-origin
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Unauthenticated&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v2-keycounter-summary" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v2-keycounter-summary"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-keycounter-summary"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-keycounter-summary" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-keycounter-summary">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v2-keycounter-summary" data-method="GET"
      data-path="api/v2/keycounter/summary"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v2-keycounter-summary', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-keycounter-summary"
                    onclick="tryItOut('GETapi-v2-keycounter-summary');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-keycounter-summary"
                    onclick="cancelTryOut('GETapi-v2-keycounter-summary');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-keycounter-summary"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/keycounter/summary</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v2-keycounter-summary"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v2-keycounter-summary"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>device_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="device_id"                data-endpoint="GETapi-v2-keycounter-summary"
               value="16"
               data-component="body">
    <br>
<p>Must match an existing stored value. Example: <code>16</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>date</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="date"                data-endpoint="GETapi-v2-keycounter-summary"
               value=")"
               data-component="body">
    <br>
<p>Must match the regex /^(today|month|\d{4}-\d{2}(-\d{2})?)$/. Example: <code>)</code></p>
        </div>
        </form>

                    <h2 id="endpoints-POSTapi-v2-keycounter-keyboard-sessions">Almacena un registro de pulsaciones de teclado.</h2>

<p>
</p>



<span id="example-requests-POSTapi-v2-keycounter-keyboard-sessions">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "https://api.raupulus.dev/api/v2/keycounter/keyboard-sessions" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"hardware_device_id\": 16,
    \"user_id\": 16,
    \"start_at\": \"2026-12-24 14:20:40\",
    \"end_at\": \"2053-01-16\",
    \"duration\": 39,
    \"pulsations\": 84,
    \"pulsations_special_keys\": 12,
    \"pulsation_average\": 77,
    \"score\": 8,
    \"weekday\": 1
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/keycounter/keyboard-sessions"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "hardware_device_id": 16,
    "user_id": 16,
    "start_at": "2026-12-24 14:20:40",
    "end_at": "2053-01-16",
    "duration": 39,
    "pulsations": 84,
    "pulsations_special_keys": 12,
    "pulsation_average": 77,
    "score": 8,
    "weekday": 1
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v2-keycounter-keyboard-sessions">
</span>
<span id="execution-results-POSTapi-v2-keycounter-keyboard-sessions" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v2-keycounter-keyboard-sessions"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v2-keycounter-keyboard-sessions"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v2-keycounter-keyboard-sessions" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v2-keycounter-keyboard-sessions">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v2-keycounter-keyboard-sessions" data-method="POST"
      data-path="api/v2/keycounter/keyboard-sessions"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v2-keycounter-keyboard-sessions', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v2-keycounter-keyboard-sessions"
                    onclick="tryItOut('POSTapi-v2-keycounter-keyboard-sessions');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v2-keycounter-keyboard-sessions"
                    onclick="cancelTryOut('POSTapi-v2-keycounter-keyboard-sessions');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v2-keycounter-keyboard-sessions"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v2/keycounter/keyboard-sessions</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v2-keycounter-keyboard-sessions"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v2-keycounter-keyboard-sessions"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>hardware_device_info</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="hardware_device_info"                data-endpoint="POSTapi-v2-keycounter-keyboard-sessions"
               value=""
               data-component="body">
    <br>

        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>hardware_device_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="hardware_device_id"                data-endpoint="POSTapi-v2-keycounter-keyboard-sessions"
               value="16"
               data-component="body">
    <br>
<p>Must match an existing stored value. Example: <code>16</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>user_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="user_id"                data-endpoint="POSTapi-v2-keycounter-keyboard-sessions"
               value="16"
               data-component="body">
    <br>
<p>Must match an existing stored value. Example: <code>16</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>start_at</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="start_at"                data-endpoint="POSTapi-v2-keycounter-keyboard-sessions"
               value="2026-12-24 14:20:40"
               data-component="body">
    <br>
<p>Must be a valid date in the format <code>Y-m-d H:i:s</code>. Example: <code>2026-12-24 14:20:40</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>end_at</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="end_at"                data-endpoint="POSTapi-v2-keycounter-keyboard-sessions"
               value="2053-01-16"
               data-component="body">
    <br>
<p>Must be a valid date in the format <code>Y-m-d H:i:s</code>. Must be a date after or equal to <code>start_at</code>. Example: <code>2053-01-16</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>duration</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="duration"                data-endpoint="POSTapi-v2-keycounter-keyboard-sessions"
               value="39"
               data-component="body">
    <br>
<p>Must be at least 0. Example: <code>39</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>pulsations</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="pulsations"                data-endpoint="POSTapi-v2-keycounter-keyboard-sessions"
               value="84"
               data-component="body">
    <br>
<p>Must be at least 0. Example: <code>84</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>pulsations_special_keys</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="pulsations_special_keys"                data-endpoint="POSTapi-v2-keycounter-keyboard-sessions"
               value="12"
               data-component="body">
    <br>
<p>Must be at least 0. Example: <code>12</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>pulsation_average</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="pulsation_average"                data-endpoint="POSTapi-v2-keycounter-keyboard-sessions"
               value="77"
               data-component="body">
    <br>
<p>Must be at least 0. Example: <code>77</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>score</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="score"                data-endpoint="POSTapi-v2-keycounter-keyboard-sessions"
               value="8"
               data-component="body">
    <br>
<p>Must be at least 0. Example: <code>8</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>weekday</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="weekday"                data-endpoint="POSTapi-v2-keycounter-keyboard-sessions"
               value="1"
               data-component="body">
    <br>
<p>Must be at least 0. Must not be greater than 6. Example: <code>1</code></p>
        </div>
        </form>

                    <h2 id="endpoints-POSTapi-v2-keycounter-mouse-sessions">Almacena un registro de clicks de ratón.</h2>

<p>
</p>



<span id="example-requests-POSTapi-v2-keycounter-mouse-sessions">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "https://api.raupulus.dev/api/v2/keycounter/mouse-sessions" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"hardware_device_id\": 16,
    \"user_id\": 16,
    \"start_at\": \"2026-12-24 14:20:40\",
    \"end_at\": \"2053-01-16\",
    \"duration\": 39,
    \"clicks_left\": 84,
    \"clicks_right\": 12,
    \"clicks_middle\": 77,
    \"total_clicks\": 8,
    \"clicks_average\": 76,
    \"weekday\": 4
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/keycounter/mouse-sessions"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "hardware_device_id": 16,
    "user_id": 16,
    "start_at": "2026-12-24 14:20:40",
    "end_at": "2053-01-16",
    "duration": 39,
    "clicks_left": 84,
    "clicks_right": 12,
    "clicks_middle": 77,
    "total_clicks": 8,
    "clicks_average": 76,
    "weekday": 4
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v2-keycounter-mouse-sessions">
</span>
<span id="execution-results-POSTapi-v2-keycounter-mouse-sessions" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v2-keycounter-mouse-sessions"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v2-keycounter-mouse-sessions"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v2-keycounter-mouse-sessions" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v2-keycounter-mouse-sessions">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v2-keycounter-mouse-sessions" data-method="POST"
      data-path="api/v2/keycounter/mouse-sessions"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v2-keycounter-mouse-sessions', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v2-keycounter-mouse-sessions"
                    onclick="tryItOut('POSTapi-v2-keycounter-mouse-sessions');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v2-keycounter-mouse-sessions"
                    onclick="cancelTryOut('POSTapi-v2-keycounter-mouse-sessions');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v2-keycounter-mouse-sessions"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v2/keycounter/mouse-sessions</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v2-keycounter-mouse-sessions"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v2-keycounter-mouse-sessions"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>hardware_device_info</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="hardware_device_info"                data-endpoint="POSTapi-v2-keycounter-mouse-sessions"
               value=""
               data-component="body">
    <br>

        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>hardware_device_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="hardware_device_id"                data-endpoint="POSTapi-v2-keycounter-mouse-sessions"
               value="16"
               data-component="body">
    <br>
<p>Must match an existing stored value. Example: <code>16</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>user_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="user_id"                data-endpoint="POSTapi-v2-keycounter-mouse-sessions"
               value="16"
               data-component="body">
    <br>
<p>Must match an existing stored value. Example: <code>16</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>start_at</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="start_at"                data-endpoint="POSTapi-v2-keycounter-mouse-sessions"
               value="2026-12-24 14:20:40"
               data-component="body">
    <br>
<p>Must be a valid date in the format <code>Y-m-d H:i:s</code>. Example: <code>2026-12-24 14:20:40</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>end_at</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="end_at"                data-endpoint="POSTapi-v2-keycounter-mouse-sessions"
               value="2053-01-16"
               data-component="body">
    <br>
<p>Must be a valid date in the format <code>Y-m-d H:i:s</code>. Must be a date after or equal to <code>start_at</code>. Example: <code>2053-01-16</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>duration</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="duration"                data-endpoint="POSTapi-v2-keycounter-mouse-sessions"
               value="39"
               data-component="body">
    <br>
<p>Must be at least 0. Example: <code>39</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>clicks_left</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="clicks_left"                data-endpoint="POSTapi-v2-keycounter-mouse-sessions"
               value="84"
               data-component="body">
    <br>
<p>Must be at least 0. Example: <code>84</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>clicks_right</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="clicks_right"                data-endpoint="POSTapi-v2-keycounter-mouse-sessions"
               value="12"
               data-component="body">
    <br>
<p>Must be at least 0. Example: <code>12</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>clicks_middle</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="clicks_middle"                data-endpoint="POSTapi-v2-keycounter-mouse-sessions"
               value="77"
               data-component="body">
    <br>
<p>Must be at least 0. Example: <code>77</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>total_clicks</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="total_clicks"                data-endpoint="POSTapi-v2-keycounter-mouse-sessions"
               value="8"
               data-component="body">
    <br>
<p>Must be at least 0. Example: <code>8</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>clicks_average</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="clicks_average"                data-endpoint="POSTapi-v2-keycounter-mouse-sessions"
               value="76"
               data-component="body">
    <br>
<p>Must be at least 0. Example: <code>76</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>weekday</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="weekday"                data-endpoint="POSTapi-v2-keycounter-mouse-sessions"
               value="4"
               data-component="body">
    <br>
<p>Must be at least 0. Must not be greater than 6. Example: <code>4</code></p>
        </div>
        </form>

                    <h2 id="endpoints-GETapi-v2-smartplant-plants">Plantas del usuario autenticado.</h2>

<p>
</p>



<span id="example-requests-GETapi-v2-smartplant-plants">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "https://api.raupulus.dev/api/v2/smartplant/plants" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/smartplant/plants"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-smartplant-plants">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
content-language: en
vary: Accept-Language, Origin
x-content-type-options: nosniff
x-frame-options: SAMEORIGIN
referrer-policy: strict-origin-when-cross-origin
permissions-policy: accelerometer=(), camera=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), payment=(), usb=()
cross-origin-opener-policy: same-origin
content-security-policy: default-src &#039;self&#039;; script-src &#039;self&#039; &#039;unsafe-inline&#039; &#039;unsafe-eval&#039;; worker-src &#039;self&#039; blob:; style-src &#039;self&#039; &#039;unsafe-inline&#039; https://fonts.googleapis.com; img-src &#039;self&#039; data: blob: https://tile.openstreetmap.org https://*.tile.openstreetmap.org https://i.ytimg.com; font-src &#039;self&#039; data: https://fonts.gstatic.com; connect-src &#039;self&#039; ws: wss:; frame-src &#039;self&#039; https://www.youtube-nocookie.com; object-src &#039;none&#039;; base-uri &#039;self&#039;; form-action &#039;self&#039;; frame-ancestors &#039;self&#039;
cross-origin-resource-policy: cross-origin
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Unauthenticated&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v2-smartplant-plants" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v2-smartplant-plants"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-smartplant-plants"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-smartplant-plants" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-smartplant-plants">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v2-smartplant-plants" data-method="GET"
      data-path="api/v2/smartplant/plants"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v2-smartplant-plants', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-smartplant-plants"
                    onclick="tryItOut('GETapi-v2-smartplant-plants');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-smartplant-plants"
                    onclick="cancelTryOut('GETapi-v2-smartplant-plants');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-smartplant-plants"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/smartplant/plants</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v2-smartplant-plants"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v2-smartplant-plants"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-GETapi-v2-smartplant-plants--plant_id--readings">Lecturas de una planta.</h2>

<p>
</p>



<span id="example-requests-GETapi-v2-smartplant-plants--plant_id--readings">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "https://api.raupulus.dev/api/v2/smartplant/plants/architecto/readings" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/smartplant/plants/architecto/readings"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-smartplant-plants--plant_id--readings">
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
x-ratelimit-limit: 30
x-ratelimit-remaining: 28
content-language: en
vary: Accept-Language, Origin
x-content-type-options: nosniff
x-frame-options: SAMEORIGIN
referrer-policy: strict-origin-when-cross-origin
permissions-policy: accelerometer=(), camera=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), payment=(), usb=()
cross-origin-opener-policy: same-origin
content-security-policy: default-src &#039;self&#039;; script-src &#039;self&#039; &#039;unsafe-inline&#039; &#039;unsafe-eval&#039;; worker-src &#039;self&#039; blob:; style-src &#039;self&#039; &#039;unsafe-inline&#039; https://fonts.googleapis.com; img-src &#039;self&#039; data: blob: https://tile.openstreetmap.org https://*.tile.openstreetmap.org https://i.ytimg.com; font-src &#039;self&#039; data: https://fonts.gstatic.com; connect-src &#039;self&#039; ws: wss:; frame-src &#039;self&#039; https://www.youtube-nocookie.com; object-src &#039;none&#039;; base-uri &#039;self&#039;; form-action &#039;self&#039;; frame-ancestors &#039;self&#039;
cross-origin-resource-policy: cross-origin
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;API V2 - Endpoint not found&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v2-smartplant-plants--plant_id--readings" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v2-smartplant-plants--plant_id--readings"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-smartplant-plants--plant_id--readings"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-smartplant-plants--plant_id--readings" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-smartplant-plants--plant_id--readings">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v2-smartplant-plants--plant_id--readings" data-method="GET"
      data-path="api/v2/smartplant/plants/{plant_id}/readings"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v2-smartplant-plants--plant_id--readings', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-smartplant-plants--plant_id--readings"
                    onclick="tryItOut('GETapi-v2-smartplant-plants--plant_id--readings');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-smartplant-plants--plant_id--readings"
                    onclick="cancelTryOut('GETapi-v2-smartplant-plants--plant_id--readings');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-smartplant-plants--plant_id--readings"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/smartplant/plants/{plant_id}/readings</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v2-smartplant-plants--plant_id--readings"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v2-smartplant-plants--plant_id--readings"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>plant_id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="plant_id"                data-endpoint="GETapi-v2-smartplant-plants--plant_id--readings"
               value="architecto"
               data-component="url">
    <br>
<p>The ID of the plant. Example: <code>architecto</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-POSTapi-v2-smartplant-plants--plant_id--readings">Guarda una lectura en la planta indicada por la URL.</h2>

<p>
</p>



<span id="example-requests-POSTapi-v2-smartplant-plants--plant_id--readings">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "https://api.raupulus.dev/api/v2/smartplant/plants/architecto/readings" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"plant_id\": 16,
    \"hardware_device_id\": 16,
    \"uv\": 1,
    \"pressure\": 800,
    \"temperature\": -49,
    \"humidity\": 0,
    \"soil_humidity\": 15,
    \"soil_humidity_raw\": 8,
    \"full_water_tank\": false,
    \"waterpump_enabled\": false,
    \"vaporizer_enabled\": true
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/smartplant/plants/architecto/readings"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "plant_id": 16,
    "hardware_device_id": 16,
    "uv": 1,
    "pressure": 800,
    "temperature": -49,
    "humidity": 0,
    "soil_humidity": 15,
    "soil_humidity_raw": 8,
    "full_water_tank": false,
    "waterpump_enabled": false,
    "vaporizer_enabled": true
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v2-smartplant-plants--plant_id--readings">
</span>
<span id="execution-results-POSTapi-v2-smartplant-plants--plant_id--readings" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v2-smartplant-plants--plant_id--readings"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v2-smartplant-plants--plant_id--readings"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v2-smartplant-plants--plant_id--readings" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v2-smartplant-plants--plant_id--readings">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v2-smartplant-plants--plant_id--readings" data-method="POST"
      data-path="api/v2/smartplant/plants/{plant_id}/readings"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v2-smartplant-plants--plant_id--readings', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v2-smartplant-plants--plant_id--readings"
                    onclick="tryItOut('POSTapi-v2-smartplant-plants--plant_id--readings');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v2-smartplant-plants--plant_id--readings"
                    onclick="cancelTryOut('POSTapi-v2-smartplant-plants--plant_id--readings');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v2-smartplant-plants--plant_id--readings"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v2/smartplant/plants/{plant_id}/readings</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v2-smartplant-plants--plant_id--readings"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v2-smartplant-plants--plant_id--readings"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>plant_id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="plant_id"                data-endpoint="POSTapi-v2-smartplant-plants--plant_id--readings"
               value="architecto"
               data-component="url">
    <br>
<p>The ID of the plant. Example: <code>architecto</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>hardware_device_info</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="hardware_device_info"                data-endpoint="POSTapi-v2-smartplant-plants--plant_id--readings"
               value=""
               data-component="body">
    <br>

        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>plant_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="plant_id"                data-endpoint="POSTapi-v2-smartplant-plants--plant_id--readings"
               value="16"
               data-component="body">
    <br>
<p>Must match an existing stored value. Example: <code>16</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>hardware_device_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="hardware_device_id"                data-endpoint="POSTapi-v2-smartplant-plants--plant_id--readings"
               value="16"
               data-component="body">
    <br>
<p>Must match an existing stored value. Example: <code>16</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>uv</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="uv"                data-endpoint="POSTapi-v2-smartplant-plants--plant_id--readings"
               value="1"
               data-component="body">
    <br>
<p>Must be between 0 and 20. Example: <code>1</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>pressure</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="pressure"                data-endpoint="POSTapi-v2-smartplant-plants--plant_id--readings"
               value="800"
               data-component="body">
    <br>
<p>Must be between 800 and 1100. Example: <code>800</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>temperature</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="temperature"                data-endpoint="POSTapi-v2-smartplant-plants--plant_id--readings"
               value="-49"
               data-component="body">
    <br>
<p>Must be between -50 and 80. Example: <code>-49</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>humidity</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="humidity"                data-endpoint="POSTapi-v2-smartplant-plants--plant_id--readings"
               value="0"
               data-component="body">
    <br>
<p>Must be between 0 and 100. Example: <code>0</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>soil_humidity</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="soil_humidity"                data-endpoint="POSTapi-v2-smartplant-plants--plant_id--readings"
               value="15"
               data-component="body">
    <br>
<p>Must be at least 0. Must not be greater than 100. Example: <code>15</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>soil_humidity_raw</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="soil_humidity_raw"                data-endpoint="POSTapi-v2-smartplant-plants--plant_id--readings"
               value="8"
               data-component="body">
    <br>
<p>Must be at least 0. Must not be greater than 65535. Example: <code>8</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>full_water_tank</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="POSTapi-v2-smartplant-plants--plant_id--readings" style="display: none">
            <input type="radio" name="full_water_tank"
                   value="true"
                   data-endpoint="POSTapi-v2-smartplant-plants--plant_id--readings"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="POSTapi-v2-smartplant-plants--plant_id--readings" style="display: none">
            <input type="radio" name="full_water_tank"
                   value="false"
                   data-endpoint="POSTapi-v2-smartplant-plants--plant_id--readings"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Example: <code>false</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>waterpump_enabled</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="POSTapi-v2-smartplant-plants--plant_id--readings" style="display: none">
            <input type="radio" name="waterpump_enabled"
                   value="true"
                   data-endpoint="POSTapi-v2-smartplant-plants--plant_id--readings"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="POSTapi-v2-smartplant-plants--plant_id--readings" style="display: none">
            <input type="radio" name="waterpump_enabled"
                   value="false"
                   data-endpoint="POSTapi-v2-smartplant-plants--plant_id--readings"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Example: <code>false</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>vaporizer_enabled</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="POSTapi-v2-smartplant-plants--plant_id--readings" style="display: none">
            <input type="radio" name="vaporizer_enabled"
                   value="true"
                   data-endpoint="POSTapi-v2-smartplant-plants--plant_id--readings"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="POSTapi-v2-smartplant-plants--plant_id--readings" style="display: none">
            <input type="radio" name="vaporizer_enabled"
                   value="false"
                   data-endpoint="POSTapi-v2-smartplant-plants--plant_id--readings"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Example: <code>true</code></p>
        </div>
        </form>

                    <h2 id="endpoints-GETapi-v2-weather-stations">Estaciones, opcionalmente de una zona.</h2>

<p>
</p>

<p>?zone=chipiona
?location_type=indoor|outdoor</p>

<span id="example-requests-GETapi-v2-weather-stations">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "https://api.raupulus.dev/api/v2/weather-stations" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"sensors\": [
        \"wind\"
    ],
    \"location_type\": \"outdoor\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/weather-stations"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "sensors": [
        "wind"
    ],
    "location_type": "outdoor"
};

fetch(url, {
    method: "GET",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-weather-stations">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
content-language: en
vary: Accept-Language, Origin
x-content-type-options: nosniff
x-frame-options: SAMEORIGIN
referrer-policy: strict-origin-when-cross-origin
permissions-policy: accelerometer=(), camera=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), payment=(), usb=()
cross-origin-opener-policy: same-origin
content-security-policy: default-src &#039;self&#039;; script-src &#039;self&#039; &#039;unsafe-inline&#039; &#039;unsafe-eval&#039;; worker-src &#039;self&#039; blob:; style-src &#039;self&#039; &#039;unsafe-inline&#039; https://fonts.googleapis.com; img-src &#039;self&#039; data: blob: https://tile.openstreetmap.org https://*.tile.openstreetmap.org https://i.ytimg.com; font-src &#039;self&#039; data: https://fonts.gstatic.com; connect-src &#039;self&#039; ws: wss:; frame-src &#039;self&#039; https://www.youtube-nocookie.com; object-src &#039;none&#039;; base-uri &#039;self&#039;; form-action &#039;self&#039;; frame-ancestors &#039;self&#039;
cross-origin-resource-policy: cross-origin
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Unauthenticated&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v2-weather-stations" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v2-weather-stations"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-weather-stations"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-weather-stations" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-weather-stations">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v2-weather-stations" data-method="GET"
      data-path="api/v2/weather-stations"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v2-weather-stations', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-weather-stations"
                    onclick="tryItOut('GETapi-v2-weather-stations');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-weather-stations"
                    onclick="cancelTryOut('GETapi-v2-weather-stations');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-weather-stations"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/weather-stations</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v2-weather-stations"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v2-weather-stations"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>sensors</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="sensors[0]"                data-endpoint="GETapi-v2-weather-stations"
               data-component="body">
        <input type="text" style="display: none"
               name="sensors[1]"                data-endpoint="GETapi-v2-weather-stations"
               data-component="body">
    <br>

Must be one of:
<ul style="list-style-type: square;"><li><code>temperature</code></li> <li><code>humidity</code></li> <li><code>pressure</code></li> <li><code>wind</code></li> <li><code>light</code></li> <li><code>air_quality</code></li> <li><code>rain</code></li> <li><code>lightning</code></li></ul>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>location_type</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="location_type"                data-endpoint="GETapi-v2-weather-stations"
               value="outdoor"
               data-component="body">
    <br>
<p>Example: <code>outdoor</code></p>
Must be one of:
<ul style="list-style-type: square;"><li><code>indoor</code></li> <li><code>outdoor</code></li></ul>
        </div>
        </form>

                    <h2 id="endpoints-GETapi-v2-weather-stations--station-">Una estación por id. Sin id, la principal (la primera de exterior).</h2>

<p>
</p>



<span id="example-requests-GETapi-v2-weather-stations--station-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "https://api.raupulus.dev/api/v2/weather-stations/564" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"sensors\": [
        \"lightning\"
    ]
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/weather-stations/564"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "sensors": [
        "lightning"
    ]
};

fetch(url, {
    method: "GET",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-weather-stations--station-">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
content-language: en
vary: Accept-Language, Origin
x-content-type-options: nosniff
x-frame-options: SAMEORIGIN
referrer-policy: strict-origin-when-cross-origin
permissions-policy: accelerometer=(), camera=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), payment=(), usb=()
cross-origin-opener-policy: same-origin
content-security-policy: default-src &#039;self&#039;; script-src &#039;self&#039; &#039;unsafe-inline&#039; &#039;unsafe-eval&#039;; worker-src &#039;self&#039; blob:; style-src &#039;self&#039; &#039;unsafe-inline&#039; https://fonts.googleapis.com; img-src &#039;self&#039; data: blob: https://tile.openstreetmap.org https://*.tile.openstreetmap.org https://i.ytimg.com; font-src &#039;self&#039; data: https://fonts.gstatic.com; connect-src &#039;self&#039; ws: wss:; frame-src &#039;self&#039; https://www.youtube-nocookie.com; object-src &#039;none&#039;; base-uri &#039;self&#039;; form-action &#039;self&#039;; frame-ancestors &#039;self&#039;
cross-origin-resource-policy: cross-origin
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Unauthenticated&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v2-weather-stations--station-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v2-weather-stations--station-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-weather-stations--station-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-weather-stations--station-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-weather-stations--station-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v2-weather-stations--station-" data-method="GET"
      data-path="api/v2/weather-stations/{station}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v2-weather-stations--station-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-weather-stations--station-"
                    onclick="tryItOut('GETapi-v2-weather-stations--station-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-weather-stations--station-"
                    onclick="cancelTryOut('GETapi-v2-weather-stations--station-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-weather-stations--station-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/weather-stations/{station}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v2-weather-stations--station-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v2-weather-stations--station-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>station</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="station"                data-endpoint="GETapi-v2-weather-stations--station-"
               value="564"
               data-component="url">
    <br>
<p>Example: <code>564</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>sensors</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="sensors[0]"                data-endpoint="GETapi-v2-weather-stations--station-"
               data-component="body">
        <input type="text" style="display: none"
               name="sensors[1]"                data-endpoint="GETapi-v2-weather-stations--station-"
               data-component="body">
    <br>

Must be one of:
<ul style="list-style-type: square;"><li><code>temperature</code></li> <li><code>humidity</code></li> <li><code>pressure</code></li> <li><code>wind</code></li> <li><code>light</code></li> <li><code>air_quality</code></li> <li><code>rain</code></li> <li><code>lightning</code></li></ul>
        </div>
        </form>

                    <h2 id="endpoints-GETapi-v2-weather-stations-zone--zone---locationType--">Lectura agregada de una zona.</h2>

<p>
</p>

<p>Para cada sensor devuelve el dato más reciente de <strong>cualquier</strong> estación
de la zona, en vez de atarse a un aparato concreto: si uno deja de subir,
los demás siguen dando la medida. Es lo que consume el widget de portada.</p>
<p>El tipo de ubicación acota el resto de sensores (normalmente <code>outdoor</code>),
pero la presión sale de toda la zona: el barómetro suele estar dentro
porque mide igual y a la interperie se estropea antes.</p>

<span id="example-requests-GETapi-v2-weather-stations-zone--zone---locationType--">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "https://api.raupulus.dev/api/v2/weather-stations/zone/architecto/indoor|outdoor" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/weather-stations/zone/architecto/indoor|outdoor"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-weather-stations-zone--zone---locationType--">
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
x-ratelimit-limit: 30
x-ratelimit-remaining: 27
content-language: en
vary: Accept-Language, Origin
x-content-type-options: nosniff
x-frame-options: SAMEORIGIN
referrer-policy: strict-origin-when-cross-origin
permissions-policy: accelerometer=(), camera=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), payment=(), usb=()
cross-origin-opener-policy: same-origin
content-security-policy: default-src &#039;self&#039;; script-src &#039;self&#039; &#039;unsafe-inline&#039; &#039;unsafe-eval&#039;; worker-src &#039;self&#039; blob:; style-src &#039;self&#039; &#039;unsafe-inline&#039; https://fonts.googleapis.com; img-src &#039;self&#039; data: blob: https://tile.openstreetmap.org https://*.tile.openstreetmap.org https://i.ytimg.com; font-src &#039;self&#039; data: https://fonts.gstatic.com; connect-src &#039;self&#039; ws: wss:; frame-src &#039;self&#039; https://www.youtube-nocookie.com; object-src &#039;none&#039;; base-uri &#039;self&#039;; form-action &#039;self&#039;; frame-ancestors &#039;self&#039;
cross-origin-resource-policy: cross-origin
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;API V2 - Endpoint not found&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v2-weather-stations-zone--zone---locationType--" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v2-weather-stations-zone--zone---locationType--"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-weather-stations-zone--zone---locationType--"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-weather-stations-zone--zone---locationType--" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-weather-stations-zone--zone---locationType--">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v2-weather-stations-zone--zone---locationType--" data-method="GET"
      data-path="api/v2/weather-stations/zone/{zone}/{locationType?}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v2-weather-stations-zone--zone---locationType--', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-weather-stations-zone--zone---locationType--"
                    onclick="tryItOut('GETapi-v2-weather-stations-zone--zone---locationType--');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-weather-stations-zone--zone---locationType--"
                    onclick="cancelTryOut('GETapi-v2-weather-stations-zone--zone---locationType--');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-weather-stations-zone--zone---locationType--"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/weather-stations/zone/{zone}/{locationType?}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v2-weather-stations-zone--zone---locationType--"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v2-weather-stations-zone--zone---locationType--"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>zone</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="zone"                data-endpoint="GETapi-v2-weather-stations-zone--zone---locationType--"
               value="architecto"
               data-component="url">
    <br>
<p>The zone. Example: <code>architecto</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>locationType</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="locationType"                data-endpoint="GETapi-v2-weather-stations-zone--zone---locationType--"
               value="indoor|outdoor"
               data-component="url">
    <br>
<p>Example: <code>indoor|outdoor</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-GETapi-v2-weather-stations--station---sensor-">Lecturas de un sensor de una estación, paginadas.</h2>

<p>
</p>

<p>Antes <code>GET /weatherstation/temperature</code> hacía un <code>-&gt;get()</code> sobre una tabla
de serie temporal: <strong>todas</strong> las temperaturas de <strong>todas</strong> las estaciones,
sin paginar. Con 2,6 millones de filas eso no es una respuesta lenta, es
un servidor caído.</p>

<span id="example-requests-GETapi-v2-weather-stations--station---sensor-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "https://api.raupulus.dev/api/v2/weather-stations/564/temperatures|humidities|pressures|lights|winds|wind-directions|rains|eco2-readings|tvoc-readings|air-qualities|lightnings" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/weather-stations/564/temperatures|humidities|pressures|lights|winds|wind-directions|rains|eco2-readings|tvoc-readings|air-qualities|lightnings"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-weather-stations--station---sensor-">
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
x-ratelimit-limit: 30
x-ratelimit-remaining: 26
content-language: en
vary: Accept-Language, Origin
x-content-type-options: nosniff
x-frame-options: SAMEORIGIN
referrer-policy: strict-origin-when-cross-origin
permissions-policy: accelerometer=(), camera=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), payment=(), usb=()
cross-origin-opener-policy: same-origin
content-security-policy: default-src &#039;self&#039;; script-src &#039;self&#039; &#039;unsafe-inline&#039; &#039;unsafe-eval&#039;; worker-src &#039;self&#039; blob:; style-src &#039;self&#039; &#039;unsafe-inline&#039; https://fonts.googleapis.com; img-src &#039;self&#039; data: blob: https://tile.openstreetmap.org https://*.tile.openstreetmap.org https://i.ytimg.com; font-src &#039;self&#039; data: https://fonts.gstatic.com; connect-src &#039;self&#039; ws: wss:; frame-src &#039;self&#039; https://www.youtube-nocookie.com; object-src &#039;none&#039;; base-uri &#039;self&#039;; form-action &#039;self&#039;; frame-ancestors &#039;self&#039;
cross-origin-resource-policy: cross-origin
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;API V2 - Endpoint not found&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v2-weather-stations--station---sensor-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v2-weather-stations--station---sensor-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-weather-stations--station---sensor-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-weather-stations--station---sensor-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-weather-stations--station---sensor-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v2-weather-stations--station---sensor-" data-method="GET"
      data-path="api/v2/weather-stations/{station}/{sensor}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v2-weather-stations--station---sensor-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-weather-stations--station---sensor-"
                    onclick="tryItOut('GETapi-v2-weather-stations--station---sensor-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-weather-stations--station---sensor-"
                    onclick="cancelTryOut('GETapi-v2-weather-stations--station---sensor-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-weather-stations--station---sensor-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/weather-stations/{station}/{sensor}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v2-weather-stations--station---sensor-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v2-weather-stations--station---sensor-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>station</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="station"                data-endpoint="GETapi-v2-weather-stations--station---sensor-"
               value="564"
               data-component="url">
    <br>
<p>Example: <code>564</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>sensor</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="sensor"                data-endpoint="GETapi-v2-weather-stations--station---sensor-"
               value="temperatures|humidities|pressures|lights|winds|wind-directions|rains|eco2-readings|tvoc-readings|air-qualities|lightnings"
               data-component="url">
    <br>
<p>Example: <code>temperatures|humidities|pressures|lights|winds|wind-directions|rains|eco2-readings|tvoc-readings|air-qualities|lightnings</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-POSTapi-v2-weather-stations--station--readings">Lote multi-sensor: todos los sensores en una sola petición.</h2>

<p>
</p>

<p>Es una excepción consciente al REST puro. En REST serían once peticiones,
y para un microcontrolador con batería once peticiones son once veces el
coste de radio.</p>

<span id="example-requests-POSTapi-v2-weather-stations--station--readings">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "https://api.raupulus.dev/api/v2/weather-stations/564/readings" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"hardware_device_id\": 16,
    \"data\": [
        []
    ]
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/weather-stations/564/readings"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "hardware_device_id": 16,
    "data": [
        []
    ]
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v2-weather-stations--station--readings">
</span>
<span id="execution-results-POSTapi-v2-weather-stations--station--readings" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v2-weather-stations--station--readings"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v2-weather-stations--station--readings"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v2-weather-stations--station--readings" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v2-weather-stations--station--readings">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v2-weather-stations--station--readings" data-method="POST"
      data-path="api/v2/weather-stations/{station}/readings"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v2-weather-stations--station--readings', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v2-weather-stations--station--readings"
                    onclick="tryItOut('POSTapi-v2-weather-stations--station--readings');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v2-weather-stations--station--readings"
                    onclick="cancelTryOut('POSTapi-v2-weather-stations--station--readings');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v2-weather-stations--station--readings"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v2/weather-stations/{station}/readings</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v2-weather-stations--station--readings"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v2-weather-stations--station--readings"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>station</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="station"                data-endpoint="POSTapi-v2-weather-stations--station--readings"
               value="564"
               data-component="url">
    <br>
<p>Example: <code>564</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>hardware_device_info</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="hardware_device_info"                data-endpoint="POSTapi-v2-weather-stations--station--readings"
               value=""
               data-component="body">
    <br>

        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>hardware_device_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="hardware_device_id"                data-endpoint="POSTapi-v2-weather-stations--station--readings"
               value="16"
               data-component="body">
    <br>
<p>Must match an existing stored value. Example: <code>16</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>data</code></b>&nbsp;&nbsp;
<small>object[]</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="data[0]"                data-endpoint="POSTapi-v2-weather-stations--station--readings"
               data-component="body">
        <input type="text" style="display: none"
               name="data[1]"                data-endpoint="POSTapi-v2-weather-stations--station--readings"
               data-component="body">
    <br>
<p>Must have at least 1 items. Must not have more than 500 items.</p>
        </div>
        </form>

                    <h2 id="endpoints-POSTapi-v2-weather-stations--station---sensor-">Guarda una lectura o un lote de lecturas de un sensor.</h2>

<p>
</p>



<span id="example-requests-POSTapi-v2-weather-stations--station---sensor-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "https://api.raupulus.dev/api/v2/weather-stations/564/temperatures|humidities|pressures|lights|winds|wind-directions|rains|eco2-readings|tvoc-readings|air-qualities|lightnings" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"hardware_device_id\": 16,
    \"readings\": [
        []
    ]
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/weather-stations/564/temperatures|humidities|pressures|lights|winds|wind-directions|rains|eco2-readings|tvoc-readings|air-qualities|lightnings"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "hardware_device_id": 16,
    "readings": [
        []
    ]
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v2-weather-stations--station---sensor-">
</span>
<span id="execution-results-POSTapi-v2-weather-stations--station---sensor-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v2-weather-stations--station---sensor-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v2-weather-stations--station---sensor-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v2-weather-stations--station---sensor-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v2-weather-stations--station---sensor-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v2-weather-stations--station---sensor-" data-method="POST"
      data-path="api/v2/weather-stations/{station}/{sensor}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v2-weather-stations--station---sensor-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v2-weather-stations--station---sensor-"
                    onclick="tryItOut('POSTapi-v2-weather-stations--station---sensor-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v2-weather-stations--station---sensor-"
                    onclick="cancelTryOut('POSTapi-v2-weather-stations--station---sensor-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v2-weather-stations--station---sensor-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v2/weather-stations/{station}/{sensor}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v2-weather-stations--station---sensor-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v2-weather-stations--station---sensor-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>station</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="station"                data-endpoint="POSTapi-v2-weather-stations--station---sensor-"
               value="564"
               data-component="url">
    <br>
<p>Example: <code>564</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>sensor</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="sensor"                data-endpoint="POSTapi-v2-weather-stations--station---sensor-"
               value="temperatures|humidities|pressures|lights|winds|wind-directions|rains|eco2-readings|tvoc-readings|air-qualities|lightnings"
               data-component="url">
    <br>
<p>Example: <code>temperatures|humidities|pressures|lights|winds|wind-directions|rains|eco2-readings|tvoc-readings|air-qualities|lightnings</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>hardware_device_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="hardware_device_id"                data-endpoint="POSTapi-v2-weather-stations--station---sensor-"
               value="16"
               data-component="body">
    <br>
<p>Must match an existing stored value. Example: <code>16</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>hardware_device_info</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="hardware_device_info"                data-endpoint="POSTapi-v2-weather-stations--station---sensor-"
               value=""
               data-component="body">
    <br>

        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>readings</code></b>&nbsp;&nbsp;
<small>object[]</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="readings[0]"                data-endpoint="POSTapi-v2-weather-stations--station---sensor-"
               data-component="body">
        <input type="text" style="display: none"
               name="readings[1]"                data-endpoint="POSTapi-v2-weather-stations--station---sensor-"
               data-component="body">
    <br>

        </div>
        </form>

                    <h2 id="endpoints-GETapi-v2-weather-station-official-cities--id-">Parte meteorológico y tabla de mareas para una ciudad/municipio.</h2>

<p>
</p>



<span id="example-requests-GETapi-v2-weather-station-official-cities--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "https://api.raupulus.dev/api/v2/weather-station-official/cities/architecto?sections[]=maritime" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/weather-station-official/cities/architecto"
);

const params = {
    "sections[0]": "maritime",
};
Object.keys(params)
    .forEach(key =&gt; url.searchParams.append(key, params[key]));

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-weather-station-official-cities--id-">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
content-language: en
vary: Accept-Language, Origin
x-content-type-options: nosniff
x-frame-options: SAMEORIGIN
referrer-policy: strict-origin-when-cross-origin
permissions-policy: accelerometer=(), camera=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), payment=(), usb=()
cross-origin-opener-policy: same-origin
content-security-policy: default-src &#039;self&#039;; script-src &#039;self&#039; &#039;unsafe-inline&#039; &#039;unsafe-eval&#039;; worker-src &#039;self&#039; blob:; style-src &#039;self&#039; &#039;unsafe-inline&#039; https://fonts.googleapis.com; img-src &#039;self&#039; data: blob: https://tile.openstreetmap.org https://*.tile.openstreetmap.org https://i.ytimg.com; font-src &#039;self&#039; data: https://fonts.gstatic.com; connect-src &#039;self&#039; ws: wss:; frame-src &#039;self&#039; https://www.youtube-nocookie.com; object-src &#039;none&#039;; base-uri &#039;self&#039;; form-action &#039;self&#039;; frame-ancestors &#039;self&#039;
cross-origin-resource-policy: cross-origin
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Unauthenticated&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v2-weather-station-official-cities--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v2-weather-station-official-cities--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-weather-station-official-cities--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-weather-station-official-cities--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-weather-station-official-cities--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v2-weather-station-official-cities--id-" data-method="GET"
      data-path="api/v2/weather-station-official/cities/{id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v2-weather-station-official-cities--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-weather-station-official-cities--id-"
                    onclick="tryItOut('GETapi-v2-weather-station-official-cities--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-weather-station-official-cities--id-"
                    onclick="cancelTryOut('GETapi-v2-weather-station-official-cities--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-weather-station-official-cities--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/weather-station-official/cities/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v2-weather-station-official-cities--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v2-weather-station-official-cities--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="GETapi-v2-weather-station-official-cities--id-"
               value="architecto"
               data-component="url">
    <br>
<p>The ID of the city. Example: <code>architecto</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>city</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="city"                data-endpoint="GETapi-v2-weather-station-official-cities--id-"
               value="chipiona"
               data-component="url">
    <br>
<p>Slug del municipio soportado. Example: <code>chipiona</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>sections</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="sections[0]"                data-endpoint="GETapi-v2-weather-station-official-cities--id-"
               data-component="query">
        <input type="text" style="display: none"
               name="sections[1]"                data-endpoint="GETapi-v2-weather-station-official-cities--id-"
               data-component="query">
    <br>

Must be one of:
<ul style="list-style-type: square;"><li><code>weather</code></li> <li><code>observation</code></li> <li><code>warnings</code></li> <li><code>daily_forecast</code></li> <li><code>hourly_forecast</code></li> <li><code>maritime</code></li> <li><code>tides</code></li> <li><code>narrative</code></li> <li><code>earthquakes</code></li> <li><code>attribution</code></li></ul>
            </div>
                </form>

                    <h2 id="endpoints-GETapi-v2-weather-station-official-earthquakes">Listado paginado de terremotos almacenados desde el IGN con filtros por
provincia, nivel de alerta (`low|medium|high`), magnitud, fechas y radio.</h2>

<p>
</p>



<span id="example-requests-GETapi-v2-weather-station-official-earthquakes">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "https://api.raupulus.dev/api/v2/weather-station-official/earthquakes?province=cadiz&amp;alert_level[]=medium&amp;min_alert_level=medium&amp;min_magnitude=2.5&amp;max_magnitude=6&amp;offshore=1&amp;felt_only=&amp;days=10&amp;from=2026-12-01&amp;to=2026-12-31&amp;lat=36.7371&amp;lon=-6.4348&amp;radius_km=120&amp;sort=-occurred_at&amp;page=1&amp;per_page=25" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/weather-station-official/earthquakes"
);

const params = {
    "province": "cadiz",
    "alert_level[0]": "medium",
    "min_alert_level": "medium",
    "min_magnitude": "2.5",
    "max_magnitude": "6",
    "offshore": "1",
    "felt_only": "0",
    "days": "10",
    "from": "2026-12-01",
    "to": "2026-12-31",
    "lat": "36.7371",
    "lon": "-6.4348",
    "radius_km": "120",
    "sort": "-occurred_at",
    "page": "1",
    "per_page": "25",
};
Object.keys(params)
    .forEach(key =&gt; url.searchParams.append(key, params[key]));

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-weather-station-official-earthquakes">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
content-language: en
vary: Accept-Language, Origin
x-content-type-options: nosniff
x-frame-options: SAMEORIGIN
referrer-policy: strict-origin-when-cross-origin
permissions-policy: accelerometer=(), camera=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), payment=(), usb=()
cross-origin-opener-policy: same-origin
content-security-policy: default-src &#039;self&#039;; script-src &#039;self&#039; &#039;unsafe-inline&#039; &#039;unsafe-eval&#039;; worker-src &#039;self&#039; blob:; style-src &#039;self&#039; &#039;unsafe-inline&#039; https://fonts.googleapis.com; img-src &#039;self&#039; data: blob: https://tile.openstreetmap.org https://*.tile.openstreetmap.org https://i.ytimg.com; font-src &#039;self&#039; data: https://fonts.gstatic.com; connect-src &#039;self&#039; ws: wss:; frame-src &#039;self&#039; https://www.youtube-nocookie.com; object-src &#039;none&#039;; base-uri &#039;self&#039;; form-action &#039;self&#039;; frame-ancestors &#039;self&#039;
cross-origin-resource-policy: cross-origin
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Unauthenticated&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v2-weather-station-official-earthquakes" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v2-weather-station-official-earthquakes"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-weather-station-official-earthquakes"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-weather-station-official-earthquakes" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-weather-station-official-earthquakes">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v2-weather-station-official-earthquakes" data-method="GET"
      data-path="api/v2/weather-station-official/earthquakes"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v2-weather-station-official-earthquakes', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-weather-station-official-earthquakes"
                    onclick="tryItOut('GETapi-v2-weather-station-official-earthquakes');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-weather-station-official-earthquakes"
                    onclick="cancelTryOut('GETapi-v2-weather-station-official-earthquakes');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-weather-station-official-earthquakes"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/weather-station-official/earthquakes</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v2-weather-station-official-earthquakes"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v2-weather-station-official-earthquakes"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>province</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="province"                data-endpoint="GETapi-v2-weather-station-official-earthquakes"
               value="cadiz"
               data-component="query">
    <br>
<p>Slug, nombre o código INE de la provincia (ej. cadiz, granada, 11). Must not be greater than 64 characters. Example: <code>cadiz</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>alert_level</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="alert_level[0]"                data-endpoint="GETapi-v2-weather-station-official-earthquakes"
               data-component="query">
        <input type="text" style="display: none"
               name="alert_level[1]"                data-endpoint="GETapi-v2-weather-station-official-earthquakes"
               data-component="query">
    <br>

Must be one of:
<ul style="list-style-type: square;"><li><code>low</code></li> <li><code>medium</code></li> <li><code>high</code></li></ul>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>min_alert_level</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="min_alert_level"                data-endpoint="GETapi-v2-weather-station-official-earthquakes"
               value="medium"
               data-component="query">
    <br>
<p>Nivel mínimo de alerta inclusivo (low, medium o high). Example: <code>medium</code></p>
Must be one of:
<ul style="list-style-type: square;"><li><code>low</code></li> <li><code>medium</code></li> <li><code>high</code></li></ul>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>min_magnitude</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="min_magnitude"                data-endpoint="GETapi-v2-weather-station-official-earthquakes"
               value="2.5"
               data-component="query">
    <br>
<p>Magnitud mínima inclusiva (0–10). Must be at least 0. Must not be greater than 10. Example: <code>2.5</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>max_magnitude</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="max_magnitude"                data-endpoint="GETapi-v2-weather-station-official-earthquakes"
               value="6"
               data-component="query">
    <br>
<p>Magnitud máxima inclusiva (0–10). Must be at least 0. Must not be greater than 10. Example: <code>6</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>offshore</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="GETapi-v2-weather-station-official-earthquakes" style="display: none">
            <input type="radio" name="offshore"
                   value="1"
                   data-endpoint="GETapi-v2-weather-station-official-earthquakes"
                   data-component="query"             >
            <code>true</code>
        </label>
        <label data-endpoint="GETapi-v2-weather-station-official-earthquakes" style="display: none">
            <input type="radio" name="offshore"
                   value="0"
                   data-endpoint="GETapi-v2-weather-station-official-earthquakes"
                   data-component="query"             >
            <code>false</code>
        </label>
    <br>
<p>Filtra terremotos marítimos (true) o terrestres (false). Example: <code>true</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>felt_only</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="GETapi-v2-weather-station-official-earthquakes" style="display: none">
            <input type="radio" name="felt_only"
                   value="1"
                   data-endpoint="GETapi-v2-weather-station-official-earthquakes"
                   data-component="query"             >
            <code>true</code>
        </label>
        <label data-endpoint="GETapi-v2-weather-station-official-earthquakes" style="display: none">
            <input type="radio" name="felt_only"
                   value="0"
                   data-endpoint="GETapi-v2-weather-station-official-earthquakes"
                   data-component="query"             >
            <code>false</code>
        </label>
    <br>
<p>Si es true, devuelve solo sismos con intensidad percibida por la población. Example: <code>false</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>days</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="days"                data-endpoint="GETapi-v2-weather-station-official-earthquakes"
               value="10"
               data-component="query">
    <br>
<p>Limita los resultados a los últimos N días desde el momento actual (UTC). Must be at least 1. Must not be greater than 3650. Example: <code>10</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>from</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="from"                data-endpoint="GETapi-v2-weather-station-official-earthquakes"
               value="2026-12-01"
               data-component="query">
    <br>
<p>Fecha/hora mínima de origen del terremoto (ISO 8601 o YYYY-MM-DD). Must be a valid date. Example: <code>2026-12-01</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>to</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="to"                data-endpoint="GETapi-v2-weather-station-official-earthquakes"
               value="2026-12-31"
               data-component="query">
    <br>
<p>Fecha/hora máxima de origen del terremoto (ISO 8601 o YYYY-MM-DD). Must be a valid date. Must be a date after or equal to <code>from</code>. Example: <code>2026-12-31</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>lat</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="lat"                data-endpoint="GETapi-v2-weather-station-official-earthquakes"
               value="36.7371"
               data-component="query">
    <br>
<p>Latitud del punto de referencia para filtro por radio (requiere lon y radius_km). This field is required when <code>lon</code> or <code>radius_km</code> is present. Must be between -90 and 90. Example: <code>36.7371</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>lon</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="lon"                data-endpoint="GETapi-v2-weather-station-official-earthquakes"
               value="-6.4348"
               data-component="query">
    <br>
<p>Longitud del punto de referencia para filtro por radio (requiere lat y radius_km). This field is required when <code>lat</code> or <code>radius_km</code> is present. Must be between -180 and 180. Example: <code>-6.4348</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>radius_km</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="radius_km"                data-endpoint="GETapi-v2-weather-station-official-earthquakes"
               value="120"
               data-component="query">
    <br>
<p>Radio en kilómetros alrededor de (lat, lon) (1–1000). This field is required when <code>lat</code> or <code>lon</code> is present. Must be at least 1. Must not be greater than 1000. Example: <code>120</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>sort</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="sort"                data-endpoint="GETapi-v2-weather-station-official-earthquakes"
               value="-occurred_at"
               data-component="query">
    <br>
<p>Ordenación: -occurred_at (defecto), occurred_at, -magnitude o magnitude. Example: <code>-occurred_at</code></p>
Must be one of:
<ul style="list-style-type: square;"><li><code>-occurred_at</code></li> <li><code>occurred_at</code></li> <li><code>-magnitude</code></li> <li><code>magnitude</code></li></ul>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>page</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="page"                data-endpoint="GETapi-v2-weather-station-official-earthquakes"
               value="1"
               data-component="query">
    <br>
<p>Número de página. Must be at least 1. Must not be greater than 100000. Example: <code>1</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>per_page</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="per_page"                data-endpoint="GETapi-v2-weather-station-official-earthquakes"
               value="25"
               data-component="query">
    <br>
<p>Resultados por página (1–100, por defecto 25). Must be at least 1. Must not be greater than 100. Example: <code>25</code></p>
            </div>
                </form>

                    <h2 id="endpoints-GETapi-v2-weather-station-official-earthquakes--eventId-">Detalle de un terremoto concreto por su identificador oficial del IGN (`evid`).</h2>

<p>
</p>



<span id="example-requests-GETapi-v2-weather-station-official-earthquakes--eventId-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "https://api.raupulus.dev/api/v2/weather-station-official/earthquakes/es2026yrcdx" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/weather-station-official/earthquakes/es2026yrcdx"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-weather-station-official-earthquakes--eventId-">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
content-language: en
vary: Accept-Language, Origin
x-content-type-options: nosniff
x-frame-options: SAMEORIGIN
referrer-policy: strict-origin-when-cross-origin
permissions-policy: accelerometer=(), camera=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), payment=(), usb=()
cross-origin-opener-policy: same-origin
content-security-policy: default-src &#039;self&#039;; script-src &#039;self&#039; &#039;unsafe-inline&#039; &#039;unsafe-eval&#039;; worker-src &#039;self&#039; blob:; style-src &#039;self&#039; &#039;unsafe-inline&#039; https://fonts.googleapis.com; img-src &#039;self&#039; data: blob: https://tile.openstreetmap.org https://*.tile.openstreetmap.org https://i.ytimg.com; font-src &#039;self&#039; data: https://fonts.gstatic.com; connect-src &#039;self&#039; ws: wss:; frame-src &#039;self&#039; https://www.youtube-nocookie.com; object-src &#039;none&#039;; base-uri &#039;self&#039;; form-action &#039;self&#039;; frame-ancestors &#039;self&#039;
cross-origin-resource-policy: cross-origin
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Unauthenticated&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v2-weather-station-official-earthquakes--eventId-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v2-weather-station-official-earthquakes--eventId-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-weather-station-official-earthquakes--eventId-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-weather-station-official-earthquakes--eventId-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-weather-station-official-earthquakes--eventId-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v2-weather-station-official-earthquakes--eventId-" data-method="GET"
      data-path="api/v2/weather-station-official/earthquakes/{eventId}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v2-weather-station-official-earthquakes--eventId-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-weather-station-official-earthquakes--eventId-"
                    onclick="tryItOut('GETapi-v2-weather-station-official-earthquakes--eventId-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-weather-station-official-earthquakes--eventId-"
                    onclick="cancelTryOut('GETapi-v2-weather-station-official-earthquakes--eventId-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-weather-station-official-earthquakes--eventId-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/weather-station-official/earthquakes/{eventId}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v2-weather-station-official-earthquakes--eventId-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v2-weather-station-official-earthquakes--eventId-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>eventId</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="eventId"                data-endpoint="GETapi-v2-weather-station-official-earthquakes--eventId-"
               value="es2026yrcdx"
               data-component="url">
    <br>
<p>Identificador oficial del evento en el IGN. Example: <code>es2026yrcdx</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-GETapi-v2-weather-station-official-provinces-narratives">Colección paginada de predicciones narrativas oficiales para las 8
provincias de Andalucía.</h2>

<p>
</p>



<span id="example-requests-GETapi-v2-weather-station-official-provinces-narratives">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "https://api.raupulus.dev/api/v2/weather-station-official/provinces/narratives?page=1&amp;per_page=25" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/weather-station-official/provinces/narratives"
);

const params = {
    "page": "1",
    "per_page": "25",
};
Object.keys(params)
    .forEach(key =&gt; url.searchParams.append(key, params[key]));

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-weather-station-official-provinces-narratives">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
content-language: en
vary: Accept-Language, Origin
x-content-type-options: nosniff
x-frame-options: SAMEORIGIN
referrer-policy: strict-origin-when-cross-origin
permissions-policy: accelerometer=(), camera=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), payment=(), usb=()
cross-origin-opener-policy: same-origin
content-security-policy: default-src &#039;self&#039;; script-src &#039;self&#039; &#039;unsafe-inline&#039; &#039;unsafe-eval&#039;; worker-src &#039;self&#039; blob:; style-src &#039;self&#039; &#039;unsafe-inline&#039; https://fonts.googleapis.com; img-src &#039;self&#039; data: blob: https://tile.openstreetmap.org https://*.tile.openstreetmap.org https://i.ytimg.com; font-src &#039;self&#039; data: https://fonts.gstatic.com; connect-src &#039;self&#039; ws: wss:; frame-src &#039;self&#039; https://www.youtube-nocookie.com; object-src &#039;none&#039;; base-uri &#039;self&#039;; form-action &#039;self&#039;; frame-ancestors &#039;self&#039;
cross-origin-resource-policy: cross-origin
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Unauthenticated&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v2-weather-station-official-provinces-narratives" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v2-weather-station-official-provinces-narratives"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-weather-station-official-provinces-narratives"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-weather-station-official-provinces-narratives" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-weather-station-official-provinces-narratives">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v2-weather-station-official-provinces-narratives" data-method="GET"
      data-path="api/v2/weather-station-official/provinces/narratives"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v2-weather-station-official-provinces-narratives', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-weather-station-official-provinces-narratives"
                    onclick="tryItOut('GETapi-v2-weather-station-official-provinces-narratives');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-weather-station-official-provinces-narratives"
                    onclick="cancelTryOut('GETapi-v2-weather-station-official-provinces-narratives');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-weather-station-official-provinces-narratives"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/weather-station-official/provinces/narratives</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v2-weather-station-official-provinces-narratives"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v2-weather-station-official-provinces-narratives"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>page</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="page"                data-endpoint="GETapi-v2-weather-station-official-provinces-narratives"
               value="1"
               data-component="query">
    <br>
<p>Número de página (entre 1 y 1000). Must be at least 1. Must not be greater than 1000. Example: <code>1</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>per_page</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="per_page"                data-endpoint="GETapi-v2-weather-station-official-provinces-narratives"
               value="25"
               data-component="query">
    <br>
<p>Elementos por página (entre 1 y 100, por defecto 25). Must be at least 1. Must not be greater than 100. Example: <code>25</code></p>
            </div>
                </form>

                    <h2 id="endpoints-GETapi-v2-weather-station-official-provinces--province_id--narrative">Predicción narrativa oficial en texto plano de AEMET para una de las
8 provincias de Andalucía.</h2>

<p>
</p>



<span id="example-requests-GETapi-v2-weather-station-official-provinces--province_id--narrative">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "https://api.raupulus.dev/api/v2/weather-station-official/provinces/architecto/narrative" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/weather-station-official/provinces/architecto/narrative"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-weather-station-official-provinces--province_id--narrative">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
content-language: en
vary: Accept-Language, Origin
x-content-type-options: nosniff
x-frame-options: SAMEORIGIN
referrer-policy: strict-origin-when-cross-origin
permissions-policy: accelerometer=(), camera=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), payment=(), usb=()
cross-origin-opener-policy: same-origin
content-security-policy: default-src &#039;self&#039;; script-src &#039;self&#039; &#039;unsafe-inline&#039; &#039;unsafe-eval&#039;; worker-src &#039;self&#039; blob:; style-src &#039;self&#039; &#039;unsafe-inline&#039; https://fonts.googleapis.com; img-src &#039;self&#039; data: blob: https://tile.openstreetmap.org https://*.tile.openstreetmap.org https://i.ytimg.com; font-src &#039;self&#039; data: https://fonts.gstatic.com; connect-src &#039;self&#039; ws: wss:; frame-src &#039;self&#039; https://www.youtube-nocookie.com; object-src &#039;none&#039;; base-uri &#039;self&#039;; form-action &#039;self&#039;; frame-ancestors &#039;self&#039;
cross-origin-resource-policy: cross-origin
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Unauthenticated&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v2-weather-station-official-provinces--province_id--narrative" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v2-weather-station-official-provinces--province_id--narrative"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-weather-station-official-provinces--province_id--narrative"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-weather-station-official-provinces--province_id--narrative" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-weather-station-official-provinces--province_id--narrative">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v2-weather-station-official-provinces--province_id--narrative" data-method="GET"
      data-path="api/v2/weather-station-official/provinces/{province_id}/narrative"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v2-weather-station-official-provinces--province_id--narrative', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-weather-station-official-provinces--province_id--narrative"
                    onclick="tryItOut('GETapi-v2-weather-station-official-provinces--province_id--narrative');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-weather-station-official-provinces--province_id--narrative"
                    onclick="cancelTryOut('GETapi-v2-weather-station-official-provinces--province_id--narrative');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-weather-station-official-provinces--province_id--narrative"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/weather-station-official/provinces/{province_id}/narrative</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v2-weather-station-official-provinces--province_id--narrative"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v2-weather-station-official-provinces--province_id--narrative"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>province_id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="province_id"                data-endpoint="GETapi-v2-weather-station-official-provinces--province_id--narrative"
               value="architecto"
               data-component="url">
    <br>
<p>The ID of the province. Example: <code>architecto</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>province</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="province"                data-endpoint="GETapi-v2-weather-station-official-provinces--province_id--narrative"
               value="sevilla"
               data-component="url">
    <br>
<p>Slug, nombre o código INE de una provincia andaluza. Example: <code>sevilla</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-GETapi-v2-weather-station-official-provinces--province_id--earthquakes">Listado paginado de terremotos (terrestres y marítimos cercanos) que
afectan a una provincia configurada (Andalucía por defecto).</h2>

<p>
</p>



<span id="example-requests-GETapi-v2-weather-station-official-provinces--province_id--earthquakes">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "https://api.raupulus.dev/api/v2/weather-station-official/provinces/architecto/earthquakes?province=cadiz&amp;alert_level[]=low&amp;min_alert_level=medium&amp;min_magnitude=2.5&amp;max_magnitude=6&amp;offshore=1&amp;felt_only=&amp;days=10&amp;from=2026-12-01&amp;to=2026-12-31&amp;lat=36.7371&amp;lon=-6.4348&amp;radius_km=120&amp;sort=-occurred_at&amp;page=1&amp;per_page=25" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/weather-station-official/provinces/architecto/earthquakes"
);

const params = {
    "province": "cadiz",
    "alert_level[0]": "low",
    "min_alert_level": "medium",
    "min_magnitude": "2.5",
    "max_magnitude": "6",
    "offshore": "1",
    "felt_only": "0",
    "days": "10",
    "from": "2026-12-01",
    "to": "2026-12-31",
    "lat": "36.7371",
    "lon": "-6.4348",
    "radius_km": "120",
    "sort": "-occurred_at",
    "page": "1",
    "per_page": "25",
};
Object.keys(params)
    .forEach(key =&gt; url.searchParams.append(key, params[key]));

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-weather-station-official-provinces--province_id--earthquakes">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
content-language: en
vary: Accept-Language, Origin
x-content-type-options: nosniff
x-frame-options: SAMEORIGIN
referrer-policy: strict-origin-when-cross-origin
permissions-policy: accelerometer=(), camera=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), payment=(), usb=()
cross-origin-opener-policy: same-origin
content-security-policy: default-src &#039;self&#039;; script-src &#039;self&#039; &#039;unsafe-inline&#039; &#039;unsafe-eval&#039;; worker-src &#039;self&#039; blob:; style-src &#039;self&#039; &#039;unsafe-inline&#039; https://fonts.googleapis.com; img-src &#039;self&#039; data: blob: https://tile.openstreetmap.org https://*.tile.openstreetmap.org https://i.ytimg.com; font-src &#039;self&#039; data: https://fonts.gstatic.com; connect-src &#039;self&#039; ws: wss:; frame-src &#039;self&#039; https://www.youtube-nocookie.com; object-src &#039;none&#039;; base-uri &#039;self&#039;; form-action &#039;self&#039;; frame-ancestors &#039;self&#039;
cross-origin-resource-policy: cross-origin
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Unauthenticated&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v2-weather-station-official-provinces--province_id--earthquakes" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v2-weather-station-official-provinces--province_id--earthquakes"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-weather-station-official-provinces--province_id--earthquakes"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-weather-station-official-provinces--province_id--earthquakes" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-weather-station-official-provinces--province_id--earthquakes">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v2-weather-station-official-provinces--province_id--earthquakes" data-method="GET"
      data-path="api/v2/weather-station-official/provinces/{province_id}/earthquakes"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v2-weather-station-official-provinces--province_id--earthquakes', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-weather-station-official-provinces--province_id--earthquakes"
                    onclick="tryItOut('GETapi-v2-weather-station-official-provinces--province_id--earthquakes');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-weather-station-official-provinces--province_id--earthquakes"
                    onclick="cancelTryOut('GETapi-v2-weather-station-official-provinces--province_id--earthquakes');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-weather-station-official-provinces--province_id--earthquakes"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/weather-station-official/provinces/{province_id}/earthquakes</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v2-weather-station-official-provinces--province_id--earthquakes"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v2-weather-station-official-provinces--province_id--earthquakes"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>province_id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="province_id"                data-endpoint="GETapi-v2-weather-station-official-provinces--province_id--earthquakes"
               value="architecto"
               data-component="url">
    <br>
<p>The ID of the province. Example: <code>architecto</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>province</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="province"                data-endpoint="GETapi-v2-weather-station-official-provinces--province_id--earthquakes"
               value="cadiz"
               data-component="url">
    <br>
<p>Slug, nombre o código INE de la provincia (ej. cadiz, granada, 11). Example: <code>cadiz</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>province</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="province"                data-endpoint="GETapi-v2-weather-station-official-provinces--province_id--earthquakes"
               value="cadiz"
               data-component="query">
    <br>
<p>Slug, nombre o código INE de la provincia (ej. cadiz, granada, 11). Must not be greater than 64 characters. Example: <code>cadiz</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>alert_level</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="alert_level[0]"                data-endpoint="GETapi-v2-weather-station-official-provinces--province_id--earthquakes"
               data-component="query">
        <input type="text" style="display: none"
               name="alert_level[1]"                data-endpoint="GETapi-v2-weather-station-official-provinces--province_id--earthquakes"
               data-component="query">
    <br>

Must be one of:
<ul style="list-style-type: square;"><li><code>low</code></li> <li><code>medium</code></li> <li><code>high</code></li></ul>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>min_alert_level</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="min_alert_level"                data-endpoint="GETapi-v2-weather-station-official-provinces--province_id--earthquakes"
               value="medium"
               data-component="query">
    <br>
<p>Nivel mínimo de alerta inclusivo (low, medium o high). Example: <code>medium</code></p>
Must be one of:
<ul style="list-style-type: square;"><li><code>low</code></li> <li><code>medium</code></li> <li><code>high</code></li></ul>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>min_magnitude</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="min_magnitude"                data-endpoint="GETapi-v2-weather-station-official-provinces--province_id--earthquakes"
               value="2.5"
               data-component="query">
    <br>
<p>Magnitud mínima inclusiva (0–10). Must be at least 0. Must not be greater than 10. Example: <code>2.5</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>max_magnitude</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="max_magnitude"                data-endpoint="GETapi-v2-weather-station-official-provinces--province_id--earthquakes"
               value="6"
               data-component="query">
    <br>
<p>Magnitud máxima inclusiva (0–10). Must be at least 0. Must not be greater than 10. Example: <code>6</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>offshore</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="GETapi-v2-weather-station-official-provinces--province_id--earthquakes" style="display: none">
            <input type="radio" name="offshore"
                   value="1"
                   data-endpoint="GETapi-v2-weather-station-official-provinces--province_id--earthquakes"
                   data-component="query"             >
            <code>true</code>
        </label>
        <label data-endpoint="GETapi-v2-weather-station-official-provinces--province_id--earthquakes" style="display: none">
            <input type="radio" name="offshore"
                   value="0"
                   data-endpoint="GETapi-v2-weather-station-official-provinces--province_id--earthquakes"
                   data-component="query"             >
            <code>false</code>
        </label>
    <br>
<p>Filtra terremotos marítimos (true) o terrestres (false). Example: <code>true</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>felt_only</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="GETapi-v2-weather-station-official-provinces--province_id--earthquakes" style="display: none">
            <input type="radio" name="felt_only"
                   value="1"
                   data-endpoint="GETapi-v2-weather-station-official-provinces--province_id--earthquakes"
                   data-component="query"             >
            <code>true</code>
        </label>
        <label data-endpoint="GETapi-v2-weather-station-official-provinces--province_id--earthquakes" style="display: none">
            <input type="radio" name="felt_only"
                   value="0"
                   data-endpoint="GETapi-v2-weather-station-official-provinces--province_id--earthquakes"
                   data-component="query"             >
            <code>false</code>
        </label>
    <br>
<p>Si es true, devuelve solo sismos con intensidad percibida por la población. Example: <code>false</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>days</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="days"                data-endpoint="GETapi-v2-weather-station-official-provinces--province_id--earthquakes"
               value="10"
               data-component="query">
    <br>
<p>Limita los resultados a los últimos N días desde el momento actual (UTC). Must be at least 1. Must not be greater than 3650. Example: <code>10</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>from</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="from"                data-endpoint="GETapi-v2-weather-station-official-provinces--province_id--earthquakes"
               value="2026-12-01"
               data-component="query">
    <br>
<p>Fecha/hora mínima de origen del terremoto (ISO 8601 o YYYY-MM-DD). Must be a valid date. Example: <code>2026-12-01</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>to</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="to"                data-endpoint="GETapi-v2-weather-station-official-provinces--province_id--earthquakes"
               value="2026-12-31"
               data-component="query">
    <br>
<p>Fecha/hora máxima de origen del terremoto (ISO 8601 o YYYY-MM-DD). Must be a valid date. Must be a date after or equal to <code>from</code>. Example: <code>2026-12-31</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>lat</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="lat"                data-endpoint="GETapi-v2-weather-station-official-provinces--province_id--earthquakes"
               value="36.7371"
               data-component="query">
    <br>
<p>Latitud del punto de referencia para filtro por radio (requiere lon y radius_km). This field is required when <code>lon</code> or <code>radius_km</code> is present. Must be between -90 and 90. Example: <code>36.7371</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>lon</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="lon"                data-endpoint="GETapi-v2-weather-station-official-provinces--province_id--earthquakes"
               value="-6.4348"
               data-component="query">
    <br>
<p>Longitud del punto de referencia para filtro por radio (requiere lat y radius_km). This field is required when <code>lat</code> or <code>radius_km</code> is present. Must be between -180 and 180. Example: <code>-6.4348</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>radius_km</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="radius_km"                data-endpoint="GETapi-v2-weather-station-official-provinces--province_id--earthquakes"
               value="120"
               data-component="query">
    <br>
<p>Radio en kilómetros alrededor de (lat, lon) (1–1000). This field is required when <code>lat</code> or <code>lon</code> is present. Must be at least 1. Must not be greater than 1000. Example: <code>120</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>sort</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="sort"                data-endpoint="GETapi-v2-weather-station-official-provinces--province_id--earthquakes"
               value="-occurred_at"
               data-component="query">
    <br>
<p>Ordenación: -occurred_at (defecto), occurred_at, -magnitude o magnitude. Example: <code>-occurred_at</code></p>
Must be one of:
<ul style="list-style-type: square;"><li><code>-occurred_at</code></li> <li><code>occurred_at</code></li> <li><code>-magnitude</code></li> <li><code>magnitude</code></li></ul>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>page</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="page"                data-endpoint="GETapi-v2-weather-station-official-provinces--province_id--earthquakes"
               value="1"
               data-component="query">
    <br>
<p>Número de página. Must be at least 1. Must not be greater than 100000. Example: <code>1</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>per_page</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="per_page"                data-endpoint="GETapi-v2-weather-station-official-provinces--province_id--earthquakes"
               value="25"
               data-component="query">
    <br>
<p>Resultados por página (1–100, por defecto 25). Must be at least 1. Must not be greater than 100. Example: <code>25</code></p>
            </div>
                </form>

                    <h2 id="endpoints-GETapi-v2-weather-station-official-provinces--id-">Parte meteorológico y tabla de mareas para una provincia.</h2>

<p>
</p>



<span id="example-requests-GETapi-v2-weather-station-official-provinces--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "https://api.raupulus.dev/api/v2/weather-station-official/provinces/architecto?sections[]=attribution" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/weather-station-official/provinces/architecto"
);

const params = {
    "sections[0]": "attribution",
};
Object.keys(params)
    .forEach(key =&gt; url.searchParams.append(key, params[key]));

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-weather-station-official-provinces--id-">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
content-language: en
vary: Accept-Language, Origin
x-content-type-options: nosniff
x-frame-options: SAMEORIGIN
referrer-policy: strict-origin-when-cross-origin
permissions-policy: accelerometer=(), camera=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), payment=(), usb=()
cross-origin-opener-policy: same-origin
content-security-policy: default-src &#039;self&#039;; script-src &#039;self&#039; &#039;unsafe-inline&#039; &#039;unsafe-eval&#039;; worker-src &#039;self&#039; blob:; style-src &#039;self&#039; &#039;unsafe-inline&#039; https://fonts.googleapis.com; img-src &#039;self&#039; data: blob: https://tile.openstreetmap.org https://*.tile.openstreetmap.org https://i.ytimg.com; font-src &#039;self&#039; data: https://fonts.gstatic.com; connect-src &#039;self&#039; ws: wss:; frame-src &#039;self&#039; https://www.youtube-nocookie.com; object-src &#039;none&#039;; base-uri &#039;self&#039;; form-action &#039;self&#039;; frame-ancestors &#039;self&#039;
cross-origin-resource-policy: cross-origin
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Unauthenticated&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v2-weather-station-official-provinces--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v2-weather-station-official-provinces--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-weather-station-official-provinces--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-weather-station-official-provinces--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-weather-station-official-provinces--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v2-weather-station-official-provinces--id-" data-method="GET"
      data-path="api/v2/weather-station-official/provinces/{id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v2-weather-station-official-provinces--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-weather-station-official-provinces--id-"
                    onclick="tryItOut('GETapi-v2-weather-station-official-provinces--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-weather-station-official-provinces--id-"
                    onclick="cancelTryOut('GETapi-v2-weather-station-official-provinces--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-weather-station-official-provinces--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/weather-station-official/provinces/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v2-weather-station-official-provinces--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v2-weather-station-official-provinces--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="GETapi-v2-weather-station-official-provinces--id-"
               value="architecto"
               data-component="url">
    <br>
<p>The ID of the province. Example: <code>architecto</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>province</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="province"                data-endpoint="GETapi-v2-weather-station-official-provinces--id-"
               value="cadiz"
               data-component="url">
    <br>
<p>Slug de la provincia soportada (insensible a tildes). Example: <code>cadiz</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>sections</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="sections[0]"                data-endpoint="GETapi-v2-weather-station-official-provinces--id-"
               data-component="query">
        <input type="text" style="display: none"
               name="sections[1]"                data-endpoint="GETapi-v2-weather-station-official-provinces--id-"
               data-component="query">
    <br>

Must be one of:
<ul style="list-style-type: square;"><li><code>weather</code></li> <li><code>observation</code></li> <li><code>warnings</code></li> <li><code>daily_forecast</code></li> <li><code>hourly_forecast</code></li> <li><code>maritime</code></li> <li><code>tides</code></li> <li><code>narrative</code></li> <li><code>earthquakes</code></li> <li><code>attribution</code></li></ul>
            </div>
                </form>

                    <h2 id="endpoints-GETapi-v2-curriculum">Listado público. Sólo los marcados como públicos (B3).</h2>

<p>
</p>



<span id="example-requests-GETapi-v2-curriculum">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "https://api.raupulus.dev/api/v2/curriculum" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/curriculum"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-curriculum">
            <blockquote>
            <p>Example response (500):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
x-ratelimit-limit: 300
x-ratelimit-remaining: 281
content-language: en
vary: Accept-Language, Origin
x-content-type-options: nosniff
x-frame-options: SAMEORIGIN
referrer-policy: strict-origin-when-cross-origin
permissions-policy: accelerometer=(), camera=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), payment=(), usb=()
cross-origin-opener-policy: same-origin
content-security-policy: default-src &#039;self&#039;; script-src &#039;self&#039; &#039;unsafe-inline&#039; &#039;unsafe-eval&#039;; worker-src &#039;self&#039; blob:; style-src &#039;self&#039; &#039;unsafe-inline&#039; https://fonts.googleapis.com; img-src &#039;self&#039; data: blob: https://tile.openstreetmap.org https://*.tile.openstreetmap.org https://i.ytimg.com; font-src &#039;self&#039; data: https://fonts.gstatic.com; connect-src &#039;self&#039; ws: wss:; frame-src &#039;self&#039; https://www.youtube-nocookie.com; object-src &#039;none&#039;; base-uri &#039;self&#039;; form-action &#039;self&#039;; frame-ancestors &#039;self&#039;
cross-origin-resource-policy: cross-origin
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Internal server error&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v2-curriculum" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v2-curriculum"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-curriculum"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-curriculum" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-curriculum">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v2-curriculum" data-method="GET"
      data-path="api/v2/curriculum"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v2-curriculum', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-curriculum"
                    onclick="tryItOut('GETapi-v2-curriculum');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-curriculum"
                    onclick="cancelTryOut('GETapi-v2-curriculum');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-curriculum"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/curriculum</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v2-curriculum"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v2-curriculum"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-GETapi-v2-curriculum-shared--shareToken-">Un CV por su enlace privado.</h2>

<p>
</p>

<p>La respuesta lleva <code>X-Robots-Tag: noindex</code> para que no acabe en Google si
alguien pega el enlace en cualquier sitio.</p>

<span id="example-requests-GETapi-v2-curriculum-shared--shareToken-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "https://api.raupulus.dev/api/v2/curriculum/shared/922815DfBeA128EaEAaaA185508FE078BecEfbbe9F0f6b8f711a7Ab5a0b6c57D" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/curriculum/shared/922815DfBeA128EaEAaaA185508FE078BecEfbbe9F0f6b8f711a7Ab5a0b6c57D"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-curriculum-shared--shareToken-">
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
x-ratelimit-limit: 300
x-ratelimit-remaining: 280
content-language: en
vary: Accept-Language, Origin
x-content-type-options: nosniff
x-frame-options: SAMEORIGIN
referrer-policy: strict-origin-when-cross-origin
permissions-policy: accelerometer=(), camera=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), payment=(), usb=()
cross-origin-opener-policy: same-origin
content-security-policy: default-src &#039;self&#039;; script-src &#039;self&#039; &#039;unsafe-inline&#039; &#039;unsafe-eval&#039;; worker-src &#039;self&#039; blob:; style-src &#039;self&#039; &#039;unsafe-inline&#039; https://fonts.googleapis.com; img-src &#039;self&#039; data: blob: https://tile.openstreetmap.org https://*.tile.openstreetmap.org https://i.ytimg.com; font-src &#039;self&#039; data: https://fonts.gstatic.com; connect-src &#039;self&#039; ws: wss:; frame-src &#039;self&#039; https://www.youtube-nocookie.com; object-src &#039;none&#039;; base-uri &#039;self&#039;; form-action &#039;self&#039;; frame-ancestors &#039;self&#039;
cross-origin-resource-policy: cross-origin
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Curr&iacute;culum no encontrado&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v2-curriculum-shared--shareToken-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v2-curriculum-shared--shareToken-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-curriculum-shared--shareToken-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-curriculum-shared--shareToken-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-curriculum-shared--shareToken-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v2-curriculum-shared--shareToken-" data-method="GET"
      data-path="api/v2/curriculum/shared/{shareToken}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v2-curriculum-shared--shareToken-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-curriculum-shared--shareToken-"
                    onclick="tryItOut('GETapi-v2-curriculum-shared--shareToken-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-curriculum-shared--shareToken-"
                    onclick="cancelTryOut('GETapi-v2-curriculum-shared--shareToken-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-curriculum-shared--shareToken-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/curriculum/shared/{shareToken}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v2-curriculum-shared--shareToken-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v2-curriculum-shared--shareToken-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>shareToken</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="shareToken"                data-endpoint="GETapi-v2-curriculum-shared--shareToken-"
               value="922815DfBeA128EaEAaaA185508FE078BecEfbbe9F0f6b8f711a7Ab5a0b6c57D"
               data-component="url">
    <br>
<p>Example: <code>922815DfBeA128EaEAaaA185508FE078BecEfbbe9F0f6b8f711a7Ab5a0b6c57D</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-GETapi-v2-curriculum--slug-">Un CV completo por su slug. Sólo si es público.</h2>

<p>
</p>



<span id="example-requests-GETapi-v2-curriculum--slug-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "https://api.raupulus.dev/api/v2/curriculum/architecto" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/curriculum/architecto"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-curriculum--slug-">
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
x-ratelimit-limit: 300
x-ratelimit-remaining: 279
content-language: en
vary: Accept-Language, Origin
x-content-type-options: nosniff
x-frame-options: SAMEORIGIN
referrer-policy: strict-origin-when-cross-origin
permissions-policy: accelerometer=(), camera=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), payment=(), usb=()
cross-origin-opener-policy: same-origin
content-security-policy: default-src &#039;self&#039;; script-src &#039;self&#039; &#039;unsafe-inline&#039; &#039;unsafe-eval&#039;; worker-src &#039;self&#039; blob:; style-src &#039;self&#039; &#039;unsafe-inline&#039; https://fonts.googleapis.com; img-src &#039;self&#039; data: blob: https://tile.openstreetmap.org https://*.tile.openstreetmap.org https://i.ytimg.com; font-src &#039;self&#039; data: https://fonts.gstatic.com; connect-src &#039;self&#039; ws: wss:; frame-src &#039;self&#039; https://www.youtube-nocookie.com; object-src &#039;none&#039;; base-uri &#039;self&#039;; form-action &#039;self&#039;; frame-ancestors &#039;self&#039;
cross-origin-resource-policy: cross-origin
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Curr&iacute;culum no encontrado&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v2-curriculum--slug-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v2-curriculum--slug-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-curriculum--slug-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-curriculum--slug-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-curriculum--slug-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v2-curriculum--slug-" data-method="GET"
      data-path="api/v2/curriculum/{slug}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v2-curriculum--slug-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-curriculum--slug-"
                    onclick="tryItOut('GETapi-v2-curriculum--slug-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-curriculum--slug-"
                    onclick="cancelTryOut('GETapi-v2-curriculum--slug-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-curriculum--slug-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/curriculum/{slug}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v2-curriculum--slug-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v2-curriculum--slug-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>slug</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="slug"                data-endpoint="GETapi-v2-curriculum--slug-"
               value="architecto"
               data-component="url">
    <br>
<p>The slug of the curriculum. Example: <code>architecto</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-GETapi-v2-curriculum--slug---section-">Una sección concreta de un CV.</h2>

<p>
</p>



<span id="example-requests-GETapi-v2-curriculum--slug---section-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "https://api.raupulus.dev/api/v2/curriculum/architecto/experiences|educations|skills|projects|repositories|services|collaborations|hobbies|jobs" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/curriculum/architecto/experiences|educations|skills|projects|repositories|services|collaborations|hobbies|jobs"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-curriculum--slug---section-">
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
x-ratelimit-limit: 30
x-ratelimit-remaining: 25
content-language: en
vary: Accept-Language, Origin
x-content-type-options: nosniff
x-frame-options: SAMEORIGIN
referrer-policy: strict-origin-when-cross-origin
permissions-policy: accelerometer=(), camera=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), payment=(), usb=()
cross-origin-opener-policy: same-origin
content-security-policy: default-src &#039;self&#039;; script-src &#039;self&#039; &#039;unsafe-inline&#039; &#039;unsafe-eval&#039;; worker-src &#039;self&#039; blob:; style-src &#039;self&#039; &#039;unsafe-inline&#039; https://fonts.googleapis.com; img-src &#039;self&#039; data: blob: https://tile.openstreetmap.org https://*.tile.openstreetmap.org https://i.ytimg.com; font-src &#039;self&#039; data: https://fonts.gstatic.com; connect-src &#039;self&#039; ws: wss:; frame-src &#039;self&#039; https://www.youtube-nocookie.com; object-src &#039;none&#039;; base-uri &#039;self&#039;; form-action &#039;self&#039;; frame-ancestors &#039;self&#039;
cross-origin-resource-policy: cross-origin
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;API V2 - Endpoint not found&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v2-curriculum--slug---section-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v2-curriculum--slug---section-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-curriculum--slug---section-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-curriculum--slug---section-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-curriculum--slug---section-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v2-curriculum--slug---section-" data-method="GET"
      data-path="api/v2/curriculum/{slug}/{section}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v2-curriculum--slug---section-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-curriculum--slug---section-"
                    onclick="tryItOut('GETapi-v2-curriculum--slug---section-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-curriculum--slug---section-"
                    onclick="cancelTryOut('GETapi-v2-curriculum--slug---section-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-curriculum--slug---section-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/curriculum/{slug}/{section}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v2-curriculum--slug---section-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v2-curriculum--slug---section-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>slug</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="slug"                data-endpoint="GETapi-v2-curriculum--slug---section-"
               value="architecto"
               data-component="url">
    <br>
<p>The slug of the curriculum. Example: <code>architecto</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>section</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="section"                data-endpoint="GETapi-v2-curriculum--slug---section-"
               value="experiences|educations|skills|projects|repositories|services|collaborations|hobbies|jobs"
               data-component="url">
    <br>
<p>Example: <code>experiences|educations|skills|projects|repositories|services|collaborations|hobbies|jobs</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-GETapi-v2--any-">GET api/v2/{any}</h2>

<p>
</p>



<span id="example-requests-GETapi-v2--any-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "https://api.raupulus.dev/api/v2/|{+-0p" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/|{+-0p"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v2--any-">
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
x-ratelimit-limit: 30
x-ratelimit-remaining: 24
content-language: en
vary: Accept-Language, Origin
x-content-type-options: nosniff
x-frame-options: SAMEORIGIN
referrer-policy: strict-origin-when-cross-origin
permissions-policy: accelerometer=(), camera=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), payment=(), usb=()
cross-origin-opener-policy: same-origin
content-security-policy: default-src &#039;self&#039;; script-src &#039;self&#039; &#039;unsafe-inline&#039; &#039;unsafe-eval&#039;; worker-src &#039;self&#039; blob:; style-src &#039;self&#039; &#039;unsafe-inline&#039; https://fonts.googleapis.com; img-src &#039;self&#039; data: blob: https://tile.openstreetmap.org https://*.tile.openstreetmap.org https://i.ytimg.com; font-src &#039;self&#039; data: https://fonts.gstatic.com; connect-src &#039;self&#039; ws: wss:; frame-src &#039;self&#039; https://www.youtube-nocookie.com; object-src &#039;none&#039;; base-uri &#039;self&#039;; form-action &#039;self&#039;; frame-ancestors &#039;self&#039;
cross-origin-resource-policy: cross-origin
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;API V2 - Endpoint not found&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v2--any-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v2--any-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2--any-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2--any-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2--any-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v2--any-" data-method="GET"
      data-path="api/v2/{any}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v2--any-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2--any-"
                    onclick="tryItOut('GETapi-v2--any-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2--any-"
                    onclick="cancelTryOut('GETapi-v2--any-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2--any-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/{any}</code></b>
        </p>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v2/{any}</code></b>
        </p>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v2/{any}</code></b>
        </p>
            <p>
            <small class="badge badge-purple">PATCH</small>
            <b><code>api/v2/{any}</code></b>
        </p>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/v2/{any}</code></b>
        </p>
            <p>
            <small class="badge badge-grey">OPTIONS</small>
            <b><code>api/v2/{any}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v2--any-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v2--any-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>any</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="any"                data-endpoint="GETapi-v2--any-"
               value="|{+-0p"
               data-component="url">
    <br>
<p>Example: <code>|{+-0p</code></p>
            </div>
                    </form>

                <h1 id="impresoras">Impresoras</h1>

    

                                <h2 id="impresoras-GETapi-v2-printers">Listar impresoras accesibles.</h2>

<p>
</p>

<p>Devuelve una colección paginada de impresoras filtrables por estado y tipo.</p>

<span id="example-requests-GETapi-v2-printers">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "https://api.raupulus.dev/api/v2/printers" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/printers"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-printers">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
content-language: en
vary: Accept-Language, Origin
x-content-type-options: nosniff
x-frame-options: SAMEORIGIN
referrer-policy: strict-origin-when-cross-origin
permissions-policy: accelerometer=(), camera=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), payment=(), usb=()
cross-origin-opener-policy: same-origin
content-security-policy: default-src &#039;self&#039;; script-src &#039;self&#039; &#039;unsafe-inline&#039; &#039;unsafe-eval&#039;; worker-src &#039;self&#039; blob:; style-src &#039;self&#039; &#039;unsafe-inline&#039; https://fonts.googleapis.com; img-src &#039;self&#039; data: blob: https://tile.openstreetmap.org https://*.tile.openstreetmap.org https://i.ytimg.com; font-src &#039;self&#039; data: https://fonts.gstatic.com; connect-src &#039;self&#039; ws: wss:; frame-src &#039;self&#039; https://www.youtube-nocookie.com; object-src &#039;none&#039;; base-uri &#039;self&#039;; form-action &#039;self&#039;; frame-ancestors &#039;self&#039;
cross-origin-resource-policy: cross-origin
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Unauthenticated&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v2-printers" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v2-printers"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-printers"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-printers" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-printers">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v2-printers" data-method="GET"
      data-path="api/v2/printers"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v2-printers', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-printers"
                    onclick="tryItOut('GETapi-v2-printers');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-printers"
                    onclick="cancelTryOut('GETapi-v2-printers');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-printers"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/printers</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v2-printers"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v2-printers"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="impresoras-GETapi-v2-printers--id-">Ficha de una impresora física.</h2>

<p>
</p>

<p>Devuelve la configuración, formatos soportados y contador de trabajos pendientes.</p>

<span id="example-requests-GETapi-v2-printers--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "https://api.raupulus.dev/api/v2/printers/2" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/printers/2"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-printers--id-">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
content-language: en
vary: Accept-Language, Origin
x-content-type-options: nosniff
x-frame-options: SAMEORIGIN
referrer-policy: strict-origin-when-cross-origin
permissions-policy: accelerometer=(), camera=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), payment=(), usb=()
cross-origin-opener-policy: same-origin
content-security-policy: default-src &#039;self&#039;; script-src &#039;self&#039; &#039;unsafe-inline&#039; &#039;unsafe-eval&#039;; worker-src &#039;self&#039; blob:; style-src &#039;self&#039; &#039;unsafe-inline&#039; https://fonts.googleapis.com; img-src &#039;self&#039; data: blob: https://tile.openstreetmap.org https://*.tile.openstreetmap.org https://i.ytimg.com; font-src &#039;self&#039; data: https://fonts.gstatic.com; connect-src &#039;self&#039; ws: wss:; frame-src &#039;self&#039; https://www.youtube-nocookie.com; object-src &#039;none&#039;; base-uri &#039;self&#039;; form-action &#039;self&#039;; frame-ancestors &#039;self&#039;
cross-origin-resource-policy: cross-origin
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Unauthenticated&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v2-printers--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v2-printers--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-printers--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-printers--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-printers--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v2-printers--id-" data-method="GET"
      data-path="api/v2/printers/{id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v2-printers--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-printers--id-"
                    onclick="tryItOut('GETapi-v2-printers--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-printers--id-"
                    onclick="cancelTryOut('GETapi-v2-printers--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-printers--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/printers/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v2-printers--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v2-printers--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="GETapi-v2-printers--id-"
               value="2"
               data-component="url">
    <br>
<p>The ID of the printer. Example: <code>2</code></p>
            </div>
                    </form>

                    <h2 id="impresoras-GETapi-v2-printers--printer_id--jobs">Listar trabajos de una impresora.</h2>

<p>
</p>



<span id="example-requests-GETapi-v2-printers--printer_id--jobs">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "https://api.raupulus.dev/api/v2/printers/2/jobs" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/printers/2/jobs"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-printers--printer_id--jobs">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
content-language: en
vary: Accept-Language, Origin
x-content-type-options: nosniff
x-frame-options: SAMEORIGIN
referrer-policy: strict-origin-when-cross-origin
permissions-policy: accelerometer=(), camera=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), payment=(), usb=()
cross-origin-opener-policy: same-origin
content-security-policy: default-src &#039;self&#039;; script-src &#039;self&#039; &#039;unsafe-inline&#039; &#039;unsafe-eval&#039;; worker-src &#039;self&#039; blob:; style-src &#039;self&#039; &#039;unsafe-inline&#039; https://fonts.googleapis.com; img-src &#039;self&#039; data: blob: https://tile.openstreetmap.org https://*.tile.openstreetmap.org https://i.ytimg.com; font-src &#039;self&#039; data: https://fonts.gstatic.com; connect-src &#039;self&#039; ws: wss:; frame-src &#039;self&#039; https://www.youtube-nocookie.com; object-src &#039;none&#039;; base-uri &#039;self&#039;; form-action &#039;self&#039;; frame-ancestors &#039;self&#039;
cross-origin-resource-policy: cross-origin
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Unauthenticated&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v2-printers--printer_id--jobs" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v2-printers--printer_id--jobs"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-printers--printer_id--jobs"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-printers--printer_id--jobs" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-printers--printer_id--jobs">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v2-printers--printer_id--jobs" data-method="GET"
      data-path="api/v2/printers/{printer_id}/jobs"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v2-printers--printer_id--jobs', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-printers--printer_id--jobs"
                    onclick="tryItOut('GETapi-v2-printers--printer_id--jobs');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-printers--printer_id--jobs"
                    onclick="cancelTryOut('GETapi-v2-printers--printer_id--jobs');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-printers--printer_id--jobs"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/printers/{printer_id}/jobs</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v2-printers--printer_id--jobs"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v2-printers--printer_id--jobs"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>printer_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="printer_id"                data-endpoint="GETapi-v2-printers--printer_id--jobs"
               value="2"
               data-component="url">
    <br>
<p>The ID of the printer. Example: <code>2</code></p>
            </div>
                    </form>

                    <h2 id="impresoras-GETapi-v2-printers--printer_id--favorites">Listar plantillas favoritas de una impresora.</h2>

<p>
</p>



<span id="example-requests-GETapi-v2-printers--printer_id--favorites">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "https://api.raupulus.dev/api/v2/printers/2/favorites" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/printers/2/favorites"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-printers--printer_id--favorites">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
content-language: en
vary: Accept-Language, Origin
x-content-type-options: nosniff
x-frame-options: SAMEORIGIN
referrer-policy: strict-origin-when-cross-origin
permissions-policy: accelerometer=(), camera=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), payment=(), usb=()
cross-origin-opener-policy: same-origin
content-security-policy: default-src &#039;self&#039;; script-src &#039;self&#039; &#039;unsafe-inline&#039; &#039;unsafe-eval&#039;; worker-src &#039;self&#039; blob:; style-src &#039;self&#039; &#039;unsafe-inline&#039; https://fonts.googleapis.com; img-src &#039;self&#039; data: blob: https://tile.openstreetmap.org https://*.tile.openstreetmap.org https://i.ytimg.com; font-src &#039;self&#039; data: https://fonts.gstatic.com; connect-src &#039;self&#039; ws: wss:; frame-src &#039;self&#039; https://www.youtube-nocookie.com; object-src &#039;none&#039;; base-uri &#039;self&#039;; form-action &#039;self&#039;; frame-ancestors &#039;self&#039;
cross-origin-resource-policy: cross-origin
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Unauthenticated&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v2-printers--printer_id--favorites" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v2-printers--printer_id--favorites"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-printers--printer_id--favorites"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-printers--printer_id--favorites" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-printers--printer_id--favorites">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v2-printers--printer_id--favorites" data-method="GET"
      data-path="api/v2/printers/{printer_id}/favorites"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v2-printers--printer_id--favorites', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-printers--printer_id--favorites"
                    onclick="tryItOut('GETapi-v2-printers--printer_id--favorites');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-printers--printer_id--favorites"
                    onclick="cancelTryOut('GETapi-v2-printers--printer_id--favorites');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-printers--printer_id--favorites"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/printers/{printer_id}/favorites</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v2-printers--printer_id--favorites"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v2-printers--printer_id--favorites"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>printer_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="printer_id"                data-endpoint="GETapi-v2-printers--printer_id--favorites"
               value="2"
               data-component="url">
    <br>
<p>The ID of the printer. Example: <code>2</code></p>
            </div>
                    </form>

                    <h2 id="impresoras-GETapi-v2-printers-jobs--id-">Detalle de un trabajo concreto.</h2>

<p>
</p>



<span id="example-requests-GETapi-v2-printers-jobs--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "https://api.raupulus.dev/api/v2/printers/jobs/16" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/printers/jobs/16"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-printers-jobs--id-">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
content-language: en
vary: Accept-Language, Origin
x-content-type-options: nosniff
x-frame-options: SAMEORIGIN
referrer-policy: strict-origin-when-cross-origin
permissions-policy: accelerometer=(), camera=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), payment=(), usb=()
cross-origin-opener-policy: same-origin
content-security-policy: default-src &#039;self&#039;; script-src &#039;self&#039; &#039;unsafe-inline&#039; &#039;unsafe-eval&#039;; worker-src &#039;self&#039; blob:; style-src &#039;self&#039; &#039;unsafe-inline&#039; https://fonts.googleapis.com; img-src &#039;self&#039; data: blob: https://tile.openstreetmap.org https://*.tile.openstreetmap.org https://i.ytimg.com; font-src &#039;self&#039; data: https://fonts.gstatic.com; connect-src &#039;self&#039; ws: wss:; frame-src &#039;self&#039; https://www.youtube-nocookie.com; object-src &#039;none&#039;; base-uri &#039;self&#039;; form-action &#039;self&#039;; frame-ancestors &#039;self&#039;
cross-origin-resource-policy: cross-origin
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Unauthenticated&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v2-printers-jobs--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v2-printers-jobs--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-printers-jobs--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-printers-jobs--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-printers-jobs--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v2-printers-jobs--id-" data-method="GET"
      data-path="api/v2/printers/jobs/{id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v2-printers-jobs--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-printers-jobs--id-"
                    onclick="tryItOut('GETapi-v2-printers-jobs--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-printers-jobs--id-"
                    onclick="cancelTryOut('GETapi-v2-printers-jobs--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-printers-jobs--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/printers/jobs/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v2-printers-jobs--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v2-printers-jobs--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="GETapi-v2-printers-jobs--id-"
               value="16"
               data-component="url">
    <br>
<p>The ID of the job. Example: <code>16</code></p>
            </div>
                    </form>

                    <h2 id="impresoras-POSTapi-v2-printers--printer_id--jobs">Encolar nuevo trabajo de impresión.</h2>

<p>
</p>



<span id="example-requests-POSTapi-v2-printers--printer_id--jobs">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "https://api.raupulus.dev/api/v2/printers/2/jobs" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"content\": \"architecto\",
    \"format\": \"architecto\",
    \"note\": \"n\",
    \"priority\": -100,
    \"is_favorite\": true
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/printers/2/jobs"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "content": "architecto",
    "format": "architecto",
    "note": "n",
    "priority": -100,
    "is_favorite": true
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v2-printers--printer_id--jobs">
</span>
<span id="execution-results-POSTapi-v2-printers--printer_id--jobs" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v2-printers--printer_id--jobs"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v2-printers--printer_id--jobs"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v2-printers--printer_id--jobs" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v2-printers--printer_id--jobs">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v2-printers--printer_id--jobs" data-method="POST"
      data-path="api/v2/printers/{printer_id}/jobs"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v2-printers--printer_id--jobs', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v2-printers--printer_id--jobs"
                    onclick="tryItOut('POSTapi-v2-printers--printer_id--jobs');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v2-printers--printer_id--jobs"
                    onclick="cancelTryOut('POSTapi-v2-printers--printer_id--jobs');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v2-printers--printer_id--jobs"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v2/printers/{printer_id}/jobs</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v2-printers--printer_id--jobs"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v2-printers--printer_id--jobs"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>printer_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="printer_id"                data-endpoint="POSTapi-v2-printers--printer_id--jobs"
               value="2"
               data-component="url">
    <br>
<p>The ID of the printer. Example: <code>2</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>content</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="content"                data-endpoint="POSTapi-v2-printers--printer_id--jobs"
               value="architecto"
               data-component="body">
    <br>
<p>Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>format</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="format"                data-endpoint="POSTapi-v2-printers--printer_id--jobs"
               value="architecto"
               data-component="body">
    <br>
<p>Example: <code>architecto</code></p>
Must be one of:
<ul style="list-style-type: square;"><li><code>text</code></li> <li><code>escpos</code></li> <li><code>markdown</code></li> <li><code>json</code></li> <li><code>gcode</code></li></ul>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>note</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="note"                data-endpoint="POSTapi-v2-printers--printer_id--jobs"
               value="n"
               data-component="body">
    <br>
<p>Must not be greater than 255 characters. Example: <code>n</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>priority</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="priority"                data-endpoint="POSTapi-v2-printers--printer_id--jobs"
               value="-100"
               data-component="body">
    <br>
<p>Must be between -100 and 100. Example: <code>-100</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>is_favorite</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="POSTapi-v2-printers--printer_id--jobs" style="display: none">
            <input type="radio" name="is_favorite"
                   value="true"
                   data-endpoint="POSTapi-v2-printers--printer_id--jobs"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="POSTapi-v2-printers--printer_id--jobs" style="display: none">
            <input type="radio" name="is_favorite"
                   value="false"
                   data-endpoint="POSTapi-v2-printers--printer_id--jobs"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Example: <code>true</code></p>
        </div>
        </form>

                    <h2 id="impresoras-POSTapi-v2-printers-jobs--job_id--reprint">Reimprimir un trabajo existente duplicándolo en la cola.</h2>

<p>
</p>



<span id="example-requests-POSTapi-v2-printers-jobs--job_id--reprint">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "https://api.raupulus.dev/api/v2/printers/jobs/16/reprint" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"priority\": -99
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/printers/jobs/16/reprint"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "priority": -99
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v2-printers-jobs--job_id--reprint">
</span>
<span id="execution-results-POSTapi-v2-printers-jobs--job_id--reprint" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v2-printers-jobs--job_id--reprint"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v2-printers-jobs--job_id--reprint"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v2-printers-jobs--job_id--reprint" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v2-printers-jobs--job_id--reprint">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v2-printers-jobs--job_id--reprint" data-method="POST"
      data-path="api/v2/printers/jobs/{job_id}/reprint"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v2-printers-jobs--job_id--reprint', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v2-printers-jobs--job_id--reprint"
                    onclick="tryItOut('POSTapi-v2-printers-jobs--job_id--reprint');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v2-printers-jobs--job_id--reprint"
                    onclick="cancelTryOut('POSTapi-v2-printers-jobs--job_id--reprint');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v2-printers-jobs--job_id--reprint"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v2/printers/jobs/{job_id}/reprint</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v2-printers-jobs--job_id--reprint"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v2-printers-jobs--job_id--reprint"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>job_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="job_id"                data-endpoint="POSTapi-v2-printers-jobs--job_id--reprint"
               value="16"
               data-component="url">
    <br>
<p>The ID of the job. Example: <code>16</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>priority</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="priority"                data-endpoint="POSTapi-v2-printers-jobs--job_id--reprint"
               value="-99"
               data-component="body">
    <br>
<p>Must be between -100 and 100. Example: <code>-99</code></p>
        </div>
        </form>

                    <h2 id="impresoras-PATCHapi-v2-printers-jobs--job_id--favorite">Alternar o marcar trabajo como favorito / plantilla.</h2>

<p>
</p>



<span id="example-requests-PATCHapi-v2-printers-jobs--job_id--favorite">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PATCH \
    "https://api.raupulus.dev/api/v2/printers/jobs/16/favorite" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"is_favorite\": false
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/printers/jobs/16/favorite"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "is_favorite": false
};

fetch(url, {
    method: "PATCH",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PATCHapi-v2-printers-jobs--job_id--favorite">
</span>
<span id="execution-results-PATCHapi-v2-printers-jobs--job_id--favorite" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PATCHapi-v2-printers-jobs--job_id--favorite"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PATCHapi-v2-printers-jobs--job_id--favorite"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PATCHapi-v2-printers-jobs--job_id--favorite" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PATCHapi-v2-printers-jobs--job_id--favorite">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PATCHapi-v2-printers-jobs--job_id--favorite" data-method="PATCH"
      data-path="api/v2/printers/jobs/{job_id}/favorite"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PATCHapi-v2-printers-jobs--job_id--favorite', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PATCHapi-v2-printers-jobs--job_id--favorite"
                    onclick="tryItOut('PATCHapi-v2-printers-jobs--job_id--favorite');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PATCHapi-v2-printers-jobs--job_id--favorite"
                    onclick="cancelTryOut('PATCHapi-v2-printers-jobs--job_id--favorite');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PATCHapi-v2-printers-jobs--job_id--favorite"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-purple">PATCH</small>
            <b><code>api/v2/printers/jobs/{job_id}/favorite</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PATCHapi-v2-printers-jobs--job_id--favorite"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PATCHapi-v2-printers-jobs--job_id--favorite"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>job_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="job_id"                data-endpoint="PATCHapi-v2-printers-jobs--job_id--favorite"
               value="16"
               data-component="url">
    <br>
<p>The ID of the job. Example: <code>16</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>is_favorite</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="PATCHapi-v2-printers-jobs--job_id--favorite" style="display: none">
            <input type="radio" name="is_favorite"
                   value="true"
                   data-endpoint="PATCHapi-v2-printers-jobs--job_id--favorite"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PATCHapi-v2-printers-jobs--job_id--favorite" style="display: none">
            <input type="radio" name="is_favorite"
                   value="false"
                   data-endpoint="PATCHapi-v2-printers-jobs--job_id--favorite"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Example: <code>false</code></p>
        </div>
        </form>

                    <h2 id="impresoras-DELETEapi-v2-printers-jobs--id-">Cancelar o eliminar trabajo de impresión.</h2>

<p>
</p>



<span id="example-requests-DELETEapi-v2-printers-jobs--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "https://api.raupulus.dev/api/v2/printers/jobs/16" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/printers/jobs/16"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-v2-printers-jobs--id-">
</span>
<span id="execution-results-DELETEapi-v2-printers-jobs--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-v2-printers-jobs--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-v2-printers-jobs--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-v2-printers-jobs--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-v2-printers-jobs--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-v2-printers-jobs--id-" data-method="DELETE"
      data-path="api/v2/printers/jobs/{id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-v2-printers-jobs--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-v2-printers-jobs--id-"
                    onclick="tryItOut('DELETEapi-v2-printers-jobs--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-v2-printers-jobs--id-"
                    onclick="cancelTryOut('DELETEapi-v2-printers-jobs--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-v2-printers-jobs--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/v2/printers/jobs/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-v2-printers-jobs--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-v2-printers-jobs--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="DELETEapi-v2-printers-jobs--id-"
               value="16"
               data-component="url">
    <br>
<p>The ID of the job. Example: <code>16</code></p>
            </div>
                    </form>

                    <h2 id="impresoras-POSTapi-v2-printers--printer_id--jobs-next">Reclamar siguiente trabajo disponible de forma atómica.</h2>

<p>
</p>

<p>Consumido por el microcontrolador o agente físico para extraer un trabajo pendiente de la cola.</p>

<span id="example-requests-POSTapi-v2-printers--printer_id--jobs-next">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "https://api.raupulus.dev/api/v2/printers/2/jobs/next" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/printers/2/jobs/next"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v2-printers--printer_id--jobs-next">
</span>
<span id="execution-results-POSTapi-v2-printers--printer_id--jobs-next" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v2-printers--printer_id--jobs-next"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v2-printers--printer_id--jobs-next"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v2-printers--printer_id--jobs-next" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v2-printers--printer_id--jobs-next">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v2-printers--printer_id--jobs-next" data-method="POST"
      data-path="api/v2/printers/{printer_id}/jobs/next"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v2-printers--printer_id--jobs-next', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v2-printers--printer_id--jobs-next"
                    onclick="tryItOut('POSTapi-v2-printers--printer_id--jobs-next');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v2-printers--printer_id--jobs-next"
                    onclick="cancelTryOut('POSTapi-v2-printers--printer_id--jobs-next');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v2-printers--printer_id--jobs-next"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v2/printers/{printer_id}/jobs/next</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v2-printers--printer_id--jobs-next"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v2-printers--printer_id--jobs-next"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>printer_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="printer_id"                data-endpoint="POSTapi-v2-printers--printer_id--jobs-next"
               value="2"
               data-component="url">
    <br>
<p>The ID of the printer. Example: <code>2</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>hardware_device_info</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="hardware_device_info"                data-endpoint="POSTapi-v2-printers--printer_id--jobs-next"
               value=""
               data-component="body">
    <br>

        </div>
        </form>

                    <h2 id="impresoras-PATCHapi-v2-printers-jobs--job_id--status">Notificar resultado de la impresión física.</h2>

<p>
</p>

<p>Consumido por el microcontrolador para reportar el éxito ('completed') o fallo ('failed')
de la ejecución del ticket.</p>

<span id="example-requests-PATCHapi-v2-printers-jobs--job_id--status">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PATCH \
    "https://api.raupulus.dev/api/v2/printers/jobs/16/status" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"status\": \"out_of_paper\",
    \"error_message\": \"b\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/printers/jobs/16/status"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "status": "out_of_paper",
    "error_message": "b"
};

fetch(url, {
    method: "PATCH",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PATCHapi-v2-printers-jobs--job_id--status">
</span>
<span id="execution-results-PATCHapi-v2-printers-jobs--job_id--status" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PATCHapi-v2-printers-jobs--job_id--status"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PATCHapi-v2-printers-jobs--job_id--status"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PATCHapi-v2-printers-jobs--job_id--status" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PATCHapi-v2-printers-jobs--job_id--status">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PATCHapi-v2-printers-jobs--job_id--status" data-method="PATCH"
      data-path="api/v2/printers/jobs/{job_id}/status"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PATCHapi-v2-printers-jobs--job_id--status', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PATCHapi-v2-printers-jobs--job_id--status"
                    onclick="tryItOut('PATCHapi-v2-printers-jobs--job_id--status');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PATCHapi-v2-printers-jobs--job_id--status"
                    onclick="cancelTryOut('PATCHapi-v2-printers-jobs--job_id--status');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PATCHapi-v2-printers-jobs--job_id--status"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-purple">PATCH</small>
            <b><code>api/v2/printers/jobs/{job_id}/status</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PATCHapi-v2-printers-jobs--job_id--status"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PATCHapi-v2-printers-jobs--job_id--status"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>job_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="job_id"                data-endpoint="PATCHapi-v2-printers-jobs--job_id--status"
               value="16"
               data-component="url">
    <br>
<p>The ID of the job. Example: <code>16</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>status</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="status"                data-endpoint="PATCHapi-v2-printers-jobs--job_id--status"
               value="out_of_paper"
               data-component="body">
    <br>
<p>Example: <code>out_of_paper</code></p>
Must be one of:
<ul style="list-style-type: square;"><li><code>completed</code></li> <li><code>failed</code></li> <li><code>out_of_paper</code></li></ul>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>error_message</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="error_message"                data-endpoint="PATCHapi-v2-printers-jobs--job_id--status"
               value="b"
               data-component="body">
    <br>
<p>This field is required when <code>status</code> is <code>failed</code>. Must not be greater than 1000 characters. Example: <code>b</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>hardware_device_info</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="hardware_device_info"                data-endpoint="PATCHapi-v2-printers-jobs--job_id--status"
               value=""
               data-component="body">
    <br>

        </div>
        </form>

                    <h2 id="impresoras-POSTapi-v2-printers--printer_id--heartbeat">Reportar latido y telemetría (Heartbeat).</h2>

<p>
</p>

<p>Consumido por el microcontrolador o agente local para reportar su estado operativo y telemetría hardware opcional.</p>

<span id="example-requests-POSTapi-v2-printers--printer_id--heartbeat">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "https://api.raupulus.dev/api/v2/printers/2/heartbeat" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"status\": \"architecto\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/printers/2/heartbeat"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "status": "architecto"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v2-printers--printer_id--heartbeat">
</span>
<span id="execution-results-POSTapi-v2-printers--printer_id--heartbeat" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v2-printers--printer_id--heartbeat"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v2-printers--printer_id--heartbeat"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v2-printers--printer_id--heartbeat" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v2-printers--printer_id--heartbeat">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v2-printers--printer_id--heartbeat" data-method="POST"
      data-path="api/v2/printers/{printer_id}/heartbeat"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v2-printers--printer_id--heartbeat', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v2-printers--printer_id--heartbeat"
                    onclick="tryItOut('POSTapi-v2-printers--printer_id--heartbeat');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v2-printers--printer_id--heartbeat"
                    onclick="cancelTryOut('POSTapi-v2-printers--printer_id--heartbeat');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v2-printers--printer_id--heartbeat"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v2/printers/{printer_id}/heartbeat</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v2-printers--printer_id--heartbeat"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v2-printers--printer_id--heartbeat"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>printer_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="printer_id"                data-endpoint="POSTapi-v2-printers--printer_id--heartbeat"
               value="2"
               data-component="url">
    <br>
<p>The ID of the printer. Example: <code>2</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>status</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="status"                data-endpoint="POSTapi-v2-printers--printer_id--heartbeat"
               value="architecto"
               data-component="body">
    <br>
<p>Example: <code>architecto</code></p>
Must be one of:
<ul style="list-style-type: square;"><li><code>ready</code></li> <li><code>busy</code></li> <li><code>out_of_paper</code></li> <li><code>cover_open</code></li> <li><code>offline</code></li> <li><code>error</code></li></ul>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>hardware_device_info</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="hardware_device_info"                data-endpoint="POSTapi-v2-printers--printer_id--heartbeat"
               value=""
               data-component="body">
    <br>

        </div>
        </form>

                <h1 id="ingesta-de-contenidos">Ingesta de Contenidos</h1>

    

                                <h2 id="ingesta-de-contenidos-GETapi-v2-content-collections">Descubre las colecciones habilitadas, sus alias, el idioma soportado (`es`)
y las plataformas disponibles para el parámetro obligatorio `platform`.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-v2-content-collections">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "https://api.raupulus.dev/api/v2/content/collections" \
    --header "Authorization: Bearer {TU_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/content/collections"
);

const headers = {
    "Authorization": "Bearer {TU_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-content-collections">
            <blockquote>
            <p>Example response (200, Colecciones y plataformas activas):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Operaci&oacute;n exitosa&quot;,
    &quot;data&quot;: {
        &quot;collections&quot;: [
            {
                &quot;key&quot;: &quot;blog&quot;,
                &quot;label&quot;: &quot;Blog / Art&iacute;culos&quot;,
                &quot;type_slug&quot;: &quot;blog&quot;,
                &quot;aliases&quot;: [
                    &quot;posts&quot;
                ],
                &quot;content_format&quot;: &quot;markdown&quot;,
                &quot;supports_translations&quot;: false,
                &quot;available_locales&quot;: [
                    &quot;es&quot;
                ],
                &quot;requires_platform&quot;: true
            }
        ],
        &quot;platforms&quot;: [
            {
                &quot;slug&quot;: &quot;portfolio&quot;,
                &quot;name&quot;: &quot;Portfolio&quot;
            }
        ]
    }
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v2-content-collections" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v2-content-collections"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-content-collections"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-content-collections" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-content-collections">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v2-content-collections" data-method="GET"
      data-path="api/v2/content/collections"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v2-content-collections', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-content-collections"
                    onclick="tryItOut('GETapi-v2-content-collections');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-content-collections"
                    onclick="cancelTryOut('GETapi-v2-content-collections');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-content-collections"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/content/collections</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v2-content-collections"
               value="Bearer {TU_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TU_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v2-content-collections"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v2-content-collections"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="ingesta-de-contenidos-POSTapi-v2-content-media">Sube una imagen segura o PDF, optimizando las imágenes convertibles a WebP sin EXIF
con hasta 5 miniaturas y conservando GIF/PDF sin miniaturas WebP.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-POSTapi-v2-content-media">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "https://api.raupulus.dev/api/v2/content/media" \
    --header "Authorization: Bearer {TU_TOKEN}" \
    --header "Content-Type: multipart/form-data" \
    --header "Accept: application/json" \
    --form "module=content"\
    --form "alt=Diagrama de antena LoRa"\
    --form "title=Esquema RF 868 MHz"\
    --form "is_private="\
    --form "file=@/private/var/folders/h0/93l65ybj2y31_x9b5bl78hvh0000gn/T/phpkrq1jg257qnpdgDXPur" </code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/content/media"
);

const headers = {
    "Authorization": "Bearer {TU_TOKEN}",
    "Content-Type": "multipart/form-data",
    "Accept": "application/json",
};

const body = new FormData();
body.append('module', 'content');
body.append('alt', 'Diagrama de antena LoRa');
body.append('title', 'Esquema RF 868 MHz');
body.append('is_private', '');
body.append('file', document.querySelector('input[name="file"]').files[0]);

fetch(url, {
    method: "POST",
    headers,
    body,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v2-content-media">
            <blockquote>
            <p>Example response (201, Archivo multimedia subido):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Archivo multimedia subido correctamente.&quot;,
    &quot;data&quot;: {
        &quot;id&quot;: 42,
        &quot;module&quot;: &quot;content&quot;,
        &quot;name&quot;: &quot;portada.webp&quot;,
        &quot;original_name&quot;: &quot;portada.png&quot;,
        &quot;mime_type&quot;: &quot;image/webp&quot;,
        &quot;is_image&quot;: true,
        &quot;extension&quot;: &quot;webp&quot;,
        &quot;size&quot;: 48210,
        &quot;width&quot;: 1280,
        &quot;height&quot;: 720,
        &quot;alt&quot;: &quot;Portada del art&iacute;culo&quot;,
        &quot;title&quot;: &quot;Portada principal&quot;,
        &quot;is_private&quot;: false,
        &quot;url&quot;: &quot;https://api.raupulus.dev/file/get/content/42/portada.webp&quot;,
        &quot;download_url&quot;: &quot;https://api.raupulus.dev/file/download/content/42/portada.webp&quot;,
        &quot;thumbnails&quot;: {
            &quot;micro&quot;: &quot;https://api.raupulus.dev/file/thumbnail/get/content/1/portada.webp&quot;,
            &quot;small&quot;: &quot;https://api.raupulus.dev/file/thumbnail/get/content/2/portada.webp&quot;,
            &quot;medium&quot;: &quot;https://api.raupulus.dev/file/thumbnail/get/content/3/portada.webp&quot;,
            &quot;normal&quot;: &quot;https://api.raupulus.dev/file/thumbnail/get/content/4/portada.webp&quot;,
            &quot;large&quot;: &quot;https://api.raupulus.dev/file/thumbnail/get/content/5/portada.webp&quot;
        },
        &quot;created_at&quot;: &quot;2026-12-07T09:00:00.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-12-07T09:00:00.000000Z&quot;
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Archivo inválido o límites excedidos):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;El archivo enviado no tiene un formato seguro permitido o excede los l&iacute;mites admitidos.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-v2-content-media" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v2-content-media"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v2-content-media"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v2-content-media" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v2-content-media">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v2-content-media" data-method="POST"
      data-path="api/v2/content/media"
      data-authed="1"
      data-hasfiles="1"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v2-content-media', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v2-content-media"
                    onclick="tryItOut('POSTapi-v2-content-media');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v2-content-media"
                    onclick="cancelTryOut('POSTapi-v2-content-media');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v2-content-media"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v2/content/media</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-v2-content-media"
               value="Bearer {TU_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TU_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v2-content-media"
               value="multipart/form-data"
               data-component="header">
    <br>
<p>Example: <code>multipart/form-data</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v2-content-media"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>file</code></b>&nbsp;&nbsp;
<small>file</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="file" style="display: none"
                              name="file"                data-endpoint="POSTapi-v2-content-media"
               value=""
               data-component="body">
    <br>
<p>Archivo binario (<code>multipart/form-data</code>, máx. 20 MB). Acepta JPEG, PNG, GIF, WebP, BMP, HEIC/HEIF/AVIF (con Imagick) o PDF. Las imágenes convertibles pasan a WebP sin EXIF y generan hasta 5 miniaturas; GIF y PDF se guardan sin miniaturas WebP. Must be a file. Must not be greater than 20480 kilobytes. Example: <code>/private/var/folders/h0/93l65ybj2y31_x9b5bl78hvh0000gn/T/phpkrq1jg257qnpdgDXPur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>module</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="module"                data-endpoint="POSTapi-v2-content-media"
               value="content"
               data-component="body">
    <br>
<p>Subcarpeta lógica de destino en <code>files</code> (<code>[a-z0-9_-]+</code>, máx. 64 caracteres). Por defecto <code>content</code>. Must match the regex /^[a-z0-9_-]+$/. Must not be greater than 64 characters. Example: <code>content</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>alt</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="alt"                data-endpoint="POSTapi-v2-content-media"
               value="Diagrama de antena LoRa"
               data-component="body">
    <br>
<p>Texto alternativo accesible de la imagen (máx. 511 caracteres; <code>null</code> se guarda como cadena vacía <code>""</code>). Must not be greater than 511 characters. Example: <code>Diagrama de antena LoRa</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>title</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="title"                data-endpoint="POSTapi-v2-content-media"
               value="Esquema RF 868 MHz"
               data-component="body">
    <br>
<p>Título descriptivo opcional del archivo (máx. 511 caracteres; <code>null</code> se guarda como cadena vacía <code>""</code>). Must not be greater than 511 characters. Example: <code>Esquema RF 868 MHz</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>is_private</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="POSTapi-v2-content-media" style="display: none">
            <input type="radio" name="is_private"
                   value="true"
                   data-endpoint="POSTapi-v2-content-media"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="POSTapi-v2-content-media" style="display: none">
            <input type="radio" name="is_private"
                   value="false"
                   data-endpoint="POSTapi-v2-content-media"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Si es <code>true</code>, almacena el archivo en el espacio privado protegido por <code>FilePolicy</code>. Acepta <code>"true"</code>, <code>"false"</code>, <code>"1"</code>, <code>"0"</code>. Por defecto <code>false</code>. Example: <code>false</code></p>
        </div>
        </form>

                    <h2 id="ingesta-de-contenidos-GETapi-v2-content-media--file_id-">Consulta los metadatos, dimensiones y miniaturas de un archivo multimedia autorizado por `FilePolicy`.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-v2-content-media--file_id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "https://api.raupulus.dev/api/v2/content/media/2" \
    --header "Authorization: Bearer {TU_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/content/media/2"
);

const headers = {
    "Authorization": "Bearer {TU_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-content-media--file_id-">
            <blockquote>
            <p>Example response (200, Detalle del archivo):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Operaci&oacute;n exitosa&quot;,
    &quot;data&quot;: {
        &quot;id&quot;: 42,
        &quot;module&quot;: &quot;content&quot;,
        &quot;name&quot;: &quot;portada.webp&quot;,
        &quot;original_name&quot;: &quot;portada.png&quot;,
        &quot;mime_type&quot;: &quot;image/webp&quot;,
        &quot;is_image&quot;: true,
        &quot;extension&quot;: &quot;webp&quot;,
        &quot;size&quot;: 48210,
        &quot;width&quot;: 1280,
        &quot;height&quot;: 720,
        &quot;alt&quot;: &quot;Portada del art&iacute;culo&quot;,
        &quot;title&quot;: &quot;Portada principal&quot;,
        &quot;is_private&quot;: false,
        &quot;url&quot;: &quot;https://api.raupulus.dev/file/get/content/42/portada.webp&quot;,
        &quot;download_url&quot;: &quot;https://api.raupulus.dev/file/download/content/42/portada.webp&quot;,
        &quot;thumbnails&quot;: {
            &quot;micro&quot;: &quot;https://api.raupulus.dev/file/thumbnail/get/content/1/portada.webp&quot;,
            &quot;small&quot;: &quot;https://api.raupulus.dev/file/thumbnail/get/content/2/portada.webp&quot;,
            &quot;medium&quot;: &quot;https://api.raupulus.dev/file/thumbnail/get/content/3/portada.webp&quot;,
            &quot;normal&quot;: &quot;https://api.raupulus.dev/file/thumbnail/get/content/4/portada.webp&quot;,
            &quot;large&quot;: &quot;https://api.raupulus.dev/file/thumbnail/get/content/5/portada.webp&quot;
        },
        &quot;created_at&quot;: &quot;2026-12-07T09:00:00.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-12-07T09:00:00.000000Z&quot;
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Sin permisos sobre el archivo privado):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;No autorizado para realizar esta acci&oacute;n&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Archivo no encontrado):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Recurso no encontrado&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v2-content-media--file_id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v2-content-media--file_id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-content-media--file_id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-content-media--file_id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-content-media--file_id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v2-content-media--file_id-" data-method="GET"
      data-path="api/v2/content/media/{file_id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v2-content-media--file_id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-content-media--file_id-"
                    onclick="tryItOut('GETapi-v2-content-media--file_id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-content-media--file_id-"
                    onclick="cancelTryOut('GETapi-v2-content-media--file_id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-content-media--file_id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/content/media/{file_id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v2-content-media--file_id-"
               value="Bearer {TU_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TU_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v2-content-media--file_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v2-content-media--file_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>file_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="file_id"                data-endpoint="GETapi-v2-content-media--file_id-"
               value="2"
               data-component="url">
    <br>
<p>The ID of the file. Example: <code>2</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>file</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="file"                data-endpoint="GETapi-v2-content-media--file_id-"
               value="42"
               data-component="url">
    <br>
<p>Identificador del archivo en <code>files</code>. Example: <code>42</code></p>
            </div>
                    </form>

                    <h2 id="ingesta-de-contenidos-PATCHapi-v2-content-media--file_id-">Actualiza los textos accesibles (`alt` y/o `title`) de un archivo autorizado sin alterar el binario.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Si llega <code>null</code>, se almacena como cadena vacía <code>""</code>.</p>

<span id="example-requests-PATCHapi-v2-content-media--file_id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PATCH \
    "https://api.raupulus.dev/api/v2/content/media/2" \
    --header "Authorization: Bearer {TU_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"alt\": \"Esquema de antena exterior actualizado\",
    \"title\": \"Antena exterior 868 MHz\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/content/media/2"
);

const headers = {
    "Authorization": "Bearer {TU_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "alt": "Esquema de antena exterior actualizado",
    "title": "Antena exterior 868 MHz"
};

fetch(url, {
    method: "PATCH",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PATCHapi-v2-content-media--file_id-">
            <blockquote>
            <p>Example response (200, Metadatos actualizados):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Metadatos del archivo actualizados correctamente.&quot;,
    &quot;data&quot;: {
        &quot;id&quot;: 42,
        &quot;module&quot;: &quot;content&quot;,
        &quot;name&quot;: &quot;portada.webp&quot;,
        &quot;original_name&quot;: &quot;portada.png&quot;,
        &quot;mime_type&quot;: &quot;image/webp&quot;,
        &quot;is_image&quot;: true,
        &quot;extension&quot;: &quot;webp&quot;,
        &quot;size&quot;: 48210,
        &quot;width&quot;: 1280,
        &quot;height&quot;: 720,
        &quot;alt&quot;: &quot;Nuevo texto alternativo&quot;,
        &quot;title&quot;: &quot;Nuevo t&iacute;tulo&quot;,
        &quot;is_private&quot;: false,
        &quot;url&quot;: &quot;https://api.raupulus.dev/file/get/content/42/portada.webp&quot;,
        &quot;download_url&quot;: &quot;https://api.raupulus.dev/file/download/content/42/portada.webp&quot;,
        &quot;thumbnails&quot;: {
            &quot;micro&quot;: &quot;https://api.raupulus.dev/file/thumbnail/get/content/1/portada.webp&quot;,
            &quot;small&quot;: &quot;https://api.raupulus.dev/file/thumbnail/get/content/2/portada.webp&quot;,
            &quot;medium&quot;: &quot;https://api.raupulus.dev/file/thumbnail/get/content/3/portada.webp&quot;,
            &quot;normal&quot;: &quot;https://api.raupulus.dev/file/thumbnail/get/content/4/portada.webp&quot;,
            &quot;large&quot;: &quot;https://api.raupulus.dev/file/thumbnail/get/content/5/portada.webp&quot;
        },
        &quot;created_at&quot;: &quot;2026-12-07T09:00:00.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-12-07T09:05:00.000000Z&quot;
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Sin permisos sobre el archivo):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;No autorizado para realizar esta acci&oacute;n&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PATCHapi-v2-content-media--file_id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PATCHapi-v2-content-media--file_id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PATCHapi-v2-content-media--file_id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PATCHapi-v2-content-media--file_id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PATCHapi-v2-content-media--file_id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PATCHapi-v2-content-media--file_id-" data-method="PATCH"
      data-path="api/v2/content/media/{file_id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PATCHapi-v2-content-media--file_id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PATCHapi-v2-content-media--file_id-"
                    onclick="tryItOut('PATCHapi-v2-content-media--file_id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PATCHapi-v2-content-media--file_id-"
                    onclick="cancelTryOut('PATCHapi-v2-content-media--file_id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PATCHapi-v2-content-media--file_id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-purple">PATCH</small>
            <b><code>api/v2/content/media/{file_id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PATCHapi-v2-content-media--file_id-"
               value="Bearer {TU_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TU_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PATCHapi-v2-content-media--file_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PATCHapi-v2-content-media--file_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>file_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="file_id"                data-endpoint="PATCHapi-v2-content-media--file_id-"
               value="2"
               data-component="url">
    <br>
<p>The ID of the file. Example: <code>2</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>file</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="file"                data-endpoint="PATCHapi-v2-content-media--file_id-"
               value="42"
               data-component="url">
    <br>
<p>Identificador del archivo en <code>files</code>. Example: <code>42</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>alt</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="alt"                data-endpoint="PATCHapi-v2-content-media--file_id-"
               value="Esquema de antena exterior actualizado"
               data-component="body">
    <br>
<p>Nuevo texto alternativo accesible del archivo (máx. 511 caracteres; <code>null</code> se guarda como <code>""</code>). Must not be greater than 511 characters. Example: <code>Esquema de antena exterior actualizado</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>title</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="title"                data-endpoint="PATCHapi-v2-content-media--file_id-"
               value="Antena exterior 868 MHz"
               data-component="body">
    <br>
<p>Nuevo título descriptivo del archivo (máx. 511 caracteres; <code>null</code> se guarda como <code>""</code>). Must not be greater than 511 characters. Example: <code>Antena exterior 868 MHz</code></p>
        </div>
        </form>

                    <h2 id="ingesta-de-contenidos-POSTapi-v2-content-media--file_id--replace">Sustituye los píxeles de una imagen convertible existente manteniendo exactamente su
mismo `id` y URLs y regenerando sus miniaturas in-place. Responde `422` sobre PDF o GIF.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-POSTapi-v2-content-media--file_id--replace">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "https://api.raupulus.dev/api/v2/content/media/2/replace" \
    --header "Authorization: Bearer {TU_TOKEN}" \
    --header "Content-Type: multipart/form-data" \
    --header "Accept: application/json" \
    --form "file=@/private/var/folders/h0/93l65ybj2y31_x9b5bl78hvh0000gn/T/phpmte53emcfv615POUTqn" </code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/content/media/2/replace"
);

const headers = {
    "Authorization": "Bearer {TU_TOKEN}",
    "Content-Type": "multipart/form-data",
    "Accept": "application/json",
};

const body = new FormData();
body.append('file', document.querySelector('input[name="file"]').files[0]);

fetch(url, {
    method: "POST",
    headers,
    body,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v2-content-media--file_id--replace">
            <blockquote>
            <p>Example response (200, Imagen reemplazada in-place):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Imagen reemplazada correctamente manteniendo su identificador.&quot;,
    &quot;data&quot;: {
        &quot;id&quot;: 42,
        &quot;module&quot;: &quot;content&quot;,
        &quot;name&quot;: &quot;portada.webp&quot;,
        &quot;original_name&quot;: &quot;portada-v2.png&quot;,
        &quot;mime_type&quot;: &quot;image/webp&quot;,
        &quot;is_image&quot;: true,
        &quot;extension&quot;: &quot;webp&quot;,
        &quot;size&quot;: 51200,
        &quot;width&quot;: 1600,
        &quot;height&quot;: 900,
        &quot;alt&quot;: &quot;Portada del art&iacute;culo&quot;,
        &quot;title&quot;: &quot;Portada principal&quot;,
        &quot;is_private&quot;: false,
        &quot;url&quot;: &quot;https://api.raupulus.dev/file/get/content/42/portada.webp&quot;,
        &quot;download_url&quot;: &quot;https://api.raupulus.dev/file/download/content/42/portada.webp&quot;,
        &quot;thumbnails&quot;: {
            &quot;micro&quot;: &quot;https://api.raupulus.dev/file/thumbnail/get/content/1/portada.webp&quot;,
            &quot;small&quot;: &quot;https://api.raupulus.dev/file/thumbnail/get/content/2/portada.webp&quot;,
            &quot;medium&quot;: &quot;https://api.raupulus.dev/file/thumbnail/get/content/3/portada.webp&quot;,
            &quot;normal&quot;: &quot;https://api.raupulus.dev/file/thumbnail/get/content/4/portada.webp&quot;,
            &quot;large&quot;: &quot;https://api.raupulus.dev/file/thumbnail/get/content/5/portada.webp&quot;
        },
        &quot;created_at&quot;: &quot;2026-12-07T09:00:00.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-12-07T09:10:00.000000Z&quot;
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Sin permisos sobre el archivo):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;No autorizado para realizar esta acci&oacute;n&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Archivo destino no convertible (PDF/GIF) o imagen inválida):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;El archivo enviado no tiene un formato seguro permitido o excede los l&iacute;mites admitidos.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-v2-content-media--file_id--replace" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v2-content-media--file_id--replace"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v2-content-media--file_id--replace"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v2-content-media--file_id--replace" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v2-content-media--file_id--replace">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v2-content-media--file_id--replace" data-method="POST"
      data-path="api/v2/content/media/{file_id}/replace"
      data-authed="1"
      data-hasfiles="1"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v2-content-media--file_id--replace', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v2-content-media--file_id--replace"
                    onclick="tryItOut('POSTapi-v2-content-media--file_id--replace');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v2-content-media--file_id--replace"
                    onclick="cancelTryOut('POSTapi-v2-content-media--file_id--replace');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v2-content-media--file_id--replace"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v2/content/media/{file_id}/replace</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-v2-content-media--file_id--replace"
               value="Bearer {TU_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TU_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v2-content-media--file_id--replace"
               value="multipart/form-data"
               data-component="header">
    <br>
<p>Example: <code>multipart/form-data</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v2-content-media--file_id--replace"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>file_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="file_id"                data-endpoint="POSTapi-v2-content-media--file_id--replace"
               value="2"
               data-component="url">
    <br>
<p>The ID of the file. Example: <code>2</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>file</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="file"                data-endpoint="POSTapi-v2-content-media--file_id--replace"
               value="42"
               data-component="url">
    <br>
<p>Identificador de la imagen a reemplazar. Example: <code>42</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>file</code></b>&nbsp;&nbsp;
<small>file</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="file" style="display: none"
                              name="file"                data-endpoint="POSTapi-v2-content-media--file_id--replace"
               value=""
               data-component="body">
    <br>
<p>Nueva imagen binaria (<code>multipart/form-data</code>, máx. 20 MB; JPEG, PNG, WebP, BMP o HEIC/HEIF/AVIF vía Imagick) que sustituye al original manteniendo el mismo <code>id</code> y URLs. Must be a file. Must not be greater than 20480 kilobytes. Example: <code>/private/var/folders/h0/93l65ybj2y31_x9b5bl78hvh0000gn/T/phpmte53emcfv615POUTqn</code></p>
        </div>
        </form>

                    <h2 id="ingesta-de-contenidos-DELETEapi-v2-content-media--file_id-">Elimina un archivo autorizado junto con sus miniaturas y ficheros físicos en disco.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-DELETEapi-v2-content-media--file_id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "https://api.raupulus.dev/api/v2/content/media/2" \
    --header "Authorization: Bearer {TU_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/content/media/2"
);

const headers = {
    "Authorization": "Bearer {TU_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-v2-content-media--file_id-">
            <blockquote>
            <p>Example response (204, Archivo eliminado):</p>
        </blockquote>
                <pre>
<code>Empty response</code>
 </pre>
            <blockquote>
            <p>Example response (403, Sin permisos sobre el archivo):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;No autorizado para realizar esta acci&oacute;n&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-v2-content-media--file_id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-v2-content-media--file_id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-v2-content-media--file_id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-v2-content-media--file_id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-v2-content-media--file_id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-v2-content-media--file_id-" data-method="DELETE"
      data-path="api/v2/content/media/{file_id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-v2-content-media--file_id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-v2-content-media--file_id-"
                    onclick="tryItOut('DELETEapi-v2-content-media--file_id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-v2-content-media--file_id-"
                    onclick="cancelTryOut('DELETEapi-v2-content-media--file_id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-v2-content-media--file_id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/v2/content/media/{file_id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="DELETEapi-v2-content-media--file_id-"
               value="Bearer {TU_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TU_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-v2-content-media--file_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-v2-content-media--file_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>file_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="file_id"                data-endpoint="DELETEapi-v2-content-media--file_id-"
               value="2"
               data-component="url">
    <br>
<p>The ID of the file. Example: <code>2</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>file</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="file"                data-endpoint="DELETEapi-v2-content-media--file_id-"
               value="42"
               data-component="url">
    <br>
<p>Identificador del archivo a eliminar. Example: <code>42</code></p>
            </div>
                    </form>

                    <h2 id="ingesta-de-contenidos-GETapi-v2-content--collection-">Lista de forma paginada las entradas de la colección indicada para una plataforma
obligatoria (incluyendo borradores e inactivas) con filtros incrementales.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-v2-content--collection-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "https://api.raupulus.dev/api/v2/content/guides?platform=portfolio&amp;per_page=25&amp;status=draft&amp;locale=es&amp;updated_since=2026-12-01T00%3A00%3A00Z&amp;q=lora" \
    --header "Authorization: Bearer {TU_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"platform\": \"b\",
    \"per_page\": 22,
    \"status\": \"architecto\",
    \"locale\": \"sr_BA\",
    \"updated_since\": \"2026-12-24T14:20:40\",
    \"q\": \"n\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/content/guides"
);

const params = {
    "platform": "portfolio",
    "per_page": "25",
    "status": "draft",
    "locale": "es",
    "updated_since": "2026-12-01T00:00:00Z",
    "q": "lora",
};
Object.keys(params)
    .forEach(key =&gt; url.searchParams.append(key, params[key]));

const headers = {
    "Authorization": "Bearer {TU_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "platform": "b",
    "per_page": 22,
    "status": "architecto",
    "locale": "sr_BA",
    "updated_since": "2026-12-24T14:20:40",
    "q": "n"
};

fetch(url, {
    method: "GET",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-content--collection-">
            <blockquote>
            <p>Example response (200, Listado paginado):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Operaci&oacute;n exitosa&quot;,
    &quot;data&quot;: [
        {
            &quot;collection&quot;: &quot;blog&quot;,
            &quot;platform&quot;: {
                &quot;id&quot;: 1,
                &quot;slug&quot;: &quot;portfolio&quot;,
                &quot;name&quot;: &quot;Portfolio&quot;
            },
            &quot;id&quot;: 10,
            &quot;slug&quot;: &quot;guia-antenas-lora&quot;,
            &quot;type&quot;: &quot;blog&quot;,
            &quot;locale&quot;: &quot;es&quot;,
            &quot;available_locales&quot;: [
                &quot;es&quot;
            ],
            &quot;title&quot;: &quot;Gu&iacute;a pr&aacute;ctica de antenas LoRa&quot;,
            &quot;status&quot;: &quot;draft&quot;,
            &quot;is_active&quot;: true,
            &quot;featured&quot;: false,
            &quot;is_obsolete&quot;: false,
            &quot;public_url&quot;: &quot;https://api.raupulus.dev/api/v2/platforms/portfolio/contents/guia-antenas-lora&quot;,
            &quot;scheduled_at&quot;: null,
            &quot;published_at&quot;: null,
            &quot;created_at&quot;: &quot;2026-12-07T09:00:00.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-12-07T09:00:00.000000Z&quot;
        }
    ],
    &quot;meta&quot;: {
        &quot;total&quot;: 1,
        &quot;per_page&quot;: 25,
        &quot;current_page&quot;: 1,
        &quot;last_page&quot;: 1,
        &quot;from&quot;: 1,
        &quot;to&quot;: 1
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Colección no registrada):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;La colecci&oacute;n solicitada no est&aacute; registrada en esta instancia.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Falta platform o filtros inválidos):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Los datos proporcionados no son v&aacute;lidos.&quot;,
    &quot;errors&quot;: {
        &quot;platform&quot;: [
            &quot;El par&aacute;metro platform es obligatorio.&quot;
        ]
    }
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v2-content--collection-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v2-content--collection-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-content--collection-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-content--collection-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-content--collection-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v2-content--collection-" data-method="GET"
      data-path="api/v2/content/{collection}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v2-content--collection-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-content--collection-"
                    onclick="tryItOut('GETapi-v2-content--collection-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-content--collection-"
                    onclick="cancelTryOut('GETapi-v2-content--collection-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-content--collection-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/content/{collection}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v2-content--collection-"
               value="Bearer {TU_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TU_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v2-content--collection-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v2-content--collection-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>collection</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="collection"                data-endpoint="GETapi-v2-content--collection-"
               value="guides"
               data-component="url">
    <br>
<p>Colección destino o alias: cualquier tipo existente en <code>content_available_types</code> (p. ej. <code>blog</code>/<code>posts</code>, <code>guides</code>/<code>guide</code>, <code>pages</code>/<code>page</code>, <code>projects</code>/<code>project</code>, <code>news</code>/<code>new</code>, <code>documentation</code>/<code>docs</code>, <code>sections</code>, <code>devices</code>, <code>products</code>, <code>advertising</code>, <code>sponsored</code> o cualquier tipo nuevo creado en BD). Example: <code>guides</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>platform</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="platform"                data-endpoint="GETapi-v2-content--collection-"
               value="portfolio"
               data-component="query">
    <br>
<p>Slug de la plataforma destino (sin valor por defecto). Example: <code>portfolio</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>per_page</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="per_page"                data-endpoint="GETapi-v2-content--collection-"
               value="25"
               data-component="query">
    <br>
<p>Elementos por página (1 a 100, por defecto 25). Example: <code>25</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>status</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="status"                data-endpoint="GETapi-v2-content--collection-"
               value="draft"
               data-component="query">
    <br>
<p>Filtrar por estado (<code>draft</code>, <code>programmed</code>, <code>scheduled</code>, <code>published</code>, <code>not-published</code>, <code>copyright-protected</code>, <code>to-remove</code>). Example: <code>draft</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>locale</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="locale"                data-endpoint="GETapi-v2-content--collection-"
               value="es"
               data-component="query">
    <br>
<p>Idioma (<code>es</code>). Example: <code>es</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>updated_since</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="updated_since"                data-endpoint="GETapi-v2-content--collection-"
               value="2026-12-01T00:00:00Z"
               data-component="query">
    <br>
<p>Fecha ISO 8601 mínima de <code>updated_at</code> (normalizada a UTC). Example: <code>2026-12-01T00:00:00Z</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>q</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="q"                data-endpoint="GETapi-v2-content--collection-"
               value="lora"
               data-component="query">
    <br>
<p>Búsqueda parcial por slug o título. Example: <code>lora</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>platform</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="platform"                data-endpoint="GETapi-v2-content--collection-"
               value="b"
               data-component="body">
    <br>
<p>Must not be greater than 255 characters. Example: <code>b</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>per_page</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="per_page"                data-endpoint="GETapi-v2-content--collection-"
               value="22"
               data-component="body">
    <br>
<p>Must be at least 1. Must not be greater than 100. Example: <code>22</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>status</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="status"                data-endpoint="GETapi-v2-content--collection-"
               value="architecto"
               data-component="body">
    <br>
<p>Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>locale</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="locale"                data-endpoint="GETapi-v2-content--collection-"
               value="sr_BA"
               data-component="body">
    <br>
<p>Example: <code>sr_BA</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>updated_since</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="updated_since"                data-endpoint="GETapi-v2-content--collection-"
               value="2026-12-24T14:20:40"
               data-component="body">
    <br>
<p>Must be a valid date. Example: <code>2026-12-24T14:20:40</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>q</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="q"                data-endpoint="GETapi-v2-content--collection-"
               value="n"
               data-component="body">
    <br>
<p>Must not be greater than 120 characters. Example: <code>n</code></p>
        </div>
        </form>

                    <h2 id="ingesta-de-contenidos-POSTapi-v2-content--collection-">Crea una nueva entrada en la colección y plataforma indicadas.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Devuelve <code>409 Conflict</code> si el slug ya existe en esa plataforma (incluso en papelera).</p>

<span id="example-requests-POSTapi-v2-content--collection-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "https://api.raupulus.dev/api/v2/content/blog" \
    --header "Authorization: Bearer {TU_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"platform\": \"portfolio\",
    \"locale\": \"es\",
    \"slug\": \"guia-antenas-lora\",
    \"title\": \"Guía práctica de antenas LoRa\",
    \"status\": \"draft\",
    \"is_active\": true,
    \"featured\": false,
    \"description\": \"Resumen conciso sobre ganancia dBi y línea de visión en bandas ISM.\",
    \"content\": \"## Introducción\\n\\nContenido en **Markdown** nativo.\",
    \"category\": \"Electrónica\",
    \"subcategory\": \"Radiofrecuencia\",
    \"categories\": [
        \"Hardware\"
    ],
    \"tag\": \"LoRa\",
    \"tags\": [
        \"Programación\"
    ],
    \"cover_file_id\": 41,
    \"inline_file_ids\": [
        42
    ],
    \"gallery\": [
        {
            \"file_id\": 43,
            \"caption\": \"Mástil en azotea despejada\",
            \"position\": 0
        }
    ],
    \"youtube_url\": \"https:\\/\\/www.youtube.com\\/watch?v=dQw4w9WgXcQ\",
    \"seo\": {
        \"title\": \"Guía de antenas LoRa\",
        \"description\": \"Cómo elegir antenas y calcular ganancia en redes LoRa.\",
        \"keywords\": \"lora, antenas, dbi\"
    },
    \"published_at\": \"2026-12-07T10:00:00+01:00\",
    \"created_at\": \"2026-12-01T09:00:00+01:00\",
    \"updated_at\": \"2026-12-07T10:00:00+01:00\",
    \"extra\": {
        \"technologies\": [
            \"Laravel\",
            \"ESP32\"
        ],
        \"is_obsolete\": false,
        \"visibility\": {
            \"home\": true,
            \"search\": true
        },
        \"comments\": {
            \"enabled\": true,
            \"anonymous\": false
        },
        \"seo\": {
            \"image_id\": 16
        }
    }
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/content/blog"
);

const headers = {
    "Authorization": "Bearer {TU_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "platform": "portfolio",
    "locale": "es",
    "slug": "guia-antenas-lora",
    "title": "Guía práctica de antenas LoRa",
    "status": "draft",
    "is_active": true,
    "featured": false,
    "description": "Resumen conciso sobre ganancia dBi y línea de visión en bandas ISM.",
    "content": "## Introducción\n\nContenido en **Markdown** nativo.",
    "category": "Electrónica",
    "subcategory": "Radiofrecuencia",
    "categories": [
        "Hardware"
    ],
    "tag": "LoRa",
    "tags": [
        "Programación"
    ],
    "cover_file_id": 41,
    "inline_file_ids": [
        42
    ],
    "gallery": [
        {
            "file_id": 43,
            "caption": "Mástil en azotea despejada",
            "position": 0
        }
    ],
    "youtube_url": "https:\/\/www.youtube.com\/watch?v=dQw4w9WgXcQ",
    "seo": {
        "title": "Guía de antenas LoRa",
        "description": "Cómo elegir antenas y calcular ganancia en redes LoRa.",
        "keywords": "lora, antenas, dbi"
    },
    "published_at": "2026-12-07T10:00:00+01:00",
    "created_at": "2026-12-01T09:00:00+01:00",
    "updated_at": "2026-12-07T10:00:00+01:00",
    "extra": {
        "technologies": [
            "Laravel",
            "ESP32"
        ],
        "is_obsolete": false,
        "visibility": {
            "home": true,
            "search": true
        },
        "comments": {
            "enabled": true,
            "anonymous": false
        },
        "seo": {
            "image_id": 16
        }
    }
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v2-content--collection-">
            <blockquote>
            <p>Example response (201, Contenido creado):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Contenido creado correctamente.&quot;,
    &quot;data&quot;: {
        &quot;collection&quot;: &quot;blog&quot;,
        &quot;platform&quot;: {
            &quot;id&quot;: 1,
            &quot;slug&quot;: &quot;portfolio&quot;,
            &quot;name&quot;: &quot;Portfolio&quot;
        },
        &quot;id&quot;: 10,
        &quot;slug&quot;: &quot;guia-antenas-lora&quot;,
        &quot;type&quot;: &quot;blog&quot;,
        &quot;locale&quot;: &quot;es&quot;,
        &quot;available_locales&quot;: [
            &quot;es&quot;
        ],
        &quot;title&quot;: &quot;Gu&iacute;a pr&aacute;ctica de antenas LoRa&quot;,
        &quot;description&quot;: &quot;Resumen conciso.&quot;,
        &quot;content&quot;: &quot;## Introducci&oacute;n\n\nContenido en **Markdown**.&quot;,
        &quot;status&quot;: &quot;draft&quot;,
        &quot;is_active&quot;: true,
        &quot;featured&quot;: false,
        &quot;is_obsolete&quot;: false,
        &quot;public_url&quot;: &quot;https://api.raupulus.dev/api/v2/platforms/portfolio/contents/guia-antenas-lora&quot;,
        &quot;youtube_url&quot;: null,
        &quot;youtube_embed_url&quot;: null,
        &quot;cover&quot;: null,
        &quot;gallery&quot;: [],
        &quot;inline_files&quot;: [],
        &quot;categories&quot;: [],
        &quot;tags&quot;: [],
        &quot;technologies&quot;: [],
        &quot;seo&quot;: {
            &quot;title&quot;: &quot;Gu&iacute;a pr&aacute;ctica de antenas LoRa&quot;,
            &quot;description&quot;: &quot;Resumen conciso.&quot;,
            &quot;keywords&quot;: null,
            &quot;image_id&quot;: null,
            &quot;image_alt&quot;: null,
            &quot;distribution&quot;: &quot;global&quot;,
            &quot;revisit_after&quot;: &quot;7 days&quot;,
            &quot;robots&quot;: &quot;index, follow&quot;,
            &quot;og_type&quot;: &quot;website&quot;,
            &quot;twitter_card&quot;: &quot;summary&quot;,
            &quot;twitter_creator&quot;: null
        },
        &quot;metadata&quot;: {
            &quot;web&quot;: null,
            &quot;telegram_channel&quot;: null,
            &quot;youtube_channel&quot;: null,
            &quot;youtube_video&quot;: null,
            &quot;youtube_video_id&quot;: null,
            &quot;gitlab&quot;: null,
            &quot;github&quot;: null,
            &quot;mastodon&quot;: null,
            &quot;twitter&quot;: null
        },
        &quot;visibility&quot;: {
            &quot;home&quot;: false,
            &quot;menu&quot;: false,
            &quot;footer&quot;: false,
            &quot;sidebar&quot;: false,
            &quot;search&quot;: true,
            &quot;archive&quot;: false,
            &quot;rss&quot;: false,
            &quot;sitemap&quot;: false,
            &quot;sitemap_news&quot;: false
        },
        &quot;comments&quot;: {
            &quot;enabled&quot;: false,
            &quot;anonymous&quot;: false
        },
        &quot;scheduled_at&quot;: null,
        &quot;published_at&quot;: null,
        &quot;created_at&quot;: &quot;2026-12-07T09:00:00.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-12-07T09:00:00.000000Z&quot;
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (409, Slug duplicado en la plataforma):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Ya existe un contenido con ese slug en la plataforma indicada.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Datos inválidos):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Los datos proporcionados no son v&aacute;lidos.&quot;,
    &quot;errors&quot;: {
        &quot;platform&quot;: [
            &quot;El par&aacute;metro platform es obligatorio.&quot;
        ]
    }
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-v2-content--collection-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v2-content--collection-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v2-content--collection-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v2-content--collection-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v2-content--collection-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v2-content--collection-" data-method="POST"
      data-path="api/v2/content/{collection}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v2-content--collection-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v2-content--collection-"
                    onclick="tryItOut('POSTapi-v2-content--collection-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v2-content--collection-"
                    onclick="cancelTryOut('POSTapi-v2-content--collection-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v2-content--collection-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v2/content/{collection}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-v2-content--collection-"
               value="Bearer {TU_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TU_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v2-content--collection-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v2-content--collection-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>collection</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="collection"                data-endpoint="POSTapi-v2-content--collection-"
               value="blog"
               data-component="url">
    <br>
<p>Colección destino o alias. Example: <code>blog</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>platform</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="platform"                data-endpoint="POSTapi-v2-content--collection-"
               value="portfolio"
               data-component="body">
    <br>
<p>Slug obligatorio de la plataforma destino (sin plataforma por defecto; consultar <code>GET /api/v2/content/collections</code>). Must not be greater than 255 characters. Example: <code>portfolio</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>locale</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="locale"                data-endpoint="POSTapi-v2-content--collection-"
               value="es"
               data-component="body">
    <br>
<p>Idioma del contenido (instancia monolingüe; solo acepta <code>es</code> o <code>null</code>). Example: <code>es</code></p>
Must be one of:
<ul style="list-style-type: square;"><li><code>es</code></li></ul>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>slug</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="slug"                data-endpoint="POSTapi-v2-content--collection-"
               value="guia-antenas-lora"
               data-component="body">
    <br>
<p>Identificador URL único por plataforma en kebab-case (obligatorio en POST; no admite slugs reservados como <code>highlights</code>). Must match the regex /^[a-z0-9]+(?:-[a-z0-9]+)*$/. Must not be one of <code>highlights</code> Must not be greater than 255 characters. Example: <code>guia-antenas-lora</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>title</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="title"                data-endpoint="POSTapi-v2-content--collection-"
               value="Guía práctica de antenas LoRa"
               data-component="body">
    <br>
<p>Título de la entrada (máx. 255 caracteres). Must not be greater than 255 characters. Example: <code>Guía práctica de antenas LoRa</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>status</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="status"                data-endpoint="POSTapi-v2-content--collection-"
               value="draft"
               data-component="body">
    <br>
<p>Estado de publicación (<code>draft</code>, <code>programmed</code>, <code>scheduled</code>, <code>published</code>, <code>not-published</code>, <code>copyright-protected</code>, <code>to-remove</code>). Por defecto <code>draft</code> al crear; nunca se degrada si llega <code>null</code> en PATCH. Un contenido publicado no puede retroceder a otro estado. Example: <code>draft</code></p>
Must be one of:
<ul style="list-style-type: square;"><li><code>draft</code></li> <li><code>programmed</code></li> <li><code>scheduled</code></li> <li><code>published</code></li> <li><code>not-published</code></li> <li><code>copyright-protected</code></li> <li><code>to-remove</code></li></ul>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>is_active</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="POSTapi-v2-content--collection-" style="display: none">
            <input type="radio" name="is_active"
                   value="true"
                   data-endpoint="POSTapi-v2-content--collection-"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="POSTapi-v2-content--collection-" style="display: none">
            <input type="radio" name="is_active"
                   value="false"
                   data-endpoint="POSTapi-v2-content--collection-"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Indica si el contenido está activo. Un contenido se sirve públicamente cuando <code>status = published</code> e <code>is_active = true</code>. Example: <code>true</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>featured</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="POSTapi-v2-content--collection-" style="display: none">
            <input type="radio" name="featured"
                   value="true"
                   data-endpoint="POSTapi-v2-content--collection-"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="POSTapi-v2-content--collection-" style="display: none">
            <input type="radio" name="featured"
                   value="false"
                   data-endpoint="POSTapi-v2-content--collection-"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Marca si el contenido es destacado (<code>is_featured</code>). Por defecto <code>false</code>. Example: <code>false</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>description</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="description"                data-endpoint="POSTapi-v2-content--collection-"
               value="Resumen conciso sobre ganancia dBi y línea de visión en bandas ISM."
               data-component="body">
    <br>
<p>Extracto o resumen editorial (<code>contents.excerpt</code>, máx. 1023 caracteres). Must not be greater than 1023 characters. Example: <code>Resumen conciso sobre ganancia dBi y línea de visión en bandas ISM.</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>content</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="content"                data-endpoint="POSTapi-v2-content--collection-"
               value="## Introducción

Contenido en **Markdown** nativo."
               data-component="body">
    <br>
<p>Cuerpo principal en Markdown nativo (saneado obligatoriamente contra XSS). Example: `## Introducción</p>
<p>Contenido en <strong>Markdown</strong> nativo.`</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>category</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="category"                data-endpoint="POSTapi-v2-content--collection-"
               value="Electrónica"
               data-component="body">
    <br>
<p>Nombre o slug de la categoría principal (<code>is_main = true</code>). Must not be greater than 100 characters. Example: <code>Electrónica</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>subcategory</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="subcategory"                data-endpoint="POSTapi-v2-content--collection-"
               value="Radiofrecuencia"
               data-component="body">
    <br>
<p>Nombre o slug de la subcategoría secundaria (se crea como hija de <code>category</code> si no existe; nunca reparenta categorías raíz existentes). Must not be greater than 100 characters. Example: <code>Radiofrecuencia</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>categories</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="categories[0]"                data-endpoint="POSTapi-v2-content--collection-"
               data-component="body">
        <input type="text" style="display: none"
               name="categories[1]"                data-endpoint="POSTapi-v2-content--collection-"
               data-component="body">
    <br>
<p>Nombre o slug de cada categoría adicional (máx. 100 caracteres). Must not be greater than 100 characters.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>tag</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="tag"                data-endpoint="POSTapi-v2-content--collection-"
               value="LoRa"
               data-component="body">
    <br>
<p>Nombre o slug de la etiqueta principal. Must not be greater than 100 characters. Example: <code>LoRa</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>tags</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="tags[0]"                data-endpoint="POSTapi-v2-content--collection-"
               data-component="body">
        <input type="text" style="display: none"
               name="tags[1]"                data-endpoint="POSTapi-v2-content--collection-"
               data-component="body">
    <br>
<p>Nombre o slug de cada etiqueta adicional (máx. 100 caracteres). Must not be greater than 100 characters.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>cover_file_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="cover_file_id"                data-endpoint="POSTapi-v2-content--collection-"
               value="41"
               data-component="body">
    <br>
<p>ID de un archivo de imagen subido previamente vía <code>POST /api/v2/content/media</code>. Example: <code>41</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>inline_file_ids</code></b>&nbsp;&nbsp;
<small>integer[]</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="inline_file_ids[0]"                data-endpoint="POSTapi-v2-content--collection-"
               data-component="body">
        <input type="number" style="display: none"
               name="inline_file_ids[1]"                data-endpoint="POSTapi-v2-content--collection-"
               data-component="body">
    <br>
<p>ID numérico de un registro <code>File</code> existente en disco y autorizado para el actor.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
        <details>
            <summary style="padding-bottom: 10px;">
                <b style="line-height: 2;"><code>gallery</code></b>&nbsp;&nbsp;
<small>object[]</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
<br>
<p>Imágenes ordenadas de la galería propia (<code>aspect_ratio = free</code>, máx. 30). El texto <code>alt</code> vive en <code>files.alt</code>. Must not have more than 30 items.</p>
            </summary>
                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>file_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="gallery.0.file_id"                data-endpoint="POSTapi-v2-content--collection-"
               value="43"
               data-component="body">
    <br>
<p>ID de un registro <code>File</code> de tipo imagen válido en BD y disco. Example: <code>43</code></p>
                    </div>
                                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>caption</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="gallery.0.caption"                data-endpoint="POSTapi-v2-content--collection-"
               value="Mástil en azotea despejada"
               data-component="body">
    <br>
<p>Pie de foto opcional en la galería (máx. 511 caracteres). Must not be greater than 511 characters. Example: <code>Mástil en azotea despejada</code></p>
                    </div>
                                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>position</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="gallery.0.position"                data-endpoint="POSTapi-v2-content--collection-"
               value="0"
               data-component="body">
    <br>
<p>Posición de ordenación en la galería (<code>0</code> a <code>1000</code>). Must be at least 0. Must not be greater than 1000. Example: <code>0</code></p>
                    </div>
                                    </details>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>youtube_url</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="youtube_url"                data-endpoint="POSTapi-v2-content--collection-"
               value="https://www.youtube.com/watch?v=dQw4w9WgXcQ"
               data-component="body">
    <br>
<p>URL opcional de vídeo de YouTube (<code>watch?v=</code>, <code>youtu.be/</code>, <code>embed/</code>, <code>shorts/</code>). Se normaliza en <code>content_metadata</code>. Must match the regex #^https?://(?:www.|m.)?(?:youtube.com/(?:watch\?(?:.<em>&amp;)?v=|embed/|shorts/)|youtu.be/|youtube-nocookie.com/embed/)([A-Za-z0-9_-]{6,20})(?:[?&amp;][^\s]</em>)?$#i. Must not be greater than 255 characters. Example: <code>https://www.youtube.com/watch?v=dQw4w9WgXcQ</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
        <details>
            <summary style="padding-bottom: 10px;">
                <b style="line-height: 2;"><code>seo</code></b>&nbsp;&nbsp;
<small>object</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
<br>
<p>Metadatos SEO (<code>content_seo</code>). En PATCH solo se actualizan las subclaves enviadas.</p>
            </summary>
                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>title</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="seo.title"                data-endpoint="POSTapi-v2-content--collection-"
               value="Guía de antenas LoRa"
               data-component="body">
    <br>
<p>Título Open Graph / SEO (<code>content_seo.og_title</code>, máx. 255 caracteres). Must not be greater than 255 characters. Example: <code>Guía de antenas LoRa</code></p>
                    </div>
                                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>description</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="seo.description"                data-endpoint="POSTapi-v2-content--collection-"
               value="Cómo elegir antenas y calcular ganancia en redes LoRa."
               data-component="body">
    <br>
<p>Meta descripción SEO (<code>content_seo.description</code>, máx. 255 caracteres). Must not be greater than 255 characters. Example: <code>Cómo elegir antenas y calcular ganancia en redes LoRa.</code></p>
                    </div>
                                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>keywords</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="seo.keywords"                data-endpoint="POSTapi-v2-content--collection-"
               value="lora, antenas, dbi"
               data-component="body">
    <br>
<p>Palabras clave SEO separadas por comas (<code>content_seo.keywords</code>, máx. 511 caracteres). Must not be greater than 511 characters. Example: <code>lora, antenas, dbi</code></p>
                    </div>
                                    </details>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>published_at</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="published_at"                data-endpoint="POSTapi-v2-content--collection-"
               value="2026-12-07T10:00:00+01:00"
               data-component="body">
    <br>
<p>Fecha de publicación ISO 8601 (normalizada a UTC). Must be a valid date. Example: <code>2026-12-07T10:00:00+01:00</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>created_at</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="created_at"                data-endpoint="POSTapi-v2-content--collection-"
               value="2026-12-01T09:00:00+01:00"
               data-component="body">
    <br>
<p>Fecha original de creación ISO 8601 (normalizada a UTC). Must be a valid date. Example: <code>2026-12-01T09:00:00+01:00</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>updated_at</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="updated_at"                data-endpoint="POSTapi-v2-content--collection-"
               value="2026-12-07T10:00:00+01:00"
               data-component="body">
    <br>
<p>Fecha de última edición ISO 8601 (normalizada a UTC). Must be a valid date. Example: <code>2026-12-07T10:00:00+01:00</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
        <details>
            <summary style="padding-bottom: 10px;">
                <b style="line-height: 2;"><code>extra</code></b>&nbsp;&nbsp;
<small>object</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
<br>
<p>Opciones extendidas de <code>Content</code>: <code>technologies</code>, <code>visibility</code>, <code>comments</code>, <code>is_obsolete</code>, <code>scheduled_at</code>, <code>metadata</code> y campos avanzados de <code>seo</code>.</p>
            </summary>
                                                <div style=" margin-left: 14px; clear: unset;">
        <details>
            <summary style="padding-bottom: 10px;">
                <b style="line-height: 2;"><code>seo</code></b>&nbsp;&nbsp;
<small>object</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
<br>

            </summary>
                                                <div style="margin-left: 28px; clear: unset;">
                        <b style="line-height: 2;"><code>image_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="extra.seo.image_id"                data-endpoint="POSTapi-v2-content--collection-"
               value="16"
               data-component="body">
    <br>
<p>Example: <code>16</code></p>
                    </div>
                                    </details>
        </div>
                                        </details>
        </div>
        </form>

                    <h2 id="ingesta-de-contenidos-GETapi-v2-content--collection---slug-">Consulta una entrada por colección, slug y plataforma obligatoria (incluyendo borradores e inactivas).</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-v2-content--collection---slug-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "https://api.raupulus.dev/api/v2/content/blog/guia-antenas-lora?platform=portfolio&amp;locale=es" \
    --header "Authorization: Bearer {TU_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"platform\": \"b\",
    \"locale\": \"sr_BA\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/content/blog/guia-antenas-lora"
);

const params = {
    "platform": "portfolio",
    "locale": "es",
};
Object.keys(params)
    .forEach(key =&gt; url.searchParams.append(key, params[key]));

const headers = {
    "Authorization": "Bearer {TU_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "platform": "b",
    "locale": "sr_BA"
};

fetch(url, {
    method: "GET",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-content--collection---slug-">
            <blockquote>
            <p>Example response (200, Detalle de entrada):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Operaci&oacute;n exitosa&quot;,
    &quot;data&quot;: {
        &quot;collection&quot;: &quot;blog&quot;,
        &quot;platform&quot;: {
            &quot;id&quot;: 1,
            &quot;slug&quot;: &quot;portfolio&quot;,
            &quot;name&quot;: &quot;Portfolio&quot;
        },
        &quot;id&quot;: 10,
        &quot;slug&quot;: &quot;guia-antenas-lora&quot;,
        &quot;type&quot;: &quot;blog&quot;,
        &quot;locale&quot;: &quot;es&quot;,
        &quot;available_locales&quot;: [
            &quot;es&quot;
        ],
        &quot;title&quot;: &quot;Gu&iacute;a pr&aacute;ctica de antenas LoRa&quot;,
        &quot;description&quot;: &quot;Resumen conciso.&quot;,
        &quot;content&quot;: &quot;## Introducci&oacute;n\n\nContenido en **Markdown**.&quot;,
        &quot;status&quot;: &quot;draft&quot;,
        &quot;is_active&quot;: true,
        &quot;featured&quot;: false,
        &quot;is_obsolete&quot;: false,
        &quot;public_url&quot;: &quot;https://api.raupulus.dev/api/v2/platforms/portfolio/contents/guia-antenas-lora&quot;,
        &quot;youtube_url&quot;: null,
        &quot;youtube_embed_url&quot;: null,
        &quot;cover&quot;: null,
        &quot;gallery&quot;: [],
        &quot;inline_files&quot;: [],
        &quot;categories&quot;: [],
        &quot;tags&quot;: [],
        &quot;technologies&quot;: [],
        &quot;seo&quot;: {
            &quot;title&quot;: &quot;Gu&iacute;a pr&aacute;ctica de antenas LoRa&quot;,
            &quot;description&quot;: &quot;Resumen conciso.&quot;,
            &quot;keywords&quot;: null,
            &quot;image_id&quot;: null,
            &quot;image_alt&quot;: null,
            &quot;distribution&quot;: &quot;global&quot;,
            &quot;revisit_after&quot;: &quot;7 days&quot;,
            &quot;robots&quot;: &quot;index, follow&quot;,
            &quot;og_type&quot;: &quot;website&quot;,
            &quot;twitter_card&quot;: &quot;summary&quot;,
            &quot;twitter_creator&quot;: null
        },
        &quot;metadata&quot;: {
            &quot;web&quot;: null,
            &quot;telegram_channel&quot;: null,
            &quot;youtube_channel&quot;: null,
            &quot;youtube_video&quot;: null,
            &quot;youtube_video_id&quot;: null,
            &quot;gitlab&quot;: null,
            &quot;github&quot;: null,
            &quot;mastodon&quot;: null,
            &quot;twitter&quot;: null
        },
        &quot;visibility&quot;: {
            &quot;home&quot;: false,
            &quot;menu&quot;: false,
            &quot;footer&quot;: false,
            &quot;sidebar&quot;: false,
            &quot;search&quot;: true,
            &quot;archive&quot;: false,
            &quot;rss&quot;: false,
            &quot;sitemap&quot;: false,
            &quot;sitemap_news&quot;: false
        },
        &quot;comments&quot;: {
            &quot;enabled&quot;: false,
            &quot;anonymous&quot;: false
        },
        &quot;scheduled_at&quot;: null,
        &quot;published_at&quot;: null,
        &quot;created_at&quot;: &quot;2026-12-07T09:00:00.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-12-07T09:00:00.000000Z&quot;
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Sin permisos (Admin sobre contenido de SuperAdmin)):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;No autorizado para realizar esta acci&oacute;n&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Colección o entrada no encontrada):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Recurso no encontrado&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Falta platform o locale inválido):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Los datos proporcionados no son v&aacute;lidos.&quot;,
    &quot;errors&quot;: {
        &quot;platform&quot;: [
            &quot;El par&aacute;metro platform es obligatorio.&quot;
        ]
    }
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v2-content--collection---slug-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v2-content--collection---slug-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-content--collection---slug-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-content--collection---slug-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-content--collection---slug-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v2-content--collection---slug-" data-method="GET"
      data-path="api/v2/content/{collection}/{slug}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v2-content--collection---slug-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-content--collection---slug-"
                    onclick="tryItOut('GETapi-v2-content--collection---slug-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-content--collection---slug-"
                    onclick="cancelTryOut('GETapi-v2-content--collection---slug-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-content--collection---slug-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/content/{collection}/{slug}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v2-content--collection---slug-"
               value="Bearer {TU_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TU_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v2-content--collection---slug-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v2-content--collection---slug-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>collection</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="collection"                data-endpoint="GETapi-v2-content--collection---slug-"
               value="blog"
               data-component="url">
    <br>
<p>Colección destino o alias. Example: <code>blog</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>slug</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="slug"                data-endpoint="GETapi-v2-content--collection---slug-"
               value="guia-antenas-lora"
               data-component="url">
    <br>
<p>Slug de la entrada. Example: <code>guia-antenas-lora</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>platform</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="platform"                data-endpoint="GETapi-v2-content--collection---slug-"
               value="portfolio"
               data-component="query">
    <br>
<p>Slug de la plataforma destino. Example: <code>portfolio</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>locale</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="locale"                data-endpoint="GETapi-v2-content--collection---slug-"
               value="es"
               data-component="query">
    <br>
<p>Idioma (<code>es</code>). Example: <code>es</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>platform</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="platform"                data-endpoint="GETapi-v2-content--collection---slug-"
               value="b"
               data-component="body">
    <br>
<p>Must not be greater than 255 characters. Example: <code>b</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>locale</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="locale"                data-endpoint="GETapi-v2-content--collection---slug-"
               value="sr_BA"
               data-component="body">
    <br>
<p>Example: <code>sr_BA</code></p>
        </div>
        </form>

                    <h2 id="ingesta-de-contenidos-PUTapi-v2-content--collection---slug-">Actualiza una entrada existente (`PUT` actualización completa o `PATCH` actualización parcial
sin pisar subclaves SEO omitidas ni degradar `status` si llega `null`).</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-PUTapi-v2-content--collection---slug-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "https://api.raupulus.dev/api/v2/content/blog/guia-antenas-lora" \
    --header "Authorization: Bearer {TU_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"platform\": \"portfolio\",
    \"locale\": \"es\",
    \"slug\": \"guia-antenas-lora\",
    \"title\": \"Guía práctica de antenas LoRa\",
    \"status\": \"draft\",
    \"is_active\": true,
    \"featured\": false,
    \"description\": \"Resumen conciso sobre ganancia dBi y línea de visión en bandas ISM.\",
    \"content\": \"## Introducción\\n\\nContenido en **Markdown** nativo.\",
    \"category\": \"Electrónica\",
    \"subcategory\": \"Radiofrecuencia\",
    \"categories\": [
        \"Hardware\"
    ],
    \"tag\": \"LoRa\",
    \"tags\": [
        \"Programación\"
    ],
    \"cover_file_id\": 41,
    \"inline_file_ids\": [
        42
    ],
    \"gallery\": [
        {
            \"file_id\": 43,
            \"caption\": \"Mástil en azotea despejada\",
            \"position\": 0
        }
    ],
    \"youtube_url\": \"https:\\/\\/www.youtube.com\\/watch?v=dQw4w9WgXcQ\",
    \"seo\": {
        \"title\": \"Guía de antenas LoRa\",
        \"description\": \"Cómo elegir antenas y calcular ganancia en redes LoRa.\",
        \"keywords\": \"lora, antenas, dbi\"
    },
    \"published_at\": \"2026-12-07T10:00:00+01:00\",
    \"created_at\": \"2026-12-01T09:00:00+01:00\",
    \"updated_at\": \"2026-12-07T10:00:00+01:00\",
    \"extra\": {
        \"technologies\": [
            \"Laravel\",
            \"ESP32\"
        ],
        \"is_obsolete\": false,
        \"visibility\": {
            \"home\": true,
            \"search\": true
        },
        \"comments\": {
            \"enabled\": true,
            \"anonymous\": false
        },
        \"seo\": {
            \"image_id\": 16
        }
    }
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/content/blog/guia-antenas-lora"
);

const headers = {
    "Authorization": "Bearer {TU_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "platform": "portfolio",
    "locale": "es",
    "slug": "guia-antenas-lora",
    "title": "Guía práctica de antenas LoRa",
    "status": "draft",
    "is_active": true,
    "featured": false,
    "description": "Resumen conciso sobre ganancia dBi y línea de visión en bandas ISM.",
    "content": "## Introducción\n\nContenido en **Markdown** nativo.",
    "category": "Electrónica",
    "subcategory": "Radiofrecuencia",
    "categories": [
        "Hardware"
    ],
    "tag": "LoRa",
    "tags": [
        "Programación"
    ],
    "cover_file_id": 41,
    "inline_file_ids": [
        42
    ],
    "gallery": [
        {
            "file_id": 43,
            "caption": "Mástil en azotea despejada",
            "position": 0
        }
    ],
    "youtube_url": "https:\/\/www.youtube.com\/watch?v=dQw4w9WgXcQ",
    "seo": {
        "title": "Guía de antenas LoRa",
        "description": "Cómo elegir antenas y calcular ganancia en redes LoRa.",
        "keywords": "lora, antenas, dbi"
    },
    "published_at": "2026-12-07T10:00:00+01:00",
    "created_at": "2026-12-01T09:00:00+01:00",
    "updated_at": "2026-12-07T10:00:00+01:00",
    "extra": {
        "technologies": [
            "Laravel",
            "ESP32"
        ],
        "is_obsolete": false,
        "visibility": {
            "home": true,
            "search": true
        },
        "comments": {
            "enabled": true,
            "anonymous": false
        },
        "seo": {
            "image_id": 16
        }
    }
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v2-content--collection---slug-">
            <blockquote>
            <p>Example response (200, Contenido actualizado):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Contenido actualizado correctamente.&quot;,
    &quot;data&quot;: {
        &quot;collection&quot;: &quot;blog&quot;,
        &quot;platform&quot;: {
            &quot;id&quot;: 1,
            &quot;slug&quot;: &quot;portfolio&quot;,
            &quot;name&quot;: &quot;Portfolio&quot;
        },
        &quot;id&quot;: 10,
        &quot;slug&quot;: &quot;guia-antenas-lora&quot;,
        &quot;type&quot;: &quot;blog&quot;,
        &quot;locale&quot;: &quot;es&quot;,
        &quot;available_locales&quot;: [
            &quot;es&quot;
        ],
        &quot;title&quot;: &quot;Gu&iacute;a actualizada&quot;,
        &quot;description&quot;: &quot;Resumen actualizado.&quot;,
        &quot;content&quot;: &quot;## Introducci&oacute;n\n\nContenido actualizado.&quot;,
        &quot;status&quot;: &quot;published&quot;,
        &quot;is_active&quot;: true,
        &quot;featured&quot;: true,
        &quot;is_obsolete&quot;: false,
        &quot;public_url&quot;: &quot;https://api.raupulus.dev/api/v2/platforms/portfolio/contents/guia-antenas-lora&quot;,
        &quot;youtube_url&quot;: null,
        &quot;youtube_embed_url&quot;: null,
        &quot;cover&quot;: null,
        &quot;gallery&quot;: [],
        &quot;inline_files&quot;: [],
        &quot;categories&quot;: [],
        &quot;tags&quot;: [],
        &quot;technologies&quot;: [],
        &quot;seo&quot;: {
            &quot;title&quot;: &quot;Gu&iacute;a actualizada&quot;,
            &quot;description&quot;: &quot;Resumen actualizado.&quot;,
            &quot;keywords&quot;: null,
            &quot;image_id&quot;: null,
            &quot;image_alt&quot;: null,
            &quot;distribution&quot;: &quot;global&quot;,
            &quot;revisit_after&quot;: &quot;7 days&quot;,
            &quot;robots&quot;: &quot;index, follow&quot;,
            &quot;og_type&quot;: &quot;website&quot;,
            &quot;twitter_card&quot;: &quot;summary&quot;,
            &quot;twitter_creator&quot;: null
        },
        &quot;metadata&quot;: {
            &quot;web&quot;: null,
            &quot;telegram_channel&quot;: null,
            &quot;youtube_channel&quot;: null,
            &quot;youtube_video&quot;: null,
            &quot;youtube_video_id&quot;: null,
            &quot;gitlab&quot;: null,
            &quot;github&quot;: null,
            &quot;mastodon&quot;: null,
            &quot;twitter&quot;: null
        },
        &quot;visibility&quot;: {
            &quot;home&quot;: false,
            &quot;menu&quot;: false,
            &quot;footer&quot;: false,
            &quot;sidebar&quot;: false,
            &quot;search&quot;: true,
            &quot;archive&quot;: false,
            &quot;rss&quot;: false,
            &quot;sitemap&quot;: false,
            &quot;sitemap_news&quot;: false
        },
        &quot;comments&quot;: {
            &quot;enabled&quot;: false,
            &quot;anonymous&quot;: false
        },
        &quot;scheduled_at&quot;: null,
        &quot;published_at&quot;: &quot;2026-12-07T09:05:00.000000Z&quot;,
        &quot;created_at&quot;: &quot;2026-12-07T09:00:00.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-12-07T09:05:00.000000Z&quot;
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Sin permisos sobre la entrada):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;No autorizado para realizar esta acci&oacute;n&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Colección o entrada no encontrada):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Recurso no encontrado&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (409, Página bloqueada por otro editor):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;La p&aacute;gina est&aacute; bloqueada por otro editor en este momento.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Validación o transición de estado inválida):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Los datos proporcionados no son v&aacute;lidos.&quot;,
    &quot;errors&quot;: {
        &quot;status_id&quot;: [
            &quot;Un contenido publicado no cambia de estado. Para retirarlo de las webs, desmarca &laquo;Activo&raquo;; para quitarlo del todo, elim&iacute;nalo.&quot;
        ]
    }
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-v2-content--collection---slug-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v2-content--collection---slug-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v2-content--collection---slug-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v2-content--collection---slug-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v2-content--collection---slug-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v2-content--collection---slug-" data-method="PUT"
      data-path="api/v2/content/{collection}/{slug}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v2-content--collection---slug-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v2-content--collection---slug-"
                    onclick="tryItOut('PUTapi-v2-content--collection---slug-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v2-content--collection---slug-"
                    onclick="cancelTryOut('PUTapi-v2-content--collection---slug-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v2-content--collection---slug-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v2/content/{collection}/{slug}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PUTapi-v2-content--collection---slug-"
               value="Bearer {TU_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TU_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v2-content--collection---slug-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v2-content--collection---slug-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>collection</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="collection"                data-endpoint="PUTapi-v2-content--collection---slug-"
               value="blog"
               data-component="url">
    <br>
<p>Colección destino o alias. Example: <code>blog</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>slug</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="slug"                data-endpoint="PUTapi-v2-content--collection---slug-"
               value="guia-antenas-lora"
               data-component="url">
    <br>
<p>Slug de la entrada existente. Example: <code>guia-antenas-lora</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>platform</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="platform"                data-endpoint="PUTapi-v2-content--collection---slug-"
               value="portfolio"
               data-component="body">
    <br>
<p>Slug obligatorio de la plataforma destino (sin plataforma por defecto; consultar <code>GET /api/v2/content/collections</code>). Must not be greater than 255 characters. Example: <code>portfolio</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>locale</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="locale"                data-endpoint="PUTapi-v2-content--collection---slug-"
               value="es"
               data-component="body">
    <br>
<p>Idioma del contenido (instancia monolingüe; solo acepta <code>es</code> o <code>null</code>). Example: <code>es</code></p>
Must be one of:
<ul style="list-style-type: square;"><li><code>es</code></li></ul>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>slug</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="slug"                data-endpoint="PUTapi-v2-content--collection---slug-"
               value="guia-antenas-lora"
               data-component="body">
    <br>
<p>Slug URL opcional; se utiliza el de la ruta. Must match the regex /^[a-z0-9]+(?:-[a-z0-9]+)*$/. Must not be one of <code>highlights</code> Must not be greater than 255 characters. Example: <code>guia-antenas-lora</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>title</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="title"                data-endpoint="PUTapi-v2-content--collection---slug-"
               value="Guía práctica de antenas LoRa"
               data-component="body">
    <br>
<p>Título de la entrada (máx. 255 caracteres). Must not be greater than 255 characters. Example: <code>Guía práctica de antenas LoRa</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>status</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="status"                data-endpoint="PUTapi-v2-content--collection---slug-"
               value="draft"
               data-component="body">
    <br>
<p>Estado de publicación (<code>draft</code>, <code>programmed</code>, <code>scheduled</code>, <code>published</code>, <code>not-published</code>, <code>copyright-protected</code>, <code>to-remove</code>). Por defecto <code>draft</code> al crear; nunca se degrada si llega <code>null</code> en PATCH. Un contenido publicado no puede retroceder a otro estado. Example: <code>draft</code></p>
Must be one of:
<ul style="list-style-type: square;"><li><code>draft</code></li> <li><code>programmed</code></li> <li><code>scheduled</code></li> <li><code>published</code></li> <li><code>not-published</code></li> <li><code>copyright-protected</code></li> <li><code>to-remove</code></li></ul>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>is_active</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="PUTapi-v2-content--collection---slug-" style="display: none">
            <input type="radio" name="is_active"
                   value="true"
                   data-endpoint="PUTapi-v2-content--collection---slug-"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-v2-content--collection---slug-" style="display: none">
            <input type="radio" name="is_active"
                   value="false"
                   data-endpoint="PUTapi-v2-content--collection---slug-"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Indica si el contenido está activo. Un contenido se sirve públicamente cuando <code>status = published</code> e <code>is_active = true</code>. Example: <code>true</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>featured</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="PUTapi-v2-content--collection---slug-" style="display: none">
            <input type="radio" name="featured"
                   value="true"
                   data-endpoint="PUTapi-v2-content--collection---slug-"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-v2-content--collection---slug-" style="display: none">
            <input type="radio" name="featured"
                   value="false"
                   data-endpoint="PUTapi-v2-content--collection---slug-"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Marca si el contenido es destacado (<code>is_featured</code>). Por defecto <code>false</code>. Example: <code>false</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>description</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="description"                data-endpoint="PUTapi-v2-content--collection---slug-"
               value="Resumen conciso sobre ganancia dBi y línea de visión en bandas ISM."
               data-component="body">
    <br>
<p>Extracto o resumen editorial (<code>contents.excerpt</code>, máx. 1023 caracteres). Must not be greater than 1023 characters. Example: <code>Resumen conciso sobre ganancia dBi y línea de visión en bandas ISM.</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>content</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="content"                data-endpoint="PUTapi-v2-content--collection---slug-"
               value="## Introducción

Contenido en **Markdown** nativo."
               data-component="body">
    <br>
<p>Cuerpo principal en Markdown nativo (saneado obligatoriamente contra XSS). Example: `## Introducción</p>
<p>Contenido en <strong>Markdown</strong> nativo.`</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>category</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="category"                data-endpoint="PUTapi-v2-content--collection---slug-"
               value="Electrónica"
               data-component="body">
    <br>
<p>Nombre o slug de la categoría principal (<code>is_main = true</code>). Must not be greater than 100 characters. Example: <code>Electrónica</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>subcategory</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="subcategory"                data-endpoint="PUTapi-v2-content--collection---slug-"
               value="Radiofrecuencia"
               data-component="body">
    <br>
<p>Nombre o slug de la subcategoría secundaria (se crea como hija de <code>category</code> si no existe; nunca reparenta categorías raíz existentes). Must not be greater than 100 characters. Example: <code>Radiofrecuencia</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>categories</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="categories[0]"                data-endpoint="PUTapi-v2-content--collection---slug-"
               data-component="body">
        <input type="text" style="display: none"
               name="categories[1]"                data-endpoint="PUTapi-v2-content--collection---slug-"
               data-component="body">
    <br>
<p>Nombre o slug de cada categoría adicional (máx. 100 caracteres). Must not be greater than 100 characters.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>tag</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="tag"                data-endpoint="PUTapi-v2-content--collection---slug-"
               value="LoRa"
               data-component="body">
    <br>
<p>Nombre o slug de la etiqueta principal. Must not be greater than 100 characters. Example: <code>LoRa</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>tags</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="tags[0]"                data-endpoint="PUTapi-v2-content--collection---slug-"
               data-component="body">
        <input type="text" style="display: none"
               name="tags[1]"                data-endpoint="PUTapi-v2-content--collection---slug-"
               data-component="body">
    <br>
<p>Nombre o slug de cada etiqueta adicional (máx. 100 caracteres). Must not be greater than 100 characters.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>cover_file_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="cover_file_id"                data-endpoint="PUTapi-v2-content--collection---slug-"
               value="41"
               data-component="body">
    <br>
<p>ID de un archivo de imagen subido previamente vía <code>POST /api/v2/content/media</code>. Example: <code>41</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>inline_file_ids</code></b>&nbsp;&nbsp;
<small>integer[]</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="inline_file_ids[0]"                data-endpoint="PUTapi-v2-content--collection---slug-"
               data-component="body">
        <input type="number" style="display: none"
               name="inline_file_ids[1]"                data-endpoint="PUTapi-v2-content--collection---slug-"
               data-component="body">
    <br>
<p>ID numérico de un registro <code>File</code> existente en disco y autorizado para el actor.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
        <details>
            <summary style="padding-bottom: 10px;">
                <b style="line-height: 2;"><code>gallery</code></b>&nbsp;&nbsp;
<small>object[]</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
<br>
<p>Imágenes ordenadas de la galería propia (<code>aspect_ratio = free</code>, máx. 30). El texto <code>alt</code> vive en <code>files.alt</code>. Must not have more than 30 items.</p>
            </summary>
                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>file_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="gallery.0.file_id"                data-endpoint="PUTapi-v2-content--collection---slug-"
               value="43"
               data-component="body">
    <br>
<p>ID de un registro <code>File</code> de tipo imagen válido en BD y disco. Example: <code>43</code></p>
                    </div>
                                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>caption</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="gallery.0.caption"                data-endpoint="PUTapi-v2-content--collection---slug-"
               value="Mástil en azotea despejada"
               data-component="body">
    <br>
<p>Pie de foto opcional en la galería (máx. 511 caracteres). Must not be greater than 511 characters. Example: <code>Mástil en azotea despejada</code></p>
                    </div>
                                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>position</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="gallery.0.position"                data-endpoint="PUTapi-v2-content--collection---slug-"
               value="0"
               data-component="body">
    <br>
<p>Posición de ordenación en la galería (<code>0</code> a <code>1000</code>). Must be at least 0. Must not be greater than 1000. Example: <code>0</code></p>
                    </div>
                                    </details>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>youtube_url</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="youtube_url"                data-endpoint="PUTapi-v2-content--collection---slug-"
               value="https://www.youtube.com/watch?v=dQw4w9WgXcQ"
               data-component="body">
    <br>
<p>URL opcional de vídeo de YouTube (<code>watch?v=</code>, <code>youtu.be/</code>, <code>embed/</code>, <code>shorts/</code>). Se normaliza en <code>content_metadata</code>. Must match the regex #^https?://(?:www.|m.)?(?:youtube.com/(?:watch\?(?:.<em>&amp;)?v=|embed/|shorts/)|youtu.be/|youtube-nocookie.com/embed/)([A-Za-z0-9_-]{6,20})(?:[?&amp;][^\s]</em>)?$#i. Must not be greater than 255 characters. Example: <code>https://www.youtube.com/watch?v=dQw4w9WgXcQ</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
        <details>
            <summary style="padding-bottom: 10px;">
                <b style="line-height: 2;"><code>seo</code></b>&nbsp;&nbsp;
<small>object</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
<br>
<p>Metadatos SEO (<code>content_seo</code>). En PATCH solo se actualizan las subclaves enviadas.</p>
            </summary>
                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>title</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="seo.title"                data-endpoint="PUTapi-v2-content--collection---slug-"
               value="Guía de antenas LoRa"
               data-component="body">
    <br>
<p>Título Open Graph / SEO (<code>content_seo.og_title</code>, máx. 255 caracteres). Must not be greater than 255 characters. Example: <code>Guía de antenas LoRa</code></p>
                    </div>
                                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>description</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="seo.description"                data-endpoint="PUTapi-v2-content--collection---slug-"
               value="Cómo elegir antenas y calcular ganancia en redes LoRa."
               data-component="body">
    <br>
<p>Meta descripción SEO (<code>content_seo.description</code>, máx. 255 caracteres). Must not be greater than 255 characters. Example: <code>Cómo elegir antenas y calcular ganancia en redes LoRa.</code></p>
                    </div>
                                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>keywords</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="seo.keywords"                data-endpoint="PUTapi-v2-content--collection---slug-"
               value="lora, antenas, dbi"
               data-component="body">
    <br>
<p>Palabras clave SEO separadas por comas (<code>content_seo.keywords</code>, máx. 511 caracteres). Must not be greater than 511 characters. Example: <code>lora, antenas, dbi</code></p>
                    </div>
                                    </details>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>published_at</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="published_at"                data-endpoint="PUTapi-v2-content--collection---slug-"
               value="2026-12-07T10:00:00+01:00"
               data-component="body">
    <br>
<p>Fecha de publicación ISO 8601 (normalizada a UTC). Must be a valid date. Example: <code>2026-12-07T10:00:00+01:00</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>created_at</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="created_at"                data-endpoint="PUTapi-v2-content--collection---slug-"
               value="2026-12-01T09:00:00+01:00"
               data-component="body">
    <br>
<p>Fecha original de creación ISO 8601 (normalizada a UTC). Must be a valid date. Example: <code>2026-12-01T09:00:00+01:00</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>updated_at</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="updated_at"                data-endpoint="PUTapi-v2-content--collection---slug-"
               value="2026-12-07T10:00:00+01:00"
               data-component="body">
    <br>
<p>Fecha de última edición ISO 8601 (normalizada a UTC). Must be a valid date. Example: <code>2026-12-07T10:00:00+01:00</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
        <details>
            <summary style="padding-bottom: 10px;">
                <b style="line-height: 2;"><code>extra</code></b>&nbsp;&nbsp;
<small>object</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
<br>
<p>Opciones extendidas de <code>Content</code>: <code>technologies</code>, <code>visibility</code>, <code>comments</code>, <code>is_obsolete</code>, <code>scheduled_at</code>, <code>metadata</code> y campos avanzados de <code>seo</code>.</p>
            </summary>
                                                <div style=" margin-left: 14px; clear: unset;">
        <details>
            <summary style="padding-bottom: 10px;">
                <b style="line-height: 2;"><code>seo</code></b>&nbsp;&nbsp;
<small>object</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
<br>

            </summary>
                                                <div style="margin-left: 28px; clear: unset;">
                        <b style="line-height: 2;"><code>image_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="extra.seo.image_id"                data-endpoint="PUTapi-v2-content--collection---slug-"
               value="16"
               data-component="body">
    <br>
<p>Example: <code>16</code></p>
                    </div>
                                    </details>
        </div>
                                        </details>
        </div>
        </form>

                    <h2 id="ingesta-de-contenidos-PATCHapi-v2-content--collection---slug-">Actualiza una entrada existente (`PUT` actualización completa o `PATCH` actualización parcial
sin pisar subclaves SEO omitidas ni degradar `status` si llega `null`).</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-PATCHapi-v2-content--collection---slug-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PATCH \
    "https://api.raupulus.dev/api/v2/content/blog/guia-antenas-lora" \
    --header "Authorization: Bearer {TU_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"platform\": \"portfolio\",
    \"locale\": \"es\",
    \"slug\": \"guia-antenas-lora\",
    \"title\": \"Guía práctica de antenas LoRa\",
    \"status\": \"draft\",
    \"is_active\": true,
    \"featured\": false,
    \"description\": \"Resumen conciso sobre ganancia dBi y línea de visión en bandas ISM.\",
    \"content\": \"## Introducción\\n\\nContenido en **Markdown** nativo.\",
    \"category\": \"Electrónica\",
    \"subcategory\": \"Radiofrecuencia\",
    \"categories\": [
        \"Hardware\"
    ],
    \"tag\": \"LoRa\",
    \"tags\": [
        \"Programación\"
    ],
    \"cover_file_id\": 41,
    \"inline_file_ids\": [
        42
    ],
    \"gallery\": [
        {
            \"file_id\": 43,
            \"caption\": \"Mástil en azotea despejada\",
            \"position\": 0
        }
    ],
    \"youtube_url\": \"https:\\/\\/www.youtube.com\\/watch?v=dQw4w9WgXcQ\",
    \"seo\": {
        \"title\": \"Guía de antenas LoRa\",
        \"description\": \"Cómo elegir antenas y calcular ganancia en redes LoRa.\",
        \"keywords\": \"lora, antenas, dbi\"
    },
    \"published_at\": \"2026-12-07T10:00:00+01:00\",
    \"created_at\": \"2026-12-01T09:00:00+01:00\",
    \"updated_at\": \"2026-12-07T10:00:00+01:00\",
    \"extra\": {
        \"technologies\": [
            \"Laravel\",
            \"ESP32\"
        ],
        \"is_obsolete\": false,
        \"visibility\": {
            \"home\": true,
            \"search\": true
        },
        \"comments\": {
            \"enabled\": true,
            \"anonymous\": false
        },
        \"seo\": {
            \"image_id\": 16
        }
    }
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/content/blog/guia-antenas-lora"
);

const headers = {
    "Authorization": "Bearer {TU_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "platform": "portfolio",
    "locale": "es",
    "slug": "guia-antenas-lora",
    "title": "Guía práctica de antenas LoRa",
    "status": "draft",
    "is_active": true,
    "featured": false,
    "description": "Resumen conciso sobre ganancia dBi y línea de visión en bandas ISM.",
    "content": "## Introducción\n\nContenido en **Markdown** nativo.",
    "category": "Electrónica",
    "subcategory": "Radiofrecuencia",
    "categories": [
        "Hardware"
    ],
    "tag": "LoRa",
    "tags": [
        "Programación"
    ],
    "cover_file_id": 41,
    "inline_file_ids": [
        42
    ],
    "gallery": [
        {
            "file_id": 43,
            "caption": "Mástil en azotea despejada",
            "position": 0
        }
    ],
    "youtube_url": "https:\/\/www.youtube.com\/watch?v=dQw4w9WgXcQ",
    "seo": {
        "title": "Guía de antenas LoRa",
        "description": "Cómo elegir antenas y calcular ganancia en redes LoRa.",
        "keywords": "lora, antenas, dbi"
    },
    "published_at": "2026-12-07T10:00:00+01:00",
    "created_at": "2026-12-01T09:00:00+01:00",
    "updated_at": "2026-12-07T10:00:00+01:00",
    "extra": {
        "technologies": [
            "Laravel",
            "ESP32"
        ],
        "is_obsolete": false,
        "visibility": {
            "home": true,
            "search": true
        },
        "comments": {
            "enabled": true,
            "anonymous": false
        },
        "seo": {
            "image_id": 16
        }
    }
};

fetch(url, {
    method: "PATCH",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PATCHapi-v2-content--collection---slug-">
            <blockquote>
            <p>Example response (200, Contenido actualizado):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Contenido actualizado correctamente.&quot;,
    &quot;data&quot;: {
        &quot;collection&quot;: &quot;blog&quot;,
        &quot;platform&quot;: {
            &quot;id&quot;: 1,
            &quot;slug&quot;: &quot;portfolio&quot;,
            &quot;name&quot;: &quot;Portfolio&quot;
        },
        &quot;id&quot;: 10,
        &quot;slug&quot;: &quot;guia-antenas-lora&quot;,
        &quot;type&quot;: &quot;blog&quot;,
        &quot;locale&quot;: &quot;es&quot;,
        &quot;available_locales&quot;: [
            &quot;es&quot;
        ],
        &quot;title&quot;: &quot;Gu&iacute;a actualizada&quot;,
        &quot;description&quot;: &quot;Resumen actualizado.&quot;,
        &quot;content&quot;: &quot;## Introducci&oacute;n\n\nContenido actualizado.&quot;,
        &quot;status&quot;: &quot;published&quot;,
        &quot;is_active&quot;: true,
        &quot;featured&quot;: true,
        &quot;is_obsolete&quot;: false,
        &quot;public_url&quot;: &quot;https://api.raupulus.dev/api/v2/platforms/portfolio/contents/guia-antenas-lora&quot;,
        &quot;youtube_url&quot;: null,
        &quot;youtube_embed_url&quot;: null,
        &quot;cover&quot;: null,
        &quot;gallery&quot;: [],
        &quot;inline_files&quot;: [],
        &quot;categories&quot;: [],
        &quot;tags&quot;: [],
        &quot;technologies&quot;: [],
        &quot;seo&quot;: {
            &quot;title&quot;: &quot;Gu&iacute;a actualizada&quot;,
            &quot;description&quot;: &quot;Resumen actualizado.&quot;,
            &quot;keywords&quot;: null,
            &quot;image_id&quot;: null,
            &quot;image_alt&quot;: null,
            &quot;distribution&quot;: &quot;global&quot;,
            &quot;revisit_after&quot;: &quot;7 days&quot;,
            &quot;robots&quot;: &quot;index, follow&quot;,
            &quot;og_type&quot;: &quot;website&quot;,
            &quot;twitter_card&quot;: &quot;summary&quot;,
            &quot;twitter_creator&quot;: null
        },
        &quot;metadata&quot;: {
            &quot;web&quot;: null,
            &quot;telegram_channel&quot;: null,
            &quot;youtube_channel&quot;: null,
            &quot;youtube_video&quot;: null,
            &quot;youtube_video_id&quot;: null,
            &quot;gitlab&quot;: null,
            &quot;github&quot;: null,
            &quot;mastodon&quot;: null,
            &quot;twitter&quot;: null
        },
        &quot;visibility&quot;: {
            &quot;home&quot;: false,
            &quot;menu&quot;: false,
            &quot;footer&quot;: false,
            &quot;sidebar&quot;: false,
            &quot;search&quot;: true,
            &quot;archive&quot;: false,
            &quot;rss&quot;: false,
            &quot;sitemap&quot;: false,
            &quot;sitemap_news&quot;: false
        },
        &quot;comments&quot;: {
            &quot;enabled&quot;: false,
            &quot;anonymous&quot;: false
        },
        &quot;scheduled_at&quot;: null,
        &quot;published_at&quot;: &quot;2026-12-07T09:05:00.000000Z&quot;,
        &quot;created_at&quot;: &quot;2026-12-07T09:00:00.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-12-07T09:05:00.000000Z&quot;
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Sin permisos sobre la entrada):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;No autorizado para realizar esta acci&oacute;n&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Colección o entrada no encontrada):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Recurso no encontrado&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (409, Página bloqueada por otro editor):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;La p&aacute;gina est&aacute; bloqueada por otro editor en este momento.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Validación o transición de estado inválida):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Los datos proporcionados no son v&aacute;lidos.&quot;,
    &quot;errors&quot;: {
        &quot;status_id&quot;: [
            &quot;Un contenido publicado no cambia de estado. Para retirarlo de las webs, desmarca &laquo;Activo&raquo;; para quitarlo del todo, elim&iacute;nalo.&quot;
        ]
    }
}</code>
 </pre>
    </span>
<span id="execution-results-PATCHapi-v2-content--collection---slug-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PATCHapi-v2-content--collection---slug-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PATCHapi-v2-content--collection---slug-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PATCHapi-v2-content--collection---slug-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PATCHapi-v2-content--collection---slug-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PATCHapi-v2-content--collection---slug-" data-method="PATCH"
      data-path="api/v2/content/{collection}/{slug}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PATCHapi-v2-content--collection---slug-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PATCHapi-v2-content--collection---slug-"
                    onclick="tryItOut('PATCHapi-v2-content--collection---slug-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PATCHapi-v2-content--collection---slug-"
                    onclick="cancelTryOut('PATCHapi-v2-content--collection---slug-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PATCHapi-v2-content--collection---slug-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-purple">PATCH</small>
            <b><code>api/v2/content/{collection}/{slug}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PATCHapi-v2-content--collection---slug-"
               value="Bearer {TU_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TU_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PATCHapi-v2-content--collection---slug-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PATCHapi-v2-content--collection---slug-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>collection</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="collection"                data-endpoint="PATCHapi-v2-content--collection---slug-"
               value="blog"
               data-component="url">
    <br>
<p>Colección destino o alias. Example: <code>blog</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>slug</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="slug"                data-endpoint="PATCHapi-v2-content--collection---slug-"
               value="guia-antenas-lora"
               data-component="url">
    <br>
<p>Slug de la entrada existente. Example: <code>guia-antenas-lora</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>platform</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="platform"                data-endpoint="PATCHapi-v2-content--collection---slug-"
               value="portfolio"
               data-component="body">
    <br>
<p>Slug obligatorio de la plataforma destino (sin plataforma por defecto; consultar <code>GET /api/v2/content/collections</code>). Must not be greater than 255 characters. Example: <code>portfolio</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>locale</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="locale"                data-endpoint="PATCHapi-v2-content--collection---slug-"
               value="es"
               data-component="body">
    <br>
<p>Idioma del contenido (instancia monolingüe; solo acepta <code>es</code> o <code>null</code>). Example: <code>es</code></p>
Must be one of:
<ul style="list-style-type: square;"><li><code>es</code></li></ul>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>slug</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="slug"                data-endpoint="PATCHapi-v2-content--collection---slug-"
               value="guia-antenas-lora"
               data-component="body">
    <br>
<p>Slug URL opcional; se utiliza el de la ruta. Must match the regex /^[a-z0-9]+(?:-[a-z0-9]+)*$/. Must not be one of <code>highlights</code> Must not be greater than 255 characters. Example: <code>guia-antenas-lora</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>title</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="title"                data-endpoint="PATCHapi-v2-content--collection---slug-"
               value="Guía práctica de antenas LoRa"
               data-component="body">
    <br>
<p>Título de la entrada (máx. 255 caracteres; opcional en PATCH). Must not be greater than 255 characters. Example: <code>Guía práctica de antenas LoRa</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>status</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="status"                data-endpoint="PATCHapi-v2-content--collection---slug-"
               value="draft"
               data-component="body">
    <br>
<p>Estado de publicación (<code>draft</code>, <code>programmed</code>, <code>scheduled</code>, <code>published</code>, <code>not-published</code>, <code>copyright-protected</code>, <code>to-remove</code>). Por defecto <code>draft</code> al crear; nunca se degrada si llega <code>null</code> en PATCH. Un contenido publicado no puede retroceder a otro estado. Example: <code>draft</code></p>
Must be one of:
<ul style="list-style-type: square;"><li><code>draft</code></li> <li><code>programmed</code></li> <li><code>scheduled</code></li> <li><code>published</code></li> <li><code>not-published</code></li> <li><code>copyright-protected</code></li> <li><code>to-remove</code></li></ul>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>is_active</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="PATCHapi-v2-content--collection---slug-" style="display: none">
            <input type="radio" name="is_active"
                   value="true"
                   data-endpoint="PATCHapi-v2-content--collection---slug-"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PATCHapi-v2-content--collection---slug-" style="display: none">
            <input type="radio" name="is_active"
                   value="false"
                   data-endpoint="PATCHapi-v2-content--collection---slug-"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Indica si el contenido está activo. Un contenido se sirve públicamente cuando <code>status = published</code> e <code>is_active = true</code>. Example: <code>true</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>featured</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="PATCHapi-v2-content--collection---slug-" style="display: none">
            <input type="radio" name="featured"
                   value="true"
                   data-endpoint="PATCHapi-v2-content--collection---slug-"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PATCHapi-v2-content--collection---slug-" style="display: none">
            <input type="radio" name="featured"
                   value="false"
                   data-endpoint="PATCHapi-v2-content--collection---slug-"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Marca si el contenido es destacado (<code>is_featured</code>). Por defecto <code>false</code>. Example: <code>false</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>description</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="description"                data-endpoint="PATCHapi-v2-content--collection---slug-"
               value="Resumen conciso sobre ganancia dBi y línea de visión en bandas ISM."
               data-component="body">
    <br>
<p>Extracto o resumen editorial (<code>contents.excerpt</code>, máx. 1023 caracteres). Must not be greater than 1023 characters. Example: <code>Resumen conciso sobre ganancia dBi y línea de visión en bandas ISM.</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>content</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="content"                data-endpoint="PATCHapi-v2-content--collection---slug-"
               value="## Introducción

Contenido en **Markdown** nativo."
               data-component="body">
    <br>
<p>Cuerpo principal en Markdown nativo (opcional en PATCH; saneado obligatoriamente contra XSS). Example: `## Introducción</p>
<p>Contenido en <strong>Markdown</strong> nativo.`</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>category</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="category"                data-endpoint="PATCHapi-v2-content--collection---slug-"
               value="Electrónica"
               data-component="body">
    <br>
<p>Nombre o slug de la categoría principal (<code>is_main = true</code>). Must not be greater than 100 characters. Example: <code>Electrónica</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>subcategory</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="subcategory"                data-endpoint="PATCHapi-v2-content--collection---slug-"
               value="Radiofrecuencia"
               data-component="body">
    <br>
<p>Nombre o slug de la subcategoría secundaria (se crea como hija de <code>category</code> si no existe; nunca reparenta categorías raíz existentes). Must not be greater than 100 characters. Example: <code>Radiofrecuencia</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>categories</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="categories[0]"                data-endpoint="PATCHapi-v2-content--collection---slug-"
               data-component="body">
        <input type="text" style="display: none"
               name="categories[1]"                data-endpoint="PATCHapi-v2-content--collection---slug-"
               data-component="body">
    <br>
<p>Nombre o slug de cada categoría adicional (máx. 100 caracteres). Must not be greater than 100 characters.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>tag</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="tag"                data-endpoint="PATCHapi-v2-content--collection---slug-"
               value="LoRa"
               data-component="body">
    <br>
<p>Nombre o slug de la etiqueta principal. Must not be greater than 100 characters. Example: <code>LoRa</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>tags</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="tags[0]"                data-endpoint="PATCHapi-v2-content--collection---slug-"
               data-component="body">
        <input type="text" style="display: none"
               name="tags[1]"                data-endpoint="PATCHapi-v2-content--collection---slug-"
               data-component="body">
    <br>
<p>Nombre o slug de cada etiqueta adicional (máx. 100 caracteres). Must not be greater than 100 characters.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>cover_file_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="cover_file_id"                data-endpoint="PATCHapi-v2-content--collection---slug-"
               value="41"
               data-component="body">
    <br>
<p>ID de un archivo de imagen subido previamente vía <code>POST /api/v2/content/media</code>. Example: <code>41</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>inline_file_ids</code></b>&nbsp;&nbsp;
<small>integer[]</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="inline_file_ids[0]"                data-endpoint="PATCHapi-v2-content--collection---slug-"
               data-component="body">
        <input type="number" style="display: none"
               name="inline_file_ids[1]"                data-endpoint="PATCHapi-v2-content--collection---slug-"
               data-component="body">
    <br>
<p>ID numérico de un registro <code>File</code> existente en disco y autorizado para el actor.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
        <details>
            <summary style="padding-bottom: 10px;">
                <b style="line-height: 2;"><code>gallery</code></b>&nbsp;&nbsp;
<small>object[]</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
<br>
<p>Imágenes ordenadas de la galería propia (<code>aspect_ratio = free</code>, máx. 30). El texto <code>alt</code> vive en <code>files.alt</code>. Must not have more than 30 items.</p>
            </summary>
                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>file_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="gallery.0.file_id"                data-endpoint="PATCHapi-v2-content--collection---slug-"
               value="43"
               data-component="body">
    <br>
<p>ID de un registro <code>File</code> de tipo imagen válido en BD y disco. Example: <code>43</code></p>
                    </div>
                                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>caption</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="gallery.0.caption"                data-endpoint="PATCHapi-v2-content--collection---slug-"
               value="Mástil en azotea despejada"
               data-component="body">
    <br>
<p>Pie de foto opcional en la galería (máx. 511 caracteres). Must not be greater than 511 characters. Example: <code>Mástil en azotea despejada</code></p>
                    </div>
                                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>position</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="gallery.0.position"                data-endpoint="PATCHapi-v2-content--collection---slug-"
               value="0"
               data-component="body">
    <br>
<p>Posición de ordenación en la galería (<code>0</code> a <code>1000</code>). Must be at least 0. Must not be greater than 1000. Example: <code>0</code></p>
                    </div>
                                    </details>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>youtube_url</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="youtube_url"                data-endpoint="PATCHapi-v2-content--collection---slug-"
               value="https://www.youtube.com/watch?v=dQw4w9WgXcQ"
               data-component="body">
    <br>
<p>URL opcional de vídeo de YouTube (<code>watch?v=</code>, <code>youtu.be/</code>, <code>embed/</code>, <code>shorts/</code>). Se normaliza en <code>content_metadata</code>. Must match the regex #^https?://(?:www.|m.)?(?:youtube.com/(?:watch\?(?:.<em>&amp;)?v=|embed/|shorts/)|youtu.be/|youtube-nocookie.com/embed/)([A-Za-z0-9_-]{6,20})(?:[?&amp;][^\s]</em>)?$#i. Must not be greater than 255 characters. Example: <code>https://www.youtube.com/watch?v=dQw4w9WgXcQ</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
        <details>
            <summary style="padding-bottom: 10px;">
                <b style="line-height: 2;"><code>seo</code></b>&nbsp;&nbsp;
<small>object</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
<br>
<p>Metadatos SEO (<code>content_seo</code>). En PATCH solo se actualizan las subclaves enviadas.</p>
            </summary>
                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>title</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="seo.title"                data-endpoint="PATCHapi-v2-content--collection---slug-"
               value="Guía de antenas LoRa"
               data-component="body">
    <br>
<p>Título Open Graph / SEO (<code>content_seo.og_title</code>, máx. 255 caracteres). Must not be greater than 255 characters. Example: <code>Guía de antenas LoRa</code></p>
                    </div>
                                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>description</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="seo.description"                data-endpoint="PATCHapi-v2-content--collection---slug-"
               value="Cómo elegir antenas y calcular ganancia en redes LoRa."
               data-component="body">
    <br>
<p>Meta descripción SEO (<code>content_seo.description</code>, máx. 255 caracteres). Must not be greater than 255 characters. Example: <code>Cómo elegir antenas y calcular ganancia en redes LoRa.</code></p>
                    </div>
                                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>keywords</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="seo.keywords"                data-endpoint="PATCHapi-v2-content--collection---slug-"
               value="lora, antenas, dbi"
               data-component="body">
    <br>
<p>Palabras clave SEO separadas por comas (<code>content_seo.keywords</code>, máx. 511 caracteres). Must not be greater than 511 characters. Example: <code>lora, antenas, dbi</code></p>
                    </div>
                                    </details>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>published_at</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="published_at"                data-endpoint="PATCHapi-v2-content--collection---slug-"
               value="2026-12-07T10:00:00+01:00"
               data-component="body">
    <br>
<p>Fecha de publicación ISO 8601 (normalizada a UTC). Must be a valid date. Example: <code>2026-12-07T10:00:00+01:00</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>created_at</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="created_at"                data-endpoint="PATCHapi-v2-content--collection---slug-"
               value="2026-12-01T09:00:00+01:00"
               data-component="body">
    <br>
<p>Fecha original de creación ISO 8601 (normalizada a UTC). Must be a valid date. Example: <code>2026-12-01T09:00:00+01:00</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>updated_at</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="updated_at"                data-endpoint="PATCHapi-v2-content--collection---slug-"
               value="2026-12-07T10:00:00+01:00"
               data-component="body">
    <br>
<p>Fecha de última edición ISO 8601 (normalizada a UTC). Must be a valid date. Example: <code>2026-12-07T10:00:00+01:00</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
        <details>
            <summary style="padding-bottom: 10px;">
                <b style="line-height: 2;"><code>extra</code></b>&nbsp;&nbsp;
<small>object</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
<br>
<p>Opciones extendidas de <code>Content</code>: <code>technologies</code>, <code>visibility</code>, <code>comments</code>, <code>is_obsolete</code>, <code>scheduled_at</code>, <code>metadata</code> y campos avanzados de <code>seo</code>.</p>
            </summary>
                                                <div style=" margin-left: 14px; clear: unset;">
        <details>
            <summary style="padding-bottom: 10px;">
                <b style="line-height: 2;"><code>seo</code></b>&nbsp;&nbsp;
<small>object</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
<br>

            </summary>
                                                <div style="margin-left: 28px; clear: unset;">
                        <b style="line-height: 2;"><code>image_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="extra.seo.image_id"                data-endpoint="PATCHapi-v2-content--collection---slug-"
               value="16"
               data-component="body">
    <br>
<p>Example: <code>16</code></p>
                    </div>
                                    </details>
        </div>
                                        </details>
        </div>
        </form>

                    <h2 id="ingesta-de-contenidos-DELETEapi-v2-content--collection---slug-">Elimina lógicamente (`SoftDeletes`) la entrada indicada para la plataforma obligatoria.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-DELETEapi-v2-content--collection---slug-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "https://api.raupulus.dev/api/v2/content/blog/guia-antenas-lora?platform=portfolio" \
    --header "Authorization: Bearer {TU_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"platform\": \"b\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "https://api.raupulus.dev/api/v2/content/blog/guia-antenas-lora"
);

const params = {
    "platform": "portfolio",
};
Object.keys(params)
    .forEach(key =&gt; url.searchParams.append(key, params[key]));

const headers = {
    "Authorization": "Bearer {TU_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "platform": "b"
};

fetch(url, {
    method: "DELETE",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-v2-content--collection---slug-">
            <blockquote>
            <p>Example response (204, Entrada eliminada):</p>
        </blockquote>
                <pre>
<code>Empty response</code>
 </pre>
            <blockquote>
            <p>Example response (403, Sin permisos sobre la entrada):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;No autorizado para realizar esta acci&oacute;n&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Entrada no encontrada):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Recurso no encontrado&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Falta platform):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Los datos proporcionados no son v&aacute;lidos.&quot;,
    &quot;errors&quot;: {
        &quot;platform&quot;: [
            &quot;El par&aacute;metro platform es obligatorio.&quot;
        ]
    }
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-v2-content--collection---slug-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-v2-content--collection---slug-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-v2-content--collection---slug-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-v2-content--collection---slug-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-v2-content--collection---slug-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-v2-content--collection---slug-" data-method="DELETE"
      data-path="api/v2/content/{collection}/{slug}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-v2-content--collection---slug-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-v2-content--collection---slug-"
                    onclick="tryItOut('DELETEapi-v2-content--collection---slug-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-v2-content--collection---slug-"
                    onclick="cancelTryOut('DELETEapi-v2-content--collection---slug-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-v2-content--collection---slug-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/v2/content/{collection}/{slug}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="DELETEapi-v2-content--collection---slug-"
               value="Bearer {TU_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TU_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-v2-content--collection---slug-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-v2-content--collection---slug-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>collection</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="collection"                data-endpoint="DELETEapi-v2-content--collection---slug-"
               value="blog"
               data-component="url">
    <br>
<p>Colección destino o alias. Example: <code>blog</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>slug</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="slug"                data-endpoint="DELETEapi-v2-content--collection---slug-"
               value="guia-antenas-lora"
               data-component="url">
    <br>
<p>Slug de la entrada a eliminar. Example: <code>guia-antenas-lora</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>platform</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="platform"                data-endpoint="DELETEapi-v2-content--collection---slug-"
               value="portfolio"
               data-component="query">
    <br>
<p>Slug de la plataforma destino. Example: <code>portfolio</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>platform</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="platform"                data-endpoint="DELETEapi-v2-content--collection---slug-"
               value="b"
               data-component="body">
    <br>
<p>Must not be greater than 255 characters. Example: <code>b</code></p>
        </div>
        </form>

            

        
    </div>
    <div class="dark-box">
                    <div class="lang-selector">
                                                        <button type="button" class="lang-button" data-language-name="bash">bash</button>
                                                        <button type="button" class="lang-button" data-language-name="javascript">javascript</button>
                            </div>
            </div>
</div>
</body>
</html>
