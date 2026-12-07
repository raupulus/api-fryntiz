<?php

declare(strict_types=1);

namespace App\Services\ContentIngestion;

use App\Models\File;
use App\Models\FileThumbnail;
use App\Models\FileType;
use App\Models\User;
use App\Support\ApiCacheVersion;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\Interfaces\ImageInterface;
use InvalidArgumentException;
use Throwable;

/**
 * Servicio de gestión multimedia para la API V2 de ingesta de contenidos (`/api/v2/content/media*`).
 *
 * Reutiliza las defensas reales del modelo `File` (`SAFE_MIMES`, `MAX_FILE_SIZE`,
 * `exceedsPixelLimit()`, `configureImagickLimits()`, `stripMetadata()`, WebP y 5 miniaturas;
 * GIF y PDF se almacenan sin miniaturas WebP) y garantiza reemplazos in-place con respaldo
 * y restauración en disco ante fallo y purga de rutas obsoletas en `DB::afterCommit()`.
 */
class ContentMediaService
{
    /**
     * Almacena un archivo multimedia validado y procesado.
     *
     * @throws InvalidArgumentException si el archivo es inválido, excede límites o falla la decodificación.
     */
    public function storeUploadedFile(
        UploadedFile $uploadedFile,
        string $module = 'content',
        bool $isPrivate = false,
        ?User $owner = null,
        ?string $alt = null,
        ?string $title = null,
    ): File {
        $mime = (string) ($uploadedFile->getMimeType() ?: $uploadedFile->getClientMimeType());
        $size = $uploadedFile->getSize();
        $realPath = (string) $uploadedFile->getRealPath();

        if ($mime === '' || ! in_array($mime, File::SAFE_MIMES, true)) {
            throw new InvalidArgumentException('Tipo MIME no permitido.');
        }

        if (in_array($mime, File::IMAGICK_ONLY_MIMES, true) && ! File::canReadWithImagick($mime)) {
            throw new InvalidArgumentException('El servidor no tiene soporte Imagick para este formato.');
        }

        if ($size !== false && $size > File::MAX_FILE_SIZE) {
            throw new InvalidArgumentException('El archivo excede el tamaño máximo permitido.');
        }

        if ($realPath !== '' && str_starts_with($mime, 'image/') && File::exceedsPixelLimit($realPath, $mime)) {
            throw new InvalidArgumentException('La imagen supera las dimensiones o megapíxeles máximos permitidos.');
        }

        $safeModule = preg_match('/^[a-z0-9_-]+$/', $module) === 1 ? $module : 'content';
        $convertibleToWebp = File::canConvertToWebp($mime);

        // Validar decodificación antes de persistir para evitar ficheros huérfanos en disco
        // y errores 500 si el cliente sube una imagen corrupta con cabecera MIME válida.
        if ($convertibleToWebp) {
            if ($realPath === '') {
                throw new InvalidArgumentException('No se pudo leer la imagen enviada.');
            }

            try {
                File::decodeImage($realPath, $mime);
            } catch (Throwable $e) {
                throw new InvalidArgumentException('No se pudo decodificar la imagen enviada.', previous: $e);
            }
        } elseif (str_starts_with($mime, 'image/') && ($realPath === '' || @getimagesize($realPath) === false)) {
            throw new InvalidArgumentException('La imagen enviada está dañada o no es válida.');
        }

        // GIF y PDF no deben convertirse a WebP ni generar miniaturas WebP.
        $file = File::addFile(
            uploadedFile: $uploadedFile,
            path: $safeModule,
            is_private: $isPrivate,
            file_id: null,
            has_thumbnails: $convertibleToWebp,
            validate: true,
            webpOriginal: $convertibleToWebp,
        );

        if (! $file instanceof File) {
            throw new InvalidArgumentException('No se pudo validar o procesar el archivo enviado.');
        }

        $file->update([
            'user_id' => $owner instanceof User ? $owner->id : $file->user_id,
            'alt' => is_string($alt) ? $alt : '',
            'title' => is_string($title) ? $title : '',
        ]);

        return $file->refresh()->load(['fileType', 'thumbnails']);
    }

    /**
     * Actualiza los metadatos descriptivos (`alt` y `title`) del archivo.
     *
     * Las columnas `files.alt` y `files.title` son `NOT NULL` en producción, por lo que
     * un `null` explícito se normaliza siempre a cadena vacía `''`.
     */
    public function updateMetadata(
        File $file,
        ?string $alt,
        ?string $title,
        bool $updateAlt,
        bool $updateTitle,
    ): File {
        $changes = [];

        if ($updateAlt) {
            $changes['alt'] = is_string($alt) ? $alt : '';
        }

        if ($updateTitle) {
            $changes['title'] = is_string($title) ? $title : '';
        }

        if ($changes !== []) {
            $file->update($changes);
            ApiCacheVersion::bump();
        }

        return $file->refresh()->load(['fileType', 'thumbnails']);
    }

    /**
     * Elimina el archivo, sus miniaturas y ficheros en disco e invalida la caché pública.
     */
    public function deleteFile(File $file): void
    {
        $file->safeDelete();
        ApiCacheVersion::bump();
    }

    /**
     * Sustituye los píxeles de una imagen convertible existente manteniendo exactamente
     * su mismo `id`, sus filas de miniaturas y sus URLs públicas/privadas.
     *
     * Rechaza con `InvalidArgumentException` cualquier registro que no sea imagen convertible
     * (p. ej. PDF o GIF) y respalda tanto el archivo principal como todas sus miniaturas
     * para restaurarlos en disco si la operación o la transacción fallan.
     *
     * @throws InvalidArgumentException si el registro destino o el archivo subido no son imágenes convertibles.
     */
    public function replaceImage(File $file, UploadedFile $uploadedFile): File
    {
        $file->loadMissing(['fileType', 'thumbnails']);

        if (! File::canConvertToWebp($file->fileType?->mime)) {
            throw new InvalidArgumentException('Solo se pueden reemplazar imágenes convertibles a WebP (no PDF ni GIF).');
        }

        $mime = (string) ($uploadedFile->getMimeType() ?: $uploadedFile->getClientMimeType());
        $size = $uploadedFile->getSize();
        $realPath = (string) $uploadedFile->getRealPath();

        if ($mime === '' || ! File::canConvertToWebp($mime)) {
            throw new InvalidArgumentException('El nuevo archivo debe ser una imagen convertible a WebP.');
        }

        if ($size !== false && $size > File::MAX_FILE_SIZE) {
            throw new InvalidArgumentException('El archivo excede el tamaño máximo permitido.');
        }

        if ($realPath === '' || File::exceedsPixelLimit($realPath, $mime)) {
            throw new InvalidArgumentException('La imagen supera las dimensiones o megapíxeles máximos permitidos.');
        }

        try {
            $decoded = File::decodeImage($realPath, $mime);
        } catch (Throwable $e) {
            throw new InvalidArgumentException('No se pudo decodificar la imagen enviada.', previous: $e);
        }

        $decoded->scaleDown(width: File::MAX_IMAGE_WIDTH, height: File::MAX_IMAGE_HEIGHT);
        File::stripMetadata($decoded);

        $originalName = $uploadedFile->getClientOriginalName();

        return $this->persistReplacedImageAtomically($file, $decoded, $originalName);
    }

    /**
     * Escribe el nuevo WebP principal y regenera las miniaturas in-place con respaldo
     * completo en disco para restauración ante fallo y limpieza de rutas obsoletas en `DB::afterCommit()`.
     */
    private function persistReplacedImageAtomically(
        File $file,
        ImageInterface $image,
        ?string $originalName,
    ): File {
        /** @var array<string, string> $backups Mapa ruta_real => ruta_temporal_respaldo */
        $backups = [];
        /** @var list<string> $createdPaths Rutas nuevas que no existían antes */
        $createdPaths = [];
        /** @var list<string> $obsoletePaths Rutas antiguas que cambiaron de nombre y se purgan tras commit */
        $obsoletePaths = [];

        $oldMainPath = $file->storage_path_file;
        $newMainName = (string) preg_replace('/\.[^.\/]*$/', '', (string) $file->name).'.webp';
        $newMainPath = storage_path('app/'.$file->storage_path.'/'.$newMainName);

        try {
            $this->backupPath($oldMainPath, $backups);

            foreach ($file->thumbnails as $thumbnail) {
                $this->backupPath((string) $thumbnail->storage_path_file, $backups);
            }

            DB::transaction(function () use (
                $file,
                $image,
                $originalName,
                $oldMainPath,
                $newMainName,
                $newMainPath,
                &$createdPaths,
                &$obsoletePaths,
                $backups
            ): void {
                $mainDir = dirname($newMainPath);
                if (! is_dir($mainDir)) {
                    mkdir($mainDir, 0755, true);
                }

                if (! isset($backups[$newMainPath]) && ! is_file($newMainPath)) {
                    $createdPaths[] = $newMainPath;
                }

                $image->encode(new WebpEncoder(quality: File::WEBP_QUALITY, strip: true))->save($newMainPath);
                clearstatcache(true, $newMainPath);

                if ($oldMainPath !== '' && $oldMainPath !== $newMainPath && is_file($oldMainPath)) {
                    $obsoletePaths[] = $oldMainPath;
                }

                [$width, $height] = @getimagesize($newMainPath) ?: [$image->width(), $image->height()];
                $fileSize = @filesize($newMainPath);
                $webpTypeId = FileType::addFileType('image/webp', 'webp')?->id;

                $file->update([
                    'name' => $newMainName,
                    'original_name' => $originalName ?: $file->original_name,
                    'width' => $width,
                    'height' => $height,
                    'size' => $fileSize === false ? 0 : $fileSize,
                    'file_type_id' => $webpTypeId,
                ]);

                $existingKeys = [];

                foreach ($file->thumbnails as $thumbnail) {
                    $targetWidth = File::$thumbnailsSizeWidth[$thumbnail->key] ?? null;
                    $oldThumbPath = (string) $thumbnail->storage_path_file;

                    if ($targetWidth === null || $oldThumbPath === '') {
                        continue;
                    }

                    $copy = clone $image;
                    if ($copy->width() > $targetWidth) {
                        $copy->scale(width: $targetWidth);
                    }

                    $thumbName = (string) $thumbnail->name;
                    $thumbPath = $oldThumbPath;

                    if (! str_ends_with(strtolower($thumbName), '.webp')) {
                        $thumbName = (string) preg_replace('/\.[^.\/]*$/', '', $thumbName).'.webp';
                        $thumbPath = dirname($oldThumbPath).'/'.$thumbName;
                        if (is_file($oldThumbPath)) {
                            $obsoletePaths[] = $oldThumbPath;
                        }
                    }

                    if (! is_dir(dirname($thumbPath))) {
                        mkdir(dirname($thumbPath), 0755, true);
                    }

                    if (! isset($backups[$thumbPath]) && ! is_file($thumbPath)) {
                        $createdPaths[] = $thumbPath;
                    }

                    $copy->encode(new WebpEncoder(quality: 90, strip: true))->save($thumbPath);
                    clearstatcache(true, $thumbPath);

                    $thumbSize = @filesize($thumbPath);

                    $thumbnail->update([
                        'name' => $thumbName,
                        'file_type_id' => $webpTypeId,
                        'width' => $copy->width(),
                        'height' => $copy->height(),
                        'size' => $thumbSize === false ? 0 : $thumbSize,
                    ]);

                    $existingKeys[] = $thumbnail->key;
                }

                foreach (File::$thumbnailsSizeWidth as $key => $targetWidth) {
                    if (in_array($key, $existingKeys, true) || (int) $width <= $targetWidth) {
                        continue;
                    }

                    $directory = storage_path('app/'.$file->storage_path.'/'.$targetWidth);
                    $thumbName = (string) preg_replace('/\.[^.\/]*$/', '', $newMainName).'.webp';
                    $thumbPath = $directory.'/'.$thumbName;

                    if (! is_dir($directory)) {
                        mkdir($directory, 0755, true);
                    }

                    if (! isset($backups[$thumbPath]) && ! is_file($thumbPath)) {
                        $createdPaths[] = $thumbPath;
                    }

                    $copy = (clone $image)->scale(width: $targetWidth);
                    $copy->encode(new WebpEncoder(quality: 90, strip: true))->save($thumbPath);
                    clearstatcache(true, $thumbPath);

                    $thumbSize = @filesize($thumbPath);

                    FileThumbnail::query()->create([
                        'file_id' => $file->id,
                        'file_type_id' => $webpTypeId,
                        'module' => $file->module,
                        'path' => $file->path.'/'.$targetWidth,
                        'storage_path' => $file->storage_path.'/'.$targetWidth,
                        'name' => $thumbName,
                        'key' => $key,
                        'width' => $copy->width(),
                        'height' => $copy->height(),
                        'size' => $thumbSize === false ? 0 : $thumbSize,
                    ]);
                }

                $pathsToPurge = array_values(array_unique($obsoletePaths));
                $backupFilesToClean = array_values($backups);

                DB::afterCommit(static function () use ($pathsToPurge, $backupFilesToClean): void {
                    foreach ($pathsToPurge as $path) {
                        if ($path !== '' && is_file($path)) {
                            @unlink($path);
                        }
                    }

                    foreach ($backupFilesToClean as $backupPath) {
                        if ($backupPath !== '' && is_file($backupPath)) {
                            @unlink($backupPath);
                        }
                    }
                });
            });
        } catch (Throwable $e) {
            foreach ($backups as $originalPath => $backupPath) {
                if (is_file($backupPath)) {
                    if (! is_dir(dirname($originalPath))) {
                        mkdir(dirname($originalPath), 0755, true);
                    }
                    @copy($backupPath, $originalPath);
                    @unlink($backupPath);
                }
            }

            foreach (array_unique($createdPaths) as $createdPath) {
                if (! isset($backups[$createdPath]) && is_file($createdPath)) {
                    @unlink($createdPath);
                }
            }

            throw $e;
        }

        // En entornos con transacción externa abierta (p. ej. RefreshDatabase),
        // `DB::afterCommit()` no se dispara hasta cerrar el test; eliminamos los
        // archivos temporales de respaldo solo si no queda riesgo de rollback
        // dentro de esta llamada, o los dejamos registrados al terminar PHP.
        if (DB::transactionLevel() > 0) {
            $backupFilesToClean = array_values($backups);
            register_shutdown_function(static function () use ($backupFilesToClean): void {
                foreach ($backupFilesToClean as $backupPath) {
                    if ($backupPath !== '' && is_file($backupPath)) {
                        @unlink($backupPath);
                    }
                }
            });
        }

        $file->unsetRelation('thumbnails');
        ApiCacheVersion::bump();

        return $file->refresh()->load(['fileType', 'thumbnails']);
    }

    /**
     * Crea una copia temporal de respaldo de una ruta existente antes de sobrescribirla.
     *
     * @param  array<string, string>  $backups
     */
    private function backupPath(string $path, array &$backups): void
    {
        if ($path === '' || ! is_file($path) || isset($backups[$path])) {
            return;
        }

        $tempPath = tempnam(sys_get_temp_dir(), 'media_bak_');
        if ($tempPath !== false && @copy($path, $tempPath)) {
            $backups[$path] = $tempPath;
        }
    }
}
