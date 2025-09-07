<?php

namespace App\Http\Controllers\Admin\Fakultas;

use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Controllers\Controller;

class AdminFakultasAkunController extends Controller
{
    public function index()
    {
        $users = User::with('prodi')->get();
        $prodis = \App\Models\Prodi::all();
        return view('admin.fakultas.akun.index', compact('users', 'prodis'));
    }

    public function resetPassword($id)
    {
        $user = User::findOrFail($id);
        $user->password = bcrypt('reset123');
        $user->must_change_password = true;  
        $user->save();

        return back()->with('success', 'Password berhasil direset. User wajib mengganti password saat login.');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return back()->with('success', 'Akun berhasil dihapus.');
    }

    public function update(Request $request)
    {
        $user = User::findOrFail($request->id);
        $user->name = $request->name;
        $user->username = $request->username;

        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
            $user->must_change_password = true;
        }

        $user->save();

        return redirect()->route('admin.fakultas.akun.index')->with('success', 'Akun berhasil diupdate!');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username',
            'password' => 'required|string|min:6',
            'role' => 'required|string',
            'prodi_id' => 'required_if:role,pembimbing|nullable|exists:prodis,id',
        ]);

        $user = new User();
        $user->name = $request->name;
        $user->username = $request->username;
        $user->password = bcrypt($request->password);
        $user->role = $request->role;
        $user->prodi_id = $request->prodi_id;
        $user->save();

        return redirect()->route('admin.fakultas.akun.index')->with('success', 'Akun baru berhasil ditambahkan!');
    }
}
