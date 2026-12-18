<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<?php
$pemilikTerpilih = (string) (old('klien_id', null, false) ?? $hewan['klien_id']);
$kelaminTerpilih = (string) (old('jenis_kelamin', null, false) ?? $hewan['jenis_kelamin']);
?>
<div class="card shadow-sm col-md-8">
    <div class="card-header bg-white">
        <h5 class="mb-0 fw-bold">Edit Data Hewan</h5>
    </div>
    <div class="card-body">
        <form action="<?= base_url('hewan/update/' . $hewan['id']) ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">Pemilik (Klien)</label>
                <select name="klien_id" class="form-select" required>
                    <?php foreach ($klien as $k): ?>
                        <option value="<?= $k['id'] ?>" <?= (string) $k['id'] === $pemilikTerpilih ? 'selected' : '' ?>><?= esc($k['nama']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Hewan</label>
                    <input type="text" name="nama_hewan" class="form-control" value="<?= old('nama_hewan') ?? esc($hewan['nama_hewan']) ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Jenis Hewan</label>
                    <input type="text" name="jenis" class="form-control" list="daftar-jenis" value="<?= old('jenis') ?? esc($hewan['jenis']) ?>" required>
                    <datalist id="daftar-jenis">
                        <option value="Kucing"><option value="Anjing"><option value="Kelinci"><option value="Burung">
                        <option value="Hamster"><option value="Reptil"><option value="Ikan">
                    </datalist>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Ras <small class="text-muted">(opsional)</small></label>
                    <input type="text" name="ras" class="form-control" value="<?= old('ras') ?? esc((string) $hewan['ras']) ?>">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-select" required>
                        <option value="jantan" <?= $kelaminTerpilih == 'jantan' ? 'selected' : '' ?>>Jantan</option>
                        <option value="betina" <?= $kelaminTerpilih == 'betina' ? 'selected' : '' ?>>Betina</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" class="form-control" max="<?= date('Y-m-d') ?>" value="<?= old('tanggal_lahir') ?? esc((string) $hewan['tanggal_lahir']) ?>">
                </div>
            </div>
            <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle"></i> Perbarui Data</button>
            <a href="<?= base_url('hewan') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
