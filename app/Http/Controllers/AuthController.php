<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
class AuthController extends Controller
{
    public function showLogin() { return view('auth.login'); }
    public function showRegister() { return view('auth.register'); }
    public function register(Request $request) {
        $data = $request->validate(['name'=>['required','string','max:100'], 'email'=>['required','email','max:255','unique:users,email'], 'password'=>['required','confirmed',Password::min(8)]]);
        $user = User::create(['name'=>$data['name'], 'email'=>$data['email'], 'password'=>Hash::make($data['password'])]);
        Auth::login($user); $request->session()->regenerate();
        return redirect()->route('dashboard')->with('success','Akun berhasil dibuat. Selamat datang di Bite Genie!');
    }
    public function login(Request $request) {
        $credentials = $request->validate(['email'=>['required','email'], 'password'=>['required','string']]);
        if (Auth::attempt($credentials, $request->boolean('remember'))) { $request->session()->regenerate(); return redirect()->intended(route('dashboard'))->with('success','Login berhasil.'); }
        return back()->withErrors(['email'=>'Email atau password tidak sesuai.'])->onlyInput('email');
    }
    public function logout(Request $request) { Auth::logout(); $request->session()->invalidate(); $request->session()->regenerateToken(); return redirect()->route('home')->with('success','Kamu sudah logout.'); }
}
