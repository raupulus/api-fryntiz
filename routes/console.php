<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schedule;

/*
|--------------------------------------------------------------------------
| Planificador
|--------------------------------------------------------------------------
|
| De las seis tareas que había aquí, CUATRO llamaban a comandos que no
| existen: `aemet:adverse-events`, `aemet:contamination`, `aemet:predictions`
| y `keycounter:maintenance`. El planificador de Laravel no avisa de eso: la
| tarea se ejecuta, artisan no encuentra el comando y todo sigue en silencio.
| Junto con el fallo de descodificación de AEMET, es la razón por la que ese
| módulo lleva sin actualizarse desde siempre.
|
| Reglas que se aplican a todo lo de abajo:
|
|  - `withoutOverlapping()`: si una ejecución se alarga, la siguiente no
|    arranca encima. Sin esto, dos procesos pidiendo el mismo endpoint de
|    AEMET gastan el doble de cuota (40 peticiones por endpoint, por IP).
|  - `runInBackground()` en lo que sale a la red, para que una tarea lenta no
|    retrase a las demás del mismo minuto.
|  - `onFailure()`: deja constancia. Antes un fallo no se veía en ningún sitio.
|
| Las horas son las del huso de la aplicación (`config('app.timezone')`, UTC).
| `->timezone('Europe/Madrid')` fija las que tienen que caer a una hora local
| concreta, para que no se muevan con el cambio de hora.
*/

/**
 * Deja constancia de una tarea que falla, con su nombre.
 */
$warnOnFailure = static function (string $task): callable {
    return static function () use ($task): void {
        Log::error("Scheduler: task '{$task}' exited with failure.");
    };
};

// ── Contenido ────────────────────────────────────────────────────────────────

// Cada 5 minutos: un contenido programado sale como mucho 5 minutos tarde.
Schedule::command('content:publish')
    ->everyFiveMinutes()
    ->withoutOverlapping()
    ->onFailure($warnOnFailure('content:publish'));

Schedule::command('sitemap:generate')
    ->dailyAt('04:30')
    ->timezone('Europe/Madrid')
    ->withoutOverlapping()
    ->onFailure($warnOnFailure('sitemap:generate'));

// Borradores y versiones de páginas de más de 30 días, y versiones que pasan
// de 50 por página. Antes que la purga: puede dejar ficheros sin usar.
Schedule::command('content:prune-drafts-and-versions')
    ->dailyAt('04:00')
    ->timezone('Europe/Madrid')
    ->withoutOverlapping()
    ->onFailure($warnOnFailure('content:prune-drafts-and-versions'));

// Ficheros de contenido que llevan 30 días sin usar.
Schedule::command('content:purge-unused-files')
    ->dailyAt('04:15')
    ->timezone('Europe/Madrid')
    ->withoutOverlapping()
    ->onFailure($warnOnFailure('content:purge-unused-files'));

// ── AEMET ────────────────────────────────────────────────────────────────────
//
// La cadencia de cada uno sale de la `periodicidad` que declara AEMET para su
// producto, no de un número inventado. Pedir más a menudo no trae datos nuevos
// y sí gasta la cuota del endpoint.

// Avisos de fenómenos adversos: es lo único que justifica media hora.
Schedule::command('aemet:adverse-events')
    ->everyThirtyMinutes()
    ->withoutOverlapping()
    ->runInBackground()
    ->onFailure($warnOnFailure('aemet:adverse-events'));

// Contaminación: AEMET la publica cada hora.
Schedule::command('aemet:contamination')
    ->hourly()
    ->withoutOverlapping()
    ->runInBackground()
    ->onFailure($warnOnFailure('aemet:contamination'));

// Predicción horaria: AEMET la rehace cada 3 h.
Schedule::command('aemet:hourly-prediction')
    ->everyFourHours()
    ->withoutOverlapping()
    ->runInBackground()
    ->onFailure($warnOnFailure('aemet:hourly-prediction'));

// Predicción diaria: AEMET declara "cuatro veces al día" — cada 6 h reparte
// las cuatro sin pedirlo de más.
Schedule::command('aemet:daily-prediction')
    ->everySixHours()
    ->withoutOverlapping()
    ->runInBackground()
    ->onFailure($warnOnFailure('aemet:daily-prediction'));

// Predicciones narrativas por provincia (8 provincias de Andalucía hoy + Cádiz
// mañana): 4 veces al día, espaciadas en segundo plano para cuidar la cuota.
Schedule::command('aemet:province-predictions')
    ->cron('15 1,7,13,19 * * *')
    ->timezone('Europe/Madrid')
    ->withoutOverlapping()
    ->runInBackground()
    ->onFailure($warnOnFailure('aemet:province-predictions'));

// Costa: dos emisiones al día, mediodía y tarde.
Schedule::command('aemet:coast')
    ->twiceDailyAt(12, 20, 10)
    ->timezone('Europe/Madrid')
    ->withoutOverlapping()
    ->runInBackground()
    ->onFailure($warnOnFailure('aemet:coast'));

// Diarios de la mañana, separados unos minutos para no pedir todo a la vez.
Schedule::command('aemet:beaches')
    ->dailyAt('08:05')
    ->timezone('Europe/Madrid')
    ->withoutOverlapping()
    ->runInBackground()
    ->onFailure($warnOnFailure('aemet:beaches'));

Schedule::command('aemet:high-sea')
    ->dailyAt('08:15')
    ->timezone('Europe/Madrid')
    ->withoutOverlapping()
    ->runInBackground()
    ->onFailure($warnOnFailure('aemet:high-sea'));

Schedule::command('aemet:sun-radiation')
    ->dailyAt('08:25')
    ->timezone('Europe/Madrid')
    ->withoutOverlapping()
    ->runInBackground()
    ->onFailure($warnOnFailure('aemet:sun-radiation'));

// AEMET declara "Cada 24 h" pero no una hora concreta de publicación; se deja
// 5 minutos detrás del último de la tanda de la mañana, igual que el resto.
Schedule::command('aemet:ozone-total')
    ->dailyAt('08:30')
    ->timezone('Europe/Madrid')
    ->withoutOverlapping()
    ->runInBackground()
    ->onFailure($warnOnFailure('aemet:ozone-total'));

// UVI: "una vez al día", igual que ozono total — 5 min detrás en la misma tanda.
Schedule::command('aemet:uvi')
    ->dailyAt('08:35')
    ->timezone('Europe/Madrid')
    ->withoutOverlapping()
    ->runInBackground()
    ->onFailure($warnOnFailure('aemet:uvi'));

// Observación convencional: "continuamente", TTL sugerido 30-60 min. Tres
// estaciones por ejecución, cada una con su propio guardedSave() — ver el
// comando. 30 min deja margen de sobra sobre el cubo de cuota.
Schedule::command('aemet:station-observations')
    ->everyThirtyMinutes()
    ->withoutOverlapping()
    ->runInBackground()
    ->onFailure($warnOnFailure('aemet:station-observations'));

// Es el perfil de la ozonosonda, no ozono de superficie: AEMET lo publica cada
// 7 días y se ha observado hasta con 28 días de retraso (verificado 2026-09-14
// contra la API real). Pedirlo a diario sólo quemaba cuota sin traer nada
// nuevo la inmensa mayoría de esas ejecuciones.
Schedule::command('aemet:ozone-profile')
    ->weeklyOn(1, '12:30')
    ->timezone('Europe/Madrid')
    ->withoutOverlapping()
    ->runInBackground()
    ->onFailure($warnOnFailure('aemet:ozone-profile'));

// La clave de AEMET es un JWT que caduca a los ~100 días, y cuando caduca la API
// responde 200 con el cuerpo VACÍO en vez de un 401: en los logs es idéntico a
// «hoy no hay datos». Sin esta comprobación la integración se queda muda y no se
// entera nadie. Se mira una vez al día, y avisa 15 días antes.
Schedule::command('aemet:check-api-key')
    ->dailyAt('08:00')
    ->timezone('Europe/Madrid')
    ->withoutOverlapping()
    ->onFailure($warnOnFailure('aemet:check-api-key'));

// ── GDACS ────────────────────────────────────────────────────────────────────
//
// Alertas globales de desastres, acotadas al radio de interés configurado
// (config('gdacs.reference')). Cada 10 minutos desfasado a los minutos :07, :17, :27...
// para esquivar el minuto :00 donde arrancan las tareas horarias y la rotación
// de mantenimiento del servidor externo — ver docs/future/archived/gdacs-api.md.
Schedule::command('gdacs:sync')
    ->cron('7,17,27,37,47,57 * * * *')
    ->withoutOverlapping()
    ->runInBackground()
    ->onFailure($warnOnFailure('gdacs:sync'));

// ── IGN (Terremotos) ─────────────────────────────────────────────────────────
//
// Catálogo sísmico oficial del Instituto Geográfico Nacional (IGN), filtrado
// por magnitud mínima y provincias configuradas (Andalucía por defecto).
// Cada 10 minutos desfasado a los minutos :03, :13, :23... (separado de GDACS
// y con ETag/304 para transferir 0 bytes cuando no haya novedades).
Schedule::command('ign:sync-earthquakes')
    ->cron('3,13,23,33,43,53 * * * *')
    ->withoutOverlapping()
    ->runInBackground()
    ->onFailure($warnOnFailure('ign:sync-earthquakes'));

// ── Marea (Open-Meteo Marine) ────────────────────────────────────────────────
//
// La marea es astronómicamente predecible: dos veces al día es de sobra para
// que "próxima pleamar/bajamar" nunca esté desactualizada, y no tiene sentido
// pedir más — Open-Meteo no rehace su modelo con más frecuencia que eso.
// Compartiendo franja con `aemet:coast` (mediodía y tarde) pero 15 min detrás,
// para no juntar las dos peticiones salientes en el mismo minuto.
Schedule::command('marine:sync')
    ->twiceDailyAt(12, 20, 25)
    ->timezone('Europe/Madrid')
    ->withoutOverlapping()
    ->runInBackground()
    ->onFailure($warnOnFailure('marine:sync'));

// ── KeyCounter ───────────────────────────────────────────────────────────────
//
// `keycounter:maintenance` no existe. Los comandos reales son estos dos.

// Verificado en producción (07-09-2026): dry-run de pocos ms, ya no horas.
// `--force` activa el borrado real; solo mira los últimos 15 días, por lo
// que no toca los duplicados históricos anteriores a esta versión (esos se
// limpiaron una vez a mano con `--force --full`).
Schedule::command('keycounter:remove_duplicate', ['--force'])
    ->weeklyOn(1, '03:00')
    ->timezone('Europe/Madrid')
    ->withoutOverlapping()
    ->onFailure($warnOnFailure('keycounter:remove_duplicate'));

Schedule::command('keycounter:generate_duration')
    ->weeklyOn(1, '03:30')
    ->timezone('Europe/Madrid')
    ->withoutOverlapping()
    ->onFailure($warnOnFailure('keycounter:generate_duration'));

// Lo vivo de la web —mes en curso y anterior, resúmenes, widgets y total del
// año— se reescribe cada hora. Es lo que hace que la ventana de una hora salga
// gratis: cuando alguien entra, ya está calculado. Sin esta pasada la caché es
// perezosa y el primer visitante de cada hora se come el cálculo entero.
//
// La hora es además el retardo de privacidad: la web no refleja la actividad en
// tiempo real, y por eso la ingesta (`KeyCounterService`) ya no invalida nada.
Schedule::command('keycounter:warm_cache', ['--live'])
    ->hourly()
    ->withoutOverlapping()
    ->runInBackground()
    ->onFailure($warnOnFailure('keycounter:warm_cache --live'));

// Las gráficas de un mes cerrado se cachean para siempre, pero el cálculo lo
// paga quien entra primero. Con trece años de datos son unos 150 meses
// esperando a que alguien los estrene. Esto los deja hechos de madrugada, y va
// después de las dos tareas de arriba porque las dos pueden mover rachas.
//
// Diario, no semanal: el mes que acaba de cerrarse tiene que entrar en la caja
// fuerte cuanto antes. En semanal se quedaba hasta seis días fuera, y ese
// cálculo lo pagaba el visitante.
Schedule::command('keycounter:warm_cache')
    ->dailyAt('04:00')
    ->timezone('Europe/Madrid')
    ->withoutOverlapping()
    ->runInBackground()
    ->onFailure($warnOnFailure('keycounter:warm_cache'));

// ── Dispositivos ─────────────────────────────────────────────────────────────

// Nada avisaba cuando un cacharro dejaba de reportar. En producción el monitor
// del Rover llevaba parado y no se enteró nadie.
// El aviso lo deja el propio comando en el log, con el detalle de qué cacharro
// se ha callado y desde cuándo. Encontrar uno mudo NO es un fallo del comando,
// así que sale con 0 y aquí no hace falta `onFailure`: cuando devolvía 1, el
// planificador lo tomaba por una excepción y escupía su traza cada mañana.
Schedule::command('iot:check-silent-devices', ['--hours=24'])
    ->dailyAt('09:00')
    ->timezone('Europe/Madrid')
    ->withoutOverlapping();

// ── Currículums ──────────────────────────────────────────────────────────────

// Red de seguridad de B5: lo normal es pulsar «Regenerar PDF» al terminar de
// editar, pero eso se olvida. Esto recoge lo que quedó marcado.
Schedule::command('cv:regenerate-pdfs')
    ->dailyAt('03:45')
    ->timezone('Europe/Madrid')
    ->withoutOverlapping()
    ->onFailure($warnOnFailure('cv:regenerate-pdfs'));

// ── Colas ────────────────────────────────────────────────────────────────────

// Los jobs que han agotado sus reintentos se guardan para siempre en
// `failed_jobs`. Se conservan dos semanas, que es tiempo de sobra para
// mirarlos, y se limpian solos.
Schedule::command('queue:prune-failed', ['--hours=336'])
    ->daily()
    ->withoutOverlapping()
    ->onFailure($warnOnFailure('queue:prune-failed'));

// ── Tokens ───────────────────────────────────────────────────────────────────

// Tokens de sesión caducados.
//
// Los de dispositivo NO caducan a propósito —los cacharros están en sitios a
// los que no se sube a reflashear un token—, así que este comando sólo se lleva
// los que tienen `expires_at` pasado: las sesiones humanas, que viven 30 días
// (`API_SESSION_DAYS`). Sin esto sus filas se quedaban para siempre en
// `personal_access_tokens` y `GET /auth/tokens` las paginaba (auditoría AR-R02).
Schedule::command('sanctum:prune-expired', ['--hours=720'])
    ->daily()
    ->withoutOverlapping()
    ->onFailure($warnOnFailure('sanctum:prune-expired'));

// ── Impresoras ───────────────────────────────────────────────────────────────

// Reencola o marca como fallidos trabajos atascados en `processing` y pasa a
// `offline` impresoras cuyo heartbeat ha expirado.
Schedule::command('printers:cleanup-stale-jobs')
    ->everyFiveMinutes()
    ->withoutOverlapping()
    ->onFailure($warnOnFailure('printers:cleanup-stale-jobs'));

// ── Energía ──────────────────────────────────────────────────────────────────

// Cierra y consolida los resúmenes del día anterior y actualiza históricos para
// los elementos con recálculo automático (`auto_calculate_history = true`).
// Corre a las 00:05 para asegurar que todas las muestras de las 23:59 han entrado.
//
// **En UTC**, que es como se guardan `created_at` y `date`. Con la hora de
// Madrid, a las 00:05 locales en UTC seguía siendo el día anterior: el comando
// consolidaba anteayer y el día recién cerrado esperaba 24 horas de más.
Schedule::command('energy:aggregate-daily')
    ->dailyAt('00:05')
    ->timezone('UTC')
    ->withoutOverlapping()
    ->onFailure($warnOnFailure('energy:aggregate-daily'));
