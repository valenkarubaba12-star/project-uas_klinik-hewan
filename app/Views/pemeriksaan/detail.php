<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="card shadow-sm border-0">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold"><i class="bi bi-receipt-cutoff me-2"></i>Detail Pemeriksaan <?= esc($pemeriksaan['kode_pemeriksaan']) ?></h5>
        <a href="<?= base_url('pemeriksaan') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
    </div>
    <div class="card-body">
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="border rounded p-3 h-100">
                    <small class="text-muted">Klien</small>
                    <div class="fw-semibold"><?= esc($pemeriksaan['nama_klien'] ?? '-') ?></div>
                    <small class="text-muted">Pasien</small>
                    <div><?= esc($pemeriksaan['nama_hewan'] ?? '-') ?> · <?= esc($pemeriksaan['jenis'] ?? '-') ?><?= ! empty($pemeriksaan['ras']) ? ' ' . esc($pemeriksaan['ras']) : '' ?> · <?= esc(ucfirst((string) ($pemeriksaan['jenis_kelamin'] ?? ''))) ?></div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="border rounded p-3 h-100">
                    <small class="text-muted">Dokter</small>
                    <div class="fw-semibold"><?= esc($pemeriksaan['nama_dokter'] ?? '-') ?></div>
                    <small class="text-muted">Status</small>
                    <div>
                        <span class="badge <?= ($pemeriksaan['status'] ?? '') === 'selesai' ? 'bg-success' : 'bg-warning text-dark' ?>"><?= esc(ucfirst($pemeriksaan['status'] ?? '-')) ?></span>
                        <?php if ($pembayaran): ?>
                            <span class="badge <?= $pembayaran['status_bayar'] === 'lunas' ? 'bg-success' : 'bg-secondary' ?>"><?= esc(ucfirst($pembayaran['status_bayar'])) ?></span>
                        <?php else: ?>
                            <span class="badge bg-light text-dark border">Belum dibayar</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="border rounded p-3 h-100">
                    <small class="text-muted">Tanda Vital</small>
                    <div>
                        Berat: <strong><?= $pemeriksaan['berat_kg'] !== null ? esc(rtrim(rtrim(number_format((float) $pemeriksaan['berat_kg'], 2, ',', '.'), '0'), ',')) . ' kg' : '-' ?></strong>
                        &nbsp;·&nbsp;
                        Suhu: <strong><?= $pemeriksaan['suhu_c'] !== null ? esc(number_format((float) $pemeriksaan['suhu_c'], 1, ',', '.')) . ' &deg;C' : '-' ?></strong>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="border rounded p-3 h-100">
                    <small class="text-muted">Keluhan</small>
                    <div><?= nl2br(esc((string) ($pemeriksaan['keluhan'] ?? ''))) ?: '-' ?></div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="border rounded p-3 h-100">
                    <small class="text-muted">Diagnosa</small>
                    <div><?= nl2br(esc((string) ($pemeriksaan['diagnosa'] ?? ''))) ?: '-' ?></div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="border rounded p-3 h-100">
                    <small class="text-muted">Tindakan</small>
                    <div><?= nl2br(esc((string) ($pemeriksaan['tindakan'] ?? ''))) ?: '-' ?></div>
                </div>
            </div>
        </div>

        <h6 class="fw-bold">Obat &amp; Vaksin yang Diberikan</h6>
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark"><tr><th>Kode</th><th>Nama</th><th>Jumlah</th><th>Aturan Pakai</th><th>Harga Satuan</th><th>Subtotal</th></tr></thead>
                <tbody>
                <?php if (empty($details)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada obat pada pemeriksaan ini.</td></tr>
                <?php else: foreach ($details as $item): ?>
                    <tr>
                        <td><?= esc($item['kode_obat'] ?? '-') ?></td>
                        <td><?= esc($item['nama_obat'] ?? '-') ?></td>
                        <td><?= (int) $item['jumlah'] ?> <?= esc($item['satuan'] ?? '') ?></td>
                        <td><?= esc((string) ($item['aturan_pakai'] ?? '')) ?: '-' ?></td>
                        <td><?= rupiah($item['harga_satuan']) ?></td>
                        <td><?= rupiah($item['subtotal']) ?></td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
                <tfoot>
                    <tr><th colspan="5" class="text-end">Total obat</th><th><?= rupiah($pemeriksaan['total_obat']) ?></th></tr>
                    <tr><th colspan="5" class="text-end">Biaya jasa dokter</th><th><?= rupiah($pemeriksaan['biaya_jasa']) ?></th></tr>
                    <tr class="table-primary"><th colspan="5" class="text-end">Total biaya</th><th><?= rupiah($pemeriksaan['total_biaya']) ?></th></tr>
                </tfoot>
            </table>
        </div>

        <div class="d-flex gap-2">
            <?php if ($pembayaran): ?>
                <a href="<?= base_url('pembayaran/cetak/' . $pembayaran['id']) ?>" class="btn btn-outline-primary btn-sm" target="_blank"><i class="bi bi-printer"></i> Cetak Struk</a>
            <?php elseif ($pemeriksaan['status'] === 'selesai'): ?>
                <a href="<?= base_url('pembayaran/create?pemeriksaan_id=' . $pemeriksaan['id']) ?>" class="btn btn-success btn-sm"><i class="bi bi-wallet2"></i> Proses Pembayaran</a>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
