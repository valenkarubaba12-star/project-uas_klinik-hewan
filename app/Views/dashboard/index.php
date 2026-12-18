<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="row g-3">
    <div class="col-md-3">
        <div class="card bg-primary text-white p-3 shadow-sm rounded-3">
            <h5>Klien</h5>
            <h2 class="fw-bold mb-0"><?= $total_klien ?></h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white p-3 shadow-sm rounded-3">
            <h5>Hewan Terdaftar</h5>
            <h2 class="fw-bold mb-0"><?= $total_hewan ?></h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-dark p-3 shadow-sm rounded-3">
            <h5>Sedang Diperiksa</h5>
            <h2 class="fw-bold mb-0"><?= $total_pemeriksaan ?></h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-danger text-white p-3 shadow-sm rounded-3">
            <h5>Stok Menipis</h5>
            <h2 class="fw-bold mb-0"><?= $total_stok_tipis ?></h2>
        </div>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-md-6">
        <div class="card border-success shadow-sm p-3 rounded-3">
            <h5 class="text-success"><i class="bi bi-cash-coin"></i> Pendapatan Hari Ini</h5>
            <h2 class="fw-bold mb-0"><?= rupiah($pendapatan_hari) ?></h2>
            <small class="text-muted">Dari pembayaran berstatus lunas</small>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-primary shadow-sm p-3 rounded-3">
            <h5 class="text-primary"><i class="bi bi-check2-circle"></i> Pemeriksaan Selesai Hari Ini</h5>
            <h2 class="fw-bold mb-0"><?= $selesai_hari_ini ?></h2>
            <small class="text-muted">Pasien yang sudah selesai ditangani</small>
        </div>
    </div>
</div>

<?php if (in_array((string) session()->get('role'), ['admin', 'owner'], true)): ?>
    <div class="row g-3 mt-1">
        <div class="col-lg-7">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-clipboard2-pulse"></i> Pasien Sedang Diperiksa</h5>
                    <a href="<?= base_url('pemeriksaan') ?>" class="btn btn-outline-primary btn-sm">Lihat Semua</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Pasien</th>
                                    <th>Dokter</th>
                                    <th>Masuk</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($pemeriksaan_aktif)): ?>
                                    <tr><td colspan="4" class="text-center text-muted py-3">Tidak ada pasien yang sedang diperiksa.</td></tr>
                                <?php else: foreach ($pemeriksaan_aktif as $p): ?>
                                    <tr>
                                        <td><a href="<?= base_url('pemeriksaan/detail/' . $p['id']) ?>"><span class="badge bg-dark"><?= esc($p['kode_pemeriksaan']) ?></span></a></td>
                                        <td><?= esc($p['nama_hewan']) ?> <small class="text-muted">(<?= esc($p['jenis']) ?> · <?= esc($p['nama_klien']) ?>)</small></td>
                                        <td><?= esc($p['nama_dokter']) ?></td>
                                        <td><?= esc(date('H:i', strtotime($p['created_at']))) ?></td>
                                    </tr>
                                <?php endforeach; endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-exclamation-triangle text-danger"></i> Stok Obat Menipis</h5>
                    <a href="<?= base_url('obat') ?>" class="btn btn-outline-primary btn-sm">Kelola Stok</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Obat</th>
                                    <th class="text-end">Sisa</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($stok_menipis)): ?>
                                    <tr><td colspan="2" class="text-center text-muted py-3">Semua stok aman.</td></tr>
                                <?php else: foreach ($stok_menipis as $o): ?>
                                    <tr>
                                        <td><?= esc($o['nama_obat']) ?></td>
                                        <td class="text-end"><span class="badge <?= (int) $o['stok'] === 0 ? 'bg-danger' : 'bg-warning text-dark' ?>"><?= (int) $o['stok'] ?> <?= esc($o['satuan']) ?></span></td>
                                    </tr>
                                <?php endforeach; endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>
