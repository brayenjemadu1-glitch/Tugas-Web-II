<?= $this->extend('layouts/landing') ?>

<?= $this->section('content') ?>
<div class="container py-5 text-white" style="max-width: 900px;">
    <h1 class="fw-bold text-warning mb-4">Tentang Aplikasi Kami</h1>
    
    <p class="lead mb-4">
        <strong>Sawit Panen</strong> adalah platform digital terintegrasi yang dirancang khusus untuk menjawab tantangan operasional di industri kelapa sawit. Kami membantu Poktan, Koperasi, dan Perusahaan perkebunan dalam mengelola data panen secara akurat, transparan, dan efisien.
    </p>

    <h4 class="text-warning mt-5 mb-3 fw-bold">Apa yang Bisa Aplikasi Ini Lakukan?</h4>
    
    <div class="row g-4 mb-5">
        <!-- Fitur 1 -->
        <div class="col-md-6">
            <div class="p-3 bg-dark rounded border border-secondary h-100">
                <h5 class="text-warning"><i class="bi bi-clipboard-data me-2"></i> Pencatatan Panen Digital</h5>
                <p class="text-light mb-0 small">Mencatat tiket panen harian tanpa risiko data ganda. Terintegrasi langsung dengan Master Kebun (TPH), Krani, dan Pemanen.</p>
            </div>
        </div>
        <!-- Fitur 2 -->
        <div class="col-md-6">
            <div class="p-3 bg-dark rounded border border-secondary h-100">
                <h5 class="text-warning"><i class="bi bi-cash-coin me-2"></i> Sistem Penggajian Hybrid</h5>
                <p class="text-light mb-0 small">Hitung upah pemanen secara otomatis berdasarkan dua komponen: Jumlah Janjang dan Berat Brondolan (Kg), sesuai tarif yang Anda tentukan.</p>
            </div>
        </div>
        <!-- Fitur 3 -->
        <div class="col-md-6">
            <div class="p-3 bg-dark rounded border border-secondary h-100">
                <h5 class="text-warning"><i class="bi bi-printer me-2"></i> Cetak Slip Gaji & Laporan</h5>
                <p class="text-light mb-0 small">Cetak slip gaji pemanen secara profesional (PDF), serta ekspor laporan bulanan ke format Excel dan PDF untuk kebutuhan audit.</p>
            </div>
        </div>
        <!-- Fitur 4 -->
        <div class="col-md-6">
            <div class="p-3 bg-dark rounded border border-secondary h-100">
                <h5 class="text-warning"><i class="bi bi-shield-lock me-2"></i> Keamanan & Backup Data</h5>
                <p class="text-light mb-0 small">Sistem login multi-user (Admin/Krani), proteksi data, serta fitur backup database satu klik untuk mencegah kehilangan data.</p>
            </div>
        </div>
    </div>

    <h4 class="text-warning mb-3 fw-bold">Mengapa Memilih Sawit Panen?</h4>
    <ul class="lead text-light mb-5">
        <li class="mb-2"><strong>Efisiensi Waktu:</strong> Mengubah proses rekap manual yang memakan waktu berhari-hari menjadi hitungan detik.</li>
        <li class="mb-2"><strong>Akurasi Tinggi:</strong> Meminimalisir kesalahan hitung (human error) dalam penentuan upah pemanen.</li>
        <li class="mb-2"><strong>Berbasis Web:</strong> Dapat diakses dengan mudah melalui komputer kantor maupun HP di lapangan (selama terhubung internet).</li>
    </ul>

    <div class="text-center mt-5">
        <a href="<?= base_url('/') ?>" class="btn btn-kuning btn-lg px-5">Kembali ke Beranda</a>
    </div>
</div>
<?= $this->endSection() ?>