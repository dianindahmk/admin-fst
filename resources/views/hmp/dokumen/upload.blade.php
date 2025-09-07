<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Unggah Dokumen HMP</title>
    <link href="https://fonts.googleapis.com/css?family=Montserrat:700,400" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/hmp.css') }}">
    <style>
        .upload-box {
            background: #fffde7;
            border-radius: 10px;
            padding: 28px 32px 18px 32px;
            margin: 36px auto 0 auto;
            max-width: 700px;
        }
        .upload-title {
            font-weight: 700;
            color: #c62828;
            font-size: 1.25em;
            margin-bottom: 12px;
        }
        .form-group {
            margin-bottom: 18px;
        }
        label {
            font-weight: 600;
            margin-bottom: 6px;
            display: block;
        }
        select, input[type="file"] {
            width: 100%;
            padding: 10px 14px;
            border: 1.5px solid #c62828;
            border-radius: 6px;
            font-size: 1em;
        }
        .btn-upload {
            background: #c62828;
            color: #fff;
            border: none;
            border-radius: 7px;
            font-weight: 700;
            font-size: 1em;
            padding: 10px 22px;
            text-decoration: none;
            transition: background 0.15s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }
        .btn-upload:hover {
            background: #b71c1c;
        }
        .upload-note {
            margin-top: 18px;
            color: #444;
            font-size: 1em;
            background: #e3f2fd;
            border-radius: 7px;
            padding: 14px 18px;
        }
        @media (max-width: 900px) {
            .upload-box { padding: 16px 8px; }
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
        <div class="header-logo">Unggah Dokumen HMP</div>
        <div class="header-title"></div>
        <div class="header-date" id="date"></div>
    </div>
    <!-- MAIN CONTENT -->
    <div class="upload-box">
        <div class="upload-title">📤 Unggah Dokumen HMP</div>
        <form method="POST" action="{{ route('hmp.pengajuan.upload') }}" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label for="jenis">Pilih jenis dokumen:</label>
                <select name="jenis" id="jenis" required>
                    <option value="">-- Pilih Jenis Dokumen --</option>
                    <option value="proposal">Proposal Kegiatan</option>
                    <option value="laporan">Laporan Kegiatan</option>
                    <option value="lpj">LPJ</option>
                </select>
            </div>
            <div class="form-group">
                <label for="proker_id">Pilih proker terkait:</label>
                <select name="proker_id" id="proker_id" required>
                    <option value="">-- Pilih Proker --</option>
                    @foreach($prokers as $proker)
                        <option value="{{ $proker->id }}">{{ $proker->nama_proker }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="file">Upload file (PDF):</label>
                <input type="file" name="file" id="file" accept="application/pdf" required>
            </div>
            <button type="submit" class="btn-upload">📤 Upload</button>
        </form>
        <div class="upload-note">
            <b>Catatan:</b>
            <ul style="margin:8px 0 0 18px;">
                <li>Format file wajib PDF.</li>
                <li>Untuk Proposal & Laporan, pastikan menggunakan template terbaru.</li>
                <li>LPJ hanya bisa diunggah jika proker statusnya sudah selesai.</li>
            </ul>
        </div>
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