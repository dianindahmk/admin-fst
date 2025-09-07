<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class PasswordResetLinkController extends Controller
{
    public function showResetForm(Request $request)
    {
        return view('auth.reset-password');
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required|confirmed|min:6',
        ]);

        $user = User::where('username', $request->username)
            ->orWhere('npm', $request->username)
            ->first();

        if (!$user) {
            return back()->withErrors(['username' => 'Username/NPM tidak ditemukan.']);
        }

        if (!$user->must_change_password) {
            return back()->withErrors(['username' => 'Reset password belum diizinkan admin. Silakan hubungi admin.']);
        }

        $user->password = Hash::make($request->password);
        $user->must_change_password = false;
        $user->save();

        return redirect()->route('login')->with('status', 'Password berhasil direset. Silakan login dengan password baru.');
    }
}
