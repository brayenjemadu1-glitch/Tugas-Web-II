<?= $this->extend('layouts/landing') ?>

<?= $this->section('content') ?>
<div class="container py-5 text-white" style="max-width: 900px;">
    <h1 class="fw-bold text-warning mb-4">Produk Unggulan Kami</h1>
    <p class="lead mb-5">Kami menyediakan solusi digital terintegrasi untuk memodernisasi pengelolaan kebun kelapa sawit Anda.</p>

    <div class="row g-4 mb-5">
        <!-- Produk 1 -->
        <div class="col-md-6">
            <div class="p-4 bg-dark rounded border border-secondary h-100 shadow-sm">
                <h4 class="text-warning mb-3"><i class="bi bi-app-indicator me-2"></i> Sawit Panen Web-App</h4>
                <p class="text-light small mb-0">Sistem informasi manajemen panen berbasis web. Mencatat tiket panen, mengelola data Krani & Pemanen, serta memantau hasil panen harian secara real-time langsung dari browser.</p>
            </div>
        </div>
        <!-- Produk 2 -->
        <div class="col-md-6">
            <div class="p-4 bg-dark rounded border border-secondary h-100 shadow-sm">
                <h4 class="text-warning mb-3"><i class="bi bi-calculator me-2"></i> Payroll Hybrid System</h4>
                <p class="text-light small mb-0">Sistem penggajian otomatis khusus perkebunan. Menghitung upah pemanen berdasarkan dua komponen: Jumlah Janjang dan Berat Brondolan (Kg) sesuai tarif yang dinamis.</p>
            </div>
        </div>
        <!-- Produk 3 -->
        <div class="col-md-6">
            <div class="p-4 bg-dark rounded border border-secondary h-100 shadow-sm">
                <h4 class="text-warning mb-3"><i class="bi bi-file-earmark-excel me-2"></i> Smart Reporting</h4>
                <p class="text-light small mb-0">Laporan bulanan yang dapat diekspor ke Excel dan PDF. Dilengkapi fitur cetak Slip Gaji Pemanen profesional yang siap diserahkan ke masing-masing pekerja.</p>
            </div>
        </div>
        <!-- Produk 4 -->
        <div class="col-md-6">
            <div class="p-4 bg-dark rounded border border-secondary h-100 shadow-sm">
                <h4 class="text-warning mb-3"><i class="bi bi-shield-check me-2"></i> Secure Backup</h4>
                <p class="text-light small mb-0">Menjaga aset data perusahaan Anda dengan fitur backup database satu klik. Sistem keamanan login multi-user (Admin, Krani, Manajer) dengan hak akses terpisah.</p>
            </div>
        </div>
    </div>

    <div class="text-center mt-4">
        <a href="<?= base_url('/') ?>" class="btn btn-kuning btn-lg px-5">Kembali ke Beranda</a>
    </div>
</div>
<?= $this->endSection() ?>