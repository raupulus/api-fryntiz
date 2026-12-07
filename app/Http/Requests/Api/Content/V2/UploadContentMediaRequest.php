<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\Content\V2;

use App\Http\Requests\Api\BaseFormRequest;
use App\Models\File;

/**
 * FormRequest para la subida de archivos multimedia en `POST /api/v2/content/media`.
 */
class UploadContentMediaRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (! $this->has('is_private')) {
            return;
        }

        $raw = $this->input('is_private');

        if (is_string($raw)) {
            $lower = strtolower(trim($raw));
            if ($lower === '') {
                $this->merge(['is_private' => null]);
            } elseif (in_array($lower, ['true', '1'], true)) {
                $this->merge(['is_private' => true]);
            } elseif (in_array($lower, ['false', '0'], true)) {
                $this->merge(['is_private' => false]);
            }
        }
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
                'mimetypes:'.implode(',', File::SAFE_MIMES),
            ],
            'module' => ['nullable', 'string', 'max:64', 'regex:/^[a-z0-9_-]+$/'],
            'alt' => ['nullable', 'string', 'max:511'],
            'title' => ['nullable', 'string', 'max:511'],
            'is_private' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'file.required' => 'El archivo es obligatorio.',
            'file.file' => 'El campo file debe ser un archivo válido.',
            'file.max' => 'El archivo supera el tamaño máximo permitido de 20 MB.',
            'file.mimetypes' => 'El tipo de archivo no está permitido (solo imágenes seguras o PDF).',
            'module.regex' => 'El módulo solo puede contener letras minúsculas, números, guiones y guiones bajos.',
            'is_private.boolean' => 'El campo is_private debe ser booleano (true/false o 1/0).',
        ];
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public function bodyParameters(): array
    {
        return [
            'file' => [
                'description' => 'Archivo binario (`multipart/form-data`, máx. 20 MB). Acepta JPEG, PNG, GIF, WebP, BMP, HEIC/HEIF/AVIF (con Imagick) o PDF. Las imágenes convertibles pasan a WebP sin EXIF y generan hasta 5 miniaturas; GIF y PDF se guardan sin miniaturas WebP.',
            ],
            'module' => [
                'description' => 'Subcarpeta lógica de destino en `files` (`[a-z0-9_-]+`, máx. 64 caracteres). Por defecto `content`.',
                'example' => 'content',
            ],
            'alt' => [
                'description' => 'Texto alternativo accesible de la imagen (máx. 511 caracteres; `null` se guarda como cadena vacía `""`).',
                'example' => 'Diagrama de antena LoRa',
            ],
            'title' => [
                'description' => 'Título descriptivo opcional del archivo (máx. 511 caracteres; `null` se guarda como cadena vacía `""`).',
                'example' => 'Esquema RF 868 MHz',
            ],
            'is_private' => [
                'description' => 'Si es `true`, almacena el archivo en el espacio privado protegido por `FilePolicy`. Acepta `"true"`, `"false"`, `"1"`, `"0"`. Por defecto `false`.',
                'example' => false,
            ],
        ];
    }
}
