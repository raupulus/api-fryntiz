<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\Content\V2;

use App\Http\Requests\Api\BaseFormRequest;
use App\Models\File;

/**
 * FormRequest para sustituir los píxeles de una imagen existente en `POST /api/v2/content/media/{file}/replace`.
 */
class ReplaceContentMediaRequest extends BaseFormRequest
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
            'file' => [
                'required',
                'file',
                'max:'.(int) (File::MAX_FILE_SIZE / 1024),
                'mimetypes:'.implode(',', array_merge(File::WEBP_CONVERTIBLE_MIMES, File::IMAGICK_ONLY_MIMES)),
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'file.required' => 'El archivo de reemplazo es obligatorio.',
            'file.file' => 'El campo file debe ser una imagen válida.',
            'file.max' => 'La imagen supera el tamaño máximo permitido de 20 MB.',
            'file.mimetypes' => 'Solo se admiten imágenes convertibles a WebP (JPEG, PNG, WebP, BMP, HEIC/HEIF/AVIF).',
        ];
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public function bodyParameters(): array
    {
        return [
            'file' => [
                'description' => 'Nueva imagen binaria (`multipart/form-data`, máx. 20 MB; JPEG, PNG, WebP, BMP o HEIC/HEIF/AVIF vía Imagick) que sustituye al original manteniendo el mismo `id` y URLs.',
            ],
        ];
    }
}
