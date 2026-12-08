<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-1">Tambah Tiket Panen</h5>
    <a href="<?= base_url('panen') ?>" class="btn btn-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<?php if (session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                <li><?= esc($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form action="<?= base_url('panen/store') ?>" method="post">
            <?= csrf_field() ?>
            
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">No. Doket <span class="text-danger">*</span></label>
                    <input type="text" name="No_Doket" class="form-control" value="<?= old('No_Doket') ?>" required placeholder="Contoh: JJG-...">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                    <input type="date" name="Tanggal" class="form-control" value="<?= old('Tanggal', date('Y-m-d')) ?>" required>
                </div>
                
                <div class="col-md-4">
                    <label class="form-label">Kode TPH (Blok) <span class="text-danger">*</span></label>
                    <select name="Kode_TPH" class="form-select" required>
                        <option value="">-- Pilih TPH --</option>
                        <?php foreach ($tph as $t): ?>
                            <option value="<?= $t['Kode_TPH'] ?>"><?= $t['Kode_TPH'] ?> (Blok: <?= $t['Kode_Blok'] ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Krani <span class="text-danger">*</span></label>
                    <select name="Kode_Krani" class="form-select" required>
                        <option value="">-- Pilih Krani --</option>
                        <?php foreach ($krani as $k): ?>
                            <option value="<?= $k['Kode_Krani'] ?>"><?= $k['Nama_Krani'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Pemanen <span class="text-danger">*</span></label>
                    <select name="Kode_Pemanen" class="form-select" required>
                        <option value="">-- Pilih Pemanen --</option>
                        <?php foreach ($pemanen as $p): ?>
                            <option value="<?= $p['Kode_Pemanen'] ?>"><?= $p['Nama_Pemanen'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Janjang</label>
                    <input type="number" name="Janjang" class="form-control" value="<?= old('Janjang', 0) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Brondolan (Kg)</label>
                    <input type="number" step="0.01" name="Brondolan_KG" class="form-control" value="<?= old('Brondolan_KG', 0) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Janjang Kosong</label>
                    <input type="number" name="Janjang_Kosong" class="form-control" value="<?= old('Janjang_Kosong', 0) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Mentah</label>
                    <input type="number" name="Mentah" class="form-control" value="<?= old('Mentah', 0) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Busuk</label>
                    <input type="number" name="Busuk" class="form-control" value="<?= old('Busuk', 0) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">T. Panjang</label>
                    <input type="number" name="T_Panjang" class="form-control" value="<?= old('T_Panjang', 0) ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Catatan</label>
                    <input type="text" name="Note" class="form-control" value="<?= old('Note') ?>">
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan Data</button>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>