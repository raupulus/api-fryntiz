<?php

declare(strict_types=1);

namespace Tests\Feature\Console;

use App\Mail\AemetApiKeyStatusMail;
use App\Support\WeatherStation\AemetApiKey;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use PHPUnit\Framework\Attributes\Test;
use RuntimeException;
use Tests\TestCase;

/**
 * Envío de alertas por correo electrónico y control anti-spam en `aemet:check-api-key`.
 */
class AemetCheckApiKeyCommandTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();

        Config::set('app.name', 'Api Raupulus');
        Config::set('app.url', 'https://api.raupulus.test');
        Config::set('mail.admin_address', 'admin@raupulus.test');
        Config::set('mail.from.address', 'noreply@raupulus.test');
        Config::set('aemet.api_key', 'fake-aemet-jwt-token');
        Config::set('aemet.warn_days_before_expiry', 15);
        Config::set('aemet.warn_email_days', [15, 10, 5, 3, 1, 0]);
        Config::set('aemet.expired_email_interval_days', 3);
        Config::set('aemet.missing_config_email_interval_days', 7);
    }

    #[Test]
    public function it_does_not_send_email_when_key_is_ok(): void
    {
        Mail::fake();
        Carbon::setTestNow(Carbon::parse('2026-12-01 08:00:00'));
        Config::set('aemet.expires_at', '2026-12-30');

        $this->artisan('aemet:check-api-key')->assertExitCode(0);

        Mail::assertNothingSent();
    }

    #[Test]
    public function it_does_not_send_email_on_intermediate_expiring_days_outside_milestones(): void
    {
        Mail::fake();
        Carbon::setTestNow(Carbon::parse('2026-12-01 08:00:00'));
        Config::set('aemet.expires_at', '2026-12-13'); // 12 días restantes

        $this->artisan('aemet:check-api-key')->assertExitCode(0);

        Mail::assertNothingSent();
    }

    #[Test]
    public function it_sends_email_to_admin_address_on_expiring_milestones(): void
    {
        Mail::fake();
        Carbon::setTestNow(Carbon::parse('2026-12-01 08:00:00'));
        Config::set('aemet.expires_at', '2026-12-11'); // 10 días restantes

        $this->artisan('aemet:check-api-key')->assertExitCode(0);

        Mail::assertSent(AemetApiKeyStatusMail::class, function (AemetApiKeyStatusMail $mail): bool {
            $rendered = $mail->render();

            return $mail->hasTo('admin@raupulus.test')
                && $mail->status === AemetApiKey::EXPIRING
                && $mail->days === 10
                && $mail->expiresOn?->toDateString() === '2026-12-11'
                && str_contains($rendered, 'EXPIRING')
                && str_contains($rendered, AemetApiKey::RENEWAL_URL)
                && str_contains($rendered, 'AEMET_API_KEY')
                && str_contains($rendered, 'AEMET_API_KEY_EXPIRES_AT')
                && str_contains($rendered, 'GoCD');
        });

        // Avanzamos al hito de 1 día restante.
        Carbon::setTestNow(Carbon::parse('2026-12-10 08:00:00'));
        $this->artisan('aemet:check-api-key')->assertExitCode(0);

        Mail::assertSent(AemetApiKeyStatusMail::class, fn (AemetApiKeyStatusMail $mail): bool => $mail->hasTo('admin@raupulus.test')
            && $mail->status === AemetApiKey::EXPIRING
            && $mail->days === 1);

        Mail::assertSentCount(2);
    }

    #[Test]
    public function it_falls_back_to_mail_from_address_when_admin_address_is_empty(): void
    {
        Mail::fake();
        Carbon::setTestNow(Carbon::parse('2026-12-01 08:00:00'));
        Config::set('mail.admin_address', null);
        Config::set('mail.from.address', 'noreply@raupulus.test');
        Config::set('aemet.expires_at', '2026-12-02'); // 1 día restante

        $this->artisan('aemet:check-api-key')->assertExitCode(0);

        Mail::assertSent(AemetApiKeyStatusMail::class, fn (AemetApiKeyStatusMail $mail): bool => $mail->hasTo('noreply@raupulus.test')
            && $mail->status === AemetApiKey::EXPIRING
            && $mail->days === 1);
    }

    #[Test]
    public function it_sends_email_when_expired_and_respects_reminder_interval(): void
    {
        Mail::fake();
        Config::set('aemet.expires_at', '2026-12-01');

        // Primer día tras caducar (days === -1): debe enviar.
        Carbon::setTestNow(Carbon::parse('2026-12-02 08:00:00'));
        $this->artisan('aemet:check-api-key')->assertExitCode(0);

        Mail::assertSent(AemetApiKeyStatusMail::class, function (AemetApiKeyStatusMail $mail): bool {
            $rendered = $mail->render();

            return $mail->hasTo('admin@raupulus.test')
                && $mail->status === AemetApiKey::EXPIRED
                && $mail->days === -1
                && str_contains($rendered, 'EXPIRED')
                && str_contains($rendered, 'Caducada hace 1 día')
                && str_contains($rendered, AemetApiKey::RENEWAL_URL);
        });
        Mail::assertSentCount(1);

        // Días intermedios (-2 y -3 con intervalo de 3 días): no debe spamear.
        Carbon::setTestNow(Carbon::parse('2026-12-03 08:00:00'));
        $this->artisan('aemet:check-api-key')->assertExitCode(0);

        Carbon::setTestNow(Carbon::parse('2026-12-04 08:00:00'));
        $this->artisan('aemet:check-api-key')->assertExitCode(0);

        Mail::assertSentCount(1);

        // Día -4 (3 días después del primero): vuelve a enviar recordatorio.
        Carbon::setTestNow(Carbon::parse('2026-12-05 08:00:00'));
        $this->artisan('aemet:check-api-key')->assertExitCode(0);

        Mail::assertSent(AemetApiKeyStatusMail::class, fn (AemetApiKeyStatusMail $mail): bool => $mail->status === AemetApiKey::EXPIRED
            && $mail->days === -4);
        Mail::assertSentCount(2);
    }

    #[Test]
    public function it_does_not_duplicate_emails_on_the_same_day(): void
    {
        Mail::fake();
        Carbon::setTestNow(Carbon::parse('2026-12-02 08:00:00'));
        Config::set('aemet.expires_at', '2026-12-01'); // days === -1

        $this->artisan('aemet:check-api-key')->assertExitCode(0);
        $this->artisan('aemet:check-api-key')->assertExitCode(0);

        Mail::assertSentCount(1);
    }

    #[Test]
    public function it_throttles_no_key_and_no_expiry_date_alerts_using_cache(): void
    {
        Mail::fake();
        Carbon::setTestNow(Carbon::parse('2026-12-01 08:00:00'));
        Config::set('aemet.api_key', '');
        Config::set('aemet.expires_at', null);

        $this->artisan('aemet:check-api-key')->assertExitCode(0);
        $this->artisan('aemet:check-api-key')->assertExitCode(0);

        Mail::assertSent(AemetApiKeyStatusMail::class, fn (AemetApiKeyStatusMail $mail): bool => $mail->status === AemetApiKey::NO_KEY);
        Mail::assertSentCount(1);

        // A los 3 días sigue bloqueado por caché semanal.
        Carbon::setTestNow(Carbon::parse('2026-12-04 08:00:00'));
        $this->artisan('aemet:check-api-key')->assertExitCode(0);
        Mail::assertSentCount(1);

        // Pasados 7 días vuelve a enviar.
        Carbon::setTestNow(Carbon::parse('2026-12-08 08:01:00'));
        $this->artisan('aemet:check-api-key')->assertExitCode(0);
        Mail::assertSentCount(2);

        // Con clave presente pero sin fecha de caducidad (NO_EXPIRY_DATE): también limitado por caché.
        Config::set('aemet.api_key', 'opaque-key-without-exp');
        $this->artisan('aemet:check-api-key')->assertExitCode(0);
        $this->artisan('aemet:check-api-key')->assertExitCode(0);

        Mail::assertSent(AemetApiKeyStatusMail::class, fn (AemetApiKeyStatusMail $mail): bool => $mail->status === AemetApiKey::NO_EXPIRY_DATE);
        Mail::assertSentCount(3);
    }

    #[Test]
    public function it_sends_email_when_force_mail_option_is_used(): void
    {
        Mail::fake();
        Carbon::setTestNow(Carbon::parse('2026-12-01 08:00:00'));
        Config::set('aemet.expires_at', '2026-12-13'); // 12 días (fuera de hitos)

        $this->artisan('aemet:check-api-key', ['--force-mail' => true])->assertExitCode(0);

        Mail::assertSent(AemetApiKeyStatusMail::class, fn (AemetApiKeyStatusMail $mail): bool => $mail->hasTo('admin@raupulus.test')
            && $mail->status === AemetApiKey::EXPIRING
            && $mail->days === 12);

        // También permite probar el envío manual cuando la clave está vigente (OK).
        Config::set('aemet.expires_at', '2026-12-30');
        $this->artisan('aemet:check-api-key', ['--force-mail' => true])->assertExitCode(0);

        Mail::assertSent(AemetApiKeyStatusMail::class, fn (AemetApiKeyStatusMail $mail): bool => $mail->status === AemetApiKey::OK);
        Mail::assertSentCount(2);
    }

    #[Test]
    public function it_does_not_fail_when_no_recipient_is_configured(): void
    {
        Mail::fake();
        Carbon::setTestNow(Carbon::parse('2026-12-02 08:00:00'));
        Config::set('mail.admin_address', null);
        Config::set('mail.from.address', '');
        Config::set('aemet.expires_at', '2026-12-01');

        $this->artisan('aemet:check-api-key')->assertExitCode(0);

        Mail::assertNothingSent();
    }

    #[Test]
    public function it_logs_error_and_exits_cleanly_when_mailer_fails(): void
    {
        Log::spy();
        Carbon::setTestNow(Carbon::parse('2026-12-02 08:00:00'));
        Config::set('aemet.expires_at', '2026-12-01'); // days === -1

        Mail::shouldReceive('to')
            ->once()
            ->with('admin@raupulus.test')
            ->andThrow(new RuntimeException('SMTP connection refused'));

        $this->artisan('aemet:check-api-key')->assertExitCode(0);

        Log::shouldHaveReceived('warning')->once();
        Log::shouldHaveReceived('error')
            ->once()
            ->withArgs(fn (string $message, array $context): bool => $message === 'AEMET API key alert email failed.'
                && $context['recipient'] === 'admin@raupulus.test'
                && $context['status'] === AemetApiKey::EXPIRED
                && str_contains((string) $context['error'], 'SMTP connection refused'));

        // Si el envío falla no se marca la caché anti-spam, permitiendo reintento.
        $this->assertFalse(Cache::has('aemet:api_key_alert:expired:2026-12-01:-1'));
    }
}
