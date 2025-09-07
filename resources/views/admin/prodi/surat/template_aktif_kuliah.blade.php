<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Surat Keterangan Masih Kuliah</title>
    <link href="https://fonts.googleapis.com/css?family=Montserrat:700,400" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin_prodi.css') }}">
</head>

<body>
    <!-- NAVBAR -->
    <div class="navbar">
        <span class="brand">ADMIFAST</span>
        <nav class="navbar-nav">
            <a href="{{ route('dashboard.adminprodi') }}" class="navbar-link">Dashboard</a>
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
        <div class="header-logo">Preview Surat</div>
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
                            <a href="mailto:fst@ubhi.ac.id"
                                style="color:#1976d2;text-decoration:underline;">fst@ubhi.ac.id</a>
                            <a href="mailto:fst.ubhi@gmail.com"
                                style="color:#1976d2;text-decoration:underline;">fst.ubhi@gmail.com</a>,
                            Laman: <a href="http://www.fst.ubhi.ac.id"
                                style="color:#1976d2;text-decoration:underline;">www.fst.ubhi.ac.id</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="line"></div>
            <div class="header-custom">
            </div>
            <div class="judul-surat">SURAT KETERANGAN MASIH KULIAH</div>
            <div class="nomor-surat">
                Nomor: <span class="nomor-isi">
                    <span class="nomor-kosong"></span>/SKT/FST/UBhi/<span class="nomor-kosong"></span>/2025
                </span>
            </div>
            <div style="margin-bottom:18px;">
                Yang bertanda tangan di bawah ini:<br>
                <table class="identitas-table">
                    <tr>
                        <td>Nama</td>
                        <td>:</td>
                        <td>Vertika Panggayuh, M.Pd.</td>
                    </tr>
                    <tr>
                        <td>NIP</td>
                        <td>:</td>
                        <td>0715049101</td>
                    </tr>
                    <tr>
                        <td>Jabatan</td>
                        <td>:</td>
                        <td>Dekan Fakultas Sains dan Teknologi</td>
                    </tr>
                </table>
                Dengan ini menerangkan dengan sesungguhnya bahwa, mahasiswa berikut:
                <table class="identitas-table">
                    <tr>
                        <td>Nama</td>
                        <td>:</td>
                        <td>{{ $dataPengajuan['nama'] ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td>Tempat, tanggal lahir</td>
                        <td>:</td>
                        <td>{{ $dataPengajuan['ttl'] ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td>NPM</td>
                        <td>:</td>
                        <td>{{ $dataPengajuan['npm'] ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td>Fakultas</td>
                        <td>:</td>
                        <td>Sains dan Teknologi</td>
                    </tr>
                    <tr>
                        <td>Program Studi</td>
                        <td>:</td>
                        <td>{{ $dataPengajuan['prodi'] ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td>Semester</td>
                        <td>:</td>
                        <td>{{ $dataPengajuan['semester'] ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td>Program</td>
                        <td>:</td>
                        <td>S1</td>
                    </tr>
                    <tr>
                        <td>Tahun akademik</td>
                        <td>:</td>
                        <td>{{ $dataPengajuan['tahun_akademik'] ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td>Alamat</td>
                        <td>:</td>
                        <td>{{ $dataPengajuan['alamat'] ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td>Nama orangtua/wali</td>
                        <td>:</td>
                        <td>{{ $dataPengajuan['nama_orangtua'] ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td>Pekerjaan</td>
                        <td>:</td>
                        <td>{{ $dataPengajuan['pekerjaan'] ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td>Unit Kerja</td>
                        <td>:</td>
                        <td>{{ $dataPengajuan['unit_kerja'] ?? '-' }}</td>
                    </tr>
                </table>
                <div style="margin-top:12px;">
                    Menerangkan bahwa, identitas yang tersebut di atas adalah benar sebagai mahasiswa Universitas
                    Bhinneka PGRI dan masih aktif mengikuti perkuliahan.<br><br>
                    Demikian surat keterangan kami berikan untuk dapat dipergunakan sebagaimana semestinya dan apabila
                    terdapat kekeliruan akan diperbaiki sebagaimana mestinya.
                </div>
            </div>
            <div class="signature">
                Tulungagung,<br>
                <span class="dekan">Dekan Fakultas Sains dan Teknologi</span><br>
                <div class="ttd"></div>
                <span class="nama-dekan">Vertika Panggayuh, M.Pd.</span><br>
                NIDN. 0715049101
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
        const options = { day: '2-digit', month: 'long', year: 'numeric' };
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
        window.onclick = function (event) {
            if (event.target === profilModal) {
                profilModal.style.display = 'none';
            }
        };
    </script>
</body>

</html>