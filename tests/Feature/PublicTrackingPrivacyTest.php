<?php
namespace Tests\Feature;

use App\Models\CertificationApplication;
use App\Models\CertificationScheme;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicTrackingPrivacyTest extends TestCase
{
    use RefreshDatabase;
    public function test_public_tracking_does_not_expose_sensitive_identity_or_documents(): void
    {
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);
        $scheme=CertificationScheme::create(['code'=>'TST','slug'=>'test','name'=>'Test','short_name'=>'TST','category'=>'management_system','form_version'=>1,'order_prefix'=>'TST','review_template'=>'lssm','is_active'=>true]);
        $client=User::factory()->create(['company_name'=>'PERUSAHAAN RAHASIA']);$client->roles()->attach(Role::where('code','client')->value('id'));
        CertificationApplication::create(['uuid'=>(string)\Illuminate\Support\Str::uuid(),'order_number'=>'001/TST/VII/2026','client_id'=>$client->id,'certification_scheme_id'=>$scheme->id,'status'=>'admin_review','company_name'=>'PERUSAHAAN RAHASIA','contact_email'=>'secret@example.test']);
        $response=$this->post('/cek-status',['order_number'=>'001/TST/VII/2026']);
        $response->assertOk()->assertSee('001/TST/VII/2026')->assertDontSee('PERUSAHAAN RAHASIA')->assertDontSee('secret@example.test');
    }
}
