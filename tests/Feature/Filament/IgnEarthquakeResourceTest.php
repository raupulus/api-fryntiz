<?php

declare(strict_types=1);

namespace Tests\Feature\Filament;

use App\Enums\UserRoleEnum;
use App\Filament\Admin\Resources\Ign\IgnEarthquakes\IgnEarthquakeResource;
use App\Models\Ign\IgnEarthquake;
use App\Models\User;
use Database\Seeders\RolesTableSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class IgnEarthquakeResourceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        (new RolesTableSeeder)->run();
    }

    private function actAsRole(UserRoleEnum $role): User
    {
        $user = User::factory()->create([
            'role_id' => $role->value,
            'is_active' => true,
        ]);

        $this->actingAs($user);
        Filament::setServingStatus(true);
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        return $user;
    }

    #[Test]
    public function an_admin_sees_the_earthquakes_list_with_records(): void
    {
        IgnEarthquake::factory()->granada(4.6)->create();
        IgnEarthquake::factory()->gulfOfCadiz(3.1)->create();
        IgnEarthquake::factory()->gulfOfCadiz(1.8)->create();

        $this->actAsRole(UserRoleEnum::Admin);

        $this->get(IgnEarthquakeResource::getUrl('index', panel: 'admin'))
            ->assertSuccessful()
            ->assertSee('S CACÍN.GR')
            ->assertSee('GOLFO DE CÁDIZ');
    }

    #[Test]
    public function an_editor_cannot_open_the_earthquakes_list(): void
    {
        $this->actAsRole(UserRoleEnum::Editor);

        $this->get(IgnEarthquakeResource::getUrl('index', panel: 'admin'))
            ->assertForbidden();
    }

    #[Test]
    public function only_index_page_exists_for_read_only_resource(): void
    {
        $this->assertSame(['index'], array_keys(IgnEarthquakeResource::getPages()));
    }
}
