<?php

namespace App\Http\Controllers\Admin\Fakultas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HmpController extends Controller
{
    public function masaBakti()
    {
        return view('admin.fakultas.hmp.masabakti');
    }
    public function templateDokumen()
    {
        return view('admin.fakultas.hmp.template');
    }
    public function index()
    {
        $prokers = \App\Models\Proker::with('user')
            ->orderByDesc('created_at')
            ->get();

        $pengajuans = \App\Models\PengajuanKegiatan::with(['proker', 'hmp'])
            ->orderByDesc('created_at')
            ->get();

        $statProposal = \App\Models\PengajuanKegiatan::where('status', 'diajukan')->count();

        return view('admin.fakultas.hmp.index', compact('prokers', 'pengajuans', 'statProposal'));
    }
    public function show($id)
    {
        $proker = \App\Models\Proker::with('user')->findOrFail($id);
        return view('admin.fakultas.hmp.show', compact('proker'));
    }
    public function tolak(Request $request, $id)
    {
        $request->validate([
            'catatan' => 'required|string|max:1000',
        ]);

        $proker = \App\Models\Proker::findOrFail($id);

        $proker->status = 'ditolak';
        $proker->catatan = $request->catatan;
        $proker->save();

        return redirect()->route('admin.fakultas.hmp.show', $id)
            ->with('success', 'Pengajuan telah ditolak dan catatan revisi dikirim.');
    }
    public function setujui($id)
    {
        $proker = \App\Models\Proker::findOrFail($id);
        $proker->status = 'disetujui';
        $proker->save();

        return redirect()->route('admin.fakultas.hmp.show', $id)
            ->with('success', 'Pengajuan telah disetujui.');
    }
    public function setujuiPengajuan($id)
    {
        $pengajuan = \App\Models\PengajuanKegiatan::findOrFail($id);
        $pengajuan->status = 'disetujui';
        $pengajuan->save();

        return redirect()->back()->with('success', 'Pengajuan dokumen berhasil disetujui.');
    }

    public function tolakPengajuan(Request $request, $id)
    {
        $request->validate([
            'catatan' => 'nullable|string|max:1000',
        ]);

        $pengajuan = \App\Models\PengajuanKegiatan::findOrFail($id);
        $pengajuan->status = 'ditolak';
        $pengajuan->catatan = $request->catatan;
        $pengajuan->save();

        return redirect()->back()->with('success', 'Pengajuan dokumen telah ditolak.');
    }
    public function revisiPengajuan(Request $request, $id)
    {
        $request->validate([
            'catatan' => 'required|string|max:1000',
        ]);

        $pengajuan = \App\Models\PengajuanKegiatan::findOrFail($id);
        $pengajuan->status = 'revisi';
        $pengajuan->catatan = $request->catatan;
        $pengajuan->save();

        return redirect()->back()->with('success', 'Pengajuan dikembalikan untuk revisi.');
    }
    public function pengajuanTerbaru()
    {
        $pengajuanTerbaru = \App\Models\PengajuanKegiatan::with(['hmp'])
            ->where('status', 'diajukan')
            ->orderByDesc('created_at')
            ->limit(10)
            ->get()
            ->map(function($item) {
                return [
                    'tanggal' => $item->created_at,
                    'nama' => $item->hmp->name ?? '-',
                    'jenis' => $item->jenis,
                    'status' => $item->status,
                    'aksi' => asset('storage/' . $item->file),
                    'tipe' => 'pengajuan',
                    'id' => $item->id,
                ];
            });

        return view('admin.fakultas.hmp.index', compact('pengajuanTerbaru'));
    }
}
