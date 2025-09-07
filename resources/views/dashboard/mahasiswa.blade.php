<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard Mahasiswa - ADMIFAST</title>
    <link href="https://fonts.googleapis.com/css?family=Montserrat:700,400" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/mahasiswa.css') }}">
</head>

<body>
    @php
        function formatStatus($status)
        {
            return ucwords(str_replace(['_', '-'], [' ', ' '], strtolower($status)));
        }
    @endphp
    <div class="navbar">
        <span class="brand">ADMIFAST</span>
        <nav class="navbar-nav">
            <a href="{{ route('dashboard') }}" class="navbar-link active">Dashboard</a>
            <a href="{{ route('mahasiswa.surat.create') }}" class="navbar-link">Ajukan Surat</a>
            <a href="{{ route('mahasiswa.surat.index') }}" class="navbar-link">Daftar Surat</a>
            <div class="navbar-profile-wrapper">
                <button class="navbar-profile" id="userDropdownBtn" title="Profil">
                    {{ explode(' ', Auth::user()->name)[0] }}
                </button>
            </div>
        </nav>
    </div>
    <div class="header-row">
        <div class="header-logo">Dashboard</div>
        <div class="header-title"></div>
        <div class="header-date" id="date"></div>
    </div>
    <div class="main-content">
        <div class="welcome">
            <h2>Halo, {{ Auth::user()->name }}!</h2>
            <h3>Selamat datang di Sistem Informasi Administrasi<br>Fakultas Sains dan Teknologi</h3>
        </div>
        <div class="status-section">
            <h4 style="color:#c62828;font-size:1.5em;margin-bottom:18px;">Status Surat Terkini:</h4>
            <table class="status-table">
                <tr>
                    <th>Jenis Surat</th>
                    <th>Tanggal Ajuan</th>
                    <th>Status</th>
                </tr>
                @forelse($surats as $surat)
                    <tr>
                        <td>{{ $jenisSuratList[$surat->jenis_surat] ?? $surat->jenis_surat }}</td>
                        <td>{{ \Carbon\Carbon::parse($surat->created_at)->translatedFormat('d M Y') }}</td>
                        <td>
                            @php
                                $status = strtolower($surat->status ?? '');
                                $badgeClass = 'badge-validasi';
                                $badgeText = $surat->status ?? '-';
                                if ($status === 'sudah diterbitkan' || $status === 'selesai' || $status === 'divalidasi prodi') {
                                    $badgeClass = 'badge-selesai'; // hijau
                                } elseif ($status === 'menunggu nomor surat' || $status === 'menunggu' || $status === 'diajukan') {
                                    $badgeClass = 'badge-menunggu'; // kuning
                                } elseif ($status === 'ditolak' || $status === 'error') {
                                    $badgeClass = 'badge-ditolak'; // merah
                                }
                            @endphp
                            <span class="badge {{ $badgeClass }}">{{ formatStatus($badgeText) }}</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" style="text-align:center;color:#616161;">Belum ada pengajuan surat.</td>
                    </tr>
                @endforelse
            </table>
            <div style="display:flex;gap:18px;justify-content:center;margin:32px 0;">
                <a href="{{ route('mahasiswa.surat.create') }}" class="btn btn-primary">Buat Surat</a>
                <a href="{{ route('mahasiswa.surat.index') }}" class="btn-aksi"
                    style="background:#fff;color:#C62828;border:1.5px solid #C62828;">Lihat Semua Surat</a>
            </div>
        </div>
    </div>

    {{-- Modal Profil: panggil komponen --}}
    @include('components.profil-modal')

    <script>
        // Tanggal hari ini
        const date = new Date();
        const options = { weekday: 'long', day: '2-digit', month: 'long', year: 'numeric' };
        document.getElementById('date').textContent = date.toLocaleDateString('id-ID', options);

        const profilModal = document.getElementById('profilModal');
        const userDropdownBtn = document.getElementById('userDropdownBtn');
        if (userDropdownBtn && profilModal) {
            userDropdownBtn.onclick = function (e) {
                e.stopPropagation();
                profilModal.style.display = 'flex';
            };
        }
        function closeProfilModal() {
            if (profilModal) profilModal.style.display = 'none';
        }
        window.onclick = function(event) {
            if (profilModal && event.target === profilModal) {
                profilModal.style.display = 'none';
            }
        }
    </script>
</body>

</html>