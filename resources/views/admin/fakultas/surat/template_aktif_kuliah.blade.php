<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Surat Keterangan Masih Kuliah</title>
    <link href="https://fonts.googleapis.com/css?family=Montserrat:700,400" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/mahasiswa.css') }}">
    <style>
        body {
            font-family: 'Bookman Old Style', Bookman, serif;
            font-size: 11pt;
            color: #000;
        }
    </style>
</head>

<body>
    <div class="main-content">
        @if(empty($isPdf))
            <div class="surat-box">
        @endif
            <div class="kop">
                <div class="kop-logo-col" style="flex:0 0 70px; text-align:center; padding:0; margin:0 0 0 1cm;">
                    <img src="{{ asset('img/logo-univ.png') }}" alt="Logo Univ"
                        style="width:3cm; height:auto; margin:0;">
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
                    <span>{{ $surat->nomor_surat ?? '________________' }}</span>
                </div>
                <div style="margin-bottom:2px;">
                    <span style="display:inline-block;min-width:80px;">Lampiran</span>
                    <span style="display:inline-block;min-width:10px;">:</span>
                    <span>-</span>
                </div>
                <div>
                    <span style="display:inline-block;min-width:80px;">Hal</span>
                    <span style="display:inline-block;min-width:10px;">:</span>
                    <span>Surat Keterangan Masih Kuliah</span>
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
                Yang bertanda tangan di bawah ini:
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
                Dengan ini menerangkan bahwa mahasiswa berikut:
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
                    Menerangkan bahwa, identitas yang tersebut di atas adalah benar sebagai mahasiswa Universitas Bhinneka PGRI dan masih aktif mengikuti perkuliahan.<br><br>
                    Demikian surat keterangan ini dibuat untuk dapat dipergunakan sebagaimana mestinya.
                </div>
            </div>
            <div class="signature">
                <div style="text-align:right;">
                    <span class="dekan" style="font-weight:bold;">Dekan,</span><br>
                    <div class="ttd"></div>
                    <span class="nama-dekan">Vertika Panggayuh, M.Pd.</span><br>
                    NIDN. 0715049101
                </div>
            </div>
        @if(empty($isPdf))
            </div>
        @endif
    </div>
</body>

</html>