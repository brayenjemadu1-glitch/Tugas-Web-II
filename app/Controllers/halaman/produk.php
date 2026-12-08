<?= $this->extend('layouts/landing') ?>

<?= $this->section('content') ?>
<div class="container py-5 text-white">
    <h1 class="fw-bold text-warning mb-4">Produk Kami</h1>
    <p class="lead">Kami menyediakan solusi digital berupa:</p>
    <ul class="lead">
        <li><strong>Sistem Informasi Panen Sawit</b></strong> - Pencatatan tiket panen, data anggota, dan master TPH.</li>
        <li><strong>Laporan Otomatis</strong> - Rekap bulanan dan laporan gaji pemanen yang bisa di-ekspor ke Excel dan PDF.</li>
        <li><strong>Backup Otomatis</strong> - Menjaga keamanan data Anda dengan satu klik.</li>
    </ul>
    <a href="<?= base_url('/') ?>" class="btn btn-kuning mt-4">Kembali ke Beranda</a>
</div>
<?= $this->endSection() ?>