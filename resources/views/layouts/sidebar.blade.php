<div class="sidebar">
    <div class="sidebar-header">
        <span style="font-size:2em;">&#9776;</span> ADMIFAST
    </div>
    <div class="sidebar-logo">
        LOGO FAKULTAS
    </div>
    <div class="sidebar-menu">
        <a href="{{ route('dashboard') }}" class="{{ ($active ?? '') == 'dashboard' ? 'active' : '' }}"><span class="icon">&#8962;</span> Dashboard</a>
        <a href="{{ route('surat.create') }}" class="{{ ($active ?? '') == 'ajukan' ? 'active' : '' }}"><span class="icon">&#128196;</span> Ajukan Surat</a>
        <a href="{{ route('surat.index') }}" class="{{ ($active ?? '') == 'daftar' ? 'active' : '' }}"><span class="icon">&#128221;</span> Daftar Surat</a>
        <form action="{{ route('logout') }}" method="POST" style="margin:0;">
            @csrf
            <button type="submit" class="logout" style="background:none;border:none;padding:0 20px 0 0;cursor:pointer;width:100%;display:flex;align-items:center;font:inherit;font-weight:700;">
                <span class="icon">&#8592;</span> Logout
            </button>
        </form>
    </div>
</div>