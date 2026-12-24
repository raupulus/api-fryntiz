<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Ign\IgnEarthquake;
use App\Models\User;

/**
 * Terremotos del IGN: se sincronizan automáticamente mediante
 * `ign:sync-earthquakes` en modo solo lectura. Ningún usuario ni administrador
 * puede crearlos, editarlos ni borrarlos a mano desde el panel para no
 * desincronizar la copia local respecto al catálogo oficial del IGN.
 */
class IgnEarthquakePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, IgnEarthquake $model): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, IgnEarthquake $model): bool
    {
        return false;
    }

    public function delete(User $user, IgnEarthquake $model): bool
    {
        return false;
    }

    public function deleteAny(User $user): bool
    {
        return false;
    }
}
