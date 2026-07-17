<?php

namespace Tests\Feature;

use App\Models\CertificationApplication;
use App\Models\CertificationScheme;
use App\Models\Role;
use App\Models\User;
use App\Services\ApplicationSubmissionService;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\SchemeCatalogSeeder;
use Database\Seeders\WorkflowSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApplicationDraftTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            RolePermissionSeeder::class,
            SchemeCatalogSeeder::class,
            WorkflowSeeder::class,
        ]);
    }

    private function createClient(
        string $email = 'client@example.test'
    ): User {
        $client = User::factory()->create([
            'name' => 'Klien Pengujian',
            'email' => $email,
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        $roleId = Role::query()
            ->where('code', 'client')
            ->value('id');

        $this->assertNotNull(
            $roleId,
            'Role client tidak ditemukan.'
        );

        $client->roles()->attach($roleId);

        return $client;
    }

    private function scheme(): CertificationScheme
    {
        return CertificationScheme::query()
            ->where('code', 'ISO9001')
            ->firstOrFail();
    }

    private function createDraft(
        User $client,
        array $overrides = []
    ): CertificationApplication {
        return app(ApplicationSubmissionService::class)
            ->createDraft(
                $client->id,
                $this->scheme()->id,
                array_merge([
                    'company_name' => 'PT Pengujian SystemGIS',
                    'applicant_name' => 'Ridho Test',
                    'contact_email' => $client->email,
                    'contact_phone' => '081234567890',
                ], $overrides)
            );
    }

    public function test_client_can_create_application_draft(): void
    {
        $client = $this->createClient();

        $application = $this->createDraft($client);

        $this->assertInstanceOf(
            CertificationApplication::class,
            $application
        );

        $this->assertDatabaseHas('applications', [
            'id' => $application->id,
            'client_id' => $client->id,
            'certification_scheme_id' => $this->scheme()->id,
            'company_name' => 'PT Pengujian SystemGIS',
            'applicant_name' => 'Ridho Test',
            'contact_email' => $client->email,
            'status' => 'draft',
        ]);
    }

    public function test_new_draft_stores_form_snapshot(): void
    {
        $client = $this->createClient();

        $application = $this->createDraft($client)->fresh();

        $this->assertIsArray($application->form_snapshot);

        $this->assertArrayHasKey(
            'scheme',
            $application->form_snapshot
        );

        $this->assertArrayHasKey(
            'sections',
            $application->form_snapshot
        );

        $this->assertArrayHasKey(
            'documents',
            $application->form_snapshot
        );

        $this->assertNotEmpty(
            $application->form_snapshot['sections']
        );

        $this->assertNotEmpty(
            $application->form_snapshot['documents']
        );

        $this->assertSame(
            'ISO9001',
            $application->form_snapshot['scheme']['code']
        );
    }

    public function test_draft_does_not_receive_order_number_before_submission(): void
{
    $client = $this->createClient();

    $firstApplication = $this->createDraft(
        $client,
        ['company_name' => 'PT Pengujian Pertama']
    );

    $secondApplication = $this->createDraft(
        $client,
        ['company_name' => 'PT Pengujian Kedua']
    );

    $this->assertNull($firstApplication->order_number);
    $this->assertNull($secondApplication->order_number);

    $this->assertSame(
        'draft',
        $firstApplication->status
    );

    $this->assertSame(
        'draft',
        $secondApplication->status
    );

    $this->assertDatabaseHas('applications', [
        'id' => $firstApplication->id,
        'order_number' => null,
        'status' => 'draft',
    ]);

    $this->assertDatabaseHas('applications', [
        'id' => $secondApplication->id,
        'order_number' => null,
        'status' => 'draft',
    ]);

    $this->assertDatabaseCount('applications', 2);
}

    public function test_owner_can_open_own_application(): void
    {
        $client = $this->createClient();

        $application = $this->createDraft($client);

        $this->actingAs($client)
            ->get(route(
                'client.applications.show',
                $application
            ))
            ->assertOk();
    }

    public function test_other_client_cannot_open_application(): void
    {
        $owner = $this->createClient(
            'owner@example.test'
        );

        $otherClient = $this->createClient(
            'other@example.test'
        );

        $application = $this->createDraft($owner);

        $response = $this
            ->actingAs($otherClient)
            ->get(route(
                'client.applications.show',
                $application
            ));

        /*
         * Aplikasi boleh menggunakan 403 Forbidden
         * atau 404 Not Found untuk menyembunyikan
         * keberadaan data dari pengguna lain.
         */
        $this->assertContains(
            $response->getStatusCode(),
            [403, 404],
            'Klien lain dapat membuka permohonan yang bukan miliknya.'
        );
    }
}