<?php

declare(strict_types=1);

namespace Tests\Feature\Commands;

use App\Enums\UserRoleEnum;
use App\Filament\Admin\Resources\ApiTokens\Pages\CreateApiToken;
use App\Models\ApiToken;
use App\Models\User;
use App\Support\Auth\TokenAbilities;
use Database\Seeders\RolesTableSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Test;
use ReflectionMethod;
use Tests\TestCase;

/**
 * Pruebas del comando CLI `api:token:create` para emisión segura de tokens administrativos.
 */
class CreateApiTokenCommandTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        (new RolesTableSeeder)->run();
    }

    private function createUserWithRole(int $roleId, string $email, bool $isActive = true): User
    {
        $user = User::factory()->create(['email' => $email]);
        $user->forceFill(['role_id' => $roleId, 'is_active' => $isActive])->save();

        return $user->fresh();
    }

    #[Test]
    public function creates_content_write_token_for_active_superadmin_and_admin(): void
    {
        $superAdmin = $this->createUserWithRole(UserRoleEnum::SuperAdmin->value, 'super@raupulus.dev');
        $admin = $this->createUserWithRole(UserRoleEnum::Admin->value, 'admin@raupulus.dev');

        $this->artisan('api:token:create', [
            'email' => 'super@raupulus.dev',
            'name' => 'agente-blog',
        ])->assertExitCode(0);

        $token = ApiToken::query()->where('tokenable_id', $superAdmin->id)->first();
        $this->assertNotNull($token);
        $this->assertSame('agente-blog', $token->name);
        $this->assertSame([TokenAbilities::CONTENT_WRITE], $token->abilities);
        $this->assertNull($token->expires_at);

        $this->artisan('api:token:create', [
            'email' => 'admin@raupulus.dev',
            'name' => 'agente-temporal',
            '--abilities' => 'content:write',
            '--expires-days' => '30',
        ])->assertExitCode(0);

        $expiringToken = ApiToken::query()->where('tokenable_id', $admin->id)->first();
        $this->assertNotNull($expiringToken);
        $this->assertNotNull($expiringToken->expires_at);
    }

    #[Test]
    public function rejects_non_admin_inactive_deleted_or_missing_users(): void
    {
        $this->createUserWithRole(UserRoleEnum::User->value, 'user@raupulus.dev');
        $this->createUserWithRole(UserRoleEnum::Editor->value, 'editor@raupulus.dev');
        $this->createUserWithRole(UserRoleEnum::Admin->value, 'inactive@raupulus.dev', isActive: false);
        $deletedAdmin = $this->createUserWithRole(UserRoleEnum::Admin->value, 'deleted@raupulus.dev');
        $deletedAdmin->delete();

        foreach (['user@raupulus.dev', 'editor@raupulus.dev', 'inactive@raupulus.dev', 'deleted@raupulus.dev', 'missing@raupulus.dev'] as $email) {
            $this->artisan('api:token:create', [
                'email' => $email,
                'name' => 'token-rechazado',
            ])->assertExitCode(1);
        }

        $this->assertSame(0, ApiToken::query()->count());
    }

    #[Test]
    public function rejects_wildcard_session_iot_abilities_and_invalid_expiration(): void
    {
        $this->createUserWithRole(UserRoleEnum::SuperAdmin->value, 'super@raupulus.dev');

        foreach (['*', 'session', 'hardware:write', 'content:write,*', ''] as $abilities) {
            $this->artisan('api:token:create', [
                'email' => 'super@raupulus.dev',
                'name' => 'token-invalido',
                '--abilities' => $abilities,
            ])->assertExitCode(1);
        }

        foreach (['0', '-5', 'abc'] as $badDays) {
            $this->artisan('api:token:create', [
                'email' => 'super@raupulus.dev',
                'name' => 'token-invalido',
                '--expires-days' => $badDays,
            ])->assertExitCode(1);
        }

        $this->artisan('api:token:create', [
            'email' => 'super@raupulus.dev',
            'name' => '   ',
        ])->assertExitCode(1);

        $this->assertSame(0, ApiToken::query()->count());
    }

    #[Test]
    public function filament_create_api_token_page_issues_content_ingestion_token_and_enforces_boundaries(): void
    {
        $superAdmin = $this->createUserWithRole(UserRoleEnum::SuperAdmin->value, 'super@raupulus.dev');
        $admin = $this->createUserWithRole(UserRoleEnum::Admin->value, 'admin@raupulus.dev');
        $editor = $this->createUserWithRole(UserRoleEnum::Editor->value, 'editor@raupulus.dev');

        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $page = new CreateApiToken;
        $method = new ReflectionMethod($page, 'handleRecordCreation');

        // SuperAdmin emite token content:write para Admin.
        $this->actingAs($superAdmin);
        $created = $method->invoke($page, [
            'token_type' => 'content_ingestion',
            'tokenable_id' => $admin->id,
            'name' => 'Token Panel Ingesta',
            'abilities' => [TokenAbilities::CONTENT_WRITE],
            'expires_at' => null,
        ]);

        $this->assertInstanceOf(ApiToken::class, $created);
        $this->assertSame([TokenAbilities::CONTENT_WRITE], $created->abilities);
        $this->assertSame((int) $admin->id, (int) $created->tokenable_id);

        // No permite emitir token content:write para un Editor.
        try {
            $method->invoke($page, [
                'token_type' => 'content_ingestion',
                'tokenable_id' => $editor->id,
                'name' => 'No permitido',
                'abilities' => [TokenAbilities::CONTENT_WRITE],
            ]);
            $this->fail('Debía rechazar emitir un token de ingesta para un Editor.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('tokenable_id', $e->errors());
        }

        // Un Admin no puede emitir token de ingesta para un SuperAdmin.
        $this->actingAs($admin);
        try {
            $method->invoke($page, [
                'token_type' => 'content_ingestion',
                'tokenable_id' => $superAdmin->id,
                'name' => 'Escalada prohibida',
                'abilities' => [TokenAbilities::CONTENT_WRITE],
            ]);
            $this->fail('Debía impedir que un Admin emitiera un token para un SuperAdmin.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('tokenable_id', $e->errors());
        }
    }

    #[Test]
    public function filament_create_api_token_livewire_toggles_token_type_resets_non_admin_user_and_enforces_boundaries(): void
    {
        $superAdmin = $this->createUserWithRole(UserRoleEnum::SuperAdmin->value, 'super-lw@raupulus.dev');
        $admin = $this->createUserWithRole(UserRoleEnum::Admin->value, 'admin-lw@raupulus.dev');
        $editor = $this->createUserWithRole(UserRoleEnum::Editor->value, 'editor-lw@raupulus.dev');

        Filament::setCurrentPanel(Filament::getPanel('admin'));

        // Como SuperAdmin: seleccionar un Editor en modo dispositivo y cambiar a ingesta
        // debe limpiar tokenable_id, fijar abilities=['content:write'], ocultar device_id y crear el token.
        $this->actingAs($superAdmin);

        Livewire::test(CreateApiToken::class)
            ->fillForm([
                'token_type' => 'device',
                'tokenable_id' => $editor->id,
            ])
            ->set('data.token_type', 'content_ingestion')
            ->assertSchemaStateSet([
                'token_type' => 'content_ingestion',
                'tokenable_id' => null,
                'device_id' => null,
                'abilities' => [TokenAbilities::CONTENT_WRITE],
            ])
            ->assertFormFieldIsHidden('device_id')
            ->fillForm([
                'tokenable_id' => $admin->id,
                'name' => 'Token Livewire Ingesta',
                'abilities' => [TokenAbilities::CONTENT_WRITE],
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('personal_access_tokens', [
            'tokenable_id' => $admin->id,
            'name' => 'Token Livewire Ingesta',
        ]);

        // Como Admin: intentar emitir token de ingesta para un SuperAdmin falla la validación del formulario.
        $this->actingAs($admin);

        Livewire::test(CreateApiToken::class)
            ->set('data.token_type', 'content_ingestion')
            ->fillForm([
                'tokenable_id' => $superAdmin->id,
                'name' => 'Intento escalada Livewire',
                'abilities' => [TokenAbilities::CONTENT_WRITE],
            ])
            ->call('create')
            ->assertHasFormErrors(['tokenable_id']);
    }
}
