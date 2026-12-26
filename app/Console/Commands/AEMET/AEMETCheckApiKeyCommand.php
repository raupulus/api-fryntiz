<?php

declare(strict_types=1);

namespace App\Console\Commands\AEMET;

use App\Mail\AemetApiKeyStatusMail;
use App\Support\WeatherStation\AemetApiKey;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Vigila la caducidad de la clave de AEMET.
 *
 * Existe porque el fallo es **silencioso**: la clave es un JWT que caduca a los
 * ~100 días y, cuando lo hace, AEMET no devuelve un 401 sino **200 con el
 * cuerpo vacío**. En los logs eso se ve exactamente igual que «hoy no hay
 * avisos», así que la integración se queda muda y nadie se entera hasta que
 * alguien echa de menos un dato semanas después.
 *
 * Además del `WARNING` en el log, envía un correo al buzón configurado en
 * `config('mail.admin_address')` (con respaldo `config('mail.from.address')`)
 * aplicando control anti-spam por hitos y caché para evitar correos diarios
 * repetitivos.
 *
 * **Sale siempre con código 0**, también cuando toca renovar o falla el envío
 * SMTP. Salir con 1 hacía que `ScheduleRunCommand` lo tomara por una excepción
 * y volcara su traza, llenando el log de ruido alrededor del aviso.
 */
class AEMETCheckApiKeyCommand extends Command
{
    protected $signature = 'aemet:check-api-key
        {--force-mail : Envía el correo de aviso ignorando los hitos y la caché anti-spam}';

    protected $description = 'Avisa si la clave de AEMET ha caducado o está a punto';

    public function handle(): int
    {
        $status = AemetApiKey::status();
        $forceMail = (bool) $this->option('force-mail');

        $this->line($status['message']);

        // Todo lo que no sea OK se avisa igual: caducada, a punto de caducar o
        // sin fecha de caducidad conocida. Con `--force-mail` se permite probar
        // el envío incluso cuando la clave está vigente.
        if ($status['status'] === AemetApiKey::OK) {
            if ($forceMail) {
                $this->sendAlertEmail($status, forceMail: true);
            }

            return self::SUCCESS;
        }

        $this->warn($status['message']);
        Log::warning('AEMET: '.$status['message']);

        if ($forceMail || $this->shouldSendAlertEmail($status)) {
            $this->sendAlertEmail($status, forceMail: $forceMail);
        }

        return self::SUCCESS;
    }

    /**
     * Determina si corresponde enviar aviso por correo para el estado actual,
     * respetando los hitos configurados y la caché anti-spam.
     *
     * @param  array{status:string, expires_on:?Carbon, days:?int, message:string}  $status
     */
    private function shouldSendAlertEmail(array $status): bool
    {
        $cacheKey = $this->alertCacheKey($status);

        if ($cacheKey !== null && Cache::has($cacheKey)) {
            return false;
        }

        return match ($status['status']) {
            AemetApiKey::EXPIRING => $this->isExpiringMilestone($status['days']),
            AemetApiKey::EXPIRED => $this->isExpiredMilestone($status['days']),
            AemetApiKey::NO_KEY, AemetApiKey::NO_EXPIRY_DATE => true,
            default => false,
        };
    }

    /**
     * Comprueba si los días restantes coinciden con uno de los hitos de aviso.
     */
    private function isExpiringMilestone(?int $days): bool
    {
        if ($days === null) {
            return false;
        }

        $milestones = array_map(
            'intval',
            (array) config('aemet.warn_email_days', [15, 10, 5, 3, 1, 0]),
        );

        return in_array($days, $milestones, true);
    }

    /**
     * Comprueba si toca enviar recordatorio tras la caducidad: primer día
     * (`days === -1`) y luego cada N días configurados.
     */
    private function isExpiredMilestone(?int $days): bool
    {
        if ($days === null || $days >= 0) {
            return false;
        }

        $daysExpired = abs($days);
        $interval = max(1, (int) config('aemet.expired_email_interval_days', 3));

        return ($daysExpired - 1) % $interval === 0;
    }

    /**
     * Envía el correo al buzón configurado sin interrumpir la salida limpia del comando.
     *
     * @param  array{status:string, expires_on:?Carbon, days:?int, message:string}  $status
     */
    private function sendAlertEmail(array $status, bool $forceMail): void
    {
        $recipient = $this->resolveRecipient();

        if ($recipient === null) {
            Log::warning('AEMET API key alert email skipped: no recipient configured.');

            return;
        }

        try {
            Mail::to($recipient)->send(new AemetApiKeyStatusMail(
                status: $status['status'],
                expiresOn: $status['expires_on'],
                days: $status['days'],
                statusMessage: $status['message'],
            ));

            if (! $forceMail) {
                $this->markAlertSent($status);
            }

            $this->info("Aviso enviado por correo a {$recipient}.");
        } catch (Throwable $e) {
            Log::error('AEMET API key alert email failed.', [
                'recipient' => $recipient,
                'status' => $status['status'],
                'error' => $e->getMessage(),
            ]);

            $this->error('No se pudo enviar el aviso por correo: '.$e->getMessage());
        }
    }

    /**
     * Resuelve el buzón de destino: primero `mail.admin_address`, con respaldo `mail.from.address`.
     */
    private function resolveRecipient(): ?string
    {
        foreach ([config('mail.admin_address'), config('mail.from.address')] as $candidate) {
            if (is_string($candidate) && trim($candidate) !== '') {
                return trim($candidate);
            }
        }

        return null;
    }

    /**
     * Construye la clave de caché anti-spam para el estado y el hito actual.
     *
     * @param  array{status:string, expires_on:?Carbon, days:?int, message:string}  $status
     */
    private function alertCacheKey(array $status): ?string
    {
        $expiresTag = $status['expires_on']?->toDateString() ?? 'none';

        return match ($status['status']) {
            AemetApiKey::EXPIRING, AemetApiKey::EXPIRED => sprintf(
                'aemet:api_key_alert:%s:%s:%s',
                $status['status'],
                $expiresTag,
                (string) ($status['days'] ?? 'unknown'),
            ),
            AemetApiKey::NO_KEY, AemetApiKey::NO_EXPIRY_DATE => sprintf(
                'aemet:api_key_alert:%s',
                $status['status'],
            ),
            default => null,
        };
    }

    /**
     * Registra en caché que el aviso ya se ha enviado para evitar duplicados.
     *
     * @param  array{status:string, expires_on:?Carbon, days:?int, message:string}  $status
     */
    private function markAlertSent(array $status): void
    {
        $cacheKey = $this->alertCacheKey($status);

        if ($cacheKey === null) {
            return;
        }

        $ttlDays = in_array($status['status'], [AemetApiKey::NO_KEY, AemetApiKey::NO_EXPIRY_DATE], true)
            ? max(1, (int) config('aemet.missing_config_email_interval_days', 7))
            : 2;

        Cache::put($cacheKey, now()->toIso8601String(), now()->addDays($ttlDays));
    }
}
