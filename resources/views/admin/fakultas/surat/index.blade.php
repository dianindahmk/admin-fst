<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Manajemen Surat</title>
    <link href="https://fonts.googleapis.com/css?family=Montserrat:700,400" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin_fakultas.css') }}">
</head>

<body>
    <!-- NAVBAR -->
    <div class="navbar">
        <span class="brand">ADMIFAST</span>
        <nav class="navbar-nav">
            <a href="{{ route('admin.fakultas.dashboard') }}"
                class="navbar-link{{ request()->routeIs('admin.fakultas.dashboard') ? ' active' : '' }}">Dashboard</a>
            <a href="{{ route('admin.fakultas.surat.index') }}"
                class="navbar-link{{ request()->routeIs('admin.fakultas.surat.index') ? ' active' : '' }}">Surat</a>

            <!-- Dropdown HMP -->
            <div class="navbar-dropdown">
                <button class="navbar-link dropdown-toggle{{ request()->is('admin/fakultas/hmp*') ? ' active' : '' }}"
                    type="button">
                    HMP <span class="navbar-caret">&#9660;</span>
                </button>
                <div class="dropdown-menu">
                    <a href="{{ route('admin.fakultas.proposal.index') }}">Pengajuan Kegiatan</a>
                    <a href="{{ route('admin.fakultas.hmp.masabakti') }}">Masa Bakti HMP</a>
                    <a href="{{ route('admin.fakultas.hmp.template') }}">Template Dokumen</a>
                </div>
            </div>
            <a href="{{ route('admin.fakultas.anggaran') }}"
                class="navbar-link{{ request()->routeIs('admin.fakultas.anggaran') ? ' active' : '' }}">Anggaran</a>
            <a href="{{ route('admin.fakultas.pengumuman') }}"
                class="navbar-link{{ request()->routeIs('admin.fakultas.pengumuman') ? ' active' : '' }}">Pengumuman</a>
            <a href="{{ route('admin.fakultas.akun.index') }}"
                class="navbar-link{{ request()->routeIs('admin.fakultas.akun.index') ? ' active' : '' }}">Akun</a>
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
        <div class="header-logo">Manajemen Surat</div>
        <div class="header-title"></div>
        <div class="header-date" id="date"></div>
    </div>
    <!-- MAIN CONTENT -->
    <div class="main-content">
        <div class="status-section">
            <h4>Daftar Surat Siap Nomor & Cetak:</h4>
            <table class="status-table">
                <tr>
                    <th>Tgl Ajuan</th>
                    <th>Mahasiswa</th>
                    <th>Prodi</th>
                    <th>Jenis Surat</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
                @forelse($suratSiapNomor as $s)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($s->created_at)->translatedFormat('d M Y') }}</td>
                        <td>{{ $s->user->name ?? '-' }}</td>
                        <td>{{ $s->user->prodi->nama_prodi ?? '-' }}</td>
                        <td>{{ ucwords(str_replace('_', ' ', $s->jenis_surat)) }}</td>
                        <td><span class="badge badge-menunggu">Divalidasi</span></td>
                        <td>
                            <a href="{{ route('admin.fakultas.surat.input_nomor', $s->id) }}" class="btn-aksi">Input
                                Nomor</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center;color:#888;">Tidak ada surat.</td>
                    </tr>
                @endforelse
            </table>
        </div>
        <div class="status-section" style="margin-top:32px;">
            <h4>Daftar Surat Sudah Terbit:</h4>
            <table class="status-table">
                <tr>
                    <th>Tgl Ajuan</th>
                    <th>Mahasiswa</th>
                    <th>Prodi</th>
                    <th>Jenis Surat</th>
                    <th>Nomor Surat</th>
                    <th>Aksi</th>
                </tr>
                @forelse($suratTerbit as $s)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($s->created_at)->translatedFormat('d M Y') }}</td>
                        <td>{{ $s->user->name ?? '-' }}</td>
                        <td>{{ $s->user->prodi->nama_prodi ?? '-' }}</td>
                        <td>{{ ucwords(str_replace('_', ' ', $s->jenis_surat)) }}</td>
                        <td>{{ $s->nomor_surat ?? '-' }}</td>
                        <td class="td-aksi">
                            <a href="{{ route('admin.fakultas.surat.preview', $s->id) }}" class="btn-aksi" target="_blank">Preview</a>
                            <a href="{{ route('admin.fakultas.surat.download', $s->id) }}" class="btn-aksi" target="_blank">Download PDF</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center;color:#888;">Tidak ada surat.</td>
                    </tr>
                @endforelse
            </table>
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
            userDropdownBtn.onclick = function (e) {
                e.stopPropagation();
                userDropdownMenu.style.display = userDropdownMenu.style.display === 'block' ? 'none' : 'block';
            };
            document.body.onclick = function () {
                userDropdownMenu.style.display = 'none';
            };
        });
    </script>
</body>

</html>