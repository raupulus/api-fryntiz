<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Session\Middleware\StartSession;
use Symfony\Component\HttpFoundation\Response;

/**
 * Arranca la sesión de Laravel únicamente cuando la petición entrante ya incluye
 * la cookie de sesión configurada (`config('session.cookie')`).
 *
 * Pensado para las rutas `GET` de entrega de ficheros (`/file/get`, `/file/thumbnail/get`,
 * `/file/download`, `/file/resize`):
 * - En peticiones anónimas o cross-site (p. ej. imágenes cargadas desde `news.laguialinux.com`
 *   u otras webs que consumen la API), no existe cookie de sesión, así que no se abre ninguna
 *   sesión nueva ni se emiten cabeceras `Set-Cookie` (`api_raupulus_session` ni `XSRF-TOKEN`).
 *   Esto evita los rechazos `SameSite=Lax` en el navegador, impide la creación de sesiones
 *   vacías por cada imagen y permite cachear los ficheros públicos en proxies/CDN.
 * - En peticiones del mismo origen de usuarios ya autenticados en `/admin` o `/panel`, la
 *   cookie de sesión sí viaja en la petición: se delega en {@see StartSession} para que
 *   `auth()->user()` y `FilePolicy` sigan autorizando el acceso a ficheros con `is_private = true`.
 */
class StartSessionIfCookiePresent
{
    public function __construct(
        private readonly StartSession $startSession,
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $sessionCookieName = (string) config('session.cookie', '');

        if ($sessionCookieName !== '' && $request->cookies->has($sessionCookieName)) {
            return $this->startSession->handle($request, $next);
        }

        return $next($request);
    }
}
