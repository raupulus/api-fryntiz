<?php

declare(strict_types=1);

use App\Http\Controllers\Api\Content\V2\ContentIngestionApiController;
use App\Http\Controllers\Api\Content\V2\ContentMediaApiController;
use App\Support\Auth\TokenAbilities;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API V2 — Ingesta y sincronización administrativa de contenidos
|--------------------------------------------------------------------------
|
| Protegida con token Sanctum administrativo (`content:write`), cuenta
| administradora activa (`admin.active`: SuperAdmin o Admin) y rate limit
| por token (`content-ingestion` 60/min; media `content-ingestion-media` 30/min).
|
*/
Route::middleware([
    'auth:sanctum',
    'ability:'.TokenAbilities::CONTENT_WRITE,
    'admin.active',
    'throttle:content-ingestion',
])->prefix('content')->group(function () {
    Route::get('/collections', [ContentIngestionApiController::class, 'collections'])
        ->name('api.v2.content.collections');

    // ── Gestión multimedia ───────────────────────────────────────────────────
    Route::post('/media', [ContentMediaApiController::class, 'store'])
        ->middleware('throttle:content-ingestion-media')
        ->name('api.v2.content.media.store');

    Route::get('/media/{file}', [ContentMediaApiController::class, 'show'])
        ->whereNumber('file')
        ->name('api.v2.content.media.show');

    Route::patch('/media/{file}', [ContentMediaApiController::class, 'update'])
        ->whereNumber('file')
        ->middleware('throttle:content-ingestion-media')
        ->name('api.v2.content.media.update');

    Route::post('/media/{file}/replace', [ContentMediaApiController::class, 'replace'])
        ->whereNumber('file')
        ->middleware('throttle:content-ingestion-media')
        ->name('api.v2.content.media.replace');

    Route::delete('/media/{file}', [ContentMediaApiController::class, 'destroy'])
        ->whereNumber('file')
        ->middleware('throttle:content-ingestion-media')
        ->name('api.v2.content.media.destroy');

    // ── Entradas por colección (excluye `collections` y `media` en todos los verbos) ──
    $collectionRegex = '^(?!collections$|media$)[a-z0-9_-]+$';
    $slugRegex = '[a-z0-9-]+';

    Route::get('/{collection}', [ContentIngestionApiController::class, 'index'])
        ->where('collection', $collectionRegex)
        ->name('api.v2.content.index');

    Route::post('/{collection}', [ContentIngestionApiController::class, 'store'])
        ->where('collection', $collectionRegex)
        ->name('api.v2.content.store');

    Route::get('/{collection}/{slug}', [ContentIngestionApiController::class, 'show'])
        ->where('collection', $collectionRegex)
        ->where('slug', $slugRegex)
        ->name('api.v2.content.show');

    Route::put('/{collection}/{slug}', [ContentIngestionApiController::class, 'update'])
        ->where('collection', $collectionRegex)
        ->where('slug', $slugRegex)
        ->name('api.v2.content.update');

    Route::patch('/{collection}/{slug}', [ContentIngestionApiController::class, 'update'])
        ->where('collection', $collectionRegex)
        ->where('slug', $slugRegex)
        ->name('api.v2.content.patch');

    Route::delete('/{collection}/{slug}', [ContentIngestionApiController::class, 'destroy'])
        ->where('collection', $collectionRegex)
        ->where('slug', $slugRegex)
        ->name('api.v2.content.destroy');
});
