<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Ajukan Proker - ADMIFAST</title>
    <link href="https://fonts.googleapis.com/css?family=Montserrat:700,400" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/hmp.css') }}">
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
        <div class="header-logo">Ajukan Proker HMP</div>
        <div class="header-title"></div>
        <div class="header-date" id="date"></div>
    </div>
    <!-- MAIN CONTENT -->
    <div class="main-content">
        <div class="form-container" style="max-width:520px;margin:auto;">
            <a href="{{ route('hmp.proker.index') }}"
               class="btn-secondary"
               style="margin-bottom:18px;display:inline-block;text-decoration:none;padding:8px 20px;border-radius:7px;background:#eee;color:#c62828;font-weight:700;">
                &larr; Kembali
            </a>
            <h2 style="text-align:center;font-size:1.25em;font-weight:700;margin-bottom:24px;">
                Tambah Program Kerja Baru
            </h2>
            <form method="POST" action="{{ route('hmp.proker.store') }}">
                @csrf

                <div class="form-group">
                    <label for="nama_proker">Nama Proker</label>
                    <input type="text" name="nama_proker" id="nama_proker" required>
                </div>

                <div class="form-group">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea name="deskripsi" id="deskripsi" rows="3" required></textarea>
                </div>

                <div class="form-group">
                    <label for="target_capaian">Target Capaian</label>
                    <textarea name="target_capaian" id="target_capaian" rows="2" required></textarea>
                </div>

                <div class="form-group" style="display:flex;gap:12px;">
                    <div style="flex:1;">
                        <label for="tanggal_mulai">Tanggal Mulai</label>
                        <input type="date" name="tanggal_mulai" id="tanggal_mulai" required>
                    </div>
                    <div style="flex:1;">
                        <label for="tanggal_selesai">Tanggal Selesai</label>
                        <input type="date" name="tanggal_selesai" id="tanggal_selesai" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Sumber Dana</label>
                    <div style="display:flex;gap:24px;align-items:center;">
                        <label>
                            <input type="radio" name="sumber_dana" value="mandiri" required>
                            Mandiri
                        </label>
                        <label>
                            <input type="radio" name="sumber_dana" value="lembaga" required>
                            Lembaga
                        </label>
                    </div>
                </div>

                <div id="input-jumlah-mandiri" style="display:none; margin-bottom:12px;">
                    <label for="jumlah_mandiri">Perkiraan dana yang dibutuhkan: Rp
                        <input type="number" name="jumlah_mandiri" id="jumlah_mandiri" min="0"
                            style="width:140px;display:inline-block;">
                    </label>
                </div>
                <div id="input-jumlah-lembaga" style="display:none; margin-bottom:12px;">
                    <label for="jumlah_lembaga">Perkiraan dana yang dibutuhkan: Rp
                        <input type="number" name="jumlah_lembaga" id="jumlah_lembaga" min="0" max="{{ $sisaLimitLembaga }}"
                            style="width:140px;display:inline-block;">
                        <span id="sisa-limit-label" style="margin-left:12px;color:#1976d2;">
                            Sisa limit: Rp {{ number_format(max(0, $sisaLimitLembaga),0,',','.') }}
                        </span>
                        <span style="color:#888;">(maks: Rp {{ number_format(max(0, $sisaLimitLembaga),0,',','.') }})</span>
                    </label>
                </div>

                <div class="form-actions" style="display:flex;gap:18px;justify-content:center;margin-top:18px;">
                    <button type="submit" name="aksi" value="diajukan">Ajukan</button>
                    <button type="submit" name="aksi" value="draf">Simpan Draf</button>
                </div>
            </form>
            <div
                style="margin-top:24px;background:#fffde7;border-radius:7px;padding:14px 18px;color:#444;">
                <b>Catatan:</b>
                <ul style="margin:8px 0 0 18px;">
                    <li>Semua proker harus disetujui fakultas sebelum kegiatan berjalan.</li>
                    <li>Proposal kegiatan diunggah melalui menu Dokumen.</li>
                </ul>
            </div>
        </div>
    </div>

    {{-- Modal Profil --}}
    @include('components.profil-modal')

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const date = new Date();
            const options = { weekday: 'long', day: '2-digit', month: 'long', year: 'numeric' };
            document.getElementById('date').textContent = date.toLocaleDateString('id-ID', options);
        });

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

        // Sumber dana radio
        document.querySelectorAll('input[name="sumber_dana"]').forEach(function(radio) {
            radio.addEventListener('change', function() {
                var inputLembaga = document.getElementById('input-jumlah-lembaga');
                var inputMandiri = document.getElementById('input-jumlah-mandiri');
                if (this.value === 'lembaga') {
                    inputLembaga.style.display = 'block';
                    inputMandiri.style.display = 'none';
                    document.getElementById('jumlah_mandiri').value = '';
                    // Reset sisa limit label
                    var max = parseInt(document.getElementById('jumlah_lembaga').max);
                    document.getElementById('sisa-limit-label').textContent = 'Sisa limit: Rp ' + max.toLocaleString('id-ID');
                } else if (this.value === 'mandiri') {
                    inputMandiri.style.display = 'block';
                    inputLembaga.style.display = 'none';
                    document.getElementById('jumlah_lembaga').value = '';
                } else {
                    inputLembaga.style.display = 'none';
                    inputMandiri.style.display = 'none';
                    document.getElementById('jumlah_lembaga').value = '';
                    document.getElementById('jumlah_mandiri').value = '';
                }
            });
        });

        document.getElementById('jumlah_lembaga').addEventListener('input', function() {
            var max = parseInt(this.max);
            var val = parseInt(this.value) || 0;
            if (val > max) {
                this.value = max;
                val = max;
            }
            // Update sisa limit
            var sisa = max - val;
            document.getElementById('sisa-limit-label').textContent = 'Sisa limit: Rp ' + sisa.toLocaleString('id-ID');
        });
    </script>
</body>

</html>