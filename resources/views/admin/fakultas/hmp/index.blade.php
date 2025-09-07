<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>PENGAJUAN KEGIATAN HMP</title>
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
        <div class="header-logo">Pengajuan Kegiatan HMP</div>
        <div class="header-title"></div>
        <div class="header-date" id="date"></div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        <!-- Filter -->
        <div style="margin-bottom:24px;">
            <span style="font-weight:700;font-size:1.1em;color:#C62828;display:block;margin-bottom:10px;">Cari
                Pengajuan:</span>
            <input type="text" id="searchInput" placeholder="Cari nama proker, masa bakti, HMP, prodi, dll..."
                style="padding:8px 16px;border:1.5px solid #c62828;border-radius:6px;font-family:Montserrat;width:320px;">
        </div>

        <!-- DAFTAR PENGAJUAN -->
        <div class="status-section">
            <div style="font-weight:700;font-size:1.1em;color:#C62828;margin-bottom:10px;">Daftar Pengajuan:</div>
            <table class="status-table">
                <tr>
                    <th>Jenis</th>
                    <th>Nama Proker / File</th>
                    <th>HMP</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
                {{-- Baris Proker --}}
                @foreach($prokers as $proker)
                    <tr>
                        <td>Proker</td>
                        <td>{{ $proker->nama_proker }}</td>
                        <td>{{ $proker->user->name ?? '-' }}</td>
                        <td>
                            @if($proker->status == 'menunggu' || $proker->status == 'pending')
                                <span class="badge badge-menunggu">Pending</span>
                            @elseif($proker->status == 'disetujui')
                                <span class="badge" style="background:#E8F5E9;color:#388E3C;">Disetujui</span>
                            @elseif($proker->status == 'ditolak')
                                <span class="badge" style="background:#FFEAEA;color:#C62828;">Ditolak</span>
                            @elseif($proker->status == 'revisi')
                                <span class="badge" style="background:#fffbe7;color:#f9a825;">Revisi</span>
                            @else
                                <span class="badge">{{ ucfirst($proker->status) }}</span>
                            @endif
                        </td>
                        <td>
                            {{-- Tombol aksi untuk proker --}}
                            <a href="{{ route('admin.fakultas.hmp.show', $proker->id) }}" class="btn-aksi">Detail</a>
                            @if($proker->status == 'menunggu' || $proker->status == 'pending')
                                <a href="#" class="btn-aksi" style="background:#388e3c;">✔ Setujui</a>
                                <a href="#" class="btn-aksi" style="background:#c62828;">✖ Tolak</a>
                            @endif
                        </td>
                    </tr>
                @endforeach

                {{-- Baris Pengajuan Dokumen --}}
                @foreach($pengajuans as $pengajuan)
                    <tr>
                        <td>{{ ucfirst($pengajuan->jenis) }}</td>
                        <td>
                            <a href="{{ asset('storage/' . $pengajuan->file) }}" target="_blank">
                                {{ basename($pengajuan->file) }}
                            </a>
                        </td>
                        <td>{{ $pengajuan->hmp->name ?? '-' }}</td>
                        <td>
                            @if($pengajuan->status == 'diajukan')
                                <span class="badge" style="background:#e3f2fd;color:#1976d2;">Diajukan</span>
                            @elseif($pengajuan->status == 'disetujui')
                                <span class="badge" style="background:#E8F5E9;color:#388E3C;">Disetujui</span>
                            @elseif($pengajuan->status == 'ditolak')
                                <span class="badge" style="background:#FFEAEA;color:#C62828;">Ditolak</span>
                            @elseif($pengajuan->status == 'draf')
                                <span class="badge" style="background:#f5f5f5;color:#888;">Draf</span>
                            @else
                                <span class="badge">{{ ucfirst($pengajuan->status) }}</span>
                            @endif
                        </td>
                        <td>
                            @if($pengajuan->status == 'diajukan')
                                <form action="{{ route('admin.fakultas.hmp.setujuiPengajuan', $pengajuan->id) }}" method="POST"
                                    style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn-aksi" style="background:#388e3c;">✔ Setujui</button>
                                </form>
                                <button type="button" class="btn-aksi" style="background:#c62828;"
                                    onclick="document.getElementById('catatan-form-{{ $pengajuan->id }}').style.display='block'">✖
                                    Tolak & Revisi</button>
                                <form id="catatan-form-{{ $pengajuan->id }}"
                                    action="{{ route('admin.fakultas.hmp.tolakPengajuan', $pengajuan->id) }}" method="POST"
                                    style="display:none; margin-top:8px;">
                                    @csrf
                                    <label>Catatan Revisi:</label>
                                    <textarea name="catatan" required
                                        style="width:180px;min-height:40px;">{{ old('catatan') }}</textarea>
                                    <button type="submit" class="btn-aksi"
                                        style="background:#c62828;color:#fff;margin-top:6px;">Kirim Catatan</button>
                                </form>
                            @elseif($pengajuan->status == 'disetujui')
                                <a href="{{ asset('storage/' . $pengajuan->file) }}" class="btn-aksi"
                                    style="background:#1976d2;" target="_blank">⬇ Download</a>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </table>
        </div>

        <!-- STATISTIK CEPAT -->
        @php
            $pengajuanDiajukan = $pengajuans->where('status', 'diajukan');
            $total = $pengajuanDiajukan->count();
            $proker = $pengajuanDiajukan->where('jenis', 'proker')->count();
            $proposal = $pengajuanDiajukan->where('jenis', 'proposal')->count();
            $laporan = $pengajuanDiajukan->where('jenis', 'laporan')->count();
            $lpj = $pengajuanDiajukan->where('jenis', 'lpj')->count();
        @endphp
        <div style="margin-top:32px;">
            <div style="font-weight:700;font-size:1.1em;color:#C62828;margin-bottom:8px;">Statistik Cepat:</div>
            <ul style="font-size:1.08em;line-height:1.7;margin-left:18px;">
                <li>Total Pengajuan: <b>{{ $total }}</b></li>
                <li>Proker: <b>{{ $proker }}</b> | Proposal: <b>{{ $proposal }}</b> | Laporan: <b>{{ $laporan }}</b> |
                    LPJ: <b>{{ $lpj }}</b></li>
            </ul>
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

        // Real-time search filter untuk tabel pengajuan HMP
        const rows = Array.from(document.querySelectorAll('.status-table tr:not(:first-child)'));
        document.getElementById('searchInput').addEventListener('keyup', function () {
            let filter = this.value.toLowerCase();
            rows.forEach(function (row) {
                let text = row.textContent.toLowerCase();
                row.style.display = text.includes(filter) ? '' : 'none';
            });
        });
    </script>
</body>

</html>