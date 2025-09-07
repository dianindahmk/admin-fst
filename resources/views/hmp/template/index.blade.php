<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Download Template Dokumen HMP</title>
    <link href="https://fonts.googleapis.com/css?family=Montserrat:700,400" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/hmp.css') }}">
    <style>
        .template-box {
            background: #e3f2fd;
            border-radius: 10px;
            padding: 28px 32px 18px 32px;
            margin: 36px auto 0 auto;
            max-width: 700px;
        }
        .template-title {
            font-weight: 700;
            color: #1565c0;
            font-size: 1.25em;
            margin-bottom: 12px;
        }
        .template-list {
            list-style: none;
            padding: 0;
            margin: 0 0 18px 0;
        }
        .template-item {
            display: flex;
            align-items: center;
            margin-bottom: 14px;
            gap: 18px;
        }
        .template-icon {
            font-size: 1.3em;
            margin-right: 8px;
        }
        .template-link {
            background: #c62828;
            color: #fff;
            border: none;
            border-radius: 7px;
            font-weight: 700;
            font-size: 1em;
            padding: 8px 20px;
            text-decoration: none;
            transition: background 0.15s;
            margin-left: 16px;
        }
        .template-link:hover {
            background: #b71c1c;
        }
        .template-note {
            margin-top: 18px;
            color: #444;
            font-size: 1em;
            background: #fffde7;
            border-radius: 7px;
            padding: 14px 18px;
        }
        @media (max-width: 900px) {
            .template-box { padding: 16px 8px; }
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
        <div class="header-logo">Download Template Dokumen HMP</div>
        <div class="header-title"></div>
        <div class="header-date" id="date"></div>
    </div>
    <!-- MAIN CONTENT -->
    <div class="template-box">
        <div class="template-title">📥 Download Template Dokumen HMP</div>
        <div style="margin-bottom:10px;color:#1565c0;">Pilih dokumen yang ingin diunduh:</div>
        <ul class="template-list">
            @forelse($templates as $tpl)
                <li class="template-item">
                    <span class="template-icon">📄</span>
                    {{ $tpl->jenis }} ({{ $tpl->nama_file }})
                    <a href="{{ route('template.download', $tpl->id) }}" class="template-link" download>Download</a>
                </li>
            @empty
                <li>Tidak ada template tersedia.</li>
            @endforelse
        </ul>
        <div class="template-note">
            <b>Catatan:</b>
            <ul style="margin:8px 0 0 18px;">
                <li>Semua template diunggah & diperbarui oleh Admin Fakultas.</li>
                <li>Pastikan menggunakan template terbaru sebelum mengunggah dokumen.</li>
            </ul>
        </div>
    </div>
    @include('components.profil-modal')
    <script>
        // Tanggal hari ini
        const date = new Date();
        const options = { weekday: 'long', day: '2-digit', month: 'long', year: 'numeric' };
        document.getElementById('date').textContent = date.toLocaleDateString('id-ID', options);
        // Modal profil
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