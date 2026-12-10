<?php

declare(strict_types=1);

namespace Tests\Feature\Api\V2;

use App\Enums\GalleryAspectRatioEnum;
use App\Enums\UserRoleEnum;
use App\Models\Category;
use App\Models\Content\Content;
use App\Models\Content\ContentAvailableType;
use App\Models\Content\ContentMetadata;
use App\Models\Content\ContentPage;
use App\Models\Content\ContentSeo;
use App\Models\File;
use App\Models\FileThumbnail;
use App\Models\FileType;
use App\Models\Gallery;
use App\Models\GalleryImage;
use App\Models\Hardware\HardwareDevice;
use App\Models\Platform;
use App\Models\Printer;
use App\Models\User;
use App\Services\Content\ContentFormatConverter;
use App\Services\ContentIngestion\ContentMediaService;
use App\Support\Auth\TokenAbilities;
use Database\Seeders\ContentAvailablePageRawSeeder;
use Database\Seeders\ContentAvailableTypesSeeder;
use Database\Seeders\RolesTableSeeder;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use PHPUnit\Framework\Attributes\Test;
use RuntimeException;
use Tests\TestCase;
use Tests\Traits\AuthenticatesForApi;
use Tests\Traits\SeedsProductionContentStatuses;

/**
 * Pruebas de integración exhaustivas de la API V2 administrativa de ingesta de contenidos
 * (`/api/v2/content/*`): seguridad, aislamiento de plataforma, media, CRUD, XSS, políticas y bordes.
 */
class ContentIngestionApiTest extends TestCase
{
    use AuthenticatesForApi;
    use RefreshDatabase;
    use SeedsProductionContentStatuses;

    private string $mediaModule = 'test-ingestion-media';

    private User $superAdmin;

    private User $admin;

    private Platform $platformA;

    private Platform $platformB;

    protected function setUp(): void
    {
        parent::setUp();

        $this->cleanMediaDirectories();

        (new RolesTableSeeder)->run();
        $this->seedContentStatusesAsProduction();
        (new ContentAvailableTypesSeeder)->run();
        (new ContentAvailablePageRawSeeder)->run();

        $this->superAdmin = $this->createAuthenticatedUser(UserRoleEnum::SuperAdmin->value);
        $this->admin = $this->createAuthenticatedUser(UserRoleEnum::Admin->value);

        $this->platformA = Platform::factory()->create([
            'user_id' => $this->superAdmin->id,
            'slug' => 'portfolio',
            'title' => 'Portfolio',
        ]);

        $this->platformB = Platform::factory()->create([
            'user_id' => $this->superAdmin->id,
            'slug' => 'chipiona',
            'title' => 'Chipiona',
        ]);
    }

    protected function tearDown(): void
    {
        $this->cleanMediaDirectories();

        parent::tearDown();
    }

    private function cleanMediaDirectories(): void
    {
        foreach (['private', 'public'] as $scope) {
            foreach ([$this->mediaModule, 'content'] as $dir) {
                $path = storage_path('app/'.$scope.'/'.$dir);
                if (is_dir($path)) {
                    exec('rm -rf '.escapeshellarg($path));
                }
            }
        }
    }

    /**
     * @return array<string, string>
     */
    private function ingestionHeaders(User $user): array
    {
        return $this->headersWithAbilities($user, [TokenAbilities::CONTENT_WRITE]);
    }

    private function createFakeGif(string $name = 'anim.gif'): UploadedFile
    {
        // GIF89a mínimo válido de 1x1 píxel.
        $gifBytes = base64_decode('R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7', true);

        return UploadedFile::fake()->createWithContent($name, (string) $gifBytes);
    }

    private function createFakePdf(string $name = 'manual.pdf'): UploadedFile
    {
        $pdfBytes = "%PDF-1.4\n1 0 obj<<>>endobj\ntrailer<<>>\n%%EOF\n";

        return UploadedFile::fake()->createWithContent($name, $pdfBytes);
    }

    // ── Seguridad, roles, abilities y canal broadcast ────────────────────────

    #[Test]
    public function guest_is_rejected_with_401(): void
    {
        $this->getJson('/api/v2/content/collections')
            ->assertStatus(401)
            ->assertJsonPath('success', false);
    }

    #[Test]
    public function session_and_iot_tokens_cannot_access_content_ingestion(): void
    {
        $this->withHeaders($this->authenticatedHeaders($this->superAdmin))
            ->getJson('/api/v2/content/collections')
            ->assertStatus(403);

        $this->withHeaders($this->moduleHeaders($this->superAdmin, TokenAbilities::HARDWARE_WRITE))
            ->getJson('/api/v2/content/collections')
            ->assertStatus(403);
    }

    #[Test]
    public function content_write_ability_is_isolated_from_device_abilities(): void
    {
        $this->assertArrayNotHasKey(TokenAbilities::CONTENT_WRITE, TokenAbilities::MODULE_ABILITIES);
        $this->assertArrayHasKey(TokenAbilities::CONTENT_WRITE, TokenAbilities::ADMIN_ABILITIES);

        $newToken = $this->superAdmin->createToken('agent', [TokenAbilities::CONTENT_WRITE]);
        $this->superAdmin->withAccessToken($newToken->accessToken);

        $this->assertFalse(TokenAbilities::deviceRequest($this->superAdmin));
    }

    #[Test]
    public function non_admin_inactive_and_deleted_users_are_rejected_even_with_content_write_token(): void
    {
        $normalUser = $this->createAuthenticatedUser(UserRoleEnum::User->value);
        $editorUser = $this->createAuthenticatedUser(UserRoleEnum::Editor->value);

        $this->withHeaders($this->ingestionHeaders($normalUser))
            ->getJson('/api/v2/content/collections')
            ->assertStatus(403);

        $this->withHeaders($this->ingestionHeaders($editorUser))
            ->getJson('/api/v2/content/collections')
            ->assertStatus(403);

        $inactiveAdmin = $this->createAuthenticatedUser(UserRoleEnum::Admin->value);
        $headersInactive = $this->ingestionHeaders($inactiveAdmin);
        $inactiveAdmin->forceFill(['is_active' => false])->save();

        $responseInactive = $this->withHeaders($headersInactive)
            ->getJson('/api/v2/content/collections');
        $this->assertContains($responseInactive->status(), [401, 403]);

        $deletedAdmin = $this->createAuthenticatedUser(UserRoleEnum::Admin->value);
        $headersDeleted = $this->ingestionHeaders($deletedAdmin);
        $deletedAdmin->delete();

        $responseDeleted = $this->withHeaders($headersDeleted)
            ->getJson('/api/v2/content/collections');
        $this->assertContains($responseDeleted->status(), [401, 403]);
    }

    #[Test]
    public function content_write_token_cannot_authorize_private_printer_broadcast_channel(): void
    {
        $device = HardwareDevice::factory()->create(['user_id' => $this->superAdmin->id]);
        $printer = Printer::factory()->create(['hardware_device_id' => $device->id]);

        $token = $this->superAdmin->createToken('ingestion-only', [TokenAbilities::CONTENT_WRITE]);
        $this->superAdmin->withAccessToken($token->accessToken);

        $channels = Broadcast::getChannels();
        $callback = $channels['printer.{printerId}'] ?? null;
        $this->assertIsCallable($callback);

        $this->assertFalse($callback($this->superAdmin, $printer->id));

        // Con token de sesión humana sí se autoriza al SuperAdmin.
        $sessionToken = $this->superAdmin->createToken('human-session', [TokenAbilities::SESSION]);
        $this->superAdmin->withAccessToken($sessionToken->accessToken);

        $this->assertTrue($callback($this->superAdmin, $printer->id));
    }

    #[Test]
    public function api_v1_remains_410_gone(): void
    {
        $this->getJson('/api/v1/content/collections')
            ->assertStatus(410)
            ->assertJsonPath('success', false);
    }

    // ── Descubrimiento y parámetro platform obligatorio ──────────────────────

    #[Test]
    public function collections_endpoint_returns_active_collections_and_platforms(): void
    {
        $response = $this->withHeaders($this->ingestionHeaders($this->superAdmin))
            ->getJson('/api/v2/content/collections')
            ->assertOk()
            ->assertJsonPath('success', true);

        $collections = collect($response->json('data.collections'));
        $keys = $collections->pluck('key')->all();

        foreach (['blog', 'guides', 'pages', 'projects', 'news', 'documentation', 'sections', 'devices', 'products', 'advertising', 'sponsored'] as $expectedKey) {
            $this->assertContains($expectedKey, $keys);
        }

        $blog = $collections->firstWhere('key', 'blog');
        $this->assertSame(['posts'], $blog['aliases']);
        $this->assertFalse($blog['supports_translations']);
        $this->assertSame(['es'], $blog['available_locales']);
        $this->assertTrue($blog['requires_platform']);

        $guides = $collections->firstWhere('key', 'guides');
        $this->assertSame('guide', $guides['type_slug']);
        $this->assertSame(['guide'], $guides['aliases']);

        $platforms = collect($response->json('data.platforms'))->pluck('slug')->all();
        $this->assertContains('portfolio', $platforms);
        $this->assertContains('chipiona', $platforms);
    }

    #[Test]
    public function platform_is_mandatory_on_all_entry_endpoints_with_zero_default(): void
    {
        $headers = $this->ingestionHeaders($this->superAdmin);

        $this->withHeaders($headers)
            ->getJson('/api/v2/content/blog')
            ->assertStatus(422)
            ->assertJsonValidationErrors(['platform']);

        $this->withHeaders($headers)
            ->getJson('/api/v2/content/blog?platform=plataforma-inexistente')
            ->assertStatus(422)
            ->assertJsonValidationErrors(['platform']);

        $this->withHeaders($headers)
            ->getJson('/api/v2/content/blog/mi-slug')
            ->assertStatus(422)
            ->assertJsonValidationErrors(['platform']);

        $this->withHeaders($headers)
            ->postJson('/api/v2/content/blog', [
                'slug' => 'sin-plataforma',
                'title' => 'Sin plataforma',
                'content' => 'Texto',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['platform']);

        $this->withHeaders($headers)
            ->putJson('/api/v2/content/blog/mi-slug', [
                'title' => 'Sin plataforma',
                'content' => 'Texto',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['platform']);

        $this->withHeaders($headers)
            ->patchJson('/api/v2/content/blog/mi-slug', [
                'title' => 'Sin plataforma',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['platform']);

        $this->withHeaders($headers)
            ->deleteJson('/api/v2/content/blog/mi-slug')
            ->assertStatus(422)
            ->assertJsonValidationErrors(['platform']);
    }

    #[Test]
    public function non_spanish_locale_is_rejected_with_422(): void
    {
        $headers = $this->ingestionHeaders($this->superAdmin);

        $this->withHeaders($headers)
            ->getJson('/api/v2/content/blog?platform=portfolio&locale=en')
            ->assertStatus(422)
            ->assertJsonValidationErrors(['locale']);

        $this->withHeaders($headers)
            ->postJson('/api/v2/content/blog', [
                'platform' => 'portfolio',
                'locale' => 'en',
                'slug' => 'solo-espanol',
                'title' => 'Solo español',
                'content' => 'Texto',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['locale']);
    }

    // ── Gestión multimedia (/api/v2/content/media*) ──────────────────────────

    #[Test]
    public function media_lifecycle_upload_webp_gif_pdf_metadata_replace_and_delete(): void
    {
        $headers = $this->ingestionHeaders($this->superAdmin);

        // 1. Subida de PNG → WebP + miniaturas + normalización de is_private="false" y alt/title nulos.
        $uploadResponse = $this->withHeaders($headers)
            ->post('/api/v2/content/media', [
                'file' => UploadedFile::fake()->image('portada.png', 800, 600),
                'module' => $this->mediaModule,
                'alt' => null,
                'title' => null,
                'is_private' => 'false',
            ])
            ->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.mime_type', 'image/webp')
            ->assertJsonPath('data.is_image', true)
            ->assertJsonPath('data.is_private', false)
            ->assertJsonPath('data.alt', '')
            ->assertJsonPath('data.title', '');

        $uploadResponse->assertHeader('Location');
        $fileId = (int) $uploadResponse->json('data.id');
        $originalUrl = (string) $uploadResponse->json('data.url');
        $originalThumbnails = (array) $uploadResponse->json('data.thumbnails');

        $this->assertNotEmpty($originalThumbnails);
        $this->assertArrayHasKey('micro', $originalThumbnails);
        $this->assertArrayHasKey('normal', $originalThumbnails);

        // 2. Consulta GET /media/{file}.
        $this->withHeaders($headers)
            ->getJson("/api/v2/content/media/{$fileId}")
            ->assertOk()
            ->assertJsonPath('data.id', $fileId);

        // 3. PATCH /media/{file} actualiza alt/title y convierte null a ''.
        $this->withHeaders($headers)
            ->patchJson("/api/v2/content/media/{$fileId}", [
                'alt' => 'Texto alternativo accesible',
                'title' => 'Título de portada',
            ])
            ->assertOk()
            ->assertJsonPath('data.alt', 'Texto alternativo accesible')
            ->assertJsonPath('data.title', 'Título de portada');

        $this->withHeaders($headers)
            ->patchJson("/api/v2/content/media/{$fileId}", [
                'alt' => null,
            ])
            ->assertOk()
            ->assertJsonPath('data.alt', '')
            ->assertJsonPath('data.title', 'Título de portada');

        // 4. POST /media/{file}/replace mantiene id y URLs actualizando dimensiones y nombre original.
        $replaceResponse = $this->withHeaders($headers)
            ->post("/api/v2/content/media/{$fileId}/replace", [
                'file' => UploadedFile::fake()->image('portada-v2.jpg', 1200, 900),
            ])
            ->assertOk()
            ->assertJsonPath('data.id', $fileId)
            ->assertJsonPath('data.original_name', 'portada-v2.jpg')
            ->assertJsonPath('data.width', 1200)
            ->assertJsonPath('data.height', 900);

        $this->assertSame($originalUrl, (string) $replaceResponse->json('data.url'));
        $this->assertSame($originalThumbnails['micro'], $replaceResponse->json('data.thumbnails.micro'));

        // 5. GIF y PDF se guardan SIN miniaturas WebP y rechazan /replace con 422.
        $gifResponse = $this->withHeaders($headers)
            ->post('/api/v2/content/media', [
                'file' => $this->createFakeGif(),
                'module' => $this->mediaModule,
                'is_private' => '0',
            ])
            ->assertStatus(201)
            ->assertJsonPath('data.thumbnails', []);

        $gifId = (int) $gifResponse->json('data.id');

        $this->withHeaders($headers)
            ->post("/api/v2/content/media/{$gifId}/replace", [
                'file' => UploadedFile::fake()->image('nuevo.png', 400, 300),
            ])
            ->assertStatus(422);

        $pdfResponse = $this->withHeaders($headers)
            ->post('/api/v2/content/media', [
                'file' => $this->createFakePdf(),
                'module' => $this->mediaModule,
                'is_private' => '1',
            ])
            ->assertStatus(201)
            ->assertJsonPath('data.is_image', false)
            ->assertJsonPath('data.is_private', true)
            ->assertJsonPath('data.thumbnails', []);

        $pdfId = (int) $pdfResponse->json('data.id');

        $this->withHeaders($headers)
            ->post("/api/v2/content/media/{$pdfId}/replace", [
                'file' => UploadedFile::fake()->image('nuevo.png', 400, 300),
            ])
            ->assertStatus(422);

        // 6. Archivo no seguro (HTML/SVG) → 422.
        $this->withHeaders($headers)
            ->post('/api/v2/content/media', [
                'file' => UploadedFile::fake()->createWithContent('xss.svg', '<svg onload="alert(1)"></svg>'),
                'module' => $this->mediaModule,
            ])
            ->assertStatus(422);

        // 7. FilePolicy: Admin no puede ver archivo privado ni editar/borrar archivos de SuperAdmin.
        $adminHeaders = $this->ingestionHeaders($this->admin);
        $this->withHeaders($adminHeaders)
            ->getJson("/api/v2/content/media/{$pdfId}")
            ->assertStatus(403);

        $this->withHeaders($adminHeaders)
            ->patchJson("/api/v2/content/media/{$fileId}", ['alt' => 'Intento ajeno'])
            ->assertStatus(403);

        $this->withHeaders($adminHeaders)
            ->deleteJson("/api/v2/content/media/{$fileId}")
            ->assertStatus(403);

        // 8. Ruta /media/{no-numerico} no cae en /{collection}/{slug} → 404.
        $this->withHeaders($headers)
            ->getJson('/api/v2/content/media/no-es-numero?platform=portfolio')
            ->assertStatus(404);

        // 9. DELETE /media/{file} devuelve 204 y elimina de BD y disco.
        $storedPath = File::query()->findOrFail($fileId)->storage_path_file;
        $this->assertFileExists($storedPath);

        $this->withHeaders($headers)
            ->deleteJson("/api/v2/content/media/{$fileId}")
            ->assertNoContent();

        $this->assertDatabaseMissing('files', ['id' => $fileId]);
        $this->assertFileDoesNotExist($storedPath);
    }

    // ── Ingesta completa, XSS, taxonomías, galería, portada y timestamps ─────

    #[Test]
    public function full_entry_creation_via_alias_sanitizes_xss_and_syncs_all_relations(): void
    {
        $headers = $this->ingestionHeaders($this->superAdmin);

        // Subir portada, archivo inline PDF y 2 imágenes de galería.
        $coverId = (int) $this->withHeaders($headers)
            ->post('/api/v2/content/media', [
                'file' => UploadedFile::fake()->image('cover.png', 900, 600),
                'module' => $this->mediaModule,
                'alt' => 'Portada LoRa',
            ])->assertStatus(201)->json('data.id');

        $pdfId = (int) $this->withHeaders($headers)
            ->post('/api/v2/content/media', [
                'file' => $this->createFakePdf('ficha.pdf'),
                'module' => $this->mediaModule,
                'title' => 'Ficha técnica',
            ])->assertStatus(201)->json('data.id');

        $galleryId1 = (int) $this->withHeaders($headers)
            ->post('/api/v2/content/media', [
                'file' => UploadedFile::fake()->image('gal1.png', 700, 500),
                'module' => $this->mediaModule,
                'alt' => 'Foto galería 1',
            ])->assertStatus(201)->json('data.id');

        $galleryId2 = (int) $this->withHeaders($headers)
            ->post('/api/v2/content/media', [
                'file' => UploadedFile::fake()->image('gal2.png', 700, 500),
                'module' => $this->mediaModule,
                'alt' => 'Foto galería 2',
            ])->assertStatus(201)->json('data.id');

        // Categoría raíz existente que jamás debe ser reparentada si llega como subcategoría.
        $existingRoot = Category::query()->create([
            'name' => 'Radiofrecuencia',
            'slug' => 'radiofrecuencia',
            'parent_id' => null,
            'color' => '#000000',
        ]);

        $markdownWithXss = "## Introducción\n\nTexto **seguro**.\n\n<script>alert('xss')</script>\n\n<img src=x onerror=\"alert(2)\">\n\n[Enlace malo](javascript:alert(3))";

        $createResponse = $this->withHeaders($headers)
            ->postJson('/api/v2/content/posts', [
                'platform' => 'portfolio',
                'locale' => 'es',
                'slug' => 'guia-antenas-lora',
                'title' => 'Guía práctica de antenas LoRa',
                'status' => 'published',
                'is_active' => true,
                'featured' => true,
                'description' => 'Resumen de antenas LoRa en banda ISM.',
                'content' => $markdownWithXss,
                'category' => 'Electrónica',
                'subcategory' => 'Radiofrecuencia',
                'categories' => ['Programación'],
                'tag' => 'LoRa',
                'tags' => ['Antenas', 'Comunicación'],
                'cover_file_id' => $coverId,
                'inline_file_ids' => [$pdfId],
                'gallery' => [
                    ['file_id' => $galleryId1, 'caption' => 'Mástil exterior', 'position' => 0],
                    ['file_id' => $galleryId2, 'caption' => 'Detalle conector', 'position' => 1],
                ],
                'youtube_url' => 'https://youtu.be/dQw4w9WgXcQ?t=10',
                'seo' => [
                    'title' => 'SEO Antenas LoRa',
                    'description' => 'Meta descripción optimizada para buscadores.',
                    'keywords' => 'lora, antenas, rf',
                ],
                'published_at' => '2026-12-07T11:00:00+01:00',
                'created_at' => '2026-12-01T10:30:00+01:00',
                'updated_at' => '2026-12-07T12:00:00+01:00',
                'extra' => [
                    'technologies' => ['ESP32', 'Programación C'],
                    'is_obsolete' => true,
                    'visibility' => ['home' => true, 'rss' => true],
                    'comments' => ['enabled' => true, 'anonymous' => false],
                    'metadata' => ['github' => 'https://github.com/raupulus/lora-demo'],
                    'seo' => ['robots' => 'index, follow', 'og_type' => 'article'],
                ],
            ])
            ->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.collection', 'blog')
            ->assertJsonPath('data.platform.slug', 'portfolio')
            ->assertJsonPath('data.slug', 'guia-antenas-lora')
            ->assertJsonPath('data.status', 'published')
            ->assertJsonPath('data.featured', true)
            ->assertJsonPath('data.is_obsolete', true)
            ->assertJsonPath('data.youtube_url', 'https://www.youtube.com/watch?v=dQw4w9WgXcQ')
            ->assertJsonPath('data.youtube_embed_url', 'https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ')
            ->assertJsonPath('data.cover.id', $coverId)
            ->assertJsonPath('data.seo.title', 'SEO Antenas LoRa')
            ->assertJsonPath('data.seo.description', 'Meta descripción optimizada para buscadores.')
            ->assertJsonPath('data.seo.image_id', $coverId)
            ->assertJsonPath('data.seo.og_type', 'article')
            ->assertJsonPath('data.metadata.github', 'https://github.com/raupulus/lora-demo')
            ->assertJsonPath('data.visibility.home', true)
            ->assertJsonPath('data.visibility.rss', true)
            ->assertJsonPath('data.comments.enabled', true)
            ->assertJsonPath('data.published_at', '2026-12-07T10:00:00.000000Z')
            ->assertJsonPath('data.created_at', '2026-12-01T09:30:00.000000Z')
            ->assertJsonPath('data.updated_at', '2026-12-07T11:00:00.000000Z');

        $contentId = (int) $createResponse->json('data.id');
        $returnedMarkdown = (string) $createResponse->json('data.content');

        // Verificar saneado XSS tanto en el Markdown almacenado como en el HTML servido.
        $this->assertStringNotContainsString('<script', $returnedMarkdown);
        $this->assertStringNotContainsString('onerror', $returnedMarkdown);

        $page = ContentPage::query()->where('content_id', $contentId)->firstOrFail();
        $this->assertStringNotContainsString('<script', (string) $page->content);
        $this->assertStringNotContainsString('onerror', (string) $page->content);
        $this->assertStringNotContainsString('javascript:', (string) $page->content);

        // Verificar tildes preservadas y que la categoría raíz existente no fue reparentada.
        $this->assertDatabaseHas('categories', ['slug' => 'electronica', 'name' => 'Electrónica']);
        $this->assertDatabaseHas('categories', ['slug' => 'programacion', 'name' => 'Programación']);
        $this->assertDatabaseHas('tags', ['slug' => 'comunicacion', 'name' => 'Comunicación']);
        $this->assertNull($existingRoot->fresh()->parent_id);

        // Verificar is_main = true en la categoría principal.
        $categoriesResponse = collect($createResponse->json('data.categories'));
        $mainCategory = $categoriesResponse->firstWhere('slug', 'electronica');
        $this->assertNotNull($mainCategory);
        $this->assertTrue($mainCategory['is_main']);

        // Verificar galería propia (aspect_ratio = free) y inline_files.
        $content = Content::query()->with('galleries')->findOrFail($contentId);
        $this->assertCount(1, $content->galleries);
        $this->assertSame(GalleryAspectRatioEnum::Free, $content->galleries->first()->aspect_ratio);
        $this->assertCount(2, $createResponse->json('data.gallery'));
        $this->assertSame('Foto galería 1', $createResponse->json('data.gallery.0.alt'));
        $this->assertCount(1, $createResponse->json('data.inline_files'));
        $this->assertSame($pdfId, $createResponse->json('data.inline_files.0.id'));
        $this->assertDatabaseHas('content_files', [
            'content_id' => $contentId,
            'file_id' => $pdfId,
            'unused_since' => null,
        ]);

        // Mismo slug en la misma plataforma → 409 Conflict.
        $this->withHeaders($headers)
            ->postJson('/api/v2/content/blog', [
                'platform' => 'portfolio',
                'slug' => 'guia-antenas-lora',
                'title' => 'Duplicado',
                'content' => 'Texto',
            ])
            ->assertStatus(409);

        // Mismo slug en OTRA plataforma → 201 Created.
        $this->withHeaders($headers)
            ->postJson('/api/v2/content/blog', [
                'platform' => 'chipiona',
                'slug' => 'guia-antenas-lora',
                'title' => 'Guía en Chipiona',
                'content' => 'Texto en otra plataforma',
            ])
            ->assertStatus(201)
            ->assertJsonPath('data.platform.slug', 'chipiona');

        // Slug reservado `highlights` → 422.
        $this->withHeaders($headers)
            ->postJson('/api/v2/content/blog', [
                'platform' => 'portfolio',
                'slug' => 'highlights',
                'title' => 'Reservado',
                'content' => 'Texto',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['slug']);
    }

    #[Test]
    public function patch_preserves_omitted_seo_subkeys_does_not_degrade_status_and_handles_domain_422(): void
    {
        $headers = $this->ingestionHeaders($this->superAdmin);

        $this->withHeaders($headers)
            ->postJson('/api/v2/content/blog', [
                'platform' => 'portfolio',
                'slug' => 'articulo-publicado',
                'title' => 'Artículo publicado',
                'status' => 'published',
                'content' => 'Contenido inicial.',
                'seo' => [
                    'title' => 'Título SEO original',
                    'description' => 'Descripción SEO original',
                    'keywords' => 'clave1, clave2',
                ],
            ])
            ->assertStatus(201);

        // PATCH con platform en query, status=null y solo seo.description:
        // NO degrada status a draft y NO pisa seo.title ni seo.keywords.
        $this->withHeaders($headers)
            ->patchJson('/api/v2/content/blog/articulo-publicado?platform=portfolio', [
                'status' => null,
                'seo' => [
                    'description' => 'Descripción SEO actualizada',
                ],
            ])
            ->assertOk()
            ->assertJsonPath('data.status', 'published')
            ->assertJsonPath('data.seo.title', 'Título SEO original')
            ->assertJsonPath('data.seo.description', 'Descripción SEO actualizada')
            ->assertJsonPath('data.seo.keywords', 'clave1, clave2');

        // Intentar pasar un contenido publicado a borrador dispara Content::applyPublicationRules()
        // y el renderer de ValidationException en bootstrap/app.php responde 422 (nunca 500).
        $this->withHeaders($headers)
            ->patchJson('/api/v2/content/blog/articulo-publicado', [
                'platform' => 'portfolio',
                'status' => 'draft',
            ])
            ->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonValidationErrors(['status_id']);

        // seo.description > 255 caracteres → 422.
        $this->withHeaders($headers)
            ->patchJson('/api/v2/content/blog/articulo-publicado', [
                'platform' => 'portfolio',
                'seo' => [
                    'description' => str_repeat('a', 256),
                ],
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['seo.description']);
    }

    #[Test]
    public function changing_cover_deletes_orphaned_cover_and_gallery_removal_preserves_shared_files(): void
    {
        $headers = $this->ingestionHeaders($this->superAdmin);

        $cover1Id = (int) $this->withHeaders($headers)
            ->post('/api/v2/content/media', [
                'file' => UploadedFile::fake()->image('cover1.png', 600, 400),
                'module' => $this->mediaModule,
            ])->assertStatus(201)->json('data.id');

        $cover2Id = (int) $this->withHeaders($headers)
            ->post('/api/v2/content/media', [
                'file' => UploadedFile::fake()->image('cover2.png', 600, 400),
                'module' => $this->mediaModule,
            ])->assertStatus(201)->json('data.id');

        $galleryFileId = (int) $this->withHeaders($headers)
            ->post('/api/v2/content/media', [
                'file' => UploadedFile::fake()->image('shared-gal.png', 600, 400),
                'module' => $this->mediaModule,
            ])->assertStatus(201)->json('data.id');

        $this->withHeaders($headers)
            ->postJson('/api/v2/content/blog', [
                'platform' => 'portfolio',
                'slug' => 'cambio-portada-y-galeria',
                'title' => 'Cambio de portada',
                'content' => 'Texto base',
                'cover_file_id' => $cover1Id,
                'gallery' => [
                    ['file_id' => $galleryFileId, 'caption' => 'Imagen compartible', 'position' => 0],
                ],
            ])
            ->assertStatus(201);

        $cover1Path = File::query()->findOrFail($cover1Id)->storage_path_file;

        // Reemplazar portada y vaciar galería:
        // - cover1 queda huérfana y debe eliminarse limpiamente;
        // - galleryFileId se desvincula de gallery_images pero el registro File permanece intacto.
        $this->withHeaders($headers)
            ->patchJson('/api/v2/content/blog/cambio-portada-y-galeria', [
                'platform' => 'portfolio',
                'cover_file_id' => $cover2Id,
                'gallery' => [],
            ])
            ->assertOk()
            ->assertJsonPath('data.cover.id', $cover2Id)
            ->assertJsonPath('data.gallery', []);

        $this->assertDatabaseMissing('files', ['id' => $cover1Id]);
        $this->assertFileDoesNotExist($cover1Path);

        $this->assertSame(0, GalleryImage::query()->where('image_id', $galleryFileId)->count());
        $this->assertDatabaseHas('files', ['id' => $galleryFileId]);
    }

    #[Test]
    public function locked_primary_page_returns_409_conflict_on_update(): void
    {
        $headers = $this->ingestionHeaders($this->superAdmin);

        $contentId = (int) $this->withHeaders($headers)
            ->postJson('/api/v2/content/blog', [
                'platform' => 'portfolio',
                'slug' => 'pagina-bloqueada',
                'title' => 'Página bloqueada',
                'content' => 'Versión 1',
            ])
            ->assertStatus(201)
            ->json('data.id');

        // Bloquear la página primaria por otro usuario (Admin).
        DB::table('content_pages')
            ->where('content_id', $contentId)
            ->update([
                'locked_by_user_id' => $this->admin->id,
                'locked_since' => now(),
                'locked_at' => now(),
                'lock_token' => 'tab-bloqueo-activo',
            ]);

        $this->withHeaders($headers)
            ->patchJson('/api/v2/content/blog/pagina-bloqueada', [
                'platform' => 'portfolio',
                'content' => 'Versión 2 en conflicto',
            ])
            ->assertStatus(409)
            ->assertJsonPath('success', false);
    }

    #[Test]
    public function admin_cannot_list_view_update_or_delete_superadmin_content(): void
    {
        $superHeaders = $this->ingestionHeaders($this->superAdmin);
        $adminHeaders = $this->ingestionHeaders($this->admin);

        // Contenido de SuperAdmin.
        $this->withHeaders($superHeaders)
            ->postJson('/api/v2/content/blog', [
                'platform' => 'portfolio',
                'slug' => 'entrada-superadmin',
                'title' => 'Entrada del SuperAdmin',
                'content' => 'Privado para Admin',
            ])
            ->assertStatus(201);

        // Contenido del propio Admin.
        $this->withHeaders($adminHeaders)
            ->postJson('/api/v2/content/blog', [
                'platform' => 'portfolio',
                'slug' => 'entrada-admin',
                'title' => 'Entrada del Admin',
                'content' => 'Gestionable por Admin',
            ])
            ->assertStatus(201);

        // Listado de Admin excluye la entrada del SuperAdmin.
        $listSlugs = collect(
            $this->withHeaders($adminHeaders)
                ->getJson('/api/v2/content/blog?platform=portfolio')
                ->assertOk()
                ->json('data')
        )->pluck('slug')->all();

        $this->assertContains('entrada-admin', $listSlugs);
        $this->assertNotContains('entrada-superadmin', $listSlugs);

        // Acceso directo del Admin sobre contenido del SuperAdmin → 403 en todos los verbos.
        $this->withHeaders($adminHeaders)
            ->getJson('/api/v2/content/blog/entrada-superadmin?platform=portfolio')
            ->assertStatus(403);

        $this->withHeaders($adminHeaders)
            ->putJson('/api/v2/content/blog/entrada-superadmin', [
                'platform' => 'portfolio',
                'title' => 'Modificado',
                'content' => 'Intento',
            ])
            ->assertStatus(403);

        $this->withHeaders($adminHeaders)
            ->patchJson('/api/v2/content/blog/entrada-superadmin', [
                'platform' => 'portfolio',
                'title' => 'Modificado',
            ])
            ->assertStatus(403);

        $this->withHeaders($adminHeaders)
            ->deleteJson('/api/v2/content/blog/entrada-superadmin?platform=portfolio')
            ->assertStatus(403);

        // El Admin sí puede consultar y eliminar su propia entrada.
        $this->withHeaders($adminHeaders)
            ->getJson('/api/v2/content/blog/entrada-admin?platform=portfolio')
            ->assertOk();

        $this->withHeaders($adminHeaders)
            ->deleteJson('/api/v2/content/blog/entrada-admin?platform=portfolio')
            ->assertNoContent();
    }

    #[Test]
    public function soft_delete_blocks_slug_reuse_in_same_platform_and_index_filters_work(): void
    {
        $headers = $this->ingestionHeaders($this->superAdmin);

        $this->withHeaders($headers)
            ->postJson('/api/v2/content/projects', [
                'platform' => 'portfolio',
                'slug' => 'estacion-solar',
                'title' => 'Estación solar',
                'status' => 'draft',
                'content' => 'Borrador inicial',
                'updated_at' => '2026-12-02T10:00:00Z',
            ])
            ->assertStatus(201);

        $this->withHeaders($headers)
            ->postJson('/api/v2/content/projects', [
                'platform' => 'portfolio',
                'slug' => 'monitor-energia',
                'title' => 'Monitor de energía',
                'status' => 'published',
                'content' => 'Publicado',
                'updated_at' => '2026-12-06T15:00:00Z',
            ])
            ->assertStatus(201);

        // Listado incluye borradores y soporta status, updated_since (con tz → UTC) y q.
        $this->withHeaders($headers)
            ->getJson('/api/v2/content/projects?platform=portfolio&status=draft')
            ->assertOk()
            ->assertJsonPath('meta.total', 1)
            ->assertJsonPath('data.0.slug', 'estacion-solar');

        $this->withHeaders($headers)
            ->getJson('/api/v2/content/projects?platform=portfolio&updated_since=2026-12-05T00:00:00%2B01:00&q=energia')
            ->assertOk()
            ->assertJsonPath('meta.total', 1)
            ->assertJsonPath('data.0.slug', 'monitor-energia');

        // Borrado lógico (204) y verificación de conflicto 409 con registro en papelera.
        $this->withHeaders($headers)
            ->deleteJson('/api/v2/content/projects/estacion-solar?platform=portfolio')
            ->assertNoContent();

        $this->assertSoftDeleted('contents', ['slug' => 'estacion-solar', 'platform_id' => $this->platformA->id]);

        $this->withHeaders($headers)
            ->postJson('/api/v2/content/projects', [
                'platform' => 'portfolio',
                'slug' => 'estacion-solar',
                'title' => 'Intento reutilizar slug en papelera',
                'content' => 'Debe responder 409',
            ])
            ->assertStatus(409);
    }

    #[Test]
    public function taxonomy_ignore_policy_skips_unknown_categories_and_tags(): void
    {
        config([
            'content_ingestion.unknown_categories_policy' => 'ignore',
            'content_ingestion.unknown_tags_policy' => 'ignore',
        ]);

        $headers = $this->ingestionHeaders($this->superAdmin);

        $response = $this->withHeaders($headers)
            ->postJson('/api/v2/content/blog', [
                'platform' => 'portfolio',
                'slug' => 'politica-ignorar',
                'title' => 'Política ignorar',
                'content' => 'Texto',
                'category' => 'Categoría Inventada',
                'tag' => 'Etiqueta Inventada',
            ])
            ->assertStatus(201)
            ->assertJsonPath('data.categories', [])
            ->assertJsonPath('data.tags', []);

        $this->assertDatabaseMissing('categories', ['slug' => 'categoria-inventada']);
        $this->assertDatabaseMissing('tags', ['slug' => 'etiqueta-inventada']);
        $this->assertSame('politica-ignorar', $response->json('data.slug'));
    }

    #[Test]
    public function unknown_collection_returns_404(): void
    {
        $headers = $this->ingestionHeaders($this->superAdmin);

        $this->withHeaders($headers)
            ->getJson('/api/v2/content/coleccion-desconocida?platform=portfolio')
            ->assertStatus(404)
            ->assertJsonPath('success', false);
    }

    #[Test]
    public function valid_content_file_rule_blocks_linking_private_file_of_superadmin_by_admin(): void
    {
        $superHeaders = $this->ingestionHeaders($this->superAdmin);
        $adminHeaders = $this->ingestionHeaders($this->admin);

        $privateImageId = (int) $this->withHeaders($superHeaders)
            ->post('/api/v2/content/media', [
                'file' => UploadedFile::fake()->image('privada.png', 500, 400),
                'module' => $this->mediaModule,
                'is_private' => 'true',
            ])
            ->assertStatus(201)
            ->json('data.id');

        $this->withHeaders($adminHeaders)
            ->postJson('/api/v2/content/blog', [
                'platform' => 'portfolio',
                'slug' => 'intento-imagen-privada',
                'title' => 'Intento imagen privada',
                'content' => 'Texto',
                'cover_file_id' => $privateImageId,
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['cover_file_id']);
    }

    #[Test]
    public function replacing_cover_keeps_previous_file_if_still_referenced_elsewhere(): void
    {
        $headers = $this->ingestionHeaders($this->superAdmin);

        $sharedCoverId = (int) $this->withHeaders($headers)
            ->post('/api/v2/content/media', [
                'file' => UploadedFile::fake()->image('shared-cover.png', 600, 400),
                'module' => $this->mediaModule,
            ])->assertStatus(201)->json('data.id');

        $newCoverId = (int) $this->withHeaders($headers)
            ->post('/api/v2/content/media', [
                'file' => UploadedFile::fake()->image('new-cover.png', 600, 400),
                'module' => $this->mediaModule,
            ])->assertStatus(201)->json('data.id');

        $this->withHeaders($headers)
            ->postJson('/api/v2/content/blog', [
                'platform' => 'portfolio',
                'slug' => 'post-a',
                'title' => 'Post A',
                'content' => 'Texto A',
                'cover_file_id' => $sharedCoverId,
            ])->assertStatus(201);

        $this->withHeaders($headers)
            ->postJson('/api/v2/content/blog', [
                'platform' => 'portfolio',
                'slug' => 'post-b',
                'title' => 'Post B',
                'content' => 'Texto B',
                'cover_file_id' => $sharedCoverId,
            ])->assertStatus(201);

        // Cambiar portada en post-a NO debe eliminar sharedCoverId porque post-b aún lo referencia.
        $this->withHeaders($headers)
            ->patchJson('/api/v2/content/blog/post-a', [
                'platform' => 'portfolio',
                'cover_file_id' => $newCoverId,
            ])->assertOk();

        $this->assertDatabaseHas('files', ['id' => $sharedCoverId]);
        $this->assertFileExists(File::query()->findOrFail($sharedCoverId)->storage_path_file);
    }

    #[Test]
    public function scheduled_status_validation_and_put_restoring_soft_deleted_seo_and_metadata(): void
    {
        $headers = $this->ingestionHeaders($this->superAdmin);

        // Programado sin fecha → Content::applyPublicationRules() lanza ValidationException → 422 (nunca 500).
        $this->withHeaders($headers)
            ->postJson('/api/v2/content/blog', [
                'platform' => 'portfolio',
                'slug' => 'programado-sin-fecha',
                'title' => 'Programado sin fecha',
                'status' => 'scheduled',
                'content' => 'Texto',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['scheduled_at']);

        // Programado con fecha en extra.scheduled_at → 201 y fecha normalizada a UTC.
        $created = $this->withHeaders($headers)
            ->postJson('/api/v2/content/blog', [
                'platform' => 'portfolio',
                'slug' => 'programado-con-fecha',
                'title' => 'Programado con fecha',
                'status' => 'scheduled',
                'content' => 'Texto inicial',
                'youtube_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'extra' => [
                    'scheduled_at' => '2027-01-15T12:00:00+01:00',
                ],
            ])
            ->assertStatus(201)
            ->assertJsonPath('data.status', 'programmed')
            ->assertJsonPath('data.scheduled_at', '2027-01-15T11:00:00.000000Z');

        $contentId = (int) $created->json('data.id');

        // Simular soft-delete de content_seo y content_metadata y actualizar con PUT:
        // debe restaurar las filas existentes sin duplicarlas.
        ContentSeo::query()->where('content_id', $contentId)->delete();
        ContentMetadata::query()->where('content_id', $contentId)->delete();

        $this->withHeaders($headers)
            ->putJson('/api/v2/content/blog/programado-con-fecha', [
                'platform' => 'portfolio',
                'title' => 'Programado actualizado',
                'content' => 'Texto actualizado',
                'youtube_url' => 'https://www.youtube.com/shorts/abcdefghijk',
                'seo' => [
                    'title' => 'SEO restaurado',
                    'description' => 'Descripción restaurada',
                ],
            ])
            ->assertOk()
            ->assertJsonPath('data.title', 'Programado actualizado')
            ->assertJsonPath('data.youtube_url', 'https://www.youtube.com/watch?v=abcdefghijk')
            ->assertJsonPath('data.youtube_embed_url', 'https://www.youtube-nocookie.com/embed/abcdefghijk')
            ->assertJsonPath('data.seo.title', 'SEO restaurado');

        $this->assertSame(1, ContentSeo::withTrashed()->where('content_id', $contentId)->count());
        $this->assertSame(1, ContentMetadata::withTrashed()->where('content_id', $contentId)->count());
    }

    #[Test]
    public function admin_changing_cover_cannot_delete_superadmin_owned_public_file(): void
    {
        $superHeaders = $this->ingestionHeaders($this->superAdmin);
        $adminHeaders = $this->ingestionHeaders($this->admin);

        // SuperAdmin sube una imagen pública.
        $superPublicFileId = (int) $this->withHeaders($superHeaders)
            ->post('/api/v2/content/media', [
                'file' => UploadedFile::fake()->image('super-public.png', 600, 400),
                'module' => $this->mediaModule,
                'is_private' => 'false',
            ])
            ->assertStatus(201)
            ->json('data.id');

        $superFilePath = File::query()->findOrFail($superPublicFileId)->storage_path_file;

        // Admin vincula esa imagen pública como portada de su propio artículo y luego la quita.
        $this->withHeaders($adminHeaders)
            ->postJson('/api/v2/content/blog', [
                'platform' => 'portfolio',
                'slug' => 'post-admin-portada-ajena',
                'title' => 'Post Admin con portada ajena',
                'content' => 'Texto inicial',
                'cover_file_id' => $superPublicFileId,
            ])
            ->assertStatus(201);

        $this->withHeaders($adminHeaders)
            ->patchJson('/api/v2/content/blog/post-admin-portada-ajena', [
                'platform' => 'portfolio',
                'cover_file_id' => null,
            ])
            ->assertOk()
            ->assertJsonPath('data.cover', null);

        // FilePolicy::delete debe impedir que el Admin destruya el archivo del SuperAdmin.
        $this->assertDatabaseHas('files', ['id' => $superPublicFileId]);
        $this->assertFileExists($superFilePath);
    }

    #[Test]
    public function shared_gallery_collision_returns_exclusive_api_gallery_without_mutating_shared_gallery(): void
    {
        $headers = $this->ingestionHeaders($this->superAdmin);

        $sharedImgId = (int) $this->withHeaders($headers)
            ->post('/api/v2/content/media', [
                'file' => UploadedFile::fake()->image('shared-gal.png', 600, 400),
                'module' => $this->mediaModule,
                'alt' => 'Foto compartida',
            ])->assertStatus(201)->json('data.id');

        $apiImgId = (int) $this->withHeaders($headers)
            ->post('/api/v2/content/media', [
                'file' => UploadedFile::fake()->image('api-gal.png', 600, 400),
                'module' => $this->mediaModule,
                'alt' => 'Foto exclusiva API',
            ])->assertStatus(201)->json('data.id');

        $content1Id = (int) $this->withHeaders($headers)
            ->postJson('/api/v2/content/blog', [
                'platform' => 'portfolio',
                'slug' => 'post-galeria-1',
                'title' => 'Post Galería 1',
                'content' => 'Texto 1',
            ])->assertStatus(201)->json('data.id');

        $content2Id = (int) $this->withHeaders($headers)
            ->postJson('/api/v2/content/blog', [
                'platform' => 'portfolio',
                'slug' => 'post-galeria-2',
                'title' => 'Post Galería 2',
                'content' => 'Texto 2',
            ])->assertStatus(201)->json('data.id');

        // Adjuntar una galería compartida (order = 0) a ambos contenidos como haría Filament.
        $sharedGallery = Gallery::query()->create([
            'user_id' => $this->superAdmin->id,
            'image_id' => $sharedImgId,
            'name' => 'Galería compartida',
            'aspect_ratio' => GalleryAspectRatioEnum::Free,
        ]);
        GalleryImage::query()->create([
            'gallery_id' => $sharedGallery->id,
            'image_id' => $sharedImgId,
            'order' => 0,
            'caption' => 'Compartida',
        ]);

        Content::query()->findOrFail($content1Id)->galleries()->attach($sharedGallery->id, ['order' => 0]);
        Content::query()->findOrFail($content2Id)->galleries()->attach($sharedGallery->id, ['order' => 0]);

        // PATCH con gallery[] sobre post-galeria-1 debe crear y devolver la galería exclusiva, nunca la compartida.
        $this->withHeaders($headers)
            ->patchJson('/api/v2/content/blog/post-galeria-1', [
                'platform' => 'portfolio',
                'gallery' => [
                    ['file_id' => $apiImgId, 'caption' => 'Exclusiva API', 'position' => 0],
                ],
            ])
            ->assertOk()
            ->assertJsonCount(1, 'data.gallery')
            ->assertJsonPath('data.gallery.0.id', $apiImgId)
            ->assertJsonPath('data.gallery.0.caption', 'Exclusiva API');

        // GET debe devolver también la galería exclusiva.
        $this->withHeaders($headers)
            ->getJson('/api/v2/content/blog/post-galeria-1?platform=portfolio')
            ->assertOk()
            ->assertJsonCount(1, 'data.gallery')
            ->assertJsonPath('data.gallery.0.id', $apiImgId);

        // Vaciar gallery[] vacía la galería exclusiva y devuelve [] (sin caer a la compartida).
        $this->withHeaders($headers)
            ->patchJson('/api/v2/content/blog/post-galeria-1', [
                'platform' => 'portfolio',
                'gallery' => [],
            ])
            ->assertOk()
            ->assertJsonPath('data.gallery', []);

        // La galería compartida permanece intacta para post-galeria-2.
        $this->assertSame(1, GalleryImage::query()->where('gallery_id', $sharedGallery->id)->count());
    }

    #[Test]
    public function patch_updating_content_without_inline_file_ids_preserves_previously_declared_inline_files(): void
    {
        $headers = $this->ingestionHeaders($this->superAdmin);

        $pdfId = (int) $this->withHeaders($headers)
            ->post('/api/v2/content/media', [
                'file' => $this->createFakePdf('adjunto-declarado.pdf'),
                'module' => $this->mediaModule,
            ])->assertStatus(201)->json('data.id');

        $contentId = (int) $this->withHeaders($headers)
            ->postJson('/api/v2/content/blog', [
                'platform' => 'portfolio',
                'slug' => 'post-inline-declarado',
                'title' => 'Post con adjunto declarado',
                'content' => 'Texto sin enlace directo al PDF.',
                'inline_file_ids' => [$pdfId],
            ])
            ->assertStatus(201)
            ->assertJsonCount(1, 'data.inline_files')
            ->assertJsonPath('data.inline_files.0.id', $pdfId)
            ->json('data.id');

        // PATCH que edita solo el Markdown sin reenviar inline_file_ids no debe marcarlo como unused.
        $this->withHeaders($headers)
            ->patchJson('/api/v2/content/blog/post-inline-declarado', [
                'platform' => 'portfolio',
                'content' => 'Texto editado que sigue sin enlazar el PDF.',
            ])
            ->assertOk()
            ->assertJsonCount(1, 'data.inline_files')
            ->assertJsonPath('data.inline_files.0.id', $pdfId);

        $this->assertDatabaseHas('content_files', [
            'content_id' => $contentId,
            'file_id' => $pdfId,
            'unused_since' => null,
        ]);
    }

    #[Test]
    public function locked_primary_page_returns_409_conflict_on_title_only_patch_and_invalid_distribution_returns_422(): void
    {
        $headers = $this->ingestionHeaders($this->superAdmin);

        // extra.seo.distribution fuera del enum PostgreSQL ('global', 'local', 'ui') → 422 (nunca 500).
        $this->withHeaders($headers)
            ->postJson('/api/v2/content/blog', [
                'platform' => 'portfolio',
                'slug' => 'distribucion-invalida',
                'title' => 'Distribución inválida',
                'content' => 'Texto',
                'extra' => [
                    'seo' => ['distribution' => 'planeta-marte'],
                ],
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['extra.seo.distribution']);

        $contentId = (int) $this->withHeaders($headers)
            ->postJson('/api/v2/content/blog', [
                'platform' => 'portfolio',
                'slug' => 'bloqueo-solo-titulo',
                'title' => 'Título original',
                'content' => 'Cuerpo original',
            ])->assertStatus(201)->json('data.id');

        DB::table('content_pages')
            ->where('content_id', $contentId)
            ->update([
                'locked_by_user_id' => $this->admin->id,
                'locked_since' => now(),
                'locked_at' => now(),
                'lock_token' => 'tab-bloqueo-titulo',
            ]);

        // PATCH solo de title sobre página bloqueada por otro editor también debe responder 409.
        $this->withHeaders($headers)
            ->patchJson('/api/v2/content/blog/bloqueo-solo-titulo', [
                'platform' => 'portfolio',
                'title' => 'Título pisado',
            ])
            ->assertStatus(409);

        $this->assertSame('Título original', ContentPage::query()->where('content_id', $contentId)->value('title'));
    }

    #[Test]
    public function corrupt_image_and_pixel_bomb_are_rejected_with_422_without_orphan_files(): void
    {
        $headers = $this->ingestionHeaders($this->superAdmin);

        // 1. PNG corrupto (cabecera PNG + basura) → 422 sin dejar ficheros huérfanos ni filas en BD.
        $corruptPng = "\x89PNG\r\n\x1a\n".str_repeat("\x00\xffcorrupt", 32);
        $this->withHeaders($headers)
            ->post('/api/v2/content/media', [
                'file' => UploadedFile::fake()->createWithContent('corrupt.png', $corruptPng),
                'module' => $this->mediaModule,
            ])
            ->assertStatus(422);

        $this->assertSame(0, File::query()->where('module', $this->mediaModule)->count());

        // 2. Pixel bomb PNG (IHDR válido declarando 10000x10000 > MAX_IMAGE_SOURCE_DIMENSION) → 422.
        $ihdrData = pack('NNCCCCC', 10000, 10000, 8, 2, 0, 0, 0);
        $ihdrChunk = pack('N', strlen($ihdrData)).'IHDR'.$ihdrData.pack('N', crc32('IHDR'.$ihdrData));
        $iendChunk = pack('N', 0).'IEND'.pack('N', crc32('IEND'));
        $pixelBombPng = "\x89PNG\r\n\x1a\n".$ihdrChunk.$iendChunk;

        $this->withHeaders($headers)
            ->post('/api/v2/content/media', [
                'file' => UploadedFile::fake()->createWithContent('bomb.png', $pixelBombPng),
                'module' => $this->mediaModule,
            ])
            ->assertStatus(422);

        $this->assertSame(0, File::query()->where('module', $this->mediaModule)->count());

        // También rechaza pixel bomb en POST /media/{file}/replace conservando intacta la imagen original.
        $validId = (int) $this->withHeaders($headers)
            ->post('/api/v2/content/media', [
                'file' => UploadedFile::fake()->image('ok.png', 500, 400),
                'module' => $this->mediaModule,
            ])->assertStatus(201)->json('data.id');

        $this->withHeaders($headers)
            ->post("/api/v2/content/media/{$validId}/replace", [
                'file' => UploadedFile::fake()->createWithContent('bomb.png', $pixelBombPng),
            ])
            ->assertStatus(422);

        $this->assertSame(500, (int) File::query()->findOrFail($validId)->width);
    }

    #[Test]
    public function replace_image_restores_disk_files_on_failure_and_converts_legacy_png(): void
    {
        $headers = $this->ingestionHeaders($this->superAdmin);

        $fileId = (int) $this->withHeaders($headers)
            ->post('/api/v2/content/media', [
                'file' => UploadedFile::fake()->image('original.png', 800, 600),
                'module' => $this->mediaModule,
            ])->assertStatus(201)->json('data.id');

        $file = File::query()->with(['fileType', 'thumbnails'])->findOrFail($fileId);
        $originalMainHash = hash_file('sha256', $file->storage_path_file);
        $originalThumbHashes = [];
        foreach ($file->thumbnails as $thumb) {
            $originalThumbHashes[$thumb->id] = hash_file('sha256', $thumb->storage_path_file);
        }

        // Inyectar un fallo a mitad de la transacción al actualizar miniaturas y comprobar rollback byte a byte.
        $shouldFail = true;
        $mainFileOverwrittenBeforeFailure = false;
        FileThumbnail::saving(function () use (&$shouldFail, &$mainFileOverwrittenBeforeFailure, $file, $originalMainHash): void {
            if ($shouldFail) {
                $mainFileOverwrittenBeforeFailure = hash_file('sha256', $file->storage_path_file) !== $originalMainHash;

                throw new RuntimeException('Fallo simulado en disco/BD durante replaceImage');
            }
        });

        try {
            app(ContentMediaService::class)->replaceImage(
                $file,
                UploadedFile::fake()->image('fallida.png', 1000, 500),
            );
            $this->fail('replaceImage() debía propagar el fallo simulado tras restaurar los ficheros.');
        } catch (RuntimeException $e) {
            $this->assertStringContainsString('Fallo simulado', $e->getMessage());
        } finally {
            $shouldFail = false;
        }

        // Confirmar que el archivo principal SÍ se había sobrescrito antes del fallo y luego fue restaurado.
        $this->assertTrue($mainFileOverwrittenBeforeFailure);

        $restored = File::query()->with('thumbnails')->findOrFail($fileId);
        $this->assertSame(800, (int) $restored->width);
        $this->assertSame($originalMainHash, hash_file('sha256', $restored->storage_path_file));
        foreach ($restored->thumbnails as $thumb) {
            $this->assertSame($originalThumbHashes[$thumb->id], hash_file('sha256', $thumb->storage_path_file));
        }

        // Probar reemplazo de un registro legacy guardado originalmente en .png:
        // debe generar .webp conservando el id y dejar los nuevos píxeles listos.
        $legacyDir = storage_path('app/public/'.$this->mediaModule);
        if (! is_dir($legacyDir)) {
            mkdir($legacyDir, 0755, true);
        }
        $legacyPngPath = $legacyDir.'/legacy-sample.png';
        $fakeLegacyPng = UploadedFile::fake()->image('legacy-sample.png', 400, 300);
        copy((string) $fakeLegacyPng->getRealPath(), $legacyPngPath);
        $pngType = FileType::addFileType('image/png', 'png');

        $legacyFile = File::query()->create([
            'user_id' => $this->superAdmin->id,
            'file_type_id' => $pngType?->id,
            'module' => $this->mediaModule,
            'path' => $this->mediaModule,
            'storage_path' => 'public/'.$this->mediaModule,
            'name' => 'legacy-sample.png',
            'original_name' => 'legacy-sample.png',
            'width' => 400,
            'height' => 300,
            'size' => (int) filesize($legacyPngPath),
            'alt' => '',
            'title' => '',
            'is_private' => false,
        ]);

        $replaced = app(ContentMediaService::class)->replaceImage(
            $legacyFile,
            UploadedFile::fake()->image('nueva-version.jpg', 900, 600),
        );

        $this->assertSame($legacyFile->id, $replaced->id);
        $this->assertSame('legacy-sample.webp', $replaced->name);
        $this->assertSame('image/webp', $replaced->fileType?->mime);
        $this->assertSame(900, (int) $replaced->width);
        $this->assertFileExists($replaced->storage_path_file);
    }

    #[Test]
    public function content_ingestion_rate_limiters_return_429_with_retry_after_when_active(): void
    {
        $headers = $this->ingestionHeaders($this->superAdmin);

        RateLimiter::for('content-ingestion', static fn (Request $request) => Limit::perMinute(1)->by('test-ci-'.sha1((string) $request->bearerToken())));
        RateLimiter::for('content-ingestion-media', static fn (Request $request) => Limit::perMinute(1)->by('test-cim-'.sha1((string) $request->bearerToken())));

        try {
            $this->withHeaders($headers)
                ->getJson('/api/v2/content/collections')
                ->assertOk();

            $throttled = $this->withHeaders($headers)
                ->getJson('/api/v2/content/collections')
                ->assertStatus(429)
                ->assertJsonPath('success', false);

            $throttled->assertHeader('Retry-After');
        } finally {
            RateLimiter::for('content-ingestion', static fn () => Limit::none());
            RateLimiter::for('content-ingestion-media', static fn () => Limit::none());
        }
    }

    #[Test]
    public function ingested_content_reflects_immediately_in_public_api_lifecycle(): void
    {
        $headers = $this->ingestionHeaders($this->superAdmin);

        // 1. Borrador creado por ingesta NO es visible en la API pública.
        $this->withHeaders($headers)
            ->postJson('/api/v2/content/blog', [
                'platform' => 'portfolio',
                'slug' => 'ciclo-vida-publico',
                'title' => 'Ciclo de vida público',
                'status' => 'draft',
                'content' => "## Encabezado\n\nContenido inicial en **Markdown**.",
            ])
            ->assertStatus(201);

        $this->getJson('/api/v2/platforms/portfolio/contents/ciclo-vida-publico')
            ->assertStatus(404);

        // 2. Publicar vía PATCH invalida caché y se refleja de inmediato en la API pública.
        $this->withHeaders($headers)
            ->patchJson('/api/v2/content/blog/ciclo-vida-publico', [
                'platform' => 'portfolio',
                'status' => 'published',
            ])
            ->assertOk()
            ->assertJsonPath('data.status', 'published')
            ->assertJsonPath('data.is_active', true);

        $this->getJson('/api/v2/platforms/portfolio/contents/ciclo-vida-publico')
            ->assertOk()
            ->assertJsonPath('data.slug', 'ciclo-vida-publico')
            ->assertJsonPath('data.title', 'Ciclo de vida público');

        // 3. Ocultar con is_active = false lo retira al instante de la API pública.
        $this->withHeaders($headers)
            ->patchJson('/api/v2/content/blog/ciclo-vida-publico', [
                'platform' => 'portfolio',
                'is_active' => false,
            ])
            ->assertOk()
            ->assertJsonPath('data.is_active', false);

        $this->getJson('/api/v2/platforms/portfolio/contents/ciclo-vida-publico')
            ->assertStatus(404);

        // 4. Reactivar y luego eliminar lógicamente refleja ambos estados sin caché obsoleta.
        $this->withHeaders($headers)
            ->patchJson('/api/v2/content/blog/ciclo-vida-publico', [
                'platform' => 'portfolio',
                'is_active' => true,
            ])
            ->assertOk();

        $this->getJson('/api/v2/platforms/portfolio/contents/ciclo-vida-publico')
            ->assertOk();

        $this->withHeaders($headers)
            ->deleteJson('/api/v2/content/blog/ciclo-vida-publico?platform=portfolio')
            ->assertNoContent();

        $this->getJson('/api/v2/platforms/portfolio/contents/ciclo-vida-publico')
            ->assertStatus(404);
    }

    #[Test]
    public function rich_markdown_survives_symfony_html_sanitizer_while_blocking_advanced_xss_and_raw_blocks(): void
    {
        $headers = $this->ingestionHeaders($this->superAdmin);

        $richMarkdown = <<<'MD'
## Tabla y código

| Parámetro | Valor |
| --- | --- |
| Frecuencia | 868 MHz |

```php
echo "hola";
```

- [x] Tarea completada
- [ ] Pendiente

> Cita técnica verificada.

[Enlace seguro](https://raupulus.dev)
![Imagen relativa](/file/get/content/1/demo.webp)
![Imagen maliciosa](data:text/html;base64,PHNjcmlwdD5hbGVydCgxKTwvc2NyaXB0Pg==)

<svg onload="alert(1)"><script>alert(2)</script></svg>
<iframe src="https://evil.example/embed"></iframe>
<details open ontoggle="alert(3)">Detalle seguro</details>
<a href="javascript:alert(4)">Mal enlace</a>
MD;

        $response = $this->withHeaders($headers)
            ->postJson('/api/v2/content/blog', [
                'platform' => 'portfolio',
                'slug' => 'markdown-rico-y-xss',
                'title' => 'Markdown rico y saneado XSS',
                'content' => $richMarkdown,
            ])
            ->assertStatus(201);

        $contentId = (int) $response->json('data.id');
        $servedHtml = (string) ContentPage::query()->where('content_id', $contentId)->value('content');

        // Elementos legítimos de Markdown GFM conservados tras Symfony HtmlSanitizer.
        $this->assertStringContainsString('<table>', $servedHtml);
        $this->assertStringContainsString('<code class="language-php">', $servedHtml);
        $this->assertStringContainsString('<blockquote>', $servedHtml);
        $this->assertStringContainsString('href="https://raupulus.dev"', $servedHtml);
        $this->assertStringContainsString('src="/file/get/content/1/demo.webp"', $servedHtml);
        $this->assertStringContainsString('type="checkbox"', $servedHtml);

        // Vectores XSS completamente neutralizados en el HTML servido.
        $this->assertStringNotContainsString('<svg', $servedHtml);
        $this->assertStringNotContainsString('<script', $servedHtml);
        $this->assertStringNotContainsString('<iframe', $servedHtml);
        $this->assertStringNotContainsString('onload', $servedHtml);
        $this->assertStringNotContainsString('ontoggle', $servedHtml);
        $this->assertStringNotContainsString('javascript:', $servedHtml);
        $this->assertStringNotContainsString('data:text/html', $servedHtml);

        // Un bloque Editor.js de tipo `raw` inyectado vía Markdown debe rechazarse con 422.
        $wrappedRaw = app(ContentFormatConverter::class)->wrapBlock([
            'type' => 'raw',
            'data' => ['html' => '<script>alert("raw")</script>'],
        ]);

        $this->withHeaders($headers)
            ->postJson('/api/v2/content/blog', [
                'platform' => 'portfolio',
                'slug' => 'bloque-raw-prohibido',
                'title' => 'Bloque raw prohibido',
                'content' => $wrappedRaw,
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['content']);
    }

    #[Test]
    public function cross_collection_slug_conflict_duplicate_gallery_dedup_and_partial_extra_patch_edges(): void
    {
        $headers = $this->ingestionHeaders($this->superAdmin);

        $coverId = (int) $this->withHeaders($headers)
            ->post('/api/v2/content/media', [
                'file' => UploadedFile::fake()->image('cover-edge.png', 600, 400),
                'module' => $this->mediaModule,
            ])->assertStatus(201)->json('data.id');

        $galId = (int) $this->withHeaders($headers)
            ->post('/api/v2/content/media', [
                'file' => UploadedFile::fake()->image('gal-edge.png', 600, 400),
                'module' => $this->mediaModule,
            ])->assertStatus(201)->json('data.id');

        $this->withHeaders($headers)
            ->postJson('/api/v2/content/blog', [
                'platform' => 'portfolio',
                'slug' => 'slug-compartido-tipo',
                'title' => 'Entrada blog',
                'content' => 'Texto base.',
                'category' => 'Redes',
                'tag' => 'Wifi',
                'cover_file_id' => $coverId,
                // Duplicado intencional del mismo file_id: debe deduplicarse sin error 500.
                'gallery' => [
                    ['file_id' => $galId, 'caption' => 'Primera aparición', 'position' => 0],
                    ['file_id' => $galId, 'caption' => 'Duplicada ignorada', 'position' => 1],
                ],
                'extra' => [
                    'technologies' => ['PHP', 'PostgreSQL'],
                    'metadata' => [
                        'web' => 'https://raupulus.dev',
                        'github' => 'https://github.com/raupulus/repo-v1',
                    ],
                ],
            ])
            ->assertStatus(201)
            ->assertJsonCount(1, 'data.gallery')
            ->assertJsonPath('data.gallery.0.caption', 'Primera aparición')
            ->assertJsonPath('data.seo.image_id', $coverId);

        // El mismo slug en otra colección ('pages') de la MISMA plataforma → 409 Conflict;
        // y GET en 'pages' → 404 Not Found.
        $this->withHeaders($headers)
            ->postJson('/api/v2/content/pages', [
                'platform' => 'portfolio',
                'slug' => 'slug-compartido-tipo',
                'title' => 'Choque con blog',
                'content' => 'No permitido.',
            ])
            ->assertStatus(409);

        $this->withHeaders($headers)
            ->getJson('/api/v2/content/pages/slug-compartido-tipo?platform=portfolio')
            ->assertStatus(404);

        // PATCH parcial de extra.metadata preserva `web`, desvincula `extra.seo.image_id` sin tocar portada,
        // y vaciar categories/tags/technologies limpia todas las relaciones.
        $this->withHeaders($headers)
            ->patchJson('/api/v2/content/blog/slug-compartido-tipo', [
                'platform' => 'portfolio',
                'categories' => [],
                'tags' => [],
                'extra' => [
                    'technologies' => [],
                    'metadata' => [
                        'github' => 'https://github.com/raupulus/repo-v2',
                    ],
                    'seo' => [
                        'image_id' => null,
                    ],
                ],
            ])
            ->assertOk()
            ->assertJsonPath('data.categories', [])
            ->assertJsonPath('data.tags', [])
            ->assertJsonPath('data.technologies', [])
            ->assertJsonPath('data.metadata.web', 'https://raupulus.dev')
            ->assertJsonPath('data.metadata.github', 'https://github.com/raupulus/repo-v2')
            ->assertJsonPath('data.cover.id', $coverId)
            ->assertJsonPath('data.seo.image_id', null);
    }

    #[Test]
    public function media_mutations_invalidate_public_api_cache_immediately(): void
    {
        $headers = $this->ingestionHeaders($this->superAdmin);

        $coverId = (int) $this->withHeaders($headers)
            ->post('/api/v2/content/media', [
                'file' => UploadedFile::fake()->image('cache-cover.png', 600, 400),
                'module' => $this->mediaModule,
                'alt' => 'Alt inicial',
            ])
            ->assertStatus(201)
            ->json('data.id');

        $this->withHeaders($headers)
            ->postJson('/api/v2/content/blog', [
                'platform' => 'portfolio',
                'slug' => 'cache-media-publica',
                'title' => 'Caché multimedia pública',
                'status' => 'published',
                'cover_file_id' => $coverId,
                'content' => 'Contenido publicado con portada.',
            ])
            ->assertStatus(201);

        // 1. Calentar caché de la API pública.
        $this->getJson('/api/v2/platforms/portfolio/contents/cache-media-publica')
            ->assertOk()
            ->assertJsonPath('data.image.alt', 'Alt inicial');

        // 2. PATCH /media/{file} invalida caché y actualiza alt de inmediato en la API pública.
        $this->withHeaders($headers)
            ->patchJson("/api/v2/content/media/{$coverId}", [
                'alt' => 'Alt actualizado en caliente',
            ])
            ->assertOk();

        $this->getJson('/api/v2/platforms/portfolio/contents/cache-media-publica')
            ->assertOk()
            ->assertJsonPath('data.image.alt', 'Alt actualizado en caliente');

        // 3. POST /media/{file}/replace invalida caché y refleja las nuevas miniaturas/dimensiones.
        $this->withHeaders($headers)
            ->post("/api/v2/content/media/{$coverId}/replace", [
                'file' => UploadedFile::fake()->image('cache-cover-v2.png', 1280, 720),
            ])
            ->assertOk()
            ->assertJsonPath('data.width', 1280);

        $publicAfterReplace = $this->getJson('/api/v2/platforms/portfolio/contents/cache-media-publica')
            ->assertOk();
        $this->assertNotEmpty($publicAfterReplace->json('data.image.thumbnails.large'));

        // 4. DELETE /media/{file} invalida caché y retira la portada borrada de la respuesta pública.
        $this->withHeaders($headers)
            ->deleteJson("/api/v2/content/media/{$coverId}")
            ->assertNoContent();

        $this->getJson('/api/v2/platforms/portfolio/contents/cache-media-publica')
            ->assertOk()
            ->assertJsonPath('data.image', null);
    }

    #[Test]
    public function put_full_replacement_clears_omitted_technologies_and_metadata_while_query_platform_works(): void
    {
        $headers = $this->ingestionHeaders($this->superAdmin);

        $this->withHeaders($headers)
            ->postJson('/api/v2/content/blog', [
                'platform' => 'portfolio',
                'slug' => 'put-reemplazo-completo',
                'title' => 'Entrada inicial',
                'content' => 'Cuerpo inicial.',
                'extra' => [
                    'technologies' => ['PHP', 'Laravel'],
                    'metadata' => [
                        'web' => 'https://raupulus.dev',
                        'github' => 'https://github.com/raupulus/demo',
                    ],
                ],
            ])
            ->assertStatus(201)
            ->assertJsonCount(2, 'data.technologies')
            ->assertJsonPath('data.metadata.web', 'https://raupulus.dev')
            ->assertJsonPath('data.metadata.github', 'https://github.com/raupulus/demo');

        // PUT con ?platform= en query (sin platform en body) debe limpiar tecnologías y metadata omitidos.
        $this->withHeaders($headers)
            ->putJson('/api/v2/content/blog/put-reemplazo-completo?platform=portfolio', [
                'title' => 'Entrada reemplazada',
                'content' => 'Cuerpo reemplazado.',
            ])
            ->assertOk()
            ->assertJsonPath('data.title', 'Entrada reemplazada')
            ->assertJsonPath('data.technologies', [])
            ->assertJsonPath('data.metadata.web', null)
            ->assertJsonPath('data.metadata.github', null);

        // PATCH con ?platform= en query sin platform en body funciona; con platform: null en body → 422.
        $this->withHeaders($headers)
            ->patchJson('/api/v2/content/blog/put-reemplazo-completo?platform=portfolio', [
                'title' => 'Título vía query platform',
            ])
            ->assertOk()
            ->assertJsonPath('data.title', 'Título vía query platform');

        $this->withHeaders($headers)
            ->patchJson('/api/v2/content/blog/put-reemplazo-completo?platform=portfolio', [
                'platform' => null,
                'title' => 'Debe fallar',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['platform']);
    }

    #[Test]
    public function unsafe_markdown_link_and_image_schemes_are_stripped_from_stored_markdown_while_preserving_code(): void
    {
        $headers = $this->ingestionHeaders($this->superAdmin);

        $markdown = <<<'MD'
## Seguridad en Markdown

[Enlace válido](https://raupulus.dev) y [Correo](mailto:public@raupulus.dev) y [Ancla](#seguridad)
![Imagen válida](/file/get/content/1/demo.webp)

[Enlace JS](javascript:alert(1))
[Enlace entidad](&#106;avascript:alert(2))
[Enlace referencia][malo]
![Imagen data](data:text/html;base64,PHNjcmlwdD5hbGVydCgxKTwvc2NyaXB0Pg==)
<javascript:alert(3)>

Ejemplo inline seguro: `[No tocar](javascript:alert(4))`

```markdown
[Bloque código intacto](javascript:alert(5))
```

[malo]: javascript:alert(6)
MD;

        $created = $this->withHeaders($headers)
            ->postJson('/api/v2/content/blog', [
                'platform' => 'portfolio',
                'slug' => 'markdown-esquemas-seguros',
                'title' => 'Esquemas seguros en Markdown',
                'content' => $markdown,
            ])
            ->assertStatus(201);

        $storedMarkdown = (string) $created->json('data.content');
        $contentId = (int) $created->json('data.id');
        $servedHtml = (string) ContentPage::query()->where('content_id', $contentId)->value('content');

        // Enlaces e imágenes legítimos y ejemplos en código conservados intactos.
        $this->assertStringContainsString('[Enlace válido](https://raupulus.dev)', $storedMarkdown);
        $this->assertStringContainsString('[Correo](mailto:public@raupulus.dev)', $storedMarkdown);
        $this->assertStringContainsString('[Ancla](#seguridad)', $storedMarkdown);
        $this->assertStringContainsString('![Imagen válida](/file/get/content/1/demo.webp)', $storedMarkdown);
        $this->assertStringContainsString('`[No tocar](javascript:alert(4))`', $storedMarkdown);
        $this->assertStringContainsString('[Bloque código intacto](javascript:alert(5))', $storedMarkdown);

        // Ningún enlace/imagen Markdown fuera de código conserva esquemas peligrosos en el Markdown guardado.
        $this->assertStringNotContainsString('[Enlace JS](javascript:', $storedMarkdown);
        $this->assertStringNotContainsString('&#106;avascript:', $storedMarkdown);
        $this->assertStringNotContainsString('data:text/html', $storedMarkdown);
        $this->assertStringNotContainsString('<javascript:', $storedMarkdown);
        $this->assertStringNotContainsString('[malo]: javascript:', $storedMarkdown);

        // Y tampoco en el HTML servido.
        $this->assertStringNotContainsString('href="javascript:', $servedHtml);
        $this->assertStringNotContainsString('data:text/html', $servedHtml);
    }

    #[Test]
    public function guides_and_dynamically_created_content_available_types_work_end_to_end(): void
    {
        $headers = $this->ingestionHeaders($this->superAdmin);

        Platform::factory()->create([
            'user_id' => $this->superAdmin->id,
            'slug' => 'laguialinux',
            'title' => 'La Guía Linux',
            'domain' => 'laguialinux.com',
        ]);

        // 1. Subir y gestionar una guía vía `/api/v2/content/guides` y su alias `/api/v2/content/guide`.
        $guideCreated = $this->withHeaders($headers)
            ->postJson('/api/v2/content/guides', [
                'platform' => 'laguialinux',
                'slug' => 'configurar-ufw-debian',
                'title' => 'Configurar UFW en Debian',
                'content' => "## UFW\n\n```bash\nsudo ufw enable\n```",
                'status' => 'published',
            ])
            ->assertStatus(201)
            ->assertJsonPath('data.collection', 'guides')
            ->assertJsonPath('data.type', 'guide')
            ->assertJsonPath('data.platform.slug', 'laguialinux');

        $this->withHeaders($headers)
            ->getJson('/api/v2/content/guide/configurar-ufw-debian?platform=laguialinux')
            ->assertOk()
            ->assertJsonPath('data.id', $guideCreated->json('data.id'))
            ->assertJsonPath('data.type', 'guide');

        // 2. Tipo nuevo creado dinámicamente en `content_available_types` (NO presente en config/content_ingestion.php).
        ContentAvailableType::query()->create([
            'name' => 'Chuleta',
            'plural_name' => 'Chuletas',
            'slug' => 'cheatsheet',
            'description' => 'Referencias rápidas de comandos',
        ]);

        // Debe aparecer automáticamente en `GET /api/v2/content/collections`.
        $discovery = $this->withHeaders($headers)
            ->getJson('/api/v2/content/collections')
            ->assertOk();

        $cheatsheetDescriptor = collect($discovery->json('data.collections'))
            ->firstWhere('type_slug', 'cheatsheet');

        $this->assertNotNull($cheatsheetDescriptor);
        $this->assertSame('cheatsheet', $cheatsheetDescriptor['key']);
        $this->assertSame('Chuletas', $cheatsheetDescriptor['label']);
        $this->assertContains('cheatsheets', $cheatsheetDescriptor['aliases']);

        // CRUD completo usando tanto su slug exacto como su plural dinámico.
        $this->withHeaders($headers)
            ->postJson('/api/v2/content/cheatsheet', [
                'platform' => 'laguialinux',
                'slug' => 'atajos-systemd',
                'title' => 'Atajos de systemd',
                'content' => 'Comandos esenciales de `systemctl`.',
            ])
            ->assertStatus(201)
            ->assertJsonPath('data.collection', 'cheatsheet')
            ->assertJsonPath('data.type', 'cheatsheet');

        $this->withHeaders($headers)
            ->getJson('/api/v2/content/cheatsheets/atajos-systemd?platform=laguialinux')
            ->assertOk()
            ->assertJsonPath('data.slug', 'atajos-systemd');

        $this->withHeaders($headers)
            ->patchJson('/api/v2/content/cheatsheets/atajos-systemd', [
                'platform' => 'laguialinux',
                'title' => 'Atajos esenciales de systemd',
            ])
            ->assertOk()
            ->assertJsonPath('data.title', 'Atajos esenciales de systemd');

        $this->withHeaders($headers)
            ->deleteJson('/api/v2/content/cheatsheet/atajos-systemd?platform=laguialinux')
            ->assertNoContent();

        // 3. `advertising` y `sponsored` del seeder también funcionan.
        $this->withHeaders($headers)
            ->postJson('/api/v2/content/advertising', [
                'platform' => 'laguialinux',
                'slug' => 'banner-lateral',
                'title' => 'Banner lateral',
                'content' => 'Contenido publicitario.',
            ])
            ->assertStatus(201)
            ->assertJsonPath('data.type', 'advertising');

        // 4. Un tipo que NO existe en `content_available_types` sigue devolviendo 404.
        $this->withHeaders($headers)
            ->getJson('/api/v2/content/tipo-inexistente?platform=laguialinux')
            ->assertStatus(404);
    }
}
