<?php namespace App\Controllers;

use App\Models\PemeriksaanModel;
use App\Models\DetailPemeriksaanModel;
use App\Models\HewanModel;
use App\Models\DokterModel;
use App\Models\ObatModel;
use App\Models\PembayaranModel;

class Pemeriksaan extends BaseController {
    protected $pemeriksaanModel;
    protected $detailModel;
    protected $dokterModel;
    protected $obatModel;
    protected $pembayaranModel;

    public function __construct() {
        $this->pemeriksaanModel = new PemeriksaanModel();
        $this->detailModel      = new DetailPemeriksaanModel();
        $this->dokterModel      = new DokterModel();
        $this->obatModel        = new ObatModel();
        $this->pembayaranModel  = new PembayaranModel();
    }

    /**
     * Aturan untuk field yang sama di form tambah dan edit.
     */
    protected function ruleDasar(): array
    {
        return [
            'keluhan'    => ['label' => 'Keluhan', 'rules' => 'required|max_length[2000]'],
            'diagnosa'   => ['label' => 'Diagnosa', 'rules' => 'permit_empty|max_length[2000]'],
            'tindakan'   => ['label' => 'Tindakan', 'rules' => 'permit_empty|max_length[2000]'],
            'berat_kg'   => ['label' => 'Berat badan', 'rules' => 'permit_empty|numeric|greater_than[0]|less_than[1000]'],
            'suhu_c'     => ['label' => 'Suhu tubuh', 'rules' => 'permit_empty|numeric|greater_than_equal_to[30]|less_than_equal_to[45]'],
            'biaya_jasa' => ['label' => 'Biaya jasa dokter', 'rules' => 'permit_empty|numeric|greater_than_equal_to[0]|less_than[1000000000]'],
        ];
    }

    /**
     * Data field yang sama di form tambah dan edit (angka kosong -> NULL / 0).
     */
    protected function dataDasar(): array
    {
        $teksOpsional = function (string $field): ?string {
            $v = trim((string) $this->request->getPost($field));
            return $v === '' ? null : $v;
        };
        $angkaOpsional = function (string $field): ?float {
            $v = trim((string) $this->request->getPost($field));
            return $v === '' ? null : (float) $v;
        };

        return [
            'keluhan'    => trim((string) $this->request->getPost('keluhan')),
            'diagnosa'   => $teksOpsional('diagnosa'),
            'tindakan'   => $teksOpsional('tindakan'),
            'berat_kg'   => $angkaOpsional('berat_kg'),
            'suhu_c'     => $angkaOpsional('suhu_c'),
            'biaya_jasa' => (float) $this->request->getPost('biaya_jasa'),
        ];
    }

    public function index() {
        $data = [
            'title'       => 'Daftar Pemeriksaan Pasien',
            'pemeriksaan' => $this->pemeriksaanModel->getFullPemeriksaan()
        ];
        return view('pemeriksaan/index', $data);
    }

    public function create() {
        $data = [
            'title'  => 'Pendaftaran Pemeriksaan Baru',
            'hewan'  => (new HewanModel())->getWithKlien(),
            'dokter' => $this->dokterModel->where('status', 'tersedia')->findAll(),
            'obat'   => $this->obatModel->where('stok >', 0)->orderBy('nama_obat', 'ASC')->findAll()
        ];
        return view('pemeriksaan/create', $data);
    }

    public function store()
    {
        $rules = $this->ruleDasar() + [
            'hewan_id'  => ['label' => 'Hewan', 'rules' => 'required|is_natural_no_zero|is_not_unique[hewan.id]'],
            'dokter_id' => ['label' => 'Dokter', 'rules' => 'required|is_natural_no_zero|is_not_unique[dokter.id]'],
        ];
        if (! $this->validate($rules)) {
            return $this->backWithErrors($this->validator->getErrors());
        }

        $hewanId  = (int) $this->request->getPost('hewan_id');
        $dokterId = (int) $this->request->getPost('dokter_id');

        $dokter = $this->dokterModel->find($dokterId);
        if (! $dokter || $dokter['status'] !== 'tersedia') {
            return $this->backWithErrors('Dokter tidak valid atau sedang menangani pasien lain.');
        }

        // Gabungkan baris obat yang sama: obat_id => [jumlah, aturan pakai]
        $obatIds = (array) ($this->request->getPost('obat_id') ?? []);
        $jumlahs = (array) ($this->request->getPost('jumlah') ?? []);
        $aturans = (array) ($this->request->getPost('aturan_pakai') ?? []);
        $items   = [];
        foreach ($obatIds as $i => $obatId) {
            if (! is_scalar($obatId) || (int) $obatId < 1) {
                continue;
            }
            $obatId = (int) $obatId;
            $qty    = (isset($jumlahs[$i]) && is_scalar($jumlahs[$i])) ? (int) $jumlahs[$i] : 0;
            if ($qty < 1) {
                return $this->backWithErrors('Jumlah obat yang dipilih harus minimal 1.');
            }
            $aturan = (isset($aturans[$i]) && is_string($aturans[$i])) ? mb_substr(trim($aturans[$i]), 0, 100) : '';

            $items[$obatId] ??= ['qty' => 0, 'aturan' => ''];
            $items[$obatId]['qty'] += $qty;
            if ($items[$obatId]['aturan'] === '' && $aturan !== '') {
                $items[$obatId]['aturan'] = $aturan;
            }
        }

        $daftarObat = [];
        if ($items !== []) {
            foreach ($this->obatModel->whereIn('id', array_keys($items))->findAll() as $row) {
                $daftarObat[(int) $row['id']] = $row;
            }
        }

        $totalObat   = 0.0;
        $detailItems = [];
        foreach ($items as $obatId => $item) {
            $obat = $daftarObat[$obatId] ?? null;
            if (! $obat) {
                return $this->backWithErrors('Obat yang dipilih tidak ditemukan.');
            }
            if ($item['qty'] > 9999) {
                return $this->backWithErrors('Jumlah per obat maksimal 9999.');
            }
            if ((int) $obat['stok'] < $item['qty']) {
                return $this->backWithErrors("Stok {$obat['nama_obat']} tidak mencukupi (tersisa {$obat['stok']} {$obat['satuan']}).");
            }

            // Harga selalu diambil dari database, bukan dari input form
            $subtotal    = (float) $obat['harga_jual'] * $item['qty'];
            $totalObat  += $subtotal;
            $detailItems[] = [
                'obat_id'      => $obatId,
                'jumlah'       => $item['qty'],
                'harga_satuan' => $obat['harga_jual'],
                'subtotal'     => $subtotal,
                'aturan_pakai' => $item['aturan'] === '' ? null : $item['aturan'],
                '_nama'        => $obat['nama_obat'],
                '_satuan'      => $obat['satuan'],
            ];
        }

        $dasar = $this->dataDasar();
        $totalBiaya = $dasar['biaya_jasa'] + $totalObat;
        if ($totalBiaya <= 0) {
            return $this->backWithErrors('Total biaya tidak boleh nol. Isi biaya jasa dokter atau pilih minimal satu obat.');
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            $pemeriksaanId = $this->pemeriksaanModel->insert($dasar + [
                'kode_pemeriksaan' => 'KLN-' . date('YmdHis') . random_int(10, 99),
                'hewan_id'         => $hewanId,
                'dokter_id'        => $dokterId,
                'total_obat'       => $totalObat,
                'total_biaya'      => $totalBiaya,
                'status'           => 'proses',
            ]);
            if (! $pemeriksaanId) {
                throw new \RuntimeException('Gagal menyimpan data pemeriksaan.');
            }

            foreach ($detailItems as $item) {
                // Kurangi stok secara atomik: hanya berhasil jika stok masih cukup saat ini
                $db->table('obat')
                    ->set('stok', 'stok - ' . (int) $item['jumlah'], false)
                    ->set('updated_at', date('Y-m-d H:i:s'))
                    ->where('id', $item['obat_id'])
                    ->where('stok >=', $item['jumlah'])
                    ->update();
                if ($db->affectedRows() !== 1) {
                    throw new \DomainException("Stok {$item['_nama']} tidak mencukupi. Silakan periksa kembali.");
                }

                unset($item['_nama'], $item['_satuan']);
                $item['pemeriksaan_id'] = $pemeriksaanId;
                if (! $this->detailModel->insert($item)) {
                    throw new \RuntimeException('Gagal menyimpan detail obat.');
                }
            }

            if (! $this->dokterModel->update($dokterId, ['status' => 'sibuk'])) {
                throw new \RuntimeException('Gagal memperbarui status dokter.');
            }

            $db->transCommit();
        } catch (\DomainException $e) {
            $db->transRollback();
            return $this->backWithErrors($e->getMessage());
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Pemeriksaan::store gagal: ' . $e->getMessage());
            return $this->backWithErrors('Data pemeriksaan gagal disimpan. Silakan coba lagi.');
        }

        return redirect()->to(base_url('pemeriksaan'))->with('success', 'Pemeriksaan berhasil didaftarkan.');
    }

    public function detail($id) {
        $pemeriksaan = $this->pemeriksaanModel->getFullPemeriksaan($id);
        if (! $pemeriksaan) {
            return redirect()->to(base_url('pemeriksaan'))->with('error', 'Data pemeriksaan tidak ditemukan.');
        }
        return view('pemeriksaan/detail', [
            'title'       => 'Detail Pemeriksaan',
            'pemeriksaan' => $pemeriksaan,
            'details'     => $this->detailModel->getItemsByPemeriksaan($id),
            'pembayaran'  => $this->pembayaranModel->where('pemeriksaan_id', $id)->first(),
        ]);
    }

    public function edit($id)
    {
        $pemeriksaan = $this->pemeriksaanModel->getFullPemeriksaan($id);
        if (! $pemeriksaan) {
            return redirect()->to(base_url('pemeriksaan'))->with('error', 'Data pemeriksaan tidak ditemukan.');
        }
        if ($pemeriksaan['pembayaran_id']) {
            return redirect()->to(base_url('pemeriksaan'))->with('error', 'Pemeriksaan ini sudah dibayar sehingga datanya tidak dapat diubah.');
        }

        $data = [
            'title'       => 'Edit Data Pemeriksaan',
            'pemeriksaan' => $pemeriksaan,
        ];
        return view('pemeriksaan/edit', $data);
    }

    public function update($id) {
        $pemeriksaan = $this->pemeriksaanModel->find($id);
        if (! $pemeriksaan) {
            return redirect()->to(base_url('pemeriksaan'))->with('error', 'Data pemeriksaan tidak ditemukan.');
        }
        if ($this->pembayaranModel->where('pemeriksaan_id', $id)->first()) {
            return redirect()->to(base_url('pemeriksaan'))->with('error', 'Pemeriksaan ini sudah dibayar sehingga datanya tidak dapat diubah.');
        }

        $rules = $this->ruleDasar() + [
            'status' => ['label' => 'Status', 'rules' => 'required|in_list[proses,selesai]'],
        ];
        if (! $this->validate($rules)) {
            return $this->backWithErrors($this->validator->getErrors());
        }

        $dasar      = $this->dataDasar();
        $totalBiaya = (float) $pemeriksaan['total_obat'] + $dasar['biaya_jasa'];
        if ($totalBiaya <= 0) {
            return $this->backWithErrors('Total biaya tidak boleh nol. Isi biaya jasa dokter.');
        }

        $this->pemeriksaanModel->update($id, $dasar + [
            'total_biaya' => $totalBiaya,
            'status'      => (string) $this->request->getPost('status'),
        ]);

        // Dokter otomatis tersedia lagi saat pemeriksaan selesai (atau sibuk lagi jika dibuka kembali)
        $this->syncStatusDokter($pemeriksaan['dokter_id']);

        return redirect()->to(base_url('pemeriksaan'))->with('success', 'Data pemeriksaan berhasil diperbarui.');
    }

    public function delete($id)
    {
        $pemeriksaan = $this->pemeriksaanModel->find($id);
        if (! $pemeriksaan) {
            return redirect()->to(base_url('pemeriksaan'))->with('error', 'Data pemeriksaan tidak ditemukan.');
        }
        if ($this->pembayaranModel->where('pemeriksaan_id', $id)->first()) {
            return redirect()->to(base_url('pemeriksaan'))
                ->with('error', 'Pemeriksaan sudah memiliki pembayaran. Hapus data pembayarannya terlebih dahulu.');
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            // Membatalkan pemeriksaan = stok obat yang tercatat dikembalikan
            foreach ($this->detailModel->where('pemeriksaan_id', $id)->findAll() as $d) {
                $db->table('obat')
                    ->set('stok', 'stok + ' . (int) $d['jumlah'], false)
                    ->set('updated_at', date('Y-m-d H:i:s'))
                    ->where('id', $d['obat_id'])
                    ->update();
            }

            $this->detailModel->where('pemeriksaan_id', $id)->delete();
            $this->pemeriksaanModel->delete($id);
            $this->syncStatusDokter($pemeriksaan['dokter_id']);

            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Pemeriksaan::delete gagal: ' . $e->getMessage());
            return redirect()->to(base_url('pemeriksaan'))->with('error', 'Data pemeriksaan gagal dihapus.');
        }

        return redirect()->to(base_url('pemeriksaan'))->with('success', 'Data pemeriksaan dihapus dan stok obat dikembalikan.');
    }

    /**
     * Status dokter = sibuk jika masih punya pemeriksaan berstatus proses, selain itu tersedia.
     */
    protected function syncStatusDokter($dokterId): void
    {
        $aktif = $this->pemeriksaanModel
            ->where('dokter_id', $dokterId)
            ->where('status', 'proses')
            ->countAllResults();

        $this->dokterModel->update($dokterId, ['status' => $aktif > 0 ? 'sibuk' : 'tersedia']);
    }
}
