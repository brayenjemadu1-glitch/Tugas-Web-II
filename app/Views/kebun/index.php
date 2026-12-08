<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-1 fw-bold">Master Data TPH & Blok</h5>
    <a href="<?= base_url('kebun/create') ?>" class="btn btn-success rounded-pill px-3">
        <i class="bi bi-plus-circle"></i> Tambah TPH
    </a>
</div>

<div class="card border-0 shadow-sm" style="border-radius: 16px;">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Kode TPH</th>
                        <th>Kode Blok</th>
                        <th width="100" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($kebun)): ?>
                        <?php foreach ($kebun as $i => $k): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><span class="badge bg-primary"><?= esc($k['Kode_TPH']) ?></span></td>
                                <td><?= esc($k['Kode_Blok']) ?></td>
                                <td class="text-center">
                                    <a href="<?= base_url('kebun/delete/' . $k['Kode_TPH']) ?>" class="btn btn-sm btn-danger" title="Hapus" onclick="return confirm('Yakin ingin menghapus TPH ini?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                Belum ada data TPH/Blok.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>