<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register - Sistem Administrasi FST</title>
    <link href="https://fonts.googleapis.com/css?family=Montserrat:700,400" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>
    <div class="header">
        <h1>SISTEM ADMINISTRASI</h1>
        <p>Fakultas Sains dan Teknologi - Universitas Bhinneka PGRI</p>
    </div>
    <div class="main-content">
        <div class="register-box">
            <h2>Daftar Mahasiswa</h2>

            @if ($errors->any())
                <div class="error-message">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <input type="text" name="name" placeholder="Nama Lengkap" value="{{ old('name') }}" required>

                <input type="text" name="npm" placeholder="NPM" value="{{ old('npm') }}" required>

                <select name="prodi_id" required>
                    <option value="">-- Pilih Program Studi --</option>
                    @foreach (\App\Models\Prodi::all() as $prodi)
                        <option value="{{ $prodi->id }}" {{ old('prodi_id') == $prodi->id ? 'selected' : '' }}>
                            {{ $prodi->nama_prodi }}
                        </option>
                    @endforeach
                </select>

                <input type="password" name="password" placeholder="Password" required>

                <input type="password" name="password_confirmation" placeholder="Konfirmasi Password" required>

                <input type="hidden" name="role" value="mahasiswa">

                <button type="submit">Daftar</button>
            </form>

            <div class="note">
                Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a>
            </div>
        </div>
    </div>
</body>
</html>