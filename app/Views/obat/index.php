<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<?php $batas = \App\Models\ObatModel::BATAS_STOK_MENIPIS; ?>
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold"><i class="bi bi-capsule"></i> Obat, Vaksin &amp; Stok</h5>
        <a href="<?= base_url('obat/create') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i>
            Tambah Obat</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Harga Beli</th>
                        <th>Harga Jual</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($obat)): ?>
                        <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data obat.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($obat as $o): ?>
                        <tr>
                            <td><span class="badge bg-secondary"><?= esc($o['kode_obat']) ?></span></td>
                            <td><?= esc($o['nama_obat']) ?></td>
                            <td><span class="badge bg-info text-dark"><?= esc($o['kategori']) ?></span></td>
                            <td>
                                <?php $stok = (int) $o['stok']; ?>
                                <span class="badge <?= $stok === 0 ? 'bg-danger' : ($stok <= $batas ? 'bg-warning text-dark' : 'bg-success') ?>">
                                    <?= $stok ?> <?= esc($o['satuan']) ?>
                                </span>
                            </td>
                            <td><?= rupiah($o['harga_beli']) ?></td>
                            <td><?= rupiah($o['harga_jual']) ?></td>
                            <td>
                                <a href="<?= base_url('obat/edit/' . $o['id']) ?>"
                                    class="btn btn-warning btn-sm text-white"><i class="bi bi-pencil"></i></a>
                                <?= tombol_hapus(base_url('obat/delete/' . $o['id']), 'Hapus data obat ini?') ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <small class="text-muted">Stok berwarna kuning berarti menipis (sisa <?= $batas ?> atau kurang).</small>
    </div>
</div>
<?= $this->endSection() ?>
