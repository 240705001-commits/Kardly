<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:120', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::query()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('success', 'Akun berhasil dibuat. Selamat datang di Kardly!');
    }

    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'))->with('success', 'Berhasil masuk.');
        }

        return back()
            ->withErrors(['email' => 'Email atau password tidak sesuai.'])
            ->onlyInput('email');
    }

    public function firebaseLogin(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id_token' => ['required', 'string'],
        ]);

        $apiKey = config('firebase.api_key');

        if (! $apiKey) {
            return back()->withErrors(['email' => 'Login Google belum dikonfigurasi (FIREBASE_API_KEY kosong).']);
        }

        $response = Http::asJson()->post('https://identitytoolkit.googleapis.com/v1/accounts:lookup?key='.$apiKey, [
            'idToken' => $validated['id_token'],
        ]);

        if (! $response->ok()) {
            return back()->withErrors(['email' => 'Gagal memverifikasi akun Google. Silakan coba lagi.']);
        }

        $firebaseUser = $response->json('users.0');

        if (! $firebaseUser || empty($firebaseUser['email'])) {
            return back()->withErrors(['email' => 'Data akun Google tidak valid.']);
        }

        $firebaseUid = $firebaseUser['localId'] ?? null;
        $email = $firebaseUser['email'];
        $name = $firebaseUser['displayName'] ?? Str::before($email, '@');
        $avatar = $firebaseUser['photoUrl'] ?? null;
        $emailVerified = (bool) ($firebaseUser['emailVerified'] ?? false);

        $user = User::query()->where('firebase_uid', $firebaseUid)->first();

        if (! $user) {
            $user = User::query()->where('email', $email)->first();
        }

        if ($user) {
            $user->forceFill([
                'firebase_uid' => $user->firebase_uid ?: $firebaseUid,
                'avatar_url' => $avatar ?: $user->avatar_url,
                'email_verified_at' => $user->email_verified_at ?: ($emailVerified ? now() : null),
            ])->save();
        } else {
            $user = User::query()->create([
                'name' => $name,
                'email' => $email,
                'firebase_uid' => $firebaseUid,
                'avatar_url' => $avatar,
                'password' => null,
                'email_verified_at' => $emailVerified ? now() : null,
            ]);
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'))->with('success', 'Berhasil masuk dengan Google.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Kamu sudah keluar.');
    }
}
