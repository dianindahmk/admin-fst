<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Reset Password - Sistem Administrasi FST</title>
    <link href="https://fonts.googleapis.com/css?family=Montserrat:700,400" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>
    <div class="header">
        <h1>SISTEM ADMINISTRASI</h1>
        <p>Fakultas Sains dan Teknologi - Universitas Bhinneka PGRI</p>
    </div>
    <div class="main-content">
        <div class="login-box">
            <h2 style="margin-bottom:18px;">RESET PASSWORD</h2>
            <div style="margin-bottom:18px;color:#444;font-size:1em;">
                Masukkan Username Anda untuk mengganti password.<br>
                <span style="color:#888;font-size:0.97em;">(Mahasiswa: gunakan NPM sebagai username)</span>
            </div>
            @if (session('status'))
                <div style="color: #388e3c; margin-bottom: 10px;">
                    {{ session('status') }}
                </div>
            @endif
            @if ($errors->any())
                <div style="color: #D02C2C; margin-bottom: 10px;">
                    {{ $errors->first() }}
                </div>
            @endif
            <form method="POST" action="{{ route('password.update.custom') }}">
                @csrf
                <input type="text" name="username" placeholder="Username" required autofocus value="{{ old('username') }}">
                <input type="password" name="password" placeholder="Password Baru" required>
                <input type="password" name="password_confirmation" placeholder="Konfirmasi Password Baru" required>
                <button type="submit" style="margin-top:10px;">Simpan Password</button>
            </form>
        </div>
    </div>
</body>
</html>
