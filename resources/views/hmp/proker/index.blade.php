<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Proker HMP</title>
    <link href="https://fonts.googleapis.com/css?family=Montserrat:700,400" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/hmp.css') }}">
    <style>
        .main-content {
            max-width: 900px;
            margin: 36px auto 0 auto;
            padding: 32px 24px;
            background: #fff;
        }
        .proker-table {
            width: 100%; border-collapse: collapse; margin-top: 18px; background: #fff;
        }
        .proker-table th, .proker-table td {
            border: 1.5px solid #e0e0e0; padding: 13px 18px; text-align: left;
        }
        .proker-table th {
            background: #f5f5f5; color: #c62828; font-size: 1.08em; font-weight: 700;
        }
        .proker-table td { font-size: 1.05em; }
        .btn-tambah-proker {
            display: inline-block; margin-bottom: 18px; background: #c62828; color: #fff; font-weight: 700; font-size: 1.05em; border: none; border-radius: 7px; padding: 10px 22px; text-decoration: none; transition: background 0.15s;
        }
        .btn-tambah-proker:hover { background: #b71c1c; }
        .proker-action-btn {
            display: inline-block; padding: 6px 16px; border-radius: 6px; border: none; background: #388e3c; color: #fff; font-weight: 600; font-size: 0.98em; text-decoration: none; transition: background 0.15s;
        }
        .proker-action-btn:hover { background: #2e7031; }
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
        <div class="header-logo">Daftar Program Kerja</div>
        <div class="header-title"></div>
        <div class="header-date" id="date"></div>
    </div>
    <!-- MAIN CONTENT -->
    <div class="main-content">
        @if($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <h2 style="color:#c62828;font-size:1.25em;font-weight:700;margin-bottom:8px;">
            Daftar Program Kerja (Proker)
        </h2>
        <a href="{{ route('hmp.proker.create') }}" class="btn-tambah-proker">+ Tambah Proker</a>
        <table class="proker-table">
            <tr>
                <th>No</th>
                <th>Nama Proker</th>
                <th>Waktu Pelaksanaan</th>
                <th>Sumber Dana</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
            @forelse($prokers as $proker)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $proker->nama_proker }}</td>
                    <td>
                        @if($proker->tanggal_mulai && $proker->tanggal_selesai)
                            {{ \Carbon\Carbon::parse($proker->tanggal_mulai)->translatedFormat('d M Y') }}
                            -
                            {{ \Carbon\Carbon::parse($proker->tanggal_selesai)->translatedFormat('d M Y') }}
                        @elseif($proker->tanggal_mulai)
                            {{ \Carbon\Carbon::parse($proker->tanggal_mulai)->translatedFormat('d M Y') }}
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ ucfirst($proker->sumber_dana) }}</td>
                    <td>
                        @if(strtolower($proker->status) === 'aktif' || strtolower($proker->status) === 'sedang jalan')
                            <span style="color:#ff9800;font-weight:700;">Sedang Jalan</span>
                        @elseif(strtolower($proker->status) === 'selesai')
                            <span style="color:#388e3c;font-weight:700;">Selesai</span>
                        @else
                            <span style="color:#888;">{{ ucfirst($proker->status) }}</span>
                        @endif
                    </td>
                    <td>
                        @if(strtolower($proker->status) === 'ditolak')
                            <a href="{{ route('hmp.proker.edit', $proker->id) }}" class="proker-action-btn" style="background:#f9a825;color:#222;">Revisi</a>
                        @else
                            <a href="{{ route('hmp.proker.show', $proker->id) }}" class="proker-action-btn">Detail</a>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center;color:#888;">Belum ada program kerja.</td>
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