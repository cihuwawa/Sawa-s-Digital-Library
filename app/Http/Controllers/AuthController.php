<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
class AuthController extends Controller {
 public function showLogin(){return view('stitch.login');}
 public function login(Request $r){$data=$r->validate(['email'=>'required|email','username'=>'required|string','password'=>'required|string']);$u=User::where('email',$data['email'])->where('username',$data['username'])->first();if(!$u||!Hash::check($data['password'],$u->password))return back()->withErrors(['email'=>'Email, username, atau password tidak cocok.'])->onlyInput('email','username');if($u->status!=='active')return back()->withErrors(['email'=>$u->status==='pending'?'Akun menunggu persetujuan admin.':'Akun ditangguhkan.']);Auth::login($u,$r->boolean('remember'));$r->session()->regenerate();return redirect()->intended(route('home'));}
 public function register(Request $r){$data=$r->validate(['name'=>'required|string|max:120','username'=>'required|alpha_dash|unique:users','email'=>'required|email|unique:users','password'=>'required|string|min:8|confirmed','phone'=>'nullable|string|max:30']);$data['password']=Hash::make($data['password']);$data['member_code']='ANG-'.now()->format('Y').'-'.str_pad((string)(User::count()+1),3,'0',STR_PAD_LEFT);$data['status']='pending';$u=User::create($data);return redirect()->route('login')->with('success','Pendaftaran tersimpan. Silakan masuk setelah admin menyetujui akunmu.');}
 public function logout(Request $r){Auth::logout();$r->session()->invalidate();$r->session()->regenerateToken();return redirect()->route('login');}
}
