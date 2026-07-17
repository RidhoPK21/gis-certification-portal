<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleMatrixTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
    }

    private function userWithRole(string $roleCode): User
    {
        $user = User::factory()->create([
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        $roleId = Role::query()
            ->where('code', $roleCode)
            ->value('id');

        $this->assertNotNull(
            $roleId,
            "Role {$roleCode} tidak ditemukan."
        );

        $user->roles()->attach($roleId);

        return $user;
    }

    public function test_client_can_only_access_client_module(): void
    {
        $user = $this->userWithRole('client');

        $this->actingAs($user)
            ->get(route('client.applications.index'))
            ->assertOk();

        $this->actingAs($user)
            ->get(route('internal.applications.index'))
            ->assertForbidden();

        $this->actingAs($user)
            ->get(route('finance.index'))
            ->assertForbidden();

        $this->actingAs($user)
            ->get(route('audit.index'))
            ->assertForbidden();

        $this->actingAs($user)
            ->get(route('technical.index'))
            ->assertForbidden();

        $this->actingAs($user)
            ->get(route('superadmin.users.index'))
            ->assertForbidden();
    }

    public function test_admin_application_can_only_access_application_review_module(): void
    {
        $user = $this->userWithRole('admin_application');

        $this->actingAs($user)
            ->get(route('internal.applications.index'))
            ->assertOk();

        $this->actingAs($user)
            ->get(route('client.applications.index'))
            ->assertForbidden();

        $this->actingAs($user)
            ->get(route('finance.index'))
            ->assertForbidden();

        $this->actingAs($user)
            ->get(route('audit.index'))
            ->assertForbidden();

        $this->actingAs($user)
            ->get(route('technical.index'))
            ->assertForbidden();

        $this->actingAs($user)
            ->get(route('superadmin.users.index'))
            ->assertForbidden();
    }

    public function test_finance_can_only_access_finance_module(): void
    {
        $user = $this->userWithRole('finance');

        $this->actingAs($user)
            ->get(route('finance.index'))
            ->assertOk();

        $this->actingAs($user)
            ->get(route('internal.applications.index'))
            ->assertForbidden();

        $this->actingAs($user)
            ->get(route('audit.index'))
            ->assertForbidden();

        $this->actingAs($user)
            ->get(route('technical.index'))
            ->assertForbidden();

        $this->actingAs($user)
            ->get(route('superadmin.users.index'))
            ->assertForbidden();
    }

    public function test_auditor_can_only_access_audit_module(): void
    {
        $user = $this->userWithRole('auditor');

        $this->actingAs($user)
            ->get(route('audit.index'))
            ->assertOk();

        $this->actingAs($user)
            ->get(route('internal.applications.index'))
            ->assertForbidden();

        $this->actingAs($user)
            ->get(route('finance.index'))
            ->assertForbidden();

        $this->actingAs($user)
            ->get(route('technical.index'))
            ->assertForbidden();

        $this->actingAs($user)
            ->get(route('superadmin.users.index'))
            ->assertForbidden();
    }

    public function test_technical_can_only_access_technical_module(): void
    {
        $user = $this->userWithRole('technical');

        $this->actingAs($user)
            ->get(route('technical.index'))
            ->assertOk();

        $this->actingAs($user)
            ->get(route('internal.applications.index'))
            ->assertForbidden();

        $this->actingAs($user)
            ->get(route('finance.index'))
            ->assertForbidden();

        $this->actingAs($user)
            ->get(route('audit.index'))
            ->assertForbidden();

        $this->actingAs($user)
            ->get(route('superadmin.users.index'))
            ->assertForbidden();
    }

    public function test_superadmin_can_access_all_internal_modules(): void
    {
        $user = $this->userWithRole('superadmin');

        $this->actingAs($user)
            ->get(route('internal.applications.index'))
            ->assertOk();

        $this->actingAs($user)
            ->get(route('finance.index'))
            ->assertOk();

        $this->actingAs($user)
            ->get(route('audit.index'))
            ->assertOk();

        $this->actingAs($user)
            ->get(route('technical.index'))
            ->assertOk();

        $this->actingAs($user)
            ->get(route('superadmin.users.index'))
            ->assertOk();

        $this->actingAs($user)
            ->get(route('superadmin.schemes.index'))
            ->assertOk();

        $this->actingAs($user)
            ->get(route('superadmin.audit-trail.index'))
            ->assertOk();
    }

    public function test_guest_is_redirected_to_login_from_protected_modules(): void
    {
        $protectedRoutes = [
            route('client.applications.index'),
            route('internal.applications.index'),
            route('finance.index'),
            route('audit.index'),
            route('technical.index'),
            route('superadmin.users.index'),
        ];

        foreach ($protectedRoutes as $url) {
            $this->get($url)
                ->assertRedirect(route('login'));
        }
    }
}