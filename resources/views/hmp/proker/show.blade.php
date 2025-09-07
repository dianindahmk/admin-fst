<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Proker</title>
    <link href="https://fonts.googleapis.com/css?family=Montserrat:700,400" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/hmp.css') }}">
    <style>
        .main-content {
            max-width: 700px;
            margin: 36px auto 0 auto;
            padding: 32px 24px;
            background: #fff;
        }
        .proker-detail-label { font-weight:700; color:#c62828; width:170px; display:inline-block; }
        .proker-detail-value { color:#333; }
        .proker-detail-row { margin-bottom:12px; }
        .proker-detail-table {
            width:100%; border-collapse:collapse; margin-top:18px; background:#fff;
        }
        .proker-detail-table th, .proker-detail-table td {
            border:1.5px solid #e0e0e0; padding:11px 14px; text-align:left;
        }
        .proker-detail-table th {
            background:#f5f5f5; color:#c62828; font-size:1.05em; font-weight:700;
        }
        .proker-detail-table td { font-size:1.02em; }
        .btn-aksi {
            background:#c62828; color:#fff; border:none; border-radius:6px;
            padding:8px 20px; font-weight:700; font-size:1em; cursor:pointer; text-decoration:none; margin-right:8px; transition:background 0.15s;
        }
        .btn-aksi.edit { background:#ffb300; color:#fff; }
        .btn-aksi.hapus { background:#e53935; color:#fff; }
        .btn-aksi:active { opacity:0.85; }
        .badge-status {
            display:inline-block; padding:4px 14px; border-radius:12px; font-weight:700; font-size:0.98em;
        }
        .badge-disetujui { background:#c8e6c9; color:#388e3c; }
        .badge-diajukan { background:#ffe082; color:#795548; }
        .badge-belum { background:#eeeeee; color:#888; }
        .badge-ditolak { background:#ffcdd2; color:#c62828; }
        .badge-selesai { background:#b3e5fc; color:#0277bd; }
        @media (max-width: 900px) {
            .main-content { padding: 16px; }
        }
    </style>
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
        <div class="header-logo">Detail Proker</div>
        <div class="header-title"></div>
        <div class="header-date" id="date"></div>
    </div>
    <!-- MAIN CONTENT -->
    <div class="main-content">
        <h2 style="color:#c62828;font-size:1.35em;font-weight:700;margin-bottom:8px;">
            Detail Program Kerja
        </h2>
        <div class="proker-detail-row">
            <span class="proker-detail-label">Judul:</span>
            <span class="proker-detail-value">{{ $proker->nama_proker }}</span>
        </div>
        <div class="proker-detail-row">
            <span class="proker-detail-label">Masa Bakti:</span>
            <span class="proker-detail-value">
                {{ $proker->masaBakti ? $proker->masaBakti->tahun_mulai . ' - ' . $proker->masaBakti->tahun_selesai : '-' }}
            </span>
        </div>
        <div class="proker-detail-row">
            <span class="proker-detail-label">Deskripsi:</span>
            <span class="proker-detail-value">{{ $proker->deskripsi ?? '-' }}</span>
        </div>
        <div class="proker-detail-row">
            <span class="proker-detail-label">Target Capaian:</span>
            <span class="proker-detail-value">{{ $proker->target_capaian ?? '-' }}</span>
        </div>
        <div class="proker-detail-row">
            <span class="proker-detail-label">Tanggal Pelaksanaan:</span>
            <span class="proker-detail-value">
                @if($proker->tanggal_mulai && $proker->tanggal_selesai)
                    @php
                        $tglMulai = \Carbon\Carbon::parse($proker->tanggal_mulai)->translatedFormat('d F Y');
                        $tglSelesai = \Carbon\Carbon::parse($proker->tanggal_selesai)->translatedFormat('d F Y');
                    @endphp
                    {{ $tglMulai === $tglSelesai ? $tglMulai : $tglMulai . ' - ' . $tglSelesai }}
                @elseif($proker->tanggal_mulai)
                    {{ \Carbon\Carbon::parse($proker->tanggal_mulai)->translatedFormat('d F Y') }}
                @else
                    -
                @endif
            </span>
        </div>
        <div class="proker-detail-row">
            <span class="proker-detail-label">Sumber Dana:</span>
            <span class="proker-detail-value">
                <ul style="margin:0 0 0 18px;padding:0;">
                    <li>Sumber Dana: {{ $proker->sumber_dana ?? '-' }}</li>
                    @if(strtolower($proker->sumber_dana) === 'mandiri')
                        <li>Mandiri: Rp {{ number_format($proker->jumlah_mandiri ?? 0,0,',','.') }}</li>
                    @elseif(strtolower($proker->sumber_dana) === 'lembaga')
                        <li>Lembaga: Rp {{ number_format($proker->jumlah_lembaga ?? 0,0,',','.') }}</li>
                    @elseif(strtolower($proker->sumber_dana) === 'mandiri & lembaga' || strtolower($proker->sumber_dana) === 'lembaga & mandiri')
                        <li>Mandiri: Rp {{ number_format($proker->jumlah_mandiri ?? 0,0,',','.') }}</li>
                        <li>Lembaga: Rp {{ number_format($proker->jumlah_lembaga ?? 0,0,',','.') }}</li>
                    @endif
                </ul>
            </span>
        </div>

        <h3 style="margin-top:32px;color:#c62828;font-size:1.13em;">Kegiatan Terkait:</h3>
        <table class="proker-detail-table">
            <tr>
                <th>Jenis Kegiatan</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
            @foreach($kegiatans as $kegiatan)
                <tr>
                    <td>{{ $kegiatan['jenis'] }}</td>
                    <td>
                        @php
                            $status = strtolower($kegiatan['status'] ?? '');
                            $badge = 'badge-belum';
                            $label = 'Belum Diajukan';
                            if($status === 'disetujui') { $badge = 'badge-disetujui'; $label = 'Disetujui'; }
                            elseif($status === 'diajukan') { $badge = 'badge-diajukan'; $label = 'Diajukan'; }
                            elseif($status === 'draf') { $badge = 'badge-belum'; $label = 'Belum Diajukan'; }
                            elseif($status === 'ditolak') { $badge = 'badge-ditolak'; $label = 'Ditolak'; }
                            elseif($status === 'selesai') { $badge = 'badge-selesai'; $label = 'Selesai'; }
                        @endphp
                        <span class="badge-status {{ $badge }}">
                            {{ $label }}
                        </span>
                    </td>
                    <td>
                        @if(empty($kegiatan['status']) || $status === 'draf')
                            <a href="{{ route('template.index') }}" class="btn-aksi">Ajukan</a>
                        @elseif($kegiatan['aksi'] === 'dokumen')
                            <a href="{{ $kegiatan['url'] }}" class="btn-aksi" target="_blank">Lihat Dokumen</a>
                        @elseif($kegiatan['aksi'] === 'detail')
                            <a href="{{ $kegiatan['url'] }}" class="btn-aksi">Lihat Detail</a>
                        @elseif($kegiatan['aksi'] === 'ajukan')
                            <a href="{{ $kegiatan['url'] }}" class="btn-aksi">Ajukan LPJ</a>
                        @endif
                    </td>
                </tr>
            @endforeach
        </table>
        <div style="margin-top:28px;">
            @if($proker->status === 'draf')
                <a href="{{ route('hmp.proker.edit', $proker->id) }}" class="btn-aksi edit">Edit Proker</a>
                <form action="{{ route('hmp.proker.destroy', $proker->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-aksi hapus" onclick="return confirm('Yakin ingin menghapus proker ini?')">Hapus Proker</button>
                </form>
                <form action="{{ route('hmp.proker.update', $proker->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="status" value="diajukan">
                    <button type="submit" class="btn-aksi" onclick="return confirm('Ajukan proker ini ke admin fakultas?')">Ajukan</button>
                </form>
            @else
                <a href="{{ route('hmp.proker.index') }}" class="btn-aksi" style="background:#eee;color:#c62828;">&larr; Kembali</a>
            @endif
        </div>
    </div>
    @include('components.profil-modal')
    <script>
        // Tanggal hari ini
        const date = new Date();
        const options = { weekday: 'long', day: '2-digit', month: 'long', year: 'numeric' };
        document.getElementById('date').textContent = date.toLocaleDateString('id-ID', options);

        // Modal profil (logika aman)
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
        };
    </script>
</body>
</html>