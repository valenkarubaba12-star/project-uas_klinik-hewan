<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold"><i class="bi bi-person-badge"></i> Tim Dokter Hewan</h5>
        <a href="<?= base_url('dokter/create') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah
            Dokter</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>No. STR</th>
                        <th>Telepon</th>
                        <th>Spesialisasi</th>
                        <th>Status</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($dokter)): ?>
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data dokter.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($dokter as $d): ?>
                        <tr>
                            <td><?= esc($d['nama']) ?></td>
                            <td><?= esc($d['no_str']) ?: '-' ?></td>
                            <td><?= esc($d['telepon']) ?></td>
                            <td><?= esc($d['spesialisasi']) ?></td>
                            <td>
                                <span class="badge <?= $d['status'] == 'tersedia' ? 'bg-success' : 'bg-secondary' ?>">
                                    <?= esc($d['status']) ?>
                                </span>
                            </td>
                            <td>
                                <a href="<?= base_url('dokter/edit/' . $d['id']) ?>"
                                    class="btn btn-warning btn-sm text-white"><i class="bi bi-pencil"></i></a>
                                <?= tombol_hapus(base_url('dokter/delete/' . $d['id']), 'Hapus data dokter ini?') ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
