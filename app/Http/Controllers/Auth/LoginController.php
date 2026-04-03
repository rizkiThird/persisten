<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\XpService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;


class LoginController extends Controller
{
    public function showRegisterForm()
    {
        return view('Auth.daftar');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'no_hp'    => 'required|numeric|digits_between:11,13',
            'email'    => 'required|email|unique:users,email',
            'password' => [
                'required',
                'min:6',
                'confirmed',
                'regex:/[0-9]/',
                'regex:/[^A-Za-z0-9]/',
            ],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email'    => 'Format email tidak valid.',
            'email.unique'   => 'Email sudah terdaftar, gunakan email lain.',
        ]);

        $user = User::create([
            'name' => $request->name,
            'no_hp' => $request->no_hp,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'peserta',
        ]);

        Auth::login($user);

        try {
            $user->sendEmailVerificationNotification();
            return redirect()->route('verification.notice');
        } catch (\Exception $e) {

            return redirect('/')->with('warning', 'Pendaftaran berhasil! Namun kami gagal mengirim email verifikasi ke Gmail Anda karena kendala koneksi server.');
        }
    }


    public function showLoginForm()
    {
        return view('Auth.masuk');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            if ($user->role === 'admin') {
                return redirect()->intended('/admin/dashboard');
            }

            if ($user->role === 'peserta' && !$user->hasVerifiedEmail()) {
                return redirect()->route('verification.notice')
                    ->with('warning', 'Silakan verifikasi email terlebih dahulu.');
            }


            $xpService = new XpService();
            $xpService->addXp($user, 'login', 50);

            return redirect()->intended('/');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function redirectToGoogle()
    {
        return Socialite::driver('google')->stateless()->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();

            $user = User::where('email', $googleUser->email)->first();

            if (!$user) {
                $user = User::create([
                    'name'              => $googleUser->name,
                    'email'             => $googleUser->email,
                    'google_id'         => $googleUser->id,
                    'role'              => 'peserta',
                    'password'          => Hash::make(uniqid()),
                    'email_verified_at' => now(),
                ]);
            } else {

                if (!$user->email_verified_at) {
                    $user->email_verified_at = now();
                    $user->save();
                }
            }

            Auth::login($user);
            session()->regenerate();

            $xpService = new \App\Services\XpService();
            $xpService->addXp($user, 'login', 50);

            return redirect('/');
        } catch (\Exception $e) {
            dd($e->getMessage());
        }
    }


    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/masuk');
    }
}
