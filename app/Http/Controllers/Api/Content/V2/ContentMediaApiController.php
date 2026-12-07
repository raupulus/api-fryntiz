<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Content\V2;

use App\Http\Controllers\Api\V2\BaseApiController;
use App\Http\Requests\Api\Content\V2\ReplaceContentMediaRequest;
use App\Http\Requests\Api\Content\V2\UpdateContentMediaRequest;
use App\Http\Requests\Api\Content\V2\UploadContentMediaRequest;
use App\Http\Resources\V2\ContentIngestion\ContentIngestionMediaResource;
use App\Models\File;
use App\Models\User;
use App\Services\ContentIngestion\ContentMediaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use InvalidArgumentException;

/**
 * Controlador API V2 para la subida, consulta, actualización de metadatos, reemplazo
 * in-place y eliminación de archivos multimedia de ingesta (`/api/v2/content/media*`).
 *
 * @group Ingesta de Contenidos
 *
 * @authenticated
 */
class ContentMediaApiController extends BaseApiController
{
    public function __construct(
        private readonly ContentMediaService $mediaService,
    ) {}

    /**
     * Sube una imagen segura o PDF, optimizando las imágenes convertibles a WebP sin EXIF
     * con hasta 5 miniaturas y conservando GIF/PDF sin miniaturas WebP.
     *
     * @response 201 scenario="Archivo multimedia subido" {"success":true,"message":"Archivo multimedia subido correctamente.","data":{"id":42,"module":"content","name":"portada.webp","original_name":"portada.png","mime_type":"image/webp","is_image":true,"extension":"webp","size":48210,"width":1280,"height":720,"alt":"Portada del artículo","title":"Portada principal","is_private":false,"url":"https://api.raupulus.dev/file/get/content/42/portada.webp","download_url":"https://api.raupulus.dev/file/download/content/42/portada.webp","thumbnails":{"micro":"https://api.raupulus.dev/file/thumbnail/get/content/1/portada.webp","small":"https://api.raupulus.dev/file/thumbnail/get/content/2/portada.webp","medium":"https://api.raupulus.dev/file/thumbnail/get/content/3/portada.webp","normal":"https://api.raupulus.dev/file/thumbnail/get/content/4/portada.webp","large":"https://api.raupulus.dev/file/thumbnail/get/content/5/portada.webp"},"created_at":"2026-12-07T09:00:00.000000Z","updated_at":"2026-12-07T09:00:00.000000Z"}}
     * @response 422 scenario="Archivo inválido o límites excedidos" {"success":false,"message":"El archivo enviado no tiene un formato seguro permitido o excede los límites admitidos."}
     */
    public function store(UploadContentMediaRequest $request): JsonResponse
    {
        /** @var User $actor */
        $actor = $request->user();
        if (! $actor->can('create', File::class)) {
            return $this->forbiddenResponse(__('api.forbidden'));
        }

        $validated = $request->validated();

        /** @var UploadedFile $uploadedFile */
        $uploadedFile = $request->file('file');

        try {
            $file = $this->mediaService->storeUploadedFile(
                uploadedFile: $uploadedFile,
                module: (string) ($validated['module'] ?? 'content'),
                isPrivate: (bool) ($validated['is_private'] ?? false),
                owner: $actor,
                alt: $validated['alt'] ?? null,
                title: $validated['title'] ?? null,
            );
        } catch (InvalidArgumentException) {
            return $this->errorResponse(__('api.media_invalid'), 422);
        }

        return $this->createdResponse(
            data: (new ContentIngestionMediaResource($file))->resolve($request),
            message: __('api.media_uploaded'),
            location: route('api.v2.content.media.show', ['file' => $file->id]),
        );
    }

    /**
     * Consulta los metadatos, dimensiones y miniaturas de un archivo multimedia autorizado por `FilePolicy`.
     *
     * @urlParam file int required Identificador del archivo en `files`. Example: 42
     *
     * @response 200 scenario="Detalle del archivo" {"success":true,"message":"Operación exitosa","data":{"id":42,"module":"content","name":"portada.webp","original_name":"portada.png","mime_type":"image/webp","is_image":true,"extension":"webp","size":48210,"width":1280,"height":720,"alt":"Portada del artículo","title":"Portada principal","is_private":false,"url":"https://api.raupulus.dev/file/get/content/42/portada.webp","download_url":"https://api.raupulus.dev/file/download/content/42/portada.webp","thumbnails":{"micro":"https://api.raupulus.dev/file/thumbnail/get/content/1/portada.webp","small":"https://api.raupulus.dev/file/thumbnail/get/content/2/portada.webp","medium":"https://api.raupulus.dev/file/thumbnail/get/content/3/portada.webp","normal":"https://api.raupulus.dev/file/thumbnail/get/content/4/portada.webp","large":"https://api.raupulus.dev/file/thumbnail/get/content/5/portada.webp"},"created_at":"2026-12-07T09:00:00.000000Z","updated_at":"2026-12-07T09:00:00.000000Z"}}
     * @response 403 scenario="Sin permisos sobre el archivo privado" {"success":false,"message":"No autorizado para realizar esta acción"}
     * @response 404 scenario="Archivo no encontrado" {"success":false,"message":"Recurso no encontrado"}
     */
    public function show(Request $request, File $file): JsonResponse
    {
        if (! $request->user()?->can('view', $file)) {
            return $this->forbiddenResponse(__('api.forbidden'));
        }

        $file->loadMissing(['fileType', 'thumbnails']);

        return $this->successResponse(
            data: (new ContentIngestionMediaResource($file))->resolve($request),
        );
    }

    /**
     * Actualiza los textos accesibles (`alt` y/o `title`) de un archivo autorizado sin alterar el binario.
     * Si llega `null`, se almacena como cadena vacía `""`.
     *
     * @urlParam file int required Identificador del archivo en `files`. Example: 42
     *
     * @response 200 scenario="Metadatos actualizados" {"success":true,"message":"Metadatos del archivo actualizados correctamente.","data":{"id":42,"module":"content","name":"portada.webp","original_name":"portada.png","mime_type":"image/webp","is_image":true,"extension":"webp","size":48210,"width":1280,"height":720,"alt":"Nuevo texto alternativo","title":"Nuevo título","is_private":false,"url":"https://api.raupulus.dev/file/get/content/42/portada.webp","download_url":"https://api.raupulus.dev/file/download/content/42/portada.webp","thumbnails":{"micro":"https://api.raupulus.dev/file/thumbnail/get/content/1/portada.webp","small":"https://api.raupulus.dev/file/thumbnail/get/content/2/portada.webp","medium":"https://api.raupulus.dev/file/thumbnail/get/content/3/portada.webp","normal":"https://api.raupulus.dev/file/thumbnail/get/content/4/portada.webp","large":"https://api.raupulus.dev/file/thumbnail/get/content/5/portada.webp"},"created_at":"2026-12-07T09:00:00.000000Z","updated_at":"2026-12-07T09:05:00.000000Z"}}
     * @response 403 scenario="Sin permisos sobre el archivo" {"success":false,"message":"No autorizado para realizar esta acción"}
     */
    public function update(UpdateContentMediaRequest $request, File $file): JsonResponse
    {
        if (! $request->user()?->can('update', $file)) {
            return $this->forbiddenResponse(__('api.forbidden'));
        }

        $validated = $request->validated();

        $updated = $this->mediaService->updateMetadata(
            file: $file,
            alt: $validated['alt'] ?? null,
            title: $validated['title'] ?? null,
            updateAlt: array_key_exists('alt', $validated),
            updateTitle: array_key_exists('title', $validated),
        );

        return $this->successResponse(
            data: (new ContentIngestionMediaResource($updated))->resolve($request),
            message: __('api.media_updated'),
        );
    }

    /**
     * Sustituye los píxeles de una imagen convertible existente manteniendo exactamente su
     * mismo `id` y URLs y regenerando sus miniaturas in-place. Responde `422` sobre PDF o GIF.
     *
     * @urlParam file int required Identificador de la imagen a reemplazar. Example: 42
     *
     * @response 200 scenario="Imagen reemplazada in-place" {"success":true,"message":"Imagen reemplazada correctamente manteniendo su identificador.","data":{"id":42,"module":"content","name":"portada.webp","original_name":"portada-v2.png","mime_type":"image/webp","is_image":true,"extension":"webp","size":51200,"width":1600,"height":900,"alt":"Portada del artículo","title":"Portada principal","is_private":false,"url":"https://api.raupulus.dev/file/get/content/42/portada.webp","download_url":"https://api.raupulus.dev/file/download/content/42/portada.webp","thumbnails":{"micro":"https://api.raupulus.dev/file/thumbnail/get/content/1/portada.webp","small":"https://api.raupulus.dev/file/thumbnail/get/content/2/portada.webp","medium":"https://api.raupulus.dev/file/thumbnail/get/content/3/portada.webp","normal":"https://api.raupulus.dev/file/thumbnail/get/content/4/portada.webp","large":"https://api.raupulus.dev/file/thumbnail/get/content/5/portada.webp"},"created_at":"2026-12-07T09:00:00.000000Z","updated_at":"2026-12-07T09:10:00.000000Z"}}
     * @response 403 scenario="Sin permisos sobre el archivo" {"success":false,"message":"No autorizado para realizar esta acción"}
     * @response 422 scenario="Archivo destino no convertible (PDF/GIF) o imagen inválida" {"success":false,"message":"El archivo enviado no tiene un formato seguro permitido o excede los límites admitidos."}
     */
    public function replace(ReplaceContentMediaRequest $request, File $file): JsonResponse
    {
        if (! $request->user()?->can('update', $file)) {
            return $this->forbiddenResponse(__('api.forbidden'));
        }

        /** @var UploadedFile $uploadedFile */
        $uploadedFile = $request->file('file');

        try {
            $replaced = $this->mediaService->replaceImage($file, $uploadedFile);
        } catch (InvalidArgumentException) {
            return $this->errorResponse(__('api.media_invalid'), 422);
        }

        return $this->successResponse(
            data: (new ContentIngestionMediaResource($replaced))->resolve($request),
            message: __('api.media_replaced'),
        );
    }

    /**
     * Elimina un archivo autorizado junto con sus miniaturas y ficheros físicos en disco.
     *
     * @urlParam file int required Identificador del archivo a eliminar. Example: 42
     *
     * @response 204 scenario="Archivo eliminado" {}
     * @response 403 scenario="Sin permisos sobre el archivo" {"success":false,"message":"No autorizado para realizar esta acción"}
     */
    public function destroy(Request $request, File $file): JsonResponse
    {
        if (! $request->user()?->can('delete', $file)) {
            return $this->forbiddenResponse(__('api.forbidden'));
        }

        $this->mediaService->deleteFile($file);

        return $this->deletedResponse();
    }
}
