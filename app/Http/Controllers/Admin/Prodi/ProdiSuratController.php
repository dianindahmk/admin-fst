<?php

namespace App\Http\Controllers\Admin\Prodi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Surat;
use Illuminate\Support\Facades\View;

class ProdiSuratController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $prodiId = $user->prodi_id;

        $surats = Surat::with('user')
            ->whereHas('user', function ($q) use ($prodiId) {
                $q->where('prodi_id', $prodiId);
            })
            ->orderByDesc('created_at')
            ->get();

        return view('admin.prodi.surat.index', compact('surats'));
    }

    public function show($id)
    {
        $surat = Surat::findOrFail($id);

        $dataPengajuan = $surat->data_pengajuan ?? [];

        $raw = $surat->jenis_surat ?? '';
        $key = strtolower(trim($raw));
        $key = str_replace([' ', '-'], '_', $key);

        $templateMap = [
            'aktif_kuliah'         => 'admin.prodi.surat.template_aktif_kuliah',
            'observasi_penelitian' => 'admin.prodi.surat.template_observasi_penelitian',
            'observasi_magang'     => 'admin.prodi.surat.template_observasi_magang',
            'permohonan_magang'    => 'admin.prodi.surat.template_permohonan_magang',
            'survey_penelitian'    => 'admin.prodi.surat.template_survey_penelitian',
        ];

        $view = $templateMap[$key] ?? 'admin.prodi.surat.template_default';

        return view($view, compact('surat', 'dataPengajuan'));
    }

    public function preview($id, Request $request)
    {
        $surat = Surat::findOrFail($id);
        $dataPengajuan = is_array($surat->data_pengajuan)
            ? $surat->data_pengajuan
            : json_decode($surat->data_pengajuan, true) ?? [];

        // gunakan param 'jenis' jika diberikan, kalau tidak pakai nilai di model
        $rawJenis = $request->query('jenis') ?? $surat->jenis_surat ?? '';
        $key = strtolower(trim($rawJenis));
        $key = str_replace([' ', '-'], '_', $key);

        $templateMap = [
            'aktif_kuliah'         => 'admin.prodi.surat.template_aktif_kuliah',
            'observasi_penelitian' => 'admin.prodi.surat.template_observasi_penelitian',
            'observasi_magang'     => 'admin.prodi.surat.template_observasi_magang',
            'permohonan_magang'    => 'admin.prodi.surat.template_permohonan_magang',
            'survey_penelitian'    => 'admin.prodi.surat.template_survey_penelitian',
        ];

        $template = $templateMap[$key] ?? 'admin.prodi.surat.template_default';

        // debug kecil jika view tidak ditemukan
        if (! View::exists($template)) {
            // sementara kembalikan info agar mudah debug; setelah yakin hapus/ubah ke fallback
            abort(500, "Template view not found: {$template} (jenis: {$rawJenis}, key: {$key})");
        }

        return view($template, [
            'surat' => $surat,
            'dataPengajuan' => $dataPengajuan,
        ]);
    }

    private function renderSuratTemplate($surat, $dataPengajuan)
    {
        $raw = $surat->jenis_surat ?? '';
        $key = strtolower(trim($raw));
        $key = str_replace([' ', '-'], '_', $key);

        $templateMap = [
            'aktif_kuliah'         => 'admin.prodi.surat.template_aktif_kuliah',
            'observasi_magang'     => 'admin.prodi.surat.template_observasi_magang',
            'permohonan_magang'    => 'admin.prodi.surat.template_permohonan_magang',
            'observasi_penelitian' => 'admin.prodi.surat.template_observasi_penelitian',
            'survey_penelitian'    => 'admin.prodi.surat.template_survey_penelitian',
        ];

        $template = $templateMap[$key] ?? 'admin.prodi.surat.template_default';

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