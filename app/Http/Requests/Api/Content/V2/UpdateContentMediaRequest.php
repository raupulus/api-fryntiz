<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\Content\V2;

use App\Http\Requests\Api\BaseFormRequest;

/**
 * FormRequest para actualizar metadatos (`alt`, `title`) en `PATCH /api/v2/content/media/{file}`.
 */
class UpdateContentMediaRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'alt' => ['nullable', 'string', 'max:511'],
            'title' => ['nullable', 'string', 'max:511'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'alt.max' => 'El texto alternativo no puede superar los 511 caracteres.',
            'title.max' => 'El título del archivo no puede superar los 511 caracteres.',
        ];
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public function bodyParameters(): array
    {
        return [
            'alt' => [
                'description' => 'Nuevo texto alternativo accesible del archivo (máx. 511 caracteres; `null` se guarda como `""`).',
                'example' => 'Esquema de antena exterior actualizado',
            ],
            'title' => [
                'description' => 'Nuevo título descriptivo del archivo (máx. 511 caracteres; `null` se guarda como `""`).',
                'example' => 'Antena exterior 868 MHz',
            ],
        ];
    }
}
