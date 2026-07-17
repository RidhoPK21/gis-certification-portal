<?php
namespace App\Http\Controllers;

use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function edit(Request $request){ return view('profile.edit',['user'=>$request->user()]); }
    public function update(Request $request, AuditLogger $audit){ $data=$request->validate(['name'=>['required','string','max:150'],'company_name'=>['nullable','string','max:200'],'phone'=>['nullable','string','max:30'],'job_title'=>['nullable','string','max:100']]); $old=$request->user()->only(array_keys($data)); $request->user()->update($data); $audit->log('profile.updated',$request->user(),$old,$data); return back()->with('success','Profil berhasil diperbarui.'); }
    public function password(Request $request, AuditLogger $audit){ $data=$request->validate(['current_password'=>['required','current_password'],'password'=>['required','confirmed','min:10']]); $request->user()->update(['password'=>Hash::make($data['password'])]); $audit->log('profile.password_changed',$request->user()); return back()->with('success','Kata sandi berhasil diganti.'); }
}
