# Contrato API V2 — Estación meteorológica (Weather Station)

> Este archivo documenta **solo el contrato HTTP** de este módulo: rutas, auth,
> parámetros y forma exacta de la respuesta. Está pensado para copiarse a otro
> proyecto (o pegarse en el contexto de una IA) y que con eso baste para
> integrar estos endpoints sin leer el código fuente.
>
> Para el contexto de negocio (qué es cada sensor, hardware, decisiones de
> producto) ver [`docs/info/weather-station.md`](../../weather-station.md). La
> integración con AEMET es interna y no tiene endpoints propios: no se
> documenta aquí.

## Base y convenciones comunes a toda la API V2

- **Base URL**: `/api/v2`
- **Todas las respuestas** usan este envelope (`App\Traits\ApiResponseTrait`):

  ```json
  // Éxito
  { "success": true, "message": "Operación exitosa", "data": { ... } }
  // Error
  { "success": false, "message": "Descripción del error", "errors": { "campo": ["detalle"] } }
  ```

  `errors` solo aparece si hay detalle (p. ej. errores de validación 422).
- **Colecciones paginadas** (`paginatedResponse`) añaden un bloque `meta`
  junto a `data`:

  ```json
  {
    "success": true,
    "message": "Operación exitosa",
    "data": [ /* array de recursos */ ],
    "meta": {
      "total": 128340,
      "per_page": 25,
      "current_page": 1,
      "last_page": 5134,
      "from": 1,
      "to": 25
    }
  }
  ```

- **Autenticación**: Laravel Sanctum, cabecera `Authorization: Bearer <token>`.
  **Todos los endpoints de este módulo exigen token**, lecturas incluidas: los
  `GET` piden la ability `weatherstation:read` y los `POST`,
  `weatherstation:write`.

  > ⚠️ **Cambio de contrato del 2026-09-06.** Las lecturas eran públicas. Lo
  > eran porque el widget del clima de la propia web las llamaba desde el
  > navegador, y eso dejaba `weatherstation:read` sin nada que proteger: una
  > casilla en el panel que no cambiaba nada. El widget se sirve ahora desde el
  > bloque web de la aplicación (`GET /weatherstation/widget`, sin token, ya
  > resuelto y cacheado), y la API queda para integraciones de verdad.
  >
  > **Qué tiene que hacer un cliente que leyera sin token:** emitir uno con
  > `weatherstation:read` y mandarlo en `Authorization: Bearer`. Sin él, las
  > lecturas responden `401`.

  Las escrituras (`POST`) requieren un **token de dispositivo IoT** con la
  ability `weatherstation:write` (`App\Support\Auth\TokenAbilities::WEATHERSTATION_WRITE`),
  emitido desde `POST /auth/tokens/devices` (ver
  [`docs/info/api/v2/auth.md`](./auth.md)). El token de dispositivo va además
  ligado a un `device:{id}` concreto: solo puede escribir en esa estación.
- **Ruta inexistente**: cualquier método/URL que no esté documentado responde
  `404` con `{ "success": false, "message": "API V2 - Endpoint no encontrado" }`
  (incluso si el método HTTP es el que no cuadra: el contrato es la pareja
  método+ruta, no hay 405).

### Diseño clave: una lectura cuelga de su estación

Antes la URL no decía de qué estación era una lectura: `GET
/weatherstation/temperature` devolvía las temperaturas de **todas** las
estaciones mezcladas, sin paginar (sobre una tabla de millones de filas, eso
no es una respuesta lenta, es el servidor caído). Ahora cada lectura cuelga de
su estación y va paginada: `GET /weather-stations/3/temperatures`.

Se mantiene **un endpoint por sensor** (no uno genérico) a propósito: permite
emitir un token de dispositivo que solo pueda subir, por ejemplo, luz y
radiación, y no el resto de sensores.

---

## Catálogo de sensores (`{sensor}`)

`{sensor}` en las rutas de lecturas es uno de estos **11 valores exactos**
(segmento de URL, en plural). Es la lista completa y cerrada —
`App\Support\WeatherStation\SensorCatalog`—, cualquier otro valor responde
`404`:

| `{sensor}` | Modelo | Recurso (`GET`) |
|---|---|---|
| `temperatures` | Temperature | `TemperatureResource` |
| `humidities` | Humidity | `HumidityResource` |
| `pressures` | Pressure | `PressureResource` |
| `lights` | Light | `LightResource` |
| `winds` | Wind | `WindResource` |
| `wind-directions` | WindDirection | `WindDirectionResource` |
| `rains` | Rain | `RainResource` |
| `eco2-readings` | Eco2 | `Eco2Resource` |
| `tvoc-readings` | Tvoc | `TvocResource` |
| `air-qualities` | AirQuality | `AirQualityResource` |
| `lightnings` | Lightning | `LightningResource` |

Cada uno de estos 11 sensores tiene su propio `GET` (histórico paginado) y su
propio `POST` (escritura), documentados en la sección
[Lecturas por sensor](#lecturas-por-sensor-weather-stationsstationsensor).

Aparte, el endpoint agregado `GET /weather-stations` / `GET
/weather-stations/{station}` expone un conjunto **distinto** de claves de
sensor —agrupadas y ya formateadas para pintar—, controlado por
`WeatherStationResource::SENSORS`:

```
temperature, humidity, pressure, wind, light, air_quality, rain, lightning
```

(nota: aquí `wind` agrupa velocidad+dirección, `light` agrupa lux+UV,
`air_quality` agrupa calidad+eco2+tvoc y `rain` agrupa lluvia+intensidad — por
eso son 8 claves agregadas y no 11). No lo confundas con el catálogo de arriba.

---

## Estaciones (`/weather-stations`)

### `GET /weather-stations` — Listar estaciones (principal o por zona)

- **Auth**: `auth:sanctum` + `ability:weatherstation:read`.
- **Query params**:

| Parámetro | Tipo | Descripción |
|---|---|---|
| `zone` | string | Nombre de zona (insensible a mayúsculas). Sin este parámetro se devuelve solo la estación **principal** (la de exterior, o la primera disponible) dentro de un array de un elemento — o `[]` si no hay ninguna estación dada de alta. |
| `location_type` | string | Solo junto a `zone`. Uno de `indoor`, `outdoor`. |
| `sensors` | string | Lista separada por comas para acotar los bloques de sensor devueltos (ver catálogo agregado arriba). Sin este parámetro se devuelven los 8. |

- **Respuesta 200** (sin `zone`, estación principal):

```json
{
  "success": true,
  "message": "Operación exitosa",
  "data": [
    {
      "id": 3,
      "name": "Estación azotea (Chipiona)",
      "zone": "Chipiona",
      "location_type": "outdoor",
      "location_label": "Exterior",
      "instant": {
        "day_name": "domingo",
        "date_human_format": "30 de agosto de 2026",
        "time": "12:45",
        "day_status": "Día"
      },
      "temperature": 27.4,
      "humidity": 58.0,
      "pressure": 1012.3,
      "wind": {
        "average": 12.6,
        "min": 3.2,
        "max": 21.8,
        "direction": "NW",
        "direction_grades": 315
      },
      "light": {
        "lux": 45000.0,
        "uv_index": 6.2,
        "uva": 3.1,
        "uvb": 0.4
      },
      "air_quality": {
        "quality": 92.5,
        "eco2": 420,
        "tvoc": 15
      },
      "rain": {
        "value": 0.0,
        "intensity": 0.0
      },
      "lightning": {
        "last_at": "2026-08-29T18:20:11.000000Z",
        "window_minutes": 60,
        "count_in_window": 0,
        "count_last_hour": 0,
        "count_last_10_minutes": 0,
        "distance": 12.4,
        "energy": 3200
      }
    }
  ]
}
```

  Cada bloque de sensor sale `null` (o con sus campos internos en `null`) si
  no hay ninguna lectura guardada todavía. `direction_grades` es entero
  (grados 0–360), `wind.average/min/max` van en km/h (convertidos desde el
  m/s que se almacena). Todos los decimales están redondeados a 2.

  `count_in_window` respeta la ventana configurable (`window_minutes`,
  `weather_station.lightning_window_minutes`). `count_last_hour` y
  `count_last_10_minutes` son fijos, siempre última hora y últimos 10
  minutos, para que un cliente pueda mostrar ambos periodos sin depender de
  la configuración del servidor.

- **Errores**: ninguno propio; con `zone` sin coincidencias responde `200`
  con `data: []`.

### `GET /weather-stations/{station}` — Una estación por id

- **Auth**: `auth:sanctum` + `ability:weatherstation:read`.
- **Parámetros de ruta**: `{station}` = id numérico (`whereNumber`).
- **Query params**: `sensors` (igual que arriba).
- **Respuesta 200**: un único objeto con la misma forma que un elemento del
  array anterior (no array).
- **Errores**: `404` `{"success": false, "message": "Estacion meteorologica no encontrada"}`.

### `GET /weather-stations/zone/{zone}/{locationType?}` — Lectura AGREGADA de una zona

**Nuevo el 2026-09-06.**

⚠️ **No confundir con `GET /weather-stations?zone=…`**, que devuelve la *lista* de
estaciones de esa zona. Éste devuelve **una sola lectura**: la de la zona
entendida como conjunto.

Para cada sensor toma el registro **más reciente de cualquiera de las estaciones
de la zona**, en vez de atarse a un aparato concreto. Es lo que consume el widget
de portada.

El porqué: el widget iba fijado a una estación, y en cuanto ésa dejaba de subir
seguía enseñando su último valor —la humedad al 49 % durante días— mientras la
estación de al lado, en la misma azotea, subía el 20 % real. El dato bueno
estaba en la base y no se miraba.

- **Auth**: `auth:sanctum` + `ability:weatherstation:read`.
- **Parámetros de ruta**:
  - `{zone}`: nombre de la zona, insensible a mayúsculas (`Azotea`).
  - `{locationType}`: opcional, sólo `indoor` o `outdoor`. Acota el resto de sensores.
- **Respuesta 200**: un único objeto con **la misma forma** que
  `GET /weather-stations/{station}`. Un cliente que ya consumiera aquél sólo
  cambia la URL, no el parseo.
- **Errores**: `404` `{"success": false, "message": "Zona sin estaciones meteorologicas"}`.

Tres reglas del agregado que conviene tener claras:

1. **La presión ignora `{locationType}`**: sale de cualquier estación de la zona,
   interior incluida. Un barómetro mide lo mismo dentro que fuera y a la
   interperie se estropea antes, así que suele vivir en un cacharro de interior.
2. **La calidad de aire (`air_quality`, `tvoc`, `eco2`) tiene un fallback a
   interior**, distinto del de la presión: si `{locationType}=outdoor` y la
   zona no tiene dato de exterior para ese sensor, se sirve el último de
   interior de la misma zona. Pero si SÍ hay dato de exterior, ese es el que
   manda, aunque el de interior sea más reciente — a diferencia de la presión,
   el aire de dentro no es "el mismo" que el de fuera, solo sustituye cuando
   no hay nada.
3. **Los rayos se cuentan en toda la zona**, no en un dispositivo.
4. La estación que aparece como referencia (`name`, `location_label`) es la que
   trae el dato más reciente de todas: la que está viva ahora mismo.

Zona por defecto del widget: `weather_station.main_zone` (variable de entorno
`WEATHER_STATION_MAIN_ZONE`); sin configurar, la primera zona de exterior.

---

## Lecturas por sensor (`/weather-stations/{station}/{sensor}`)

### `GET /weather-stations/{station}/{sensor}` — Histórico paginado de un sensor

- **Auth**: `auth:sanctum` + `ability:weatherstation:read`.
- **Rate limit**: ninguno propio (sujeto solo al limitador general `api`).
- **Parámetros de ruta**:
  - `{station}`: id numérico de la estación (`whereNumber`).
  - `{sensor}`: uno de los 11 valores del catálogo. Un valor fuera de la lista
    no matchea la ruta → `404` genérico de "Endpoint no encontrado".
- **Query params** (vía `CollectionQuery`, columnas permitidas: `created_at`):

| Parámetro | Ejemplo | Descripción |
|---|---|---|
| `page` | `?page=2` | Página, por defecto 1. |
| `per_page` | `?per_page=50` | Tamaño de página, por defecto 25, máximo **100**. |
| `sort` | `?sort=-created_at` | Orden; `-` es descendente. Por defecto `created_at` descendente. |
| `from` / `to` | `?from=2026-08-01&to=2026-08-30` | Alias de `created_at[gte]` / `created_at[lte]`. |
| `created_at[gte]`, `created_at[lte]`, etc. | `?created_at[gte]=2026-08-01` | Rango explícito (`gte`, `gt`, `lte`, `lt`, `ne`). |
| `minutes` | `?minutes=30` | Ventana en minutos hacia atrás desde ahora (`created_at >= now() - minutes`). Tope configurable, por defecto 10080 (7 días). Nació para `lightnings` pero aplica a cualquier sensor. |

- **Respuesta 200** (paginada, ejemplo con `temperatures`):

```json
{
  "success": true,
  "message": "Operación exitosa",
  "data": [
    {
      "id": 918234,
      "hardware_device_id": 3,
      "value": 27.4,
      "created_at": "2026-08-30T12:45:00.000000Z"
    }
  ],
  "meta": {
    "total": 2634981,
    "per_page": 25,
    "current_page": 1,
    "last_page": 105400,
    "from": 1,
    "to": 25
  }
}
```

- **Forma de cada Resource**: todos comparten la base `id`,
  `hardware_device_id`, `created_at` (ISO 8601, sin `updated_at`: son series
  temporales, una lectura no se corrige, se añade otra), más los campos
  propios de valor:

| `{sensor}` | Campos propios |
|---|---|
| `temperatures` | `value` |
| `humidities` | `value` |
| `pressures` | `value` |
| `eco2-readings` | `value` |
| `tvoc-readings` | `value` |
| `lights` | `lumens`, `index`, `lux` (puede ser `null`: falta en ~6 % de las filas de producción aunque la columna sea NOT NULL), `uva`, `uvb` |
| `winds` | `speed`, `average`, `min`, `max` (**m/s**, unidad nativa del sensor; se guardan y devuelven tal cual en este endpoint, sin convertir) |
| `wind-directions` | `resistance`, `direction`, `grades` |
| `rains` | `rain`, `rain_intensity`, `rain_month`, `moisture` |
| `air-qualities` | `gas_resistance`, `air_quality` |
| `lightnings` | `distance`, `energy`, `noise_floor` |

- **Errores**: `404` `{"success": false, "message": "Sensor no reconocido"}` si
  `{sensor}` no está en el catálogo (caso border: normalmente ni matchea la
  ruta y da el 404 genérico de "Endpoint no encontrado" antes de llegar al
  controlador).

### `POST /weather-stations/{station}/{sensor}` — Guardar lectura(s) de un sensor

- **Auth**: `auth:sanctum` + `ability:weatherstation:write`. El dispositivo
  indicado en la URL debe pertenecer al usuario dueño del token, y si el
  token está ligado a un `device:{id}` concreto, debe coincidir.
- **Rate limit**: `api-store` — 60 peticiones/min por token (`RATE_LIMIT_IOT_STORE`, configurable).
- **Parámetros de ruta**: igual que el `GET`.
- **Body**, dos formas admitidas:

  1. Una lectura suelta — los campos del sensor directamente en la raíz:

     ```json
     { "value": 27.4 }
     ```

  2. Un lote del mismo sensor:

     ```json
     { "readings": [ { "value": 27.4 }, { "value": 27.6 } ] }
     ```

  Máximo **500** lecturas por lote (`StoreSensorReadingsRequest::MAX_PER_BATCH`).
  Los campos exigidos son los mismos que aparecen en la tabla de "Campos
  propios" de arriba, con estas reglas de validación:

| `{sensor}` | Reglas |
|---|---|
| `temperatures`, `humidities`, `pressures`, `eco2-readings`, `tvoc-readings` | `value`: requerido, numérico |
| `lights` | `lumens`: requerido, numérico · `lux`, `index`, `uva`, `uvb`: opcionales, numéricos |
| `winds` | `speed`, `average`, `min`, `max`: requeridos, numéricos, ≥ 0 — se esperan en **m/s** (unidad nativa del sensor), no en km/h |
| `wind-directions` | `direction`: requerido, string, máx. 10 · `grades`: requerido, numérico, 0–360 · `resistance`: opcional, numérico |
| `rains` | `rain`: requerido, numérico, ≥ 0 · `moisture`: requerido, numérico · `rain_intensity`, `rain_month`: opcionales, numéricos, ≥ 0 |
| `air-qualities` | `gas_resistance`, `air_quality`: requeridos, numéricos |
| `lightnings` | `distance`: requerido, numérico, ≥ 0 · `energy`: requerido, numérico · `noise_floor`: opcional, numérico |

  Cualquier campo extra que mande el firmware (de una versión antigua, por
  ejemplo) se descarta sin error: solo se guardan los campos declarados
  arriba.

  Admite además, en la raíz (junto a la lectura o el lote), una clave opcional
  `hardware_device_info` (object|null) con el último estado del propio
  dispositivo (`temp`, `voltage`, `battery_level`, `cpu`, `disk`, `uptime`,
  `ram`, `ip_local`, `extra`; **`ip_public` ya no se acepta**, la pone el
  servidor); si viene, se aplica sobre `{station}` en
  la misma petición. Mismos campos que `PUT /hardware/devices/{device}/status`
  — contrato completo en [`hardware.md`](./hardware.md).

- **Respuesta 201**:

```json
{
  "success": true,
  "message": "Lectura almacenada",
  "data": { "stored": 1 }
}
```

  (`"Lecturas almacenadas"` en plural si se envió un lote con más de una
  lectura). `created_at` lo pone el servidor en el momento del insert; no se
  puede mandar en el body.

- **Errores**: `401` sin token o token inválido, `403` ability incorrecta o
  dispositivo que no pertenece al usuario/token, `404` `{"success": false,
  "message": "Sensor no reconocido"}` si `{sensor}` no está en el catálogo,
  `422` validación (campos requeridos, tipos, `hardware_device_id` inexistente
  o ajeno), `429` límite de tasa superado.

---

## Lote multi-sensor (`POST /weather-stations/{station}/readings`)

Excepción consciente al REST puro: en vez de 11 peticiones (una por sensor),
todos los sensores se suben en una sola. Pensado para un microcontrolador con
batería, donde cada petición de radio tiene coste.

- **Auth**: `auth:sanctum` + `ability:weatherstation:write` (misma
  comprobación de pertenencia que el `POST` individual).
- **Rate limit**: `api-store-batch` — 20 peticiones/min por token (`RATE_LIMIT_IOT_BATCH`, configurable).
- **Parámetros de ruta**: `{station}` = id numérico.
- **Body**: `data` es un objeto cuya clave es la **clave del lote** de cada
  sensor (no el segmento de URL) y cuyo valor es un array de lecturas de ese
  sensor, con los mismos campos y reglas que el `POST` individual:

| Clave en `data` | Segmento equivalente |
|---|---|
| `temperature` | `temperatures` |
| `humidity` | `humidities` |
| `pressure` | `pressures` |
| `light` | `lights` |
| `wind` | `winds` |
| `wind_direction` | `wind-directions` |
| `rain` | `rains` |
| `eco2` | `eco2-readings` |
| `tvoc` | `tvoc-readings` |
| `air_quality` | `air-qualities` |
| `lightning` | `lightnings` |

  Ejemplo:

  ```json
  {
    "data": {
      "temperature": [ { "value": 27.4 } ],
      "humidity": [ { "value": 58.0 } ],
      "wind": [ { "speed": 4.1, "average": 3.2, "min": 1.0, "max": 6.5 } ],
      "wind_direction": [ { "direction": "NW", "grades": 315 } ],
      "rain": [ { "rain": 0.0, "moisture": 12.0 } ],
      "light": [ { "lumens": 45000 } ],
      "air_quality": [ { "gas_resistance": 128000, "air_quality": 92.5 } ],
      "eco2": [ { "value": 420 } ],
      "tvoc": [ { "value": 15 } ],
      "lightning": [ { "distance": 12.4, "energy": 3200 } ]
    }
  }
  ```

  No hace falta mandar los 11: los que falten simplemente no se guardan en
  esta petición. Una clave que no esté en la tabla de arriba se rechaza con
  `422` (antes se ignoraba en silencio y esa lectura se perdía sin avisar).

  Igual que en el `POST` individual, admite en la raíz una clave opcional
  `hardware_device_info` con el estado del dispositivo — se aplica sobre
  `{station}` en la misma petición. Contrato completo en
  [`hardware.md`](./hardware.md).

- **Respuesta 201**:

```json
{
  "success": true,
  "message": "Lecturas almacenadas",
  "data": { "stored": 7 }
}
```

  `stored` es el total de filas insertadas sumando todos los sensores del
  lote, no el número de sensores.

- **Errores**: `401` sin token, `403` ability/pertenencia, `422` validación
  (clave de sensor desconocida, campos de un sensor concreto inválidos,
  `data` vacío), `429` límite de tasa superado.

---

## Parte meteorológico y mareas de fuentes oficiales (`/weather-station-official`)

Grupo de rutas para centralizar todo el consumo de **AEMET OpenData**, **Open-Meteo Marine** y las estaciones locales de referencia desde este servidor (manteniendo `AEMET_API_KEY` exclusivamente en el backend). Alimenta portales externos (`desdechipiona.es`), el bot de Meshtastic y su panel web sin duplicar peticiones salientes.

El prefijo es `/weather-station-official` (y no `/aemet`) porque la plataforma abstrae el proveedor subyacente combinando múltiples fuentes bajo un contrato REST V2 uniforme y retrocompatible.

### `GET /weather-station-official/cities/{city}` — Parte completo por ciudad/municipio
### `GET /weather-station-official/provinces/{province}` — Parte completo por provincia

- **Auth**: `auth:sanctum` + `ability:weatherstation:read`.
- **Rate limit**: `throttle:api` (60/min por token). Respuesta cacheada en servidor durante 5 minutos (invalidada de inmediato tras `aemet:adverse-events`, `aemet:province-predictions` e `ign:sync-earthquakes`).
- **Parámetros de ruta**:
  - `{city}`: slug del municipio (actualmente soportado: `chipiona`, código INE `11016`, playas `1101604` Regla y `1101602` Cruz del Mar).
  - `{province}`: slug, nombre con tildes o código INE de cualquiera de las **8 provincias de Andalucía**:
    - `cadiz` (`11`): devuelve el parte completo (estación, observación, avisos, predicción diaria/horaria, boletín marítimo, mareas, narrativa y terremotos).
    - Resto de Andalucía (`almeria`/`04`, `cordoba`/`14`, `granada`/`18`, `huelva`/`21`, `jaen`/`23`, `malaga`/`29`, `sevilla`/`41`): devuelve `narrative`, `earthquakes` y `attribution` (`aemet` + `ign`), con `weather`, `observation`, `maritime` y `tides` a `null` y `warnings`, `daily_forecast`, `hourly_forecast` como `[]`.
- **Query params**:
  - `sections` (opcional, string): lista separada por comas para solicitar solo bloques concretos y ahorrar ancho de banda (por ejemplo `?sections=observation,warnings,earthquakes`). Valores permitidos: `weather`, `observation`, `warnings`, `daily_forecast`, `hourly_forecast`, `maritime`, `tides`, `narrative`, `earthquakes`, `attribution`. Si se omite o viene vacío, se devuelven todos los bloques. Si incluye una sección desconocida responde `422`.
- **Notas clave de contrato**:
  - `weather`: resumen retrocompatible del día. Usa estaciones locales **solo de exterior** (`outdoor`) con lectura reciente (`<= 2 h`, nunca sensores `indoor` ni datos caducados); si no hay lectura local fresca, cae a la observación oficial AEMET si es reciente (`<= 6 h`) y, en último término, a la predicción horaria vigente.
  - `observation`: datos reales de la estación convencional AEMET (separados de la predicción), con viento y racha convertidos a **km/h** y prioridad jerárquica para `pressure_hpa`: 1) AEMET (`pressure_source: "aemet"`), 2) estaciones propias de exterior con lectura < 2 h (`"local_outdoor"`), 3) estaciones propias de interior con lectura < 2 h (`"local_indoor"`), 4) `null`.
  - `warnings`: solo avisos CAP vigentes (`superseded_at IS NULL` y `expires_at > now` o `null`), `status = Actual`, descartando `Minor`/verde, `Test`, `Cancel` y avisos sustituidos/retirados por un paquete `.tar` posterior de AEMET; filtrados por el prefijo de zona de la provincia consultada (`6111` en Cádiz, incluyendo `611101` Grazalema y excluyendo Huelva `6121*`), ordenados por severidad descendente y `onset_at` ascendente.
  - `daily_forecast`: hasta 7 días desde hoy en `Europe/Madrid`. Prioriza el tramo `00-24` cuando tiene datos y, si AEMET lo vacía por la tarde/noche, cae en orden por los tramos vigentes más tardíos (`12-24` → `18-24` → `12-18` → ...), preservando datos previos válidos del mismo día y con fallback de solo lectura para hoy hacia `hourly`/`observation`.
  - `hourly_forecast`: hasta 24 tramos horarios vigentes/futuros en `Europe/Madrid` con ISO 8601 y offset (`+01:00`/`+02:00`).
  - `maritime`: boletín marítimo costero oficial de la subzona (`8011111`, «Del Guadalquivir al Cabo Roche», costa `42`), con `sea_state` extraído y bandera `is_valid`.
  - `tides`: mantiene `events` (los hitos del día actual, ahora también con `happens_at` ISO 8601) y añade `upcoming_events` (próximos extremos futuros de hoy y mañana, garantizando ≥ 4 extremos gracias a `forecast_days = 3`) + metadatos de atribución Open-Meteo (CC BY 4.0).
  - `narrative`: texto narrativo oficial provincial de AEMET (`today` y `tomorrow` para Cádiz; `today` para el resto de Andalucía).
  - `earthquakes`: resumen sísmico oficial del IGN para la provincia consultada (ventana de 10 días por defecto, magnitud `>= 1.5`, clasificación `alert_level`: `low` `< 2.5`, `medium` `2.5–3.9`, `high` `>= 4.0`, conteos por nivel, `highest_alert_level`, `max_magnitude`, `latest` y lista de hasta 10 eventos recientes con `distance_km`). No altera `updated_at` del parte meteorológico.
  - `attribution`: avisos legales obligatorios de AEMET (Ley 18/2015), Open-Meteo Marine (CC BY 4.0, `null` en provincias sin mareas) e IGN (CC BY 4.0).

- **Respuesta 200** (ejemplo para `/api/v2/weather-station-official/cities/chipiona`):

```json
{
  "success": true,
  "message": "Operación exitosa",
  "data": {
    "municipality": "Chipiona (Cádiz)",
    "province": "Cádiz",
    "province_code": "11",
    "aemet_code": "11016",
    "updated_at": "21/12/2026 11:30",
    "updated_at_iso": "2026-12-21T10:30:00.000000Z",
    "weather": {
      "source": "Estación Meteorológica Chipiona + AEMET OpenData (11016)",
      "current_temp": 17.4,
      "temp_max": 19.0,
      "temp_min": 11.0,
      "sky_state": "Poco nuboso con brisa atlántica de Poniente",
      "wind_direction": "Poniente (OSO)",
      "wind_speed_kmh": 18.0,
      "uv_max": 3,
      "rain_prob": 10,
      "sea_temp": 16.0
    },
    "observation": {
      "station_id": "5906X",
      "station_zone": "chipiona_eca",
      "station_name": "CHIPIONA ECA",
      "observed_at": "2026-12-21T10:00:00+00:00",
      "temp": 17.2,
      "temp_min": 16.8,
      "temp_max": 17.5,
      "wind_speed_kmh": 16.92,
      "wind_gust_kmh": 26.64,
      "wind_direction": "O",
      "wind_direction_label": "Poniente (O)",
      "wind_direction_degrees": 271.0,
      "humidity": 74.0,
      "precipitation_mm": 0.0,
      "pressure_hpa": 1021.4,
      "pressure_source": "local_outdoor"
    },
    "warnings": [
      {
        "identifier": "2.49.0.0.724.0.20261221080000.611103",
        "geocode": "611103",
        "area_name": "Litoral gaditano",
        "event": "Aviso de fenómenos costeros de nivel amarillo",
        "event_code": "FC;Fenómenos costeros",
        "level": "amarillo",
        "severity": "Moderate",
        "urgency": "Expected",
        "certainty": "Likely",
        "probability": "40%-70%",
        "parameter": "FC1;Viento del oeste o suroeste fuerza 7",
        "headline": "Aviso amarillo por fenómenos costeros en Litoral gaditano",
        "description": "Viento del oeste de 50 a 61 km/h (fuerza 7) mar adentro.",
        "instruction": "Manténgase informado de la predicción meteorológica más actualizada.",
        "effective_at": "2026-12-21T08:00:00+00:00",
        "onset_at": "2026-12-21T12:00:00+00:00",
        "expires_at": "2026-12-21T23:59:59+00:00",
        "issued_at": "2026-12-21T07:55:00+00:00",
        "is_active_now": false
      }
    ],
    "daily_forecast": [
      {
        "date": "2026-12-21",
        "temp_min": 11.0,
        "temp_max": 19.0,
        "sky_state": "Poco nuboso",
        "sky_state_code": "12",
        "rain_prob": 10,
        "wind_direction": "O",
        "wind_direction_label": "Poniente (O)",
        "wind_speed_kmh": 20.0,
        "wind_gust_kmh": 35.0,
        "uv_max": 3,
        "humidity_min": 55.0,
        "humidity_max": 85.0,
        "elaborated_at": "2026-12-21T06:30:00+01:00"
      }
    ],
    "hourly_forecast": [
      {
        "starts_at": "2026-12-21T11:00:00+01:00",
        "ends_at": "2026-12-21T12:00:00+01:00",
        "temp": 17.0,
        "thermal_sensation": 17.0,
        "sky_state": "Poco nuboso",
        "sky_state_code": "12",
        "rain_prob": 0,
        "rain_mm": 0.0,
        "humidity": 68
      }
    ],
    "maritime": {
      "coast_code": "42",
      "zone_id": "80111",
      "zone_name": "Aguas costeras de Cádiz",
      "subzone_id": "8011111",
      "subzone_name": "Del Guadalquivir al Cabo Roche",
      "sea_state": "Marejadilla",
      "text": "Componente W 3 o 4 arreciando a 4 o 5 por la tarde. Marejadilla aumentando a marejada.",
      "general_situation": "Altas presiones sobre el Atlántico...",
      "valid_from": "2026-12-21T12:00:00+01:00",
      "valid_until": "2026-12-22T12:00:00+01:00",
      "is_valid": true
    },
    "tides": {
      "source": "Open-Meteo Marine",
      "attribution": "Datos de marea: Open-Meteo.com (CC BY 4.0)",
      "attribution_url": "https://open-meteo.com/",
      "reference_datum": "Cero Hidrográfico (LAT)",
      "forecast_generated_at": "2026-12-21T10:25:00+00:00",
      "coefficient": 91,
      "is_aguaje": true,
      "type_label": "Marea Viva / Aguaje Grande (Ideal para ver los corrales en bajamar)",
      "lunar_day": 14,
      "events": [
        {
          "type": "pleamar",
          "label": "1.ª Pleamar (Marea llena)",
          "time": "03:45",
          "happens_at": "2026-12-21T03:45:00+01:00",
          "height_m": 3.42,
          "corrales_note": "Corrales cubiertos por el Atlántico."
        }
      ],
      "upcoming_events": [
        {
          "type": "pleamar",
          "label": "Pleamar",
          "date": "2026-12-21",
          "time": "16:10",
          "happens_at": "2026-12-21T16:10:00+01:00",
          "height_m": 3.35
        },
        {
          "type": "bajamar",
          "label": "Bajamar",
          "date": "2026-12-21",
          "time": "22:25",
          "happens_at": "2026-12-21T22:25:00+01:00",
          "height_m": 0.61
        },
        {
          "type": "pleamar",
          "label": "Pleamar",
          "date": "2026-12-22",
          "time": "04:32",
          "happens_at": "2026-12-22T04:32:00+01:00",
          "height_m": 3.48
        },
        {
          "type": "bajamar",
          "label": "Bajamar",
          "date": "2026-12-22",
          "time": "10:44",
          "happens_at": "2026-12-22T10:44:00+01:00",
          "height_m": 0.49
        }
      ]
    },
    "narrative": {
      "province_code": "11",
      "province_name": "Cádiz",
      "today": {
        "horizon": "today",
        "valid_label": "PREDICCIÓN VÁLIDA PARA EL LUNES 21",
        "elaborated_at": "2026-12-21T07:30:00+00:00",
        "fetched_at": "2026-12-21T06:15:00+00:00",
        "text": "AGENCIA ESTATAL DE METEOROLOGÍA\nPREDICCIÓN PARA LA PROVINCIA DE CÁDIZ\n..."
      },
      "tomorrow": {
        "horizon": "tomorrow",
        "valid_label": "PREDICCIÓN VÁLIDA PARA EL MARTES 22",
        "elaborated_at": "2026-12-21T07:30:00+00:00",
        "fetched_at": "2026-12-21T06:15:05+00:00",
        "text": "AGENCIA ESTATAL DE METEOROLOGÍA\nPREDICCIÓN PARA LA PROVINCIA DE CÁDIZ\n..."
      }
    },
    "earthquakes": {
      "window_days": 10,
      "min_magnitude_store": 1.5,
      "thresholds": {
        "low": 1.5,
        "medium": 2.5,
        "high": 4.0
      },
      "total": 2,
      "counts_by_level": {
        "low": 1,
        "medium": 1,
        "high": 0
      },
      "highest_alert_level": "medium",
      "max_magnitude": 3.6,
      "last_synced_at": "2026-12-24T12:03:00+00:00",
      "latest": {
        "event_id": "es2026yqbbc",
        "occurred_at": "2026-12-19T14:22:10+00:00",
        "magnitude": 3.6,
        "magnitude_type": "mbLg",
        "alert_level": "medium",
        "depth_km": 35.0,
        "max_intensity": "I-II",
        "is_felt": true,
        "is_offshore": true,
        "location": "GOLFO DE CÁDIZ",
        "province_code": null,
        "province_slug": null,
        "province_name": null,
        "affected_province_codes": ["21", "11"],
        "affected_provinces": ["Huelva", "Cádiz"],
        "lat": 36.5768,
        "lon": -7.4985,
        "distance_km": 86.4,
        "detail_url": "https://www.ign.es/web/ign/portal/sis-catalogo-terremotos/-/catalogo-terremotos/detailTerremoto?evid=es2026yqbbc",
        "source": "ign_viewer"
      },
      "events": [ ]
    },
    "attribution": {
      "aemet": {
        "short": "Fuente: AEMET",
        "long": "Información elaborada utilizando, entre otras, la obtenida de la Agencia Estatal de Meteorología",
        "copyright": "© AEMET. Autorizado el uso de la información y su reproducción citando a AEMET como autora de la misma.",
        "legal_notice": "https://www.aemet.es/es/nota_legal"
      },
      "tides": {
        "source": "Open-Meteo Marine",
        "license": "CC BY 4.0",
        "url": "https://open-meteo.com/"
      },
      "ign": {
        "short": "Fuente: Instituto Geográfico Nacional (IGN)",
        "full": "Instituto Geográfico Nacional (IGN) — Ministerio de Transportes y Movilidad Sostenible (CC BY 4.0)",
        "license": "CC BY 4.0",
        "url": "https://www.ign.es/web/ign/portal/sis-area-sismicidad"
      }
    }
  }
}
```

- **Errores**:
  - `401` sin token o token inválido.
  - `403` token sin la ability `weatherstation:read`.
  - `404` si la ciudad o provincia no está dada de alta en `OfficialWeatherLocationCatalog`.
  - `422` si `?sections=` contiene algún identificador fuera de la lista permitida.

### `GET /weather-station-official/provinces/{province}/narrative` — Predicción narrativa de una provincia andaluza

- **Auth**: `auth:sanctum` + `ability:weatherstation:read`.
- **Rate limit**: `throttle:api` (60/min por token). Cacheado 5 minutos.
- **Parámetros de ruta**:
  - `{province}`: slug, nombre con tildes o código provincial INE de cualquiera de las **8 provincias de Andalucía**: `almeria` (`04`), `cadiz` (`11`), `cordoba` (`14`), `granada` (`18`), `huelva` (`21`), `jaen` (`23`), `malaga` (`29`), `sevilla` (`41`).
- **Respuesta 200** (Cádiz incluye `today` y `tomorrow`; las otras 7 provincias incluyen `today` y `tomorrow: null`):

```json
{
  "success": true,
  "message": "Operación exitosa",
  "data": {
    "province_slug": "sevilla",
    "province_code": "41",
    "province_name": "Sevilla",
    "today": {
      "horizon": "today",
      "valid_label": "PREDICCIÓN VÁLIDA PARA EL LUNES 21",
      "elaborated_at": "2026-12-21T07:30:00+00:00",
      "fetched_at": "2026-12-21T06:15:35+00:00",
      "text": "AGENCIA ESTATAL DE METEOROLOGÍA\nPREDICCIÓN PARA LA PROVINCIA DE SEVILLA\n..."
    },
    "tomorrow": null,
    "attribution": {
      "short": "Fuente: AEMET",
      "long": "Información elaborada utilizando, entre otras, la obtenida de la Agencia Estatal de Meteorología",
      "copyright": "© AEMET. Autorizado el uso de la información y su reproducción citando a AEMET como autora de la misma.",
      "legal_notice": "https://www.aemet.es/es/nota_legal"
    }
  }
}
```

- **Errores**: `401`, `403`, `404` si la provincia no pertenece a Andalucía.

### `GET /weather-station-official/provinces/narratives` — Colección paginada de las 8 provincias de Andalucía

- **Auth**: `auth:sanctum` + `ability:weatherstation:read`.
- **Rate limit**: `throttle:api` (60/min por token).
- **Query params**: `page` (entero ≥ 1), `per_page` (entero `1..100`, por defecto `25` — las 8 provincias caben en la página 1).
- **Respuesta 200** (`paginatedResponse` con `meta`):

```json
{
  "success": true,
  "message": "Operación exitosa",
  "data": [
    {
      "province_slug": "almeria",
      "province_code": "04",
      "province_name": "Almería",
      "today": {
        "horizon": "today",
        "valid_label": "PREDICCIÓN VÁLIDA PARA EL LUNES 21",
        "elaborated_at": "2026-12-21T07:30:00+00:00",
        "fetched_at": "2026-12-21T06:15:00+00:00",
        "text": "AGENCIA ESTATAL DE METEOROLOGÍA\nPREDICCIÓN PARA LA PROVINCIA DE ALMERÍA\n..."
      },
      "tomorrow": null
    }
  ],
  "meta": {
    "total": 8,
    "per_page": 25,
    "current_page": 1,
    "last_page": 1,
    "from": 1,
    "to": 8
  }
}
```

- **Errores**: `401`, `403`, `422` si `page` o `per_page` no son válidos.

### `GET /weather-station-official/earthquakes` — Listado paginado de terremotos del IGN
### `GET /weather-station-official/provinces/{province}/earthquakes` — Terremotos del IGN por provincia

- **Auth**: `auth:sanctum` + `ability:weatherstation:read`.
- **Rate limit**: `throttle:api` (60/min por token).
- **Ámbito sincronizado**: terremotos del IGN con magnitud `>= 1.5` en las provincias configuradas (`config('ign_earthquakes.allowed_province_codes')`: las 8 provincias de Andalucía y sus mares cercanos — Golfo de Cádiz, Estrecho de Gibraltar y Mar de Alborán).
- **Niveles `alert_level`**:
  - `low`: `1.5 <= M < 2.5`
  - `medium`: `2.5 <= M < 4.0`
  - `high`: `M >= 4.0`
- **Parámetros de ruta** (en `/provinces/{province}/earthquakes`):
  - `{province}`: slug, nombre con tildes o código INE de una provincia configurada (`almeria`/`04`, `cadiz`/`11`, `cordoba`/`14`, `granada`/`18`, `huelva`/`21`, `jaen`/`23`, `malaga`/`29`, `sevilla`/`41`).
- **Query params**:
  - `province` (solo en `/earthquakes`): slug, nombre o código INE de provincia.
  - `alert_level`: lista separada por comas (`low`, `medium`, `high`), p. ej. `?alert_level=medium,high`.
  - `min_alert_level`: umbral inclusivo (`low`, `medium`, `high`).
  - `min_magnitude`, `max_magnitude`: rango numérico (`0..10`).
  - `offshore`: booleano (`true`/`false`).
  - `felt_only`: booleano (`true` devuelve solo sismos con intensidad EMS percibida).
  - `days`: últimos `N` días (`1..3650`).
  - `from`, `to`: rango ISO 8601 / `YYYY-MM-DD` sobre `occurred_at` (UTC).
  - `lat`, `lon`, `radius_km` (`1..1000`): filtro por distancia geodésica (los tres son obligatorios juntos).
  - `sort`: `-occurred_at` (defecto), `occurred_at`, `-magnitude`, `magnitude`.
  - `page` (`>= 1`), `per_page` (`1..100`, defecto `25`).
- **Respuesta 200** (`paginatedResponse` con `meta`):

```json
{
  "success": true,
  "message": "Operación exitosa",
  "data": [
    {
      "event_id": "es2026yzzyw",
      "occurred_at": "2026-12-20T10:44:31+00:00",
      "magnitude": 4.6,
      "magnitude_type": "Mw",
      "alert_level": "high",
      "depth_km": 11.0,
      "max_intensity": "IV",
      "is_felt": true,
      "is_offshore": false,
      "location": "S CACÍN.GR",
      "province_code": "18",
      "province_slug": "granada",
      "province_name": "Granada",
      "affected_province_codes": ["18"],
      "affected_provinces": ["Granada"],
      "lat": 37.0589,
      "lon": -3.9167,
      "distance_km": 31.1,
      "detail_url": "https://www.ign.es/web/ign/portal/sis-catalogo-terremotos/-/catalogo-terremotos/detailTerremoto?evid=es2026yzzyw",
      "source": "ign_viewer",
      "last_synced_at": "2026-12-24T12:03:00+00:00"
    }
  ],
  "meta": {
    "total": 1,
    "per_page": 25,
    "current_page": 1,
    "last_page": 1,
    "from": 1,
    "to": 1
  }
}
```

- **Errores**: `401`, `403`, `404` (si `{province}` no está en el catálogo configurado), `422` (validación de filtros).

### `GET /weather-station-official/earthquakes/{eventId}` — Detalle de un terremoto del IGN

- **Auth**: `auth:sanctum` + `ability:weatherstation:read`.
- **Rate limit**: `throttle:api` (60/min por token).
- **Parámetros de ruta**: `{eventId}` (identificador oficial `evid` del IGN, ej. `es2026yzzyw`).
- **Respuesta 200**: el mismo objeto del listado añadiendo el bloque `attribution` del IGN (CC BY 4.0).
- **Errores**: `401`, `403`, `404` si el evento no existe en base de datos.

---

## Lo que existió y ya no tiene ruta (no lo reimplementes igual)

| Ruta antigua | Qué pasó |
|---|---|
| `GET /weatherstation/temperature` (y equivalentes por sensor) | Devolvía **todas** las lecturas de **todas** las estaciones sin paginar. Ahora es `GET /weather-stations/{station}/temperatures`, paginado y filtrado por estación. |
| `GET /weatherstation/zone/{zone}` | Es `GET /weather-stations?zone={zone}`: la zona pasó a ser un filtro de la colección, no una ruta propia. |
| 11 controladores + 11 FormRequests casi idénticos, uno por sensor | Un único `SensorReadingController` + `SensorCatalog` como fuente única de verdad de sensores/reglas/modelos/resources. |

---

> Creado: 2026-08-30 · Última revisión: 2026-12-24
