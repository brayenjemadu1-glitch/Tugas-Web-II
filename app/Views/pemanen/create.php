<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3><i class="bi bi-plus-circle"></i> Tambah Pemanen Baru</h3>
    <a href="<?= base_url('pemanen') ?>" class="btn btn-secondary rounded-pill px-3">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<?php if (session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach (session()->getFlashdata('errors') as $err): ?>
                <li><?= esc($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="card border-0 shadow-sm" style="border-radius: 16px;">
    <div class="card-body p-4">
        <form action="<?= base_url('pemanen/store') ?>" method="post">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label fw-bold">Kode Pemanen <span class="text-danger">*</span></label>
                <input type="text" name="Kode_Pemanen" class="form-control" 
                       value="<?= old('Kode_Pemanen') ?>" 
                       placeholder="Contoh: AGRA-C0207" required>
                <small class="text-muted">Kode Pemanen harus unik (belum pernah dipakai).</small>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Nama Pemanen <span class="text-danger">*</span></label>
                <input type="text" name="Nama_Pemanen" class="form-control" 
                       value="<?= old('Nama_Pemanen') ?>" 
                       placeholder="Contoh: BUDI SANTOSO" required>
            </div>

            <hr>
            <div class="d-flex justify-content-end gap-2">
                <a href="<?= base_url('pemanen') ?>" class="btn btn-outline-secondary rounded-pill px-3">Batal</a>
                <button type="submit" class="btn btn-success rounded-pill px-3">
                    <i class="bi bi-save"></i> Simpan Data
                </button>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>