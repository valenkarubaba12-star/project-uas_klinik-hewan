<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="card shadow-sm col-md-8">
    <div class="card-header bg-white">
        <h5 class="mb-0 fw-bold">Edit Data Dokter</h5>
    </div>
    <div class="card-body">
        <?php $statusTerpilih = (string) (old('status', null, false) ?? $dokter['status']); ?>
        <form action="<?= base_url('dokter/update/' . $dokter['id']) ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">Nama Dokter</label>
                <input type="text" name="nama" class="form-control" value="<?= old('nama') ?? esc($dokter['nama']) ?>" required>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Telepon</label>
                    <input type="text" name="telepon" class="form-control" value="<?= old('telepon') ?? esc($dokter['telepon']) ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">No. STR <small class="text-muted">(opsional)</small></label>
                    <input type="text" name="no_str" class="form-control" value="<?= old('no_str') ?? esc((string) $dokter['no_str']) ?>">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Spesialisasi</label>
                <input type="text" name="spesialisasi" class="form-control" value="<?= old('spesialisasi') ?? esc($dokter['spesialisasi']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Status Dokter</label>
                <select name="status" class="form-select">
                    <option value="tersedia" <?= $statusTerpilih == 'tersedia' ? 'selected' : '' ?>>Tersedia</option>
                    <option value="sibuk" <?= $statusTerpilih == 'sibuk' ? 'selected' : '' ?>>Sibuk</option>
                </select>
                <div class="form-text">Status berubah otomatis saat pemeriksaan dibuat atau diselesaikan.</div>
            </div>
            <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle"></i> Perbarui Data</button>
            <a href="<?= base_url('dokter') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
