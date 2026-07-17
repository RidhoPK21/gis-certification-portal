<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLogin() { return view('auth.login'); }
    public function showRegister() { abort_unless(config('gis.registration_enabled'), 404); return view('auth.register'); }

    public function login(Request $request, AuditLogger $audit)
    {
        $credentials = $request->validate(['email'=>['required','email'],'password'=>['required','string'],'remember'=>['nullable','boolean']]);
        $key = Str::lower($credentials['email']).'|'.$request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages(['email'=>'Terlalu banyak percobaan. Coba lagi dalam '.RateLimiter::availableIn($key).' detik.']);
        }
        if (!Auth::attempt(['email'=>$credentials['email'],'password'=>$credentials['password'],'is_active'=>true], (bool)($credentials['remember'] ?? false))) {
            RateLimiter::hit($key, 60);
            DB::table('login_logs')->insert(['email'=>$credentials['email'],'ip_address'=>$request->ip(),'user_agent'=>$request->userAgent(),'is_success'=>false,'failure_reason'=>'invalid_credentials','attempted_at'=>now(),'created_at'=>now(),'updated_at'=>now()]);
            throw ValidationException::withMessages(['email'=>'Email atau kata sandi tidak sesuai.']);
        }
        RateLimiter::clear($key);
        $request->session()->regenerate();
        $request->user()->update(['last_login_at'=>now()]);
        DB::table('login_logs')->insert(['user_id'=>$request->user()->id,'email'=>$request->user()->email,'ip_address'=>$request->ip(),'user_agent'=>$request->userAgent(),'is_success'=>true,'attempted_at'=>now(),'created_at'=>now(),'updated_at'=>now()]);
        $audit->log('auth.login', $request->user());
        return redirect()->intended(route('dashboard'));
    }

    public function register(Request $request, AuditLogger $audit)
    {
        abort_unless(config('gis.registration_enabled'), 404);
        $data = $request->validate([
            'name'=>['required','string','max:150'], 'company_name'=>['required','string','max:200'],
            'email'=>['required','email','max:190','unique:users,email'], 'phone'=>['required','string','max:30'],
            'password'=>['required','confirmed','min:10'], 'terms'=>['accepted'],
        ]);
        $user = DB::transaction(function () use ($data) {
            $user = User::create([
                'name'=>$data['name'],'company_name'=>$data['company_name'],'email'=>$data['email'],
                'phone'=>$data['phone'],'password'=>Hash::make($data['password']),'is_active'=>true,
            ]);
            $user->roles()->attach(Role::where('code','client')->value('id'));
            return $user;
        });
        Auth::login($user);
        $request->session()->regenerate();
        $audit->log('auth.register', $user);
        return redirect()->route('dashboard')->with('success','Akun berhasil dibuat. Selamat datang di Portal Sertifikasi GIS.');
    }

    public function logout(Request $request, AuditLogger $audit)
    {
        if ($request->user()) $audit->log('auth.logout', $request->user());
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login')->with('success','Anda telah keluar dengan aman.');
    }
}
