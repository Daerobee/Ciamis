<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Telur Ciamis')</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            margin: 0;
            padding: 0;
            background: #f8fafc;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 30px 20px;
        }

        .navbar {
            background: #2563eb;
            color: white;
            padding: 16px 20px;
        }

        .navbar h1 {
            margin: 0;
            font-size: 22px;
        }

        .card {
            background: white;
            border-radius: 14px;
            padding: 24px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.08);
            margin-top: 24px;
        }

        button {
            border: none;
            background: #dc2626;
            color: white;
            padding: 10px 16px;
            border-radius: 10px;
            cursor: pointer;
        }

        button:hover {
            background: #b91c1c;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>Sistem Telur Ciamis</h1>
    </div>

    <div class="container">
        <div class="card">
            @yield('content')
        </div>
    </div>
</body>
</html>