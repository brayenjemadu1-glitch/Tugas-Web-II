<?= $this->extend('layouts/landing') ?>

<?= $this->section('content') ?>
<div class="container py-5 text-white" style="max-width: 900px;">
    <h1 class="fw-bold text-warning mb-4">Karier Bersama Kami</h1>
    <p class="lead mb-5">Bergabunglah untuk membangun ekosistem digital pertanian Indonesia yang lebih maju dan sejahtera.</p>

    <div class="card bg-dark text-white border-secondary shadow-sm mb-4">
        <div class="card-body p-4">
            <h4 class="text-warning fw-bold">Saat Ini Belum Ada Lowongan</h4>
            <p class="mb-4 text-light">Kami sedang tidak membuka lowongan pekerjaan. Namun, kami selalu terbuka untuk talenta terbaik yang ingin berkontribusi di bidang AgriTech.</p>
            <hr class="border-secondary">
            <p class="mb-0"><strong>Kirimkan CV & Portofolio Anda ke:</strong></p>
            <p class="text-warning fs-5"><i class="bi bi-envelope me-2"></i> hrd@sawitpanen.com</p>
        </div>
    </div>

    <div class="text-center mt-5">
        <a href="<?= base_url('/') ?>" class="btn btn-kuning btn-lg px-5">Kembali ke Beranda</a>
    </div>
</div>
<?= $this->endSection() ?>