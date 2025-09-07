<?php

namespace App\Http\Controllers\HMP;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PengajuanKegiatan;
use Illuminate\Support\Facades\Storage;
use App\Models\TemplateDokumen;

class PengajuanKegiatanController extends Controller
{
    public function store(Request $request, $jenis)
    {
        $request->validate([
            'proker_id' => 'required|exists:prokers,id',
            'file_proposal' => 'required|mimes:pdf|max:2048',
        ]);

        $filePath = $request->file('file_proposal')->store('pengajuan_kegiatan');

        PengajuanKegiatan::create([
            'proker_id' => $request->proker_id,
            'jenis' => $jenis,
            'status' => 'diajukan', 
            'file' => $filePath,
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('hmp.pengajuan.jenis', ['jenis' => $jenis])
            ->with('success', 'Pengajuan berhasil disimpan.');
    }

    public function createProposal()
    {
        return view('hmp.proposal.create');
    }
    public function createLaporan()
    {
        return view('hmp.laporan.create');
    }
    public function createLpj()
    {
        return view('hmp.lpj.create');
    }
    public function index()
    {
        $templates = TemplateDokumen::latest()->get();
        return view('hmp.template.index', compact('templates'));
    }

    public function upload(Request $request, $id = null)
    {
        $request->validate([
            'jenis' => 'required|in:proposal,laporan,lpj',
            'proker_id' => 'required|exists:prokers,id',
            'file' => 'required|mimes:pdf|max:20480',
        ]);

        $proker = \App\Models\Proker::findOrFail($request->proker_id);
        $namaProker = preg_replace('/[^A-Za-z0-9_\-]/', '', str_replace(' ', '', $proker->nama_proker)); // hilangkan spasi & karakter aneh

        $namaFileBaru = strtolower($request->jenis) . '_' . $namaProker . '.' . $request->file('file')->getClientOriginalExtension();

        $filePath = $request->file('file')->storeAs('dokumen', $namaFileBaru, 'public');

        PengajuanKegiatan::create([
            'user_id' => auth()->id(),
            'proker_id' => $request->proker_id,
            'jenis' => $request->jenis,
            'status' => 'diajukan',
            'file' => $filePath,
        ]);

        if ($id) {
            $pengajuan = PengajuanKegiatan::findOrFail($id);
            if ($pengajuan->status == 'ditolak' && $pengajuan->user_id == auth()->id()) {
                if ($pengajuan->file && \Storage::disk('public')->exists($pengajuan->file)) {
                    \Storage::disk('public')->delete($pengajuan->file);
                }
                $pengajuan->file = $filePath;
                $pengajuan->status = 'diajukan'; 
                $pengajuan->catatan = null;
                $pengajuan->save();
            }
        }

        return redirect()->back()->with('success', 'Dokumen berhasil diunggah!');
    }

    public function showUploadForm()
    {
        $prokers = \App\Models\Proker::where('user_id', auth()->id())
            ->where('status', 'disetujui')
            ->get();

        return view('hmp.dokumen.upload', compact('prokers'));
    }
}
