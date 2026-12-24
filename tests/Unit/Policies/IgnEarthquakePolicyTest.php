<?php

declare(strict_types=1);

namespace Tests\Unit\Policies;

use App\Enums\UserRoleEnum;
use App\Models\Ign\IgnEarthquake;
use App\Models\User;
use App\Policies\IgnEarthquakePolicy;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class IgnEarthquakePolicyTest extends TestCase
{
    private IgnEarthquakePolicy $policy;

    protected function setUp(): void
    {
        parent::setUp();

        $this->policy = new IgnEarthquakePolicy;
    }

    private function userWithRole(UserRoleEnum $role): User
    {
        $user = new User;
        $user->role_id = $role->value;

        return $user;
    }

    #[Test]
    public function admin_can_only_view_and_cannot_mutate(): void
    {
        $admin = $this->userWithRole(UserRoleEnum::Admin);
        $earthquake = new IgnEarthquake;

        $this->assertTrue($this->policy->viewAny($admin));
        $this->assertTrue($this->policy->view($admin, $earthquake));
        $this->assertFalse($this->policy->create($admin));
        $this->assertFalse($this->policy->update($admin, $earthquake));
        $this->assertFalse($this->policy->delete($admin, $earthquake));
        $this->assertFalse($this->policy->deleteAny($admin));
    }

    #[Test]
    public function editor_and_regular_user_cannot_view_or_mutate(): void
    {
        $earthquake = new IgnEarthquake;

        foreach ([UserRoleEnum::Editor, UserRoleEnum::User] as $role) {
            $user = $this->userWithRole($role);

            $this->assertFalse($this->policy->viewAny($user));
            $this->assertFalse($this->policy->view($user, $earthquake));
            $this->assertFalse($this->policy->create($user));
            $this->assertFalse($this->policy->update($user, $earthquake));
            $this->assertFalse($this->policy->delete($user, $earthquake));
            $this->assertFalse($this->policy->deleteAny($user));
        }
    }
}
