<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Edit Proker - ADMIFAST</title>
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
        <div class="header-logo">Edit Proker HMP</div>
        <div class="header-title"></div>
        <div class="header-date" id="date"></div>
    </div>
    <!-- MAIN CONTENT -->
    <div class="main-content">
        <div class="form-container" style="max-width:520px;margin:auto;">
            <h2 style="text-align:center;font-size:1.25em;font-weight:700;margin-bottom:24px;">
                Edit Program Kerja
            </h2>
            @if($proker->status === 'ditolak')
                <div class="info-revisi" style="background:#fff3f3;border-left:5px solid #c62828;padding:18px 28px 14px 28px;margin-bottom:28px;max-width:540px;margin-left:auto;margin-right:auto;">
                    <div><b>Status</b> : <span style="color:#c62828;font-weight:700;">Ditolak</span></div>
                    <div><b>Catatan Revisi</b> : {{ $proker->catatan ?? '-' }}</div>
                </div>
            @endif
            <form method="POST" action="{{ route('hmp.proker.update', $proker->id) }}">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="nama_proker">Nama Proker</label>
                    <input type="text" name="nama_proker" id="nama_proker" value="{{ old('nama_proker', $proker->nama_proker) }}" required>
                </div>

                <div class="form-group">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea name="deskripsi" id="deskripsi" rows="3" required>{{ old('deskripsi', $proker->deskripsi) }}</textarea>
                </div>

                <div class="form-group">
                    <label for="target_capaian">Target Capaian</label>
                    <textarea name="target_capaian" id="target_capaian" rows="2" required>{{ old('target_capaian', $proker->target_capaian) }}</textarea>
                </div>

                <div class="form-group" style="display:flex;gap:12px;">
                    <div style="flex:1;">
                        <label for="tanggal_mulai">Tanggal Mulai</label>
                        <input type="date" name="tanggal_mulai" id="tanggal_mulai" value="{{ old('tanggal_mulai', $proker->tanggal_mulai) }}" required>
                    </div>
                    <div style="flex:1;">
                        <label for="tanggal_selesai">Tanggal Selesai</label>
                        <input type="date" name="tanggal_selesai" id="tanggal_selesai" value="{{ old('tanggal_selesai', $proker->tanggal_selesai) }}" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Sumber Dana</label>
                    <div style="display:flex;gap:24px;align-items:center;">
                        <label>
                            <input type="radio" name="sumber_dana" value="mandiri"
                                {{ old('sumber_dana', $proker->sumber_dana) == 'mandiri' ? 'checked' : '' }} required>
                            Mandiri
                        </label>
                        <label>
                            <input type="radio" name="sumber_dana" value="lembaga"
                                {{ old('sumber_dana', $proker->sumber_dana) == 'lembaga' ? 'checked' : '' }} required>
                            Lembaga
                        </label>
                    </div>
                </div>

                <div id="input-jumlah-mandiri" style="display:none; margin-bottom:12px;">
                    <label for="jumlah_mandiri">Perkiraan dana yang dibutuhkan: Rp
                        <input type="number" name="jumlah_mandiri" id="jumlah_mandiri"
                            min="0"
                            value="{{ old('jumlah_mandiri', $proker->jumlah_mandiri) }}"
                            style="width:140px;display:inline-block;">
                    </label>
                </div>
                <div id="input-jumlah-lembaga" style="display:none; margin-bottom:12px;">
                    <label for="jumlah_lembaga">Perkiraan dana yang dibutuhkan: Rp
                        <input type="number" name="jumlah_lembaga" id="jumlah_lembaga"
                            min="0" max="{{ $sisaLimitLembaga + (old('jumlah_lembaga', $proker->jumlah_lembaga) ?? 0) }}"
                            value="{{ old('jumlah_lembaga', $proker->jumlah_lembaga) }}"
                            style="width:140px;display:inline-block;">
                        <span id="sisa-limit-label" style="margin-left:12px;color:#1976d2;">
                            Sisa limit: Rp {{ number_format($sisaLimitLembaga,0,',','.') }}
                        </span>
                        <span style="color:#888;">(maks: Rp {{ number_format($sisaLimitLembaga + (old('jumlah_lembaga', $proker->jumlah_lembaga) ?? 0),0,',','.') }})</span>
                    </label>
                </div>

                <div class="form-actions"
                    style="display:flex;gap:18px;justify-content:center;margin-top:18px;">
                    <button type="submit" class="btn-primary">Update</button>
                    <a href="{{ route('hmp.proker.index') }}"
                        class="btn-secondary"
                        style="text-decoration:none;padding:10px 22px;border-radius:7px;background:#eee;color:#c62828;font-weight:700;">Batal</a>
                </div>
            </form>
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
        };

        // Sumber dana radio
        function toggleDanaInputs() {
            var sumber = document.querySelector('input[name="sumber_dana"]:checked');
            var inputLembaga = document.getElementById('input-jumlah-lembaga');
            var inputMandiri = document.getElementById('input-jumlah-mandiri');
            if (sumber) {
                if (sumber.value === 'lembaga') {
                    inputLembaga.style.display = 'block';
                    inputMandiri.style.display = 'none';
                    document.getElementById('jumlah_mandiri').value = '';
                } else if (sumber.value === 'mandiri') {
                    inputMandiri.style.display = 'block';
                    inputLembaga.style.display = 'none';
                    document.getElementById('jumlah_lembaga').value = '';
                } else {
                    inputLembaga.style.display = 'none';
                    inputMandiri.style.display = 'none';
                    document.getElementById('jumlah_lembaga').value = '';
                    document.getElementById('jumlah_mandiri').value = '';
                }
            }
        }
        document.querySelectorAll('input[name="sumber_dana"]').forEach(function(radio) {
            radio.addEventListener('change', toggleDanaInputs);
        });
        toggleDanaInputs();

        document.getElementById('jumlah_lembaga').addEventListener('input', function() {
            var max = parseInt(this.max);
            var val = parseInt(this.value) || 0;
            if (val > max) {
                this.value = max;
                val = max;
            }
            var sisa = max - val;
            document.getElementById('sisa-limit-label').textContent = 'Sisa limit: Rp ' + sisa.toLocaleString('id-ID');
        });
    </script>
</body>
</html>