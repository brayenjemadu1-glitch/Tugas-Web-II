<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3><i class="bi bi-person-gear"></i> Profil Saya</h3>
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
        <form action="<?= base_url('profil/update') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <!-- FOTO PROFIL -->
            <div class="text-center mb-4">
                <?php if (!empty($user->foto) && file_exists('uploads/' . $user->foto)): ?>
                    <img src="<?= base_url('uploads/' . $user->foto) ?>" alt="Foto Profil" class="rounded-circle" style="width: 120px; height: 120px; object-fit: cover; border: 4px solid #0f9d58;">
                <?php else: ?>
                    <i class="bi bi-person-circle text-success" style="font-size: 8rem;"></i>
                <?php endif; ?>
                <div class="mt-3">
                    <label for="foto" class="btn btn-sm btn-outline-success rounded-pill px-3">
                        <i class="bi bi-camera"></i> Ganti Foto
                        <input type="file" name="foto" id="foto" class="d-none" accept="image/*" onchange="previewImage(event)">
                    </label>
                </div>
                <small class="text-muted d-block mt-1">Format: JPG/PNG, Maks 2MB</small>
                <img id="preview" class="rounded-circle mt-3 d-none" style="width: 120px; height: 120px; object-fit: cover; border: 4px solid #0f9d58;">
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Username</label>
                    <input type="text" class="form-control" value="<?= esc($user->username) ?>" disabled>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Role</label>
                    <input type="text" class="form-control" value="<?= esc(ucfirst($user->role)) ?>" disabled>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" name="nama_lengkap" class="form-control" value="<?= old('nama_lengkap', $user->nama_lengkap) ?>" required>
            </div>

            <hr class="my-4">
            <h5 class="mb-3"><i class="bi bi-key"></i> Ganti Password (Opsional)</h5>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Password Baru</label>
                    <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak diubah">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password" name="password_confirm" class="form-control" placeholder="Ulangi password baru">
                </div>
            </div>

            <div class="d-flex justify-content-end mt-3">
                <button type="submit" class="btn btn-success rounded-pill px-4">
                    <i class="bi bi-save"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function previewImage(event) {
        const reader = new FileReader();
        reader.onload = function() {
            const output = document.getElementById('preview');
            output.src = reader.result;
            output.classList.remove('d-none');
        };
        reader.readAsDataURL(event.target.files[0]);
    }
</script>

<?= $this->endSection() ?>