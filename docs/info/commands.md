# Catálogo de comandos Artisan

Listado completo de los comandos Artisan personalizados del proyecto, agrupados por módulo.

> Para los comandos `debug:seed-*` (datos de prueba), ver además [debug-commands.md](debug-commands.md).

> ✅ **El scheduler ya no llama a comandos inventados.** Durante mucho tiempo programó
> `aemet:adverse-events`, `aemet:contamination`, `aemet:predictions` y `keycounter:maintenance`
> sin que ninguno existiera, y ése era el motivo de fondo de que los datos de AEMET
> llevaran años sin actualizarse: artisan no encuentra el comando, la tarea «termina»
> y no se queja nadie. `tests/Feature/Console/SchedulerTest.php` comprueba ahora que
> todo lo programado —y todo botón del panel de AEMET— apunte a un comando que existe.

---

## 1. Comandos de proyecto

| Comando | Alias | Descripción | Archivo |
|---------|-------|-------------|---------|
| `project:check-config` | — | **Preflight de despliegue.** Comprueba los ajustes que, mal puestos, no producen ningún error. Ver abajo. | `app/Console/Commands/ProjectCheckConfigCommand.php` |
| `project:install` | `xerintel:install` | Instalación inicial: migra, semilla básica y enlaces de storage. | `app/Console/Commands/ProjectInstallCommand.php` |
| `project:clear` | `xerintel:clear` | Limpia las cachés y recompone el autoload. **Decide por `APP_ENV`**: ver abajo. | `app/Console/Commands/ProjectClearCommand.php` |
| `project:dummy` | `xerintel:dummy` | Genera contenido y telemetría corporativa de ejemplo para todos los módulos. | `app/Console/Commands/ProjectDummyCommand.php` |
| `sitemap:generate` | — | Genera el sitemap XML público navegable del sitio. | `app/Console/Commands/SitemapGeneratorCommand.php` |
| `mcp:inspector` | — | Lanza el inspector de MCP contra el servidor del proyecto. | `app/Console/Commands/Mcp/InspectorCommand.php` |
| `serve` | — | Sobrescribe el `serve` nativo de Laravel: si `BROADCAST_CONNECTION=reverb`, arranca también `reverb:start` en segundo plano (mismo ciclo de vida, se detiene al cerrar `serve`). | `app/Console/Commands/ServeCommand.php` |

### `project:clear` — lo que hay que ejecutar tras cada subida

```bash
php artisan project:clear
```

Sin flags. El comando mira `APP_ENV` y hace lo correcto en cada lado:

| | Desarrollo | Producción |
|-|-|-|
| `APP_KEY` | se regenera | se conserva |
| Colas | `queue:clear` | `queue:restart` |
| Recacheo (`config`, `route`, `view`, `event`) | no | sí |

En producción no toca la clave —regenerarla en un despliegue cerraría todas las sesiones y dejaría
sin descifrar los `two_factor_secret` de Fortify— y no vacía las colas, porque la conexión es
`database` y `queue:clear` borraría los trabajos pendientes. Hace `queue:restart`, que es lo que hay
que hacer al desplegar: un worker lleva el código en memoria desde que arrancó.

Los flags siguen ahí para forzar la otra columna, pero no hacen falta para el uso normal:

| Flag | Para qué |
|------|----------|
| `--key` | Regenerar la `APP_KEY` **también en producción**. Es una rotación de clave, no un despliegue: pide confirmación salvo `--force`. |
| `--no-key` | No regenerarla nunca. Manda sobre `--key`. |
| `--production` | Recachear al terminar aunque el entorno no sea producción. |
| `--force` | No preguntar nada. |

Antes de tocar nada crea los directorios de trabajo que falten
(`storage/framework/views`, `cache/data`, `sessions`, `bootstrap/cache`…). No es
manía: sin `storage/framework/views`, `view:cache` aborta con **«Please provide a
valid cache path»** y para entonces las cachés ya están borradas, así que el
despliegue se queda **sin ninguna**. Pasó el 2026-09-07 en el servidor.

Esos directorios no están en git —su contenido es basura generada— y los
`.gitignore` que los mantienen vivos son justo lo que un despliegue puede no
traer. Si alguno no se puede crear, el comando lo dice **con su nombre**, que es
más útil que «cache path».

Ver [decisiones-tecnicas.md D15](decisiones-tecnicas.md).

### `project:check-config` — antes de abrir al público

```bash
php artisan project:check-config            # informa
php artisan project:check-config --strict   # trata también los avisos como error
```

Existe porque hay ajustes que, mal puestos, **no producen ningún error**: la
aplicación arranca, responde 200, no escribe nada en el log, y algo no funciona.
Son los más caros de diagnosticar precisamente porque desde el servidor todo
parece correcto.

| Comprueba | El fallo silencioso que evita |
|---|---|
| `APP_KEY` | Sin ella no se descifran sesiones ni cookies. |
| `APP_DEBUG` en producción | Cada error enseña el stack trace con las rutas del servidor. |
| `FRONTEND_URLS` | Vacía → CORS no permite ningún origen. La API responde perfectamente y **el navegador** bloquea todas las respuestas. Ni una línea en el log. |
| `TRUSTED_PROXIES` | Mal puesta → `request()->ip()` devuelve la IP del proxy para todo el mundo y los límites por IP pasan a ser un cupo global compartido. |
| `RECAPTCHA_SECRET_KEY`, `TURNSTILE_SECRET_KEY` y umbral | Las dos claves vacías → la verificación se desactiva sola y los formularios públicos quedan sin protección. Umbral a 0 → pasa cualquier bot. |
| `SESSION_SECURE_COOKIE`, `APP_URL`, `API_URL` | Cookies sin `Secure`; y `API_URL` en `http://` sobre una página HTTPS bloquea las llamadas del cliente por contenido mixto. |
| Colas y broadcast | `QUEUE_CONNECTION=sync` en producción; Reverb declarado y mal configurado. |
| **Cobertura de policies del panel** | Que ningún Resource de Filament administre un modelo sin policy. |

Sobre la última: **en Filament, un modelo sin policy no queda cerrado, queda
abierto.** `Gate::getPolicyFor()` devuelve `null` y el recurso autoriza ver,
crear, editar y borrar a cualquiera que llegue al panel — incluido el rol
`Editor`. Un recurso nuevo mal registrado no da error, da acceso. Está explicado
en [filament-panels.md](filament-panels.md#autorización).

> ⚠️ **Ejecútalo DESPUÉS de `config:cache`, no antes.** Es la caché lo que hace
> silenciosos estos fallos: con la configuración cacheada Laravel deja de leer el
> `.env`, así que `env()` devuelve `null` y una variable mal puesta se ignora sin
> aviso. Comprobar antes de cachear no comprueba lo que va a correr.

Devuelve **código 1** si hay algún fallo, para encadenarlo con `&&` en el script
de despliegue. Ver [deploy-vps.md §4](../deploys/deploy-vps.md).

---

## 2. AEMET (Estación Meteorológica)

Documentación técnica: [apis/aemet.md](apis/aemet.md).

**Un comando por producto.** Antes eran comandos por horario (`aemet:update-daily8`,
`aemet:update-every4h`…), que agrupaban productos distintos y hacían imposible
relanzar uno solo: el botón «Alta mar» del panel acababa trayendo la predicción
horaria. La cadencia de cada uno sale de la `periodicidad` que declara AEMET, no
de un número inventado.

| Comando | Cuándo | Producto |
|---------|--------|----------|
| `aemet:adverse-events` | Cada 30 min | Avisos de fenómenos adversos (CAP) |
| `aemet:contamination` | Cada hora | Contaminación atmosférica |
| `aemet:hourly-prediction` | Cada 4 h | Predicción horaria del municipio |
| `aemet:daily-prediction` | Cada 6 h | Predicción diaria del municipio (resumen, hasta 7 días) |
| `aemet:province-predictions` | 01:15, 07:15, 13:15, 19:15 (`Europe/Madrid`) | Predicciones narrativas oficiales de las 8 provincias de Andalucía (hoy) y Cádiz (mañana); admite `--delay=` y `--no-delay` |
| `aemet:beaches` | Diario | Predicción de playas |
| `aemet:coast` | Diario | Predicción de costa |
| `aemet:high-sea` | 08:15 | Alta mar |
| `aemet:sun-radiation` | 08:25 | Radiación solar |
| `aemet:ozone-profile` | Lunes 12:30 | Perfil vertical de ozono (sondeo) |
| `aemet:ozone-total` | 08:30 | Ozono total en superficie |
| `aemet:uvi` | 08:35 | Índice UV máximo previsto |
| `aemet:station-observations` | Cada 30 min | Observación real de Chipiona/Rota/Almonte |
| `aemet:check-api-key` | 08:00 | **Vigila la caducidad de la clave** |

Todos usan el trait `ValidatesAemetPayload` para validar el payload antes de persistir.

> **`aemet:ozone-profile` / `aemet:ozone-total` (2026-09-14).** Hasta esta
> fecha había un único comando, `aemet:ozone`, que corría a diario: pedía y
> guardaba el perfil vertical de ozono (sondeo en Madrid,
> `red/especial/perfilozono/estacion/peninsula`), pero el nombre y la cadencia
> describían el ozono total de superficie (`red/especial/ozono`), un producto
> distinto que nunca se había implementado. Verificado contra la API real:
> AEMET publica el perfil cada 7 días y se ha observado hasta con 28 de
> retraso, así que pedirlo a diario sólo gastaba cuota sin traer nada nuevo.
> Se renombró a `aemet:ozone-profile` y se movió a semanal, y se dio de alta
> (modelo `AEMETOzoneTotal`, tabla `meteorology_aemet_ozone_total`). Guarda
> únicamente la medición de Moguer - El Arenosillo (`5860E`), la más cercana a Chipiona
> y única en Andalucía (tabla simplificada con `id`, `ozone_value` y `measured_on` único).
> Detalle en [`docs/future/archived/revisar-aemet.md`](../future/archived/revisar-aemet.md).

⚠️ `aemet:check-api-key` no trae datos: comprueba la clave. Existe porque la
`AEMET_API_KEY` es un JWT que caduca a los ~100 días y **su caducidad no da
error** —AEMET responde 200 con el cuerpo vacío—, así que sin esto la
integración se queda muda y no se entera nadie. Además del `WARNING` en el log,
envía correo (`App\Mail\AemetApiKeyStatusMail`) a `config('mail.admin_address')`
(respaldo `config('mail.from.address')`) en hitos clave (`config('aemet.warn_email_days')`),
tras caducar (`days == -1` y cada `config('aemet.expired_email_interval_days')` días)
y con enfriamiento en caché para `NO_KEY`/`NO_EXPIRY_DATE`. Admite `--force-mail`
para probar el envío manual. **El comando sale con código 0** aunque haya que
renovar la clave o falle el SMTP (se registra `Log::error`), por lo mismo que
`iot:check-silent-devices` (ver §6-bis): un hallazgo no es un fallo, y salir
con 1 hacía que el planificador escupiera su traza junto al aviso.
Ver [apis/aemet.md](apis/aemet.md).

---

## 2-bis. GDACS

| Comando | Cuándo | Descripción |
|---------|--------|-------------|
| `gdacs:sync` | Cada 10 min (:07, :17...) | Sondea GDACS y guarda los sucesos dentro del radio configurado (`config('gdacs.reference')`, 150 km de Chipiona por defecto). |

Sin API key, sin límite de tasa documentado. El filtro geográfico es del lado
de GDACS (`country=Spain`) más un cálculo de distancia en cliente, no hay
`bbox`/radio en la propia API. Ver [apis/gdacs.md](apis/gdacs.md).

---

## 2-ter. IGN (Terremotos)

| Comando | Cuándo | Descripción |
|---------|--------|-------------|
| `ign:sync-earthquakes` | Cada 10 min (:03, :13...) | Sincroniza terremotos del catálogo oficial del IGN (`>= 1.5`) para las provincias configuradas (Andalucía y sus mares por defecto), con `ETag`/`304` y respaldo RSS. Admite `--force` para ignorar la caché `ETag`. |

Sin API key, licencia CC BY 4.0. Ver [apis/ign-earthquakes.md](apis/ign-earthquakes.md).

---

## 3. AirFlight

| Comando | Descripción |
|---------|-------------|
| `airflight:fix` | Repara registros de ruta inconsistentes. |

---

## 4. Content

| Comando | Descripción |
|---------|-------------|
| `content:publish` | Publica los contenidos programados cuya fecha ya ha llegado: estado «publicado», «Activo» y fecha de publicación de ese momento. Cada 5 minutos. Los recorre de uno en uno para que pasen por las reglas de `Content` y salten sus eventos. |
| `content:prune-drafts-and-versions` | Borra los borradores de páginas sin tocar en 30 días, las versiones del historial de más de 30 días y las que pasan de 50 por página; después vuelve a mirar los ficheros de los contenidos afectados. Diaria, 04:00 hora de Madrid. |
| `content:purge-unused-files` | Borra los ficheros de contenido que llevan 30 días sin usar (fichero, miniaturas y filas), comprobando antes en toda la base que nada los usa; si algo los usa, los desmarca. Diaria, 04:15 hora de Madrid. Detalle en [content.md](content.md#borradores-bloqueo-historial-y-ficheros-sin-usar). |

---

## 4-bis. Currículum

| Comando | Descripción |
|---------|-------------|
| `cv:regenerate-pdfs` | Regenera los PDF de los currículos marcados con `pdf_needs_regeneration`. |

Es la red de seguridad de la regeneración manual desde Filament: si una regeneración falla o alguien
edita el CV sin pasar por el panel, el comando lo recoge en la siguiente pasada del scheduler.

---

## 4-ter. Usuarios

```bash
php artisan user:make-admin [--email=] [--name=] [--password=] [--superadmin]
```

Crea un usuario administrador. Está pensado para el **primer arranque en un servidor**, y sustituye
al recorte de `tinker` que traía la guía de despliegue.

| Opción | Qué hace |
|---|---|
| `--email` | Correo del administrador. Si falta, se pregunta. |
| `--name` | Nombre visible. Si falta, se pregunta (por defecto «Administrador»). |
| `--password` | Contraseña. **Si falta se pide por consola con `secret()`**, que es lo recomendable: así no queda en el historial del shell ni en la lista de procesos del servidor. |
| `--superadmin` | Crea la cuenta con rol SuperAdmin en vez de Admin. |

Enlazado desde [`docs/deploys/deploy-vps.md`](../deploys/deploy-vps.md).

---

## 5. KeyCounter

| Comando | Descripción |
|---------|-------------|
| `keycounter:generate_duration` | Calcula duraciones agregadas de actividad. |
| `keycounter:remove_duplicate` | Elimina duplicados en `keycounter_keyboard` / `keycounter_mouse`. |
| `keycounter:fix_weekday` | Recalcula `weekday` desde `start_at` para que **0 sea siempre domingo** (convención de Carbon). **Sale en seco**: hay que pedir la escritura con `--write`. |
| `keycounter:warm_cache` | Precalcula las gráficas mensuales que se cachean para siempre, para que no las pague el primer visitante. Semanal, lunes 04:00. |

```bash
php artisan keycounter:remove_duplicate [--force] [--window-days=15] [--full]
```


Los duplicados los produce el reintento de un dispositivo IoT al insertar, siempre entre filas
recientes entre sí — nunca contra una fila de hace meses. Por eso el modo normal solo revisa una
ventana temporal en vez del histórico completo: reprocesarlo entero cada semana es lo que hacía que
la tarea se pegara horas conforme crecía la tabla.

| Opción | Qué hace |
|---|---|
| `--force` | Ejecuta el borrado real. **Sin este flag el comando no borra nada**: solo cuenta los duplicados que encontraría y lo registra (en consola y en el log de Laravel). |
| `--window-days=N` | Días hacia atrás a revisar en modo normal. Por defecto 15 (el doble de la cadencia semanal del scheduler, de margen). |
| `--full` | Ignora la ventana y revisa la tabla completa. Uso puntual para limpiar duplicados históricos anteriores a esta versión del comando — la ventana nunca llegaría a tocarlos. No programado en el scheduler. |

En `routes/console.php` se ejecuta semanalmente sin `--force` (modo de solo detección) hasta
confirmar en producción que la detección es correcta; el borrado real se activa añadiendo `--force`
a esa llamada.

---


### `keycounter:fix_weekday` — `0` siempre es domingo

```bash
php artisan keycounter:fix_weekday                  # sólo cuenta y enseña una muestra
php artisan keycounter:fix_weekday --write          # escribe
```

Recalcula `weekday` desde `start_at` para cualquier fila que no coincida con
la convención de Carbon (0 = domingo), sea de la época que sea — sin
distinguir «convención vieja» ni fecha de corte. Sale en seco por defecto
porque reescribe datos históricos que no se pueden reconstruir si se hace
mal. El valor nuevo sale siempre de la propia fecha, nunca del que ya trajera
la fila. Detalle e historial del error en [`keycounter.md`](keycounter.md).


## 6. IoT — Tokens de dispositivo

Emite tokens Sanctum con abilities limitadas para que un dispositivo IoT pueda escribir datos en la API sin credenciales de usuario completas.

```bash
php artisan iot:device-token {device_id} --abilities={scope} [--expires={días}]
```

**Parámetros:**

| Parámetro | Requerido | Descripción |
|-----------|-----------|-------------|
| `device_id` | Sí | ID del `HardwareDevice` al que se asocia el token. |
| `--abilities` | Sí | Scope(s) del token. Repetible para múltiples abilities. |
| `--expires` | No | Días hasta la expiración. Sin este flag el token no expira. |

**Abilities disponibles.** Son las de
`App\Support\Auth\TokenAbilities::MODULE_ABILITIES`, y el comando rechaza
cualquier otra. `solar:write` figuraba aquí y **nunca ha existido**: la ability
de energía es `energy:write`, y cubre también al controlador solar.

| Ability | Qué abre |
|---------|----------|
| `hardware:read` | Listar dispositivos y ver su ficha |
| `hardware:write` | Último estado conocido del aparato (`PUT .../status`) |
| `energy:read` | Consultar lecturas de energía |
| `energy:write` | Subirlas. Es la de un controlador solar o un contador de consumo |
| `weatherstation:read` | Estaciones e histórico de sensores |
| `weatherstation:write` | Subir lecturas de sensores |
| `keycounter:read` | Sesiones de teclado y ratón |
| `keycounter:write` | Subirlas |
| `smartplant:read` | Plantas y sus lecturas |
| `smartplant:write` | Subir lecturas de una planta |
| `airflight:read` | Aviones detectados, con historial |
| `airflight:write` | Registrar aviones |

**Ejemplos de uso:**

```bash
# Token para estación meteorológica con expiración de 1 año
php artisan iot:device-token 10 --abilities=weatherstation:write --expires=365

# Controlador solar: sólo sube lecturas de energía
php artisan iot:device-token 7 --abilities=energy:write

# El mismo, si además manda el estado del aparato (IP, uptime, RAM)
php artisan iot:device-token 7 --abilities=energy:write --abilities=hardware:write

# Token permanente para dispositivo concreto
php artisan iot:device-token 3 --abilities=smartplant:write
```

**Salida esperada:**

```
Token emitido correctamente para el dispositivo #10
Abilities: weatherstation:write
Expira: 2027-06-17 16:18:29

Guarda este token ahora (no se volverá a mostrar):
5|jYQ5lOukVw1izffYl2a2408i48WalBXg6jK6BG5i161f6026
```

> ⚠️ El token en texto plano **solo se muestra una vez**. Guárdalo en el `.env` del dispositivo o en el gestor de secretos antes de cerrar la terminal.

El token se registra en Sanctum como `device:{id}` para facilitar la trazabilidad en la tabla `personal_access_tokens`. El propietario del token es el usuario asociado al `HardwareDevice`.

---

## 6-bis. IoT — Vigilancia de dispositivos

| Comando | Opciones | Descripción |
|---------|----------|-------------|
| `iot:check-silent-devices` | `--hours=24` | Avisa cuando un dispositivo lleva demasiado tiempo sin reportar. |

Programado en el scheduler (ver §8). Es la única forma de enterarse de que un cacharro se ha caído:
no hay nadie mirando la gráfica todos los días.

El aviso sale en el log como `WARNING` con el id, el nombre y el `last_seen_at` de cada dispositivo
mudo. **Sale con código 0 aunque encuentre alguno**: encontrar un cacharro callado es su trabajo, no
un fallo suyo. Devolvía 1 y el planificador lo tomaba por una excepción, así que junto al aviso útil
caía cada mañana una traza de veinte líneas de `ScheduleRunCommand` que no decía nada. Un código
distinto de cero significa ahora que ha fallado el comando de verdad.

Solo mira los dispositivos con `notify_on_silence` a `true` (columna de `hardware_devices`,
editable desde su ficha en el panel). Hay hardware que se enciende a propósito un par de veces al
mes; para ese caso "llevar días sin reportar" no es un hallazgo, y desactivar la columna evita el
WARNING diario de ruido.

---

## 6-ter. Energía — Consolidación y migración

| Comando | Opciones | Descripción |
|---------|----------|-------------|
| `energy:aggregate-daily` | `--date=YYYY-MM-DD`, `--today`, `--element=ID`, `--all`, `--rebuild` | Consolida y recalcula resúmenes diarios (`hardware_energy_today`) e históricos (`hardware_energy_historical`, sesión a sesión) para elementos con recálculo automático (`auto_calculate_history = true`). Fechas en UTC. Programado a diario a las 00:05 UTC. `--rebuild` sustituye acumulados aunque los resúmenes no cubran toda su historia: es destructivo. |

```bash
# Consolidación habitual (cierra el día de ayer)
php artisan energy:aggregate-daily

# Consolidar fecha concreta o forzar elementos con auto_calculate_history=false
php artisan energy:aggregate-daily --date=2026-09-11
php artisan energy:aggregate-daily --all
```

---

## 7. Debug — Datos de prueba

> ⚠️ Solo para entornos de desarrollo. **No ejecutar en producción.**

| Comando | Opciones | Descripción |
|---------|----------|-------------|
| `debug:seed-all` | `--small` | Ejecuta todos los seeders debug. `--small` divide por 5 las cantidades por defecto. |
| `debug:seed-hardware` | `--count=5` | Crea dispositivos hardware. |
| `debug:seed-weatherstation` | `--count=20` | Crea registros de sensores meteo. |
| `debug:seed-airflight` | `--planes=10 --routes=100` | Crea aviones con trayectorias coherentes (rumbo/velocidad/altitud continuos). |
| `debug:seed-smartplant` | `--plants=5 --registers=50` | Crea plantas y registros. |
| `debug:seed-keycounter` | `--count=50` | Crea registros KeyCounter. |
| `debug:seed-energy` | `--devices=5 --records=100` | Crea registros de energía. |
| `debug:seed-content` | `--count=10` | Crea contenidos. |
| `debug:seed-cv` | — | Crea un CV de prueba con repositorios. |
| `debug:seed-newsletter` | `--count=10` | Crea suscripciones de newsletter. |
| `debug:seed-platform` | `--count=3` | Crea plataformas. |
| `debug:seed-contact` | `--count=10` | Crea mensajes de contacto. |

Todos los comandos `debug:seed-*` usan el trait `ResolvesDebugDefaults` para resolver IDs de dispositivos/usuarios cuando los placeholders por defecto no existen aún.

---

## 8. Comandos del scheduler

El scheduler está definido en **`routes/console.php`** (sustituye a `app/Console/Kernel.php` desde Laravel 11). Cron debe estar configurado en el host con:

```cron
* * * * * cd /ruta/al/proyecto && php artisan schedule:run >> /dev/null 2>&1
```

Para listar los comandos planificados activos:

```bash
php artisan schedule:list
```

### Contenido actual de `routes/console.php`

Lo programado sale de `routes/console.php`, y `SchedulerTest` comprueba que
todo apunte a un comando real. Todas las tareas llevan `withoutOverlapping()`,
las pesadas `runInBackground()`, las que tienen que caer a una hora local
concreta `->timezone('Europe/Madrid')` para que no se muevan con el cambio de
hora, y todas dejan constancia del fallo con `onFailure()`.

```bash
php artisan schedule:list   # la lista de verdad, siempre actualizada
```

---

## 9. Generación de Sitemap (`sitemap:generate`)

El comando `php artisan sitemap:generate` rastrea y consolida todos los recursos públicos navegables de la plataforma en un archivo XML compatible con los estándares de motores de búsqueda (`sitemap.xml`).

### Lógica de Funcionamiento
1. **Control de Concurrencia:** Utiliza la clave de caché `sitemap_generation_lock` con TTL de 1 hora para evitar ejecuciones duplicadas simultáneas. Puede forzarse con `--force`.
2. **URLs Estáticas Base:**
   - Portada (`home`, prioridad 1.0, frecuencia mensual).
   - Índice de Plantas Inteligentes (`smartplant.index`, prioridad 0.7, frecuencia semanal).
3. **URLs Dinámicas de Módulos:**
   - **SmartPlant:** Registra la vista de detalle de cada planta (`smartplant.show`) con fecha de modificación real y frecuencia semanal.
   - **WeatherStation:** Registra el índice del módulo y las vistas de detalle de cada sensor activo (`weather_station.sensor`) por estación meteorológica (`HardwareDevice::weatherStations()`), obteniendo la fecha exacta del último registro persistido (`max('created_at')`).
4. **Escritura Atómica con Respaldo:**
   - Realiza copia de seguridad previa de `public/sitemap.xml` a `public/sitemap_backup.xml`.
   - Escribe el nuevo XML y valida que no esté vacío antes de eliminar el backup. En caso de excepción, restaura automáticamente el backup previo.

### Opciones
- `--force`: Fuerza la regeneración omitiendo el bloqueo de caché.
- `--chunk=100`: Configura el tamaño de bloque para la consulta de registros.

### Ejecución Periódica
El comando está programado en `routes/console.php` para ejecutarse **diariamente**:
```php
Schedule::command('sitemap:generate')->daily();
```

---

## 10. Comandos estándar de Laravel más usados

Comandos del framework que se usan habitualmente en este proyecto:

| Comando | Uso |
|---------|-----|
| `migrate` / `migrate:fresh --seed` | Migraciones (en CI, fresh+seed). |
| `db:seed` | Ejecuta los seeders. |
| `queue:work` | Worker de colas (ver Supervisor en [deploy-vps.md](../deploys/deploy-vps.md)). |
| `cache:clear` / `config:cache` / `route:cache` / `view:cache` | Cachés. |
| `storage:link` | Link de `public/storage` a `storage/app/public`. |
| `test` | Suite PHPUnit. |
| `tinker` | REPL interactiva. |
| `optimize` / `optimize:clear` | Atajos de cachés combinados. |
| `sanctum:prune-expired` | Purga tokens caducados (no programado todavía). |

> `reverb:start` levanta el servidor de WebSockets. Está **implementado pero apagado**
> por defecto (`BROADCAST_CONNECTION=null`). Poniéndolo a `reverb` en `.env`, el propio
> `php artisan serve` lo arranca en segundo plano (ver `serve` arriba); también puede
> lanzarse suelto para producción. Ver [websockets.md](websockets.md).

---

## 11. Cómo añadir un comando nuevo

1. Generar:
   ```bash
   php artisan make:command Module/Foo/MyCommand
   ```
2. Implementar `signature`, `description`, y `handle()`.
3. Si necesita correr en cron, programarlo en **`routes/console.php`**, que es donde vive el scheduler desde Laravel 11 (ver §8). No en `bootstrap/app.php`.
4. Añadir entrada en esta tabla.
5. Si afecta a un módulo concreto, mencionar el comando en el `docs/info/<modulo>.md` correspondiente.

---

## Análisis estático

`composer phpstan` (nivel 5) analiza `app/`, `bootstrap/`, `config/`,
`database/`, `routes/` **y `support/`**.

`support/` se añadió el 2026-09-06 y no es un detalle: ahí viven los helpers
globales, y al quedar fuera del análisis una llamada a un método inexistente
—`CapWarnings::desdeTar()`, que es `fromTar()`— llegó a producción y tiró el cron
de avisos de AEMET sin que saltara nada.

Los 39 avisos heredados de `AEMETHelper` están en `phpstan-baseline-support.neon`.
Entre ellos hay uno que conviene tener presente: **tres funciones declaradas
dentro de métodos** (líneas 695, 966 y 1523). PHP las registra en ámbito global
al primer uso, así que una segunda llamada al mismo método en el mismo proceso
lanza «Cannot redeclare function». Con un cron por proceso no se nota; en un
worker de cola, sí.

---

> Creado: 2026-05-26 · Última revisión: 2026-12-26
