<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Validasi Surat Mahasiswa</title>
    <link href="https://fonts.googleapis.com/css?family=Montserrat:700,400" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin_prodi.css') }}">
</head>

<body>
    <!-- NAVBAR -->
    <div class="navbar">
        <span class="brand">ADMIFAST</span>
        <nav class="navbar-nav">
            <a href="{{ route('adminprodi.dashboard') }}" class="navbar-link">Dashboard</a>
            <a href="{{ route('adminprodi.surat.index') }}" class="navbar-link active">Validasi Surat Mahasiswa</a>
            <div class="navbar-profile-wrapper">
                <button class="navbar-profile" id="userDropdownBtn" title="Profil">
                    {{ explode(' ', Auth::user()->name)[0] }}
                </button>
            </div>
        </nav>
    </div>
    <!-- HEADER ROW -->
    <div class="header-row">
        <div class="header-logo">Validasi Surat Mahasiswa</div>
        <div class="header-title"></div>
        <div class="header-date" id="date"></div>
    </div>
    <!-- MAIN CONTENT -->
    <div class="main-content">
        <h4>Surat Menunggu Validasi:</h4>
        <div class="filter-row">
            <label>
                <input type="checkbox" id="onlyMenungguCheckbox" checked>
                Tampilkan hanya “Menunggu Validasi”
            </label>
        </div>
        <table class="status-table" id="suratTable">
            <tr>
                <th>Tgl Ajuan</th>
                <th>Mahasiswa</th>
                <th>Jenis Surat</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
            @php
                $jenisSuratList = [
                    'observasi_magang' => 'Observasi Awal Magang',
                    'observasi_penelitian' => 'Observasi Awal Penelitian',
                    'permohonan_magang' => 'Permohonan Magang / Praktik Industri',
                    'aktif_kuliah' => 'Surat Keterangan Aktif Kuliah',
                    'survey_penelitian' => 'Permohonan Survey Penelitian',
                ];
            @endphp
            @forelse($surats as $s)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($s->created_at)->translatedFormat('d M Y') }}</td>
                    <td>{{ $s->user->name ?? '-' }}</td>
                    <td>
                        {{ $jenisSuratList[$s->jenis_surat] ?? ucwords(str_replace(['_', '-'], [' ', ' '], $s->jenis_surat)) }}
                    </td>
                    <td>
                        @if($s->status === 'diajukan')
                            <span class="status-menunggu">Menunggu</span>
                        @elseif($s->status === 'divalidasi_prodi')
                            <span class="status-divalidasi">Divalidasi</span>
                        @elseif($s->status === 'ditolak')
                            <span class="status-ditolak">Ditolak</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('adminprodi.surat.preview', ['id' => $s->id, 'jenis' => $s->jenis_surat]) }}">
                            Lihat Detail
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center;color:#888;">Tidak ada surat.</td>
                </tr>
            @endforelse
        </table>
        <div class="keterangan-status">
            <b>Keterangan Status:</b>
            <ul>
                <li><b>Menunggu</b> → Belum divalidasi</li>
                <li><b>Divalidasi</b> → Sudah divalidasi, menunggu nomor surat</li>
                <li><b>Ditolak</b> → Dikembalikan ke mahasiswa untuk direvisi</li>
            </ul>
        </div>
    </div>
    @include('components.profil-modal')
    <script>
        // Tanggal hari ini
        (function() {
            const dateEl = document.getElementById('date');
            if (dateEl) {
                const date = new Date();
                const options = { weekday: 'long', day: '2-digit', month: 'long', year: 'numeric' };
                dateEl.textContent = date.toLocaleDateString('id-ID', options);
            }
        })();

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
         window.onclick = function (event) {
             if (profilModal && event.target === profilModal) {
                 profilModal.style.display = 'none';
             }
         }

        const onlyMenungguCheckbox = document.getElementById('onlyMenungguCheckbox');
        const suratTable = document.getElementById('suratTable');
        const allRows = suratTable ? Array.from(suratTable.querySelectorAll('tr:not(:first-child)')) : [];

         function updateSuratRows() {
             let adaYangTampil = false;
             allRows.forEach(row => {
                 const statusCell = row.querySelector('.status-menunggu, .status-divalidasi, .status-ditolak');
                 if (!statusCell) return;
                 if (onlyMenungguCheckbox.checked) {
                     if (statusCell.classList.contains('status-menunggu')) {
                         row.style.display = '';
                         adaYangTampil = true;
                     } else {
                         row.style.display = 'none';
                     }
                 } else {
                     row.style.display = '';
                     adaYangTampil = true;
                 }
             });
            const emptyRow = suratTable ? suratTable.querySelector('tr td[colspan]') : null;
             if (emptyRow) {
                 emptyRow.parentElement.style.display = adaYangTampil ? 'none' : '';
             }
         }

        if (onlyMenungguCheckbox) {
            onlyMenungguCheckbox.addEventListener('change', updateSuratRows);
        }
        window.addEventListener('DOMContentLoaded', updateSuratRows);
     </script>
</body>

</html>