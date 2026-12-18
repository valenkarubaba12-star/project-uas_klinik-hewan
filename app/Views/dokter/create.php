<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="card shadow-sm col-md-8">
    <div class="card-header bg-white">
        <h5 class="mb-0 fw-bold">Tambah Dokter</h5>
    </div>
    <div class="card-body">
        <form action="<?= base_url('dokter/store') ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">Nama Dokter</label>
                <input type="text" name="nama" class="form-control" placeholder="drh. Nama Lengkap" value="<?= old('nama') ?>" required>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Telepon</label>
                    <input type="text" name="telepon" class="form-control" value="<?= old('telepon') ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">No. STR <small class="text-muted">(opsional)</small></label>
                    <input type="text" name="no_str" class="form-control" value="<?= old('no_str') ?>">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Spesialisasi</label>
                <input type="text" name="spesialisasi" class="form-control" placeholder="Dokter Umum / Bedah / Dermatologi"
                    value="<?= old('spesialisasi') ?>" required>
            </div>
            <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Simpan Data</button>
            <a href="<?= base_url('dokter') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
