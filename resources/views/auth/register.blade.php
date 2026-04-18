<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Sistem Telur Ciamis</title>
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
            padding: 20px;
        }

        .auth-container {
            width: 100%;
            max-width: 460px;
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
                padding: 28px 22px;
            }
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="brand">
            <h1>Register</h1>
            <p>Buat akun untuk mengakses sistem</p>
        </div>

        <form method="POST" action="/register">
            @csrf

            <div class="form-group">
                <label for="name">Nama Lengkap</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    class="form-control"
                    placeholder="Masukkan nama lengkap"
                >
            </div>

            <div class="form-group">
                <label for="phone">No. HP / WhatsApp</label>
                <input
                    type="tel"
                    id="phone"
                    name="phone"
                    class="form-control"
                    placeholder="Contoh: 081234567890"
                >
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control"
                    placeholder="Masukkan email"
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

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password</label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    class="form-control"
                    placeholder="Ulangi password"
                >
            </div>

            <button type="submit" class="auth-btn">Daftar</button>
        </form>

        <p class="extra-text">
            Sudah punya akun?
            <a href="/login">Masuk di sini</a>
        </p>

        <div class="demo-info">
            Form ini sudah terhubung ke database dan akan membuat akun user baru setelah data valid.
        </div>
    </div>
</body>
</html>
