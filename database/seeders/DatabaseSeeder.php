<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([RolePermissionSeeder::class,SchemeCatalogSeeder::class,WorkflowSeeder::class,DemoUserSeeder::class,DemoApplicationSeeder::class]);
        $settings=[
            ['company.name','PT Global Inspeksi Sertifikasi','string','branding'],['public.tracking.enabled','1','boolean','public'],
            ['security.draft_watermark','DRAFT - NOT FOR DOWNLOAD','string','security'],['finance.audit_gate','paid','string','finance'],
        ];
        foreach($settings as [$key,$value,$type,$group])DB::table('system_settings')->updateOrInsert(['key'=>$key],['value'=>$value,'type'=>$type,'group'=>$group,'is_public'=>false,'created_at'=>now(),'updated_at'=>now()]);
    }
}
