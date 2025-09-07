<?php

namespace App\Http\Controllers\Admin\Fakultas;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AdminFakultasPengumumanController extends Controller
{
    public function create()
    {
        return view('admin.fakultas.pengumuman.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'status' => 'required|in:tampil,draf',
        ]);

        \DB::table('pengumuman')->insert([
            'judul' => $request->judul,
            'isi' => $request->isi,
            'status' => $request->status,
            'created_at' => now(),
            'updated_at' => now(),
            'dibuat_oleh' => auth()->user()->name,
        ]);

        return redirect()->route('admin.fakultas.pengumuman')->with('success', 'Pengumuman berhasil disimpan!');
    }

    public function edit($id)
    {
        $pengumuman = \DB::table('pengumuman')->where('id', $id)->first();
        return view('admin.fakultas.pengumuman.form', compact('pengumuman'));
    }
    public function tampilkan($id)
    {
        \DB::table('pengumuman')->where('id', $id)->update(['status' => 'tampil']);
        return redirect()->route('admin.fakultas.pengumuman')->with('success', 'Pengumuman berhasil ditampilkan.');
    }
    public function destroy($id)
    {
        \DB::table('pengumuman')->where('id', $id)->delete();
        return redirect()->route('admin.fakultas.pengumuman')->with('success', 'Pengumuman berhasil dihapus.');
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'status' => 'required|in:tampil,draf',
        ]);

        \DB::table('pengumuman')->where('id', $id)->update([
            'judul' => $request->judul,
            'isi' => $request->isi,
            'status' => $request->status,
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.fakultas.pengumuman')->with('success', 'Pengumuman berhasil diupdate!');
    }
    public function arsipkan($id)
    {
        $pengumuman = \DB::table('pengumuman')->where('id', $id)->first();
        $pengumuman->status = 'draf';
        $pengumuman->save();
        return redirect()->route('admin.fakultas.pengumuman')->with('success', 'Pengumuman berhasil diarsipkan.');
    }
}