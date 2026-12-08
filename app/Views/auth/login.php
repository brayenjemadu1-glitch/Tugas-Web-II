<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Login') ?> | Panen Sawit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        /* --- LATAR BELAKANG HIJAU DENGAN EFEK BERKILAU --- */
        body {
            background: linear-gradient(135deg, #0f9d58 0%, #1abc9c 50%, #0f9d58 100%);
            background-size: 200% 200%;
            animation: gradientBG 10s ease infinite;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            overflow: hidden;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Efek Cahaya Berkilau di Background */
        body::before {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 50%;
            top: 10%;
            left: 10%;
            filter: blur(80px);
            animation: glow 5s infinite alternate;
        }

        body::after {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            bottom: 5%;
            right: 5%;
            filter: blur(100px);
            animation: glow 7s infinite alternate-reverse;
        }

        @keyframes glow {
            0% { transform: scale(1); opacity: 0.5; }
            100% { transform: scale(1.2); opacity: 1; }
        }

        /* --- KARTU LOGIN (GLASSMORPHISM) --- */
        .login-card {
            width: 100%;
            max-width: 400px;
            background: rgba(255, 255, 255, 0.95); /* Efek kaca transparan */
            backdrop-filter: blur(10px);
            border-radius: 24px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2), 0 0 20px rgba(15, 157, 88, 0.3);
            padding: 30px;
            position: relative;
            z-index: 10;
            border: 1px solid rgba(255, 255, 255, 0.5);
        }
/* Logo Aplikasi */
        .app-logo {
            text-align: center;
            margin-bottom: 20px;
            margin-top: -85px; /* Dinaikkan sedikit agar menonjol */
        
        }
        
        /* Desain SVG Logo */
        .app-logo svg {
            width: 130px;
            height: 130px;
            filter: drop-shadow(0 5px 15px rgba(0,0,0,0.2));
        }

        .app-title {
            text-align: center;
            font-weight: 800;
            color: #0f9d58;
            font-size: 1.2rem;
            margin-bottom: 5px;
            text-shadow: 0 0 10px rgba(15, 157, 88, 0.2);
        }

        .app-subtitle {
            text-align: center;
            font-size: 0.8rem;
            color: #666;
            margin-bottom: 25px;
        }

        /* Input Form Modern */
        .form-label {
            font-weight: 600;
            font-size: 0.85rem;
            color: #333;
        }

        .input-group {
            background: #f1f5f9;
            border-radius: 12px;
            border: 1px solid transparent;
            transition: all 0.3s ease;
            margin-bottom: 15px;
        }

        .input-group:focus-within {
            background: #fff;
            border-color: #0f9d58;
            box-shadow: 0 0 0 3px rgba(15, 157, 88, 0.2);
        }

        .input-group-text {
            background: transparent;
            border: none;
            color: #888;
        }

        .form-control {
            background: transparent;
            border: none;
            font-size: 0.9rem;
            padding: 12px 5px;
            box-shadow: none !important;
        }

        /* Tombol Login */
        .btn-login {
            background: linear-gradient(90deg, #0f9d58, #1abc9c);
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-weight: 700;
            font-size: 1rem;
            color: white;
            width: 100%;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(15, 157, 88, 0.4);
            position: relative;
            overflow: hidden;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(15, 157, 88, 0.6);
            color: white;
        }

        /* Efek Berkilau pada Tombol */
        .btn-login::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(120deg, transparent, rgba(255,255,255,0.4), transparent);
            transition: all 0.5s;
        }

        .btn-login:hover::before {
            left: 100%;
        }

        .error-message {
            background: #fee2e2;
            color: #991b1b;
            padding: 10px;
            border-radius: 10px;
            font-size: 0.85rem;
            margin-bottom: 15px;
            text-align: center;
            border: 1px solid #fca5a5;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <!-- Logo SVG Baru -->
        <div class="app-logo">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 200">
                <!-- Lingkaran Luar -->
                <circle cx="100" cy="100" r="95" fill="#0f9d58" stroke="#065f36" stroke-width="6"/>
                <!-- Lingkaran Dalam -->
                <circle cx="100" cy="100" r="85" fill="#ffffff" stroke="#0f9d58" stroke-width="2"/>
                
                <!-- Tulisan Melingkar Atas (SAWIT POKTAN) -->
                <path id="textPathAtas" d="M 40,100 A 60,60 0 0,1 160,100" fill="none" />
                <text font-family="Arial, sans-serif" font-weight="900" font-size="18" fill="#0f9d58" letter-spacing="2">
                    <textPath href="#textPathAtas" startOffset="50%" text-anchor="middle">
                        SAWIT POKTAN
                    </textPath>
                </text>

                <!-- Ikon Pohon Kelapa Sawit -->
                <g transform="translate(100, 110)">
                    <!-- Batang -->
                    <rect x="-5" y="-10" width="10" height="40" fill="#8B4513" rx="3"/>
                    <!-- Daun (Pelepah) -->
                    <path d="M 0,-10 Q -30,-40 -40,-20 Q -20,-15 0,-5" fill="#0f9d58"/>
                    <path d="M 0,-10 Q 30,-40 40,-20 Q 20,-15 0,-5" fill="#0f9d58"/>
                    <path d="M 0,-10 Q -40,-20 -35,5 Q -15,-5 0,-5" fill="#10b981"/>
                    <path d="M 0,-10 Q 40,-20 35,5 Q 15,-5 0,-5" fill="#10b981"/>
                    <path d="M 0,-15 Q -10,-45 10,-45 Q 15,-25 0,-10" fill="#065f36"/>
                    
                    <!-- Buah Sawit -->
                    <circle cx="-8" cy="15" r="6" fill="#f59e0b"/>
                    <circle cx="8" cy="15" r="6" fill="#f59e0b"/>
                    <circle cx="0" cy="22" r="6" fill="#f59e0b"/>
                </g>

                <!-- Tulisan Bawah (MANDIRI) -->
                <text x="100" y="175" font-family="Arial, sans-serif" font-weight="bold" font-size="12" fill="#065f36" text-anchor="middle" letter-spacing="1">
                    MANDIRI
                </text>
            </svg>
        </div>

        <h1 class="app-title">Panen Sawit Poktan</h1>
        <p class="app-subtitle">Kelola data panen sawit dengan mudah</p>

        <!-- Pesan Error -->
        <?php if (session()->getFlashdata('error')): ?>
            <div class="error-message">
                <i class="bi bi-exclamation-triangle-fill"></i> 
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('errors')): ?>
            <div class="error-message">
                <?php foreach (session()->getFlashdata('errors') as $err): ?>
                    <div><i class="bi bi-x-circle-fill"></i> <?= esc($err) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Form Login -->
        <form action="<?= base_url('login') ?>" method="post">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label">Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" name="username" class="form-control" 
                           placeholder="Masukkan username" 
                           value="<?= old('username') ?>" required autofocus>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" class="form-control" 
                           placeholder="Masukkan password" required>
                </div>
            </div>

            <button type="submit" class="btn-login mt-3">
                Masuk <i class="bi bi-arrow-right ms-1"></i>
            </button>
        </form>

        <div class="text-center mt-4">
            <small class="text-muted">Default: <b>admin</b> / <b>admin123</b></small>
        </div>
    </div>

</body>
</html>