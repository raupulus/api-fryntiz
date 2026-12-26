<?php

declare(strict_types=1);

/**
 * Configuración de AEMET OpenData.
 *
 * Los valores de aquí NO son estimaciones: salen de `docs/apis/aemet/LIMITACIONES.md`,
 * medidos con peticiones reales. Antes de cambiar alguno, léelo.
 */
return [

    /*
    |--------------------------------------------------------------------------
    | Credenciales
    |--------------------------------------------------------------------------
    |
    | La clave es un JWT que CADUCA a los ~100 días. Va siempre en la cabecera
    | `api_key`, nunca en la query string (acabaría en los logs del servidor,
    | del proxy y en el Referer).
    |
    | `expires_at` existe para poder avisar ANTES de que caduque: una integración
    | que no lo contemple se cae sola a los tres meses de desplegarla.
    | Se renueva en https://opendata.aemet.es/centrodedescargas/altaUsuario
    |
    */
    'api_key' => env('AEMET_API_KEY', ''),
    'expires_at' => env('AEMET_API_KEY_EXPIRES_AT'),
    'warn_days_before_expiry' => 15,

    /*
    | Control anti-spam de los avisos por correo de `aemet:check-api-key`:
    |  - `warn_email_days`: hitos de días restantes en estado `EXPIRING`.
    |  - `expired_email_interval_days`: recordatorio tras caducar (día -1 y luego cada N días).
    |  - `missing_config_email_interval_days`: días de enfriamiento en caché para `NO_KEY` y `NO_EXPIRY_DATE`.
    */
    'warn_email_days' => [15, 10, 5, 3, 1, 0],
    'expired_email_interval_days' => 3,
    'missing_config_email_interval_days' => 7,

    /*
    | La URL base NO lleva `/api`… salvo que aquí sí, porque los endpoints de
    | este servicio se escriben sin él. Si algún día se cambia una cosa hay que
    | cambiar la otra, o sale `/api/api/...`.
    */
    'base_url' => env('AEMET_BASE_URL', 'https://opendata.aemet.es/opendata/api'),

    'timeout_seconds' => 30,

    /*
    |--------------------------------------------------------------------------
    | Códigos por defecto
    |--------------------------------------------------------------------------
    |
    | `default_municipality` (`11016`, Chipiona) y `default_beach` (`1101604`,
    | Playa de Regla; alternativa `1101602`, Cruz del Mar) están verificados
    | contra el catálogo oficial de AEMET (`docs/apis/aemet/src/catalogos/Playas_codigos.csv`)
    | y el INE (`11015` corresponde a Chiclana de la Frontera, no a Chipiona).
    |
    | `default_coast` está verificado (2026-09-16, petición real): `42` es
    | «Costa de Andalucía Occidental y Ceuta», la que cubre Chipiona; la
    | respuesta trae la subzona «Del Guadalquivir al Cabo Roche» (id `8011111`),
    | que es la que se usa para el boletín costero y el estado de la mar.
    |
    */
    'default_municipality' => env('AEMET_DEFAULT_MUNICIPIO', '11016'),  // Chipiona (INE 11016)
    'default_beach' => env('AEMET_DEFAULT_PLAYA', '1101604'),            // Playa de Regla (Chipiona)
    'default_coast' => env('AEMET_DEFAULT_COSTA', '42'),
    'default_area' => env('AEMET_DEFAULT_AREA', '61'),

    /*
     * Subzona de `default_coast` que cubre Chipiona, para extraer el estado
     * de la mar (ver App\Support\WeatherStation\SeaStateExtractor). Id
     * verificado en directo el 2026-09-16 contra `/prediccion/maritima/costera/costa/42`.
     */
    'chipiona_coast_subzone_id' => env('AEMET_CHIPIONA_COAST_SUBZONE_ID', 8011111),

    // Campisábalos (09) está en el ejemplo de la documentación de AEMET, pero
    // en producción se usa 17 desde siempre (ver AEMETHelper::$PATHS). Se deja
    // aquí también por si algún día se centraliza.
    'default_contamination_station' => env('AEMET_DEFAULT_CONTAMINATION_STATION', '17'),

    /*
    |--------------------------------------------------------------------------
    | Cuota
    |--------------------------------------------------------------------------
    |
    | El límite real de AEMET no es un número de peticiones por minuto: es un
    | cubo de ~40 POR PLANTILLA DE ENDPOINT (15 en los productos pesados), que
    | además va ligado a la IP, no sólo a la clave. Generar otra API Key no
    | desbloquea un endpoint agotado, y dos entornos en el mismo servidor
    | comparten cuota.
    |
    | La cabecera `Remaining-request-endpoint` dice cuánto queda. No garantiza
    | que la siguiente petición funcione —hay un segundo límite más corto sin
    | documentar— así que se combina con espaciado y tolerancia al 429.
    |
    | El 429 NO trae `Retry-After` y la recuperación tarda MÁS DE UNA HORA.
    | Por eso el backoff es de 30 s y sólo 2 reintentos: insistir no recupera
    | nada y quema el cubo.
    |
    */
    'rate_limit' => [
        'retry_attempts' => 2,
        'retry_base_delay_ms' => 30000,
        'seconds_between_requests' => 5,
    ],

    'quota_window_seconds' => 3600,

    /*
    |--------------------------------------------------------------------------
    | Frescura
    |--------------------------------------------------------------------------
    |
    | Hay endpoints que devuelven contenido de años atrás con un 200 impecable.
    | Por encima de estos días, se registra un aviso en el log.
    |
    */
    'max_age_days' => 3,

    /*
    |--------------------------------------------------------------------------
    | Atribución obligatoria
    |--------------------------------------------------------------------------
    |
    | No es cortesía: la Ley 18/2015 somete al reutilizador a su régimen
    | sancionador, y la nota legal de AEMET exige citarla como fuente y mostrar
    | la fecha de última actualización del dato. Los textos son los literales de
    | `docs/apis/aemet/12-uso-legal-y-atribucion.md`, transcritos de la nota
    | legal oficial: no se reescriben.
    |
    | Mostrar la predicción de AEMET en una web es un «servicio de valor
    | añadido», y para esos la nota legal exige la mención EXPLÍCITA.
    |
    */
    'attribution' => [
        'short' => 'Fuente: AEMET',
        'long' => 'Información elaborada utilizando, entre otras, la obtenida de la Agencia Estatal de Meteorología',
        'copyright' => '© AEMET. Autorizado el uso de la información y su reproducción citando a AEMET como autora de la misma.',
        'legal_notice' => 'https://www.aemet.es/es/nota_legal',
    ],

    /*
    |--------------------------------------------------------------------------
    | Avisos de fenómenos adversos (CAP)
    |--------------------------------------------------------------------------
    |
    | Todo lo de aquí sale de la verificación en vivo del 2026-08-26 recogida en
    | `docs/apis/aemet/04-avisos-y-riesgos.md` (56 XML de una comunidad y 252 del
    | paquete nacional). No es la especificación: es lo que llegó de verdad.
    |
    | El filtro es por CÓDIGO DE ZONA, no por nombre. El nombre viaja en
    | `areaDesc` y cambia; el código es estable y es el mismo `zona_comarcal` que
    | devuelve el maestro de municipios. Se acepta el código exacto o un prefijo:
    | `6111` son todas las zonas de Cádiz.
    |
    | Estructura del código: CCAA(2) + provincia INE(2) + comarca(2), y sufijo
    | `C` para la variante costera de la misma zona.
    |
    */
    'warnings' => [
        'area' => env('AEMET_AVISOS_AREA', '61'),  // 61 = Andalucía

        'zones' => [
            '611101',   // Grazalema
            '611102',   // Campiña gaditana
            '611103',   // Litoral gaditano
            '611103C',  // Costa - Litoral gaditano
            '611104',   // Estrecho
            '611104C',  // Costa - Estrecho
            '612103',   // Litoral de Huelva
            '612103C',  // Costa - Litoral de Huelva
        ],

        /*
        | `Minor` es el nivel verde, y el Plan Meteoalerta v8 SUPRIMIÓ el nivel
        | verde: no es un aviso, es la ausencia de aviso. En el paquete nacional
        | eran 177 de 252. Además no traen `description`, `instruction`,
        | `parametro` ni `probabilidad`, así que el código que los espera falla
        | justo en los que hay que tirar.
        */
        'discard_severity' => ['Minor'],

        /*
        | `Test` son mensajes de prueba. Sólo `Actual` es operativo.
        */
        'valid_statuses' => ['Actual'],

        /*
        | Idioma del bloque `<info>` que se guarda. Cada XML trae DOS bloques,
        | `es-ES` y `en-GB`, con el MISMO aviso: recorrerlos todos lo duplica.
        */
        'language' => 'es-ES',
    ],

    /*
    |--------------------------------------------------------------------------
    | TTL de caché
    |--------------------------------------------------------------------------
    |
    | Salen del campo `periodicidad` de los metadatos de cada producto. Refrescar
    | más a menudo NO trae datos nuevos: sólo gasta cuota. Los valores anteriores
    | (10 minutos para la predicción diaria) eran 18 veces más agresivos de lo
    | que AEMET genera, sobre un cubo de 40.
    |
    */
    'cache_ttl' => [
        // "Cuatro veces al día"
        'daily_prediction' => 3 * 3600,
        // Horas preferentes de emisión; es lo más crítico, pero no cada 5 min
        'adverse_events' => 20 * 60,
        // "Dos veces al día (12:00 y 20:00) h.o.p"
        'coast' => 6 * 3600,
        // "Dos veces al día (08:00 y 20:00) UTC"
        'high_sea' => 6 * 3600,
        // "Dos veces al día"
        'prediction_beach' => 6 * 3600,
        // "Cada 1h"
        'contamination' => 3600,
        // "Cada 24 h" — y viene en UTF-8 y CSV, no en JSON ISO-8859-15
        'ozone' => 12 * 3600,
        // "Cada 24h" — hora solar verdadera, que no coincide con UTC ni con la local
        'sun_radiation' => 12 * 3600,
        // "Una vez al día"
        'uvi' => 12 * 3600,
        // "Continuamente", TTL sugerido 30-60 min
        'station_observation' => 30 * 60,
        // Predicción narrativa provincial: 4 sincronizaciones al día
        'province_prediction' => 6 * 3600,
    ],

    /*
    |--------------------------------------------------------------------------
    | Predicciones narrativas por provincia (Andalucía)
    |--------------------------------------------------------------------------
    |
    | Texto plano oficial de AEMET (`/prediccion/provincia/{hoy|manana}/{cod}`).
    | Cádiz sincroniza hoy y mañana; las otras 7 provincias andaluzas solo hoy
    | para mantener bajo el consumo de cuota (9 llamadas / 6 h).
    |
    */
    'province_narratives' => [
        '04' => [
            'slug' => 'almeria',
            'name' => 'Almería',
            'horizons' => ['today'],
        ],
        '11' => [
            'slug' => 'cadiz',
            'name' => 'Cádiz',
            'horizons' => ['today', 'tomorrow'],
        ],
        '14' => [
            'slug' => 'cordoba',
            'name' => 'Córdoba',
            'horizons' => ['today'],
        ],
        '18' => [
            'slug' => 'granada',
            'name' => 'Granada',
            'horizons' => ['today'],
        ],
        '21' => [
            'slug' => 'huelva',
            'name' => 'Huelva',
            'horizons' => ['today'],
        ],
        '23' => [
            'slug' => 'jaen',
            'name' => 'Jaén',
            'horizons' => ['today'],
        ],
        '29' => [
            'slug' => 'malaga',
            'name' => 'Málaga',
            'horizons' => ['today'],
        ],
        '41' => [
            'slug' => 'sevilla',
            'name' => 'Sevilla',
            'horizons' => ['today'],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | UVI (índice de radiación ultravioleta)
    |--------------------------------------------------------------------------
    |
    | `prediccion/especifica/uvi/0` trae 59 capitales; solo se guarda la
    | propia. El id es el código INE de Cádiz capital, VERIFICADO en directo
    | contra la API el 2026-09-16 (no es el mismo código que el municipio de
    | Chipiona) — ver docs/future/archived/revisar-aemet.md.
    |
    */
    'uvi_city_code' => env('AEMET_UVI_CITY_CODE', '11012'),

    /*
    |--------------------------------------------------------------------------
    | Ozono total en superficie (red especial de espectrofotómetros Brewer)
    |--------------------------------------------------------------------------
    |
    | `red/especial/ozono` devuelve las 7 estaciones Brewer nacionales en un CSV.
    | La más cercana a Chipiona (~50 km en línea recta a través del Golfo de
    | Cádiz / Doñana) y única en toda Andalucía es Moguer (El Arenosillo, INTA),
    | con indicativo `5860E`. Solo se guarda esta estación.
    |
    */
    'ozone_station_code' => env('AEMET_OZONE_STATION_CODE', '5860E'),

    /*
    |--------------------------------------------------------------------------
    | Estaciones de observación convencional
    |--------------------------------------------------------------------------
    |
    | Las tres más cercanas a Chipiona, VERIFICADAS en directo el 2026-09-16
    | contra `observacion/convencional/datos/estacion/{idema}` — las tres dan
    | dato real. Ojo: el `idema` de este producto no tiene por qué coincidir
    | con el que usa el inventario de valores climatológicos para la misma
    | estación física (Rota es `5910X` aquí, `5910` allí) — ver
    | docs/future/archived/revisar-aemet.md antes de añadir o cambiar una.
    |
    | Clave = `station_zone` que se guarda en cada fila; valor = `idema`.
    |
    */
    'stations' => [
        'chipiona_eca' => env('AEMET_STATION_CHIPIONA', '5906X'),
        'rota_base_naval' => env('AEMET_STATION_ROTA', '5910X'),
        'almonte' => env('AEMET_STATION_ALMONTE', '5858X'),
    ],
];
