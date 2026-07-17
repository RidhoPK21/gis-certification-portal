<?php
namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            ['applications.create','Membuat permohonan','Permohonan'],['applications.client_view','Melihat permohonan sendiri','Permohonan'],
            ['applications.review','Review administrasi permohonan','Permohonan'],['applications.decide','Setujui/tolak/revisi permohonan','Permohonan'],
            ['applications.order_edit','Ubah nomor/tanggal order','Permohonan'],['reviews.pdf_generate','Generate PDF tinjauan','PDF'],
            ['finance.manage','Kelola invoice dan pembayaran','Finance'],['audit.manage','Kelola audit dan temuan','Audit'],
            ['corrective_action.review','Review tindakan koreksi','Audit'],['certificate.manage','Kelola draft dan sertifikat final','Sertifikat'],
            ['scheme.manage','Kelola skema dan form','Master'],['workflow.manage','Kelola workflow','Master'],['users.manage','Kelola user dan role','Master'],
            ['audit_trail.view','Melihat audit trail','Keamanan'],['settings.manage','Kelola pengaturan sistem','Master'],
        ];
        foreach ($permissions as [$code,$name,$group]) Permission::updateOrCreate(['code'=>$code],['name'=>$name,'group'=>$group]);
        $roles = [
            'client'=>['Klien','Pemohon eksternal',false,['applications.create','applications.client_view']],
            'admin_application'=>['Admin Permohonan','Review administrasi dan tinjauan permohonan',true,['applications.review','applications.decide','applications.order_edit','reviews.pdf_generate']],
            'finance'=>['Finance','Invoice, pembayaran, dan payment gate',true,['finance.manage']],
            'auditor'=>['Auditor','Stage audit, temuan, dan review corrective action',true,['audit.manage','corrective_action.review']],
            'technical'=>['Tim Teknis','Draft sertifikat, link, dan sertifikat final',true,['certificate.manage']],
            'superadmin'=>['Superadmin','Kontrol penuh konfigurasi dan audit trail',true,array_column($permissions,0)],
        ];
        foreach($roles as $code=>[$name,$description,$internal,$codes]){
            $role=Role::updateOrCreate(['code'=>$code],['name'=>$name,'description'=>$description,'is_internal'=>$internal]);
            $role->permissions()->sync(Permission::whereIn('code',$codes)->pluck('id'));
        }
    }
}
