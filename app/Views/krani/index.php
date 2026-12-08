<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="mb-1 fw-bold"><i class="bi bi-person-badge"></i> Master Data Krani</h5>
    <a href="<?= base_url('krani/create') ?>" class="btn btn-success rounded-pill px-3">
        <i class="bi bi-plus-circle"></i> Tambah Krani
    </a>
</div>

<div class="card border-0 shadow-sm" style="border-radius: 16px;">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Kode Krani</th>
                        <th>Nama Krani</th>
                        <th width="150" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($krani)): ?>
                        <?php foreach ($krani as $i => $k): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><span class="badge bg-primary"><?= esc($k['Kode_Krani']) ?></span></td>
                                <td class="fw-semibold"><?= esc($k['Nama_Krani']) ?></td>
                                <td class="text-center">
                                    <a href="<?= base_url('krani/edit/' . $k['Kode_Krani']) ?>" class="btn btn-sm btn-warning text-white" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="<?= base_url('krani/delete/' . $k['Kode_Krani']) ?>" class="btn btn-sm btn-danger text-white" title="Hapus"
                                       onclick="return confirm('Yakin ingin menghapus krani ini?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                Belum ada data krani.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>