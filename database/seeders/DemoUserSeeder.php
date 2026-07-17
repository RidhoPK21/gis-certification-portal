<?php
namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoUserSeeder extends Seeder
{
    public function run(): void
    {
        $users=[
            ['Super Administrator','superadmin@giscert.test','superadmin','Manajemen GIS'],
            ['Admin Permohonan GIS','admin@giscert.test','admin_application','Admin Permohonan'],
            ['Finance GIS','finance@giscert.test','finance','Finance'],
            ['Auditor GIS','auditor@giscert.test','auditor','Auditor'],
            ['Tim Teknis GIS','technical@giscert.test','technical','Tim Teknis'],
            ['Klien Demo','client@giscert.test','client','PT Klien Demo Indonesia'],
        ];
        foreach($users as [$name,$email,$roleCode,$company]){
            $user=User::updateOrCreate(['email'=>$email],['name'=>$name,'company_name'=>$company,'phone'=>'081234567890','job_title'=>$roleCode,'password'=>Hash::make('GisCert!2026Demo'),'is_active'=>true,'email_verified_at'=>now()]);
            $user->roles()->sync([Role::where('code',$roleCode)->value('id')]);
        }
    }
}
