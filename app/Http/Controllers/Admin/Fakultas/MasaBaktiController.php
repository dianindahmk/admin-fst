<?php

namespace App\Http\Controllers\Admin\Fakultas;

use App\Http\Controllers\Controller;
use App\Models\MasaBakti;
use App\Models\User;
use Illuminate\Http\Request;

class MasaBaktiController extends Controller
{
    public function index()
    {
        $masabaktis = MasaBakti::with('hmp')->orderByDesc('tahun_mulai')->get();
        $listHmp = User::where('role', 'hmp')->get();

        return view('admin.fakultas.hmp.masabakti', compact('masabaktis', 'listHmp'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'hmp_id' => 'required|exists:users,id',
            'tahun_mulai' => 'required|integer',
            'tahun_selesai' => 'required|integer|gt:tahun_mulai',
        ]);

        MasaBakti::create([
            'hmp_id' => $request->hmp_id,
            'tahun_mulai' => $request->tahun_mulai,
            'tahun_selesai' => $request->tahun_selesai,
            'status' => 'nonaktif',
        ]);

        return redirect()->back()->with('success', 'Masa bakti berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'hmp_id' => 'required|exists:users,id',
            'tahun_mulai' => 'required|integer',
            'tahun_selesai' => 'required|integer|gt:tahun_mulai',
        ]);

        $mb = MasaBakti::findOrFail($id);
        $mb->hmp_id = $request->hmp_id;
        $mb->tahun_mulai = $request->tahun_mulai;
        $mb->tahun_selesai = $request->tahun_selesai;
        $mb->save();

        return redirect()->route('admin.fakultas.hmp.masabakti')->with('success', 'Masa bakti berhasil diubah.');
    }

    public function destroy($id)
    {
        $mb = MasaBakti::findOrFail($id);
        $mb->delete();
        return redirect()->back()->with('success', 'Masa bakti berhasil dihapus.');
    }

    public function setAktif($id)
    {
        MasaBakti::query()->update(['status' => 'nonaktif']);
        $mb = MasaBakti::findOrFail($id);
        $mb->status = 'aktif';
        $mb->save();

        return redirect()->back()->with('success', 'Masa bakti di-set aktif.');
    }

    public function setNonaktif($id)
    {
        $masabakti = MasaBakti::findOrFail($id);
        $masabakti->status = 'selesai';
        $masabakti->save();

        return redirect()->back()->with('success', 'Masa bakti berhasil dinonaktifkan.');
    }
}
