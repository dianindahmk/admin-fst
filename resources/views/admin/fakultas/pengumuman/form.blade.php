<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ isset($pengumuman) ? 'Edit' : 'Tambah' }} Pengumuman</title>
    <link href="https://fonts.googleapis.com/css?family=Montserrat:700,400" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
</head>
<body>
    <!-- NAVBAR -->
    <div class="navbar">
        <span class="brand">ADMIFAST</span>
        <nav class="navbar-nav">
            <a href="{{ route('admin.fakultas.dashboard') }}" class="navbar-link">Dashboard</a>
            <a href="{{ route('admin.fakultas.surat.index') }}" class="navbar-link">Surat</a>
            <a href="{{ route('admin.fakultas.proposal.index') }}" class="navbar-link">HMP</a>
            <a href="{{ route('admin.fakultas.anggaran') }}" class="navbar-link">Anggaran</a>
            <a href="{{ route('admin.fakultas.pengumuman') }}" class="navbar-link active">Pengumuman</a>
            <a href="{{ route('admin.fakultas.akun.index') }}" class="navbar-link">Akun</a>
            <div class="navbar-profile-wrapper">
                <button class="navbar-profile" id="userDropdownBtn" type="button" title="Profil">
                    {{ explode(' ', Auth::user()->name)[0] }}
                    <span class="navbar-caret">&#9660;</span>
                </button>
                <div id="userDropdownMenu" class="dropdown">
                    <a href="{{ route('profile.edit') }}">Profil</a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit">Logout</button>
                    </form>
                </div>
            </div>
        </nav>
    </div>
    <!-- HEADER ROW -->
    <div class="header-row">
        <div class="header-logo">{{ isset($pengumuman) ? 'Edit' : 'Tambah' }} Pengumuman Baru</div>
        <div class="header-title"></div>
        <div class="header-date" id="date"></div>
    </div>
    <!-- MAIN CONTENT -->
    <div class="main-content">
        <form action="{{ isset($pengumuman) ? route('admin.fakultas.pengumuman.update', $pengumuman->id) : route('admin.fakultas.pengumuman.store') }}" method="POST">
            @csrf
            @if(isset($pengumuman))
                @method('PUT')
            @endif
            <div style="margin-bottom:18px;">
                <label style="font-weight:700;color:#C62828;">Judul Pengumuman:</label><br>
                <input type="text" name="judul" value="{{ old('judul', $pengumuman->judul ?? '') }}" required style="width:100%;padding:10px 14px;font-size:1.1em;border:1.5px solid #c62828;border-radius:6px;margin-top:6px;">
            </div>
            <div style="margin-bottom:18px;">
                <label style="font-weight:700;color:#C62828;">Isi Pengumuman:</label><br>
                <textarea name="isi" rows="7" required style="width:100%;padding:12px 14px;font-size:1.1em;border:1.5px solid #c62828;border-radius:6px;margin-top:6px;">{{ old('isi', $pengumuman->isi ?? '') }}</textarea>
            </div>
            <div style="margin-bottom:18px;">
                <label style="font-weight:700;color:#C62828;">Status:</label><br>
                <label style="margin-right:18px;">
                    <input type="radio" name="status" value="tampil" {{ old('status', $pengumuman->status ?? 'tampil') == 'tampil' ? 'checked' : '' }}>
                    Tampilkan Sekarang
                </label>
                <label>
                    <input type="radio" name="status" value="draf" {{ old('status', $pengumuman->status ?? '') == 'draf' ? 'checked' : '' }}>
                    Simpan Sebagai Draf
                </label>
            </div>
            <div style="display:flex;gap:12px;">
                <button type="submit" class="btn-aksi" style="background:#388e3c;">💾 Simpan</button>
                <a href="{{ route('admin.fakultas.pengumuman') }}" class="btn-aksi" style="background:#ffeaea;color:#c62828;">↩️ Kembali</a>
            </div>
        </form>
    </div>
    <script>
        // Tanggal hari ini
        const date = new Date();
        const options = { weekday: 'long', day: '2-digit', month: 'long', year: 'numeric' };
        document.getElementById('date').textContent = date.toLocaleDateString('id-ID', options);

        // Dropdown user (profil)
        document.addEventListener('DOMContentLoaded', function() {
            const userDropdownBtn = document.getElementById('userDropdownBtn');
            const userDropdownMenu = document.getElementById('userDropdownMenu');
            userDropdownBtn.onclick = function (e) {
                e.stopPropagation();
                userDropdownMenu.style.display = userDropdownMenu.style.display === 'block' ? 'none' : 'block';
            };
            document.body.onclick = function () {
                userDropdownMenu.style.display = 'none';
            };
        });
    </script>
</body>
</html>