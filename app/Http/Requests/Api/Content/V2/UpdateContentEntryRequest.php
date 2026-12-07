<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\Content\V2;

/**
 * FormRequest para actualizar una entrada existente vía `PUT` o `PATCH /api/v2/content/{collection}/{slug}`.
 *
 * Laravel combina automáticamente query string y cuerpo JSON (con precedencia del cuerpo),
 * por lo que acepta `platform` en el body o en `?platform=`, exigiéndolo siempre sin valor por defecto.
 */
class UpdateContentEntryRequest extends BaseContentEntryRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return $this->contractRules(
            isCreate: false,
            isPatch: $this->isMethod('PATCH'),
        );
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public function bodyParameters(): array
    {
        return $this->contractBodyParameters(
            isCreate: false,
            isPatch: $this->isMethod('PATCH'),
        );
    }
}
