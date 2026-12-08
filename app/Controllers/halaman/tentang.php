<?= $this->extend('layouts/landing') ?>

<?= $this->section('content') ?>
<div class="container py-5 text-white">
    <h1 class="fw-bold text-warning mb-4">Tentang Kami</h1>
    <p class="lead">Sawit Panen adalah sistem informasi terintegrasi yang didedikasikan untuk memajukan industri kelapa sawit Indonesia, khususnya untuk kesejahteraan para petani dan Poktan.</p>
    <p>Kami percaya bahwa dengan digitalisasi, pengelolaan data panen menjadi lebih transparan, akurat, dan efisien. Aplikasi ini dirancang untuk memudahkan pencatatan harian, pelaporan bulanan, hingga perhitungan upah pemanen.</p>
    <a href="<?= base_url('/') ?>" class="btn btn-kuning mt-4">Kembali ke Beranda</a>
</div>
<?= $this->endSection() ?>