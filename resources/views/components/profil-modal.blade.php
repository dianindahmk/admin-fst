{{-- resources/views/components/profil-modal.blade.php --}}
<div id="profilModal" class="modal-profil" style="display:none;">
    <div class="modal-content">
        <h3 style="margin-top:0;text-align:center;">PROFIL AKUN</h3>
        <div style="margin:18px 0 0 0;">
            <div style="font-size:2em;text-align:center;">👤</div>
            <div style="margin:18px 0 0 0;">
                <b>Informasi Akun:</b>
                <div style="margin:10px 0 0 0;">
                    Nama Lengkap : <b>{{ Auth::user()->name }}</b><br>
                    Username / NPM : <b>{{ Auth::user()->username ?? Auth::user()->npm ?? '-' }}</b><br>
                    Role : <b>{{ ucfirst(str_replace('_',' ',Auth::user()->role)) }}</b><br>
                    Prodi : <b>{{ Auth::user()->prodi ? Auth::user()->prodi->nama_prodi : '-' }}</b>
                </div>
            </div>
        </div>
        <div style="margin-top:24px;text-align:center;">
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn-aksi" style="background:#ffcdd2;color:#c62828;">Logout</button>
            </form>
            <button onclick="closeProfilModal()" class="btn-aksi" style="background:#eee;color:#333;margin-left:8px;">Tutup</button>
        </div>
    </div>
</div>