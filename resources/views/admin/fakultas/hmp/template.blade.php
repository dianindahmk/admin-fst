<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Template Dokumen HMP</title>
    <link href="https://fonts.googleapis.com/css?family=Montserrat:700,400" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin_fakultas.css') }}">
</head>
<body>
    <!-- NAVBAR -->
    <div class="navbar">
        <span class="brand">ADMIFAST</span>
        <nav class="navbar-nav">
            <a href="{{ route('admin.fakultas.dashboard') }}" class="navbar-link{{ request()->routeIs('admin.fakultas.dashboard') ? ' active' : '' }}">Dashboard</a>
            <a href="{{ route('admin.fakultas.surat.index') }}" class="navbar-link{{ request()->routeIs('admin.fakultas.surat.index') ? ' active' : '' }}">Surat</a>
            <div class="navbar-dropdown">
                <button class="navbar-link dropdown-toggle{{ request()->is('admin/fakultas/hmp*') ? ' active' : '' }}" type="button">
                    HMP <span class="navbar-caret">&#9660;</span>
                </button>
                <div class="dropdown-menu">
                    <a href="{{ route('admin.fakultas.proposal.index') }}">Pengajuan Kegiatan</a>
                    <a href="{{ route('admin.fakultas.hmp.masabakti') }}">Masa Bakti HMP</a>
                    <a href="{{ route('admin.fakultas.hmp.template') }}">Template Dokumen</a>
                </div>
            </div>
            <a href="{{ route('admin.fakultas.anggaran') }}" class="navbar-link{{ request()->routeIs('admin.fakultas.anggaran') ? ' active' : '' }}">Anggaran</a>
            <a href="{{ route('admin.fakultas.pengumuman') }}" class="navbar-link{{ request()->routeIs('admin.fakultas.pengumuman') ? ' active' : '' }}">Pengumuman</a>
            <a href="{{ route('admin.fakultas.akun.index') }}" class="navbar-link{{ request()->routeIs('admin.fakultas.akun.index') ? ' active' : '' }}">Akun</a>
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
        <div class="header-logo">Template Dokumen HMP</div>
        <div class="header-title"></div>
        <div class="header-date" id="date"></div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        <div class="status-section" style="margin-bottom:32px;">
            <h4>Daftar Template:</h4>
            <table class="status-table">
                <tr>
                    <th>No</th>
                    <th>Jenis Dokumen</th>
                    <th>Nama File</th>
                    <th>Terakhir Upload</th>
                    <th>Aksi</th>
                </tr>
                @foreach($templates as $i => $tpl)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $tpl->jenis }}</td>
                    <td>{{ $tpl->nama_file }}</td>
                    <td>{{ $tpl->updated_at->format('d-m-Y') }}</td>
                    <td>
                        <button class="btn-aksi btn-ganti" data-id="{{ $tpl->id }}" style="background:#ffe082;color:#f57c00;" title="Ganti">
                            <span style="font-size:1.1em;">⟳</span> Ganti
                        </button>
                    </td>
                </tr>
                @endforeach
            </table>
            <div style="margin-top:24px;">
                <button id="btnUpload" class="btn-aksi" style="background:#388e3c;font-size:1.08em;"><span style="font-size:1.1em;"></span> Upload Template Baru</button>
            </div>
        </div>

        <!-- FORM UPLOAD TEMPLATE -->
        <div id="formUpload" class="form-upload-center" style="display:none;max-width:420px;margin:32px auto 0;background:#fff;border-radius:10px;box-shadow:0 2px 12px #eee;padding:28px;">
            <h4 style="text-align:center;color:#c62828;margin-bottom:18px;">Upload Template Baru</h4>
            <form action="{{ route('admin.fakultas.hmp.template.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div style="margin-bottom:14px;width:100%;">
                    <label for="jenis" style="font-weight:600;">Jenis Dokumen</label>
                    <select id="jenis" name="jenis" style="width:100%;padding:8px 14px;border:1.5px solid #c62828;border-radius:6px;font-family:Montserrat;">
                        <option value="Proposal">Proposal</option>
                        <option value="Laporan">Laporan</option>
                        <option value="LPJ">LPJ</option>
                        <option value="Surat Lain">Surat Lain</option>
                    </select>
                </div>
                <div style="margin-bottom:22px;width:100%;">
                    <label for="file" style="font-weight:600;">Pilih File</label>
                    <input type="file" id="file" name="file" style="width:100%;height:40px;box-sizing:border-box;padding:8px 14px;border:1.5px solid #c62828;border-radius:6px;font-family:Montserrat;">
                </div>
                <div style="display:flex;gap:12px;justify-content:center;width:100%;">
                    <button type="submit" class="btn-aksi" style="background:#388e3c;"><span style="font-size:1.1em;">💾</span> Simpan</button>
                    <button type="button" id="btnBatal" class="btn-aksi" style="background:#ffeaea;color:#c62828;"><span style="font-size:1.1em;">↩</span> Batal</button>
                </div>
            </form>
        </div>

        <!-- MODAL GANTI FILE -->
        <div id="modalGanti" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.25);z-index:99;align-items:center;justify-content:center;">
            <div style="background:#fff;padding:28px 32px;border-radius:10px;min-width:320px;max-width:90vw;box-shadow:0 2px 12px #eee;">
                <h4 style="text-align:center;color:#c62828;margin-bottom:18px;">Ganti File Template</h4>
                <form id="formGanti" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('POST')
                    <input type="hidden" name="id" id="ganti_id">
                    <div style="margin-bottom:22px;width:100%;">
                        <label for="file_ganti" style="font-weight:600;">Pilih File Baru</label>
                        <input type="file" id="file_ganti" name="file" required style="width:100%;height:40px;box-sizing:border-box;padding:8px 14px;border:1.5px solid #c62828;border-radius:6px;font-family:Montserrat;">
                    </div>
                    <div style="display:flex;gap:12px;justify-content:center;width:100%;">
                        <button type="submit" class="btn-aksi" style="background:#388e3c;"><span style="font-size:1.1em;">💾</span> Simpan</button>
                        <button type="button" id="btnGantiBatal" class="btn-aksi" style="background:#ffeaea;color:#c62828;"><span style="font-size:1.1em;">↩</span> Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Tanggal hari ini
        const date = new Date();
        const options = { weekday: 'long', day: '2-digit', month: 'long', year: 'numeric' };
        document.getElementById('date').textContent = date.toLocaleDateString('id-ID', options);

        // Dropdown user (profil)
        document.addEventListener('DOMContentLoaded', function () {
            const userDropdownBtn = document.getElementById('userDropdownBtn');
            const userDropdownMenu = document.getElementById('userDropdownMenu');
            userDropdownBtn.addEventListener('click', function () {
                userDropdownMenu.classList.toggle('show');
            });
            window.addEventListener('click', function (event) {
                if (!userDropdownBtn.contains(event.target) && !userDropdownMenu.contains(event.target)) {
                    userDropdownMenu.classList.remove('show');
                }
            });

            // Show/hide form upload template
            document.getElementById('btnUpload').onclick = function() {
                document.getElementById('formUpload').style.display = 'block';
                window.scrollTo({top: document.getElementById('formUpload').offsetTop - 40, behavior: 'smooth'});
            };
            document.getElementById('btnBatal').onclick = function() {
                document.getElementById('formUpload').style.display = 'none';
            };

            // Ganti file template
            document.querySelectorAll('.btn-ganti').forEach(btn => {
                btn.onclick = function() {
                    document.getElementById('modalGanti').style.display = 'flex';
                    document.getElementById('ganti_id').value = btn.getAttribute('data-id');
                    // Set action form sesuai id
                    document.getElementById('formGanti').action = '/admin/fakultas/template/' + btn.getAttribute('data-id') + '/ganti';
                };
            });
            document.getElementById('btnGantiBatal').onclick = function() {
                document.getElementById('modalGanti').style.display = 'none';
            };
        });
    </script>
</body>
</html>