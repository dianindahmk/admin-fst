<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard HMP</title>
    <link href="https://fonts.googleapis.com/css?family=Montserrat:700,400" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/hmp.css') }}">
</head>
<body>
    <!-- NAVBAR -->
    <div class="navbar">
        <span class="brand">ADMIFAST</span>
        <nav class="navbar-nav">
            <a href="{{ route('dashboard.hmp') }}" class="navbar-link{{ request()->routeIs('dashboard.hmp') ? ' active' : '' }}">Dashboard</a>
            <a href="{{ route('hmp.proker.index') }}" class="navbar-link{{ request()->routeIs('hmp.proker.index') ? ' active' : '' }}">Proker</a>
            <a href="{{ route('hmp.pengajuan') }}" class="navbar-link{{ request()->routeIs('hmp.pengajuan') ? ' active' : '' }}">Dokumen</a>
            <div class="navbar-profile-wrapper">
                <button class="navbar-profile" id="userDropdownBtn" type="button" title="Profil">
                    {{ explode(' ', Auth::user()->name)[0] }}
                </button>
            </div>
        </nav>
    </div>
    <!-- HEADER ROW -->
    <div class="header-row">
        <div class="header-logo">Dashboard HMP</div>
        <div class="header-title"></div>
        <div class="header-date" id="date"></div>
    </div>
    <!-- MAIN CONTENT -->
    <div class="main-content">
        <!-- Statistik Cepat -->
        <div class="statistik-box">
            <div style="font-weight:700;color:#c62828;margin-bottom:8px;">📊 Statistik Cepat:</div>
            <div class="statistik-list">
                <div class="statistik-item">Total Proker: <span style="color:#333;">{{ $stat['total_proker'] ?? 0 }}</span></div>
                <div class="statistik-item">Proposal Diajukan: <span style="color:#333;">{{ $stat['proposal'] ?? 0 }}</span></div>
                <div class="statistik-item">Laporan Kegiatan: <span style="color:#333;">{{ $stat['laporan'] ?? 0 }}</span></div>
                <div class="statistik-item">LPJ Diserahkan: <span style="color:#333;">{{ $stat['lpj'] ?? 0 }}</span></div>
            </div>
        </div>
        <!-- Menu Aksi Cepat -->
        <div style="font-weight:700;color:#c62828;margin-bottom:8px;">📌 Menu Aksi Cepat:</div>
        <div class="aksi-cepat">
            <a href="{{ route('hmp.proker.create') }}" class="aksi-btn">➕ Tambah Proker</a>
            <a href="{{ route('template.index') }}" class="aksi-btn download">📥 Download Template</a>
            <a href="{{ route('dokumen.upload') }}" class="aksi-btn upload">📤 Unggah Dokumen</a>
        </div>
        <!-- Riwayat Kegiatan & Dokumen -->
        <div style="font-weight:700;color:#c62828;margin-bottom:8px;">📂 Riwayat Kegiatan & Dokumen:</div>
        <table class="riwayat-table">
            <tr>
                <th>Jenis Dokumen</th>
                <th>Nama/Proker</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
            @forelse(($riwayat ?? []) as $item)
                <tr>
                    <td>{{ $item['jenis'] ?? '-' }}</td>
                    <td>{{ $item['nama'] ?? '-' }}</td>
                    <td>
                        {{ $item['status'] ?? '-' }}
                        @if(isset($item['catatan']) && $item['status'] == 'revisi')
                            <br><span style="color:#f9a825;font-size:0.95em;">Catatan: {{ $item['catatan'] }}</span>
                        @endif
                    </td>
                    <td>
                        @if($item['status'] == 'revisi')
                            <a href="{{ route('dokumen.upload', ['id' => $item['id']]) }}" class="riwayat-aksi-btn upload">Unggah Revisi</a>
                        @elseif(!empty($item['url']))
                            <a href="{{ $item['url'] }}" class="riwayat-aksi-btn" target="_blank">Lihat Detail</a>
                        @else
                            <span style="color:#888;">-</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align:center;color:#888;">Belum ada riwayat.</td>
                </tr>
            @endforelse
        </table>
    </div>

    {{-- Modal Profil --}}
    @include('components.profil-modal')

    <script>
        // Tanggal hari ini
        const date = new Date();
        const options = { weekday: 'long', day: '2-digit', month: 'long', year: 'numeric' };
        document.getElementById('date').textContent = date.toLocaleDateString('id-ID', options);

        // Modal profil
        const profilModal = document.getElementById('profilModal');
        const userDropdownBtn = document.getElementById('userDropdownBtn');
        if (userDropdownBtn) {
            userDropdownBtn.onclick = function (e) {
                e.stopPropagation();
                profilModal.style.display = 'flex';
            };
        }
        function closeProfilModal() {
            profilModal.style.display = 'none';
        }
        window.onclick = function(event) {
            if (event.target === profilModal) {
                profilModal.style.display = 'none';
            }
        };
    </script>
</body>
</html>