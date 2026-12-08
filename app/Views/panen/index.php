<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<style>
    /* --- TABEL MODERN --- */
    .table-modern {
        border-collapse: separate;
        border-spacing: 0 8px;
        width: 100%;
        min-width: 1000px;
    }
    .table-modern thead th {
        background: linear-gradient(90deg, #0f9d58, #1abc9c);
        color: white;
        border: none;
        padding: 14px 15px;
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        white-space: nowrap;
    }
    .table-modern thead th:first-child { border-radius: 10px 0 0 10px; }
    .table-modern thead th:last-child { border-radius: 0 10px 10px 0; }
    
    .table-modern tbody tr {
        background: #fff;
        box-shadow: 0 2px 5px rgba(0,0,0,0.02);
        border-radius: 10px;
        /* HILANGKAN TRANSISI agar tidak mengganggu render tombol */
        transition: none !important; 
    }
    .table-modern tbody tr:hover {
        background: #f0fdf4;
        box-shadow: 0 4px 10px rgba(15, 157, 88, 0.1);
    }
    .table-modern tbody td {
        padding: 12px 15px;
        vertical-align: middle;
        border: none;
        font-size: 0.9rem;
        white-space: nowrap;
    }
    .table-modern tbody td:first-child { border-radius: 10px 0 0 10px; }
    .table-modern tbody td:last-child { border-radius: 0 10px 10px 0; }

    /* --- TOMBOL AKSI (PAKSA TERLIHAT) --- */
    .btn-aksi {
        width: 38px;
        height: 38px;
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        border: 2px solid transparent;
        opacity: 1 !important;
        visibility: visible !important;
        text-decoration: none;
        font-size: 1rem;
        margin: 0 2px;
    }
    
    /* Tombol Edit */
    .btn-aksi.btn-warning {
        background-color: #ffc107 !important;
        color: #000 !important;
        border-color: #e0a800 !important;
    }
    .btn-aksi.btn-warning:hover {
        background-color: #e0a800 !important;
        transform: translateY(-2px);
    }

    /* Tombol Hapus */
    .btn-aksi.btn-danger {
        background-color: #dc3545 !important;
        color: #fff !important;
        border-color: #bd2130 !important;
    }
    .btn-aksi.btn-danger:hover {
        background-color: #bd2130 !important;
        transform: translateY(-2px);
    }

    /* Paksa Ikon Selalu Terlihat */
    .btn-aksi i {
        color: inherit !important;
        opacity: 1 !important;
        visibility: visible !important;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-1 fw-bold"><i class="bi bi-clipboard-data"></i> Data Tiket Panen</h5>
    <div>
        <a href="<?= base_url('panen/create') ?>" class="btn btn-primary me-2 rounded-pill px-3 shadow-sm">
            <i class="bi bi-plus-circle"></i> Tambah Tiket
        </a>
        <a href="<?= base_url('export/excel') ?>" class="btn btn-success me-2 rounded-pill px-3 shadow-sm">
            <i class="bi bi-file-earmark-excel"></i> Export Excel
        </a>
        <a href="<?= base_url('export/pdf') ?>" target="_blank" class="btn btn-danger me-2 rounded-pill px-3 shadow-sm">
            <i class="bi bi-file-earmark-pdf"></i> Cetak PDF
        </a>
        <button onclick="window.print()" class="btn btn-secondary rounded-pill px-3 shadow-sm">
            <i class="bi bi-printer"></i> Print
        </button>
    </div>
</div>

<!-- FORM FILTER & PENCARIAN -->
<div class="card border-0 shadow-sm mb-3" style="border-radius: 16px;">
    <div class="card-body p-3">
        <form method="get" action="<?= base_url('panen') ?>">
            <div class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Dari Tanggal</label>
                    <input type="date" name="dari" class="form-control form-control-sm" value="<?= esc($dari ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Sampai Tanggal</label>
                    <input type="date" name="sampai" class="form-control form-control-sm" value="<?= esc($sampai ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Pencarian</label>
                    <input type="text" name="q" class="form-control form-control-sm" placeholder="Cari No Doket atau Nama Pemanen..." value="<?= esc($keyword ?? '') ?>">
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-success btn-sm flex-fill">
                        <i class="bi bi-search"></i> Filter
                    </button>
                    <a href="<?= base_url('panen') ?>" class="btn btn-outline-secondary btn-sm flex-fill">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm" style="border-radius: 16px;">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th>ID Tiket</th>
                        <th>No Doket</th>
                        <th>Tanggal</th>
                        <th>Blok</th>
                        <th>Pemanen</th>
                        <th>Krani</th>
                        <th class="text-end">Janjang</th>
                        <th class="text-end">Brondolan (Kg)</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (! empty($panen)): ?>
                        <?php foreach ($panen as $p): ?>
                            <tr>
                                <td><span class="badge bg-secondary"><?= esc($p['ID_Tiket']) ?></span></td>
                                <td><small><?= esc($p['No_Doket']) ?></small></td>
                                <td class="fw-semibold"><?= esc($p['Tanggal']) ?></td>
                                <td><span class="badge bg-light text-dark border"><?= esc($p['Kode_Blok']) ?></span></td>
                                <td><?= esc($p['Nama_Pemanen']) ?></td>
                                <td><?= esc($p['Nama_Krani']) ?></td>
                                <td class="text-end fw-bold"><?= number_format($p['Janjang']) ?></td>
                                <td class="text-end"><?= number_format($p['Brondolan_KG'], 2) ?></td>
                                <td class="text-center">
                                    <?php
                                        $statusColor = match($p['Status']) {
                                            'Certified'     => 'success',
                                            'Non Certified' => 'warning text-dark',
                                            default         => 'secondary',
                                        };
                                    ?>
                                    <span class="badge rounded-pill bg-<?= $statusColor ?>"><?= esc($p['Status']) ?></span>
                                </td>
                                <td class="text-center">
                                    <a href="<?= base_url('panen/edit/' . $p['ID_Tiket']) ?>" class="btn-aksi btn-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="<?= base_url('panen/delete/' . $p['ID_Tiket']) ?>" class="btn-aksi btn-danger" title="Hapus" onclick="return confirm('Yakin ingin menghapus data ini?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="10" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i> Belum ada data tiket panen.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>