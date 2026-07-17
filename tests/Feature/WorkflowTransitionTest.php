<?php
namespace Tests\Feature;

use App\Models\CertificationApplication;
use App\Models\CertificationScheme;
use App\Models\User;
use App\Services\WorkflowService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class WorkflowTransitionTest extends TestCase
{
    use RefreshDatabase;
    public function test_invalid_transition_is_rejected_and_valid_transition_is_audited(): void
    {
        $user=User::factory()->create();$scheme=CertificationScheme::create(['code'=>'T','slug'=>'t','name'=>'Test','short_name'=>'T','category'=>'management_system','form_version'=>1,'order_prefix'=>'T','review_template'=>'lssm','is_active'=>true]);
        $application=CertificationApplication::create(['uuid'=>(string)Str::uuid(),'client_id'=>$user->id,'certification_scheme_id'=>$scheme->id,'status'=>'draft','company_name'=>'PT Test','contact_email'=>'test@example.test']);
        $service=app(WorkflowService::class);$service->transition($application,'submitted','test_submit',null,$user->id);
        $this->assertDatabaseHas('application_status_history',['application_id'=>$application->id,'to_status'=>'submitted']);
        $this->expectException(ValidationException::class);$service->transition($application->refresh(),'final_certificate','invalid');
    }
}
