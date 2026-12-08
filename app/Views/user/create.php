<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3><i class="bi bi-person-plus"></i> Tambah User Baru</h3>
    <a href="/user" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<?php if (session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger">
        <strong>Terjadi kesalahan:</strong>
        <ul class="mb-0 mt-2">
            <?php foreach (session()->getFlashdata('errors') as $err): ?>
                <li><?= esc($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="/user/store" method="post">
            <?= csrf_field() ?>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Username <span class="text-danger">*</span></label>
                    <input type="text" name="username" class="form-control" 
                           value="<?= old('username') ?>" 
                           placeholder="Contoh: petani01" required>
                    <small class="text-muted">Minimal 3 karakter, harus unik.</small>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="nama_lengkap" class="form-control" 
                           value="<?= old('nama_lengkap') ?>" 
                           placeholder="Contoh: Budi Santoso" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Password <span class="text-danger">*</span></label>
                    <input type="password" name="password" class="form-control" 
                           placeholder="Minimal 6 karakter" required>
                    <small class="text-muted">Password akan di-hash otomatis.</small>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Role <span class="text-danger">*</span></label>
                    <select name="role" class="form-select" required>
                        <option value="">-- Pilih Role --</option>
                        <option value="petani" <?= old('role') == 'petani' ? 'selected' : '' ?>>Petani</option>
                        <option value="agen" <?= old('role') == 'agen' ? 'selected' : '' ?>>Agen</option>
                        <option value="admin" <?= old('role') == 'admin' ? 'selected' : '' ?>>Admin</option>
                    </select>
                    <small class="text-muted">
                        <strong>Petani</strong>: input panen. 
                        <strong>Agen</strong>: verifikasi. 
                        <strong>Admin</strong>: semua akses.
                    </small>
                </div>
            </div>

            <hr>
            <div class="d-flex justify-content-end gap-2">
                <a href="/user" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-save"></i> Simpan User
                </button>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>