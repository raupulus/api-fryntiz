<?php

declare(strict_types=1);

namespace App\Http\Resources\V2\ContentIngestion;

use App\Models\File;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Resource V2 para archivos multimedia gestionados mediante la API de ingesta (`/api/v2/content/media*`).
 *
 * Requiere `fileType` (precargado en el modelo) y `thumbnails` cargados para cumplir
 * `Model::preventLazyLoading()`.
 *
 * @mixin File
 */
class ContentIngestionMediaResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $thumbnails = [];

        foreach (array_keys(File::$thumbnailsSizeWidth) as $key) {
            $thumb = $this->thumbnails->firstWhere('key', $key);
            if ($thumb !== null) {
                $thumbnails[$key] = $thumb->url;
            }
        }

        return [
            'id' => (int) $this->id,
            'module' => $this->module,
            'name' => $this->name,
            'original_name' => $this->original_name,
            'mime_type' => $this->fileType?->mime,
            'is_image' => $this->fileType?->type === 'image',
            'extension' => $this->fileType?->extension,
            'size' => (int) $this->size,
            'width' => $this->width === null ? null : (int) $this->width,
            'height' => $this->height === null ? null : (int) $this->height,
            'alt' => (string) $this->alt,
            'title' => (string) $this->title,
            'is_private' => (bool) $this->is_private,
            'url' => $this->url,
            'download_url' => route('file.download', [
                'module' => $this->module,
                'id' => $this->id,
                'slug' => $this->name,
            ]),
            'thumbnails' => $thumbnails,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
