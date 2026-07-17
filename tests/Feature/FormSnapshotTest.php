<?php
namespace Tests\Feature;

use App\Models\CertificationScheme;
use App\Models\Role;
use App\Models\User;
use App\Services\ApplicationSubmissionService;
use App\Services\DynamicFormService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FormSnapshotTest extends TestCase
{
    use RefreshDatabase;
    public function test_existing_draft_keeps_original_field_label_after_master_changes(): void
    {
        $this->seed([\Database\Seeders\RolePermissionSeeder::class,\Database\Seeders\SchemeCatalogSeeder::class,\Database\Seeders\WorkflowSeeder::class]);
        $client=User::factory()->create();$client->roles()->attach(Role::where('code','client')->value('id'));
        $scheme=CertificationScheme::where('code','ISO9001')->firstOrFail();
        $application=app(ApplicationSubmissionService::class)->createDraft($client->id,$scheme->id,['company_name'=>'PT Test','applicant_name'=>'Tester','contact_email'=>'test@example.test']);
        $original=app(DynamicFormService::class)->schemeForApplication($application)->sections->flatMap->fields->first()->label;
        $scheme->sections->first()->fields->first()->update(['label'=>'LABEL MASTER BARU']);
        $snapshotLabel=app(DynamicFormService::class)->schemeForApplication($application->fresh())->sections->flatMap->fields->first()->label;
        $this->assertSame($original,$snapshotLabel);$this->assertNotSame('LABEL MASTER BARU',$snapshotLabel);
    }
}
