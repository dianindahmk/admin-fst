<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Sistem Administrasi FST</title>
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
            <h2>Login ke Akun Anda</h2>
            @if ($errors->any())
                <div style="color: #D02C2C; margin-bottom: 10px;">
                    {{ $errors->first() }}
                </div>
            @endif
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <input type="text" name="username" placeholder="Username" required autofocus value="{{ old('username') }}">
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit">Login</button>
            </form>
            <div class="help">
                Lupa Password?<br>
                Hubungi Admin Fakultas<br>
                untuk <a href="{{ route('password.reset.custom') }}" style="color:#C62828;font-weight:600;text-decoration:none;">ganti password</a><br>
            </div>
            <div class="register-link" style="margin-top:18px;">
                Belum punya akun? <a href="{{ route('register') }}" style="color:#C62828;font-weight:600;text-decoration:none;">Daftar di sini</a>
            </div>
        </div>
    </div>
</body>
</html>