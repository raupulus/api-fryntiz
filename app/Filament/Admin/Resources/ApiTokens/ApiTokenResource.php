<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\ApiTokens;

use App\Enums\UserRoleEnum;
use App\Filament\Admin\Resources\ApiTokens\Pages\CreateApiToken;
use App\Filament\Admin\Resources\ApiTokens\Pages\ListApiTokens;
use App\Models\ApiToken;
use App\Models\Hardware\HardwareDevice;
use App\Models\User;
use App\Policies\ApiTokenPolicy;
use App\Support\Auth\TokenAbilities;
use BackedEnum;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class ApiTokenResource extends Resource
{
    protected static ?string $model = ApiToken::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedKey;

    protected static string|\UnitEnum|null $navigationGroup = 'Sistema';

    protected static ?int $navigationSort = 20;

    protected static ?string $modelLabel = 'Token de API';

    protected static ?string $pluralModelLabel = 'Tokens de API';

    protected static ?string $navigationLabel = 'Tokens de API';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Nuevo token')->columns(1)->visibleOn('create')->schema([
                Radio::make('token_type')
                    ->label('Tipo de token')
                    ->options([
                        'device' => 'Dispositivo IoT',
                        'content_ingestion' => 'Ingesta de contenidos (content:write)',
                    ])
                    ->descriptions([
                        'device' => 'Ligado a un dispositivo hardware concreto con abilities de módulo.',
                        'content_ingestion' => 'Token administrativo para gestionar contenidos y medios vía API V2 (/api/v2/content/*). Requiere usuario Admin o SuperAdmin.',
                    ])
                    ->default('device')
                    ->live()
                    ->afterStateUpdated(function ($state, $set, $get): void {
                        if ($state === 'content_ingestion') {
                            $set('device_id', null);
                            $set('abilities', [TokenAbilities::CONTENT_WRITE]);

                            $selectedUserId = $get('tokenable_id');
                            if ($selectedUserId !== null && ! in_array((int) $selectedUserId, static::manageableAdminUsers()->pluck('id')->map(static fn ($id): int => (int) $id)->all(), true)) {
                                $set('tokenable_id', null);
                            }
                        } else {
                            $set('abilities', []);
                        }
                    })
                    ->required()
                    ->columnSpanFull(),
                Select::make('tokenable_id')
                    ->label('Usuario')
                    // Un Admin no emite tokens a nombre de un SuperAdmin: sería
                    // fabricarse su identidad, que es la escalada que
                    // `UserRoleEnum::assignableRoles()` impide en los roles.
                    ->options(fn ($get) => ($get('token_type') ?? 'device') === 'content_ingestion'
                        ? static::manageableAdminUsers()->pluck('name', 'id')
                        : static::manageableUsers()->pluck('name', 'id'))
                    ->in(fn ($get) => ($get('token_type') ?? 'device') === 'content_ingestion'
                        ? static::manageableAdminUsers()->pluck('id')->all()
                        : static::manageableUsers()->pluck('id')->all())
                    ->live()
                    ->searchable()->required()->columnSpanFull(),
                Hidden::make('tokenable_type')->default(User::class),
                TextInput::make('name')->required()->maxLength(255)
                    ->helperText('Identifica el contexto donde se usará el token.')
                    ->label('Nombre del token')->columnSpanFull(),
                // Las opciones salen del catálogo real de abilities. Antes eran
                // una lista escrita a mano con nombres inventados
                // ("weather:write", "content:read") que no exige ninguna ruta,
                // y venía marcado "*" por defecto: cada token emitido desde
                // aquí podía absolutamente todo.
                CheckboxList::make('abilities')
                    ->options(fn ($get) => ($get('token_type') ?? 'device') === 'content_ingestion'
                        ? TokenAbilities::ADMIN_ABILITIES
                        : TokenAbilities::MODULE_ABILITIES)
                    // Qué abre cada casilla, para no tener que adivinarlo:
                    // «Hardware escritura» no incluye las lecturas de energía.
                    ->descriptions(fn ($get) => ($get('token_type') ?? 'device') === 'content_ingestion'
                        ? TokenAbilities::ADMIN_ABILITY_HINTS
                        : TokenAbilities::MODULE_ABILITY_HINTS)
                    ->columns(2)
                    ->required()
                    ->label(fn ($get) => ($get('token_type') ?? 'device') === 'content_ingestion'
                        ? 'Permisos administrativos'
                        : 'Permisos de módulo')
                    ->helperText(fn ($get) => ($get('token_type') ?? 'device') === 'content_ingestion'
                        ? 'Los tokens de ingesta están aislados de los módulos IoT y nunca llevan comodín ni sesión.'
                        : 'No existe un permiso comodín. Marca sólo lo que el cacharro necesite escribir.')
                    ->columnSpanFull(),
                Select::make('device_id')
                    ->label('Ligar a un dispositivo')
                    ->options(fn ($get) => $get('tokenable_id')
                        ? HardwareDevice::query()
                            ->where('user_id', $get('tokenable_id'))
                            ->orderBy('name')
                            ->pluck('name', 'id')
                            ->all()
                        : [])
                    ->searchable()
                    ->visible(fn ($get): bool => ($get('token_type') ?? 'device') === 'device')
                    ->required(fn ($get): bool => ($get('token_type') ?? 'device') === 'device')
                    ->helperText('Añade la ability "device:{id}". Sin ella el token escribiría en cualquier dispositivo del mismo dueño.')
                    ->columnSpanFull(),
                DateTimePicker::make('expires_at')->seconds()
                    ->label('Expira el (opcional)')
                    ->helperText(fn ($get) => ($get('token_type') ?? 'device') === 'content_ingestion'
                        ? 'Opcional. Puedes fijar una fecha de caducidad para rotar el token del cliente/agente.'
                        : 'Los tokens de dispositivos IoT se dejan sin caducidad a propósito: no se sube a la montaña a reflashear un token. La seguridad la dan los permisos de arriba.')
                    ->columnSpanFull(),
            ])->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('ID')->sortable()->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('user_name')->label('Usuario')->searchable(),
                TextColumn::make('name')->searchable()->limit(40)->tooltip(fn (?string $state): ?string => $state)->label('Nombre'),
                TextColumn::make('abilities')->formatStateUsing(fn ($state) => is_array($state) ? implode(', ', $state) : (string) $state)
                    ->limit(40)->label('Scopes')->toggleable(),
                TextColumn::make('last_used_at')->dateTime('d/m/Y H:i')
                    ->placeholder('Nunca')->label('Último uso'),
                TextColumn::make('expires_at')->dateTime('d/m/Y H:i')
                    ->placeholder('No expira')
                    ->color(fn ($state) => $state && now()->gt($state) ? 'danger' : 'gray')
                    ->label('Expira'),
                TextColumn::make('created_at')->dateTime('d/m/Y')->sortable()->label('Creado'),
            ])
            ->filters([
                SelectFilter::make('tokenable_id')
                    ->options(fn () => static::manageableUsers()->pluck('name', 'id'))
                    ->label('Usuario'),
                Filter::make('expired')
                    ->query(fn ($q) => $q->whereNotNull('expires_at')->where('expires_at', '<', now()))
                    ->label('Expirados'),
                Filter::make('unused')
                    ->query(fn ($q) => $q->whereNull('last_used_at'))->label('Sin usar'),
            ])
            ->recordActions([
                DeleteAction::make()->label('Revocar'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->label('Revocar seleccionados'),
                    BulkAction::make('revoke_user')
                        ->icon('heroicon-o-shield-exclamation')->color('danger')
                        ->requiresConfirmation()
                        ->action(function ($records) {
                            $reachableUserIds = static::manageableUsers()->pluck('id');

                            $users = $records->pluck('tokenable_id')->unique()->intersect($reachableUserIds);

                            if ($users->isEmpty()) {
                                Notification::make()
                                    ->title('Ningún token alcanzable en la selección')
                                    ->warning()->send();

                                return;
                            }

                            ApiToken::whereIn('tokenable_id', $users)
                                ->where('tokenable_type', User::class)->delete();
                            Notification::make()->title('Tokens del usuario revocados')->success()->send();
                        })->label('Revocar TODOS del usuario'),
                ]),
            ])
            ->defaultSort('id', 'desc');
    }

    /**
     * Usuarios cuyos tokens puede gestionar quien está navegando.
     *
     * Mismo criterio que {@see ApiTokenPolicy}: un `Admin` llega
     * a todo menos a lo de un `SuperAdmin`.
     *
     * @return Collection<int, User>
     */
    protected static function manageableUsers(): Collection
    {
        $query = User::query()->orderBy('name');

        if (auth()->user()?->isSuperAdmin() !== true) {
            $query->where('role_id', '!=', UserRoleEnum::SuperAdmin->value);
        }

        return $query->get(['id', 'name']);
    }

    /**
     * Administradores activos a los que quien navega puede emitir un token de ingesta.
     *
     * Exige `is_active = true`, rol `Admin` o `SuperAdmin` y mantiene la frontera
     * `Admin` vs `SuperAdmin`.
     *
     * @return Collection<int, User>
     */
    protected static function manageableAdminUsers(): Collection
    {
        $query = User::query()
            ->where('is_active', true)
            ->whereIn('role_id', [
                UserRoleEnum::SuperAdmin->value,
                UserRoleEnum::Admin->value,
            ])
            ->orderBy('name');

        if (auth()->user()?->isSuperAdmin() !== true) {
            $query->where('role_id', '!=', UserRoleEnum::SuperAdmin->value);
        }

        return $query->get(['id', 'name']);
    }

    /**
     * La tabla no enseña lo que la policy no deja tocar.
     *
     * `viewAny()` decide si el recurso existe para ti; la tabla enseña lo que
     * devuelva esta consulta, fila a fila, sin pasar por `view()`. Sin este
     * filtro un `Admin` seguiría viendo listados los tokens de los `SuperAdmin`
     * —nombre, scopes y último uso— aunque no pudiera abrirlos.
     *
     * @return Builder<covariant \Illuminate\Database\Eloquent\Model>
     */
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        if (auth()->user()?->isSuperAdmin() === true) {
            return $query;
        }

        return $query->where(
            fn (Builder $q) => $q->where('tokenable_type', '!=', User::class)
                ->orWhereNotIn(
                    'tokenable_id',
                    User::query()->where('role_id', UserRoleEnum::SuperAdmin->value)->select('id')
                )
        );
    }

    public static function getPages(): array
    {
        return [
            'index' => ListApiTokens::route('/'),
            'create' => CreateApiToken::route('/create'),
        ];
    }
}
