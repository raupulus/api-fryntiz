<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Cabeceras de seguridad para todas las respuestas.
 *
 * Van aquí y no en el virtualhost a propósito (auditoría AR-D01). Había cuatro
 * configuraciones de servidor con contenidos distintos —dos de ellas sin
 * ninguna cabecera— y la más fácil de copiar por estar en la raíz del
 * repositorio era justo una de las que no las tenía. Con el panel de Filament
 * detrás, eso significa un panel de administración **clickjackeable**.
 *
 * Poniéndolas en la aplicación viajan con el código: se despliegan solas, valen
 * igual con Apache, con nginx o con Docker, y no dependen de que alguien
 * copiara el `.conf` correcto. Los virtualhosts de `docs/deploys/` las repiten
 * —repetir una cabecera no hace daño— para que un servidor bien configurado las
 * mande aunque PHP no llegue a ejecutarse.
 */
class SecurityHeaders
{
    /**
     * Cabeceras fijas, las mismas para toda respuesta.
     *
     * @var array<string, string>
     */
    private const HEADERS = [
        // Sin esto, el navegador puede adivinar el tipo de un fichero servido
        // por /file/get y tratarlo como HTML. Con un PDF entre los tipos
        // admitidos, es la diferencia entre servir un fichero y ejecutarlo.
        'X-Content-Type-Options' => 'nosniff',

        // Clickjacking sobre /admin y /panel. `frame-ancestors` de la CSP es lo
        // moderno, pero esta cabecera la siguen entendiendo navegadores que
        // aquella no.
        'X-Frame-Options' => 'SAMEORIGIN',

        // Que un enlace saliente no se lleve la ruta completa —con sus tokens
        // de newsletter o de CV compartido— en el `Referer`.
        'Referrer-Policy' => 'strict-origin-when-cross-origin',

        // Nada de esto lo usa la plataforma. Se apaga para que tampoco lo use
        // lo que se cuele dentro.
        'Permissions-Policy' => 'accelerometer=(), camera=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), payment=(), usb=()',

        // Aislamiento de contexto entre ventanas y restricción de incrustación.
        'Cross-Origin-Opener-Policy' => 'same-origin',
    ];

    /**
     * CSP por defecto, compatible con Alpine.js, Livewire/Filament, Material Symbols,
     * mosaicos OpenStreetMap (OpenLayers /airflight), embeds YouTube sin cookies
     * y Web Workers `blob:` usados por FilePond para previsualizar imágenes.
     */
    private const DEFAULT_CSP = "default-src 'self'; script-src 'self' 'unsafe-inline' 'unsafe-eval'; worker-src 'self' blob:; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; img-src 'self' data: blob: https://tile.openstreetmap.org https://*.tile.openstreetmap.org https://i.ytimg.com; font-src 'self' data: https://fonts.gstatic.com; connect-src 'self' ws: wss:; frame-src 'self' https://www.youtube-nocookie.com; object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'self'";

    /**
     * CSP dedicada exclusivamente a `/docs` (documentación Scribe autenticada),
     * cuya plantilla estática carga lodash, highlight.js, jets y Open Sans desde CDN.
     */
    private const SCRIBE_DOCS_CSP = "default-src 'self'; script-src 'self' 'unsafe-inline' 'unsafe-eval' https://cdn.jsdelivr.net https://unpkg.com https://cdnjs.cloudflare.com; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://unpkg.com; img-src 'self' data: blob:; font-src 'self' data: https://fonts.gstatic.com; connect-src 'self'; object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'self'";

    /**
     * CSP específica para los formularios de login cuando Google reCAPTCHA v3
     * está habilitado (`google.recaptcha.site_key`).
     */
    private const RECAPTCHA_LOGIN_CSP = "default-src 'self'; script-src 'self' 'unsafe-inline' 'unsafe-eval' https://www.google.com https://www.gstatic.com; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; img-src 'self' data: blob: https://tile.openstreetmap.org https://*.tile.openstreetmap.org https://i.ytimg.com; font-src 'self' data: https://fonts.gstatic.com; connect-src 'self' ws: wss: https://www.google.com; frame-src 'self' https://www.youtube-nocookie.com https://www.google.com https://recaptcha.google.com; object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'self'";

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        foreach (self::HEADERS as $name => $value) {
            // `headers->set()` sin sobrescribir lo que una respuesta concreta
            // haya decidido: `CurriculumController::shared()` pone su propio
            // `X-Robots-Tag` y no queremos pisar ese tipo de decisiones.
            if (! $response->headers->has($name)) {
                $response->headers->set($name, $value);
            }
        }

        if (! $response->headers->has('Content-Security-Policy')) {
            $csp = match (true) {
                $request->is('docs') => self::SCRIBE_DOCS_CSP,
                filled(config('google.recaptcha.site_key')) && $request->is('admin/login', 'panel/login') => self::RECAPTCHA_LOGIN_CSP,
                default => self::DEFAULT_CSP,
            };

            $csp = $this->appendLocalViteDevOrigins($csp);

            $response->headers->set('Content-Security-Policy', $csp);
        }

        if (! $response->headers->has('Cross-Origin-Resource-Policy')) {
            $corp = $request->is('api/*', 'file/*') ? 'cross-origin' : 'same-site';
            $response->headers->set('Cross-Origin-Resource-Policy', $corp);
        }

        // HSTS sólo sobre HTTPS. Mandarla por HTTP no sirve de nada —el
        // navegador la ignora— y en desarrollo (http://localhost) es peor que
        // inútil: deja el dominio marcado como «sólo HTTPS» en el navegador
        // durante un año.
        //
        // Sin `preload` ni `includeSubDomains` a propósito: `preload` es una
        // lista de la que se sale con meses de trámite, y los subdominios
        // (ws.raupulus.dev y los que vengan) no son cosa de esta aplicación.
        if ($request->secure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000');
        }

        // El servidor no tiene por qué anunciar con qué está hecho. nginx y
        // Apache tienen lo suyo (`server_tokens`, `ServerTokens`); esto es lo
        // que añade PHP.
        $response->headers->remove('X-Powered-By');

        return $response;
    }

    /**
     * En desarrollo local con Vite HMR activo (`public/hot`), permite cargar
     * hojas de estilo, módulos JS, fuentes y WebSocket desde el servidor de
     * desarrollo local sin relajar jamás la CSP en producción ni en tests.
     */
    private function appendLocalViteDevOrigins(string $csp): string
    {
        if (! app()->isLocal()) {
            return $csp;
        }

        $hotFile = public_path('hot');
        if (! is_file($hotFile)) {
            return $csp;
        }

        $hotOrigin = rtrim(trim((string) file_get_contents($hotFile)), '/');
        $parsed = parse_url($hotOrigin);

        if (! is_array($parsed)) {
            return $csp;
        }

        $scheme = $parsed['scheme'] ?? '';
        $host = strtolower((string) ($parsed['host'] ?? ''));

        if (! in_array($scheme, ['http', 'https'], true) || $host === '') {
            return $csp;
        }

        $isLocalHost = in_array($host, ['localhost', '127.0.0.1', '::1', '[::1]', '0.0.0.0'], true)
            || str_ends_with($host, '.test')
            || str_ends_with($host, '.local');

        if (! $isLocalHost) {
            return $csp;
        }

        $port = isset($parsed['port']) ? ':'.$parsed['port'] : '';
        $isIpv6Loopback = in_array($host, ['::1', '[::1]'], true);

        // CSP Level 3 no admite literales IPv6 (`http://[::1]:5173`) como
        // host-source en navegadores Chromium/WebKit: los ignora y bloquea Vite.
        // Si Vite sigue escuchando en `[::1]` en local, permitimos el esquema
        // `http:`/`ws:` (solo en `APP_ENV=local` con `public/hot` presente).
        if ($isIpv6Loopback) {
            $httpSourceList = $scheme.':';
            $connectSourceList = $scheme.': '.($scheme === 'https' ? 'wss:' : 'ws:');
        } else {
            $httpOrigins = array_values(array_unique([
                $hotOrigin,
                $scheme.'://localhost'.$port,
                $scheme.'://127.0.0.1'.$port,
            ]));
            $wsScheme = $scheme === 'https' ? 'wss' : 'ws';
            $wsOrigins = array_values(array_unique([
                $wsScheme.'://'.$host.$port,
                $wsScheme.'://localhost'.$port,
                $wsScheme.'://127.0.0.1'.$port,
            ]));

            $httpSourceList = implode(' ', $httpOrigins);
            $connectSourceList = implode(' ', array_merge($httpOrigins, $wsOrigins));
        }

        foreach (['script-src', 'style-src', 'img-src', 'font-src'] as $directive) {
            $csp = (string) preg_replace(
                '/(\b'.preg_quote($directive, '/').'\b[^;]*)/',
                '$1 '.$httpSourceList,
                $csp,
                1,
            );
        }

        return (string) preg_replace(
            '/(\bconnect-src\b[^;]*)/',
            '$1 '.$connectSourceList,
            $csp,
            1,
        );
    }
}
