<?= $this->extend('layouts/landing') ?>

<?= $this->section('content') ?>
<div class="container py-5 text-white" style="max-width: 900px;">
    <h1 class="fw-bold text-warning mb-4">Apa Kata Mereka?</h1>
    <p class="lead mb-5">Dengarkan pengalaman langsung dari para pengguna yang telah merasakan kemudahan sistem Sawit Panen.</p>

    <div class="row g-4 mb-5">
        <!-- Testimoni 1 -->
        <div class="col-md-6">
            <div class="card bg-dark text-white border border-secondary h-100 shadow-sm">
                <div class="card-body p-4">
                    <i class="bi bi-quote fs-1 text-warning"></i>
                    <p class="fst-italic mt-2 text-light">"Dulu kami butuh berhari-hari untuk merekap absensi dan gaji pemanen secara manual. Sekarang dengan fitur Slip Gaji otomatis, pekerjaan itu selesai dalam hitungan menit."</p>
                    <hr class="border-secondary">
                    <h6 class="fw-bold text-warning mb-0">Bapak Joko</h6>
                    <small class="text-muted">Ketua Poktan, Pelalawan</small>
                </div>
            </div>
        </div>

        <!-- Testimoni 2 -->
        <div class="col-md-6">
            <div class="card bg-dark text-white border border-secondary h-100 shadow-sm">
                <div class="card-body p-4">
                    <i class="bi bi-quote fs-1 text-warning"></i>
                    <p class="fst-italic mt-2 text-light">"Fitur validasi anti-duplikat (Nomor Doket ganda) sangat membantu. Kami tidak pernah lagi mengalami kerugian akibat kecurangan atau salah input data panen di lapangan."</p>
                    <hr class="border-secondary">
                    <h6 class="fw-bold text-warning mb-0">Ibu Sari</h6>
                    <small class="text-muted">Admin Koperasi, Jambi</small>
                </div>
            </div>
        </div>

        <!-- Testimoni 3 -->
        <div class="col-md-12">
            <div class="card bg-dark text-white border border-secondary h-100 shadow-sm">
                <div class="card-body p-4 text-center">
                    <i class="bi bi-quote fs-1 text-warning"></i>
                    <p class="fst-italic mt-2 text-light">"Laporan Laba Rugi dan Grafik Produksi di Dashboard membuat saya sebagai pemilik kebun bisa langsung tahu kondisi keuangan bulan ini tanpa harus membuka buku catatan tebal."</p>
                    <hr class="border-secondary">
                    <h6 class="fw-bold text-warning mb-0">Bapak Hendra</h6>
                    <small class="text-muted">Pemilik Kebun Swasta, Riau</small>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center mt-4">
        <a href="<?= base_url('/') ?>" class="btn btn-kuning btn-lg px-5">Kembali ke Beranda</a>
    </div>
</div>
<?= $this->endSection() ?>