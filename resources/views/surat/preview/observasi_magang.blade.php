<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Surat Permohonan Mengadakan Survey Magang</title>
    <link href="https://fonts.googleapis.com/css?family=Montserrat:700,400" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin_prodi.css') }}">
</head>

<body>
    <!-- NAVBAR -->
    <div class="navbar">
        <span class="brand">ADMIFAST</span>
        <nav class="navbar-nav" style="margin-left:auto;">
            <a href="{{ route('dashboard') }}" class="navbar-link">Dashboard</a>
            <a href="{{ route('mahasiswa.surat.create') }}" class="navbar-link">Ajukan Surat</a>
            <a href="{{ route('mahasiswa.surat.index') }}" class="navbar-link">Daftar Surat</a>
            <div class="navbar-profile-wrapper">
                <button class="navbar-profile" id="userDropdownBtn" title="Profil">
                    {{ explode(' ', Auth::user()->name)[0] }}
                </button>
            </div>
        </nav>
    </div>
    <!-- HEADER ROW -->
    <div class="header-row">
        <div class="header-logo">Surat Permohonan Mengadakan Survey Magang</div>
        <div class="header-title"></div>
        <div class="header-date" id="date"></div>
    </div>
    <!-- MAIN CONTENT -->
    <div class="main-content">
        <div class="surat-box">
            <div class="kop">
                <div style="flex:0 0 90px; text-align:center;">
                    <img src="{{ asset('img/logo-univ.png') }}" alt="Logo Univ">
                </div>
                <div class="kop-kanan">
                    <div class="yayasan">
                        YAYASAN PEMBINA LEMBAGA PENDIDIKAN PERGURUAN TINGGI<br>
                        PERSATUAN GURU REPUBLIK INDONESIA (PGRI) TULUNGAGUNG
                    </div>
                    <div class="title-ubhi">
                        UNIVERSITAS BHINNEKA PGRI
                    </div>
                    <div class="title-fst">
                        FAKULTAS SAINS DAN TEKNOLOGI
                    </div>
                    <div class="kop-kontak">
                        <div class="alamat">
                            Jalan Mayor Sujadi Timur Nomor 7 Tulungagung, Kode Pos: 66221
                        </div>
                        <div class="kontak">
                            Telepon: (0355) 321426, Surel:
                            <a href="mailto:fst.ubhi@gmail.com"
                                style="color:#1976d2;text-decoration:underline;">fst.ubhi@gmail.com</a>,
                            Laman: <a href="http://www.fst.ubhi.ac.id"
                                style="color:#1976d2;text-decoration:underline;">www.fst.ubhi.ac.id</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="line"></div>
            <div style="display: flex; justify-content: flex-end; margin-bottom: 12px;">
                <div style="text-align: right; min-width: 320px;">
                    Tulungagung,
                    {{ isset($surat->created_at) ? \Carbon\Carbon::parse($surat->created_at)->translatedFormat('d F Y') : '________________' }}
                </div>
            </div>
            <div>
                <div style="margin-bottom:2px;">
                    <span style="display:inline-block;min-width:80px;">Nomor</span>
                    <span style="display:inline-block;min-width:10px;">:</span>
                    <span>
                        <span class="nomor-kosong"></span>/SPm/FST/Ubhi/<span class="nomor-kosong"></span>/2025
                    </span>
                </div>
                <div style="margin-bottom:2px;">
                    <span style="display:inline-block;min-width:80px;">Lampiran</span>
                    <span style="display:inline-block;min-width:10px;">:</span>
                    <span>-</span>
                </div>
                <div>
                    <span style="display:inline-block;min-width:80px;">Hal</span>
                    <span style="display:inline-block;min-width:10px;">:</span>
                    <span>Permohonan Mengadakan Survey Magang</span>
                </div>
            </div>
            <div style="margin:18px 0 0 0;">
                Kepada Yth.<br>
                {{ $dataPengajuan['penerima'] ?? '________________' }}<br>
                di Tempat
            </div>
            <div style="margin:18px 0 0 0;">
                Dengan hormat,
            </div>
            <div style="margin:18px 0 0 0;">
                Dalam rangka menyelesaikan studi di Universitas Bhinneka PGRI, maka setiap mahasiswa diwajibkan untuk
                melaksanakan Magang sebagai salah satu syarat menyelesaikan Program Sarjana. Dengan ini mohon Bapak/Ibu
                untuk mengijinkan kepada:
            </div>
            <table class="mahasiswa-table" style="margin-top:18px;">
                <tr>
                    <th style="width:32px;">No</th>
                    <th style="width:180px;">Nama</th>
                    <th style="width:110px;">NPM</th>
                    <th>Program Studi</th>
                </tr>
                @php
                    $mahasiswa = $dataPengajuan['mahasiswa'] ?? [];
                @endphp
                @forelse($mahasiswa as $i => $mhs)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $mhs['nama'] ?? '' }}</td>
                        <td>{{ $mhs['npm'] ?? '' }}</td>
                        <td>{{ $mhs['prodi'] ?? '' }}</td>
                    </tr>
                @empty
                    @for($i = 1; $i <= 4; $i++)
                        <tr>
                            <td>{{ $i }}</td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                    @endfor
                @endforelse
            </table>
            <div style="margin:18px 0 0 0;">
                Untuk melaksanakan survey/observasi awal kegiatan magang mahasiswa tersebut diatas pada tanggal
                <span>
                    @if(isset($dataPengajuan['tanggal']))
                        {{ \Carbon\Carbon::parse($dataPengajuan['tanggal'])->translatedFormat('d F Y') }}.
                    @else
                        __________________
                    @endif
                </span>
                Berdasarkan hasil pertimbangan {{ $dataPengajuan['penerima'] ?? '________' }}, mohon dapat memberikan
                surat balasan. Demikian surat permohonan ini kami buat atas kerjasama yang baik kami ucapkan
                terimakasih.
            </div>
            <div class="signature">
                <div style="text-align:right;">
                    <span class="dekan">Dekan,</span><br>
                    <div class="ttd"></div>
                    <span class="nama-dekan">Vertika Panggayuh, M.Pd.</span><br>
                    NIDN. 0715049101
                </div>
            </div>
        </div>
        <div style="text-align:center;">
            <a href="{{ route('mahasiswa.surat.index') }}" class="btn-back">
                &larr; Kembali ke Daftar Surat
            </a>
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
    </script>
</body>

</html>