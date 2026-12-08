<?= $this->extend('layouts/landing') ?>

<?= $this->section('content') ?>
<div class="container py-5 text-white" style="max-width: 900px;">
    <h1 class="fw-bold text-warning mb-4">Berita & Artikel Terbaru</h1>
    <p class="lead mb-5">Ikuti perkembangan terbaru seputar teknologi pertanian dan update aplikasi Sawit Panen.</p>

    <div class="row g-4 mb-5">
        <!-- Berita 1 -->
        <div class="col-md-6">
            <div class="card bg-dark text-white border border-secondary h-100 shadow-sm">
                <div class="card-body p-4">
                    <span class="badge bg-success mb-2">Rilis</span>
                    <h5 class="fw-bold text-warning">Peluncuran Sawit Panen Versi 1.0</h5>
                    <p class="text-muted small mb-2"><i class="bi bi-calendar-event me-1"></i> 01 November 2026</p>
                    <p class="text-light small mb-0">Aplikasi versi perdana resmi dirilis. Dilengkapi fitur sistem penggajian hybrid (Janjang & Brondolan) serta cetak Slip Gaji PDF otomatis.</p>
                </div>
            </div>
        </div>
        <!-- Berita 2 -->
        <div class="col-md-6">
            <div class="card bg-dark text-white border border-secondary h-100 shadow-sm">
                <div class="card-body p-4">
                    <span class="badge bg-info text-dark mb-2">Update</span>
                    <h5 class="fw-bold text-warning">Pembaruan UI & Fitur Dark Mode</h5>
                    <p class="text-muted small mb-2"><i class="bi bi-calendar-event me-1"></i> 05 November 2026</p>
                    <p class="text-light small mb-0">Tampilan antarmuka diperbarui agar lebih modern. Pengguna aplikasi sekarang dapat mengganti tema aplikasi menjadi mode gelap (Dark Mode) untuk kenyamanan mata.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center mt-4">
        <a href="<?= base_url('/') ?>" class="btn btn-kuning btn-lg px-5">Kembali ke Beranda</a>
    </div>
</div>
<?= $this->endSection() ?>