<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\ApiTokens\Pages;

use App\Filament\Admin\Resources\ApiTokens\ApiTokenResource;
use App\Models\Hardware\HardwareDevice;
use App\Models\User;
use App\Services\Hardware\DeviceTokenService;
use App\Support\Auth\TokenAbilities;
use Carbon\Carbon;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

class CreateApiToken extends CreateRecord
{
    protected static string $resource = ApiTokenResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // No creamos via Eloquent normal — usamos Sanctum createToken
        $this->plainTextToken = null;

        return $data;
    }

    protected function handleRecordCreation(array $data): Model
    {
        $actor = auth()->user();
        $expiresAt = ! empty($data['expires_at']) ? Carbon::parse($data['expires_at']) : null;
        $tokenType = (string) ($data['token_type'] ?? 'device');

        if ($tokenType === 'content_ingestion') {
            $targetUser = User::query()->findOrFail((int) $data['tokenable_id']);

            if (! $targetUser->is_active || $targetUser->trashed()) {
                throw ValidationException::withMessages([
                    'tokenable_id' => 'El usuario seleccionado está inactivo o eliminado.',
                ]);
            }

            if (! $targetUser->isAdmin()) {
                throw ValidationException::withMessages([
                    'tokenable_id' => 'Los tokens de ingesta de contenidos sólo pueden emitirse para usuarios con rol Administrador o Super Administrador.',
                ]);
            }

            if ($targetUser->isSuperAdmin() && $actor?->isSuperAdmin() !== true) {
                throw ValidationException::withMessages([
                    'tokenable_id' => 'Sólo un Super Administrador puede emitir tokens para un Super Administrador.',
                ]);
            }

            $requestedAbilities = array_values(array_unique(array_filter(
                array_map('strval', (array) ($data['abilities'] ?? [TokenAbilities::CONTENT_WRITE]))
            )));

            $allowed = array_keys(TokenAbilities::ADMIN_ABILITIES);
            $invalid = array_values(array_diff($requestedAbilities, $allowed));

            if ($requestedAbilities === [] || $invalid !== []) {
                throw ValidationException::withMessages([
                    'abilities' => 'Los permisos seleccionados no son válidos para un token de ingesta de contenidos.',
                ]);
            }

            $token = $targetUser->createToken((string) $data['name'], $requestedAbilities, $expiresAt);
            $this->plainTextToken = $token->plainTextToken;

            return $token->accessToken;
        }

        // Se emite por `DeviceTokenService`, que es la única fuente de emisión
        // de tokens de dispositivo: valida que las abilities están en el
        // catálogo, comprueba el propietario y añade "device:{id}". Antes esta
        // página llamaba a `createToken()` a pelo con "*" por defecto.
        $device = HardwareDevice::query()->with('user')->findOrFail($data['device_id']);

        if ((int) $device->user_id !== (int) $data['tokenable_id']) {
            throw ValidationException::withMessages([
                'device_id' => 'El dispositivo elegido no pertenece al usuario seleccionado.',
            ]);
        }

        if ($device->user?->isSuperAdmin() && $actor?->isSuperAdmin() !== true) {
            throw ValidationException::withMessages([
                'tokenable_id' => 'Sólo un Super Administrador puede emitir tokens para un Super Administrador.',
            ]);
        }

        $token = app(DeviceTokenService::class)->issue($device, $data['abilities'] ?? [], $expiresAt, $actor);

        // El nombre que escribió el administrador manda sobre el que pone el
        // servicio, para poder distinguir dos tokens del mismo cacharro.
        if (! empty($data['name'])) {
            $token->accessToken->forceFill(['name' => $data['name']])->save();
        }

        $this->plainTextToken = $token->plainTextToken;

        return $token->accessToken;
    }

    protected ?string $plainTextToken = null;

    protected function getCreatedNotification(): ?Notification
    {
        if ($this->plainTextToken) {
            return Notification::make()
                ->title('Token creado — cópialo ahora')
                ->body($this->plainTextToken)
                ->persistent()
                ->success();
        }

        return Notification::make()
            ->title('Token creado')
            ->success();
    }
}
