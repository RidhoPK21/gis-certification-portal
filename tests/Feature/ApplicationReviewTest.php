<?php

namespace Tests\Feature;

use App\Models\ApplicationDocument;
use App\Models\ApplicationReview;
use App\Models\ApplicationRevisionItem;
use App\Models\CertificationApplication;
use App\Models\CertificationScheme;
use App\Models\Role;
use App\Models\User;
use App\Services\ApplicationSubmissionService;
use Carbon\Carbon;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\SchemeCatalogSeeder;
use Database\Seeders\WorkflowSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class ApplicationReviewTest extends TestCase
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
            'filesystems.default' => 'private',
        ]);

        Storage::fake('private');
        Storage::fake('local');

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

    private function createUserWithRole(
        string $roleCode,
        string $email
    ): User {
        $user = User::factory()->create([
            'name' => ucfirst(
                str_replace('_', ' ', $roleCode)
            ) . ' Test',
            'email' => $email,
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

    private function createClient(
        string $email = 'client@example.test'
    ): User {
        return $this->createUserWithRole(
            'client',
            $email
        );
    }

    private function createAdmin(
        string $email = 'admin@example.test'
    ): User {
        return $this->createUserWithRole(
            'admin_application',
            $email
        );
    }

    private function scheme(): CertificationScheme
    {
        return CertificationScheme::query()
            ->where('code', 'ISO9001')
            ->firstOrFail();
    }

    /**
     * Membuat permohonan yang sudah berada
     * pada tahap review Admin Permohonan.
     */
    private function createApplicationInAdminReview(
        User $client,
        array $overrides = []
    ): CertificationApplication {
        $application = app(
            ApplicationSubmissionService::class
        )->createDraft(
            $client->id,
            $this->scheme()->id,
            array_merge([
                'company_name' =>
                    'PT Pengujian Review SystemGIS',
                'applicant_name' =>
                    'Klien Pengujian',
                'contact_email' =>
                    $client->email,
                'contact_phone' =>
                    '081234567890',
            ], $overrides)
        );

        $application->forceFill([
            'order_number' =>
                'TEST/' .
                Str::upper(Str::random(8)) .
                '/2026',
            'order_date' => '2026-07-17',
            'status' => 'admin_review',
            'current_step' => 'admin_review',
            'submitted_at' => now(),
            'locked_at' => now(),
            'updated_by' => $client->id,
        ])->save();

        return $application->fresh();
    }

    private function createDocument(
        CertificationApplication $application,
        string $code = 'nib',
        string $name = 'Nomor Induk Berusaha'
    ): ApplicationDocument {
        return ApplicationDocument::create([
            'application_id' => $application->id,
            'scheme_required_document_id' => null,
            'document_code' => $code,
            'document_name' => $name,
            'review_status' => 'pending',
        ]);
    }

    public function test_admin_can_save_application_review(): void
    {
        $client = $this->createClient();
        $admin = $this->createAdmin();

        $application =
            $this->createApplicationInAdminReview(
                $client
            );

        $document = $this->createDocument(
            $application
        );

        $response = $this
            ->actingAs($admin)
            ->from(
                route(
                    'internal.applications.show',
                    $application
                )
            )
            ->post(
                route(
                    'internal.applications.review',
                    $application
                ),
                [
                    'review_type' => 'administration',
                    'notes' =>
                        'Review administrasi pengujian.',
                    'action_date' => '2026-07-17',
                    'signed_name' => 'Admin Pengujian',
                    'items' => [
                        [
                            'type' => 'field',
                            'code' => 'company_name',
                            'label' => 'Nama Perusahaan',
                            'presence' => 'available',
                            'status' => 'meets',
                            'notes' =>
                                'Nama perusahaan telah sesuai.',
                        ],
                        [
                            'type' => 'document',
                            'code' => 'nib',
                            'label' =>
                                'Nomor Induk Berusaha',
                            'presence' => 'available',
                            'status' => 'insufficient',
                            'notes' =>
                                'Dokumen NIB kurang jelas.',
                        ],
                    ],
                ]
            );

        $response->assertRedirect(
            route(
                'internal.applications.show',
                $application
            )
        );

        $response->assertSessionHas('success');

        $this->assertDatabaseHas(
            'application_reviews',
            [
                'application_id' => $application->id,
                'review_type' => 'administration',
                'round' => 1,
                'status' => 'in_progress',
                'signed_name' => 'Admin Pengujian',
                'reviewed_by' => $admin->id,
            ]
        );

        $review = ApplicationReview::query()
            ->where(
                'application_id',
                $application->id
            )
            ->where(
                'review_type',
                'administration'
            )
            ->firstOrFail();

        $this->assertDatabaseHas(
            'review_form_items',
            [
                'application_review_id' => $review->id,
                'item_type' => 'field',
                'item_code' => 'company_name',
                'review_status' => 'meets',
            ]
        );

        $this->assertDatabaseHas(
            'review_form_items',
            [
                'application_review_id' => $review->id,
                'item_type' => 'document',
                'item_code' => 'nib',
                'review_status' => 'insufficient',
            ]
        );

        $document->refresh();

        $this->assertSame(
            'insufficient',
            $document->review_status
        );

        $this->assertSame(
            'Dokumen NIB kurang jelas.',
            $document->review_note
        );

        $this->assertSame(
            $admin->id,
            $document->reviewed_by
        );

        $this->assertNotNull(
            $document->reviewed_at
        );

        $this->assertDatabaseHas(
            'activity_logs',
            [
                'event' =>
                    'application.review_saved',
            ]
        );
    }

    public function test_admin_can_request_specific_revision_items(): void
    {
        $client = $this->createClient();
        $admin = $this->createAdmin();

        $application =
            $this->createApplicationInAdminReview(
                $client
            );

        $response = $this
            ->actingAs($admin)
            ->from(
                route(
                    'internal.applications.show',
                    $application
                )
            )
            ->post(
                route(
                    'internal.applications.revision',
                    $application
                ),
                [
                    'due_date' => '2026-07-20',
                    'targets' => [
                        [
                            'type' => 'field',
                            'code' => 'company_address',
                            'label' =>
                                'Alamat Kantor Pusat',
                            'note' =>
                                'Alamat harus dilengkapi.',
                        ],
                        [
                            'type' => 'document',
                            'code' => 'nib',
                            'label' =>
                                'Nomor Induk Berusaha',
                            'note' =>
                                'Unggah ulang NIB yang jelas.',
                        ],
                    ],
                ]
            );

        $response->assertRedirect(
            route(
                'internal.applications.show',
                $application
            )
        );

        $response->assertSessionHas('success');

        $application->refresh();

        $this->assertSame(
            'revision_requested',
            $application->status
        );

        $this->assertDatabaseCount(
            'application_revision_items',
            2
        );

        $this->assertDatabaseHas(
            'application_revision_items',
            [
                'application_id' => $application->id,
                'revision_round' => 1,
                'target_type' => 'field',
                'target_code' => 'company_address',
                'status' => 'open',
                'requested_by' => $admin->id,
            ]
        );

        /*
         * Tanggal diperiksa melalui model cast.
         * SQLite menyimpan date sebagai:
         * 2026-07-20 00:00:00
         * sedangkan MySQL dapat menampilkan 2026-07-20.
         */
        $fieldRevision = ApplicationRevisionItem::query()
            ->where(
                'application_id',
                $application->id
            )
            ->where(
                'target_type',
                'field'
            )
            ->where(
                'target_code',
                'company_address'
            )
            ->firstOrFail();

        $this->assertNotNull(
            $fieldRevision->due_date
        );

        $this->assertSame(
            '2026-07-20',
            $fieldRevision->due_date->toDateString()
        );

        $this->assertDatabaseHas(
            'application_revision_items',
            [
                'application_id' => $application->id,
                'revision_round' => 1,
                'target_type' => 'document',
                'target_code' => 'nib',
                'status' => 'open',
                'requested_by' => $admin->id,
            ]
        );

        $documentRevision =
            ApplicationRevisionItem::query()
                ->where(
                    'application_id',
                    $application->id
                )
                ->where(
                    'target_type',
                    'document'
                )
                ->where(
                    'target_code',
                    'nib'
                )
                ->firstOrFail();

        $this->assertNotNull(
            $documentRevision->due_date
        );

        $this->assertSame(
            '2026-07-20',
            $documentRevision->due_date->toDateString()
        );

        $this->assertDatabaseHas(
            'application_status_history',
            [
                'application_id' => $application->id,
                'from_status' => 'admin_review',
                'to_status' => 'revision_requested',
                'action' =>
                    'admin_request_revision',
            ]
        );

        $this->assertDatabaseHas(
            'notifications',
            [
                'user_id' => $client->id,
                'type' => 'revision_requested',
                'title' =>
                    'Perbaikan permohonan diperlukan',
            ]
        );

        $this->assertDatabaseHas(
            'activity_logs',
            [
                'event' =>
                    'application.revision_requested',
            ]
        );
    }

    public function test_admin_can_resolve_revision_item(): void
    {
        $client = $this->createClient();
        $admin = $this->createAdmin();

        $application =
            $this->createApplicationInAdminReview(
                $client
            );

        $revision = ApplicationRevisionItem::create([
            'application_id' => $application->id,
            'revision_round' => 1,
            'target_type' => 'field',
            'target_code' => 'company_address',
            'target_label' => 'Alamat Kantor Pusat',
            'revision_note' =>
                'Alamat harus diperbaiki.',
            'due_date' => '2026-07-20',
            'status' => 'submitted',
            'requested_by' => $admin->id,
        ]);

        $response = $this
            ->actingAs($admin)
            ->from(
                route(
                    'internal.applications.show',
                    $application
                )
            )
            ->post(
                route(
                    'internal.applications.revisions.resolve',
                    [
                        'application' => $application,
                        'revision' => $revision,
                    ]
                ),
                [
                    'resolution_note' =>
                        'Perbaikan telah diperiksa dan sesuai.',
                ]
            );

        $response->assertRedirect(
            route(
                'internal.applications.show',
                $application
            )
        );

        $response->assertSessionHas('success');

        $revision->refresh();

        $this->assertSame(
            'resolved',
            $revision->status
        );

        $this->assertSame(
            $admin->id,
            $revision->resolved_by
        );

        $this->assertNotNull(
            $revision->resolved_at
        );

        $this->assertDatabaseHas(
            'activity_logs',
            [
                'event' =>
                    'application.revision_resolved',
            ]
        );
    }

    public function test_resolved_revision_cannot_be_resolved_again(): void
    {
        $client = $this->createClient();
        $admin = $this->createAdmin();

        $application =
            $this->createApplicationInAdminReview(
                $client
            );

        $revision = ApplicationRevisionItem::create([
            'application_id' => $application->id,
            'revision_round' => 1,
            'target_type' => 'document',
            'target_code' => 'nib',
            'target_label' =>
                'Nomor Induk Berusaha',
            'revision_note' =>
                'Unggah ulang dokumen.',
            'status' => 'resolved',
            'requested_by' => $admin->id,
            'resolved_by' => $admin->id,
            'resolved_at' => now(),
        ]);

        $this->actingAs($admin)
            ->post(
                route(
                    'internal.applications.revisions.resolve',
                    [
                        'application' => $application,
                        'revision' => $revision,
                    ]
                ),
                [
                    'resolution_note' =>
                        'Mencoba menutup ulang.',
                ]
            )
            ->assertStatus(422);
    }

    public function test_application_cannot_be_approved_while_revision_is_open(): void
    {
        $client = $this->createClient();
        $admin = $this->createAdmin();

        $application =
            $this->createApplicationInAdminReview(
                $client
            );

        ApplicationRevisionItem::create([
            'application_id' => $application->id,
            'revision_round' => 1,
            'target_type' => 'field',
            'target_code' => 'company_address',
            'target_label' => 'Alamat Kantor Pusat',
            'revision_note' =>
                'Alamat masih perlu diperbaiki.',
            'status' => 'open',
            'requested_by' => $admin->id,
        ]);

        $this->actingAs($admin)
            ->post(
                route(
                    'internal.applications.approve',
                    $application
                ),
                [
                    'notes' =>
                        'Permohonan disetujui.',
                    'action_date' => '2026-07-17',
                ]
            )
            ->assertStatus(422);

        $application->refresh();

        $this->assertSame(
            'admin_review',
            $application->status
        );

        $this->assertNull(
            $application->approved_at
        );

        $this->assertDatabaseCount(
            'generated_pdfs',
            0
        );

        $this->assertDatabaseMissing(
            'notifications',
            [
                'user_id' => $client->id,
                'type' => 'application_approved',
            ]
        );
    }

    public function test_admin_can_approve_application_without_open_revision(): void
    {
        $client = $this->createClient();
        $admin = $this->createAdmin();

        $application =
            $this->createApplicationInAdminReview(
                $client
            );

        $review = ApplicationReview::create([
            'application_id' => $application->id,
            'review_type' => 'administration',
            'round' => 1,
            'status' => 'in_progress',
            'notes' =>
                'Administrasi telah diperiksa.',
            'action_date' => '2026-07-17',
            'signed_name' => 'Admin Pengujian',
            'reviewed_by' => $admin->id,
        ]);

        $response = $this
            ->actingAs($admin)
            ->from(
                route(
                    'internal.applications.show',
                    $application
                )
            )
            ->post(
                route(
                    'internal.applications.approve',
                    $application
                ),
                [
                    'notes' =>
                        'Permohonan telah memenuhi persyaratan.',
                    'action_date' => '2026-07-17',
                ]
            );

        $response->assertRedirect(
            route(
                'internal.applications.show',
                $application
            )
        );

        $response->assertSessionHas('success');

        $application->refresh();
        $review->refresh();

        $this->assertSame(
            'invoice_process',
            $application->status
        );

        $this->assertNotNull(
            $application->approved_at
        );

        $this->assertSame(
            'approved',
            $review->status
        );

        $this->assertNotNull(
            $review->completed_at
        );

        $this->assertDatabaseHas(
            'application_status_history',
            [
                'application_id' => $application->id,
                'from_status' => 'admin_review',
                'to_status' => 'application_approved',
                'action' => 'admin_approve',
            ]
        );

        $this->assertDatabaseHas(
            'application_status_history',
            [
                'application_id' => $application->id,
                'from_status' =>
                    'application_approved',
                'to_status' => 'invoice_process',
                'action' => 'open_finance',
            ]
        );

        /*
         * Tidak mengunci document_type agar test
         * tidak rapuh apabila nama template PDF berubah.
         */
        $this->assertDatabaseHas(
            'generated_pdfs',
            [
                'application_id' => $application->id,
            ]
        );

        $this->assertDatabaseHas(
            'notifications',
            [
                'user_id' => $client->id,
                'type' => 'application_approved',
                'title' => 'Permohonan disetujui',
            ]
        );
    }

    public function test_admin_can_reject_application_with_reason(): void
    {
        $client = $this->createClient();
        $admin = $this->createAdmin();

        $application =
            $this->createApplicationInAdminReview(
                $client
            );

        $review = ApplicationReview::create([
            'application_id' => $application->id,
            'review_type' => 'administration',
            'round' => 1,
            'status' => 'in_progress',
            'notes' => 'Review administrasi.',
            'action_date' => '2026-07-17',
            'signed_name' => 'Admin Pengujian',
            'reviewed_by' => $admin->id,
        ]);

        $response = $this
            ->actingAs($admin)
            ->from(
                route(
                    'internal.applications.show',
                    $application
                )
            )
            ->post(
                route(
                    'internal.applications.reject',
                    $application
                ),
                [
                    'reason' =>
                        'Dokumen legalitas tidak dapat diverifikasi.',
                    'action_date' => '2026-07-17',
                ]
            );

        $response->assertRedirect(
            route(
                'internal.applications.show',
                $application
            )
        );

        $response->assertSessionHas('success');

        $application->refresh();
        $review->refresh();

        $this->assertSame(
            'rejected',
            $application->status
        );

        $this->assertSame(
            'rejected',
            $review->status
        );

        $this->assertSame(
            'Dokumen legalitas tidak dapat diverifikasi.',
            $review->rejection_reason
        );

        $this->assertNotNull(
            $review->completed_at
        );

        $this->assertDatabaseHas(
            'application_status_history',
            [
                'application_id' => $application->id,
                'from_status' => 'admin_review',
                'to_status' => 'rejected',
                'action' => 'admin_reject',
            ]
        );

        $this->assertDatabaseHas(
            'notifications',
            [
                'user_id' => $client->id,
                'type' => 'application_rejected',
                'title' => 'Permohonan ditolak',
            ]
        );
    }

    public function test_client_cannot_perform_internal_review_action(): void
    {
        $client = $this->createClient();

        $application =
            $this->createApplicationInAdminReview(
                $client
            );

        $this->actingAs($client)
            ->post(
                route(
                    'internal.applications.review',
                    $application
                ),
                [
                    'review_type' => 'administration',
                    'action_date' => '2026-07-17',
                    'signed_name' => 'Klien',
                ]
            )
            ->assertForbidden();

        $this->assertDatabaseCount(
            'application_reviews',
            0
        );
    }
}