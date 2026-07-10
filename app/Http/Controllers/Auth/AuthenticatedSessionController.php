<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $login = $request->username;

        $isMahasiswa = \App\Models\User::where('role', 'mahasiswa')->where('npm', $login)->exists();

        $field = $isMahasiswa ? 'npm' : 'username';

        if (!Auth::attempt([$field => $login, 'password' => $request->password], $request->boolean('remember'))) {
            return back()->withErrors([
                'username' => 'Username/NPM atau password salah.',
            ]);
        }

        $request->session()->regenerate();

        return match (Auth::user()->role) {
            'admin_fakultas' => redirect()->route('admin.fakultas.dashboard'),
            'admin_prodi'    => redirect()->route('adminprodi.dashboard'),
            'hmp'            => redirect()->route('dashboard.hmp'),
            'mahasiswa'      => redirect()->route('dashboard'),
            default          => redirect('/'),
        };
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}