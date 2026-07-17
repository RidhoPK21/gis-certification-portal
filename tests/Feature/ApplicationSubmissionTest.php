<?php

namespace Tests\Feature;

use App\Models\ApplicationDocument;
use App\Models\ApplicationDocumentVersion;
use App\Models\CertificationApplication;
use App\Models\CertificationScheme;
use App\Models\Role;
use App\Models\User;
use App\Services\ApplicationSubmissionService;
use App\Services\DynamicFormService;
use Carbon\Carbon;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\SchemeCatalogSeeder;
use Database\Seeders\WorkflowSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class ApplicationSubmissionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow(
            Carbon::parse('2026-07-17 10:00:00')
        );

        config([
            'gis.email_notifications' => false,
            'queue.default' => 'sync',
        ]);

        $this->seed([
            RolePermissionSeeder::class,
            SchemeCatalogSeeder::class,
            WorkflowSeeder::class,
        ]);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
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

    /**
     * Membuat nilai pengujian sesuai jenis field.
     */
    private function defaultValueForField($field): mixed
    {
        return match ($field->type) {
            'email' => 'pengujian@example.test',
            'url' => 'https://example.test',
            'date' => '2026-07-17',

            'number',
            'currency' => 1,

            'boolean' => true,

            'select',
            'radio' => $field->options
                ->where('is_active', true)
                ->first()?->value
                ?? $field->options->first()?->value
                ?? 'yes',

            'checkbox_group',
            'multiselect' => [
                $field->options
                    ->where('is_active', true)
                    ->first()?->value
                    ?? $field->options->first()?->value
                    ?? 'yes',
            ],

            default => 'Data pengujian otomatis',
        };
    }

    /**
     * Mengisi seluruh field wajib yang sedang terlihat.
     */
    private function saveRequiredValues(
        CertificationApplication $application,
        User $client
    ): array {
        $forms = app(DynamicFormService::class);
        $service = app(ApplicationSubmissionService::class);

        $scheme = $forms->schemeForApplication($application);

        $values = [];

        /*
         * Diulang agar field kondisional yang baru muncul
         * setelah field lain diisi ikut terdeteksi.
         */
        for ($iteration = 0; $iteration < 3; $iteration++) {
            $requiredFields = $forms
                ->visibleFields($scheme, $values)
                ->where('is_required', true);

            foreach ($requiredFields as $field) {
                if (!array_key_exists($field->code, $values)) {
                    $values[$field->code] =
                        $this->defaultValueForField($field);
                }
            }
        }

        $service->saveValues(
            $application,
            $values,
            $client->id
        );

        return $values;
    }

    /**
     * Membuat record versi dokumen tanpa perlu file fisik.
     */
    private function uploadRequiredDocuments(
        CertificationApplication $application,
        User $client,
        array $values
    ): void {
        $forms = app(DynamicFormService::class);

        $scheme = $forms->schemeForApplication($application);

        $requiredDocuments = $forms
            ->applicableDocuments($scheme, $values)
            ->where('requirement', 'required');

        foreach ($requiredDocuments as $requiredDocument) {
            $document = ApplicationDocument::create([
                'application_id' => $application->id,
                'scheme_required_document_id' =>
                    $requiredDocument->id,
                'document_code' => $requiredDocument->code,
                'document_name' => $requiredDocument->name,
                'review_status' => 'pending',
            ]);

            ApplicationDocumentVersion::create([
                'application_document_id' => $document->id,
                'version' => 1,
                'original_name' =>
                    $requiredDocument->code . '.pdf',
                'stored_name' =>
                    $requiredDocument->code . '-test.pdf',
                'file_path' =>
                    'testing/' .
                    $requiredDocument->code .
                    '-test.pdf',
                'mime_type' => 'application/pdf',
                'extension' => 'pdf',
                'size_bytes' => 1024,
                'checksum_sha256' => hash(
                    'sha256',
                    $requiredDocument->code
                ),
                'is_current' => true,
                'uploaded_by' => $client->id,
            ]);
        }
    }

    private function prepareCompleteDraft(
        User $client,
        array $overrides = []
    ): CertificationApplication {
        $application = $this->createDraft(
            $client,
            $overrides
        );

        $values = $this->saveRequiredValues(
            $application,
            $client
        );

        $this->uploadRequiredDocuments(
            $application,
            $client,
            $values
        );

        return $application->fresh();
    }

    public function test_complete_draft_can_be_submitted(): void
    {
        $client = $this->createClient();

        $application = $this->prepareCompleteDraft(
            $client
        );

        $this->actingAs($client);

        $submitted = app(ApplicationSubmissionService::class)
            ->submit(
                $application,
                $client->id
            );

        $this->assertSame(
            'admin_review',
            $submitted->status
        );

        $this->assertSame(
            'admin_review',
            $submitted->current_step
        );

        $this->assertNotNull(
            $submitted->order_number
        );

        $this->assertNotNull(
            $submitted->order_date
        );

        $this->assertNotNull(
            $submitted->submitted_at
        );

        $this->assertNotNull(
            $submitted->locked_at
        );

        $this->assertDatabaseHas(
            'application_status_history',
            [
                'application_id' => $application->id,
                'from_status' => 'draft',
                'to_status' => 'submitted',
                'action' => 'client_submit',
            ]
        );

        $this->assertDatabaseHas(
            'application_status_history',
            [
                'application_id' => $application->id,
                'from_status' => 'submitted',
                'to_status' => 'admin_review',
                'action' => 'queue_admin_review',
            ]
        );

        $this->assertDatabaseHas('notifications', [
            'user_id' => $client->id,
            'type' => 'application_submitted',
            'title' => 'Permohonan berhasil dikirim',
        ]);

        $this->assertDatabaseHas('activity_logs', [
            'event' => 'application.submitted',
            'subject_id' => $application->id,
        ]);

        $this->assertGreaterThan(
            0,
            $submitted
                ->workflowSteps()
                ->count()
        );
    }

    public function test_submitted_applications_receive_unique_order_numbers(): void
    {
        $client = $this->createClient();

        $firstApplication = $this->prepareCompleteDraft(
            $client,
            [
                'company_name' =>
                    'PT Pengujian Pertama',
            ]
        );

        $secondApplication = $this->prepareCompleteDraft(
            $client,
            [
                'company_name' =>
                    'PT Pengujian Kedua',
            ]
        );

        $this->actingAs($client);

        $firstSubmitted = app(
            ApplicationSubmissionService::class
        )->submit(
            $firstApplication,
            $client->id
        );

        $secondSubmitted = app(
            ApplicationSubmissionService::class
        )->submit(
            $secondApplication,
            $client->id
        );

        $this->assertNotNull(
            $firstSubmitted->order_number
        );

        $this->assertNotNull(
            $secondSubmitted->order_number
        );

        $this->assertNotSame(
            $firstSubmitted->order_number,
            $secondSubmitted->order_number
        );

        $this->assertStringStartsWith(
            '001/',
            $firstSubmitted->order_number
        );

        $this->assertStringStartsWith(
            '002/',
            $secondSubmitted->order_number
        );

        $this->assertDatabaseCount(
            'order_number_sequences',
            1
        );

        $this->assertDatabaseHas(
            'order_number_sequences',
            [
                'certification_scheme_id' =>
                    $this->scheme()->id,
                'year' => 2026,
                'last_number' => 2,
            ]
        );
    }

    public function test_draft_with_missing_required_fields_cannot_be_submitted(): void
    {
        $client = $this->createClient();

        $application = $this->createDraft($client);

        $this->actingAs($client);

        try {
            app(ApplicationSubmissionService::class)
                ->submit(
                    $application,
                    $client->id
                );

            $this->fail(
                'Permohonan tanpa field wajib berhasil dikirim.'
            );
        } catch (ValidationException $exception) {
            $this->assertNotEmpty(
                $exception->errors()
            );
        }

        $application->refresh();

        $this->assertSame(
            'draft',
            $application->status
        );

        $this->assertNull(
            $application->order_number
        );

        $this->assertNull(
            $application->submitted_at
        );

        $this->assertDatabaseMissing(
            'application_status_history',
            [
                'application_id' => $application->id,
                'to_status' => 'submitted',
            ]
        );
    }

    public function test_draft_with_missing_required_documents_cannot_be_submitted(): void
    {
        $client = $this->createClient();

        $application = $this->createDraft($client);

        $this->saveRequiredValues(
            $application,
            $client
        );

        $this->actingAs($client);

        try {
            app(ApplicationSubmissionService::class)
                ->submit(
                    $application->fresh(),
                    $client->id
                );

            $this->fail(
                'Permohonan tanpa dokumen wajib berhasil dikirim.'
            );
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey(
                'documents',
                $exception->errors()
            );

            $this->assertStringContainsString(
                'Dokumen wajib belum lengkap',
                $exception->errors()['documents'][0]
            );
        }

        $application->refresh();

        $this->assertSame(
            'draft',
            $application->status
        );

        $this->assertNull(
            $application->order_number
        );
    }

    public function test_other_client_cannot_submit_application(): void
    {
        $owner = $this->createClient(
            'owner@example.test'
        );

        $otherClient = $this->createClient(
            'other@example.test'
        );

        $application = $this->prepareCompleteDraft(
            $owner
        );

        $this->actingAs($otherClient)
            ->post(
                route(
                    'client.applications.submit',
                    $application
                )
            )
            ->assertForbidden();

        $application->refresh();

        $this->assertSame(
            'draft',
            $application->status
        );

        $this->assertNull(
            $application->order_number
        );

        $this->assertNull(
            $application->submitted_at
        );
    }
}