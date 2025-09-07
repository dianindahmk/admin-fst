<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>DASHBOARD PUBLIK</title>
    <link href="https://fonts.googleapis.com/css?family=Montserrat:700,400" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
</head>
<body>
    <div class="bg-overlay"></div>
    <!-- NAVBAR -->
    <div class="navbar">
        <span class="brand">ADMIFAST</span>
        <nav class="navbar-nav">
            <a href="{{ route('dashboard.publik') }}" class="navbar-link{{ request()->routeIs('dashboard.publik') ? ' active' : '' }}">Beranda</a>
            <a href="{{ route('pengumuman.semua') }}" class="navbar-link{{ request()->routeIs('pengumuman.semua') ? ' active' : '' }}">Pengumuman</a>
            <a href="{{ route('login') }}" class="navbar-link">Surat</a>
            <a href="{{ route('login') }}" class="navbar-link">HMP</a>
            <a href="{{ route('login') }}" class="navbar-link">Login</a>
        </nav>
    </div>
    <!-- HEADER ROW -->
    <div class="header-row">
        <div class="header-logo">Dashboard Publik</div>
        <div class="header-title"></div>
        <div class="header-date" id="date"></div>
    </div>
    <!-- HERO SECTION -->
    <div class="hero-section">
        <img src="{{ asset('dashboard.png') }}" alt="Hero Image" class="hero-img">
    </div>
    <!-- MAIN CONTENT -->
    <div class="main-content">
        <div class="status-section">
            <div class="pengumuman-header">
                Pengumuman Terbaru
            </div>
            <hr class="pengumuman-divider">
            <div class="pengumuman-list">
                @forelse($pengumuman as $item)
                    <div class="pengumuman-item">
                        <span class="pengumuman-title">
                            {{ $item->judul }}
                        </span>
                        <span class="pengumuman-date">
                            {{ \Carbon\Carbon::parse($item->created_at)->translatedFormat('d M Y') }}
                        </span>
                        <div class="pengumuman-summary">
                            {{ \Illuminate\Support\Str::limit(strip_tags($item->isi), 120, '...') }}
                        </div>
                        <a href="{{ route('pengumuman.detail', ['id' => $item->id, 'from' => 'publik']) }}" class="btn-baca">Baca Selengkapnya</a>
                    </div>
                @empty
                    <div style="color:#888;">Belum ada pengumuman.</div>
                @endforelse
            </div>
            <a href="{{ route('pengumuman.semua') }}" class="btn-lihat-semua">Lihat Semua Pengumuman</a>
        </div>
        <div style="margin-top:32px;color:#616161;font-size:1.08em;">
            💬 Klik <b>Baca Selengkapnya</b> untuk melihat detail pengumuman.<br>
            Login untuk mengakses menu surat dan HMP.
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