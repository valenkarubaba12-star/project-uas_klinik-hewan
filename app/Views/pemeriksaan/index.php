<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold"><i class="bi bi-clipboard2-pulse"></i> Daftar Pemeriksaan Pasien</h5>
        <a href="<?= base_url('pemeriksaan/create') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i>
            Pemeriksaan Baru</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Pasien / Klien</th>
                        <th>Dokter</th>
                        <th>Keluhan</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Bayar</th>
                        <th width="190">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($pemeriksaan)): ?>
                        <tr><td colspan="8" class="text-center text-muted py-4">Belum ada data pemeriksaan.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($pemeriksaan as $p): ?>
                        <tr>
                            <td><span class="badge bg-dark"><?= esc($p['kode_pemeriksaan']) ?></span></td>
                            <td><?= esc($p['nama_hewan']) ?> <small class="text-muted">(<?= esc($p['jenis']) ?>)</small><br><small class="text-muted"><?= esc($p['nama_klien']) ?></small></td>
                            <td><?= esc($p['nama_dokter']) ?></td>
                            <td><?= esc(mb_strimwidth((string) $p['keluhan'], 0, 50, '...')) ?></td>
                            <td><?= rupiah($p['total_biaya']) ?></td>
                            <td>
                                <?php if ($p['status'] == 'proses'): ?>
                                    <span class="badge bg-warning text-dark">Proses</span>
                                <?php else: ?>
                                    <span class="badge bg-success">Selesai</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($p['pembayaran_id']): ?>
                                    <span class="badge <?= $p['status_bayar'] == 'lunas' ? 'bg-success' : 'bg-secondary' ?>"><?= esc($p['status_bayar']) ?></span>
                                <?php elseif ($p['status'] == 'selesai'): ?>
                                    <a href="<?= base_url('pembayaran/create?pemeriksaan_id=' . $p['id']) ?>"
                                        class="btn btn-outline-success btn-sm"><i class="bi bi-wallet2"></i> Bayar</a>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="<?= base_url('pemeriksaan/detail/' . $p['id']) ?>"
                                    class="btn btn-info btn-sm text-white" title="Detail"><i class="bi bi-eye"></i></a>
                                <?php if (! $p['pembayaran_id']): ?>
                                    <a href="<?= base_url('pemeriksaan/edit/' . $p['id']) ?>"
                                        class="btn btn-warning btn-sm text-white" title="Edit"><i class="bi bi-pencil"></i></a>
                                    <?= tombol_hapus(base_url('pemeriksaan/delete/' . $p['id']), 'Hapus data pemeriksaan ini? Stok obat yang terpakai akan dikembalikan.') ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
