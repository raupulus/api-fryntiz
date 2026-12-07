<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Utilidad centralizada para validar URLs de YouTube, extraer su identificador
 * y generar URLs canónicas de visualización (`youtube.com/watch?v={id}`) y de
 * inserción con privacidad mejorada (`youtube-nocookie.com/embed/{id}`).
 */
final class YouTubeUrl
{
    /**
     * Expresión regular estricta para URLs estándar de YouTube (watch, youtu.be, embed, shorts).
     */
    public const VALIDATION_REGEX = '#^https?://(?:www\.|m\.)?(?:youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/)|youtu\.be/|youtube-nocookie\.com/embed/)([A-Za-z0-9_-]{6,20})(?:[?&][^\s]*)?$#i';

    /**
     * Extrae el identificador de vídeo de una URL válida de YouTube o devuelve null.
     */
    public static function extractVideoId(?string $url): ?string
    {
        if (! is_string($url) || trim($url) === '') {
            return null;
        }

        if (preg_match(self::VALIDATION_REGEX, trim($url), $matches) !== 1) {
            return null;
        }

        return $matches[1];
    }

    /**
     * Devuelve la URL canónica de visualización en YouTube.
     */
    public static function toWatchUrl(?string $url): ?string
    {
        $videoId = self::extractVideoId($url);

        return $videoId !== null ? 'https://www.youtube.com/watch?v='.$videoId : null;
    }

    /**
     * Devuelve la URL segura de inserción con privacidad mejorada (`youtube-nocookie.com`).
     */
    public static function toEmbedUrl(?string $url): ?string
    {
        $videoId = self::extractVideoId($url);

        return $videoId !== null ? 'https://www.youtube-nocookie.com/embed/'.$videoId : null;
    }
}
