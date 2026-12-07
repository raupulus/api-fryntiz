<?php

declare(strict_types=1);

namespace App\Console\Commands\Auth;

use App\Models\User;
use App\Support\Auth\TokenAbilities;
use Illuminate\Console\Command;

/**
 * Comando Artisan para emitir tokens Sanctum administrativos desde consola
 * (p. ej. `content:write` para la API V2 de ingesta de contenidos).
 *
 * Exige que el usuario exista, esté activo, no esté eliminado lógicamente y tenga
 * rol de administración (`SuperAdmin` o `Admin`). Rechaza el comodín `*`, `session`
 * y cualquier ability fuera de {@see TokenAbilities::ADMIN_ABILITIES}.
 */
class CreateApiTokenCommand extends Command
{
    /** @var string */
    protected $signature = 'api:token:create
        {email : Correo electrónico del usuario administrador propietario del token}
        {name : Nombre descriptivo del token}
        {--abilities=content:write : Lista separada por comas de alcances administrativos (content:write)}
        {--expires-days= : Días hasta expiración opcional}';

    /** @var string */
    protected $description = 'Emite un token Sanctum administrativo (content:write) validando estado activo y rol Admin/SuperAdmin';

    public function handle(): int
    {
        $email = mb_strtolower(trim((string) $this->argument('email')));
        $name = trim((string) $this->argument('name'));
        $rawAbilities = (string) $this->option('abilities');
        $expiresDays = $this->option('expires-days');

        if ($name === '') {
            $this->error('El nombre del token es obligatorio.');

            return self::FAILURE;
        }

        if (mb_strlen($name) > 255) {
            $this->error('El nombre del token no puede superar los 255 caracteres.');

            return self::FAILURE;
        }

        $user = User::withTrashed()
            ->whereRaw('LOWER(email) = ?', [$email])
            ->first();

        if (! $user instanceof User) {
            $this->error("No existe ningún usuario con el correo {$email}.");

            return self::FAILURE;
        }

        if (! $user->is_active || $user->trashed()) {
            $this->error('El usuario está inactivo o eliminado y no puede emitir tokens.');

            return self::FAILURE;
        }

        if (! $user->isAdmin()) {
            $this->error('Solo los usuarios con rol Administrador o Super Administrador pueden emitir tokens administrativos.');

            return self::FAILURE;
        }

        $requested = array_values(array_unique(array_filter(
            array_map('trim', explode(',', $rawAbilities)),
            static fn (string $value): bool => $value !== ''
        )));

        if ($requested === []) {
            $this->error('Debes especificar al menos un alcance válido.');

            return self::FAILURE;
        }

        $allowed = array_keys(TokenAbilities::ADMIN_ABILITIES);
        $invalid = array_values(array_diff($requested, $allowed));

        if ($invalid !== []) {
            $this->error('Alcances no permitidos: '.implode(', ', $invalid).'. Permitidos: '.implode(', ', $allowed).'.');

            return self::FAILURE;
        }

        $expiresAt = null;
        if ($expiresDays !== null && $expiresDays !== '') {
            $rawDays = trim((string) $expiresDays);
            if (! ctype_digit($rawDays) || (int) $rawDays < 1) {
                $this->error('El parámetro --expires-days debe ser un entero positivo.');

                return self::FAILURE;
            }

            $expiresAt = now()->addDays((int) $rawDays);
        }

        $token = $user->createToken($name, $requested, $expiresAt);

        $this->info('Token administrativo creado correctamente. Cópialo ahora, no volverá a mostrarse:');
        $this->line($token->plainTextToken);

        return self::SUCCESS;
    }
}
