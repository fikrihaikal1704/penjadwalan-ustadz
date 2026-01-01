<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Masjid;
use App\Models\Ustadz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    /**
     * Show login form
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle login
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            
            $user = Auth::user();

            // Cek verifikasi: hanya admin yang boleh login tanpa verifikasi
            if (!$user->is_verified && !$user->isAdmin()) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'email' => 'Akun Anda belum diverifikasi oleh admin.',
                ])->onlyInput('email');
            }
            
            // Redirect based on role
            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard');
            } elseif ($user->isMasjid()) {
                return redirect()->route('masjid.dashboard');
            } elseif ($user->isUstadz()) {
                return redirect()->route('ustadz.dashboard');
            }
            
            return redirect()->intended('/');
        }

        return back()->withErrors([
            'email' => 'Kredensial yang diberikan tidak cocok dengan catatan kami.',
        ])->onlyInput('email');
    }

    /**
     * Show registration form
     */
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    /**
     * Handle registration
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'role' => ['required', 'in:masjid,ustadz'],
        ]);

        try {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => $validated['role'],
                'is_verified' => false,
            ]);

            // Create profile based on role
            if ($validated['role'] === 'masjid') {
                Masjid::create([
                    'user_id' => $user->id,
                    'nama_masjid' => $validated['name'],
                    'alamat' => null,
                    'kota' => null,
                    'provinsi' => null,
                ]);
            } elseif ($validated['role'] === 'ustadz') {
                Ustadz::create([
                    'user_id' => $user->id,
                    'nama_lengkap' => $validated['name'],
                ]);
            }

            return redirect()->route('login')->with('success', 'Registrasi berhasil! Akun Anda menunggu verifikasi dari admin.');
        } catch (\Exception $e) {
            \Log::error('Registration error: ' . $e->getMessage(), [
                'email' => $request->email,
                'role' => $request->role,
                'trace' => $e->getTraceAsString()
            ]);
            
            return back()->withInput()->withErrors([
                'error' => 'Terjadi kesalahan saat registrasi. Silakan coba lagi atau hubungi administrator.'
            ]);
        }
    }

    /**
     * Handle logout
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
