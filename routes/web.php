<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\ContentAiImageController;
use App\Http\Controllers\Admin\ContentPageAiStreamController;
use App\Http\Controllers\Admin\ContentPageEditorController;
use App\Http\Controllers\Admin\EditorJsController;
use App\Http\Controllers\Admin\YouTubeSearchController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\FileThumbnailController;
use App\Http\Controllers\Web\FallbackController;
use App\Http\Controllers\Web\LegalController;
use App\Http\Controllers\Web\Newsletter\NewsletterPageController;
use App\Http\Controllers\Web\ScribeDocsController;
use App\Http\Middleware\NoIndex;
use App\Http\Middleware\StartSessionIfCookiePresent;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Middleware\ShareErrorsFromSession;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::view('/', 'home')->name('home');

// La página vive en `resources/views/about.blade.php` como contenido
// estático escrito a mano. En el futuro se dinamizará desde una plataforma de
// contenidos propia del backend de la API (ver `docs/future/about-page-cms.md`).
Route::view('/about', 'about')->name('about');

/*
|--------------------------------------------------------------------------
| Documentación de la API (Scribe)
|--------------------------------------------------------------------------
|
| Las registra la aplicación, no Scribe (`laravel.add_routes => false`).
|
| Scribe es una dependencia de desarrollo y el servidor instala con
| `composer install --no-dev`: su ServiceProvider no llega a producción, así que
| la ruta que registraba él se quedaba en 404 justo donde hace falta. Lo que sí
| viaja en el repositorio es el resultado ya generado —la vista
| `resources/views/scribe/index.blade.php`, los assets de `public/vendor/scribe`
| y los ficheros de `storage/app/scribe`—, que es HTML y no necesita el paquete
| para servirse.
|
| La documentación se genera en local con `php artisan scribe:generate` y se
| commitea. Ver `docs/info/scribe.md`.
|
| Detrás de 'auth': la documentación de la API es privada.
|
*/
// Sólo 'auth': `withRouting(web: ...)` ya aplica el grupo 'web' a este fichero
// entero, y repetirlo aquí ejecutaba `StartSession` dos veces por petición, lo
// que dejaba la sesión inservible y devolvía al login a quien ya había entrado.
Route::middleware(['auth', 'active'])->group(function () {
    // La vista viaja en el repositorio, así que aquí no hay nada que comprobar.
    // Los dos ficheros de abajo sí viven en `storage/` y pueden no estar.
    Route::get('/docs', [ScribeDocsController::class, 'index'])->name('scribe');
    Route::get('/docs.openapi', [ScribeDocsController::class, 'openapi'])->name('scribe.openapi');
    Route::get('/docs.postman', [ScribeDocsController::class, 'postman'])->name('scribe.postman');
});

/*
|--------------------------------------------------------------------------
| Editor.js
|--------------------------------------------------------------------------
|
| Lo que el editor del panel necesita del servidor. Las herramientas `image`,
| `attaches` y `linkTool` no funcionan sin un endpoint detrás, y por eso se
| quedaron fuera al migrar el editor a Filament: en v2 sólo quedó `SimpleImage`,
| que incrusta la imagen en el JSON como base64 —lo que hincha la fila de
| `content_page_raw` y no deja nada en el módulo de ficheros.
|
| Por contenido y con la política `update` sobre él: cada fichero queda
| vinculado a su contenido. Detrás de `auth` y del gate del panel, porque sube
| ficheros y hace peticiones salientes; el límite (`content-editor`, 30 por
| minuto y usuario) acota lo segundo, que un editor podría usar para escanear
| la red interna aunque la comprobación de IP privada ya lo impida.
*/
Route::middleware(['auth', 'active', 'can:access-editorjs', 'can:update,content', 'throttle:content-editor'])
    ->prefix('admin/contents/{content}/editor')
    ->name('admin.contents.editor.')
    ->group(function () {
        Route::post('/files', [EditorJsController::class, 'upload'])->name('files.store');
        Route::post('/files/by-url', [EditorJsController::class, 'uploadByUrl'])->name('files.by-url');
        Route::get('/url-metadata', [EditorJsController::class, 'urlMetadata'])->name('url-metadata');
    });

/*
| La pantalla de páginas (F8 del plan de contenidos): el token CSRF vigente
| antes de cada subida y soltar el bloqueo al cerrar la pestaña. Sin el límite
| del editor: no suben nada ni salen a la red.
*/
Route::middleware(['auth', 'active', 'can:access-editorjs', 'can:update,content'])
    ->prefix('admin/contents/{content}')
    ->name('admin.contents.')
    ->group(function () {
        Route::get('/editor/csrf-token', [ContentPageEditorController::class, 'csrfToken'])->name('editor.csrf-token');
        Route::post('/pages/{page}/lock/release', [ContentPageEditorController::class, 'releaseLock'])->name('pages.lock.release');
    });

/*
| El asistente IA del editor de páginas y las portadas con IA. Salen a la red,
| y cada petición gasta de la cuenta del proveedor: van con su propio límite
| (`content-ai`, holgado para no cortar a quien redacta; ver
| config/rate_limits.php).
*/
Route::middleware(['auth', 'active', 'can:access-editorjs', 'can:update,content', 'throttle:content-ai'])
    ->prefix('admin/contents/{content}')
    ->name('admin.contents.')
    ->group(function () {
        Route::post('/pages/ai/stream', [ContentPageAiStreamController::class, 'stream'])->name('pages.ai.stream');
        Route::post('/ai/images', [ContentAiImageController::class, 'stream'])->name('ai.images');
    });

/*
|--------------------------------------------------------------------------
| Búsqueda de vídeos de YouTube (Panel Admin)
|--------------------------------------------------------------------------
|
| Centraliza las peticiones a la API de YouTube Data v3 en el servidor para
| no exponer la GOOGLE_API_KEY en el cliente, aplicar caché y rate limiting.
|
*/
Route::middleware(['auth', 'active', 'can:access-youtube-search'])
    ->prefix('admin/youtube')
    ->name('admin.youtube.')
    ->group(function () {
        Route::get('/search', [YouTubeSearchController::class, 'search'])
            ->middleware('throttle:30,1')
            ->name('search');
    });

// Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/aviso-legal', [LegalController::class, 'notice'])->name('legal.notice');
Route::get('/privacidad', [LegalController::class, 'privacy'])->name('legal.privacy');
Route::get('/cookies', [LegalController::class, 'cookies'])->name('legal.cookies');

Route::group(['prefix' => '/file'], function () {
    // Las 4 rutas `GET` de lectura se sirven sin `PreventRequestForgery` ni
    // arranque incondicional de sesión: en peticiones anónimas o cross-site
    // (imágenes embebidas desde otras webs como news.laguialinux.com) no se
    // emite ninguna cabecera `Set-Cookie` (`XSRF-TOKEN` ni `api_raupulus_session`).
    // Si el navegador ya envía la cookie de sesión en el mismo origen (`/admin`,
    // `/panel`), `StartSessionIfCookiePresent` la carga para autorizar ficheros
    // privados (`is_private = true`).
    Route::middleware(StartSessionIfCookiePresent::class)
        ->withoutMiddleware([
            StartSession::class,
            ShareErrorsFromSession::class,
            PreventRequestForgery::class,
        ])
        ->group(function () {
            Route::group(['prefix' => '/thumbnail'], function () {
                Route::get('/get/{module}/{id}/{slug?}', [FileThumbnailController::class, 'get'])
                    ->name('file.thumbnail.get');
            });

            Route::get('/get/{module}/{id}/{slug?}', [FileController::class, 'get'])
                ->name('file.get');

            // `POST /file/upload` se retira: su método tenía el cuerpo VACÍO, así que
            // respondía 200 sin subir nada. Las subidas de v2 van por el panel, que
            // valida tipo, tamaño y propiedad y genera las miniaturas.
            Route::get('/download/{module}/{id}/{slug?}', [FileController::class, 'download'])
                ->name('file.download');

            // SEC-04: el ancho llegaba arbitrario y sin caché, así que cada petición
            // reprocesaba la imagen entera y un ancho enorme era un agotamiento de
            // memoria a coste cero para quien lo pidiera. El ancho se resuelve ahora
            // contra la lista de tamaños del proyecto y el resultado se cachea en
            // disco; el throttle cierra la puerta de la calle.
            Route::get('/resize/{module}/{id}/{width}/{slug?}', [FileController::class, 'resizeAndGet'])
                ->middleware('throttle:file-resize')
                ->name('file.resize');
        });

    // N27: `delete` borra del disco y estaba sin autenticar: cualquiera podía
    // barrer los ficheros de otro pasando su id. La comprobación de propiedad
    // va dentro del controlador; el middleware sólo cierra la puerta de la calle.
    Route::post('/delete/{id}', [FileController::class, 'delete'])
        ->middleware(['auth', 'active'])
        ->name('file.delete');
});

// Nota: Las rutas de autenticación se manejan por Laravel Fortify.

// Redirecciones de URLs antiguas /dashboard → /panel (panel Filament tenant).
Route::redirect('/dashboard', '/panel', 301);
Route::redirect('/dashboard/{any}', '/panel', 301)->where('any', '.*');

// Bloqueo explícito del registro: ninguna URL relacionada con registro
// debe responder. Solo el admin da de alta usuarios manualmente.
Route::any('/register', fn () => abort(404));
Route::any('/register/{any}', fn () => abort(404))->where('any', '.*');
Route::any('/panel/register', fn () => abort(404));
Route::any('/panel/register/{any}', fn () => abort(404))->where('any', '.*');

/**
 * Ruta por defecto cuando no se encuentra una petición.
 */
/*
|--------------------------------------------------------------------------
| Newsletter
|--------------------------------------------------------------------------
|
| La página que abre el destinatario desde el correo. El GET **no muta nada**:
| confirmar y darse de baja son POST desde un botón.
|
| Motivo: los clientes de correo y los antivirus hacen prefetch de las URLs de
| los mensajes. Mientras verificar y darse de baja fueron peticiones GET, ese
| prefetch confirmaba suscripciones que nadie había confirmado y daba de baja a
| gente que no lo había pedido.
|
*/
Route::prefix('newsletter')
    ->middleware(['throttle:api-auth', NoIndex::class])
    ->group(function () {
        Route::get('/{token}', [NewsletterPageController::class, 'show'])
            ->name('newsletter.manage');
        Route::post('/{token}/confirmation', [NewsletterPageController::class, 'confirm'])
            ->name('newsletter.confirm');
        Route::post('/{token}/unsubscription', [NewsletterPageController::class, 'unsubscribe'])
            ->name('newsletter.unsubscribe');
    });

Route::fallback(FallbackController::class);
