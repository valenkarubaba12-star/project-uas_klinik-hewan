<?php
namespace App\Controllers;

use App\Models\ObatModel;
use App\Models\DetailPemeriksaanModel;

class Obat extends BaseController
{
    protected ObatModel $obatModel;

    public function __construct()
    {
        $this->obatModel = new ObatModel();
    }

    /**
     * @param int|string|null $id ID obat yang sedang diedit (dikecualikan dari cek kode unik)
     */
    protected function rules($id = null): array
    {
        $unikKode = $id === null
            ? 'is_unique[obat.kode_obat]'
            : 'is_unique[obat.kode_obat,id,' . (int) $id . ']';

        return [
            'kode_obat'  => ['label' => 'Kode obat', 'rules' => 'required|max_length[50]|' . $unikKode],
            'nama_obat'  => ['label' => 'Nama obat', 'rules' => 'required|max_length[100]'],
            'kategori'   => ['label' => 'Kategori', 'rules' => 'required|in_list[obat,vaksin,vitamin,lainnya]'],
            'satuan'     => ['label' => 'Satuan', 'rules' => 'required|max_length[20]'],
            'stok'       => ['label' => 'Stok', 'rules' => 'required|is_natural|less_than[1000000]'],
            'harga_beli' => ['label' => 'Harga beli', 'rules' => 'required|numeric|greater_than_equal_to[0]|less_than[1000000000]'],
            'harga_jual' => ['label' => 'Harga jual', 'rules' => 'required|numeric|greater_than_equal_to[0]|less_than[1000000000]'],
        ];
    }

    protected function inputData(): array
    {
        return [
            'kode_obat'  => strtoupper(trim((string) $this->request->getPost('kode_obat'))),
            'nama_obat'  => trim((string) $this->request->getPost('nama_obat')),
            'kategori'   => (string) $this->request->getPost('kategori'),
            'satuan'     => trim((string) $this->request->getPost('satuan')),
            'stok'       => $this->request->getPost('stok'),
            'harga_beli' => $this->request->getPost('harga_beli'),
            'harga_jual' => $this->request->getPost('harga_jual'),
        ];
    }

    public function index()
    {
        $data = [
            'title' => 'Obat, Vaksin & Stok',
            'obat'  => $this->obatModel->orderBy('kode_obat', 'ASC')->findAll()
        ];
        return view('obat/index', $data);
    }

    public function create()
    {
        $data = ['title' => 'Tambah Obat Baru'];
        return view('obat/create', $data);
    }

    public function store()
    {
        // Validasi dilakukan pada data yang sudah dinormalisasi (kode obat huruf besar)
        $data = $this->inputData();
        if (! $this->validateData($data, $this->rules())) {
            return $this->backWithErrors($this->validator->getErrors());
        }

        $data['stok']       = (int) $data['stok'];
        $data['harga_beli'] = (float) $data['harga_beli'];
        $data['harga_jual'] = (float) $data['harga_jual'];
        $this->obatModel->insert($data);
        return redirect()->to(base_url('obat'))->with('success', 'Data obat berhasil disimpan.');
    }

    public function edit($id)
    {
        $obat = $this->obatModel->find($id);
        if (! $obat) {
            return redirect()->to(base_url('obat'))->with('error', 'Data obat tidak ditemukan.');
        }

        $data = [
            'title' => 'Edit Obat',
            'obat'  => $obat
        ];
        return view('obat/edit', $data);
    }

    public function update($id)
    {
        if (! $this->obatModel->find($id)) {
            return redirect()->to(base_url('obat'))->with('error', 'Data obat tidak ditemukan.');
        }
        $data = $this->inputData();
        if (! $this->validateData($data, $this->rules($id))) {
            return $this->backWithErrors($this->validator->getErrors());
        }

        $data['stok']       = (int) $data['stok'];
        $data['harga_beli'] = (float) $data['harga_beli'];
        $data['harga_jual'] = (float) $data['harga_jual'];
        $this->obatModel->update($id, $data);
        return redirect()->to(base_url('obat'))->with('success', 'Data obat berhasil diperbarui.');
    }

    public function delete($id)
    {
        if ((new DetailPemeriksaanModel())->where('obat_id', $id)->countAllResults() > 0) {
            return redirect()->to(base_url('obat'))
                ->with('error', 'Obat sudah pernah dipakai pada pemeriksaan sehingga tidak dapat dihapus. Set stoknya menjadi 0 jika sudah tidak dijual.');
        }

        $this->obatModel->delete($id);
        return redirect()->to(base_url('obat'))->with('success', 'Data obat berhasil dihapus.');
    }
}
