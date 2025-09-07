<?php

namespace App\Http\Controllers\Hmp;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PengajuanKegiatan;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        $pengajuan_kegiatan = PengajuanKegiatan::whereHas('proker', function($q) use ($userId) {
            $q->where('user_id', $userId);
        })->get();

        $stat = [
            'total_proker' => \App\Models\Proker::where('user_id', $userId)->count(),
            'proposal' => $pengajuan_kegiatan->where('jenis', 'proposal')->count(),
            'laporan' => $pengajuan_kegiatan->where('jenis', 'laporan')->count(),
            'lpj' => $pengajuan_kegiatan->where('jenis', 'lpj')->count(),
        ];

        $riwayat = [];
        foreach ($pengajuan_kegiatan as $dok) {
            $riwayat[] = [
                'jenis' => ucfirst($dok->jenis_pengajuan),
                'nama' => $dok->nama_proker,
                'status' => ucfirst($dok->status),
                'url' => $dok->file ? asset('storage/'.$dok->file) : null,
            ];
        }

        if (auth()->user()->role === 'pembimbing') {
            $prodiId = auth()->user()->prodi_id;
            $pengajuans = PengajuanKegiatan::whereHas('user', function($q) use ($prodiId) {
                $q->where('prodi_id', $prodiId);
            })->get();
            $prokers = \App\Models\Proker::whereHas('user', function($q) use ($prodiId) {
                $q->where('prodi_id', $prodiId);
            })->get();
        } else {
            $pengajuans = PengajuanKegiatan::where('user_id', auth()->id())->get();
            $prokers = \App\Models\Proker::where('user_id', auth()->id())->get();
        }

        return view('dashboard.hmp', compact('stat', 'pengajuan_kegiatan', 'riwayat'));
    }
}
