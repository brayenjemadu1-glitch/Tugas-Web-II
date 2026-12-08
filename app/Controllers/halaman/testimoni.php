<?= $this->extend('layouts/landing') ?>

<?= $this->section('content') ?>
<div class="container py-5 text-white">
    <h1 class="fw-bold text-warning mb-4">Testimoni</h1>
    <div class="card bg-transparent text-white border-light mb-3">
        <div class="card-body">
            <blockquote class="blockquote mb-0">
                <p>"Aplikasi ini sangat membantu kami dalam merekap data panen. Laporan bulanan yang dulu butuh berhari-hari, sekarang bisa langsung jadi."</p>
                <footer class="blockquote-footer text-light">Pak Budi, <cite>Ketua Poktan</cite></footer>
            </blockquote>
        </div>
    </div>
    <a href="<?= base_url('/') ?>" class="btn btn-kuning mt-4">Kembali ke Beranda</a>
</div>
<?= $this->endSection() ?>