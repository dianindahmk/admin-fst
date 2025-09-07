<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Pengumuman Fakultas</title>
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
        <div class="header-logo">Pengumuman</div>
        <div class="header-title"></div>
        <div class="header-date" id="date"></div>
    </div>
    <!-- JUDUL BESAR -->
    <div class="pengumuman-header-big">
        DAFTAR PENGUMUMAN FAKULTAS SAINS DAN TEKNOLOGI
    </div>
    <!-- TOOLBAR SEARCH & FILTER -->
    <div class="pengumuman-list-section" style="margin-top:32px;">
        <form method="GET" action="{{ route('pengumuman.semua') }}" class="pengumuman-toolbar">
            <input type="text" name="search" class="pengumuman-search" placeholder="🔎 Search pengumuman..." value="{{ request('search') }}">
            <select name="filter" class="pengumuman-filter">
                <option value="">Filter: Semua</option>
                <option value="bulan" {{ request('filter') == 'bulan' ? 'selected' : '' }}>Bulan Ini</option>
                <option value="tahun" {{ request('filter') == 'tahun' ? 'selected' : '' }}>Tahun Ini</option>
            </select>
            <button type="submit" style="display:none"></button>
        </form>
        <div class="pengumuman-list-title">
            Daftar Pengumuman
        </div>
        <hr class="pengumuman-list-divider">
        @forelse($pengumuman as $item)
            <div class="pengumuman-item">
                <span class="pengumuman-tanggal">
                    {{ \Carbon\Carbon::parse($item->created_at)->translatedFormat('d F Y') }}
                </span>
                <span class="pengumuman-judul">
                    {{ $item->judul }}
                </span>
                <div class="pengumuman-summary">
                    {{ \Illuminate\Support\Str::limit(strip_tags($item->isi), 120, '...') }}
                </div>
                <a href="{{ route('pengumuman.detail', ['id' => $item->id, 'from' => 'publik']) }}" class="btn-baca">Baca Selengkapnya</a>
            </div>
        @empty
            <div style="color:#888;">Belum ada pengumuman.</div>
        @endforelse

        <!-- PAGINATION -->
        @if(method_exists($pengumuman, 'links'))
            <div class="pagination">
                {!! $pengumuman->withQueryString()->links() !!}
            </div>
        @endif
    </div>
    <script>
        // Tanggal hari ini
        const date = new Date();
        const options = { weekday: 'long', day: '2-digit', month: 'long', year: 'numeric' };
        document.getElementById('date').textContent = date.toLocaleDateString('id-ID', options);
    </script>
</body>
</html>