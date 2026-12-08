<?= $this->extend('layouts/landing') ?>

<?= $this->section('content') ?>
<div class="container py-5 text-white">
    <h1 class="fw-bold text-warning mb-4">Program Kami</h1>
    <p class="lead">Kami memiliki program unggulan untuk mendukung petani sawit:</p>
    <ol class="lead">
        <li><strong>Digitalisasi Poktan</strong> - Membantu poktan beralih dari pencatatan manual ke sistem digital.</li>
        <li><strong>Pelatihan Pemanfaatan Teknologi</strong> - Edukasi bagi petugas dan krani dalam menggunakan aplikasi.</li>
        <li><strong>Pendampingan Berkelanjutan</strong> - Support teknis dan pembaruan fitur sesuai kebutuhan lapangan.</li>
    </ol>
    <a href="<?= base_url('/') ?>" class="btn btn-kuning mt-4">Kembali ke Beranda</a>
</div>
<?= $this->endSection() ?>