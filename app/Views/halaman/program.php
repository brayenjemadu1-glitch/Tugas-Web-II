<?= $this->extend('layouts/landing') ?>

<?= $this->section('content') ?>
<div class="container py-5 text-white" style="max-width: 900px;">
    <h1 class="fw-bold text-warning mb-4">Program Pendampingan</h1>
    <p class="lead mb-5">Kami tidak hanya menjual aplikasi, tapi juga membantu Anda bertransformasi dari sistem manual ke sistem digital.</p>

    <ul class="list-group list-group-flush bg-transparent mb-5">
        <li class="list-group-item bg-transparent text-white border-secondary py-3">
            <h5 class="text-warning fw-bold"><i class="bi bi-1-circle-fill me-2"></i> Digitalisasi Poktan & Koperasi</h5>
            <p class="mb-0 text-light">Membantu proses migrasi data (Pemanen, Krani, Blok Kebun) dari buku catatan manual ke dalam sistem database aplikasi yang terpusat.</p>
        </li>
        <li class="list-group-item bg-transparent text-white border-secondary py-3">
            <h5 class="text-warning fw-bold"><i class="bi bi-2-circle-fill me-2"></i> Pelatihan Krani & Admin</h5>
            <p class="mb-0 text-light">Edukasi dan pelatihan penggunaan aplikasi secara langsung. Memastikan Krani di lapangan paham cara input panen, dan Admin paham cara cetak laporan.</p>
        </li>
        <li class="list-group-item bg-transparent text-white border-secondary py-3">
            <h5 class="text-warning fw-bold"><i class="bi bi-3-circle-fill me-2"></i> Pendampingan Teknis Berkelanjutan</h5>
            <p class="mb-0 text-light">Layanan bantuan (support) jika terjadi kendala teknis. Kami siap membantu maintenance rutin dan pembaruan fitur sesuai kebutuhan kebun Anda.</p>
        </li>
    </ul>

    <div class="text-center mt-4">
        <a href="<?= base_url('/') ?>" class="btn btn-kuning btn-lg px-5">Kembali ke Beranda</a>
    </div>
</div>
<?= $this->endSection() ?>