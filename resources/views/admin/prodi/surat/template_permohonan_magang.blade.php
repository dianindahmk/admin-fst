<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Permohonan Magang</title>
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
        <div class="header-logo">Validasi Surat Mahasiswa</div>
        <div class="header-title"></div>
        <div class="header-date" id="date"></div>
    </div>
    <!-- MAIN CONTENT -->
    <div class="main-content">
        <!-- HALAMAN 1: SURAT PERMOHONAN -->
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
                    {{ isset($surat->created_at) ? \Carbon\Carbon::parse($surat->created_at)->translatedFormat('d F Y') : '________' }}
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
                    <span>1</span>
                </div>
                <div>
                    <span style="display:inline-block;min-width:80px;">Hal</span>
                    <span style="display:inline-block;min-width:10px;">:</span>
                    <span>Permohonan Melaksanakan Magang/Praktik Industri</span>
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
                Dalam rangka memenuhi kewajiban kurikulum dan peningkatan keterampilan mahasiswa, kami Fakultas Sains
                dan Teknologi Universitas Bhinneka PGRI, mengajukan permohonan kepada Bapak/Ibu agar mengizinkan
                mahasiswa <b>(daftar terlampir)</b> untuk melaksanakan kegiatan Magang/Praktik Industri yang akan
                dilaksanakan pada:
            </div>
            <div style="margin:16px 0 16px 0;">
                <div>
                    <span style="display:inline-block;min-width:80px;">Tanggal</span>
                    <span style="display:inline-block;min-width:10px;">:</span>
                    <span>
                        @if(isset($dataPengajuan['tanggal_mulai']) && isset($dataPengajuan['tanggal_selesai']))
                            {{ \Carbon\Carbon::parse($dataPengajuan['tanggal_mulai'])->translatedFormat('d F Y') }}
                            -
                            {{ \Carbon\Carbon::parse($dataPengajuan['tanggal_selesai'])->translatedFormat('d F Y') }}
                        @else
                            ________ - ________
                        @endif
                    </span>
                </div>
                <div>
                    <span style="display:inline-block;min-width:80px;">Tempat</span>
                    <span style="display:inline-block;min-width:10px;">:</span>
                    <span>{{ $dataPengajuan['tempat'] ?? '____________' }}</span>
                </div>
            </div>
            <div>
                Berdasarkan hasil pertimbangan {{ $dataPengajuan['penerima'] ?? '________________' }}, mohon dapat
                memberikan surat balasan. Demikian surat permohonan ini kami buat atas kerjasama yang baik kami ucapkan
                terima kasih.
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
        <div class="page-break"></div>
        <!-- HALAMAN 2: LAMPIRAN DAFTAR MAHASISWA -->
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
            <div style="margin-bottom: 8px;">
                Lampiran 1<br>
                Nomor: <span class="nomor-kosong"></span>/SPm/FST/Ubhi/<span class="nomor-kosong"></span>/2025<br>
                Hal: Permohonan Melaksanakan Magang/Praktik Industri
            </div>
            @php
                $mahasiswa = $dataPengajuan['mahasiswa'] ?? [];
                $jumlah = count($mahasiswa) > 0 ? count($mahasiswa) : 2;
            @endphp
            @for($i = 0; $i < $jumlah; $i++)
                <div style="margin-bottom: 18px;">
                    <div>
                        <span style="font-weight:normal;">{{ $i + 1 }}.</span>
                        <span style="display:inline-block;min-width:70px;">Nama</span>
                        <span style="display:inline-block;min-width:10px;">:</span>
                        <span>{{ $mahasiswa[$i]['nama'] ?? '________' }}</span>
                    </div>
                    <div style="padding-left: 19px;">
                        <span style="display:inline-block;min-width:70px;">NPM</span>
                        <span style="display:inline-block;min-width:10px;">:</span>
                        <span>{{ $mahasiswa[$i]['npm'] ?? '________' }}</span>
                    </div>
                    <div style="padding-left: 19px;">
                        <span style="display:inline-block;min-width:70px;">Prodi</span>
                        <span style="display:inline-block;min-width:10px;">:</span>
                        <span>{{ $mahasiswa[$i]['prodi'] ?? '________' }}</span>
                    </div>
                    <div style="padding-left: 19px;">
                        <span style="display:inline-block;min-width:70px;">Fakultas</span>
                        <span style="display:inline-block;min-width:10px;">:</span>
                        <span>Sains dan Teknologi</span>
                    </div>
                </div>
            @endfor
            <div class="signature">
                <div style="text-align:right;">
                    <span class="dekan">Dekan,</span><br>
                    <div class="ttd"></div>
                    <span class="nama-dekan">Vertika Panggayuh, M.Pd.</span><br>
                    NIDN. 0715049101
                </div>
            </div>
        </div>

        <!-- STATUS -->
        <div class="admin-prodi-status-box">
            <b>Status Saat Ini:</b><br>
            Status: <b>
                @if($surat->status === 'diajukan')
                    Menunggu Validasi Prodi
                @elseif($surat->status === 'divalidasi')
                    Divalidasi
                @elseif($surat->status === 'ditolak')
                    Ditolak
                @else
                    {{ ucwords(str_replace('_', ' ', $surat->status)) }}
                @endif
            </b>
        </div>
        <!-- AKSI -->
        <div class="admin-prodi-aksi-box">
            <b>Aksi Validasi:</b><br>
            @if($surat->status === 'diajukan')
                <form action="{{ route('adminprodi.surat.validasi', $surat->id) }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn-validasi">Validasi Surat Ini</button>
                </form>
                <button type="button" class="btn-tolak"
                    onclick="document.getElementById('catatan-form').style.display='block'">Tolak & Kirim Catatan
                    Revisi</button>
                <form id="catatan-form" action="{{ route('adminprodi.surat.tolak', $surat->id) }}" method="POST"
                    style="display:none;">
                    @csrf
                    <label>Tambahkan Catatan (jika ditolak):</label>
                    <textarea name="catatan">{{ old('catatan') }}</textarea>
                    <button type="submit" class="btn-tolak" style="background:#C62828;color:#fff;">Kirim Catatan
                        Revisi</button>
                </form>
            @else
                <span style="color:#888;">Aksi sudah dilakukan. Tidak dapat memproses ulang.</span>
            @endif

            <div style="text-align:center; margin-top:24px;">
                <a href="{{ route('adminprodi.surat.index') }}" class="btn-back">
                    &larr; Kembali ke Daftar Surat
                </a>
            </div>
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