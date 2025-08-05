<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts & Icons (optional, mirip gambar) -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Roboto', sans-serif;
            background-image: url('{{ asset("assets/img/bg.jpg") }}');
            background-size: cover;
            background-position: center;
            height: 100vh;
            overflow: hidden;
        }

        .login-container {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 2rem;
            width: 350px;
            backdrop-filter: blur(10px);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
            color: white;
        }

        .login-card h3 {
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .form-control {
            background: transparent;
            border: 1px solid #ccc;
            color: white;
        }

        .form-control::placeholder {
            color: #ddd;
        }

        .form-check-label {
            color: white;
        }

        .extra-links {
            display: flex;
            justify-content: space-between;
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }

        .extra-links a {
            color: #ddd;
            text-decoration: none;
        }

        .extra-links a:hover {
            text-decoration: underline;
        }

        .btn-login {
            background-color: white;
            color: black;
            border-radius: 25px;
        }

        .bottom-text {
            margin-top: 1rem;
            text-align: center;
            font-size: 0.9rem;
        }

        .bottom-text a {
            color: #ddd;
            text-decoration: none;
        }

        .bottom-text a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="login-container">
    <div class="login-card">
        <h3>Login</h3>
        <form method="POST" action="{{ route('login') }}">
            @csrf

            @if($errors->any())
                <div class="alert alert-danger text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="mb-3">
                <div class="input-group">
                    <span class="input-group-text bg-transparent border-0 text-white"><i class="bi bi-person"></i></span>
                    <input type="email" class="form-control" placeholder="Username" name="email" required autofocus>
                </div>
            </div>

            <div class="mb-3">
                <div class="input-group">
                    <span class="input-group-text bg-transparent border-0 text-white"><i class="bi bi-lock"></i></span>
                    <input type="password" class="form-control" placeholder="Password" name="password" required>
                </div>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-login">Login</button>
            </div>

            <div class="bottom-text">
                Don't have an account? <a href="#">Register</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>

