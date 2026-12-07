<?php

declare(strict_types=1);

namespace App\Contracts;

use App\DTOs\ContentEntryData;
use App\Models\Content\Content;
use App\Models\Platform;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

/**
 * Contrato que debe implementar cualquier manejador de colección
 * registrable en el sistema de ingesta de contenidos de la API V2.
 */
interface ContentCollectionHandler
{
    /**
     * Clave canónica de la colección en la API (p. ej. 'blog', 'pages', 'projects').
     */
    public function key(): string;

    /**
     * Nombre legible de la colección para descubrimiento y documentación.
     */
    public function label(): string;

    /**
     * Slug del tipo en `content_available_types` asociado a esta colección.
     */
    public function typeSlug(): string;

    /**
     * Alias aceptados además de la clave principal (p. ej. ['posts']).
     *
     * @return list<string>
     */
    public function aliases(): array;

    /**
     * Reglas de validación adicionales específicas del bloque `extra`.
     *
     * @return array<string, mixed>
     */
    public function extraRules(bool $isPatch): array;

    /**
     * Busca una entrada existente por plataforma y slug (incluyendo borradores e inactivas).
     */
    public function findBySlug(Platform $platform, string $slug): ?Content;

    /**
     * Comprueba si el slug ya existe en la plataforma (incluyendo registros en papelera
     * y cualquier tipo de contenido, por la restricción de unicidad por plataforma).
     */
    public function slugExistsInPlatform(Platform $platform, string $slug): bool;

    /**
     * Lista de forma paginada las entradas de la colección para la plataforma indicada,
     * respetando la frontera de permisos Admin vs SuperAdmin.
     *
     * @param  array{status?: string|null, locale?: string|null, updated_since?: Carbon|null, q?: string|null, per_page?: int}  $filters
     * @return LengthAwarePaginator<int, Content>
     */
    public function paginate(Platform $platform, User $actor, array $filters): LengthAwarePaginator;

    /**
     * Serializa un resumen compacto de entrada para sincronización remota.
     *
     * @return array<string, mixed>
     */
    public function toSummaryArray(Content $record, Request $request): array;

    /**
     * Crea una nueva entrada en la plataforma indicada a partir del DTO validado.
     */
    public function create(Platform $platform, ContentEntryData $data, User $actor): Content;

    /**
     * Actualiza una entrada existente (PUT completo o PATCH parcial).
     */
    public function update(Content $record, ContentEntryData $data, User $actor, bool $isPatch): Content;

    /**
     * Elimina lógicamente la entrada indicada (`SoftDeletes`).
     */
    public function delete(Content $record): void;

    /**
     * Serializa el modelo en la estructura normalizada del contrato de respuesta.
     *
     * @return array<string, mixed>
     */
    public function toResponseArray(Content $record, Request $request): array;
}
