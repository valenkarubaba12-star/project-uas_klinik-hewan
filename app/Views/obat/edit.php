<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<?php $kategoriTerpilih = (string) (old('kategori', null, false) ?? $obat['kategori']); ?>
<div class="card shadow-sm col-md-8">
    <div class="card-header bg-white">
        <h5 class="mb-0 fw-bold">Edit Obat</h5>
    </div>
    <div class="card-body">
        <form action="<?= base_url('obat/update/' . $obat['id']) ?>" method="post">
            <?= csrf_field() ?>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Kode Obat</label>
                    <input type="text" name="kode_obat" class="form-control" placeholder="OBT-013" value="<?= old('kode_obat') ?? esc($obat['kode_obat']) ?>" required>
                </div>
                <div class="col-md-8 mb-3">
                    <label class="form-label">Nama Obat</label>
                    <input type="text" name="nama_obat" class="form-control" placeholder="Amoxicillin Sirup 60 ml" value="<?= old('nama_obat') ?? esc($obat['nama_obat']) ?>" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="kategori" class="form-select" required>
                        <?php foreach (['obat' => 'Obat', 'vaksin' => 'Vaksin', 'vitamin' => 'Vitamin', 'lainnya' => 'Lainnya'] as $v => $l): ?>
                            <option value="<?= $v ?>" <?= $kategoriTerpilih == $v ? 'selected' : '' ?>><?= $l ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Satuan</label>
                    <input type="text" name="satuan" class="form-control" list="daftar-satuan" placeholder="botol / tablet / dosis" value="<?= old('satuan') ?? esc($obat['satuan']) ?>" required>
                    <datalist id="daftar-satuan">
                        <option value="tablet"><option value="botol"><option value="strip"><option value="tube">
                        <option value="pipet"><option value="dosis"><option value="ampul"><option value="kantong">
                    </datalist>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Stok</label>
                    <input type="number" name="stok" class="form-control" min="0" step="1" value="<?= old('stok') ?? esc((string) (int) $obat['stok']) ?>" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Harga Beli (Rp)</label>
                    <input type="number" name="harga_beli" class="form-control" min="0" step="1" value="<?= old('harga_beli') ?? esc((string) (int) $obat['harga_beli']) ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Harga Jual (Rp)</label>
                    <input type="number" name="harga_jual" class="form-control" min="0" step="1" value="<?= old('harga_jual') ?? esc((string) (int) $obat['harga_jual']) ?>" required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle"></i> Perbarui Obat</button>
            <a href="<?= base_url('obat') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
