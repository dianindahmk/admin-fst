<?php

namespace App\Http\Controllers\Admin\Fakultas;

use Illuminate\Http\Request;
use App\Models\Surat;
use Spatie\Browsershot\Browsershot;
use App\Http\Controllers\Controller;

class AdminSuratController extends Controller
{
    public function index()
    {
        $suratSiapNomor = Surat::where('status', 'divalidasi_prodi')
            ->whereNull('nomor_surat')
            ->get();

        $suratTerbit = Surat::whereNotNull('nomor_surat')
            ->orderByDesc('created_at')
            ->get();

        return view('admin.fakultas.surat.index', compact('suratSiapNomor', 'suratTerbit'));
    }

    public function show($id)
    {
        $surat = Surat::findOrFail($id);
        return view('admin.fakultas.surat.show', compact('surat'));
    }

    public function inputNomor($id)
    {
        $surat = Surat::with('user.prodi')->findOrFail($id);
        // jika belum di-cast di model:
        if (is_string($surat->data_pengajuan)) {
            $surat->data_pengajuan = json_decode($surat->data_pengajuan, true) ?? [];
        }

        $jenisSuratList = [
            'observasi_magang' => 'Observasi Awal Magang',
            'observasi_penelitian' => 'Observasi Awal Penelitian',
            'permohonan_magang' => 'Permohonan Magang / Praktik Industri',
            'aktif_kuliah' => 'Surat Keterangan Aktif Kuliah',
            'survey_penelitian' => 'Permohonan Survey Penelitian',
        ];

        return view('admin.fakultas.surat.input_nomor', compact('surat', 'jenisSuratList'));
    }

    public function preview($id)
    {
        $surat = Surat::with(['user.prodi'])->findOrFail($id);
        $dataPengajuan = json_decode($surat->data_pengajuan, true);

        if (empty($dataPengajuan['prodi']) && $surat->user && $surat->user->prodi) {
            $dataPengajuan['prodi'] = $surat->user->prodi->nama_prodi;
        }

        $templateMap = [
            'aktif_kuliah'         => 'admin.fakultas.surat.template_aktif_kuliah',
            'observasi_magang'     => 'admin.fakultas.surat.template_observasi_magang',
            'permohonan_magang'    => 'admin.fakultas.surat.template_permohonan_magang',
            'observasi_penelitian' => 'admin.fakultas.surat.template_observasi_penelitian',
            'survey_penelitian'    => 'admin.fakultas.surat.template_survey_penelitian',
        ];

        $template = $templateMap[$surat->jenis_surat] ?? 'admin.fakultas.surat.template_default';

        return view($template, [
            'surat' => $surat,
            'dataPengajuan' => $dataPengajuan,
        ]);
    }

    public function terbitkan($id, Request $request)
    {
        $surat = Surat::findOrFail($id);

        $nomor_urut = $request->nomor_urut;
        $kode_prodi = $request->kode_prodi;
        $tanggal_terbit = $request->tanggal_terbit;
        $tahun = \Carbon\Carbon::parse($tanggal_terbit)->format('Y');

        $nomor_surat = $nomor_urut . '/SPm/FST/Ubhi/' . $kode_prodi . '/' . $tahun;

        $surat->nomor_urut = $nomor_urut;
        $surat->kode_prodi = $kode_prodi;
        $surat->tanggal_terbit = $tanggal_terbit;
        $surat->nomor_surat = $nomor_surat;
        $surat->status = 'diterbitkan';
        $surat->save();

        return redirect()->route('admin.fakultas.surat.index')->with('success', 'Nomor surat berhasil disimpan!');
    }

    public function download($id)
    {
        $surat = Surat::with(['user.prodi'])->findOrFail($id);
        $dataPengajuan = json_decode($surat->data_pengajuan, true);

        if (empty($dataPengajuan['prodi']) && $surat->user && $surat->user->prodi) {
            $dataPengajuan['prodi'] = $surat->user->prodi->nama_prodi;
        }

        $templateMap = [
            'aktif_kuliah'         => 'admin.fakultas.surat.template_aktif_kuliah',
            'observasi_magang'     => 'admin.fakultas.surat.template_observasi_magang',
            'permohonan_magang'    => 'admin.fakultas.surat.template_permohonan_magang',
            'observasi_penelitian' => 'admin.fakultas.surat.template_observasi_penelitian',
            'survey_penelitian'    => 'admin.fakultas.surat.template_survey_penelitian',
        ];

        $template = $templateMap[$surat->jenis_surat] ?? 'admin.fakultas.surat.template_default';

        $html = view($template, compact('surat', 'dataPengajuan'))->render();

        return response(
            Browsershot::html($html)
                ->format('A4')
                ->margins(0, 0, 0, 0)
                ->showBackground()
                ->pdf()
        )->withHeaders([
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="surat-'.$surat->jenis_surat.'.pdf"',
        ]);
    }
}