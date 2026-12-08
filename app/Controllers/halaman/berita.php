<?= $this->extend('layouts/landing') ?>

<?= $this->section('content') ?>
<div class="container py-5 text-white">
    <h1 class="fw-bold text-warning mb-4">Berita Terbaru</h1>
    <div class="list-group mb-4">
        <div class="list-group-item bg-transparent text-white border-light">
            <h5 class="mb-1 text-warning">Peluncuran Aplikasi Sawit Panen Versi 1.0</h5>
            <small>Terbaru</small>
            <p class="mb-1">Kami dengan bangga meluncurkan aplikasi Sawit Panen versi 1.0 yang siap digunakan oleh Poktan di seluruh Indonesia.</p>
        </div>
    </div>
    <a href="<?= base_url('/') ?>" class="btn btn-kuning mt-4">Kembali ke Beranda</a>
</div>
<?= $this->endSection() ?>