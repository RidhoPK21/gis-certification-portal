<?php
namespace Database\Seeders;

use App\Models\ApplicationStatusHistory;
use App\Models\ApplicationValue;
use App\Models\AuditAssignment;
use App\Models\CertificationApplication;
use App\Models\CertificationScheme;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Services\DynamicFormService;

class DemoApplicationSeeder extends Seeder
{
    public function run(): void
    {
        $client=User::where('email','client@giscert.test')->first();
        $scheme=CertificationScheme::where('code','ISO9001')->first();
        if(!$client||!$scheme)return;
        $app=CertificationApplication::updateOrCreate(['order_number'=>'001/LSSM-GIS/VII/2026'],[
            'uuid'=>(string)Str::uuid(),'client_id'=>$client->id,'certification_scheme_id'=>$scheme->id,'form_version'=>$scheme->form_version,'form_snapshot'=>app(DynamicFormService::class)->snapshot($scheme),
            'status'=>'admin_review','current_step'=>'admin_review','company_name'=>'PT Klien Demo Indonesia','applicant_name'=>'Klien Demo',
            'contact_email'=>$client->email,'contact_phone'=>$client->phone,'order_date'=>'2026-07-16','submitted_at'=>now()->subDay(),'locked_at'=>now()->subDay(),'created_by'=>$client->id,'updated_by'=>$client->id]);
        $values=['company_name'=>'PT Klien Demo Indonesia','company_address'=>'Jl. Contoh Sertifikasi No. 10, Jakarta','postal_city'=>'12940 Jakarta','country'=>'Indonesia','contact_name'=>'Klien Demo','contact_position'=>'Management Representative','phone'=>'081234567890','email'=>$client->email,'business_sector'=>'Jasa Teknologi Informasi','industry_scope'=>'Jasa Lainnya','iaf_code'=>'IAF 33/35','certification_scope'=>'Pengembangan, pengoperasian, dan dukungan layanan perangkat lunak','site_type'=>'single','sites_information'=>'Kantor Pusat Jakarta','total_employees'=>'85','effective_employees'=>'72','certification_type'=>'initial','audit_type'=>'single','system_implementation_duration'=>'18 bulan','internal_audit_completed'=>'yes','management_review_completed'=>'yes','business_process'=>'Penjualan, analisis kebutuhan, pengembangan, pengujian, implementasi, dan dukungan','documented_manual'=>'yes','documented_risk_management'=>'yes','declaration_place'=>'Jakarta','declaration_date'=>'2026-07-16','declaration_name'=>'Klien Demo','declaration_title'=>'Direktur','declaration_truth'=>'yes'];
        $fields=$scheme->sections()->with('fields')->get()->flatMap->fields->keyBy('code');
        foreach($values as $code=>$value){$field=$fields->get($code);ApplicationValue::updateOrCreate(['application_id'=>$app->id,'field_code'=>$code],['scheme_field_id'=>$field?->id,'value_text'=>$value,'field_label_snapshot'=>$field?->label??$code,'field_type_snapshot'=>$field?->type??'text','updated_by'=>$client->id]);}
        if($app->statusHistory()->count()===0){ApplicationStatusHistory::create(['application_id'=>$app->id,'from_status'=>'draft','to_status'=>'submitted','action'=>'client_submit','notes'=>'Permohonan demo dikirim.','action_date'=>now()->subDay(),'system_recorded_at'=>now()->subDay(),'performed_by'=>$client->id]);ApplicationStatusHistory::create(['application_id'=>$app->id,'from_status'=>'submitted','to_status'=>'admin_review','action'=>'queue_admin_review','notes'=>'Masuk antrean review Admin.','action_date'=>now()->subDay(),'system_recorded_at'=>now()->subDay(),'performed_by'=>$client->id]);}
        $auditor=User::where('email','auditor@giscert.test')->first();
        $admin=User::where('email','admin@giscert.test')->first();
        if($auditor){AuditAssignment::updateOrCreate(['application_id'=>$app->id,'auditor_id'=>$auditor->id,'stage_code'=>'all'],['assignment_role'=>'LA','assigned_date'=>today(),'status'=>'assigned','assigned_by'=>$admin?->id]);}
    }
}
