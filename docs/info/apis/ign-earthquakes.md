# Terremotos del IGN — cómo los usamos

Cómo consume esta plataforma el catálogo sísmico público del **Instituto
Geográfico Nacional (IGN)** (Ministerio de Transportes y Movilidad Sostenible):
qué descargamos, cada cuánto, qué guardamos y cómo se expone en la API V2 y en
el panel de administración.

---

## 1. Las piezas

```
Schedule::command('ign:sync-earthquakes')->cron('3,13,23,33,43,53 * * * *')
        │
        ▼
  IgnSyncEarthquakesCommand (`ign:sync-earthquakes [--force]`)
        │
        ▼
  IgnEarthquakeService::sync()
        │  · GET `todos_visualizadores.js` con User-Agent explícito + ETag/If-None-Match (304)
        │  · Respaldo automático a `sismologia.xml` si el visor falla (sin degradar campos ya guardados)
        │  · Descarta magnitud < config('ign_earthquakes.min_magnitude_store') (1,5 por defecto)
        │  · Resuelve provincia terrestre (sufijos `.GR`, `.CA`, `.H`, `.J`...) o marítima
        │    (Golfo de Cádiz, Estrecho, Alborán -> provincias costeras dentro de 180 km)
        │  · Filtra contra `config('ign_earthquakes.allowed_province_codes')` (Andalucía por defecto)
        │  · Calcula `alert_level`: low (< 2,5), medium (2,5–3,9), high (>= 4,0)
        ▼
  ign_earthquakes (upsert por `event_id`)
        │
        ├──► API V2: `/api/v2/weather-station-official/earthquakes`
        │            `/api/v2/weather-station-official/provinces/{province}/earthquakes`
        │            `/api/v2/weather-station-official/earthquakes/{eventId}`
        │            y bloque `earthquakes` en `/cities/{city}` y `/provinces/{province}` (8 provincias andaluzas)
        │
        └──► Panel Admin → Terremotos IGN (bajo «Módulos», debajo de GDACS)
             · listado de solo lectura + modal de detalle (`ViewAction`) + enlace a `ign.es`
```

| Pieza | Qué hace |
|---|---|
| `config/ign_earthquakes.php` | URLs, `User-Agent`, umbrales (`1.5`, `2.5`, `4.0`), radio offshore (`180 km`), `allowed_province_codes` (Andalucía) y atribución CC BY 4.0 |
| `App\Enums\IgnEarthquakeAlertLevelEnum` | Niveles `low` (`< 2.5`), `medium` (`2.5–3.9`) y `high` (`>= 4.0`) con etiqueta y color Filament |
| `App\Support\WeatherStation\SpanishProvinceCatalog` | Catálogo de las 52 provincias españolas (sufijos IGN y anclas costeras) y zonas marítimas para asignar eventos terrestres y marítimos sin contaminar provincias de interior |
| `App\Support\WeatherStation\IgnEarthquakeFeedParser` | Parser puro (sin red) para `var tproximos = {...}` en `todos_visualizadores.js` y respaldo `sismologia.xml` (`LIBXML_NONET`, UTC) |
| `App\Services\Ign\IgnEarthquakeService` | Descarga con `ETag`/`304`, fallback RSS, filtrado, upsert idempotente, consulta paginada y resumen por provincia para `OfficialWeatherService` |
| `App\Models\Ign\IgnEarthquake` | Modelo Eloquent (`ign_earthquakes`) con `affected_province_codes` en `jsonb` indexado con GIN |
| `App\Policies\IgnEarthquakePolicy` | Solo lectura para administradores; impide crear/editar/borrar registros a mano desde Filament |
| `App\Console\Commands\Ign\IgnSyncEarthquakesCommand` | Comando `ign:sync-earthquakes` (`--force` para saltar `ETag`) |
| `App\Http\Controllers\Api\WeatherStation\V2\IgnEarthquakeController` | Endpoints REST V2 dedicados de terremotos |
| `App\Filament\Admin\Resources\Ign\IgnEarthquakes\IgnEarthquakeResource` | Recurso Filament de solo lectura bajo «Módulos» (`navigationSort = 82`) |

---

## 2. Por qué `todos_visualizadores.js` en lugar de `sismologia.xml` como fuente principal

Verificado contra el IGN en directo el **2026-12-24**:

- `sismologia.xml` (GeoRSS) solo publica terremotos de los **últimos ~10 días** y con magnitud **`>= 2,6`**, sin profundidad, sin tipo de magnitud ni intensidad EMS. Cualquier sismo entre `1,5` y `2,5` (como `es2026wnlrn`, M 2,2 en el Golfo de Cádiz) no aparece nunca en el XML.
- `todos_visualizadores.js` es el GeoJSON oficial que alimenta el propio visor web del IGN (sin API key, licencia **CC BY 4.0**, Orden FOM/2807/2015): cubre **30 días**, incluye todos los sismos (también `>= 1,5`), trae `depth`, `magtype`, `intensidad` EMS y soporta **`ETag` / `If-None-Match` → `304 Not Modified`**.
- **Nota de formato:** `todos_visualizadores.js` declara varias variables JS seguidas (`tproximos`, `tproximos_canarias`, `tmundiales`, `tproximos_antartida`); el parser extrae únicamente el objeto JSON balanceado de `tproximos`.
- **Nota del WAF:** Cloudflare en `ign.es` rechaza User-Agents genéricos (`403`), por lo que el servicio envía siempre `config('ign_earthquakes.user_agent')`.
- Si el visor fallara temporalmente, el servicio cae automáticamente a `sismologia.xml` y conserva los campos más ricos (`depth_km`, `magnitude_type`, `max_intensity`, `is_felt`, `source = 'ign_viewer'`) de registros ya existentes.

---

## 3. Config (`config/ign_earthquakes.php`)

| Clave | Variable `.env` | Por defecto | Descripción |
|---|---|---|---|
| `viewer_url` | `IGN_EARTHQUAKES_VIEWER_URL` | `https://www.ign.es/web/resources/sismologia/tproximos/todos_visualizadores.js` | GeoJSON principal (30 días) |
| `rss_url` | `IGN_EARTHQUAKES_RSS_URL` | `https://www.ign.es/ign/RssTools/sismologia.xml` | Respaldo degradado (`>= 2.6`) |
| `timeout_seconds` | `IGN_EARTHQUAKES_TIMEOUT_SECONDS` | `20` | Timeout HTTP en segundos |
| `user_agent` | `IGN_EARTHQUAKES_USER_AGENT` | `ApiRaupulus/1.0 (+https://raupulus.dev)` | User-Agent requerido por ign.es |
| `min_magnitude_store` | `IGN_EARTHQUAKES_MIN_MAGNITUDE_STORE` | `1.5` | Magnitud mínima inclusiva (`>=`) para guardar |
| `alert_thresholds.medium` | `IGN_EARTHQUAKES_MEDIUM_THRESHOLD` | `2.5` | Umbral inclusivo (`>=`) para `alert_level = medium` |
| `alert_thresholds.high` | `IGN_EARTHQUAKES_HIGH_THRESHOLD` | `4.0` | Umbral inclusivo (`>=`) para `alert_level = high` |
| `offshore_max_distance_km` | `IGN_EARTHQUAKES_OFFSHORE_MAX_DISTANCE_KM` | `180` | Radio máximo desde anclas costeras para eventos marítimos |
| `allowed_province_codes` | `IGN_EARTHQUAKES_ALLOWED_PROVINCES` | `04,11,14,18,21,23,29,41` | Lista de códigos INE permitidos (8 provincias de Andalucía) |
| `official_report_window_days` | `IGN_EARTHQUAKES_REPORT_WINDOW_DAYS` | `10` | Ventana de días para el bloque `earthquakes` en `/weather-station-official` |
| `official_report_limit` | `IGN_EARTHQUAKES_REPORT_LIMIT` | `10` | Número máximo de sismos recientes devueltos en `earthquakes.events` |

---

## 4. Planificador y Panel Admin

- **Planificador (`routes/console.php`):** `ign:sync-earthquakes` corre cada 10 minutos (`3,13,23,33,43,53 * * * *`), desfasado de `gdacs:sync` (`:07, :17...`), con `withoutOverlapping()`, `runInBackground()` y `onFailure()`. Cuando no hay nuevos sismos, `ETag` responde `304 Not Modified` (0 bytes).
- **Panel Admin (Filament):** recurso de solo lectura bajo **Módulos → Terremotos IGN** (`navigationSort = 82`). Muestra badges de alerta (`Bajo`/`Medio`/`Alto`), magnitud con tipo, localización, provincias afectadas, profundidad, EMS, ámbito marítimo, fecha en hora española (`Europe/Madrid`), modal de detalle y enlace directo a la ficha del IGN.

---

> Creado: 2026-12-24 · Última revisión: 2026-12-24
