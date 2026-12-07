<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use JsonHelper;
use Symfony\Component\HttpFoundation\Response;

/**
 * Exige que la petición provenga de un usuario autenticado, activo (`is_active`),
 * no eliminado lógicamente y con rol de administración (`SuperAdmin` o `Admin`).
 *
 * Excluye explícitamente a usuarios normales (`User`) y editores (`Editor`), y
 * responde siempre con el envelope JSON nativo de la API V2.
 */
class EnsureUserIsActiveAdmin
{
    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user instanceof User) {
            return JsonHelper::unauthorized(__('api.unauthenticated'));
        }

        if (! $user->is_active || $user->trashed() || ! $user->isAdmin()) {
            return JsonHelper::forbidden(__('api.forbidden'));
        }

        return $next($request);
    }
}
