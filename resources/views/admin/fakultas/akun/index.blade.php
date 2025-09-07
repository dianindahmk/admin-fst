<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Akun Pengguna | ADMIFAST</title>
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
            
            <!-- Dropdown HMP -->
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
        <div class="header-logo">Manajemen Akun Pengguna</div>
        <div class="header-title"></div>
        <div class="header-date" id="date"></div>
    </div>
    <!-- MAIN CONTENT -->
    <div class="main-content">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;">
            <h4 style="margin:0;">Daftar Akun Sistem</h4>
            <a href="#" class="btn-aksi" style="background:#388e3c;">+ Tambah Akun Baru</a>
        </div>
        <!-- Filter & Search -->
        <div style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:18px;">
            <input id="searchInput" type="text" placeholder="🔍 Cari Nama/Username..." style="padding:8px 16px;border:1.5px solid #c62828;border-radius:6px;font-family:Montserrat;">
            <select id="roleFilter" style="padding:8px 16px;border:1.5px solid #c62828;border-radius:6px;font-family:Montserrat;">
                <option value="">Filter Role</option>
                <option value="mahasiswa">Mahasiswa</option>
                <option value="hmp">HMP</option>
                <option value="admin_prodi">Admin Prodi</option>
                <option value="super_admin">Super Admin</option>
                <option value="admin_fakultas">Admin Fakultas</option>
            </select>
            <select id="prodiFilter" style="padding:8px 16px;border:1.5px solid #c62828;border-radius:6px;font-family:Montserrat;">
                <option value="">Filter Prodi</option>
                @foreach($users->pluck('prodi.nama_prodi')->unique()->filter()->values() as $prodi)
                    <option value="{{ $prodi }}">{{ $prodi }}</option>
                @endforeach
            </select>
        </div>
        <!-- Tabel Akun -->
        <table class="status-table" id="akunTable">
            <tr>
                <th>No</th>
                <th>Nama Lengkap</th>
                <th>Username</th>
                <th>Role</th>
                <th>Prodi</th>
                <th>Aksi</th>
            </tr>
            @forelse($users as $i => $user)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td class="nama">{{ $user->name }}</td>
                    <td class="username">
                        @if($user->role === 'mahasiswa')
                            {{ $user->npm }}
                        @else
                            {{ $user->username }}
                        @endif
                    </td>
                    <td class="role">{{ $user->role ?? '-' }}</td>
                    <td class="prodi">{{ $user->prodi ? $user->prodi->nama_prodi : '-' }}</td>
                    <td>
                        <div style="display: flex; gap: 8px; flex-wrap: nowrap; align-items: center; white-space: nowrap;">
                            @if($user->role === 'mahasiswa')
                                <form action="{{ route('admin.fakultas.akun.reset', $user->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn-aksi" style="background:#ffe082;color:#795548;min-width:60px;">Reset</button>
                                </form>
                                <form action="{{ route('admin.fakultas.akun.hapus', $user->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-aksi" style="background:#ffcdd2;color:#c62828;min-width:60px;">Hapus</button>
                                </form>
                            @else
                                <a href="#"
                                   class="btn-aksi btn-edit-akun"
                                   style="background:#1976d2;color:#fff;min-width:60px;"
                                   data-id="{{ $user->id }}"
                                   data-nama="{{ $user->name }}"
                                   data-username="{{ $user->username }}"
                                   data-role="{{ $user->role }}"
                                   data-prodi="{{ $user->prodi ? $user->prodi->nama_prodi : '' }}"
                                >
                                    Edit
                                </a>
                                <form action="{{ route('admin.fakultas.akun.hapus', $user->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus akun ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-aksi" style="background:#ffcdd2;color:#c62828;min-width:60px;">Hapus</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center;padding:10px;">Tidak ada akun ditemukan.</td>
                </tr>
            @endforelse
        </table>
        <!-- Pagination -->
        <div class="akun-pagination" id="akunPagination">
            <button class="page-link" id="prevAkunPage">&#60;</button>
            <span class="page-link active" id="currentAkunPage">1</span>
            <button class="page-link" id="nextAkunPage">&#62;</button>
        </div>
    </div>

    <!-- Modal Edit Akun -->
    <div id="modalEditAkun" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;z-index:999;background:rgba(0,0,0,0.25);align-items:center;justify-content:center;">
        <div style="background:#fff;padding:32px 28px 24px 28px;border-radius:10px;min-width:320px;max-width:98vw;box-shadow:0 2px 16px #aaa;position:relative;">
            <button id="closeModalEditAkun" style="position:absolute;top:10px;right:16px;font-size:1.3em;background:none;border:none;cursor:pointer;">&times;</button>
            <h3 style="margin-bottom:18px;text-align:center;">Edit Akun</h3>
            <form id="formEditAkun" method="POST" action="{{ route('admin.fakultas.akun.update') }}">
                @csrf
                <input type="hidden" name="id" id="editAkunId">
                <div style="margin-bottom:12px;">
                    <label>Nama Lengkap</label>
                    <input type="text" name="name" id="editAkunNama" required style="width:100%;padding:8px;">
                </div>
                <div style="margin-bottom:12px;">
                    <label>Username</label>
                    <input type="text" name="username" id="editAkunUsername" required style="width:100%;padding:8px;">
                </div>
                <div style="margin-bottom:12px;">
                    <label>Role</label>
                    <input type="text" name="role" id="editAkunRole" readonly style="width:100%;padding:8px;background:#eee;">
                </div>
                <div style="margin-bottom:12px;">
                    <label>Prodi</label>
                    <input type="text" name="prodi" id="editAkunProdi" readonly style="width:100%;padding:8px;background:#eee;">
                </div>
                <div style="margin-bottom:18px;">
                    <label>Password Baru <span style="color:#888;font-size:0.95em;">(kosongkan jika tidak ingin ganti)</span></label>
                    <input type="password" name="password" id="editAkunPassword" style="width:100%;padding:8px;">
                </div>
                <div style="display:flex;gap:12px;justify-content:center;">
                    <button type="submit" class="btn-aksi" style="background:#388e3c;">Simpan</button>
                    <button type="button" id="batalEditAkun" class="btn-aksi" style="background:#ffeaea;color:#c62828;">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Tambah Akun Baru -->
    <div id="modalTambahAkun" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;z-index:999;background:rgba(0,0,0,0.25);align-items:center;justify-content:center;">
        <div style="background:#fff;padding:32px 28px 24px 28px;border-radius:10px;min-width:320px;max-width:98vw;box-shadow:0 2px 16px #aaa;position:relative;">
            <button id="closeModalTambahAkun" style="position:absolute;top:10px;right:16px;font-size:1.3em;background:none;border:none;cursor:pointer;">&times;</button>
            <h3 style="margin-bottom:18px;text-align:center;">Tambah Akun Baru</h3>
            <form id="formTambahAkun" method="POST" action="{{ route('admin.fakultas.akun.tambah') }}">
                @csrf
                <div style="margin-bottom:12px;">
                    <label>Nama Lengkap</label>
                    <input type="text" name="name" required style="width:100%;padding:8px;">
                </div>
                <div style="margin-bottom:12px;">
                    <label>Username</label>
                    <input type="text" name="username" required style="width:100%;padding:8px;">
                </div>
                <div style="margin-bottom:12px;">
                    <label>Password</label>
                    <input type="password" name="password" required style="width:100%;padding:8px;">
                </div>
                <div style="margin-bottom:12px;">
                    <label>Role</label>
                    <select name="role" required style="width:100%;padding:8px;">
                        <option value="">Pilih Role</option>
                        <option value="mahasiswa">Mahasiswa</option>
                        <option value="hmp">HMP</option>
                        <option value="admin_prodi">Admin Prodi</option>
                        <option value="admin_fakultas">Admin Fakultas</option>
                        <option value="pembimbing">Pembimbing</option>
                    </select>
                </div>
                <div style="margin-bottom:12px;">
                    <label>Prodi</label>
                    <select name="prodi_id" id="prodiSelect" style="width:100%;padding:8px;">
                        <option value="">Pilih Prodi</option>
                        @foreach($prodis as $prodi)
                            <option value="{{ $prodi->id }}">{{ $prodi->nama_prodi }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-btn-row">
                    <button type="submit" class="btn-aksi" style="background:#388e3c;">Tambah</button>
                    <button type="button" id="batalTambahAkun" class="btn-aksi" style="background:#ffeaea;color:#c62828;">Batal</button>
                </div>
            </form>
        </div>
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

            userDropdownBtn.addEventListener('click', function() {
                userDropdownMenu.classList.toggle('show');
            });

            window.addEventListener('click', function(event) {
                if (!userDropdownBtn.contains(event.target) && !userDropdownMenu.contains(event.target)) {
                    userDropdownMenu.classList.remove('show');
                }
            });
        });

        // Filter logic
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const roleFilter = document.getElementById('roleFilter');
            const prodiFilter = document.getElementById('prodiFilter');
            const table = document.getElementById('akunTable');
            const rows = table.getElementsByTagName('tr');

            function filterTable() {
                const search = searchInput.value.toLowerCase();
                const role = roleFilter.value.toLowerCase();
                const prodi = prodiFilter.value.toLowerCase();

                for (let i = 1; i < rows.length; i++) {
                    const nama = rows[i].querySelector('.nama')?.textContent.toLowerCase() || '';
                    const username = rows[i].querySelector('.username')?.textContent.toLowerCase() || '';
                    const rowRole = rows[i].querySelector('.role')?.textContent.toLowerCase() || '';
                    const rowProdi = rows[i].querySelector('.prodi')?.textContent.toLowerCase() || '';

                    let show = true;
                    if (search && !(nama.includes(search) || username.includes(search))) show = false;
                    if (role && rowRole !== role) show = false;
                    if (prodi && rowProdi !== prodi) show = false;

                    rows[i].style.display = show ? '' : 'none';
                }
            }

            searchInput.addEventListener('input', filterTable);
            roleFilter.addEventListener('change', filterTable);
            prodiFilter.addEventListener('change', filterTable);
        });

        // PAGINATION LOGIC UNTUK TABEL AKUN
        const akunRows = Array.from(document.querySelectorAll('#akunTable tr:not(:first-child)'));
        const akunRowsPerPage = 10;
        let akunCurrentPage = 1;
        let akunFilteredRows = akunRows;

        function showAkunPage(page) {
            const totalPages = Math.ceil(akunFilteredRows.length / akunRowsPerPage) || 1;
            if (page < 1) page = 1;
            if (page > totalPages) page = totalPages;
            akunCurrentPage = page;

            akunFilteredRows.forEach((row, i) => {
                row.style.display = (i >= (page - 1) * akunRowsPerPage && i < page * akunRowsPerPage) ? '' : 'none';
            });

            document.getElementById('currentAkunPage').textContent = page;
            document.getElementById('prevAkunPage').disabled = page === 1;
            document.getElementById('nextAkunPage').disabled = page === totalPages;
        }

        document.getElementById('prevAkunPage').onclick = function() {
            showAkunPage(akunCurrentPage - 1);
        };
        document.getElementById('nextAkunPage').onclick = function() {
            showAkunPage(akunCurrentPage + 1);
        };

        // Real-time search/filter + pagination untuk akun
        document.getElementById('searchInput').addEventListener('keyup', function() {
            let filter = this.value.toLowerCase();
            akunFilteredRows = akunRows.filter(function(row) {
                let text = row.textContent.toLowerCase();
                let visible = text.includes(filter);
                row.style.display = visible ? '' : 'none';
                return visible;
            });
            showAkunPage(1);
        });
        document.getElementById('roleFilter').addEventListener('change', function() {
            document.getElementById('searchInput').dispatchEvent(new Event('keyup'));
        });
        document.getElementById('prodiFilter').addEventListener('change', function() {
            document.getElementById('searchInput').dispatchEvent(new Event('keyup'));
        });

        // Inisialisasi tampilan awal
        showAkunPage(1);

        // Modal Edit Akun
        document.querySelectorAll('.btn-edit-akun').forEach(btn => {
            btn.onclick = function(e) {
                e.preventDefault();
                document.getElementById('modalEditAkun').style.display = 'flex';
                document.getElementById('editAkunId').value = btn.dataset.id;
                document.getElementById('editAkunNama').value = btn.dataset.nama;
                document.getElementById('editAkunUsername').value = btn.dataset.username;
                document.getElementById('editAkunRole').value = btn.dataset.role;
                document.getElementById('editAkunProdi').value = btn.dataset.prodi;
                document.getElementById('editAkunPassword').value = '';
            };
        });
        document.getElementById('closeModalEditAkun').onclick = function() {
            document.getElementById('modalEditAkun').style.display = 'none';
        };
        document.getElementById('batalEditAkun').onclick = function() {
            document.getElementById('modalEditAkun').style.display = 'none';
        };

        // Modal Tambah Akun Baru
        document.querySelector('.btn-aksi[style*="background:#388e3c;"]').onclick = function(e) {
            e.preventDefault();
            document.getElementById('modalTambahAkun').style.display = 'flex';
        };
        document.getElementById('closeModalTambahAkun').onclick = function() {
            document.getElementById('modalTambahAkun').style.display = 'none';
        };
        document.getElementById('batalTambahAkun').onclick = function() {
            document.getElementById('modalTambahAkun').style.display = 'none';
        };
    </script>
</body>
</html>
