<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Ign\IgnEarthquakes;

use App\Enums\IgnEarthquakeAlertLevelEnum;
use App\Filament\Admin\Resources\Ign\IgnEarthquakes\Pages\ListIgnEarthquakes;
use App\Models\Ign\IgnEarthquake;
use App\Policies\IgnEarthquakePolicy;
use App\Support\WeatherStation\SpanishProvinceCatalog;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

/**
 * Recurso de solo lectura para terremotos sincronizados desde el Instituto
 * Geográfico Nacional (IGN). `ign:sync-earthquakes` es el único proceso que
 * escribe aquí — ver {@see IgnEarthquakePolicy}.
 */
class IgnEarthquakeResource extends Resource
{
    protected static ?string $model = IgnEarthquake::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSignal;

    protected static string|\UnitEnum|null $navigationGroup = 'Módulos';

    // Debajo de AEMET (80) y GDACS (81).
    protected static ?int $navigationSort = 82;

    protected static ?string $navigationLabel = 'Terremotos IGN';

    protected static ?string $modelLabel = 'Terremoto IGN';

    protected static ?string $pluralModelLabel = 'Terremotos IGN';

    protected static ?string $recordTitleAttribute = 'event_id';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Resumen sísmico')
                ->columns(3)
                ->schema([
                    TextInput::make('event_id')->label('ID IGN (evid)'),
                    TextInput::make('alert_level')
                        ->label('Nivel de alerta')
                        ->formatStateUsing(fn (IgnEarthquakeAlertLevelEnum|string|null $state): string => match (true) {
                            $state instanceof IgnEarthquakeAlertLevelEnum => $state->label(),
                            is_string($state) => IgnEarthquakeAlertLevelEnum::tryFrom($state)?->label() ?? $state,
                            default => '',
                        }),
                    TextInput::make('magnitude')
                        ->label('Magnitud')
                        ->formatStateUsing(fn (mixed $state, ?IgnEarthquake $record): string => is_numeric($state)
                            ? trim(number_format((float) $state, 1).' '.($record !== null ? (string) ($record->magnitude_type ?? '') : ''))
                            : ''),
                    TextInput::make('location_raw')->label('Localización IGN')->columnSpan(2),
                    TextInput::make('depth_km')
                        ->label('Profundidad')
                        ->formatStateUsing(fn (mixed $state): string => is_numeric($state) ? number_format((float) $state, 1).' km' : 'Sin dato'),
                    TextInput::make('max_intensity')
                        ->label('Intensidad máxima (EMS)')
                        ->formatStateUsing(fn (?string $state): string => $state !== null && $state !== '' ? $state : 'No percibido'),
                    TextInput::make('is_offshore')
                        ->label('Ámbito')
                        ->formatStateUsing(fn (?bool $state): string => $state ? 'Marítimo' : 'Terrestre'),
                    TextInput::make('source')->label('Fuente'),
                ])->columnSpanFull(),

            Section::make('Ubicación y provincias afectadas')
                ->columns(2)
                ->schema([
                    TextInput::make('province_name')
                        ->label('Provincia del epicentro')
                        ->formatStateUsing(fn (?string $state): string => $state ?? 'Zona marítima'),
                    TextInput::make('affected_province_codes')
                        ->label('Provincias afectadas')
                        ->formatStateUsing(fn (mixed $state, ?IgnEarthquake $record): string => $record !== null
                            ? implode(', ', $record->affectedProvinceNames())
                            : ''),
                    TextInput::make('lat')->label('Latitud'),
                    TextInput::make('lon')->label('Longitud'),
                ])->columnSpanFull(),

            Section::make('Fechas y referencia')
                ->columns(2)
                ->schema([
                    TextInput::make('occurred_at')->label('Fecha de origen (UTC)'),
                    TextInput::make('last_synced_at')->label('Última sincronización (UTC)'),
                    TextInput::make('detail_url')->label('Ficha oficial en ign.es')->columnSpanFull(),
                ])->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        $provinceOptions = [];
        foreach (SpanishProvinceCatalog::allowedProvinces() as $province) {
            $provinceOptions[$province['code']] = $province['name'];
        }

        return $table
            ->defaultSort('occurred_at', 'desc')
            ->columns([
                TextColumn::make('alert_level')
                    ->label('Alerta')
                    ->badge()
                    ->formatStateUsing(fn (IgnEarthquakeAlertLevelEnum $state): string => $state->label())
                    ->color(fn (IgnEarthquakeAlertLevelEnum $state): string => $state->color())
                    ->sortable(),
                TextColumn::make('magnitude')
                    ->label('Magnitud')
                    ->numeric(decimalPlaces: 1)
                    ->description(fn (IgnEarthquake $record): ?string => $record->magnitude_type)
                    ->sortable(),
                TextColumn::make('location_raw')
                    ->label('Localización')
                    ->searchable()
                    ->wrap(),
                TextColumn::make('affected_province_codes')
                    ->label('Provincias')
                    ->state(fn (IgnEarthquake $record): string => implode(', ', $record->affectedProvinceNames()))
                    ->wrap(),
                TextColumn::make('depth_km')
                    ->label('Prof.')
                    ->numeric(decimalPlaces: 1)
                    ->suffix(' km')
                    ->placeholder('—')
                    ->sortable(),
                TextColumn::make('max_intensity')
                    ->label('EMS')
                    ->placeholder('—')
                    ->toggleable(),
                IconColumn::make('is_offshore')
                    ->label('Marítimo')
                    ->boolean()
                    ->toggleable(),
                TextColumn::make('occurred_at')
                    ->label('Fecha')
                    ->dateTime('d/m/Y H:i:s', timezone: (string) config('app.display_timezone', 'Europe/Madrid'))
                    ->sortable(),
                TextColumn::make('event_id')
                    ->label('ID IGN')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('alert_level')
                    ->label('Nivel de alerta')
                    ->options(array_combine(
                        array_map(static fn (IgnEarthquakeAlertLevelEnum $c): string => $c->value, IgnEarthquakeAlertLevelEnum::cases()),
                        array_map(static fn (IgnEarthquakeAlertLevelEnum $c): string => $c->label(), IgnEarthquakeAlertLevelEnum::cases()),
                    )),
                SelectFilter::make('province')
                    ->label('Provincia afectada')
                    ->options($provinceOptions)
                    ->query(function (Builder $query, array $data): Builder {
                        $value = $data['value'] ?? null;
                        if (! is_string($value) || $value === '') {
                            return $query;
                        }

                        return $query->whereJsonContains('affected_province_codes', $value);
                    }),
                TernaryFilter::make('is_offshore')->label('Marítimo'),
                TernaryFilter::make('is_felt')->label('Percibido'),
            ])
            ->recordActions([
                ViewAction::make(),
                Action::make('ign_detail')
                    ->label('IGN')
                    ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                    ->url(fn (IgnEarthquake $record): string => $record->detail_url)
                    ->openUrlInNewTab(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListIgnEarthquakes::route('/'),
        ];
    }
}
