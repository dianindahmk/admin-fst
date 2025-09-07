<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Surat Permohonan Magang</title>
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
            @php
                $mahasiswa = $dataPengajuan['mahasiswa'] ?? [];
            @endphp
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
            <div style="margin:18px 0 0 0; text-align:justify;">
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
            <div style="text-align:justify;">
                Berdasarkan hasil pertimbangan {{ $dataPengajuan['penerima'] ?? '________________' }}, mohon dapat
                memberikan surat balasan. Demikian surat permohonan ini kami buat atas kerjasama yang baik kami ucapkan
                terima kasih.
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

        <!-- PAGE BREAK: Lampiran Daftar Mahasiswa -->
        <div class="page-break" style="page-break-before: always; break-before: page;"></div>
        @if(empty($isPdf))
            <div class="surat-box">
        @endif
            <div class="kop" style="margin-top: 1.5cm;">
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
            <div style="margin-bottom: 8px;">
                Lampiran 1<br>
                Nomor: {{ $surat->nomor_surat ?? '________________' }}<br>
                Hal: Permohonan Melaksanakan Magang/Praktik Industri
            </div>
            @php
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