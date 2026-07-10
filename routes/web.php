<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\SuratController;
use App\Http\Controllers\Admin\Fakultas\AdminSuratController;
use App\Http\Controllers\ProfileController;
use App\Models\Surat;
use App\Http\Controllers\Admin\Fakultas\AdminDashboardController;
use App\Http\Controllers\Hmp\ProkerController;
use App\Http\Controllers\Hmp\PengajuanKegiatanController;
use App\Http\Controllers\Hmp\DashboardController;
use App\Http\Controllers\Admin\Fakultas\TemplateDokumenController;
use App\Http\Controllers\Admin\Fakultas\MasaBaktiController;
use App\Http\Controllers\Admin\Fakultas\HmpController;
use App\Http\Controllers\Admin\Prodi\ProdiSuratController;
use App\Http\Controllers\Admin\Fakultas\AdminFakultasController;
use App\Http\Controllers\Admin\Fakultas\AdminFakultasAkunController;
use App\Http\Controllers\Admin\Fakultas\AdminFakultasPengumumanController;
use App\Http\Controllers\Admin\Fakultas\AdminFakultasProposalController;
use App\Http\Controllers\PublikDashboardController;
use App\Models\Pengumuman;
use App\Http\Controllers\Auth\PasswordResetLinkController;

/*
|--------------------------------------------------------------------------
| Halaman Publik
|--------------------------------------------------------------------------
*/
Route::get('/', [PublikDashboardController::class, 'publik'])->name('dashboard.publik');
Route::get('/pengumuman/{id}', [PublikDashboardController::class, 'detail'])->name('pengumuman.detail');
Route::get('/pengumuman', [PublikDashboardController::class, 'list'])->name('pengumuman.semua');
Route::get('/daftar-surat', [PublikDashboardController::class, 'daftarSurat'])->name('daftar.surat');

/*
|--------------------------------------------------------------------------
| Auth & Profile
|--------------------------------------------------------------------------
*/
require __DIR__ . '/auth.php';
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/force-logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/login');
    });
    // Reset password custom
    Route::get('/reset-password', [PasswordResetLinkController::class, 'showResetForm'])->name('password.reset.custom');
    Route::post('/reset-password', [PasswordResetLinkController::class, 'update'])->name('password.update.custom');
});

/*
|--------------------------------------------------------------------------
| Mahasiswa
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:mahasiswa'])->prefix('mahasiswa')->group(function () {
    Route::get('/dashboard', function () {
        $surats = Surat::where('user_id', auth()->id())->latest()->take(3)->get();
        $jenisSuratList = [
            'aktif_kuliah' => 'Surat Keterangan Aktif Kuliah',
            'observasi_penelitian' => 'Observasi Awal Penelitian',
            'observasi_magang' => 'Observasi Awal Magang',
            'permohonan_magang' => 'Permohonan Magang / Praktik Industri',
            'survey_penelitian' => 'Permohonan Survey Penelitian'
        ];
        $pengumuman = Pengumuman::where('status', 'tampil')->orderBy('created_at', 'desc')->take(5)->get();
        return view('dashboard.mahasiswa', compact('surats', 'jenisSuratList', 'pengumuman'));
    })->name('dashboard');
    Route::prefix('surat')->group(function () {
        Route::get('/', [SuratController::class, 'index'])->name('mahasiswa.surat.index');
        Route::get('/create', [SuratController::class, 'create'])->name('mahasiswa.surat.create');
        Route::post('/', [SuratController::class, 'store'])->name('mahasiswa.surat.store');
        Route::get('/{surat}/edit', [SuratController::class, 'edit'])->name('mahasiswa.surat.edit');
        Route::put('/{surat}', [SuratController::class, 'update'])->name('mahasiswa.surat.update');
        Route::delete('/{surat}', [SuratController::class, 'destroy'])->name('mahasiswa.surat.destroy');
        Route::get('/{surat}', [SuratController::class, 'show'])->name('mahasiswa.surat.show');
        Route::get('/{surat}/download', [SuratController::class, 'download'])->name('mahasiswa.surat.download');
        Route::get('/preview/{id}', [SuratController::class, 'preview'])->name('mahasiswa.surat.preview');
    });
});

/*
|--------------------------------------------------------------------------
| Admin Fakultas
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin_fakultas'])->prefix('admin/fakultas')->group(function () {
    Route::get('/', fn() => redirect()->route('admin.fakultas.dashboard'));
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.fakultas.dashboard');
    Route::get('/surat', [AdminSuratController::class, 'index'])->name('admin.fakultas.surat.index');
    Route::get('/surat/{id}/input-nomor', [AdminSuratController::class, 'inputNomor'])->name('admin.fakultas.surat.input_nomor');
    Route::get('/surat/{id}', [AdminSuratController::class, 'show'])->name('admin.fakultas.surat.show');
    Route::get('/surat/{id}/preview', [AdminSuratController::class, 'preview'])->name('admin.fakultas.surat.preview');
    Route::post('/surat/{id}/terbitkan', [AdminSuratController::class, 'terbitkan'])->name('admin.fakultas.surat.terbitkan');
    Route::get('/surat/{id}/download', [AdminSuratController::class, 'download'])->name('admin.fakultas.surat.download');
    Route::get('/proposal', [AdminFakultasProposalController::class, 'index'])->name('admin.fakultas.proposal.index');
    Route::get('/anggaran', [\App\Http\Controllers\Admin\Fakultas\AnggaranController::class, 'index'])->name('admin.fakultas.anggaran');
    Route::post('/anggaran/update', [\App\Http\Controllers\Admin\Fakultas\AnggaranController::class, 'update'])->name('admin.fakultas.anggaran.update');
    Route::get('/pengumuman', [AdminFakultasController::class, 'pengumuman'])->name('admin.fakultas.pengumuman');
    Route::get('/pengumuman/create', [AdminFakultasPengumumanController::class, 'create'])->name('admin.fakultas.pengumuman.create');
    Route::post('/pengumuman', [AdminFakultasPengumumanController::class, 'store'])->name('admin.fakultas.pengumuman.store');
    Route::get('/pengumuman/{id}/edit', [AdminFakultasPengumumanController::class, 'edit'])->name('admin.fakultas.pengumuman.edit');
    Route::post('/pengumuman/{id}/tampilkan', [AdminFakultasPengumumanController::class, 'tampilkan'])->name('admin.fakultas.pengumuman.tampilkan');
    Route::delete('/pengumuman/{id}', [AdminFakultasPengumumanController::class, 'destroy'])->name('admin.fakultas.pengumuman.hapus');
    Route::put('/pengumuman/{id}', [AdminFakultasPengumumanController::class, 'update'])->name('admin.fakultas.pengumuman.update');
    Route::post('/pengumuman/{id}/arsipkan', [AdminFakultasPengumumanController::class, 'arsipkan'])->name('admin.fakultas.pengumuman.arsipkan');
    Route::get('/akun', [AdminFakultasAkunController::class, 'index'])->name('admin.fakultas.akun.index');
    Route::post('/akun/update', [AdminFakultasAkunController::class, 'update'])->name('admin.fakultas.akun.update');
    Route::post('/akun/tambah', [AdminFakultasAkunController::class, 'store'])->name('admin.fakultas.akun.tambah');
    Route::post('/akun/{id}/reset', [AdminFakultasAkunController::class, 'resetPassword'])->name('admin.fakultas.akun.reset');
    Route::delete('/akun/{id}/hapus', [AdminFakultasAkunController::class, 'destroy'])->name('admin.fakultas.akun.hapus');
    Route::get('/masabakti', function () {
        return view('admin.fakultas.masabakti.index');
    })->name('admin.fakultas.masabakti.index');
    // Template Dokumen HMP
    Route::get('/template', [TemplateDokumenController::class, 'index'])->name('admin.fakultas.hmp.template');
    Route::post('/template', [TemplateDokumenController::class, 'store'])->name('admin.fakultas.hmp.template.store');
    Route::get('/template/{id}/download', [TemplateDokumenController::class, 'download'])->name('admin.fakultas.hmp.template.download');
    Route::post('/template/{id}/ganti', [TemplateDokumenController::class, 'ganti'])->name('admin.fakultas.hmp.template.ganti');
    // HMP Masa Bakti
    Route::prefix('hmp/masabakti')->group(function () {
        Route::get('/', [MasaBaktiController::class, 'index'])->name('admin.fakultas.hmp.masabakti');
        Route::post('/', [MasaBaktiController::class, 'store'])->name('admin.fakultas.hmp.masabakti.store');
        Route::put('/{id}', [MasaBaktiController::class, 'update'])->name('admin.fakultas.hmp.masabakti.update');
        Route::delete('/{id}', [MasaBaktiController::class, 'destroy'])->name('admin.fakultas.hmp.masabakti.destroy');
        Route::post('/{id}/set-aktif', [MasaBaktiController::class, 'setAktif'])->name('admin.fakultas.hmp.masabakti.setaktif');
        Route::post('/{id}/setnonaktif', [MasaBaktiController::class, 'setNonaktif'])->name('admin.fakultas.hmp.masabakti.setnonaktif');
    });
    // HMP Proposal & Pengajuan
    Route::get('/hmp', [HmpController::class, 'index'])->name('admin.fakultas.proposal.index');
    Route::get('/hmp/{id}', [HmpController::class, 'show'])->name('admin.fakultas.hmp.show');
    Route::post('/hmp/pengajuan/{id}/revisi', [HmpController::class, 'revisiPengajuan'])->name('admin.fakultas.hmp.revisiPengajuan');
    Route::post('/hmp/setujui/{id}', [HmpController::class, 'setujui'])->name('admin.fakultas.hmp.setujui');
    Route::post('/hmp/tolak/{id}', [HmpController::class, 'tolak'])->name('admin.fakultas.hmp.tolak');
    Route::post('/hmp/pengajuan/{id}/setujui', [HmpController::class, 'setujuiPengajuan'])->name('admin.fakultas.hmp.setujuiPengajuan');
    Route::post('/hmp/pengajuan/{id}/tolak', [HmpController::class, 'tolakPengajuan'])->name('admin.fakultas.hmp.tolakPengajuan');
});

/*
|--------------------------------------------------------------------------
| Admin Prodi
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin_prodi'])->prefix('admin/prodi')->group(function () {
    Route::get('/dashboard', function () {
        $user = auth()->user();
        $prodi = \App\Models\Prodi::find($user->prodi_id);
        $namaProdi = $prodi ? $prodi->nama_prodi : '-';
        $suratMasuk = Surat::whereHas('user', function ($q) use ($user) {
            $q->where('prodi_id', $user->prodi_id);
        })->where('status', 'diajukan')->orderByDesc('created_at')->get();
        return view('dashboard.admin_prodi', compact('namaProdi', 'suratMasuk'));
    })->name('adminprodi.dashboard');
    Route::get('/surat', [ProdiSuratController::class, 'index'])->name('adminprodi.surat.index');
    Route::get('/surat/{id}', [ProdiSuratController::class, 'show'])->name('adminprodi.surat.show');
    Route::post('/surat/{id}/validasi', [ProdiSuratController::class, 'validasi'])->name('adminprodi.surat.validasi');
    Route::post('/surat/{id}/tolak', [ProdiSuratController::class, 'tolak'])->name('adminprodi.surat.tolak');
    Route::get('/surat/preview/{id}', [ProdiSuratController::class, 'preview'])->name('adminprodi.surat.preview');
    Route::get('/surat/template-observasi-magang', function () {
        return view('admin.prodi.surat.template_observasi_magang');
    })->name('admin.prodi.surat.template_observasi_magang');
});

/*
|--------------------------------------------------------------------------
| HMP
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:hmp'])->prefix('hmp')->group(function () {
    Route::get('/dashboard', function () {
        $user = auth()->user();
        $prodi = \App\Models\Prodi::find($user->prodi_id);
        $namaProdi = $prodi ? $prodi->nama_prodi : '-';
        $pengajuans = \App\Models\PengajuanKegiatan::where('user_id', $user->id)->latest()->get();
        $prokers = \App\Models\Proker::where('user_id', $user->id)->get();
        return view('dashboard.hmp', compact('pengajuans', 'namaProdi', 'prokers'));
    })->name('dashboard.hmp');
    Route::get('/dashboard/hmp', [DashboardController::class, 'index'])->name('dashboard.hmp');
    Route::resource('proker', ProkerController::class)->names('hmp.proker');
    Route::get('pengajuan/{jenis}', [PengajuanKegiatanController::class, 'index'])->name('hmp.pengajuan.jenis');
    Route::get('pengajuan/{jenis}/create', [PengajuanKegiatanController::class, 'create'])->name('hmp.pengajuan.create');
    Route::post('pengajuan/{jenis}', [PengajuanKegiatanController::class, 'store'])->name('hmp.pengajuan.store');
    Route::get('/pengajuan', [PengajuanKegiatanController::class, 'index'])->name('hmp.pengajuan');
    Route::get('/proposal/create', [PengajuanKegiatanController::class, 'createProposal'])->name('hmp.proposal.create');
    Route::get('/laporan/create', [PengajuanKegiatanController::class, 'createLaporan'])->name('hmp.laporan.create');
    Route::get('/lpj/create', [PengajuanKegiatanController::class, 'createLpj'])->name('hmp.lpj.create');
    Route::get('/template', function () {
        return view('hmp.template.index');
    })->name('template.index');
    Route::get('/dokumen/upload', [PengajuanKegiatanController::class, 'showUploadForm'])->name('dokumen.upload');
    Route::post('/dokumen/upload', [PengajuanKegiatanController::class, 'upload'])->name('hmp.pengajuan.upload');
    Route::get('/template', [PengajuanKegiatanController::class, 'index'])->name('template.index');
    Route::get('/template/{id}/download', [TemplateDokumenController::class, 'download'])->name('template.download');
    Route::get('/pengajuan/{id}/file', [PengajuanKegiatanController::class, 'showFile'])->name('hmp.pengajuan.file');
    Route::get('/proposal/{id}', [PengajuanKegiatanController::class, 'show'])->name('hmp.proposal.show');
});

/*
|--------------------------------------------------------------------------
| Surat Preview (untuk semua role)
|--------------------------------------------------------------------------
*/
Route::get('/surat/preview/{id}', [SuratController::class, 'preview'])->name('surat.preview')->middleware('auth');