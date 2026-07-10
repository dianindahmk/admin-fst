<?php

namespace App\Http\Controllers\Hmp;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Proker;
use App\Models\MasaBakti;
use App\Models\AnggaranHmp; // <- perbaiki import

class ProkerController extends Controller
{
    public function index()
    {
        $prokers = Proker::where('user_id', auth()->id())->get();
        return view('hmp.proker.index', compact('prokers'));
    }

    public function create()
    {
        $user = auth()->user();

        $masaBaktiAktif = MasaBakti::where('hmp_id', $user->id)->where('status', 'aktif')->first();
        $masaBaktiId = $masaBaktiAktif ? $masaBaktiAktif->id : null;

        // gunakan kolom string 'hmp' dan 'masa_bakti' di anggaran_hmps
        $masaBaktiLabel = $masaBaktiAktif ? ($masaBaktiAktif->tahun_mulai . ' - ' . $masaBaktiAktif->tahun_selesai) : null;
        $limitLembaga = AnggaranHmp::where('hmp', $user->name)
            ->where('masa_bakti', $masaBaktiLabel)
            ->value('limit_dana') ?? 0;

        $totalTerpakai = Proker::where('user_id', $user->id)
            ->where('masa_bakti_id', $masaBaktiId)
            ->where('status', 'disetujui')
            ->sum('jumlah_lembaga');

        $sisaLimitLembaga = max(0, $limitLembaga - $totalTerpakai);

        return view('hmp.proker.create', compact('limitLembaga', 'sisaLimitLembaga'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_proker'      => 'required|string',
            'deskripsi'        => 'required|string',
            'target_capaian'   => 'required|string',
            'tanggal_mulai'    => 'required|date',
            'tanggal_selesai'  => 'required|date|after_or_equal:tanggal_mulai',
            'sumber_dana'      => 'required|in:mandiri,lembaga',
            'jumlah_mandiri'   => 'nullable|integer|min:0',
            'jumlah_lembaga'   => 'nullable|integer|min:0',
            'aksi'             => 'required|in:diajukan,draf',
        ]);

        // tentukan nilai jumlah berdasarkan sumber_dana
        if ($data['sumber_dana'] === 'mandiri') {
            $data['jumlah_lembaga'] = 0;
            $data['jumlah_mandiri'] = $data['jumlah_mandiri'] ?? 0;
        } else {
            $data['jumlah_mandiri'] = 0;
            $data['jumlah_lembaga'] = $data['jumlah_lembaga'] ?? 0;
        }

        // masa bakti aktif (opsional, jika tabel ada)
        $masaAktif = MasaBakti::where('status', 'aktif')->where('hmp_id', auth()->id())->first();
        $masaBaktiId = $masaAktif?->id;

        $proker = new Proker();
        $proker->user_id         = auth()->id();
        $proker->masa_bakti_id   = $masaBaktiId;              // sesuaikan jika kolom tidak ada
        $proker->nama_proker     = $data['nama_proker'];
        $proker->deskripsi       = $data['deskripsi'];
        $proker->target_capaian  = $data['target_capaian'];
        $proker->tanggal_mulai   = $data['tanggal_mulai'];
        $proker->tanggal_selesai = $data['tanggal_selesai'];
        $proker->sumber_dana     = $data['sumber_dana'];
        $proker->jumlah_mandiri  = $data['jumlah_mandiri'];
        $proker->jumlah_lembaga  = $data['jumlah_lembaga'];
        $proker->status          = $data['aksi'] === 'diajukan' ? 'diajukan' : 'draf';
        $proker->save();

        return redirect()->route('hmp.proker.index')->with('status', 'Proker tersimpan.');
    }

    public function show($id)
    {
        $proker = Proker::with('masaBakti')->findOrFail($id);

        $pengajuanKegiatan = PengajuanKegiatan::where('proker_id', $proker->id)->get();

        $jenisList = ['proposal', 'laporan', 'lpj'];
        $kegiatans = [];

        foreach ($jenisList as $jenis) {
            $dok = $pengajuanKegiatan->where('jenis_pengajuan', $jenis)->sortByDesc('created_at')->first();
            $status = $dok ? $dok->status : 'draf';
            $url = $dok && $dok->file ? asset('storage/'.$dok->file) : null;

            $kegiatans[] = [
                'jenis' => ucfirst($jenis),
                'status' => ucfirst($status),
                'aksi' => $dok ? ($dok->status === 'draf' ? 'ajukan' : 'dokumen') : 'ajukan',
                'url' => $url,
            ];
        }

        return view('hmp.proker.show', compact('proker', 'kegiatans'));
    }

    public function edit($id)
    {
        $proker = Proker::findOrFail($id);

        $masaBaktiLabel = $proker->masaBakti ? ($proker->masaBakti->tahun_mulai . ' - ' . $proker->masaBakti->tahun_selesai) : null;
        $limitLembaga = \App\Models\AnggaranHmp::where('hmp', $proker->user->name)
            ->where('masa_bakti', $masaBaktiLabel)
            ->value('limit_dana') ?? 0;

        $totalTerpakai = Proker::where('user_id', $proker->user_id)
            ->where('masa_bakti_id', $proker->masa_bakti_id)
            ->where('status', 'disetujui')
            ->where('id', '!=', $proker->id)
            ->sum('jumlah_lembaga');

        $sisaLimitLembaga = max(0, $limitLembaga - $totalTerpakai);

        return view('hmp.proker.edit', compact('proker', 'limitLembaga', 'sisaLimitLembaga'));
    }

    public function update(Request $request, $id)
    {
        $proker = Proker::findOrFail($id);

        $masaBaktiLabel = $proker->masaBakti ? ($proker->masaBakti->tahun_mulai . ' - ' . $proker->masaBakti->tahun_selesai) : null;
        $limitLembaga = \App\Models\AnggaranHmp::where('hmp', $proker->user->name)
            ->where('masa_bakti', $masaBaktiLabel)
            ->value('limit_dana') ?? 0;

        $totalTerpakai = Proker::where('user_id', $proker->user_id)
            ->where('masa_bakti_id', $proker->masa_bakti_id)
            ->where('status', 'disetujui')
            ->where('id', '!=', $proker->id)
            ->sum('jumlah_lembaga');

        $sisa = $limitLembaga - $totalTerpakai;

        $request->validate([
            'nama_proker' => 'required',
            'deskripsi' => 'required',
            'target_capaian' => 'required',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date',
            'sumber_dana' => 'required',
            'jumlah_lembaga' => 'nullable|numeric|min:0',
        ]);

        if (($request->jumlah_lembaga ?? 0) > $sisa) {
            return back()->withInput()->withErrors([
                'jumlah_lembaga' => 'Nominal melebihi sisa limit dana lembaga (Rp ' . number_format($sisa,0,',','.') . ')'
            ]);
        }

        $jumlah_mandiri = $request->sumber_dana === 'mandiri' ? $request->jumlah_mandiri : 0;
        $jumlah_lembaga = $request->sumber_dana === 'lembaga' ? $request->jumlah_lembaga : 0;

        $proker->update([
            'nama_proker' => $request->nama_proker,
            'deskripsi' => $request->deskripsi,
            'target_capaian' => $request->target_capaian,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'sumber_dana' => $request->sumber_dana,
            'jumlah_mandiri' => $jumlah_mandiri ?? 0,
            'jumlah_lembaga' => $jumlah_lembaga ?? 0,
            'status' => 'diajukan',
            'catatan' => null,
        ]);

        return redirect()->route('hmp.proker.show', $proker->id)->with('success', 'Proker berhasil diupdate!');
    }

    public function destroy($id)
    {
        $proker = Proker::findOrFail($id);

        if ($proker->user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        $proker->delete();

        return redirect()->route('hmp.proker.index')->with('success', 'Proker berhasil dihapus.');
    }
}