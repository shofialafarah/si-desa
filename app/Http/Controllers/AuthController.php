<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login() {
        if (Auth::check()) {
            // Kalau sudah login, langsung ke dashboard
            return redirect('/dashboard');
        }

        return view('pages.auth.login');
    }

    public function authenticate(Request $request) {
        if (Auth::check()) {
            return redirect('/dashboard');
        }

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required'    => 'Email harus diisi',
            'email.email'       => 'Email tidak valid',
            'password.required' => 'Password harus diisi',
        ]);
 
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $userStatus = Auth::user()->status;

            if ($userStatus == 'submitted') {
                $this->_logout($request);
                return back()->withErrors([
                    'email' => 'Akun Anda masih menunggu persetujuan admin',
                ]);
            } elseif ($userStatus == 'rejected') {
                $this->_logout($request);
                return back()->withErrors([
                    'email' => 'Akun Anda telah ditolak admin',
                ]);
            }
 
            return redirect()->intended('/dashboard');
        }
 
        return back()->withErrors([
            'email' => 'Terjadi kesalahan, periksa kembali email atau password Anda.',
        ])->onlyInput('email');
    }

    public function registerView() {
        if (Auth::check()) {
            return redirect('/dashboard');
        }

        return view('pages.auth.register');
    }

    public function register(Request $request) {
        if (Auth::check()) {
            return redirect('/dashboard');
        }

        $validated = $request->validate([
            'name'      => ['required'],
            'email'     => ['required', 'email', 'unique:users,email'],
            'password'  => ['required', 'min:8'],
        ], [
            'name.required'     => 'Nama lengkap harus diisi',
            'email.required'    => 'Email harus diisi',
            'email.email'       => 'Email tidak valid',
            'email.unique'      => 'Email sudah digunakan',
            'password.required' => 'Password harus diisi',
            'password.min'      => 'Password minimal 8 karakter',
        ]);

        $user = new User();
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->password = Hash::make($validated['password']);
        $user->role_id = 2;
        $user->status  = 'submitted';
        $user->saveOrFail();

        return redirect('/')->with('success', 'Berhasil mendaftarkan akun, menunggu persetujuan admin');
    }

    private function _logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }

    public function logout(Request $request) {
        if (!Auth::check()) {
            return redirect('/');
        }

        $this->_logout($request);
    
        return redirect('/');
    }
}
