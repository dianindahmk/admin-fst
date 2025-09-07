<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Surat Saya - ADMIFAST</title>
    <link href="https://fonts.googleapis.com/css?family=Montserrat:700,400" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/mahasiswa.css') }}">
</head>
<body>
    <!-- NAVBAR -->
    <div class="navbar">
        <span class="brand">ADMIFAST</span>
        <nav class="navbar-nav">
            <a href="{{ route('dashboard') }}" class="navbar-link{{ request()->routeIs('dashboard') ? ' active' : '' }}">Dashboard</a>
            <a href="{{ route('mahasiswa.surat.create') }}" class="navbar-link{{ request()->routeIs('mahasiswa.surat.create') ? ' active' : '' }}">Ajukan Surat</a>
            <a href="{{ route('mahasiswa.surat.index') }}" class="navbar-link{{ request()->routeIs('mahasiswa.surat.index') ? ' active' : '' }}">Daftar Surat</a>
            <div class="navbar-profile-wrapper">
                <button class="navbar-profile" id="userDropdownBtn" title="Profil">
                    {{ explode(' ', Auth::user()->name)[0] }}
                </button>
            </div>
        </nav>
    </div>
    <!-- HEADER ROW -->
    <div class="header-row">
        <div class="header-logo">Daftar Surat Saya</div>
        <div class="header-title"></div>
        <div class="header-date" id="date"></div>
    </div>
    <!-- MAIN CONTENT -->
    <div class="main-content">
        <div class="surat-search-bar">
            <input type="text" id="searchInput" placeholder="Cari" style="width:320px;padding:10px 16px;border:2px solid #c62828;border-radius:6px;font-size:1.08em;background:#fff;color:#c62828;font-weight:500;">
        </div>
        @php
            function formatStatus($status)
            {
                return ucwords(str_replace(['_', '-'], [' ', ' '], strtolower($status)));
            }
        @endphp
        <table class="status-table" id="suratTable">
            <tr>
                <th>Jenis Surat</th>
                <th>Tanggal Ajuan</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
            @forelse($surats as $surat)
                <tr>
                    <td>{{ $jenisSuratList[$surat->jenis_surat] ?? $surat->jenis_surat }}</td>
                    <td>{{ \Carbon\Carbon::parse($surat->created_at)->translatedFormat('d M Y') }}</td>
                    <td>
                        @php
                            $status = strtolower($surat->status ?? '');
                            $badgeClass = 'badge-validasi';
                            $badgeText = $surat->status ?? '-';
                            if ($status === 'sudah diterbitkan' || $status === 'selesai') {
                                $badgeClass = 'badge-selesai';
                            } elseif ($status === 'menunggu nomor surat' || $status === 'menunggu' || $status === 'diajukan') {
                                $badgeClass = 'badge-menunggu';
                            } elseif ($status === 'divalidasi prodi') {
                                $badgeClass = 'badge-selesai';
                            } elseif ($status === 'ditolak' || $status === 'error') {
                                $badgeClass = 'badge-ditolak';
                            }
                        @endphp
                        <span class="badge {{ $badgeClass }}">{{ formatStatus($badgeText) }}</span>
                    </td>
                    <td class="aksi-cell">
                        @if($surat->status === 'draf')
                            <div class="aksi-draf-group">
                                <a href="{{ route('mahasiswa.surat.edit', $surat->id) }}" class="surat-action-btn">Edit</a>
                                <form action="{{ route('mahasiswa.surat.destroy', $surat->id) }}" method="POST" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="surat-action-btn">Hapus</button>
                                </form>
                            </div>
                        @elseif($surat->status === 'ditolak')
                            <a href="{{ route('mahasiswa.surat.edit', $surat->id) }}" class="surat-action-btn" style="background:#fff;color:#c62828;border:1.5px solid #c62828;">Revisi</a>
                            <a href="{{ route('mahasiswa.surat.preview', ['jenis' => $surat->jenis_surat, 'id' => $surat->id]) }}" class="surat-action-btn">Lihat Detail</a>
                        @else
                            <a href="{{ route('surat.preview', ['jenis' => $surat->jenis_surat, 'id' => $surat->id]) }}" class="surat-action-btn">Lihat Detail</a>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align:center;color:#616161;">Belum ada surat.</td>
                </tr>
            @endforelse
        </table>
        <div class="surat-pagination" id="pagination">
            <button class="page-link" id="prevPage">&#60;</button>
            <span class="page-link active" id="currentPage">1</span>
            <button class="page-link" id="nextPage">&#62;</button>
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

        // PAGINATION LOGIC
        const rows = Array.from(document.querySelectorAll('#suratTable tr:not(:first-child)'));
        const rowsPerPage = 10;
        let currentPage = 1;
        let filteredRows = rows;

        function showPage(page) {
            const totalPages = Math.ceil(filteredRows.length / rowsPerPage) || 1;
            if (page < 1) page = 1;
            if (page > totalPages) page = totalPages;
            currentPage = page;

            filteredRows.forEach((row, i) => {
                row.style.display = (i >= (page - 1) * rowsPerPage && i < page * rowsPerPage) ? '' : 'none';
            });

            document.getElementById('currentPage').textContent = page;
            document.getElementById('prevPage').disabled = page === 1;
            document.getElementById('nextPage').disabled = page === totalPages;
        }

        document.getElementById('prevPage').onclick = function() {
            showPage(currentPage - 1);
        };
        document.getElementById('nextPage').onclick = function() {
            showPage(currentPage + 1);
        };

        // Real-time search filter + pagination
        document.getElementById('searchInput').addEventListener('keyup', function() {
            let filter = this.value.toLowerCase();
            filteredRows = rows.filter(function(row) {
                let text = row.textContent.toLowerCase();
                let visible = text.includes(filter);
                row.style.display = visible ? '' : 'none';
                return visible;
            });
            // Reset pagination to first page after search
            showPage(1);
        });

        // Inisialisasi tampilan awal
        showPage(1);
    </script>
</body>
</html>
