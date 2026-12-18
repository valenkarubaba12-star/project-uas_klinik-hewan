<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold"><span>🐾</span> Data Hewan (Pasien)</h5>
        <a href="<?= base_url('hewan/create') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i>
            Tambah Hewan</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Jenis / Ras</th>
                        <th>Kelamin</th>
                        <th>Tgl. Lahir</th>
                        <th>Pemilik</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($hewan)): ?>
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data hewan.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($hewan as $h): ?>
                        <tr>
                            <td><span class="badge bg-secondary"><?= esc($h['nama_hewan']) ?></span></td>
                            <td><?= esc($h['jenis']) ?><?= $h['ras'] ? ' - ' . esc($h['ras']) : '' ?></td>
                            <td><?= esc(ucfirst($h['jenis_kelamin'])) ?></td>
                            <td><?= $h['tanggal_lahir'] ? esc(date('d-m-Y', strtotime($h['tanggal_lahir']))) : '-' ?></td>
                            <td><?= esc($h['nama_klien']) ?></td>
                            <td>
                                <a href="<?= base_url('hewan/edit/' . $h['id']) ?>"
                                    class="btn btn-warning btn-sm text-white"><i class="bi bi-pencil"></i></a>
                                <?= tombol_hapus(base_url('hewan/delete/' . $h['id']), 'Hapus data hewan ini?') ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
