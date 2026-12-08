<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="mb-1 fw-bold"><i class="bi bi-file-earmark-bar-graph"></i> Laporan Rekap Bulanan</h5>
</div>

<div class="card border-0 shadow-sm" style="border-radius: 16px;">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Periode</th>
                        <th class="text-end">Total Transaksi</th>
                        <th class="text-end">Total Janjang</th>
                        <th class="text-end">Total Brondolan (Kg)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($laporan)): ?>
                        <?php foreach ($laporan as $i => $row): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><span class="badge bg-primary"><?= esc($row['nama_bulan']) ?></span></td>
                                <td class="text-end fw-semibold"><?= number_format($row['total_transaksi']) ?> Tiket</td>
                                <td class="text-end fw-bold"><?= number_format($row['total_janjang']) ?> Janjang</td>
                                <td class="text-end"><?= number_format($row['total_brondolan'], 2) ?> Kg</td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                Belum ada data rekap bulanan.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>