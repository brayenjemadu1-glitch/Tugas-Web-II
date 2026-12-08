<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-1 fw-bold"><i class="bi bi-cash-coin"></i> Laporan Gaji Pemanen</h5>
</div>

<!-- Form Filter -->
<div class="card border-0 shadow-sm mb-3" style="border-radius: 16px;">
    <div class="card-body p-3">
        <form method="get" action="<?= base_url('laporan/gaji') ?>">
            <div class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Dari Tanggal</label>
                    <input type="date" name="dari" class="form-control form-control-sm" value="<?= esc($dari ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Sampai Tanggal</label>
                    <input type="date" name="sampai" class="form-control form-control-sm" value="<?= esc($sampai ?? '') ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold">Tarif / Janjang (Rp)</label>
                    <input type="number" name="tarif_janjang" class="form-control form-control-sm" value="<?= esc($tarif_janjang ?? 15000) ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold">Tarif / Kg Brondolan (Rp)</label>
                    <input type="number" name="tarif_brondolan" class="form-control form-control-sm" value="<?= esc($tarif_brondolan ?? 1000) ?>">
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-success btn-sm flex-fill">
                        <i class="bi bi-search"></i> Filter
                    </button>
                    <a href="<?= base_url('laporan/gaji') ?>" class="btn btn-outline-secondary btn-sm flex-fill">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Tabel Rekap Gaji -->
<div class="card border-0 shadow-sm" style="border-radius: 16px;">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Kode Pemanen</th>
                        <th>Nama Pemanen</th>
                        <th class="text-center">Total Tiket</th>
                        <th class="text-end">Total Janjang</th>
                        <th class="text-end">Total Brondolan (Kg)</th>
                        <th class="text-end">Total Upah (Rp)</th>
                        <th class="text-center">Aksi</th> <!-- ✅ KOLOM BARU -->
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($gaji)): ?>
                        <?php $grandTotal = 0; ?>
                        <?php foreach ($gaji as $i => $row): ?>
                            <?php 
                                // 🔥 RUMUS GAJI CAMPURAN (JANJANG + BRONDOLAN) 🔥
                                $upah_janjang = $row['total_janjang'] * $tarif_janjang;
                                $upah_brondolan = $row['total_brondolan'] * $tarif_brondolan;
                                $total_upah = $upah_janjang + $upah_brondolan;
                                
                                $grandTotal += $total_upah;
                            ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><span class="badge bg-primary"><?= esc($row['Kode_Pemanen']) ?></span></td>
                                <td class="fw-semibold"><?= esc($row['Nama_Pemanen']) ?></td>
                                <td class="text-center"><?= number_format($row['total_tiket']) ?></td>
                                <td class="text-end fw-bold"><?= number_format($row['total_janjang']) ?></td>
                                <td class="text-end"><?= number_format($row['total_brondolan'], 2) ?></td>
                                <td class="text-end fw-bold text-success">Rp <?= number_format($total_upah, 0, ',', '.') ?></td>
                                <td class="text-center">
                                    <!-- ✅ TOMBOL CETAK SLIP GAJI -->
                                    <a href="<?= base_url('laporan/slip/' . $row['Kode_Pemanen']) . '?dari=' . $dari . '&sampai=' . $sampai . '&tarif_janjang=' . $tarif_janjang . '&tarif_brondolan=' . $tarif_brondolan ?>" 
                                       target="_blank" 
                                       class="btn btn-sm btn-primary" 
                                       title="Cetak Slip Gaji">
                                       <i class="bi bi-printer"></i> Slip
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <tr style="background: #f0fdf4; border-top: 2px solid #0f9d58;">
                            <td colspan="6" class="text-end fw-bold">TOTAL KESELURUHAN</td>
                            <td class="text-end fw-bold text-success fs-5">Rp <?= number_format($grandTotal, 0, ',', '.') ?></td>
                            <td></td> <!-- Kosongkan kolom aksi di baris total -->
                        </tr>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                Belum ada data panen pada periode ini.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Tombol Aksi -->
        <div class="mt-4 d-flex justify-content-end gap-2">
            <button onclick="window.print()" class="btn btn-secondary rounded-pill px-4">
                <i class="bi bi-printer"></i> Print Laporan
            </button>
        </div>
    </div>
</div>

<?= $this->endSection() ?>