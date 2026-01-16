<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman login
     */
    public function showLoginForm()
    {
        // Jika sudah login, redirect ke dashboard sesuai role
        if (Auth::check()) {
            return $this->redirectToDashboard();
        }
        
        return view('auth.login');
    }
    
    /**
     * Proses login
     */
    public function login(LoginRequest $request)
    {
        $credentials = $request->only('email', 'password');
        
        // Attempt login
        if (Auth::attempt($credentials)) {
            // Regenerate session untuk keamanan
            $request->session()->regenerate();
            
            // Redirect ke dashboard sesuai role
            return $this->redirectToDashboard();
        }
        
        // Jika login gagal
        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }
    
    /**
     * Logout user
     */
    public function logout(Request $request)
    {
        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('login')->with('success', 'Anda berhasil logout.');
    }
    
    /**
     * Redirect ke dashboard berdasarkan role
     */
    protected function redirectToDashboard()
    {
        $user = Auth::user();
        
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($user->role === 'tenant') {
            return redirect()->route('tenant.dashboard');
        } elseif ($user->role === 'technician') {
            return redirect()->route('technician.dashboard');
        }
        
        // Default fallback
        return redirect('/');
    }
}