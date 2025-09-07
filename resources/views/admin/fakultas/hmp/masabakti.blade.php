<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Masa Bakti HMP</title>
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
        <div class="header-logo">Manajemen Masa Bakti HMP</div>
        <div class="header-title"></div>
        <div class="header-date" id="date"></div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        <div class="status-section" style="margin-bottom:32px;">
            <h4>Daftar Masa Bakti HMP:</h4>
            <table class="status-table">
                <tr>
                    <th>No</th>
                    <th>HMP</th>
                    <th>Tahun Mulai</th>
                    <th>Tahun Selesai</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
                @foreach($masabaktis as $i => $mb)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $mb->hmp->name ?? '-' }}</td>
                    <td>{{ $mb->tahun_mulai }}</td>
                    <td>{{ $mb->tahun_selesai }}</td>
                    <td>
                        @if($mb->status == 'aktif')
                            <span class="badge" style="background:#E8F5E9;color:#388E3C;">Aktif</span>
                        @else
                            <span class="badge" style="background:#FFEAEA;color:#C62828;">Selesai</span>
                        @endif
                    </td>
                    <td>
                        @if($mb->status == 'aktif')
        <form action="{{ route('admin.fakultas.hmp.masabakti.setnonaktif', $mb->id) }}" method="POST" style="display:inline;">
            @csrf
            <button type="submit" class="btn-aksi" style="background:#ffcdd2;color:#c62828;">Set Nonaktif</button>
        </form>
    @else
        <form action="{{ route('admin.fakultas.hmp.masabakti.setaktif', $mb->id) }}" method="POST" style="display:inline;">
            @csrf
            <button type="submit" class="btn-aksi" style="background:#1976d2;">Set Aktif</button>
        </form>
    @endif
    <a href="#" class="btn-aksi btn-edit"
       data-id="{{ $mb->id }}"
       data-hmp="{{ $mb->hmp_id }}"
       data-tahun_mulai="{{ $mb->tahun_mulai }}"
       data-tahun_selesai="{{ $mb->tahun_selesai }}"
       title="Edit">
        <span style="font-size:1.1em;">✏</span> Edit
    </a>
    <form action="{{ route('admin.fakultas.hmp.masabakti.destroy', $mb->id) }}" method="POST" style="display:inline;">
        @csrf @method('DELETE')
        <button type="submit" class="btn-aksi" style="background:#c62828;" title="Hapus"><span style="font-size:1.1em;">🗑</span> Hapus</button>
    </form>
                    </td>
                </tr>
                @endforeach
            </table>
            <div style="margin-top:24px;">
                <button id="btnTambah" class="btn-aksi" style="background:#388e3c;font-size:1.08em;"><span style="font-size:1.1em;">➕</span> Tambah Masa Bakti Baru</button>
            </div>
        </div>

        <!-- FORM TAMBAH MASA BAKTI -->
        <div id="formTambah" style="display:none;max-width:420px;margin:32px auto 0;background:#fff;border-radius:10px;box-shadow:0 2px 12px #eee;padding:28px;">
            <h4 style="text-align:center;color:#c62828;margin-bottom:18px;">Tambah Masa Bakti HMP Baru</h4>
            <form action="{{ route('admin.fakultas.hmp.masabakti.store') }}" method="POST">
                @csrf
                <div style="margin-bottom:14px;">
                    <label for="hmp" style="font-weight:600;">Pilih HMP</label>
                    <select id="hmp" name="hmp_id" required style="width:100%;padding:8px 14px;border:1.5px solid #c62828;border-radius:6px;font-family:Montserrat;">
                        <option value="">Pilih HMP</option>
                        @foreach($listHmp as $hmp)
                            <option value="{{ $hmp->id }}">{{ $hmp->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="margin-bottom:14px;">
                    <label for="tahun_mulai" style="font-weight:600;">Tahun Mulai</label>
                    <input type="number" name="tahun_mulai" id="tahun_mulai" min="2020" max="2100" value="{{ date('Y') }}" required
                        style="width:100%;padding:8px 14px;border:1.5px solid #c62828;border-radius:6px;font-family:Montserrat;">
                </div>
                <div style="margin-bottom:22px;">
                    <label for="tahun_selesai" style="font-weight:600;">Tahun Selesai</label>
                    <input type="number" name="tahun_selesai" id="tahun_selesai" min="2020" max="2100" value="{{ date('Y')+1 }}" required
                        style="width:100%;padding:8px 14px;border:1.5px solid #c62828;border-radius:6px;font-family:Montserrat;">
                </div>
                <div style="display:flex;gap:12px;justify-content:center;width:100%;">
                    <button type="submit" class="btn-aksi" style="background:#388e3c;"><span style="font-size:1.1em;">💾</span> Simpan</button>
                    <button type="button" id="btnBatal" class="btn-aksi" style="background:#ffeaea;color:#c62828;"><span style="font-size:1.1em;">↩</span> Batal</button>
                </div>
            </form>
        </div>
        <input type="hidden" name="id" id="edit_id">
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

            // Show/hide form tambah masa bakti
            document.getElementById('btnTambah').onclick = function() {
                document.getElementById('formTambah').style.display = 'block';
                window.scrollTo({top: document.getElementById('formTambah').offsetTop - 40, behavior: 'smooth'});
            };

            // Edit Masa Bakti
            document.querySelectorAll('.btn-edit').forEach(function(btn) {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    document.getElementById('formTambah').style.display = 'block';
                    document.getElementById('edit_id').value = this.dataset.id;
                    document.getElementById('hmp').value = this.dataset.hmp;
                    document.getElementById('tahun_mulai').value = this.dataset.tahun_mulai;
                    document.getElementById('tahun_selesai').value = this.dataset.tahun_selesai;

                    const form = document.querySelector('#formTambah form');
                    form.action = "{{ url('admin/fakultas/hmp/masabakti') }}/" + this.dataset.id + "/update";
                    if (!form.querySelector('input[name=\"_method\"]')) {
                        const methodInput = document.createElement('input');
                        methodInput.type = 'hidden';
                        methodInput.name = '_method';
                        methodInput.value = 'PATCH';
                        form.appendChild(methodInput);
                    } else {
                        form.querySelector('input[name=\"_method\"]').value = 'PATCH';
                    }
                });
            });

            // Reset form ke mode tambah saat batal
            document.getElementById('btnBatal').onclick = function() {
                document.getElementById('formTambah').style.display = 'none';
                const form = document.querySelector('#formTambah form');
                form.action = "{{ route('admin.fakultas.hmp.masabakti.store') }}";
                document.getElementById('edit_id').value = '';
                if (form.querySelector('input[name=\"_method\"]')) {
                    form.querySelector('input[name=\"_method\"]').remove();
                }
                form.reset();
            };
        });
    </script>
</body>
</html>