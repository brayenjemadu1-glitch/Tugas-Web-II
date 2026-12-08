<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Aplikasi Sawit') ?> | Sistem Panen Sawit</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        body {
            font-size: .9rem;
            background-color: #f1f5f9;
            overflow-x: hidden;
            transition: background-color 0.3s ease, color 0.3s ease;
        }
        
        /* --- SIDEBAR MODERN --- */
        .sidebar {
            min-height: 100vh;
            background: #1e293b;
            color: #cbd5e1;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 1000;
            width: 250px;
            box-shadow: 4px 0 15px rgba(0,0,0,0.2);
            display: flex;
            flex-direction: column;
            transition: margin-left 0.3s ease;
        }
        
        .sidebar .brand {
            color: #fff;
            font-weight: 700;
            padding: 1.2rem 1rem;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.1rem;
            background: linear-gradient(90deg, #0f9d58, #1abc9c);
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .sidebar .brand svg {
            filter: drop-shadow(0 0 5px rgba(255,255,255,0.5));
        }
        
        .sidebar .nav-link {
            color: #cbd5e1;
            padding: .75rem 1rem;
            border-radius: 6px;
            margin: 2px 10px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 500;
            letter-spacing: 0.3px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .sidebar .nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
            padding-left: 20px;
            color: #fff;
        }
        
        .sidebar .nav-link:hover i {
            transform: scale(1.2);
            transition: all 0.3s ease;
            color: #1abc9c;
        }
        
        .sidebar .nav-link.active {
            background: linear-gradient(90deg, #0f9d58, #1abc9c);
            color: white;
            box-shadow: 0 4px 10px rgba(15, 157, 88, 0.4);
        }
        
        .sidebar .nav-link.active i {
            color: white;
        }

        .sidebar-user {
            margin-top: auto;
            padding: 15px;
            border-top: 1px solid #334155;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            color: white;
            background: rgba(0,0,0,0.1);
        }
        
        .content-area {
            margin-left: 250px;
            width: calc(100% - 250px);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
            transition: margin-left 0.3s ease;
        }
        
        .topbar {
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            padding: .75rem 1.5rem;
            position: sticky;
            top: 0;
            z-index: 99;
            transition: background-color 0.3s ease, border-color 0.3s ease;
        }

        canvas {
            max-width: 100% !important;
            height: auto !important;
        }

        .table-responsive {
            overflow-x: auto !important;
            width: 100%;
            display: block;
        }
        .table-responsive::-webkit-scrollbar {
            height: 12px;
        }
        .table-responsive::-webkit-scrollbar-track {
            background: #e2e8f0; 
        }
        .table-responsive::-webkit-scrollbar-thumb {
            background: #94a3b8; 
            border-radius: 6px;
        }

        /* --- TABEL MODERN (GLOBAL) --- */
        .table-modern {
            border-collapse: separate;
            border-spacing: 0 8px;
            width: 100%;
        }
        .table-modern thead th {
            background: linear-gradient(90deg, #0f9d58, #1abc9c);
            color: white;
            border: none;
            padding: 14px 15px;
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            white-space: nowrap;
        }
        .table-modern thead th:first-child { border-radius: 10px 0 0 10px; }
        .table-modern thead th:last-child { border-radius: 0 10px 10px 0; }
        
        .table-modern tbody tr {
            background: #fff;
            box-shadow: 0 2px 5px rgba(0,0,0,0.02);
            transition: background 0.2s ease;
            border-radius: 10px;
        }
        .table-modern tbody tr:hover {
            background: #f0fdf4;
            box-shadow: 0 4px 10px rgba(15, 157, 88, 0.1);
        }
        .table-modern tbody td {
            padding: 12px 15px;
            vertical-align: middle;
            border: none;
            font-size: 0.9rem;
            white-space: nowrap;
        }
        .table-modern tbody td:first-child { border-radius: 10px 0 0 10px; }
        .table-modern tbody td:last-child { border-radius: 0 10px 10px 0; }

        /* Tombol Aksi Tabel */
        .btn-aksi {
            width: 35px;
            height: 35px;
            display: inline-flex !important;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            border: 2px solid transparent;
            opacity: 1 !important;
            visibility: visible !important;
            text-decoration: none;
            margin: 0 2px;
        }
        .btn-aksi.btn-warning { background-color: #ffc107 !important; color: #000 !important; border-color: #e0a800 !important; }
        .btn-aksi.btn-danger { background-color: #dc3545 !important; color: #fff !important; border-color: #bd2130 !important; }
        .btn-aksi:hover { transform: translateY(-2px); box-shadow: 0 4px 8px rgba(0,0,0,0.2); }
        .btn-aksi i { color: inherit !important; opacity: 1 !important; visibility: visible !important; }

        /* 🔥 CSS UNTUK DARK MODE 🔥 */
        [data-bs-theme="dark"] body {
            background-color: #121212 !important;
            color: #e0e0e0;
        }
        [data-bs-theme="dark"] .topbar {
            background-color: #1e1e1e;
            border-bottom-color: #333;
        }
        [data-bs-theme="dark"] .topbar h6 {
            color: #fff !important;
        }
        [data-bs-theme="dark"] .content-area {
            background-color: #121212;
        }
        [data-bs-theme="dark"] .table-modern tbody tr {
            background: #1e1e1e;
            box-shadow: 0 2px 5px rgba(0,0,0,0.3);
        }
        [data-bs-theme="dark"] .table-modern tbody tr:hover {
            background: #2c2c2c;
        }
        [data-bs-theme="dark"] .table-modern tbody td {
            color: #e0e0e0;
        }
        [data-bs-theme="dark"] .card {
            background-color: #1e1e1e;
            border-color: #333;
        }
        [data-bs-theme="dark"] footer {
            background-color: #1e1e1e !important;
            border-top-color: #333 !important;
            color: #888 !important;
        }
        
        @media (max-width: 768px) {
            .sidebar { margin-left: -250px; }
            .sidebar.active { margin-left: 0; }
            .content-area { margin-left: 0; width: 100%; }
        }
    </style>
</head>
<body>

<div class="d-flex">
    <div class="sidebar" id="sidebar">
        <div class="brand">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="28" height="28" fill="#fff">
                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z"/>
                <path d="M12 4c-4.41 0-8 3.59-8 8s3.59 8 8 8 8-3.59 8-8-3.59-8-8-8zm0 14c-3.31 0-6-2.69-6-6s2.69-6 6-6 6 2.69 6 6-2.69 6-6 6z"/>
                <circle cx="12" cy="12" r="3"/>
            </svg>
            Panen Sawit
        </div>
        <nav class="nav flex-column p-2 mt-2">
            <a class="nav-link <?= (uri_string() == 'dashboard') ? 'active' : '' ?>" href="<?= base_url('dashboard') ?>">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a class="nav-link <?= (strpos(uri_string(), 'panen') === 0) ? 'active' : '' ?>" href="<?= base_url('panen') ?>">
                <i class="bi bi-clipboard-data"></i> Data Panen
            </a>
            <a class="nav-link <?= (strpos(uri_string(), 'laporan') === 0 && strpos(uri_string(), 'gaji') === false) ? 'active' : '' ?>" href="<?= base_url('laporan') ?>">
                <i class="bi bi-file-earmark-bar-graph"></i> Laporan Bulanan
            </a>
            <a class="nav-link <?= (strpos(uri_string(), 'laporan/gaji') === 0) ? 'active' : '' ?>" href="<?= base_url('laporan/gaji') ?>">
                <i class="bi bi-cash-coin"></i> Laporan Gaji
            </a>
            <a class="nav-link <?= (strpos(uri_string(), 'kebun') === 0) ? 'active' : '' ?>" href="<?= base_url('kebun') ?>">
                <i class="bi bi-geo-alt"></i> Master Kebun
            </a>
            <a class="nav-link <?= (strpos(uri_string(), 'krani') === 0) ? 'active' : '' ?>" href="<?= base_url('krani') ?>">
                <i class="bi bi-person-badge"></i> Master Krani
            </a>
            <a class="nav-link <?= (strpos(uri_string(), 'pemanen') === 0) ? 'active' : '' ?>" href="<?= base_url('pemanen') ?>">
                <i class="bi bi-person-vcard"></i> Master Pemanen
            </a>
            <a class="nav-link <?= (strpos(uri_string(), 'user') === 0) ? 'active' : '' ?>" href="<?= base_url('user') ?>">
                <i class="bi bi-people"></i> Manajemen User
            </a>
            
            <!-- MENU BACKUP DATABASE (KHUSUS ADMIN) -->
            <?php if (session()->get('role') === 'admin'): ?>
                <a class="nav-link <?= (strpos(uri_string(), 'backup') === 0) ? 'active' : '' ?>" href="<?= base_url('backup') ?>">
                    <i class="bi bi-download"></i> Backup Database
                </a>
            <?php endif; ?>

            <a class="nav-link <?= (strpos(uri_string(), 'profil') === 0) ? 'active' : '' ?>" href="<?= base_url('profil') ?>">
                <i class="bi bi-person-gear"></i> Profil Saya
            </a>
        </nav>

        <div class="sidebar-user">
            <?php if (!empty(session()->get('foto')) && file_exists('uploads/' . session()->get('foto'))): ?>
                <img src="<?= base_url('uploads/' . session()->get('foto')) ?>" alt="Foto" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover; border: 2px solid #10b981;">
            <?php else: ?>
                <i class="bi bi-person-circle fs-3 text-success"></i>
            <?php endif; ?>
            <div class="text-start">
                <div class="fw-bold small text-white"><?= esc(session()->get('nama_lengkap') ?? 'User') ?></div>
                <div class="text-muted" style="font-size: 0.7rem; text-transform: capitalize;"><?= esc(session()->get('role') ?? '-') ?></div>
            </div>
        </div>
    </div>

    <div class="content-area">
        <div class="topbar d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-sm btn-outline-secondary d-md-none" onclick="toggleSidebar()">
                    <i class="bi bi-list"></i>
                </button>
                <h6 class="mb-0 fw-bold text-dark"><?= esc($title ?? '') ?></h6>
            </div>
            
            <div class="d-flex align-items-center gap-3">
                <!-- 🔥 TOMBOL DARK MODE 🔥 -->
                <button id="theme-toggle" class="btn btn-sm btn-outline-secondary rounded-circle" title="Ganti Tema">
                    <i class="bi bi-moon-fill" id="theme-icon"></i>
                </button>

                <div class="dropdown">
                    <a class="btn btn-sm btn-outline-secondary dropdown-toggle d-flex align-items-center gap-2" href="#" data-bs-toggle="dropdown">
                        <?php if (!empty(session()->get('foto')) && file_exists('uploads/' . session()->get('foto'))): ?>
                            <img src="<?= base_url('uploads/' . session()->get('foto')) ?>" alt="Foto" class="rounded-circle" style="width: 30px; height: 30px; object-fit: cover;">
                        <?php else: ?>
                            <i class="bi bi-person-circle fs-5"></i>
                        <?php endif; ?>
                        <?= esc(session()->get('nama_lengkap') ?? 'User') ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="<?= base_url('profil') ?>">
                            <i class="bi bi-person-gear text-primary"></i> Profil Saya
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="<?= base_url('logout') ?>" onclick="return confirm('Yakin ingin logout?')">
                            <i class="bi bi-box-arrow-right text-danger"></i> Logout
                        </a></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="p-4 flex-grow-1">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle"></i> <?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-circle"></i> <?= session()->getFlashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?= $this->renderSection('content') ?>
        </div>
        
        <footer class="text-center text-muted py-3 border-top bg-white mt-auto">
            <small>&copy; <?= date('Y') ?> Sistem Struktur Data Panen Sawit Poktan</small>
        </footer>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Toggle Sidebar Mobile
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('active');
    }

    // 🔥 LOGIKA DARK MODE 🔥
    document.addEventListener('DOMContentLoaded', function() {
        const htmlElement = document.documentElement;
        const themeToggleBtn = document.getElementById('theme-toggle');
        const themeIcon = document.getElementById('theme-icon');

        // Cek tema yang tersimpan
        const currentTheme = localStorage.getItem('theme') ? localStorage.getItem('theme') : 'light';
        
        // Terapkan tema awal
        htmlElement.setAttribute('data-bs-theme', currentTheme);
        updateIcon(currentTheme);

        // Event listener tombol
        themeToggleBtn.addEventListener('click', function() {
            let theme = htmlElement.getAttribute('data-bs-theme');
            let newTheme = (theme === 'light') ? 'dark' : 'light';
            
            htmlElement.setAttribute('data-bs-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateIcon(newTheme);
        });

        // Fungsi ganti ikon
        function updateIcon(theme) {
            if (theme === 'dark') {
                themeIcon.classList.remove('bi-moon-fill');
                themeIcon.classList.add('bi-sun-fill');
                themeToggleBtn.classList.replace('btn-outline-secondary', 'btn-outline-warning');
            } else {
                themeIcon.classList.remove('bi-sun-fill');
                themeIcon.classList.add('bi-moon-fill');
                themeToggleBtn.classList.replace('btn-outline-warning', 'btn-outline-secondary');
            }
        }
    });
</script>
<?= $this->renderSection('scripts') ?>
</body>
</html>