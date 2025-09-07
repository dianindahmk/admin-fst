<?php

namespace App\Http\Controllers;

use App\Models\Surat;
use App\Models\Pengumuman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class SuratController extends Controller
{
    private $jenisSuratList = [
        'aktif_kuliah' => 'Surat Keterangan Aktif Kuliah',
        'observasi_penelitian' => 'Observasi Awal Penelitian',
        'observasi_magang' => 'Observasi Awal Magang',
        'permohonan_magang' => 'Permohonan Magang / Praktik Industri',
        'survey_penelitian' => 'Permohonan Survey Penelitian'
    ];

    public function index()
    {
        $user = Auth::user();
        $role = $user->role;

        if ($role == 'mahasiswa') {
            $surats = Surat::where('user_id', $user->id)->latest()->get();
        } elseif ($role == 'admin_prodi') {
            $prodiId = $user->prodi_id;
            $surats = Surat::whereHas('user', function($q) use ($prodiId) {
                    $q->where('prodi_id', $prodiId);
                })
                ->where('status', '!=', 'draf')
                ->latest()->get();
        } elseif ($role == 'admin_fakultas') {
            $surats = Surat::where('status_prodi', 'valid')->latest()->get();
        }

        $jenisSuratList = $this->jenisSuratList;
        return view('surat.index', compact('surats', 'jenisSuratList'));
    }

    public function create()
    {
        $jenisSuratList = $this->jenisSuratList;
        $user = auth()->user();
        return view('surat.create', compact('jenisSuratList', 'user'));
    }

    public function edit($id)
    {
        $surat = Surat::findOrFail($id);
        $jenisSuratList = $this->jenisSuratList;
        return view('surat.edit', compact('surat', 'jenisSuratList'));
    }

    public function show(Surat $surat)
    {
        $view = match ($surat->jenis_surat) {
            'observasi_magang' => 'surat.template_observasi',
            default => abort(404, 'Template surat tidak ditemukan.'),
        };

        $jenisSuratList = $this->jenisSuratList;
        $mahasiswa = $surat->user;
        $announcements = [
            ['title' => 'LIBUR FAKULTAS 17 AGUSTUS', 'date' => '12/07/2025'],
            ['title' => 'BATAS PENGAJUAN SURAT MAGANG GELOMBANG 2', 'date' => '10/07/2025'],
            ['title' => 'PANDUAN PENGGUNAAN SISTEM', 'date' => '01/07/2025'],
        ];

        return view($view, compact('surat', 'jenisSuratList', 'announcements', 'mahasiswa'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis_surat' => 'required',
            'data_pengajuan' => 'required|array',
            'foto' => 'nullable|image|max:2048',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('fotos', 'public');
        }

        Surat::create([
            'user_id' => Auth::id(),
            'jenis_surat' => $request->jenis_surat,
            'data_pengajuan' => json_encode($request->data_pengajuan),
            'foto' => $fotoPath,
            'status' => $request->submit_type === 'draft' ? 'draf' : 'diajukan',
            'tanggal_ajuan' => now(),
        ]);

        $role = Auth::user()->role;
        if ($role == 'mahasiswa') {
            $route = 'mahasiswa.surat.index';
        } elseif ($role == 'admin_prodi') {
            $route = 'adminprodi.surat.index';
        } elseif ($role == 'admin_fakultas') {
            $route = 'adminfakultas.surat.index';
        } else {
            $route = '/';
        }
        return redirect()->route($route)->with('success', 'Surat berhasil disimpan.');
    }

    public function update(Request $request, $id)
    {
        $surat = Surat::findOrFail($id);

        $request->validate([
            'jenis_surat' => 'required',
            'data_pengajuan' => 'required|array',
            'foto' => 'nullable|image|max:2048',
        ]);

        $fotoPath = $surat->foto;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('fotos', 'public');
        }

        $surat->update([
            'jenis_surat' => $request->jenis_surat,
            'data_pengajuan' => json_encode($request->data_pengajuan),
            'foto' => $fotoPath,
            'status' => $request->submit_type === 'draft' ? 'draf' : 'diajukan',
        ]);

        $role = Auth::user()->role;
        if ($role == 'mahasiswa') {
            $route = 'mahasiswa.surat.index';
        } elseif ($role == 'admin_prodi') {
            $route = 'adminprodi.surat.index';
        } elseif ($role == 'admin_fakultas') {
            $route = 'adminfakultas.surat.index';
        } else {
            $route = '/';
        }
        return redirect()->route($route)->with('success', 'Surat berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $surat = Surat::findOrFail($id);

        if (auth()->id() !== $surat->user_id) {
            abort(403, 'Akses ditolak.');
        }

        $surat->delete();

        $role = Auth::user()->role;
        if ($role == 'mahasiswa') {
            $route = 'mahasiswa.surat.index';
        } elseif ($role == 'admin_prodi') {
            $route = 'adminprodi.surat.index';
        } elseif ($role == 'admin_fakultas') {
            $route = 'adminfakultas.surat.index';
        } else {
            $route = '/';
        }
        return redirect()->route($route)->with('success', 'Surat berhasil dihapus.');
    }
    public function download($id)
    {
        $surat = Surat::findOrFail($id);
        $mahasiswa = $surat->user;

        $pdf = Pdf::loadView('surat.template_observasi', compact('surat', 'mahasiswa'));

        return $pdf->stream('SuratObservasi-' . $mahasiswa->npm . '.pdf');
    }

    public function preview($id)
    {
        $user = Auth::user();
        $role = $user->role;
        $surat = Surat::findOrFail($id);

        if ($role == 'mahasiswa') {
            if ($surat->user_id != $user->id) {
                abort(403, 'Akses ditolak.');
            }
        } elseif ($role == 'admin_prodi') {
            if ($surat->user->prodi_id != $user->prodi_id || $surat->status == 'draf') {
                abort(403, 'Akses ditolak.');
            }
        } elseif ($role == 'admin_fakultas') {
            if ($surat->status_prodi != 'valid') {
                abort(403, 'Akses ditolak.');
            }
        } else {
            abort(403, 'Akses ditolak.');
        }

        $jenis = request('jenis');
        $dataPengajuan = json_decode($surat->data_pengajuan, true);

        return view('surat.preview.' . $jenis, [
            'surat' => $surat,
            'dataPengajuan' => $dataPengajuan,
            'role' => $role,
        ]);
    }
}