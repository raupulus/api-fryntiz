<?php

declare(strict_types=1);

namespace App\Mail;

use App\Support\WeatherStation\AemetApiKey;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Carbon;

/**
 * Aviso por correo electrónico sobre el estado o la caducidad de la clave de AEMET.
 *
 * Se envía de forma síncrona desde `aemet:check-api-key` para no depender del
 * worker de colas al alertar sobre una clave caducada y poder capturar fallos
 * puntuales de SMTP directamente en el comando.
 */
class AemetApiKeyStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly string $status,
        public readonly ?Carbon $expiresOn,
        public readonly ?int $days,
        public readonly string $statusMessage,
        public readonly string $renewalUrl = AemetApiKey::RENEWAL_URL,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->resolveSubject(),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.aemet.api-key-status',
            with: [
                'statusCode' => strtoupper($this->status),
                'statusLabel' => $this->statusLabel(),
                'daysLabel' => $this->daysLabel(),
                'expiresOnFormatted' => $this->expiresOn?->format('d/m/Y (Y-m-d)') ?? 'No disponible',
                'statusMessage' => $this->statusMessage,
                'renewalUrl' => $this->renewalUrl,
                'appName' => (string) config('app.name', 'Api Raupulus'),
                'appUrl' => (string) config('app.url', ''),
            ],
        );
    }

    /**
     * Construye el asunto del correo según el estado de la clave.
     */
    private function resolveSubject(): string
    {
        $appName = (string) config('app.name', 'Api Raupulus');

        return match ($this->status) {
            AemetApiKey::EXPIRED => sprintf(
                '[%s] Clave de AEMET caducada (%s)',
                $appName,
                $this->daysElapsedText(),
            ),
            AemetApiKey::EXPIRING => $this->days === 0
                ? sprintf('[%s] La clave de AEMET caduca hoy', $appName)
                : sprintf(
                    '[%s] La clave de AEMET caduca en %d %s',
                    $appName,
                    (int) $this->days,
                    $this->days === 1 ? 'día' : 'días',
                ),
            AemetApiKey::NO_KEY => sprintf('[%s] Falta configurar AEMET_API_KEY', $appName),
            AemetApiKey::NO_EXPIRY_DATE => sprintf('[%s] Sin fecha de caducidad para AEMET_API_KEY', $appName),
            AemetApiKey::OK => sprintf('[%s] Estado de la clave de AEMET: vigente', $appName),
            default => sprintf('[%s] Aviso sobre la clave de AEMET', $appName),
        };
    }

    /**
     * Etiqueta legible en español del estado actual.
     */
    private function statusLabel(): string
    {
        return match ($this->status) {
            AemetApiKey::EXPIRED => 'Caducada',
            AemetApiKey::EXPIRING => 'Próxima a caducar',
            AemetApiKey::NO_KEY => 'Clave no configurada',
            AemetApiKey::NO_EXPIRY_DATE => 'Sin fecha de caducidad',
            AemetApiKey::OK => 'Vigente',
            default => strtoupper($this->status),
        };
    }

    /**
     * Texto legible con los días restantes o transcurridos desde la caducidad.
     */
    private function daysLabel(): string
    {
        if ($this->days === null) {
            return 'No disponible';
        }

        if ($this->days < 0) {
            return 'Caducada '.$this->daysElapsedText();
        }

        if ($this->days === 0) {
            return 'Caduca hoy (0 días restantes)';
        }

        return $this->days === 1
            ? '1 día restante'
            : "{$this->days} días restantes";
    }

    /**
     * Formatea los días transcurridos tras la caducidad.
     */
    private function daysElapsedText(): string
    {
        $elapsed = abs($this->days ?? 0);

        return $elapsed === 1 ? 'hace 1 día' : "hace {$elapsed} días";
    }
}
