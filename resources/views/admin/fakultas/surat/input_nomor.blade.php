<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Input Nomor Surat</title>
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
        <div class="header-logo">Detail Pengajuan Surat</div>
        <div class="header-title"></div>
        <div class="header-date" id="date"></div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content" style="max-width:600px;margin:auto;">
        <div class="status-section" style="background:#fff;border-radius:10px;padding:28px 28px 18px 28px;box-shadow:0 2px 12px #eee;">
            <h4 style="margin-bottom:18px;text-align:center;color:#c62828;">Detail Pengajuan Surat</h4>
            <table style="width:100%;font-size:1.08em;margin-bottom:18px;">
                <tr>
                    <td style="width:170px;">Jenis Surat</td>
                    <td>: {{ $jenisSuratList[$surat->jenis_surat] ?? ucwords(str_replace('_',' ',$surat->jenis_surat)) }}</td>
                </tr>
                <tr>
                    <td>Nama Mahasiswa</td>
                    <td>: {{ $surat->user->name ?? '-' }}</td>
                </tr>
                <tr>
                    <td>NPM</td>
                    <td>: {{ $surat->user->npm ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Prodi</td>
                    <td>: {{ $surat->user->prodi->nama_prodi ?? '-' }}</td>
                </tr>
                @if($surat->jenis_surat == 'aktif_kuliah')
                    <tr><td>Tempat, Tanggal Lahir</td><td>: {{ $surat->data_pengajuan['ttl'] ?? '-' }}</td></tr>
                    <tr><td>Semester</td><td>: {{ $surat->data_pengajuan['semester'] ?? '-' }}</td></tr>
                    <tr><td>Tahun Akademik</td><td>: {{ $surat->data_pengajuan['tahun_akademik'] ?? '-' }}</td></tr>
                    <tr><td>Alamat</td><td>: {{ $surat->data_pengajuan['alamat'] ?? '-' }}</td></tr>
                    <tr><td>Nama Orangtua/Wali</td><td>: {{ $surat->data_pengajuan['nama_orangtua'] ?? '-' }}</td></tr>
                    <tr><td>Pekerjaan</td><td>: {{ $surat->data_pengajuan['pekerjaan'] ?? '-' }}</td></tr>
                    <tr><td>Unit Kerja</td><td>: {{ $surat->data_pengajuan['unit_kerja'] ?? '-' }}</td></tr>
                @elseif($surat->jenis_surat == 'observasi_penelitian')
                    <tr><td>Tanggal Observasi</td><td>: {{ \Carbon\Carbon::parse($surat->data_pengajuan['tanggal'] ?? null)->translatedFormat('d F Y') }}</td></tr>
                @elseif($surat->jenis_surat == 'observasi_magang')
                    <tr><td>Daftar Mahasiswa</td>
                        <td>
                            @if(isset($surat->data_pengajuan['mahasiswa']) && is_array($surat->data_pengajuan['mahasiswa']))
                                <ol style="margin:0;padding-left:18px;">
                                    @foreach($surat->data_pengajuan['mahasiswa'] as $m)
                                        <li>{{ $m['nama'] ?? '-' }} ({{ $m['npm'] ?? '-' }}, {{ $m['prodi'] ?? '-' }})</li>
                                    @endforeach
                                </ol>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                    <tr><td>Tanggal Observasi</td><td>: {{ \Carbon\Carbon::parse($surat->data_pengajuan['tanggal'] ?? null)->translatedFormat('d F Y') }}</td></tr>
                @elseif($surat->jenis_surat == 'permohonan_magang')
                    <tr><td>Tempat Magang</td><td>: {{ $surat->data_pengajuan['tempat'] ?? '-' }}</td></tr>
                    <tr><td>Tanggal</td><td>: {{ \Carbon\Carbon::parse($surat->data_pengajuan['tanggal'] ?? null)->translatedFormat('d F Y') }}</td></tr>
                    <tr><td>Daftar Mahasiswa</td>
                        <td>
                            @if(isset($surat->data_pengajuan['mahasiswa']) && is_array($surat->data_pengajuan['mahasiswa']))
                                <ol style="margin:0;padding-left:18px;">
                                    @foreach($surat->data_pengajuan['mahasiswa'] as $m)
                                        <li>{{ $m['nama'] ?? '-' }} ({{ $m['npm'] ?? '-' }}, {{ $m['prodi'] ?? '-' }})</li>
                                    @endforeach
                                </ol>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @elseif($surat->jenis_surat == 'survey_penelitian')
                    <tr><td>Nama Mata Kuliah</td><td>: {{ $surat->data_pengajuan['mata_kuliah'] ?? '-' }}</td></tr>
                    <tr><td>Tanggal</td><td>: {{ \Carbon\Carbon::parse($surat->data_pengajuan['tanggal'] ?? null)->translatedFormat('d F Y') }}</td></tr>
                    <tr><td>Daftar Mahasiswa</td>
                        <td>
                            @if(isset($surat->data_pengajuan['mahasiswa']) && is_array($surat->data_pengajuan['mahasiswa']))
                                <ol style="margin:0;padding-left:18px;">
                                    @foreach($surat->data_pengajuan['mahasiswa'] as $m)
                                        <li>{{ $m['nama'] ?? '-' }} ({{ $m['npm'] ?? '-' }}, {{ $m['prodi'] ?? '-' }})</li>
                                    @endforeach
                                </ol>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @endif
                <tr>
                    <td>Tanggal Ajuan</td>
                    <td>: {{ \Carbon\Carbon::parse($surat->created_at)->translatedFormat('d F Y') }}</td>
                </tr>
                <tr>
                    <td>Status Saat Ini</td>
                    <td>: {{ $surat->status_label ?? 'Divalidasi Prodi' }}</td>
                </tr>
            </table>
            <form action="{{ route('admin.fakultas.surat.terbitkan', $surat->id) }}" method="POST">
                @csrf
                <div style="display:flex;gap:8px;align-items:center;margin-bottom:18px;">
                    <label for="nomor_urut" style="width:110px;">Nomor Surat</label>
                    <input type="text" id="nomor_urut" name="nomor_urut" value="{{ old('nomor_urut', $surat->nomor_urut ?? '') }}" required style="width:60px;padding:8px 8px;border:1.5px solid #c62828;border-radius:6px;font-family:Montserrat;">
                    <span>/SPm/FST/Ubhi/</span>
                    <input type="text" id="kode_prodi" name="kode_prodi" value="{{ old('kode_prodi', $surat->kode_prodi ?? '') }}" required style="width:50px;padding:8px 8px;border:1.5px solid #c62828;border-radius:6px;font-family:Montserrat;">
                    <span>/2025</span>
                </div>
                <div style="display:flex;gap:18px;align-items:center;margin-bottom:28px;">
                    <label for="tanggal_terbit" style="width:110px;">Tanggal Terbit</label>
                    <input type="date" id="tanggal_terbit" name="tanggal_terbit" value="{{ old('tanggal_terbit', \Carbon\Carbon::now()->format('Y-m-d')) }}" required style="flex:1;padding:8px 14px;border:1.5px solid #c62828;border-radius:6px;font-family:Montserrat;">
                </div>
                <div style="display:flex;gap:12px;justify-content:center;">
                    <button type="submit" class="btn-aksi" style="background:#388e3c;"><span style="font-size:1.1em;"></span> Simpan Nomor & Terbitkan</button>
                    <a href="{{ route('admin.fakultas.surat.index') }}" class="btn-aksi" style="background:#ffeaea;color:#c62828;"><span style="font-size:1.1em;">↩</span> Batal</a>
                </div>
            </form>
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