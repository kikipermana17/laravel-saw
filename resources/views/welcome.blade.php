<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Presensi Karyawan</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Overpass', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .welcome-container {
            text-align: center;
            color: white;
        }
        .welcome-container h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        .welcome-container p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
        }
        .btn-welcome {
            background: white;
            color: #667eea;
            padding: 12px 30px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s ease;
        }
        .btn-welcome:hover {
            background: #f8f9fa;
            transform: translateY(-2px);
            text-decoration: none;
            color: #667eea;
        }
    </style>
</head>
<body>
    <div class="welcome-container">
        <h1>Presensi Karyawan</h1>
        <p>Sistem Manajemen Kehadiran dan Kinerja Karyawan</p>
        <a href="{{ route('login') }}" class="btn-welcome">Masuk ke Sistem</a>
    </div>
</body>
</html>
