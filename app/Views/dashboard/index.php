<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<style>
    /* --- EFEK HOVER KARTU STATISTIK --- */
    .stat-card {
        transition: all 0.3s ease;
        border-radius: 16px;
        border: none;
        background: #fff;
        overflow: hidden;
        position: relative;
    }
    .stat-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1) !important;
    }
    .stat-card .card-body {
        padding: 20px;
        position: relative;
        z-index: 2;
    }
    /* Aksen garis warna di kiri */
    .stat-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; bottom: 0;
        width: 5px;
        background: #0f9d58;
    }
    .stat-card.warning::before { background: #f59e0b; }
    .stat-card.info::before { background: #3b82f6; }
    
    /* --- TABEL MODERN --- */
    .table-modern {
        border-collapse: separate;
        border-spacing: 0 8px;
        width: 100%;
    }
    .table-modern thead th {
        background: linear-gradient(90deg, #0f9d58, #1abc9c);
        color: white;
        border: none;
        padding: 12px 15px;
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .table-modern thead th:first-child { border-radius: 10px 0 0 10px; }
    .table-modern thead th:last-child { border-radius: 0 10px 10px 0; }
    
    .table-modern tbody tr {
        background: #fff;
        box-shadow: 0 2px 5px rgba(0,0,0,0.02);
        transition: all 0.2s ease;
        border-radius: 10px;
    }
    .table-modern tbody tr:hover {
        background: #f0fdf4;
        transform: scale(1.005);
    }
    .table-modern tbody td {
        padding: 12px 15px;
        vertical-align: middle;
        border: none;
        font-size: 0.9rem;
    }
    .table-modern tbody td:first-child { border-radius: 10px 0 0 10px; }
    .table-modern tbody td:last-child { border-radius: 0 10px 10px 0; }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3><i class="bi bi-speedometer2"></i> Dashboard</h3>
    <span class="text-muted"><?= date('d F Y') ?></span>
</div>

<div class="row g-3 mb-4">
    <!-- Kartu Total Kebun -->
    <div class="col-md-4">
        <div class="card stat-card shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-muted mb-1 text-uppercase small">Total Kebun (Blok)</h6>
                        <h2 class="mb-0 fw-bold"><?= number_format($total_kebun ?? 0) ?></h2>
                    </div>
                    <div class="text-success" style="font-size: 2.5rem;">
                        <i class="bi bi-geo-alt-fill"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Kartu Total Panen -->
    <div class="col-md-4">
        <div class="card stat-card info shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-muted mb-1 text-uppercase small">Total Transaksi Panen</h6>
                        <h2 class="mb-0 fw-bold"><?= number_format($total_panen ?? 0) ?></h2>
                    </div>
                    <div class="text-info" style="font-size: 2.5rem;">
                        <i class="bi bi-basket-fill"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Kartu Total Janjang -->
    <div class="col-md-4">
        <div class="card stat-card warning shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-muted mb-1 text-uppercase small">Total Janjang</h6>
                        <h2 class="mb-0 fw-bold"><?= number_format($total_berat ?? 0, 0, ',', '.') ?></h2>
                    </div>
                    <div class="text-warning" style="font-size: 2.5rem;">
                        <i class="bi bi-basket2-fill"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- GRAFIK PRODUKSI BULANAN -->
<div class="card shadow-sm mb-4 border-0" style="border-radius: 16px;">
    <div class="card-header bg-white border-0 pt-4 pb-0">
        <h5 class="mb-0 fw-bold">
            <i class="bi bi-bar-chart-fill text-success"></i> 
            Grafik Produksi Panen (6 Bulan Terakhir)
        </h5>
    </div>
    <div class="card-body">
        <?php if (empty($panen_per_bulan)): ?>
            <p class="text-center text-muted py-4">
                <i class="bi bi-info-circle"></i> 
                Belum ada data panen untuk ditampilkan.
            </p>
        <?php else: ?>
            <canvas id="grafikPanen" style="max-height: 350px; width: 100%;"></canvas>
        <?php endif; ?>
    </div>
</div>

<!-- TABEL PANEN TERBARU -->
<div class="card shadow-sm border-0" style="border-radius: 16px;">
    <div class="card-header bg-white border-0 pt-4 pb-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold"><i class="bi bi-clock-history"></i> Panen Terbaru</h5>
        <a href="/panen" class="btn btn-sm btn-outline-success rounded-pill px-3">Lihat Semua</a>
    </div>
    <div class="card-body pt-0">
        <div class="table-responsive">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Kode TPH</th>
                        <th>Kode Pemanen</th>
                        <th class="text-end">Janjang</th>
                        <th class="text-end">Brondolan (Kg)</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($panen_terbaru)): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i> Belum ada data panen
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($panen_terbaru as $p): ?>
                            <tr>
                                <td class="fw-semibold"><?= date('d/m/Y', strtotime($p['Tanggal'])) ?></td>
                                <td><span class="badge bg-light text-dark border"><?= esc($p['Kode_TPH']) ?></span></td>
                                <td><?= esc($p['Kode_Pemanen']) ?></td>
                                <td class="text-end fw-bold"><?= number_format($p['Janjang']) ?></td>
                                <td class="text-end"><?= number_format($p['Brondolan_KG'], 0, ',', '.') ?></td>
                                <td class="text-center">
                                    <span class="badge rounded-pill bg-<?= $p['Status'] == 'Non Certified' ? 'warning text-dark' : 'success' ?>">
                                        <?= esc($p['Status']) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
<?php if (!empty($panen_per_bulan)): ?>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('grafikPanen').getContext('2d');
    
    const labels = <?= json_encode(array_column($panen_per_bulan, 'label')) ?>;
    const dataTandan = <?= json_encode(array_column($panen_per_bulan, 'total_tandan')) ?>;
    
    // Membuat efek Gradient pada Grafik
    let gradient = ctx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(15, 157, 88, 0.9)');   // Hijau terang
    gradient.addColorStop(1, 'rgba(26, 188, 156, 0.2)'); // Hijau transparan
    
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Total Janjang',
                    data: dataTandan,
                    backgroundColor: gradient,
                    borderColor: '#0f9d58',
                    borderWidth: 2,
                    borderRadius: 8, // Sudut batang grafik melengkung
                    barPercentage: 0.6,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    display: false // Sembunyikan legenda karena sudah jelas
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: '#f1f5f9',
                        drawBorder: false
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
});
<?php endif; ?>
</script>

<?= $this->endSection() ?>