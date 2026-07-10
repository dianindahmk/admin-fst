<?php

namespace App\Http\Controllers\Admin\Fakultas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AnggaranHmp; // <- perbaiki import
use App\Models\Proker;
use App\Exports\AnggaranExport;
use Maatwebsite\Excel\Facades\Excel;

class AnggaranController extends Controller
{
    public function index(Request $request)
    {
        $masa_bakti = $request->get('masa_bakti', '2025 - 2026');
        $anggarans = AnggaranHmp::where('masa_bakti', $masa_bakti)->get();

        $listHmp = \App\Models\User::where('role', 'hmp')->pluck('name');

        $listMasaBakti = \App\Models\MasaBakti::selectRaw("CONCAT(tahun_mulai, ' - ', tahun_selesai) as label, id")
            ->pluck('label', 'id');

        $statistikHmp = [];
        foreach ($listHmp as $hmp) {
            $mandiri = Proker::whereHas('user', function($q) use ($hmp) {
                    $q->where('name', $hmp);
                })
                ->where('sumber_dana', 'mandiri')
                ->where('status', 'disetujui')
                ->sum('jumlah_mandiri');
            $lembaga = Proker::whereHas('user', function($q) use ($hmp) {
                    $q->where('name', $hmp);
                })
                ->where('sumber_dana', 'lembaga')
                ->where('status', 'disetujui')
                ->sum('jumlah_lembaga');
            $statistikHmp[$hmp] = [
                'mandiri' => $mandiri,
                'lembaga' => $lembaga,
                'total' => $mandiri + $lembaga,
            ];
        }

        $query = Proker::with('user')->where('status', 'disetujui');

        if ($request->masa_bakti) {
            $query->where('masa_bakti_id', $request->masa_bakti);
        }
        if ($request->jenis_dana) {
            $query->where('sumber_dana', $request->jenis_dana);
        }

        $prokers = $query->get();

        return view('admin.fakultas.anggaran.index', compact(
            'anggarans',
            'masa_bakti',
            'listHmp',
            'listMasaBakti',
            'prokers',
            'statistikHmp'
        ));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'hmp' => 'required|string',
            'masa_bakti' => 'required|string', // pastikan format label konsisten, mis. "2024 - 2025"
            'limit_dana' => 'required|integer|min:0',
        ]);

        AnggaranHmp::updateOrCreate(
            ['hmp' => $data['hmp'], 'masa_bakti' => $data['masa_bakti']],
            ['limit_dana' => $data['limit_dana']]
        );

        return redirect()->route('admin.fakultas.anggaran')->with('status', 'Limit dana tersimpan.');
    }

    public function export(Request $request)
    {
        $masa_bakti = $request->masa_bakti;
        $jenis_dana = $request->jenis_dana;

        return Excel::download(
            new AnggaranExport($masa_bakti, $jenis_dana),
            'anggaran-hmp.xlsx'
        );
    }

    public function someFunction(Request $request)
    {
        $limit = AnggaranHmp::where('hmp', $request->hmp)
            ->where('masa_bakti', $request->masa_bakti)
            ->value('limit_dana') ?? 0;

        $totalTerpakai = Proker::where('hmp', $request->hmp)
            ->where('masa_bakti', $request->masa_bakti)
            ->sum('jumlah');

        $sisa = $limit - $totalTerpakai;

        if ($request->jumlah > $sisa) {
            return back()->withErrors(['jumlah' => 'Nominal melebihi sisa limit dana (Rp ' . number_format($sisa,0,',','.') . ')']);
        }
    }

    public function approveProker(Request $request, $prokerId)
    {
        $proker = Proker::findOrFail($prokerId);

        $limit = AnggaranHmp::where('hmp', $proker->user->name)
            ->where('masa_bakti', $proker->masa_bakti)
            ->value('limit_dana') ?? 0;

        $totalTerpakai = Proker::where('user_id', $proker->user_id)
            ->where('masa_bakti', $proker->masa_bakti)
            ->where('status', 'disetujui') 
            ->sum('jumlah_lembaga');

        $sisa = $limit - $totalTerpakai;

        if ($proker->jumlah_lembaga > $sisa) {
            return back()->withErrors(['jumlah_lembaga' => 'Nominal melebihi sisa limit dana (Rp ' . number_format($sisa,0,',','.') . ')']);
        }

        $proker->status = 'disetujui';
        $proker->save();

        return back()->with('success', 'Proker berhasil disetujui!');
    }
}
