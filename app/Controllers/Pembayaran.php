<?php namespace App\Controllers;

use App\Models\PembayaranModel;
use App\Models\PemeriksaanModel;
use App\Models\DetailPemeriksaanModel;

class Pembayaran extends BaseController {
    protected $pembayaranModel;
    protected $pemeriksaanModel;

    public function __construct() {
        $this->pembayaranModel  = new PembayaranModel();
        $this->pemeriksaanModel = new PemeriksaanModel();
    }

    public function index() {
        $data = [
            'title'      => 'Transaksi Pembayaran',
            'pembayaran' => $this->pembayaranModel->getWithPemeriksaan()
        ];
        return view('pembayaran/index', $data);
    }

    public function create() {
        $data = [
            'title'       => 'Input Transaksi Pembayaran',
            'pemeriksaan' => $this->pemeriksaanModel->getBelumDibayar(),
            // Dipakai tombol "Bayar" dari halaman pemeriksaan: ?pemeriksaan_id=ID
            'terpilih'    => (int) $this->request->getGet('pemeriksaan_id'),
        ];
        return view('pembayaran/create', $data);
    }

    public function getTotalTagihan($pemeriksaanId) {
        $pemeriksaan = $this->pemeriksaanModel->find($pemeriksaanId);
        return $this->response->setJSON([
            'total_biaya' => $pemeriksaan ? $pemeriksaan['total_biaya'] : 0
        ]);
    }

    public function store()
    {
        $pemeriksaanId = (int) $this->request->getPost('pemeriksaan_id');
        $jumlahBayar   = (float) $this->request->getPost('jumlah_bayar');
        $metode        = (string) $this->request->getPost('metode');

        $pemeriksaan = $this->pemeriksaanModel->find($pemeriksaanId);
        if (! $pemeriksaan || $pemeriksaan['status'] !== 'selesai') {
            return $this->backWithErrors('Pemeriksaan tidak ditemukan atau belum selesai.');
        }

        // Satu pembayaran per pemeriksaan; cegah penagihan ganda
        if ($this->pembayaranModel->where('pemeriksaan_id', $pemeriksaanId)->first()) {
            return redirect()->to(base_url('pembayaran'))->with('error', 'Pemeriksaan ini sudah memiliki transaksi pembayaran.');
        }

        $totalTagihan = (float) $pemeriksaan['total_biaya'];
        if ($jumlahBayar <= 0 || $jumlahBayar < $totalTagihan) {
            return $this->backWithErrors('Jumlah bayar harus sama dengan atau lebih besar dari total tagihan.');
        }

        if ($jumlahBayar >= 10000000000) {
            return $this->backWithErrors('Jumlah bayar terlalu besar.');
        }

        if (! in_array($metode, ['cash', 'qris', 'debit'], true)) {
            return $this->backWithErrors('Metode pembayaran tidak valid.');
        }

        try {
            $pembayaranId = $this->pembayaranModel->insert([
                'pemeriksaan_id' => $pemeriksaanId,
                'total_tagihan'  => $totalTagihan,
                'jumlah_bayar'   => $jumlahBayar,
                'kembalian'      => $jumlahBayar - $totalTagihan,
                'metode'         => $metode,
                'status_bayar'   => 'lunas',
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'Pembayaran::store gagal: ' . $e->getMessage());
            $pembayaranId = false;
        }

        if (! $pembayaranId) {
            return $this->backWithErrors('Pembayaran gagal disimpan. Periksa data dan konfigurasi database.');
        }

        return redirect()->to(base_url('pembayaran/cetak/' . $pembayaranId));
    }

    public function cetakStruk($id) {
        $pembayaran = $this->pembayaranModel->find($id);
        if (! $pembayaran) {
            return redirect()->to(base_url('pembayaran'))->with('error', 'Data pembayaran tidak ditemukan.');
        }

        $pemeriksaan = $this->pemeriksaanModel->getFullPemeriksaan($pembayaran['pemeriksaan_id']);
        if (! $pemeriksaan) {
            return redirect()->to(base_url('pembayaran'))->with('error', 'Data pemeriksaan tidak ditemukan.');
        }
        $detail = (new DetailPemeriksaanModel())->getItemsByPemeriksaan($pemeriksaan['id']);

        $data = [
            'pembayaran'  => $pembayaran,
            'pemeriksaan' => $pemeriksaan,
            'details'     => $detail,
            'kasir'       => (string) session()->get('username'),
        ];
        return view('pembayaran/cetak_struk', $data);
    }

    public function edit($id)
    {
        $pembayaran = $this->pembayaranModel->getWithPemeriksaan($id);
        if (! $pembayaran) {
            return redirect()->to(base_url('pembayaran'))->with('error', 'Data pembayaran tidak ditemukan.');
        }

        $data = [
            'title' => 'Edit Pembayaran',
            'pembayaran' => $pembayaran,
        ];
        return view('pembayaran/edit', $data);
    }

    public function update($id)
    {
        $pembayaran = $this->pembayaranModel->find($id);
        if (! $pembayaran) {
            return redirect()->to(base_url('pembayaran'))->with('error', 'Data pembayaran tidak ditemukan.');
        }

        $metode = (string) $this->request->getPost('metode');
        $status = (string) $this->request->getPost('status_bayar');
        if (! in_array($metode, ['cash', 'qris', 'debit'], true)
            || ! in_array($status, ['lunas', 'pending'], true)) {
            return $this->backWithErrors('Data pembayaran tidak valid.');
        }

        $this->pembayaranModel->update($id, [
            'metode' => $metode,
            'status_bayar' => $status,
        ]);
        return redirect()->to(base_url('pembayaran'))->with('success', 'Transaksi berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->pembayaranModel->delete($id);
        return redirect()->to(base_url('pembayaran'))->with('success', 'Data transaksi berhasil dihapus.');
    }
}
