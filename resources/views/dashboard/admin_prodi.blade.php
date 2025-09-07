<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin Prodi - ADMIFAST</title>
    <link href="https://fonts.googleapis.com/css?family=Montserrat:700,400" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin_prodi.css') }}">
</head>
<body>
    <!-- NAVBAR -->
    <div class="navbar">
        <span class="brand">ADMIFAST</span>
        <nav class="navbar-nav">
            <a href="{{ route('dashboard.adminprodi') }}" class="navbar-link active">Dashboard</a>
            <a href="{{ route('adminprodi.surat.index') }}" class="navbar-link">Validasi Surat Mahasiswa</a>
            <div class="navbar-profile-wrapper">
                <button class="navbar-profile" id="userDropdownBtn" title="Profil">
                    {{ explode(' ', Auth::user()->name)[0] }}
                </button>
            </div>
        </nav>
    </div>
    <!-- HEADER ROW -->
    <div class="header-row">
        <div class="header-logo">Dashboard</div>
        <div class="header-title"></div>
        <div class="header-date" id="date"></div>
    </div>
    <!-- MAIN CONTENT -->
    <div class="main-content">
        <h2 style="text-align:center;">Selamat datang, Admin Prodi {{ $namaProdi ?? '-' }}!</h2>
        <div style="margin: 24px 0 16px 0; display: flex; gap: 32px; align-items: center;">
            <div>
                <label>
                    <input type="checkbox" id="onlyNewCheckbox" checked>
                    Hanya surat baru saja
                </label>
            </div>
        </div>
        <div class="status-section">
            <h4>Surat Masuk Menunggu Validasi:</h4>
            <table class="status-table" id="suratTable" style="width:100%;min-width:600px;">
                <tr>
                    <th style="width:22%;">Tanggal</th>
                    <th style="width:28%;">Mahasiswa</th>
                    <th style="width:30%;">Jenis Surat</th>
                    <th style="width:40%;">Status</th>
                </tr>
                @foreach($suratMasuk as $s)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($s->created_at)->translatedFormat('d M Y') }}</td>
                    <td>{{ $s->user->name ?? '-' }}</td>
                    <td>
                        {{ $jenisSuratList[$s->jenis_surat] ?? ucwords(str_replace(['_', '-'], [' ', ' '], $s->jenis_surat)) }}
                    </td>
                    <td>
                        @if($s->status === 'diajukan')
                            <span class="badge badge-menunggu">Menunggu Validasi</span>
                        @elseif($s->status === 'divalidasi')
                            <span class="badge badge-selesai">Divalidasi</span>
                        @endif
                    </td>
                </tr>
                @endforeach

                @if($suratMasuk->isEmpty())
                <tr>
                    <td colspan="4" style="text-align:center;color:#888;">Tidak ada surat masuk.</td>
                </tr>
                @endif
            </table>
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
        }

        const onlyNewCheckbox = document.getElementById('onlyNewCheckbox');
        const suratTable = document.getElementById('suratTable');
        const allRows = Array.from(suratTable.querySelectorAll('tr:not(:first-child)'));

        function updateSuratRows() {
            const suratRows = allRows.filter(row => !row.querySelector('td[colspan]'));
            if (onlyNewCheckbox.checked) {
                suratRows.forEach((row, i) => {
                    row.style.display = i < 5 ? '' : 'none';
                });
            } else {
                suratRows.forEach(row => row.style.display = '');
            }
        }

        onlyNewCheckbox.addEventListener('change', updateSuratRows);

        updateSuratRows();
    </script>
</body>
</html>

<?php
$jenisSuratList = [
    'observasi_magang' => 'Observasi Awal Magang',
    'observasi_penelitian' => 'Observasi Awal Penelitian',
    'permohonan_magang' => 'Permohonan Magang / Praktik Industri',
    'aktif_kuliah' => 'Surat Keterangan Aktif Kuliah',
    'survey_penelitian' => 'Permohonan Survey Penelitian',
];
?>