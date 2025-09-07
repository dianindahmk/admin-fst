@php
    $dataPengajuan = [];
    if (!empty($surat->data_pengajuan)) {
        if (is_array($surat->data_pengajuan)) {
            $dataPengajuan = $surat->data_pengajuan;
        } elseif (is_string($surat->data_pengajuan)) {
            $decoded = json_decode($surat->data_pengajuan, true);
            if (is_array($decoded)) {
                $dataPengajuan = $decoded;
            }
        }
    }
    $mahasiswaList = $dataPengajuan['mahasiswa'] ?? [];
    $prodiOptions = \App\Models\Prodi::all()->pluck('nama_prodi')->toArray();
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Surat - ADMIFAST</title>
    <link href="https://fonts.googleapis.com/css?family=Montserrat:700,400" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/mahasiswa.css') }}">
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
        <div class="header-logo">Edit Surat</div>
        <div class="header-title"></div>
        <div class="header-date" id="date"></div>
    </div>
    <!-- MAIN CONTENT -->
    <div class="main-content">
        <div class="welcome">
            <h2>Edit Pengajuan Surat</h2>
            <h3>Silakan ubah data pengajuan surat Anda sesuai kebutuhan.</h3>
        </div>
        @if($surat->status === 'ditolak')
        <div class="info-revisi" style="background:#fff3f3;border-left:5px solid #c62828;padding:24px 32px 18px 32px;margin-bottom:32px;max-width:540px;margin-left:auto;margin-right:auto;">
            <div><b>Jenis Surat</b>        : {{ $jenisSuratList[$surat->jenis_surat] ?? $surat->jenis_surat }}</div>
            <div><b>Status</b>             : <span style="color:#c62828;font-weight:700;">Ditolak</span></div>
            <div><b>Tanggal Pengajuan</b>  : {{ \Carbon\Carbon::parse($surat->created_at)->translatedFormat('d F Y') }}</div>
            <div><b>Ditolak oleh</b>       : Admin Prodi {{ $surat->user->prodi->nama_prodi ?? '-' }}</div>
            <div><b>Alasan Penolakan</b>   : {{ $surat->catatan ?? '-' }}</div>
        </div>
        @endif

        <!-- FORM -->
        <form method="POST" action="{{ route('mahasiswa.surat.update', $surat->id) }}" enctype="multipart/form-data" class="form-box"
            id="formPengajuan" style="max-width:540px;margin:0 auto;">
            @csrf
            @method('PUT')

            <label for="jenis_surat">Jenis Surat</label>
            <select name="jenis_surat" id="jenis_surat" onchange="loadFormFields()" required>
                <option value="">-- Pilih Jenis Surat --</option>
                @foreach ($jenisSuratList as $key => $value)
                    <option value="{{ $key }}" {{ $surat->jenis_surat === $key ? 'selected' : '' }}>{{ $value }}</option>
                @endforeach
            </select>

            <div id="form-fields"></div>
            <div id="form-warning" style="display:none;color:#c62828;font-size:0.98em;margin-bottom:10px;text-align:center;">
                Semua field harus diisi.
            </div>
            <div class="form-actions" style="justify-content:center;gap:24px;">
                <button type="submit" name="submit_type" value="submit" class="btn-aksi" id="btnAjukan">
                    Ajukan
                </button>
                <a href="{{ route('mahasiswa.surat.index') }}" class="btn-aksi" style="background:#fff;color:#C62828;border:1.5px solid #C62828;">Batal</a>
            </div>
        </form>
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
        window.onclick = function(event) {
            if (event.target === profilModal) {
                profilModal.style.display = 'none';
            }
        };

        // Prodi options
        const prodiOptions = `{!! 
            \App\Models\Prodi::all()->map(function ($p) {
                return '<option value="' . $p->nama_prodi . '">' . $p->nama_prodi . '</option>';
            })->implode('') 
        !!}`;

        const dataPengajuan = @json($dataPengajuan);

        function loadFormFields() {
            const jenis = document.getElementById('jenis_surat').value;
            const formFields = document.getElementById('form-fields');
            let html = '';

            const common = `
                <label>Nama</label><input type="text" name="data_pengajuan[nama]" value="{{ Auth::user()->name }}" readonly>
                <label>NPM</label><input type="text" name="data_pengajuan[npm]" value="{{ Auth::user()->npm }}" readonly>
                <label>Prodi</label><input type="text" name="data_pengajuan[prodi]" value="{{ Auth::user()->prodi->nama_prodi ?? '-' }}" readonly>
            `;

            if (jenis === 'aktif_kuliah') {
                html = common + `
                    <label>Tempat, Tanggal Lahir</label><input type="text" name="data_pengajuan[ttl]" required value="${dataPengajuan.ttl ?? ''}">
                    <label>Semester</label><input type="text" name="data_pengajuan[semester]" required value="${dataPengajuan.semester ?? ''}">
                    <label>Tahun Akademik</label><input type="text" name="data_pengajuan[tahun_akademik]" required value="${dataPengajuan.tahun_akademik ?? ''}">
                    <label>Alamat</label><input type="text" name="data_pengajuan[alamat]" required value="${dataPengajuan.alamat ?? ''}">
                    <label>Nama Orangtua/Wali</label><input type="text" name="data_pengajuan[nama_orangtua]" required value="${dataPengajuan.nama_orangtua ?? ''}">
                    <label>Pekerjaan</label><input type="text" name="data_pengajuan[pekerjaan]" required value="${dataPengajuan.pekerjaan ?? ''}">
                    <label>Unit Kerja</label><input type="text" name="data_pengajuan[unit_kerja]" required value="${dataPengajuan.unit_kerja ?? ''}">
                `;
            } else if (jenis === 'observasi_penelitian') {
                html = `
                    <label>Penerima Surat</label>
                    <input type="text" name="data_pengajuan[penerima]" required placeholder="Contoh: Pimpinan, Kepala, Kepala Bagian, Direktur, Divisi dll" value="${dataPengajuan.penerima ?? ''}">
                    <label>Nama</label><input type="text" name="data_pengajuan[nama]" value="{{ Auth::user()->name }}" readonly>
                    <label>NPM</label><input type="text" name="data_pengajuan[npm]" value="{{ Auth::user()->npm }}" readonly>
                    <label>Prodi</label><input type="text" name="data_pengajuan[prodi]" value="{{ Auth::user()->prodi->nama_prodi ?? '-' }}" readonly>
                    <label>Tanggal Observasi</label><input type="date" name="data_pengajuan[tanggal]" required value="${dataPengajuan.tanggal ?? ''}">
                `;
            } else if (jenis === 'observasi_magang') {
                let mahasiswaHTML = '';
                if (Array.isArray(dataPengajuan.mahasiswa)) {
                    dataPengajuan.mahasiswa.forEach(function (m, idx) {
                        mahasiswaHTML += `
                            <div class="mahasiswa-row">
                                <input type="text" name="data_pengajuan[mahasiswa][${idx}][nama]" placeholder="Nama Mahasiswa" required value="${m.nama ?? ''}">
                                <input type="text" name="data_pengajuan[mahasiswa][${idx}][npm]" placeholder="NPM" required value="${m.npm ?? ''}">
                                <select name="data_pengajuan[mahasiswa][${idx}][prodi]" required>
                                    <option value="">-- Pilih Program Studi --</option>
                                    ${prodiOptions.replace(`value="${m.prodi ?? ''}"`, `value="${m.prodi ?? ''}" selected`)}
                                </select>
                                <button type="button" class="remove-row btn-aksi" style="background:#ffcdd2;color:#c62828;">Hapus</button>
                            </div>
                        `;
                    });
                } else {
                    mahasiswaHTML = `
                        <div class="mahasiswa-row">
                            <input type="text" name="data_pengajuan[mahasiswa][0][nama]" placeholder="Nama Mahasiswa" required>
                            <input type="text" name="data_pengajuan[mahasiswa][0][npm]" placeholder="NPM" required>
                            <select name="data_pengajuan[mahasiswa][0][prodi]" required>
                                <option value="">-- Pilih Program Studi --</option>
                                ${prodiOptions}
                            </select>
                            <button type="button" class="remove-row btn-aksi" style="background:#ffcdd2;color:#c62828;">Hapus</button>
                        </div>
                    `;
                }
                html = `
                    <label>Penerima Surat</label>
                    <input type="text" name="data_pengajuan[penerima]" required placeholder="Contoh: Pimpinan, Kepala, Kepala Bagian, Direktur, Divisi dll" value="${dataPengajuan.penerima ?? ''}">
                    <label>Daftar Mahasiswa</label>
                    <div id="mahasiswa-list">
                        ${mahasiswaHTML}
                    </div>
                    <button type="button" id="add-mahasiswa" class="btn-aksi" style="margin-bottom:16px;background:#E3F2FD;color:#1976d2;">+ Tambah Mahasiswa</button>
                    <label>Tanggal Observasi</label><input type="date" name="data_pengajuan[tanggal]" required value="${dataPengajuan.tanggal ?? ''}">
                `;
            } else if (jenis === 'permohonan_magang') {
                let mahasiswaHTML = '';
                if (Array.isArray(dataPengajuan.mahasiswa)) {
                    dataPengajuan.mahasiswa.forEach(function (m, idx) {
                        mahasiswaHTML += `
                            <div class="mahasiswa-row">
                                <input type="text" name="data_pengajuan[mahasiswa][${idx}][nama]" placeholder="Nama Mahasiswa" required value="${m.nama ?? ''}">
                                <input type="text" name="data_pengajuan[mahasiswa][${idx}][npm]" placeholder="NPM" required value="${m.npm ?? ''}">
                                <select name="data_pengajuan[mahasiswa][${idx}][prodi]" required>
                                    <option value="">-- Pilih Program Studi --</option>
                                    ${prodiOptions.replace(`value="${m.prodi ?? ''}"`, `value="${m.prodi ?? ''}" selected`)}
                                </select>
                                <button type="button" class="remove-row btn-aksi" style="background:#ffcdd2;color:#c62828;">Hapus</button>
                            </div>
                        `;
                    });
                } else {
                    mahasiswaHTML = `
                        <div class="mahasiswa-row">
                            <input type="text" name="data_pengajuan[mahasiswa][0][nama]" placeholder="Nama Mahasiswa" required>
                            <input type="text" name="data_pengajuan[mahasiswa][0][npm]" placeholder="NPM" required>
                            <select name="data_pengajuan[mahasiswa][0][prodi]" required>
                                <option value="">-- Pilih Program Studi --</option>
                                ${prodiOptions}
                            </select>
                            <button type="button" class="remove-row btn-aksi" style="background:#ffcdd2;color:#c62828;">Hapus</button>
                        </div>
                    `;
                }
                html = `
                    <label>Penerima Surat</label>
                    <input type="text" name="data_pengajuan[penerima]" required placeholder="Contoh: Kepala HRD, Manajer, Pimpinan, Kepala Bagian, Direktur, Divisi, dll" value="${dataPengajuan.penerima ?? ''}">
                    <label>Tempat Magang</label>
                    <input type="text" name="data_pengajuan[tempat]" required placeholder="Contoh: PT. Maju Jaya Abadi" value="${dataPengajuan.tempat ?? ''}">
                    <label>Tanggal Mulai</label>
                    <input type="date" name="data_pengajuan[tanggal_mulai]" required value="${dataPengajuan.tanggal_mulai ?? ''}">
                    <label>Tanggal Selesai</label>
                    <input type="date" name="data_pengajuan[tanggal_selesai]" required value="${dataPengajuan.tanggal_selesai ?? ''}">
                    <label>Daftar Mahasiswa</label>
                    <div id="mahasiswa-list">
                        ${mahasiswaHTML}
                    </div>
                    <button type="button" id="add-mahasiswa" class="btn-aksi" style="margin-bottom:16px;background:#E3F2FD;color:#1976d2;">+ Tambah Mahasiswa</button>
                `;
            } else if (jenis === 'survey_penelitian') {
                let mahasiswaHTML = '';
                if (Array.isArray(dataPengajuan.mahasiswa)) {
                    dataPengajuan.mahasiswa.forEach(function (m, idx) {
                        mahasiswaHTML += `
                            <div class="mahasiswa-row">
                                <input type="text" name="data_pengajuan[mahasiswa][${idx}][nama]" placeholder="Nama Mahasiswa" required value="${m.nama ?? ''}">
                                <input type="text" name="data_pengajuan[mahasiswa][${idx}][npm]" placeholder="NPM" required value="${m.npm ?? ''}">
                                <select name="data_pengajuan[mahasiswa][${idx}][prodi]" required>
                                    <option value="">-- Pilih Program Studi --</option>
                                    ${prodiOptions.replace(`value="${m.prodi ?? ''}"`, `value="${m.prodi ?? ''}" selected`)}
                                </select>
                                <button type="button" class="remove-row btn-aksi" style="background:#ffcdd2;color:#c62828;">Hapus</button>
                            </div>
                        `;
                    });
                } else {
                    mahasiswaHTML = `
                        <div class="mahasiswa-row">
                            <input type="text" name="data_pengajuan[mahasiswa][0][nama]" placeholder="Nama Mahasiswa" required>
                            <input type="text" name="data_pengajuan[mahasiswa][0][npm]" placeholder="NPM" required>
                            <select name="data_pengajuan[mahasiswa][0][prodi]" required>
                                <option value="">-- Pilih Program Studi --</option>
                                ${prodiOptions}
                            </select>
                            <button type="button" class="remove-row btn-aksi" style="background:#ffcdd2;color:#c62828;">Hapus</button>
                        </div>
                    `;
                }
                html = `
                    <label>Penerima Surat</label>
                    <input type="text" name="data_pengajuan[penerima]" required placeholder="Contoh: Pimpinan, Kepala, Kepala Bagian, Direktur, Divisi dll" value="${dataPengajuan.penerima ?? ''}">
                    <label>Nama Mata Kuliah</label><input type="text" name="data_pengajuan[mata_kuliah]" required value="${dataPengajuan.mata_kuliah ?? ''}">
                    <label>Tanggal</label><input type="date" name="data_pengajuan[tanggal]" required value="${dataPengajuan.tanggal ?? ''}">
                    <label>Daftar Mahasiswa</label>
                    <div id="mahasiswa-list">
                        ${mahasiswaHTML}
                    </div>
                    <button type="button" id="add-mahasiswa" class="btn-aksi" style="margin-bottom:16px;background:#E3F2FD;color:#1976d2;">+ Tambah Mahasiswa</button>
                `;
            }

            formFields.innerHTML = html;
            checkFormFilled();
            updateRemoveButtons();
        }

        function checkFormFilled() {
            const form = document.getElementById('formPengajuan');
            const requiredFields = form.querySelectorAll('select[required], input[required], textarea[required]');
            let allFilled = true;
            requiredFields.forEach(field => {
                if (field.offsetParent !== null && field.value.trim() === '') {
                    allFilled = false;
                }
            });
            document.getElementById('btnAjukan').disabled = !allFilled;
        }

        document.addEventListener('input', function (e) {
            checkFormFilled();
        });

        document.getElementById('jenis_surat').addEventListener('change', function () {
            setTimeout(checkFormFilled, 100);
        });

        window.onload = function () {
            loadFormFields();
            checkFormFilled();
        };

        document.addEventListener('click', function (e) {
            if (e.target && e.target.id === 'add-mahasiswa') {
                const list = document.getElementById('mahasiswa-list');
                const idx = list.querySelectorAll('.mahasiswa-row').length;
                const row = document.createElement('div');
                row.className = 'mahasiswa-row';
                row.innerHTML = `
                    <input type="text" name="data_pengajuan[mahasiswa][${idx}][nama]" placeholder="Nama Mahasiswa" required>
                    <input type="text" name="data_pengajuan[mahasiswa][${idx}][npm]" placeholder="NPM" required>
                    <select name="data_pengajuan[mahasiswa][${idx}][prodi]" required>
                        <option value="">-- Pilih Program Studi --</option>
                        ${prodiOptions}
                    </select>
                    <button type="button" class="remove-row btn-aksi" style="background:#ffcdd2;color:#c62828;">Hapus</button>
                `;
                row.querySelector('.remove-row').onclick = function () {
                    row.remove();
                    updateRemoveButtons();
                    checkFormFilled();
                };
                list.appendChild(row);
                updateRemoveButtons();
                checkFormFilled();
            }
            if (e.target && e.target.classList.contains('remove-row')) {
                e.target.parentElement.remove();
                updateRemoveButtons();
                checkFormFilled();
            }
        });

        function updateRemoveButtons() {
            const rows = document.querySelectorAll('.mahasiswa-row');
            rows.forEach((row, i) => {
                const btn = row.querySelector('.remove-row');
                btn.style.display = rows.length > 1 ? 'inline-block' : 'none';
            });
        }

        document.getElementById('formPengajuan').addEventListener('submit', function(e) {
            const submitType = document.activeElement.value;
            if (submitType === 'submit') {
                const requiredFields = this.querySelectorAll('select[required], input[required], textarea[required]');
                let allFilled = true;
                requiredFields.forEach(field => {
                    if (field.offsetParent !== null && field.value.trim() === '') {
                        allFilled = false;
                    }
                });
                if (!allFilled) {
                    e.preventDefault();
                    const warning = document.getElementById('form-warning');
                    warning.style.display = 'block';
                    setTimeout(() => {
                        warning.style.display = 'none';
                    }, 2000);
                    window.scrollTo({ top: warning.offsetTop - 80, behavior: 'smooth' });
                }
            }
        });
    </script>
</body>
</html>