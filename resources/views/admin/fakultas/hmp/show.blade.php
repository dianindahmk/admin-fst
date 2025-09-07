<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Detail Pengajuan Kegiatan</title>
    <link href="https://fonts.googleapis.com/css?family=Montserrat:700,400" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin_fakultas.css') }}">
</head>

<body>
    <!-- NAVBAR -->
    <div class="navbar">
        <span class="brand">ADMIFAST</span>
        <nav class="navbar-nav">
            <a href="{{ route('admin.fakultas.dashboard') }}" class="navbar-link{{ request()->routeIs('admin.fakultas.dashboard') ? ' active' : '' }}">Dashboard</a>
            <a href="{{ route('admin.fakultas.surat.index') }}" class="navbar-link{{ request()->routeIs('admin.fakultas.surat.index') ? ' active' : '' }}">Surat</a>
            <!-- Dropdown HMP -->
            <div class="navbar-dropdown">
                <button class="navbar-link dropdown-toggle{{ request()->is('admin/fakultas/hmp*') ? ' active' : '' }}" type="button">
                    HMP <span class="navbar-caret">&#9660;</span>
                </button>
                <div class="dropdown-menu">
                    <a href="{{ route('admin.fakultas.proposal.index') }}">Pengajuan Kegiatan</a>
                    <a href="{{ route('admin.fakultas.hmp.masabakti') }}">Masa Bakti HMP</a>
                    <a href="{{ route('admin.fakultas.hmp.template') }}">Template Dokumen</a>
                </div>
            </div>
            <a href="{{ route('admin.fakultas.anggaran') }}" class="navbar-link{{ request()->routeIs('admin.fakultas.anggaran') ? ' active' : '' }}">Anggaran</a>
            <a href="{{ route('admin.fakultas.pengumuman') }}" class="navbar-link{{ request()->routeIs('admin.fakultas.pengumuman') ? ' active' : '' }}">Pengumuman</a>
            <a href="{{ route('admin.fakultas.akun.index') }}" class="navbar-link{{ request()->routeIs('admin.fakultas.akun.index') ? ' active' : '' }}">Akun</a>
            <div class="navbar-profile-wrapper">
                <button class="navbar-profile" id="userDropdownBtn" type="button" title="Profil">
                    {{ explode(' ', Auth::user()->name)[0] }}
                    <span class="navbar-caret">&#9660;</span>
                </button>
                <div id="userDropdownMenu" class="dropdown">
                    <a href="{{ route('profile.edit') }}">Profil</a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit">Logout</button>
                    </form>
                </div>
            </div>
        </nav>
    </div>
    <!-- HEADER ROW -->
    <div class="header-row">
        <div class="header-logo">Detail Pengajuan Kegiatan</div>
        <div class="header-title"></div>
        <div class="header-date" id="date"></div>
    </div>

    <div class="main-content">
        <div class="detail-box">
            <div class="detail-title">Detail Pengajuan Kegiatan</div>
            <table class="detail-table">
                <tr>
                    <td class="detail-label">Nama Proker</td>
                    <td>:</td>
                    <td>{{ $proker->nama_proker ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="detail-label">HMP</td>
                    <td>:</td>
                    <td>{{ $proker->user->name ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="detail-label">Deskripsi</td>
                    <td>:</td>
                    <td>{{ $proker->deskripsi ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="detail-label">Target Capaian</td>
                    <td>:</td>
                    <td>{{ $proker->target_capaian ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="detail-label">Waktu</td>
                    <td>:</td>
                    <td>
                        @if(isset($proker->tanggal_mulai) && isset($proker->tanggal_selesai))
                            {{ \Carbon\Carbon::parse($proker->tanggal_mulai)->translatedFormat('d M Y') }}
                            @if($proker->tanggal_mulai != $proker->tanggal_selesai)
                                - {{ \Carbon\Carbon::parse($proker->tanggal_selesai)->translatedFormat('d M Y') }}
                            @endif
                        @else
                            -
                        @endif
                    </td>
                </tr>
                <tr>
                    <td class="detail-label">Jenis Dana</td>
                    <td>:</td>
                    <td>
                        {{ ucfirst($proker->sumber_dana ?? '-') }}
                    </td>
                </tr>
                <tr>
                    <td class="detail-label">Jumlah Dana</td>
                    <td>:</td>
                    <td>
                        @if(($proker->sumber_dana ?? '') === 'mandiri')
                            Rp {{ number_format($proker->jumlah_mandiri ?? 0, 0, ',', '.') }}
                        @elseif(($proker->sumber_dana ?? '') === 'lembaga')
                            Rp {{ number_format($proker->jumlah_lembaga ?? 0, 0, ',', '.') }}
                        @else
                            Rp 0
                        @endif
                    </td>
                </tr>
            </table>
            <div class="aksi-btn-group">
                @if($proker->status === 'diajukan')
                    <form action="{{ route('admin.fakultas.hmp.setujui', $proker->id) }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn-aksi btn-setujui">Setujui</button>
                    </form>
                    <button type="button" class="btn-aksi btn-tolak"
                        onclick="document.getElementById('catatan-form').style.display='block'">
                        Tolak & Kirim Catatan Revisi
                    </button>
                    <form id="catatan-form" action="{{ route('admin.fakultas.hmp.tolak', $proker->id) }}" method="POST"
                        style="display:none; margin-top:12px;">
                        @csrf
                        <label>Tambahkan Catatan (jika ditolak):</label>
                        <textarea name="catatan" style="width:100%;min-height:60px;">{{ old('catatan') }}</textarea>
                        <button type="submit" class="btn-aksi btn-tolak" style="background:#C62828;color:#fff;margin-top:8px;">
                            Kirim Catatan Revisi
                        </button>
                    </form>
                @else
                    <div style="text-align:center; width:100%;">
                        <span class="btn-aksi" style="background:#bbb;cursor:not-allowed;">
                            Pengajuan sudah {{ $proker->status === 'disetujui' ? 'disetujui' : 'ditolak' }}
                        </span>
                        <br>
                        <a href="{{ route('admin.fakultas.proposal.index') }}" class="btn-aksi" style="margin-top:18px;background:#1976d2;display:inline-block;">
                            ← Kembali
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        // Tanggal hari ini
        const date = new Date();
        const options = { weekday: 'long', day: '2-digit', month: 'long', year: 'numeric' };
        document.getElementById('date').textContent = date.toLocaleDateString('id-ID', options);

        // Dropdown user (profil)
        document.addEventListener('DOMContentLoaded', function () {
            const userDropdownBtn = document.getElementById('userDropdownBtn');
            const userDropdownMenu = document.getElementById('userDropdownMenu');

            userDropdownBtn.addEventListener('click', function () {
                userDropdownMenu.classList.toggle('show');
            });

            window.addEventListener('click', function (event) {
                if (!userDropdownBtn.contains(event.target) && !userDropdownMenu.contains(event.target)) {
                    userDropdownMenu.classList.remove('show');
                }
            });
        });
    </script>
</body>
</html>