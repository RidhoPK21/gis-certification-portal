<?php
namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;
    protected function setUp(): void { parent::setUp(); $this->seed(\Database\Seeders\RolePermissionSeeder::class); }
    public function test_client_cannot_open_internal_review_queue(): void
    {
        $user=User::factory()->create();$user->roles()->attach(Role::where('code','client')->value('id'));
        $this->actingAs($user)->get('/internal/applications')->assertForbidden();
    }
    public function test_admin_application_can_open_internal_review_queue(): void
    {
        $user=User::factory()->create();$user->roles()->attach(Role::where('code','admin_application')->value('id'));
        $this->actingAs($user)->get('/internal/applications')->assertOk();
    }
}
