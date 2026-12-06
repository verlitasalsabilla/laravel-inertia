<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class AuthController extends Controller
{
    // Menampilkan halaman autentikasi dalam mode masuk.
    public function create(): Response
    {
        return Inertia::render('Auth/Login', [
            'demoLoginEnabled' => app()->environment(['local', 'testing']),
            'mode' => 'login',
        ]);
    }

    // Menampilkan halaman autentikasi dalam mode pendaftaran.
    public function register(): Response
    {
        return Inertia::render('Auth/Login', [
            'mode' => 'register',
        ]);
    }

    // Memvalidasi kredensial, membuat sesi, dan menangani kegagalan masuk.
    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Email atau kata sandi tidak sesuai.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('posts.index'));
    }

    // Membuat akun baru dari data tervalidasi lalu langsung masuk sebagai pengguna.
    public function storeRegistration(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('posts.index');
    }

    // Menyediakan masuk demo hanya pada lingkungan lokal dan pengujian.
    public function demo(Request $request): RedirectResponse
    {
        abort_unless(app()->environment(['local', 'testing']), 404);

        $user = User::firstOrCreate(
            ['email' => 'demo@example.com'],
            [
                'name' => 'Demo User',
                'password' => Str::random(64),
            ],
        );

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('posts.index'));
    }

    // Mengakhiri autentikasi serta mengosongkan sesi dan token CSRF.
    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
