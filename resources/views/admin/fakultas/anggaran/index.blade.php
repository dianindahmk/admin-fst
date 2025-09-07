<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Anggaran HMP</title>
    <link href="https://fonts.googleapis.com/css?family=Montserrat:700,400" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin_fakultas.css') }}">
</head>

<body>
    <!-- NAVBAR -->
    <div class="navbar">
        <span class="brand">ADMIFAST</span>
        <nav class="navbar-nav">
            <a href="{{ route('admin.fakultas.dashboard') }}"
                class="navbar-link{{ request()->routeIs('admin.fakultas.dashboard') ? ' active' : '' }}">Dashboard</a>
            <a href="{{ route('admin.fakultas.surat.index') }}"
                class="navbar-link{{ request()->routeIs('admin.fakultas.surat.index') ? ' active' : '' }}">Surat</a>
            <div class="navbar-dropdown">
                <button class="navbar-link dropdown-toggle{{ request()->is('admin/fakultas/hmp*') ? ' active' : '' }}"
                    type="button">
                    HMP <span class="navbar-caret">&#9660;</span>
                </button>
                <div class="dropdown-menu">
                    <a href="{{ route('admin.fakultas.proposal.index') }}">Pengajuan Kegiatan</a>
                    <a href="{{ route('admin.fakultas.hmp.masabakti') }}">Masa Bakti HMP</a>
                    <a href="{{ route('admin.fakultas.hmp.template') }}">Template Dokumen</a>
                </div>
            </div>
            <a href="{{ route('admin.fakultas.anggaran') }}"
                class="navbar-link{{ request()->routeIs('admin.fakultas.anggaran') ? ' active' : '' }}">Anggaran</a>
            <a href="{{ route('admin.fakultas.pengumuman') }}"
                class="navbar-link{{ request()->routeIs('admin.fakultas.pengumuman') ? ' active' : '' }}">Pengumuman</a>
            <a href="{{ route('admin.fakultas.akun.index') }}"
                class="navbar-link{{ request()->routeIs('admin.fakultas.akun.index') ? ' active' : '' }}">Akun</a>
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
    <div class="header-row">
        <div class="header-logo">Anggaran HMP</div>
        <div class="header-title"></div>
        <div class="header-date" id="date"></div>
    </div>

    <div class="main-content" style="max-width:900px;margin:auto;">

        <!-- FILTER -->
        <div
            style="background:#fff;border-radius:10px;padding:24px 28px 18px 28px;box-shadow:0 2px 12px #eee;margin-bottom:24px;">
            <span style="font-weight:700;font-size:1.1em;color:#C62828;">Filter:</span>
            <form method="GET" style="display:flex;gap:16px;align-items:center;flex-wrap:wrap;margin:14px 0;">
                <select name="masa_bakti"
                    style="padding:8px 16px;border:1.5px solid #c62828;border-radius:6px;font-family:Montserrat;">
                    <option value="">Pilih Masa Bakti</option>
                    @foreach($listMasaBakti as $id => $label)
                        <option value="{{ $id }}" {{ request('masa_bakti') == $id ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                <select name="jenis_dana"
                    style="padding:8px 16px;border:1.5px solid #c62828;border-radius:6px;font-family:Montserrat;">
                    <option value="">Jenis Dana: Semua</option>
                    <option value="mandiri" {{ request('jenis_dana') == 'mandiri' ? 'selected' : '' }}>Mandiri</option>
                    <option value="lembaga" {{ request('jenis_dana') == 'lembaga' ? 'selected' : '' }}>Lembaga</option>
                </select>
                <button type="submit" class="btn-aksi" style="background:#1976d2;color:#fff;">🔍 Cari</button>
                <a href="{{ route('admin.fakultas.anggaran') }}" class="btn-aksi"
                    style="background:#eee;color:#c62828;">↻ Reset</a>
                <a href="{{ route('admin.fakultas.anggaran.export', request()->all()) }}" class="btn-aksi"
                    style="background:#388e3c;color:#fff;">⬇ Export Excel</a>
            </form>
        </div>

        <!-- STATISTIK PER HMP -->
        <div
            style="background:#fff;border-radius:10px;padding:24px 28px 18px 28px;box-shadow:0 2px 12px #eee;margin-bottom:24px;">
            <div style="font-weight:700;font-size:1.1em;color:#C62828;margin-bottom:12px;">Statistik Anggaran per HMP:
            </div>
            <table class="status-table" style="margin-bottom:0;">
                <tr>
                    <th>HMP</th>
                    <th>Mandiri</th>
                    <th>Lembaga</th>
                    <th>Total</th>
                </tr>
                @foreach($statistikHmp as $hmp => $stat)
                    <tr>
                        <td>{{ $hmp }}</td>
                        <td>Rp {{ number_format($stat['mandiri'], 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($stat['lembaga'], 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($stat['total'], 0, ',', '.') }}</td>
                    </tr>
                @endforeach
                @if(count($statistikHmp) == 0)
                    <tr>
                        <td colspan="4" style="text-align:center;">Tidak ada data anggaran.</td>
                    </tr>
                @endif
            </table>
        </div>

        <!-- RINCIAN ANGGARAN PROKER -->
        <div style="background:#fff;border-radius:10px;padding:24px 28px 18px 28px;box-shadow:0 2px 12px #eee;">
            <div style="font-weight:700;font-size:1.1em;color:#C62828;margin-bottom:12px;">Rincian Anggaran Proker:
            </div>
            <table class="status-table">
                <tr>
                    <th>Nama Proker</th>
                    <th>HMP</th>
                    <th>Jenis Dana</th>
                    <th>Jumlah</th>
                </tr>
                @forelse($prokers as $proker)
                    <tr>
                        <td>{{ $proker->nama_proker }}</td>
                        <td>{{ $proker->user->name ?? '-' }}</td>
                        <td>
                            @if($proker->sumber_dana == 'mandiri')
                                Mandiri
                            @elseif($proker->sumber_dana == 'lembaga')
                                Lembaga
                            @else
                                {{ ucfirst($proker->sumber_dana) }}
                            @endif
                        </td>
                        <td>
                            @if($proker->sumber_dana == 'mandiri')
                                Rp {{ number_format($proker->jumlah_mandiri, 0, ',', '.') }}
                            @elseif($proker->sumber_dana == 'lembaga')
                                Rp {{ number_format($proker->jumlah_lembaga, 0, ',', '.') }}
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align:center;">Tidak ada data proker.</td>
                    </tr>
                @endforelse
            </table>
            <!-- Tombol Atur Limit di kiri bawah tabel -->
            <div style="margin-top:14px;display:flex;justify-content:flex-start;">
                <button id="btnAturLimit" class="btn-aksi" style="background:#388e3c;font-size:1.08em;">
                    <span style="font-size:1.1em;"></span> Atur Limit Dana Lembaga
                </button>
            </div>
        </div>

        <!-- FORM ATUR LIMIT DANA LEMBAGA (HIDDEN BY DEFAULT) -->
        <div id="formAturLimit" class="form-upload-center" style="
                display:none;
                max-width:420px;
                margin:24px auto 0 auto; /* auto kiri-kanan agar di tengah */
                background:#fff;
                border-radius:10px;
                box-shadow:0 2px 12px #eee;
                padding:28px;
            ">
            <h4 style="text-align:center;color:#c62828;margin-bottom:18px;">Atur Limit Dana Lembaga</h4>
            <form method="POST" action="{{ route('admin.fakultas.anggaran.update') }}">
                @csrf
                <div style="margin-bottom:14px;">
                    <label style="font-weight:600;">Pilih HMP</label>
                    <select name="hmp" required
                        style="width:100%;padding:8px 14px;border:1.5px solid #c62828;border-radius:6px;font-family:Montserrat;">
                        <option value="">Pilih HMP</option>
                        @foreach($listHmp as $hmp)
                            <option value="{{ $hmp }}">{{ $hmp }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="margin-bottom:14px;">
                    <label style="font-weight:600;">Masa Bakti</label>
                    <select name="masa_bakti" required
                        style="width:100%;padding:8px 14px;border:1.5px solid #c62828;border-radius:6px;font-family:Montserrat;">
                        <option value="">Pilih Masa Bakti</option>
                        @foreach($listMasaBakti as $mb)
                            <option value="{{ $mb }}">{{ $mb }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="margin-bottom:22px;">
                    <label style="font-weight:600;">Limit Dana (Rp)</label>
                    <input type="number" name="limit_dana" min="0" required
                        style="width:100%;padding:8px 14px;border:1.5px solid #c62828;border-radius:6px;font-family:Montserrat;">
                </div>
                <div style="display:flex;gap:12px;justify-content:center;width:100%;">
                    <button type="submit" class="btn-aksi" style="background:#388e3c;"><span
                            style="font-size:1.1em;">💾</span> Simpan Limit</button>
                    <button type="button" id="btnLimitBatal" class="btn-aksi"
                        style="background:#ffeaea;color:#c62828;"><span style="font-size:1.1em;">↩</span> Batal</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const date = new Date();
        const options = { weekday: 'long', day: '2-digit', month: 'long', year: 'numeric' };
        document.getElementById('date').textContent = date.toLocaleDateString('id-ID', options);

        document.addEventListener('DOMContentLoaded', function () {
            // Dropdown user (profil)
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

            // Show/hide form atur limit dana lembaga
            document.getElementById('btnAturLimit').onclick = function () {
                document.getElementById('formAturLimit').style.display = 'block';
                window.scrollTo({ top: document.getElementById('formAturLimit').offsetTop - 40, behavior: 'smooth' });
            };
            document.getElementById('btnLimitBatal').onclick = function () {
                document.getElementById('formAturLimit').style.display = 'none';
            };
        });
    </script>
</body>

</html>