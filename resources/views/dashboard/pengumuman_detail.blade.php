<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Pengumuman</title>
    <link href="https://fonts.googleapis.com/css?family=Montserrat:700,400" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
</head>
<body>
    <!-- NAVBAR -->
    <div class="navbar">
        <span class="brand">ADMIFAST</span>
        <nav class="navbar-nav">
            <a href="{{ route('dashboard.publik') }}" class="navbar-link">Beranda</a>
            <a href="{{ route('pengumuman.semua') }}" class="navbar-link">Pengumuman</a>
            <a href="{{ route('login') }}" class="navbar-link">Surat</a>
            <a href="{{ route('login') }}" class="navbar-link">HMP</a>
        </nav>
    </div>
    <!-- HEADER ROW -->
    <div class="header-row">
        <div class="header-logo">Detail Pengumuman</div>
        <div class="header-title"></div>
        <div class="header-date" id="date"></div>
    </div>
    <!-- MAIN CONTENT -->
    <div class="main-content">
        <div class="detail-container">
            <div class="detail-title">DETAIL PENGUMUMAN</div>
            <div class="detail-meta">
                <span>📅 Tanggal: {{ \Carbon\Carbon::parse($pengumuman->created_at)->translatedFormat('d F Y') }}</span>
                <span>📝 Judul: {{ $pengumuman->judul }}</span>
            </div>
            <hr>
            <div class="detail-section-title">📄 Isi Pengumuman:</div>
            <div class="detail-isi">
                {!! nl2br(e($pengumuman->isi ?? '')) !!}
            </div>
            <hr>
            <a href="{{ route('dashboard.publik') }}" class="btn-back">⬅ Kembali</a>
        </div>
    </div>
    <script>
        // Tanggal hari ini
        const date = new Date();
        const options = { weekday: 'long', day: '2-digit', month: 'long', year: 'numeric' };
        document.getElementById('date').textContent = date.toLocaleDateString('id-ID', options);
    </script>
</body>
</html>