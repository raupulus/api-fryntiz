<?php

declare(strict_types=1);

namespace App\Services\ContentIngestion;

use App\DTOs\ContentEntryData;
use App\Models\Category;
use App\Models\Platform;
use App\Models\PlatformCategory;
use App\Models\Tag;
use App\Models\Technology;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Resuelve categorías (principal, subcategoría y adicionales), etiquetas y tecnologías
 * buscando por `slug` o `LOWER(name)`, aplicando las políticas configurables (`create`|`ignore`),
 * preservando tildes al crear y sin reparentar jamás categorías raíz existentes.
 */
class TaxonomyResolver
{
    /**
     * Resuelve los IDs de categorías y subcategorías, asegurando los enlaces en `platform_categories`,
     * e identifica siempre la categoría principal (`$mainCategoryId`) para `Content::saveCategories()`.
     *
     * @return array{category_ids: list<int>, subcategory_ids: list<int>, main_category_id: int|null}
     */
    public function resolveCategories(Platform $platform, ContentEntryData $data): array
    {
        $policy = (string) config('content_ingestion.unknown_categories_policy', 'create');
        $allowCreate = $policy === 'create';

        $categoryIds = [];
        $subcategoryIds = [];
        $mainCategoryId = null;

        $primaryCategory = null;
        if ($data->category !== null && trim($data->category) !== '') {
            $primaryCategory = $this->findOrCreateCategory($data->category, null, $allowCreate);
            if ($primaryCategory !== null) {
                $this->ensurePlatformCategory($platform, $primaryCategory);
                $mainCategoryId = (int) $primaryCategory->id;
                if ($primaryCategory->parent_id === null) {
                    $categoryIds[] = (int) $primaryCategory->id;
                } else {
                    $subcategoryIds[] = (int) $primaryCategory->id;
                }
            }
        }

        if ($data->subcategory !== null && trim($data->subcategory) !== '') {
            $subCategory = $this->findOrCreateCategory(
                rawValue: $data->subcategory,
                parentId: $primaryCategory?->id,
                allowCreate: $allowCreate,
            );

            if ($subCategory !== null) {
                $this->ensurePlatformCategory($platform, $subCategory);
                $mainCategoryId ??= (int) $subCategory->id;

                if ($subCategory->parent_id === null) {
                    $categoryIds[] = (int) $subCategory->id;
                } else {
                    $subcategoryIds[] = (int) $subCategory->id;
                }
            }
        }

        foreach ($data->categories as $rawCategory) {
            if (trim($rawCategory) === '') {
                continue;
            }

            $category = $this->findOrCreateCategory($rawCategory, null, $allowCreate);
            if ($category === null) {
                continue;
            }

            $this->ensurePlatformCategory($platform, $category);
            $mainCategoryId ??= (int) $category->id;

            if ($category->parent_id === null) {
                $categoryIds[] = (int) $category->id;
            } else {
                $subcategoryIds[] = (int) $category->id;
            }
        }

        return [
            'category_ids' => array_values(array_unique($categoryIds)),
            'subcategory_ids' => array_values(array_unique($subcategoryIds)),
            'main_category_id' => $mainCategoryId,
        ];
    }

    /**
     * Resuelve los IDs de etiquetas (`tag` + `tags[]`).
     *
     * @return list<int>
     */
    public function resolveTags(ContentEntryData $data): array
    {
        $policy = (string) config('content_ingestion.unknown_tags_policy', 'create');
        $allowCreate = $policy === 'create';

        $tagIds = [];

        if ($data->tag !== null && trim($data->tag) !== '') {
            $primaryTag = $this->findOrCreateTag($data->tag, $allowCreate);
            if ($primaryTag !== null) {
                $tagIds[] = (int) $primaryTag->id;
            }
        }

        foreach ($data->tags as $rawTag) {
            if (trim($rawTag) === '') {
                continue;
            }

            $tag = $this->findOrCreateTag($rawTag, $allowCreate);
            if ($tag !== null) {
                $tagIds[] = (int) $tag->id;
            }
        }

        return array_values(array_unique($tagIds));
    }

    /**
     * Resuelve los IDs de tecnologías enviadas en `extra.technologies`.
     *
     * @param  list<string>  $rawTechnologies
     * @return list<int>
     */
    public function resolveTechnologies(array $rawTechnologies): array
    {
        $policy = (string) config('content_ingestion.unknown_technologies_policy', 'create');
        $allowCreate = $policy === 'create';

        $technologyIds = [];

        foreach ($rawTechnologies as $rawTech) {
            $trimmed = trim($rawTech);
            if ($trimmed === '') {
                continue;
            }

            $tech = $this->findOrCreateTechnology($trimmed, $allowCreate);
            if ($tech !== null) {
                $technologyIds[] = (int) $tech->id;
            }
        }

        return array_values(array_unique($technologyIds));
    }

    /**
     * Busca una categoría por `slug` o `LOWER(name)` sin reparentar categorías raíz existentes,
     * o la crea preservando tildes si la política lo permite.
     */
    private function findOrCreateCategory(string $rawValue, ?int $parentId, bool $allowCreate): ?Category
    {
        $trimmed = trim($rawValue);
        $slug = Str::slug($trimmed);

        if ($slug === '') {
            return null;
        }

        $existing = Category::query()
            ->where('slug', $slug)
            ->orWhereRaw('LOWER(name) = ?', [mb_strtolower($trimmed)])
            ->first();

        // Nunca reparentar una categoría ya existente (especialmente categorías raíz).
        if ($existing instanceof Category) {
            return $existing;
        }

        if (! $allowCreate) {
            return null;
        }

        $name = $this->formatLabel($trimmed);

        try {
            return DB::transaction(static fn (): Category => Category::query()->create([
                'parent_id' => $parentId,
                'name' => $name,
                'slug' => $slug,
                'color' => '#000000',
            ]));
        } catch (UniqueConstraintViolationException) {
            return Category::query()
                ->where('slug', $slug)
                ->orWhereRaw('LOWER(name) = ?', [mb_strtolower($name)])
                ->first();
        }
    }

    /**
     * Busca una etiqueta por `slug` o `LOWER(name)`, o la crea preservando tildes.
     */
    private function findOrCreateTag(string $rawValue, bool $allowCreate): ?Tag
    {
        $trimmed = trim($rawValue);
        $slug = Str::slug($trimmed);

        if ($slug === '') {
            return null;
        }

        $existing = Tag::query()
            ->where('slug', $slug)
            ->orWhereRaw('LOWER(name) = ?', [mb_strtolower($trimmed)])
            ->first();

        if ($existing instanceof Tag) {
            return $existing;
        }

        if (! $allowCreate) {
            return null;
        }

        $name = $this->formatLabel($trimmed);

        try {
            return DB::transaction(static fn (): Tag => Tag::query()->create([
                'name' => $name,
                'slug' => $slug,
                'color' => '#000000',
            ]));
        } catch (UniqueConstraintViolationException) {
            return Tag::query()
                ->where('slug', $slug)
                ->orWhereRaw('LOWER(name) = ?', [mb_strtolower($name)])
                ->first();
        }
    }

    /**
     * Busca una tecnología por `slug` o `LOWER(name)`, o la crea preservando tildes.
     */
    private function findOrCreateTechnology(string $rawValue, bool $allowCreate): ?Technology
    {
        $trimmed = trim($rawValue);
        $slug = Str::slug($trimmed);

        if ($slug === '') {
            return null;
        }

        $existing = Technology::query()
            ->where('slug', $slug)
            ->orWhereRaw('LOWER(name) = ?', [mb_strtolower($trimmed)])
            ->first();

        if ($existing instanceof Technology) {
            return $existing;
        }

        if (! $allowCreate) {
            return null;
        }

        $name = $this->formatLabel($trimmed);

        try {
            return DB::transaction(static fn (): Technology => Technology::query()->create([
                'name' => $name,
                'slug' => $slug,
                'color' => '#000000',
            ]));
        } catch (UniqueConstraintViolationException) {
            return Technology::query()
                ->where('slug', $slug)
                ->orWhereRaw('LOWER(name) = ?', [mb_strtolower($name)])
                ->first();
        }
    }

    /**
     * Garantiza el vínculo en `platform_categories` para que `Content::saveCategories()`
     * pueda asociar la categoría al contenido en la plataforma destino.
     */
    private function ensurePlatformCategory(Platform $platform, Category $category): void
    {
        PlatformCategory::query()->firstOrCreate([
            'platform_id' => $platform->id,
            'category_id' => $category->id,
        ]);
    }

    /**
     * Formatea una etiqueta legible preservando tildes, eñes y mayúsculas cuando ya
     * vienen en el valor original; solo convierte guiones en espacios si recibe un slug ASCII puro.
     */
    private function formatLabel(string $raw): string
    {
        $trimmed = trim($raw);

        if (preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)+$/', $trimmed) === 1) {
            $spaced = str_replace('-', ' ', $trimmed);

            return mb_strtoupper(mb_substr($spaced, 0, 1)).mb_substr($spaced, 1);
        }

        if ($trimmed === mb_strtolower($trimmed)) {
            return mb_strtoupper(mb_substr($trimmed, 0, 1)).mb_substr($trimmed, 1);
        }

        return $trimmed;
    }
}
