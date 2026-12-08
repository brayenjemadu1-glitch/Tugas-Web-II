<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-1 fw-bold">Edit Tiket Panen <?= esc($tiket['ID_Tiket']) ?></h5>
    <a href="<?= base_url('panen') ?>" class="btn btn-secondary btn-sm rounded-pill px-3">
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
        <form action="<?= base_url('panen/update/' . $tiket['ID_Tiket']) ?>" method="post">
            <?= csrf_field() ?>
            
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">No. Doket <span class="text-danger">*</span></label>
                    <input type="text" name="No_Doket" class="form-control" value="<?= old('No_Doket', $tiket['No_Doket']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Tanggal <span class="text-danger">*</span></label>
                    <input type="date" name="Tanggal" class="form-control" value="<?= old('Tanggal', $tiket['Tanggal']) ?>" required>
                </div>
                
                <div class="col-md-4">
                    <label class="form-label fw-bold">Kode TPH (Blok) <span class="text-danger">*</span></label>
                    <select name="Kode_TPH" class="form-select" required>
                        <?php foreach ($tph as $t): ?>
                            <option value="<?= $t['Kode_TPH'] ?>" <?= old('Kode_TPH', $tiket['Kode_TPH']) == $t['Kode_TPH'] ? 'selected' : '' ?>>
                                <?= $t['Kode_TPH'] ?> (Blok: <?= $t['Kode_Blok'] ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Krani <span class="text-danger">*</span></label>
                    <select name="Kode_Krani" class="form-select" required>
                        <?php foreach ($krani as $k): ?>
                            <option value="<?= $k['Kode_Krani'] ?>" <?= old('Kode_Krani', $tiket['Kode_Krani']) == $k['Kode_Krani'] ? 'selected' : '' ?>>
                                <?= $k['Nama_Krani'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Pemanen <span class="text-danger">*</span></label>
                    <select name="Kode_Pemanen" class="form-select" required>
                        <?php foreach ($pemanen as $p): ?>
                            <option value="<?= $p['Kode_Pemanen'] ?>" <?= old('Kode_Pemanen', $tiket['Kode_Pemanen']) == $p['Kode_Pemanen'] ? 'selected' : '' ?>>
                                <?= $p['Nama_Pemanen'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-bold">Janjang</label>
                    <input type="number" name="Janjang" class="form-control" value="<?= old('Janjang', $tiket['Janjang']) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">Brondolan (Kg)</label>
                    <input type="number" step="0.01" name="Brondolan_KG" class="form-control" value="<?= old('Brondolan_KG', $tiket['Brondolan_KG']) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">Janjang Kosong</label>
                    <input type="number" name="Janjang_Kosong" class="form-control" value="<?= old('Janjang_Kosong', $tiket['Janjang_Kosong']) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">Mentah</label>
                    <input type="number" name="Mentah" class="form-control" value="<?= old('Mentah', $tiket['Mentah']) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">Busuk</label>
                    <input type="number" name="Busuk" class="form-control" value="<?= old('Busuk', $tiket['Busuk']) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">T. Panjang</label>
                    <input type="number" name="T_Panjang" class="form-control" value="<?= old('T_Panjang', $tiket['T_Panjang']) ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Catatan</label>
                    <input type="text" name="Note" class="form-control" value="<?= old('Note', $tiket['Note']) ?>">
                </div>
            </div>

            <hr class="my-4">
            <div class="d-flex justify-content-end gap-2">
                <a href="<?= base_url('panen') ?>" class="btn btn-outline-secondary rounded-pill px-3">Batal</a>
                <button type="submit" class="btn btn-warning rounded-pill px-3">
                    <i class="bi bi-save"></i> Update Data
                </button>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>