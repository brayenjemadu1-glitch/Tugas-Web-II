<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3><i class="bi bi-people"></i> Manajemen User</h3>
    <a href="<?= base_url('user/create') ?>" class="btn btn-success rounded-pill px-3">
        <i class="bi bi-person-plus"></i> Tambah User
    </a>
</div>

<div class="card shadow-sm border-0" style="border-radius: 16px;">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th width="50">#</th>
                        <th>Username</th>
                        <th>Nama Lengkap</th>
                        <th class="text-center">Role</th>
                        <th>Dibuat</th>
                        <th width="150" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($users)): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                <i class="bi bi-inbox"></i> Belum ada user.
                                <a href="<?= base_url('user/create') ?>">Tambah sekarang</a>.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($users as $i => $u): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td>
                                    <?= esc($u->username) ?>
                                    <?php if ($u->id == session()->get('user_id')): ?>
                                        <span class="badge bg-info">Anda</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= esc($u->nama_lengkap) ?></td>
                                <td class="text-center">
                                    <?php
                                        $badgeClass = match($u->role) {
                                            'admin'  => 'danger',
                                            'agen'   => 'warning',
                                            'petani' => 'success',
                                            default  => 'secondary',
                                        };
                                    ?>
                                    <span class="badge bg-<?= $badgeClass ?>"><?= ucfirst($u->role) ?></span>
                                </td>
                                <td><small><?= date('d/m/Y', strtotime($u->created_at)) ?></small></td>
                                <td class="text-center">
                                    <a href="<?= base_url('user/edit/' . $u->id) ?>" class="btn btn-sm btn-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <?php if ($u->id != session()->get('user_id')): ?>
                                        <a href="<?= base_url('user/delete/' . $u->id) ?>" class="btn btn-sm btn-danger" title="Hapus"
                                           onclick="return confirm('Yakin ingin menghapus user <?= esc($u->username) ?>?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>