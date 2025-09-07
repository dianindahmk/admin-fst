<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Pengumuman</title>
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
        <div class="header-logo">Pengumuman – Fakultas</div>
        <div class="header-title"></div>
        <div class="header-date" id="date"></div>
    </div>
    <!-- MAIN CONTENT -->
    <div class="main-content">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;">
            <h4 style="margin:0;">📂 Daftar Pengumuman</h4>
            <a href="{{ route('admin.fakultas.pengumuman.create') }}" class="btn-aksi" style="background:#388e3c;">➕
                Tambah Pengumuman Baru</a>
        </div>
        <table class="status-table">
            <tr>
                <th>Tanggal</th>
                <th>Judul</th>
                <th>Dibuat oleh</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
            @forelse($pengumuman as $item)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($item->created_at)->format('d M Y') }}</td>
                    <td>{{ $item->judul }}</td>
                    <td>{{ $item->dibuat_oleh }}</td>
                    <td>
                        @if($item->status == 'tampil')
                            <span class="badge" style="background:#E8F5E9;color:#388E3C;">Ditampilkan</span>
                        @else
                            <span class="badge" style="background:#f5f5f5;color:#888;">Diarsipkan</span>
                        @endif
                    </td>
                    <td>
                        <div class="aksi-btn-group">
                            <a href="{{ route('admin.fakultas.pengumuman.edit', $item->id) }}" class="btn-aksi"
                                style="background:#e3f2fd;color:#1976d2;">Edit</a>
                            @if($item->status == 'tampil')
                                <form action="{{ route('admin.fakultas.pengumuman.arsipkan', $item->id) }}" method="POST"
                                    style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn-aksi"
                                        style="background:#ffe082;color:#795548;">Arsipkan</button>
                                </form>
                            @else
                                <form action="{{ route('admin.fakultas.pengumuman.tampilkan', $item->id) }}" method="POST"
                                    style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn-aksi"
                                        style="background:#E8F5E9;color:#388E3C;">Tampilkan</button>
                                </form>
                            @endif
                            <form action="{{ route('admin.fakultas.pengumuman.hapus', $item->id) }}" method="POST"
                                style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-aksi"
                                    style="background:#ffcdd2;color:#c62828;">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center;padding:10px;">Tidak ada pengumuman ditemukan.</td>
                </tr>
            @endforelse
        </table>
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

            // Dropdown HMP
            const hmpDropdown = document.querySelector('.navbar-dropdown');
            const hmpBtn = hmpDropdown.querySelector('.dropdown-toggle');
            hmpBtn.onclick = function (e) {
                e.stopPropagation();
                hmpDropdown.classList.toggle('show');
            };
            document.body.onclick = function () {
                hmpDropdown.classList.remove('show');
                userDropdownMenu.style.display = 'none';
            };
        });
    </script>
</body>

</html>