<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Sistem Panen Sawit') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        /* Kunci layar agar tidak bisa di-scroll */
        html, body {
            height: 100vh;
            overflow: hidden; /* Menghilangkan scrollbar */
            margin: 0;
            background-color: #1e3a29;
        }

        /* Layout Utama */
        .main-wrapper {
            height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* NAVBAR */
        .navbar-custom {
            background-color: rgba(30, 58, 41, 0.95);
            padding: 0.8rem 0;
            flex-shrink: 0;
        }
        .navbar-brand {
            color: #fff !important;
            font-weight: 700;
        }
        .nav-link {
            color: #e2e8f0 !important;
            font-weight: 500;
            margin: 0 8px;
            font-size: 0.9rem;
        }
        .nav-link:hover {
            color: #fbbf24 !important;
        }
        .btn-login-nav {
            color: #fff;
            border: 1px solid #fff;
            border-radius: 50px;
            padding: 5px 20px;
            text-decoration: none;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }
        .btn-login-nav:hover {
            background-color: #fbbf24;
            border-color: #fbbf24;
            color: #1e3a29;
        }

        /* HERO SECTION */
        .hero-section {
            flex-grow: 1;
            position: relative;
            display: flex;
            align-items: center;
            background-image: 
                linear-gradient(rgba(30, 58, 41, 0.75), rgba(30, 58, 41, 0.75)), 
                url('<?= base_url('images/bg_sawit.jpg') ?>');
            background-size: cover;
            background-position: center;
            overflow: hidden;
        }

        /* Kolom Kiri: Teks */
        .hero-text {
            color: white;
            z-index: 2;
        }
        .hero-text h1 {
            font-size: 2.8rem;
            font-weight: 800;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.7);
            line-height: 1.2;
        }
        .highlight-text {
            color: #fbbf24;
        }
        .hero-text p {
            font-size: 0.95rem;
            opacity: 0.9;
        }

        /* Kolom Kanan: Foto */
        .hero-image-container {
            position: relative;
            z-index: 2;
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: flex-end;
        }
        .hero-image {
            max-height: 100%;
            width: auto;
            object-fit: contain;
            filter: drop-shadow(0 0 15px rgba(0,0,0,0.5));
        }

        /* SECTION BAWAH */
        .about-section {
            flex-shrink: 0;
            background-color: #3b5e42;
            color: white;
            padding: 20px 0;
        }

        .btn-kuning {
            background-color: #fbbf24;
            color: #1e3a29;
            font-weight: bold;
            border-radius: 50px;
            padding: 8px 25px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }
        .btn-kuning:hover {
            background-color: #f59e0b;
            color: #1e3a29;
            transform: scale(1.05);
        }

        /* Maskot */
        .maskot-icon {
            font-size: 5rem;
            color: #fbbf24;
            filter: drop-shadow(0 5px 10px rgba(0,0,0,0.4));
        }

        .app-title {
            font-size: 1.8rem;
            color: #fbbf24;
            margin-bottom: 0;
        }

        .info-title {
            font-size: 1.1rem;
            line-height: 1.4;
        }
    </style>
</head>
<body>

<div class="main-wrapper">

    <!-- NAVBAR LENGKAP -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="<?= base_url('/') ?>">
                🌴 Sawit Panen
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('halaman/tentang') ?>">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('halaman/produk') ?>">Produk</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('halaman/program') ?>">Program</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('halaman/karier') ?>">Karier</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('halaman/berita') ?>">Berita</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('halaman/testimoni') ?>">Testimoni</a></li>
                    <li class="nav-item ms-3">
                        <a href="<?= base_url('login') ?>" class="btn-login-nav">
                            <i class="bi bi-box-arrow-in-right"></i> Login
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <section class="hero-section">
        <div class="container h-100">
            <div class="row h-100 align-items-center">
                
                <!-- KOLOM KIRI: Teks -->
                <div class="col-md-6 hero-text">
                    <h1>Menghadirkan<br>
                    <span class="highlight-text">Kesejahteraan</span><br>
                    bagi <span class="highlight-text">Masyarakat & Dunia</span>
                    </h1>
                    <p class="mt-3">Sistem informasi panen sawit terintegrasi untuk memudahkan Poktan dalam mengelola data anggota, hasil panen, dan laporan keuangan.</p>
                </div>

                <!-- KOLOM KANAN: Foto -->
                <div class="col-md-6 hero-image-container">
                    <img src="<?= base_url('images/latar_sawit.jpg') ?>" alt="Foto Sawit" class="hero-image">
                </div>

            </div>
        </div>
    </section>

    <!-- SECTION BAWAH -->
    <section class="about-section">
        <div class="container">
            <div class="row align-items-center">
                
                <!-- Kiri: Maskot & Judul -->
                <div class="col-md-4 d-flex justify-content-center align-items-center gap-3">
                    <i class="bi bi-tree-fill maskot-icon"></i>
                    <h1 class="fw-bold app-title">Sawit<br>Panen</h1>
                </div>
                
                <!-- Kanan: Info & Tombol -->
                <div class="col-md-8">
                    <h3 class="fw-bold info-title mb-2">
                        Inovator Terbaik yang 
                        <span class="highlight-text">Meningkatkan Kualitas Hidup</span> 
                        Semua Orang dalam Industri Kelapa Sawit
                    </h3>
                    <a href="<?= base_url('login') ?>" class="btn btn-kuning mt-2">Masuk Aplikasi</a>
                </div>

            </div>
        </div>
    </section>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/js/bootstrap.bundle.min.js"></script>
</body>
</html>