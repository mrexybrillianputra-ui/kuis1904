<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function adminForm() { return view('auth.login', ['mode'=>'admin']); }
    public function controlForm() { return view('auth.login', ['mode'=>'control']); }

    public function adminLogin(Request $request)
    {
        $data = $request->validate(['username'=>'required|string','password'=>'required|string']);
        $username = config('siap.admin_username', env('SIAP_ADMIN_USERNAME', 'admin'));
        $hash = config('siap.admin_password_hash', env('SIAP_ADMIN_PASSWORD_HASH'));
        if ($data['username'] !== $username || !$hash || !Hash::check($data['password'], $hash)) {
            return back()->withErrors(['login'=>'Username atau password salah.'])->withInput();
        }
        $request->session()->regenerate();
        $request->session()->put(['auth_role'=>'admin','auth_name'=>'Administrator']);
        return redirect()->route('admin.dashboard');
    }

    public function controlLogin(Request $request)
    {
        $data = $request->validate(['access_code'=>'required|string']);
        $controlCode = env('SIAP_CONTROL_CODE');
        if (!$controlCode || !hash_equals($controlCode, $data['access_code'])) {
            return back()->withErrors(['login'=>'Kode Control Center salah.']);
        }
        $request->session()->regenerate();
        $request->session()->put(['auth_role'=>'control','auth_name'=>'Control Center']);
        return redirect()->route('control.dashboard');
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }
}
