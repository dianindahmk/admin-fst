<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin Fakultas</title>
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
        <div class="header-logo">Dashboard</div>
        <div class="header-title"></div>
        <div class="header-date" id="date"></div>
    </div>
    <!-- MAIN CONTENT -->
    <div class="main-content">
        <div class="welcome">
            <h2>Selamat datang, Admin Fakultas Sains dan Teknologi!</h2>
        </div>
        <!-- Statistik Cepat -->
        <div class="quick-stats">
            <div class="stat-card">
                <div class="stat-icon">📄</div>
                <div class="stat-label">Surat Masuk</div>
                <div class="stat-value">{{ $statSuratMasuk }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">📬</div>
                <div class="stat-label">Surat Tercetak</div>
                <div class="stat-value">{{ $statSuratCetak }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">🗂️</div>
                <div class="stat-label">Pengajuan HMP</div>
                <div class="stat-value">{{ $statProposal }}</div>
            </div>
        </div>

        <!-- Pengajuan Surat -->
        <div class="status-section">
            <h4>Pengajuan Surat:</h4>
            <table class="status-table">
                <tr>
                    <th>Tanggal</th>
                    <th>Nama</th>
                    <th>Jenis</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
                @foreach($pengajuanSuratTerbaru as $surat)
                    @if($surat['status'] === 'divalidasi_prodi')
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($surat['tanggal'])->translatedFormat('d F Y') }}</td>
                        <td>{{ $surat['nama'] }}</td>
                        <td>{{ ucwords(str_replace('_', ' ', $surat['jenis'])) }}</td>
                        <td>
                            <span class="badge" style="background:#e3f2fd;color:#1976d2;">Diajukan</span>
                        </td>
                        <td>
                            <a href="{{ route('admin.fakultas.surat.input_nomor', $surat['id']) }}" class="btn-aksi">Lihat Detail</a>
                        </td>
                    </tr>
                    @endif
                @endforeach
            </table>
        </div>

        <!-- Pengajuan HMP (Proker & Kegiatan) -->
        @if(isset($pengajuanHmp) && $pengajuanHmp->count())
            <div class="status-section">
                <h4>Pengajuan HMP:</h4>
                <table class="status-table">
                    <tr>
                        <th>Tanggal</th>
                        <th>Nama</th>
                        <th>Jenis</th>
                        <th>Judul/Proker</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                    @foreach($pengajuanHmp as $item)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($item['tanggal'])->translatedFormat('d F Y') }}</td>
                        <td>{{ $item['nama'] }}</td>
                        <td>{{ ucwords($item['jenis']) }}</td>
                        <td>{{ $item['judul'] }}</td>
                        <td>
                            <span class="badge" style="background:#e3f2fd;color:#1976d2;">Diajukan</span>
                        </td>
                        <td>
                            @if($item['tipe'] == 'proker')
                                <a href="{{ $item['aksi'] }}" class="btn-aksi">Lihat</a>
                            @else
                                <a href="{{ $item['aksi'] }}" class="btn-aksi" target="_blank">Lihat File</a>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </table>
            </div>
        @endif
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

    <style>
    .navbar-dropdown {
        position: relative;
        display: inline-block;
    }
    .dropdown-toggle {
        background: none;
        border: none;
        cursor: pointer;
        font: inherit;
        color: inherit;
        padding: 0 18px;
    }
    .dropdown-menu {
        display: none;
        position: absolute;
        background: #fff;
        min-width: 210px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        z-index: 10;
        border-radius: 7px;
        margin-top: 4px;
    }
    .navbar-dropdown:hover .dropdown-menu,
    .navbar-dropdown:focus-within .dropdown-menu {
        display: block;
    }
    .dropdown-menu a {
        display: block;
        padding: 12px 18px;
        color: #c62828;
        text-decoration: none;
        font-weight: 500;
    }
    .dropdown-menu a:hover {
        background: #f5f5f5;
    }
    </style>
</body>

</html>