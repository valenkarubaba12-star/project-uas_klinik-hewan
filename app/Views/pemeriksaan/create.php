<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<?php
// Nilai lama (jika validasi gagal) agar baris obat tidak hilang
$oldObat    = (array) (old('obat_id', null, false) ?? ['']);
$oldJumlah  = (array) (old('jumlah', null, false) ?? [1]);
$oldAturan  = (array) (old('aturan_pakai', null, false) ?? ['']);
$oldHewan   = (string) old('hewan_id', null, false);
$oldDokter  = (string) old('dokter_id', null, false);
?>
<div class="card shadow-sm col-md-10">
    <div class="card-header bg-white"><h5 class="mb-0 fw-bold">Daftarkan Pemeriksaan Baru</h5></div>
    <div class="card-body">
        <?php if (empty($hewan)): ?>
            <div class="alert alert-warning"><i class="bi bi-exclamation-triangle me-1"></i> Belum ada data hewan. Tambahkan klien dan hewan terlebih dahulu.</div>
        <?php endif; ?>
        <?php if (empty($dokter)): ?>
            <div class="alert alert-warning"><i class="bi bi-exclamation-triangle me-1"></i> Semua dokter sedang menangani pasien. Pemeriksaan baru dapat dibuat setelah ada dokter yang tersedia.</div>
        <?php endif; ?>
        <form action="<?= base_url('pemeriksaan/store') ?>" method="post">
            <?= csrf_field() ?>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Pasien (Hewan)</label>
                    <select name="hewan_id" class="form-select" required>
                        <option value="">-- Pilih Hewan --</option>
                        <?php foreach ($hewan as $h): ?>
                            <option value="<?= $h['id'] ?>" <?= $oldHewan === (string) $h['id'] ? 'selected' : '' ?>><?= esc($h['nama_hewan']) ?> (<?= esc($h['jenis']) ?>) - <?= esc($h['nama_klien']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Dokter (Status Tersedia)</label>
                    <select name="dokter_id" class="form-select" required>
                        <option value="">-- Pilih Dokter --</option>
                        <?php foreach ($dokter as $d): ?>
                            <option value="<?= $d['id'] ?>" <?= $oldDokter === (string) $d['id'] ? 'selected' : '' ?>><?= esc($d['nama']) ?> (<?= esc($d['spesialisasi']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Keluhan</label>
                <textarea name="keluhan" class="form-control" rows="2" placeholder="Mis. muntah sejak kemarin, nafsu makan turun" required><?= old('keluhan') ?></textarea>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Diagnosa <small class="text-muted">(opsional)</small></label>
                    <textarea name="diagnosa" class="form-control" rows="2"><?= old('diagnosa') ?></textarea>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tindakan <small class="text-muted">(opsional)</small></label>
                    <textarea name="tindakan" class="form-control" rows="2"><?= old('tindakan') ?></textarea>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Berat Badan (kg) <small class="text-muted">(opsional)</small></label>
                    <input type="number" name="berat_kg" class="form-control" min="0.01" max="999" step="0.01" value="<?= old('berat_kg') ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Suhu Tubuh (&deg;C) <small class="text-muted">(opsional)</small></label>
                    <input type="number" name="suhu_c" class="form-control" min="30" max="45" step="0.1" value="<?= old('suhu_c') ?>">
                </div>
            </div>

            <hr>
            <h6 class="fw-bold">Obat / Vaksin yang Diberikan <small class="text-muted fw-normal">(opsional, stok otomatis berkurang)</small></h6>
            <?php if (empty($obat)): ?>
                <div class="alert alert-info py-2"><i class="bi bi-info-circle me-1"></i> Tidak ada obat dengan stok tersedia.</div>
            <?php endif; ?>
            <div id="part-container">
                <?php foreach ($oldObat as $i => $oldId): ?>
                    <div class="row mb-2 part-row">
                        <div class="col-md-5">
                            <select name="obat_id[]" class="form-select obat-select">
                                <option value="" data-harga="0" data-stok="0">-- Pilih Obat --</option>
                                <?php foreach ($obat as $o): ?>
                                    <option value="<?= $o['id'] ?>" data-harga="<?= (float) $o['harga_jual'] ?>" data-stok="<?= (int) $o['stok'] ?>" <?= (string) $oldId === (string) $o['id'] ? 'selected' : '' ?>><?= esc($o['nama_obat']) ?> - <?= rupiah($o['harga_jual']) ?> (stok <?= (int) $o['stok'] ?> <?= esc($o['satuan']) ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <input type="number" name="jumlah[]" class="form-control jumlah-input" placeholder="Jumlah" min="1" max="9999" value="<?= esc((string) ($oldJumlah[$i] ?? 1)) ?>">
                        </div>
                        <div class="col-md-4">
                            <input type="text" name="aturan_pakai[]" class="form-control" maxlength="100" placeholder="Aturan pakai, mis. 2x1 sesudah makan" value="<?= esc((string) ($oldAturan[$i] ?? '')) ?>">
                        </div>
                        <div class="col-md-1">
                            <button type="button" class="btn btn-danger remove-part" title="Hapus baris"><i class="bi bi-trash"></i></button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <button type="button" id="add-part" class="btn btn-outline-secondary btn-sm mb-3">+ Tambah Obat Lain</button>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Biaya Jasa Dokter (Rp)</label>
                    <input type="number" name="biaya_jasa" id="biaya_jasa" class="form-control" min="0" step="1" value="<?= old('biaya_jasa') ?? '0' ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Estimasi Total</label>
                    <input type="text" id="estimasi_total" class="form-control bg-light fw-bold text-success" readonly value="Rp 0">
                </div>
            </div>

            <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Simpan &amp; Mulai Pemeriksaan</button>
            <a href="<?= base_url('pemeriksaan') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<script>
const container = document.getElementById('part-container');

// Batasi jumlah sesuai stok obat yang dipilih
function aturBatas(row) {
    const opt = row.querySelector('.obat-select').selectedOptions[0];
    const stok = opt ? parseInt(opt.dataset.stok, 10) || 0 : 0;
    const input = row.querySelector('.jumlah-input');
    if (stok > 0) {
        input.max = stok;
        if ((parseInt(input.value, 10) || 0) > stok) input.value = stok;
    } else {
        input.max = 9999;
    }
}

function hitungTotal() {
    let total = parseFloat(document.getElementById('biaya_jasa').value) || 0;
    container.querySelectorAll('.part-row').forEach(function (row) {
        const opt = row.querySelector('.obat-select').selectedOptions[0];
        const harga = opt ? parseFloat(opt.dataset.harga) || 0 : 0;
        const qty = parseInt(row.querySelector('.jumlah-input').value, 10) || 0;
        total += harga * qty;
    });
    document.getElementById('estimasi_total').value = 'Rp ' + total.toLocaleString('id-ID');
}

document.getElementById('add-part').addEventListener('click', function () {
    const newRow = container.querySelector('.part-row').cloneNode(true);
    newRow.querySelector('.obat-select').value = '';
    newRow.querySelector('.jumlah-input').value = 1;
    newRow.querySelector('[name="aturan_pakai[]"]').value = '';
    container.appendChild(newRow);
    aturBatas(newRow);
    hitungTotal();
});

container.addEventListener('click', function (e) {
    const tombol = e.target.closest('.remove-part');
    if (!tombol) return;
    if (container.querySelectorAll('.part-row').length > 1) {
        tombol.closest('.part-row').remove();
        hitungTotal();
    }
});

container.addEventListener('change', function (e) {
    const row = e.target.closest('.part-row');
    if (row && e.target.classList.contains('obat-select')) aturBatas(row);
    hitungTotal();
});
container.addEventListener('input', function (e) {
    const row = e.target.closest('.part-row');
    if (row && e.target.classList.contains('jumlah-input')) aturBatas(row);
    hitungTotal();
});
document.getElementById('biaya_jasa').addEventListener('input', hitungTotal);

container.querySelectorAll('.part-row').forEach(aturBatas);
hitungTotal();
</script>
<?= $this->endSection() ?>
