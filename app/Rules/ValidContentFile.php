<?php

declare(strict_types=1);

namespace App\Rules;

use App\Models\File;
use App\Models\User;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Regla de validación para referencias `file_id` en el contrato de ingesta:
 * verifica existencia en BD, autorización vía `FilePolicy` si el archivo es privado,
 * tipo imagen opcional y presencia física en disco.
 */
class ValidContentFile implements ValidationRule
{
    /**
     * @param  array<int, File>  $preloadedFiles
     */
    public function __construct(
        private readonly ?User $actor,
        private readonly bool $requireImage = false,
        private readonly array $preloadedFiles = [],
    ) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_int($value) && ! (is_string($value) && ctype_digit($value))) {
            $fail(__('api.validation_file_not_found'));

            return;
        }

        $fileId = (int) $value;
        $file = $this->preloadedFiles[$fileId] ?? File::query()->with(['user:id,role_id', 'fileType'])->find($fileId);

        if (! $file instanceof File) {
            $fail(__('api.validation_file_not_found'));

            return;
        }

        if ($file->is_private && ($this->actor === null || ! $this->actor->can('view', $file))) {
            $fail(__('api.validation_file_forbidden'));

            return;
        }

        if ($this->requireImage && $file->fileType?->type !== 'image') {
            $fail(__('api.validation_file_must_be_image'));

            return;
        }

        $absolutePath = $file->storage_path_file;
        if ($absolutePath === '' || ! is_file($absolutePath)) {
            $fail(__('api.validation_file_missing_on_disk'));
        }
    }
}
