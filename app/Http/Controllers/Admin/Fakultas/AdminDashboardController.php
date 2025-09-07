<?php

namespace App\Http\Controllers\Admin\Fakultas;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $statSuratMasuk = \App\Models\Surat::where('status', 'divalidasi_prodi')->count();

        $statSuratCetak = \App\Models\Surat::where('status', 'diterbitkan')->count();

        $prokersDiajukan = \App\Models\Proker::with('user')
            ->where('status', 'diajukan')
            ->orderByDesc('created_at')
            ->get();

        $jumlahProker = \App\Models\Proker::where('status', 'diajukan')->count();
        $jumlahKegiatan = \App\Models\PengajuanKegiatan::where('status', 'diajukan')->count();
        $statProposal = $jumlahProker + $jumlahKegiatan;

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

        $prokers = \App\Models\Proker::with('user')
            ->where('status', 'diajukan')
            ->orderByDesc('created_at')
            ->get()
            ->map(function($proker) {
                return [
                    'tanggal' => $proker->created_at,
                    'nama' => $proker->user->name ?? '-',
                    'jenis' => 'proker',
                    'judul' => $proker->nama_proker,
                    'status' => $proker->status,
                    'aksi' => route('admin.fakultas.hmp.show', $proker->id),
                    'tipe' => 'proker',
                ];
            });

        $pengajuanKegiatan = \App\Models\PengajuanKegiatan::with(['hmp', 'proker'])
            ->where('status', 'diajukan')
            ->orderByDesc('created_at')
            ->get()
            ->map(function($item) {
                return [
                    'tanggal' => $item->created_at,
                    'nama' => $item->hmp->name ?? '-',
                    'jenis' => $item->jenis,
                    'judul' => $item->proker->nama_proker ?? '-',
                    'status' => $item->status,
                    'aksi' => asset('storage/' . $item->file),
                    'tipe' => 'kegiatan',
                ];
            });

        $pengajuanHmp = $prokers->concat($pengajuanKegiatan)->sortByDesc('tanggal')->values();

        $pengajuanSuratTerbaru = \App\Models\Surat::where('status', 'divalidasi_prodi')
            ->orderByDesc('created_at')
            ->limit(10)
            ->get()
            ->map(function($surat) {
                return [
                    'id' => $surat->id,
                    'tanggal' => $surat->created_at,
                    'nama' => $surat->user->name ?? '-',
                    'jenis' => $surat->jenis_surat,
                    'status' => $surat->status,
                    'aksi' => '#', 
                ];
            });

        return view('admin.fakultas.dashboard', compact(
            'statSuratMasuk',
            'statSuratCetak',
            'statProposal',
            'pengajuanSuratTerbaru',
            'pengajuanHmp'
        ));
    }

    public function dashboard()
    {
        $statSuratMasuk = \App\Models\Surat::where('status', 'divalidasi_prodi')
            ->whereNull('nomor_surat')
            ->count();

        $statSuratCetak = \App\Models\Surat::whereNotNull('nomor_surat')->count();

        $statProposal = \App\Models\Proker::where('status', 'diajukan')->count();

        $pengajuanTerbaru = \App\Models\Surat::where('status', 'divalidasi_prodi')
            ->whereNull('nomor_surat')
            ->orderByDesc('created_at')
            ->take(5)
            ->get()
            ->map(function($surat) {
                return [
                    'id' => $surat->id,
                    'tanggal' => $surat->created_at,
                    'nama' => $surat->user->name ?? '-',
                    'jenis' => $surat->jenis_surat,
                    'status' => $surat->status,
                    'tipe' => 'surat',
                ];
            });

        $prokersDiajukan = \App\Models\Proker::where('status', 'diajukan')->get();

        return view('admin.fakultas.dashboard', compact(
            'statSuratMasuk',
            'statSuratCetak',
            'statProposal',
            'pengajuanTerbaru',
            'prokersDiajukan'
        ));
    }

    private function getStatusLabel($status)
    {
        switch ($status) {
            case 'disetujui':
            case 'disetujui_prodi':
                return 'Divalidasi';
            case 'siap_cetak':
                return 'Siap Cetak';
            case 'ditolak':
                return 'Ditolak';
            default:
                return ucfirst($status);
        }
    }
}
