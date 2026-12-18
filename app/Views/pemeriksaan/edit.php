<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<?php $statusTerpilih = (string) (old('status', null, false) ?? $pemeriksaan['status']); ?>
<div class="card shadow-sm col-md-8">
    <div class="card-header bg-white">
        <h5 class="mb-0 fw-bold">Edit Pemeriksaan <span class="badge bg-dark"><?= esc($pemeriksaan['kode_pemeriksaan']) ?></span></h5>
    </div>
    <div class="card-body">
        <div class="row g-3 mb-3">
            <div class="col-md-6"><small class="text-muted">Pasien</small>
                <div class="fw-semibold"><?= esc($pemeriksaan['nama_hewan']) ?> · <?= esc($pemeriksaan['jenis']) ?><?= ! empty($pemeriksaan['ras']) ? ' ' . esc($pemeriksaan['ras']) : '' ?></div>
                <div class="text-muted"><?= esc($pemeriksaan['nama_klien']) ?></div>
            </div>
            <div class="col-md-6"><small class="text-muted">Dokter</small>
                <div class="fw-semibold"><?= esc($pemeriksaan['nama_dokter']) ?></div>
                <div class="text-muted">Total obat: <?= rupiah($pemeriksaan['total_obat']) ?></div>
            </div>
        </div>
        <form action="<?= base_url('pemeriksaan/update/' . $pemeriksaan['id']) ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">Keluhan</label>
                <textarea name="keluhan" class="form-control" rows="2" required><?= old('keluhan') ?? esc((string) $pemeriksaan['keluhan']) ?></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Diagnosa</label>
                <textarea name="diagnosa" class="form-control" rows="2"><?= old('diagnosa') ?? esc((string) $pemeriksaan['diagnosa']) ?></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Tindakan</label>
                <textarea name="tindakan" class="form-control" rows="2"><?= old('tindakan') ?? esc((string) $pemeriksaan['tindakan']) ?></textarea>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Berat Badan (kg)</label>
                    <input type="number" name="berat_kg" class="form-control" min="0.01" max="999" step="0.01"
                        value="<?= old('berat_kg') ?? esc((string) ($pemeriksaan['berat_kg'] ?? '')) ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Suhu Tubuh (&deg;C)</label>
                    <input type="number" name="suhu_c" class="form-control" min="30" max="45" step="0.1"
                        value="<?= old('suhu_c') ?? esc((string) ($pemeriksaan['suhu_c'] ?? '')) ?>">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Biaya Jasa Dokter (Rp)</label>
                <input type="number" name="biaya_jasa" class="form-control" min="0" step="1"
                    value="<?= old('biaya_jasa') ?? esc((string) (int) $pemeriksaan['biaya_jasa']) ?>">
                <div class="form-text">Total biaya dihitung ulang otomatis: total obat + biaya jasa dokter.</div>
            </div>
            <div class="mb-3">
                <label class="form-label">Status Pemeriksaan</label>
                <select name="status" class="form-select">
                    <option value="proses" <?= $statusTerpilih == 'proses' ? 'selected' : '' ?>>Proses</option>
                    <option value="selesai" <?= $statusTerpilih == 'selesai' ? 'selected' : '' ?>>Selesai</option>
                </select>
                <div class="form-text">Saat status diubah ke selesai, dokter otomatis kembali berstatus tersedia.</div>
            </div>
            <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle"></i> Perbarui Pemeriksaan</button>
            <a href="<?= base_url('pemeriksaan') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
