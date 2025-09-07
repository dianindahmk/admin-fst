<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Dashboard')</title>
    <link href="https://fonts.googleapis.com/css?family=Montserrat:700,400" rel="stylesheet">
    <style>
        body {
            font-family: 'Montserrat', Arial, sans-serif;
            background: #fff;
            margin: 0;
            color: #212121;
        }
        .container {
            display: flex;
            min-height: 100vh;
            flex-direction: column;
            padding: 0;
        }
        .header {
            background: #C62828;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 32px 0 0;
            height: 70px;
        }
        .header .logo {
            display: flex;
            align-items: center;
            gap: 18px;
        }
        .header .logo span {
            font-size: 2.2em;
            color: #fff;
            margin-left: 24px;
            line-height: 1;
        }
        .header .logo span div {
            display: inline-block;
            vertical-align: middle;
        }
        .header .logo span div:before,
        .header .logo span div:after {
            content: '';
            display: block;
            height: 4px;
            width: 36px;
            background: #fff;
            margin: 6px 0;
            border-radius: 2px;
        }
        .header .title {
            font-size: 1.7em;
            font-weight: 700;
            letter-spacing: 1px;
            color: #fff;
        }
        .header .user-menu {
            position: relative;
        }
        .header .user-menu button {
            background: none;
            border: none;
            color: #fff;
            font-weight: 700;
            font-size: 1.1em;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .header .user-menu button span {
            font-size: 1.2em;
            display: inline-block;
            transform: translateY(1px);
        }
        .header .user-menu .dropdown {
            display: none;
            position: absolute;
            right: 0;
            top: 110%;
            background: #fff;
            box-shadow: 0 2px 8px #bbb;
            border-radius: 4px;
            min-width: 140px;
            z-index: 10;
        }
        .header .user-menu .dropdown a,
        .header .user-menu .dropdown button {
            display: block;
            padding: 12px 18px;
            color: #212121;
            text-decoration: none;
            font-weight: 500;
            text-align: left;
            width: 100%;
        }
        .header .user-menu .dropdown button {
            background: none;
            border: none;
            padding: 12px 18px;
            color: #C62828;
            font-weight: 700;
            cursor: pointer;
        }
        .header .user-menu:hover .dropdown {
            display: block;
        }
        .sidebar {
            width: 260px;
            background: #F5F5F5;
            border-right: 1.5px solid #BDBDBD;
            display: flex;
            flex-direction: column;
        }
        .sidebar-menu {
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        .sidebar-menu a,
        .sidebar-menu form {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 18px 20px;
            text-decoration: none;
            color: #212121;
            font-size: 1.1em;
            border-bottom: 1.5px solid #BDBDBD;
            font-weight: 700;
            background: #F5F5F5;
            transition: background 0.2s, color 0.2s;
        }
        .sidebar-menu a.active,
        .sidebar-menu a:hover,
        .sidebar-menu form:hover {
            background: #FFEBEE;
            color: #C62828;
        }
        .sidebar-menu .icon {
            font-size: 1.3em;
            width: 28px;
            text-align: center;
        }
        .sidebar-menu .logout {
            margin-top: auto;
            border-bottom: none;
        }
        .main {
            flex: 1;
            display: flex;
            flex-direction: column;
            background: #fff;
        }
        .topbar-row {
            display: flex;
            align-items: stretch;
            border-bottom: 1.5px solid #BDBDBD;
            height: 70px;
            min-height: 70px;
            max-height: 70px;
        }
        .topbar-logo {
            width: 260px;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            border-right: 1.5px solid #BDBDBD;
            height: 100%;
            font-weight: 700;
            font-size: 1.3em;
            color: #212121;
        }
        .topbar-main {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #F5F5F5;
            height: 100%;
        }
        .topbar-title {
            font-size: 1.25em;
            font-weight: 700;
            color: #212121;
            margin-left: 32px;
        }
        .topbar-date {
            font-weight: 700;
            color: #212121;
            margin-right: 32px;
        }
        .content-row {
            display: flex;
            flex: 1;
        }
        .main-content {
            flex: 1;
            padding: 32px 48px;
            background: #fff;
        }
        @media (max-width: 900px) {
            .main-content { padding: 10px; }
        }
        @media (max-width: 700px) {
            .container { flex-direction: column; }
            .sidebar { width: 100%; flex-direction: row; border-right: none; border-bottom: 2px solid #BDBDBD; }
            .sidebar-menu { flex-direction: row; }
            .sidebar-menu a, .sidebar-menu form { flex: 1; border-bottom: none; border-right: 1.5px solid #BDBDBD; justify-content: center; }
            .sidebar-menu .logout { margin-top: 0; }
        }
    </style>
    @stack('head')
</head>
<body>
    <div class="container" style="flex-direction:column;min-height:100vh;padding:0;">
        <!-- HEADER -->
        <div class="header">
            <div class="logo">
                <span>
                    <span style="display:inline-block;vertical-align:middle;">
                        <span style="display:block;height:4px;width:36px;background:#fff;margin:6px 0;border-radius:2px;"></span>
                        <span style="display:block;height:4px;width:36px;background:#fff;margin:6px 0;border-radius:2px;"></span>
                        <span style="display:block;height:4px;width:36px;background:#fff;margin:6px 0;border-radius:2px;"></span>
                    </span>
                </span>
                <span class="title">ADMIFAST</span>
            </div>
            <div class="user-menu">
                <button id="userDropdownBtn">
                    {{ Auth::user()->name ?? 'User' }}
                    <span>&#9660;</span>
                </button>
                <div id="userDropdownMenu" class="dropdown">
                    <a href="{{ route('profile.edit') }}">Profil</a>
                    <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                        @csrf
                        <button type="submit">Logout</button>
                    </form>
                </div>
            </div>
        </div>
        <!-- BARIS KEDUA -->
        <div class="topbar-row">
            <div class="topbar-logo">LOGO FAKULTAS</div>
            <div class="topbar-main">
                <span class="topbar-title">@yield('topbar-title', 'Edit Data')</span>
                <span class="topbar-date" id="date"></span>
            </div>
        </div>
        <!-- KONTEN -->
        <div class="content-row">
            <!-- Sidebar -->
            <div class="sidebar">
                <div class="sidebar-menu">
                    <a href="{{ route('dashboard') }}"><span class="icon">&#8962;</span> Dashboard</a>
                    <a href="{{ route('surat.create') }}"><span class="icon">&#128196;</span> Ajukan Surat</a>
                    <a href="{{ route('surat.index') }}"><span class="icon">&#128221;</span> Daftar Surat</a>
                    <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                        @csrf
                        <button type="submit" class="logout" style="background:none;border:none;padding:0 20px 0 0;cursor:pointer;width:100%;display:flex;align-items:center;font:inherit;font-weight:700;">
                            <span class="icon">&#8592;</span> Logout
                        </button>
                    </form>
                </div>
            </div>
            <!-- Main Content -->
            <div class="main">
                <div class="main-content">
                    @yield('content')
                </div>
            </div>
        </div>
    </div>
    <script>
        document.getElementById('date').textContent = new Date().toLocaleDateString('id-ID', {
            day: '2-digit', month: 'long', year: 'numeric'
        });

        // Dropdown user
        const btn = document.getElementById('userDropdownBtn');
        const menu = document.getElementById('userDropdownMenu');
        btn.onclick = function (e) {
            e.stopPropagation();
            menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
        };
        document.body.onclick = function () {
            menu.style.display = 'none';
        };
    </script>
    @stack('scripts')
</body>
</html>