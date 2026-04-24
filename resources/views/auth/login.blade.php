<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — SGEC</title>
    
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;900&display=swap" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --semo-blue: #1e3a5a;
            --semo-green: #56a36c;
            --benin-green: #008751;
            --benin-yellow: #FCD116;
            --benin-red: #E8112D;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--semo-blue);
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }

        .background-illustration {
            position: fixed;
            bottom: -50px;
            left: -50px;
            width: 600px;
            opacity: 0.15;
            z-index: 0;
            pointer-events: none;
        }
        .background-illustration img {
            width: 100%;
            height: auto;
        }

        /* Header Branding */
        .header-branding {
            text-align: center;
            color: white;
            padding-top: 30px;
            padding-bottom: 20px;
        }
        .logo-main {
            font-size: 45px;
            font-weight: 900;
            letter-spacing: 15px;
            margin-right: -15px;
            text-transform: uppercase;
            line-height: 1;
            margin-bottom: 8px;
        }
        .logo-sub {
            font-size: 11px;
            letter-spacing: 2px;
            font-weight: 600;
            text-transform: uppercase;
            opacity: 0.9;
        }
        .flag-line {
            display: flex;
            height: 3px;
            width: 150px;
            margin: 15px auto 0;
            border-radius: 2px;
            overflow: hidden;
        }

        /* Main Section */
        .main-container {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            max-width: 1200px;
            margin: 0 auto;
            width: 100%;
            padding: 20px;
            gap: 80px;
            position: relative;
            z-index: 10;
        }

        .illustration-area {
            flex: 1;
            display: none;
        }
        @media (min-width: 1024px) {
            .illustration-area {
                display: block;
            }
        }
        .illustration-area img {
            width: 100%;
            height: auto;
        }

        /* Login Card */
        .login-card {
            background-color: #ffffff;
            opacity: 1;
            border-radius: 12px;
            width: 100%;
            max-width: 380px;
            padding: 30px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.4);
            position: relative;
            z-index: 20;
        }
        .login-card h2 {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 25px;
            color: #1a1a1a;
        }

        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #444;
            margin-bottom: 6px;
        }
        .form-group label span {
            color: #ff4d4d;
        }

        .input-control {
            width: 100%;
            border: 1.5px solid #e0e0e0;
            border-radius: 6px;
            padding: 10px 14px;
            font-size: 14px;
            font-weight: 500;
            outline: none;
            transition: border-color 0.2s;
            box-sizing: border-box;
        }
        .input-control:focus {
            border-color: var(--semo-green);
        }

        .password-wrapper {
            position: relative;
        }
        .password-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #888;
            cursor: pointer;
            font-size: 18px;
        }

        .btn-login {
            width: 100%;
            background-color: var(--semo-green);
            color: white;
            border: none;
            border-radius: 6px;
            padding: 14px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.2s;
            margin-top: 5px;
        }
        .btn-login:hover {
            background-color: #4a8d5c;
        }

        /* FooterNational Strip */
        .national-strip {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 10px;
            display: flex;
        }
        .bg-g { background-color: var(--benin-green); flex: 1; }
        .bg-y { background-color: var(--benin-yellow); flex: 1; }
        .bg-r { background-color: var(--benin-red); flex: 1; }

        .error-box {
            background-color: #fff5f5;
            border: 1px solid #feb2b2;
            color: #c53030;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }
    </style>
</head>
<body>

    <div class="background-illustration">
        <img src="{{ asset('img/letter.png') }}" alt="">
    </div>

    <header class="header-branding">
        <div class="logo-main">S G E C</div>
        <div class="logo-sub">Système de gestion Électronique de courriers</div>
        <div class="flag-line">
            <div class="bg-g"></div>
            <div class="bg-y"></div>
            <div class="bg-r"></div>
        </div>
    </header>

    <main class="main-container">
        {{-- Login Card --}}
        <div class="login-card">
            <h2>Connexion</h2>

            @if(session('error'))
            <div class="error-box">
                <i class="bi bi-exclamation-circle-fill"></i>
                {{ session('error') }}
            </div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf
                
                <div class="form-group">
                    <label>Email <span>*</span></label>
                    <input type="email" name="email" class="input-control" required autoFocus value="{{ old('email') }}">
                </div>

                <div class="form-group">
                    <label>Mot de passe <span>*</span></label>
                    <div class="password-wrapper">
                        <input type="password" name="password" id="password" class="input-control" required>
                        <i class="bi bi-eye password-toggle" id="eye-icon" onclick="togglePassword()"></i>
                    </div>
                </div>

                <button type="submit" class="btn-login">Se connecter</button>
            </form>
        </div>
    </main>

    <div class="national-strip">
        <div class="bg-g"></div>
        <div class="bg-y"></div>
        <div class="bg-r"></div>
    </div>

    <script>
        function togglePassword() {
            const pwd = document.getElementById('password');
            const icon = document.getElementById('eye-icon');
            if (pwd.type === 'password') {
                pwd.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                pwd.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        }
    </script>
</body>
</html>