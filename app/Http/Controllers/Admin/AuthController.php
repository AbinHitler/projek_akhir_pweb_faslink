<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function create(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route(
                Auth::user()->role === 'admin' ? 'admin.dashboard' : 'user.dashboard'
            );
        }

        return view('login');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'identifier' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $identifier = trim($data['identifier']);

        if (strtolower($identifier) === 'admin@faslink.test') {
            $admin = User::where('email', 'admin@faslink.test')
                ->where('role', 'admin')
                ->first();

            if ($admin && Hash::check($data['password'], $admin->password)) {
                Auth::login($admin);
                $request->session()->regenerate();

                return redirect()->route('admin.dashboard');
            }

            return back()->withInput($request->only('identifier'))
                ->withErrors(['login' => 'Email atau password admin salah.']);
        }

        $user = User::where('nim', $identifier)
            ->orWhere('email', $identifier)
            ->first();

        if (! $user) {
            return back()->withInput($request->only('identifier'))
                ->withErrors(['login' => 'Harap daftar terlebih dahulu.']);
        }

        if ($user->role !== 'mahasiswa' || ! Hash::check($data['password'], $user->password)) {
            return back()->withInput($request->only('identifier'))
                ->withErrors(['login' => 'NIM/email atau password salah.']);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('user.dashboard');
    }

    public function showRegister(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route(
                Auth::user()->role === 'admin' ? 'admin.dashboard' : 'user.dashboard'
            );
        }

        return view('register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'regex:/^[\pL\pM\s.\'-]+$/u'],
            'nim' => ['required', 'string', 'max:30', 'unique:users,nim'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.regex' => 'Nama hanya boleh berisi huruf dan tanda baca nama, tanpa angka.',
            'nim.unique' => 'NIM sudah terdaftar. Silakan login.',
            'email.unique' => 'Email sudah terdaftar. Silakan login.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'nim' => $data['nim'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'mahasiswa',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('user.dashboard')
            ->with('success', 'Pendaftaran berhasil.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
