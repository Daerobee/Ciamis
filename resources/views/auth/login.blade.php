<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Telur Ciamis</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #f8fafc, #e2e8f0);
        }

        .auth-container {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            padding: 36px;
            border-radius: 18px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
        }

        .brand {
            text-align: center;
            margin-bottom: 28px;
        }

        .brand h1 {
            font-size: 28px;
            color: #1e293b;
            margin-bottom: 8px;
        }

        .brand p {
            color: #64748b;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #334155;
            font-size: 14px;
            font-weight: 600;
        }

        .form-control {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            outline: none;
            font-size: 14px;
            transition: 0.2s ease;
        }

        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .auth-btn {
            width: 100%;
            border: none;
            background: #2563eb;
            color: white;
            padding: 13px;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s ease;
        }

        .auth-btn:hover {
            background: #1d4ed8;
        }

        .extra-text {
            text-align: center;
            margin-top: 18px;
            font-size: 13px;
            color: #64748b;
            line-height: 1.7;
        }

        .extra-text a {
            color: #2563eb;
            text-decoration: none;
            font-weight: 600;
        }

        .extra-text a:hover {
            text-decoration: underline;
        }

        .demo-info {
            margin-top: 20px;
            padding: 12px;
            border-radius: 12px;
            background: #f8fafc;
            color: #475569;
            font-size: 13px;
            line-height: 1.5;
        }

        @media (max-width: 480px) {
            .auth-container {
                margin: 20px;
                padding: 28px 22px;
            }
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="brand">
            <h1>Login</h1>
            <p>Sistem Pendataan dan Penjualan Telur Ciamis</p>
        </div>
        
        @if (session('success'))
        <div style="margin-bottom: 15px; padding: 12px; background: #dcfce7; color: #166534; border-radius: 10px; font-size: 14px;">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div style="margin-bottom: 15px; padding: 12px; background: #fee2e2; color: #991b1b; border-radius: 10px; font-size: 14px;">
            {{ $errors->first() }}
        </div>
    @endif

        <form method="POST" action="/login">
            @csrf

            <div class="form-group">
                <label for="login">Username / No. HP</label>
                <input
                    type="text"
                    id="login"
                    name="login"
                    class="form-control"
                    placeholder="Masukkan email, username, atau no. HP"
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control"
                    placeholder="Masukkan password"
                >
            </div>

            <button type="submit" class="auth-btn">Masuk</button>
        </form>

        <p class="extra-text">
            Belum punya akun?
            <a href="/register">Daftar sekarang</a>
        </p>

        <div class="demo-info">
            Login sudah aktif. Gunakan email atau nomor HP yang terdaftar untuk masuk ke sistem.
        </div>
    </div>
</body>
</html>
