<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Sistem Panen Sawit') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #1e3a29; min-height: 100vh; display: flex; flex-direction: column; }
        .navbar-custom { background-color: rgba(30, 58, 41, 0.95); padding: 1rem 0; }
        .nav-link { color: #e2e8f0 !important; font-weight: 500; margin: 0 10px; }
        .nav-link:hover { color: #fbbf24 !important; }
        .btn-kuning { background-color: #fbbf24; color: #1e3a29; font-weight: bold; border-radius: 50px; padding: 10px 30px; text-decoration: none; }
        .btn-kuning:hover { background-color: #f59e0b; color: #1e3a29; }
        footer { margin-top: auto; background-color: #0f2419; color: #94a3b8; padding: 20px 0; }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand text-white fw-bold fs-5" href="<?= base_url('/') ?>">🌴 Sawit Panen</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('halaman/tentang') ?>">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('halaman/produk') ?>">Produk</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('halaman/program') ?>">Program</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('halaman/karier') ?>">Karier</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('halaman/berita') ?>">Berita</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('halaman/testimoni') ?>">Testimoni</a></li>
                    <li class="nav-item ms-3">
                        <a href="<?= base_url('login') ?>" class="btn btn-sm btn-outline-light rounded-pill px-3 mt-1">Login</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- KONTEN -->
    <?= $this->renderSection('content') ?>

    <!-- FOOTER -->
    <footer class="text-center">
        <small>&copy; <?= date('Y') ?> Sistem Panen Sawit Poktan. All rights reserved.</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>