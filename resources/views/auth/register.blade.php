<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun — JPhone</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <style>
        .login-page {
            min-height: 100vh;
            background: #f5f5f7;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            font-family: "Inter", sans-serif;
        }
        .login-card {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            border: 1px solid #e5e5e7;
            border-radius: 24px;
            padding: 36px 32px;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.06);
        }
        .login-brand {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 10px;
        }
        .login-brand h1 {
            font-family: "Comfortaa", cursive;
            font-size: 32px;
            color: #1d1d1f;
        }
        .login-brand img {
            width: 44px;
            height: auto;
        }
        .login-subtitle {
            text-align: center;
            color: #6e6e73;
            font-size: 14px;
            margin-bottom: 24px;
        }
        .login-alert {
            padding: 12px 14px;
            border-radius: 12px;
            font-size: 13px;
            margin-bottom: 18px;
        }
        .login-alert-info {
            background: #eff6ff;
            color: #1e40af;
            border: 1px solid #bfdbfe;
        }
        .login-alert-error {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }
        .login-field {
            margin-bottom: 16px;
        }
        .login-field label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #1d1d1f;
            margin-bottom: 8px;
        }
        .login-field input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #d2d2d7;
            border-radius: 12px;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .login-field input:focus {
            border-color: #1d1d1f;
            box-shadow: 0 0 0 3px rgba(29, 29, 31, 0.08);
        }
        .login-submit {
            width: 100%;
            padding: 13px 16px;
            background: #1d1d1f;
            color: #ffffff;
            border: none;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s ease, transform 0.2s ease;
        }
        .login-submit:hover {
            background: #3a3a3c;
            transform: translateY(-1px);
        }
        .login-switch {
            text-align: center;
            margin-top: 18px;
            font-size: 13px;
            color: #6e6e73;
        }
        .login-switch a {
            color: #1d1d1f;
            font-weight: 600;
            text-decoration: none;
        }
        .login-switch a:hover {
            text-decoration: underline;
        }
        .login-back {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            width: 100%;
            margin-top: 14px;
            color: #6e6e73;
            font-size: 13px;
            text-decoration: none;
        }
        .login-back:hover {
            color: #1d1d1f;
        }
    </style>
</head>
<body class="login-page">
    <div class="login-card">
        <div class="login-brand">
            <h1>JPhone</h1>
            <img src="{{ asset('asset/logo.png') }}" alt="JPhone Logo">
        </div>
        <p class="login-subtitle">Buat Akun Baru di JPhone</p>

        @if (session('info'))
            <div class="login-alert login-alert-info">
                {{ session('info') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="login-alert login-alert-error">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('register.store') }}" method="POST">
            @csrf

            <div class="login-field">
                <label for="name">Nama Lengkap</label>
                <input
                    type="text"
                    name="name"
                    id="name"
                    value="{{ old('name') }}"
                    placeholder="Nama lengkap Anda"
                    required
                    autofocus
                >
            </div>

            <div class="login-field">
                <label for="email">Email</label>
                <input
                    type="email"
                    name="email"
                    id="email"
                    value="{{ old('email') }}"
                    placeholder="email@example.com"
                    required
                >
            </div>

            <div class="login-field">
                <label for="password">Password</label>
                <input
                    type="password"
                    name="password"
                    id="password"
                    placeholder="Minimal 6 karakter"
                    required
                >
            </div>

            <div class="login-field">
                <label for="password_confirmation">Konfirmasi Password</label>
                <input
                    type="password"
                    name="password_confirmation"
                    id="password_confirmation"
                    placeholder="Ulangi password"
                    required
                >
            </div>

            <button type="submit" class="login-submit">
                Buat Akun
            </button>
        </form>

        <p class="login-switch">
            Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
        </p>

        <a href="{{ route('home') }}" class="login-back">
            <i class="fa-solid fa-arrow-left"></i>
            Kembali ke Beranda Toko
        </a>
    </div>
</body>
</html>
