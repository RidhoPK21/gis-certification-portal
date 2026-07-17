<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class InstallApplication extends Command
{
    protected $signature = 'gis:install {--fresh : Drop all tables before installation} {--demo : Seed demo accounts and sample application} {--force : Run without production confirmation}';
    protected $description = 'Install the standalone GIS Certification Portal database and storage structure.';

    public function handle(): int
    {
        if (app()->isProduction() && !$this->option('force') && !$this->confirm('Aplikasi berada pada mode production. Lanjutkan instalasi?')) return self::FAILURE;
        if (!env('APP_KEY')) {
            $key='base64:'.base64_encode(random_bytes(32));
            $path=base_path('.env');
            if(file_exists($path)) file_put_contents($path,preg_replace('/^APP_KEY=.*$/m','APP_KEY='.$key,file_get_contents($path)));
            $this->components->info('APP_KEY dibuat.');
        }
        foreach(['applications','generated/reviews','certificates','backups'] as $dir) if(!is_dir(storage_path('app/private/'.$dir))) mkdir(storage_path('app/private/'.$dir),0775,true);
        $command=$this->option('fresh')?'migrate:fresh':'migrate';
        $args=['--force'=>true];
        if($this->option('demo'))$args['--seed']=true;
        $exit=Artisan::call($command,$args);$this->output->write(Artisan::output());
        if($exit!==0)return self::FAILURE;
        if(!$this->option('demo')){
            foreach(['RolePermissionSeeder','SchemeCatalogSeeder','WorkflowSeeder'] as $seeder){Artisan::call('db:seed',['--class'=>$seeder,'--force'=>true]);$this->output->write(Artisan::output());}
            $email=(string)env('GIS_ADMIN_EMAIL','admin@giscert.com');$password=(string)env('GIS_ADMIN_PASSWORD');
            if($password===''){$password=Str::password(18,true,true,false,false);$this->warn('Password admin awal (simpan sekarang): '.$password);}
            $admin=User::updateOrCreate(['email'=>$email],['name'=>env('GIS_ADMIN_NAME','Super Administrator GIS'),'company_name'=>'PT Global Inspeksi Sertifikasi','job_title'=>'Superadmin','password'=>Hash::make($password),'is_active'=>true,'email_verified_at'=>now()]);
            $admin->roles()->sync([Role::where('code','superadmin')->value('id')]);
            $this->info('Akun superadmin: '.$email);
        }
        $this->components->info('Instalasi selesai. Jalankan php artisan serve untuk uji lokal atau arahkan document root hosting ke folder public.');
        return self::SUCCESS;
    }
}
