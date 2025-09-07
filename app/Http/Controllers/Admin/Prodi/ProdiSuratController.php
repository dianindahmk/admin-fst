<?php

namespace App\Http\Controllers\Admin\Prodi;

use Illuminate\Http\Request;
use App\Models\Surat;
use App\Models\Proker;
use App\Http\Controllers\Controller;

class ProdiSuratController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $surat = Surat::whereHas('user', function($q) use ($user) {
                $q->where('prodi_id', $user->prodi_id);
            })
            ->whereIn('status', ['diajukan', 'divalidasi_prodi', 'ditolak'])
            ->orderByDesc('created_at')
            ->get();

        $namaProdi = $user->prodi->nama_prodi ?? '-';

        return view('admin.prodi.surat.index', compact('surat', 'namaProdi'));
    }

    public function show($id)
    {
        $surat = Surat::findOrFail($id);
        $dataPengajuan = is_array($surat->data_pengajuan)
            ? $surat->data_pengajuan
            : json_decode($surat->data_pengajuan, true) ?? [];

        return $this->renderSuratTemplate($surat, $dataPengajuan);
    }

    public function preview($id)
    {
        $surat = Surat::findOrFail($id);
        $dataPengajuan = is_array($surat->data_pengajuan)
            ? $surat->data_pengajuan
            : json_decode($surat->data_pengajuan, true) ?? [];

        return $this->renderSuratTemplate($surat, $dataPengajuan);
    }

    private function renderSuratTemplate($surat, $dataPengajuan)
    {
        $templateMap = [
            'aktif_kuliah'         => 'admin.prodi.surat.template_aktif_kuliah',
            'observasi_magang'     => 'admin.prodi.surat.template_observasi_magang',
            'permohonan_magang'    => 'admin.prodi.surat.template_permohonan_magang',
            'observasi_penelitian' => 'admin.prodi.surat.template_observasi_penelitian',
            'survey_penelitian'    => 'admin.prodi.surat.template_survey_penelitian',
        ];

        $template = $templateMap[$surat->jenis_surat] ?? 'admin.prodi.surat.template_default';

        return view($template, [
            'surat' => $surat,
            'dataPengajuan' => $dataPengajuan,
        ]);
    }

    public function validasi($id)
    {
        $surat = Surat::findOrFail($id);
        $surat->status = 'divalidasi_prodi';
        $surat->save();

        return back()->with('success', 'Surat berhasil divalidasi oleh prodi.');
    }

    public function tolak(Request $request, $id)
    {
        $surat = Surat::findOrFail($id);
        $surat->status = 'ditolak';
        $surat->catatan = $request->catatan;
        $surat->save();

        return back()->with('success', 'Surat ditolak dengan catatan.');
    }

    public function dashboard()
    {
        $user = auth()->user();

        $suratMasuk = Surat::whereHas('user', function($q) use ($user) {
                $q->where('prodi_id', $user->prodi_id);
            })
            ->where('status', 'diajukan')
            ->orderByDesc('created_at')
            ->get();

        $namaProdi = $user->prodi->nama_prodi ?? '-';

        return view('dashboard.admin_prodi', compact('suratMasuk', 'namaProdi'));
    }
}