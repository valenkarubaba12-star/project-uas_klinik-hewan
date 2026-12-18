<?php
namespace App\Controllers;

use App\Models\DokterModel;
use App\Models\PemeriksaanModel;

class Dokter extends BaseController
{
    protected DokterModel $dokterModel;

    public function __construct()
    {
        $this->dokterModel = new DokterModel();
    }

    protected function rules(bool $denganStatus = false): array
    {
        $rules = [
            'nama'         => ['label' => 'Nama dokter', 'rules' => 'required|max_length[100]'],
            'telepon'      => ['label' => 'Telepon', 'rules' => ['required', 'min_length[8]', 'max_length[20]', 'regex_match[/^[0-9+\- ]+$/]']],
            'no_str'       => ['label' => 'No. STR', 'rules' => 'permit_empty|max_length[50]'],
            'spesialisasi' => ['label' => 'Spesialisasi', 'rules' => 'required|max_length[100]'],
        ];
        if ($denganStatus) {
            $rules['status'] = ['label' => 'Status', 'rules' => 'required|in_list[tersedia,sibuk]'];
        }
        return $rules;
    }

    protected function inputData(): array
    {
        $noStr = trim((string) $this->request->getPost('no_str'));

        return [
            'nama'         => trim((string) $this->request->getPost('nama')),
            'telepon'      => trim((string) $this->request->getPost('telepon')),
            'no_str'       => $noStr === '' ? null : $noStr,
            'spesialisasi' => trim((string) $this->request->getPost('spesialisasi')),
        ];
    }

    public function index()
    {
        $data = [
            'title'  => 'Data Dokter Hewan',
            'dokter' => $this->dokterModel->orderBy('id', 'DESC')->findAll()
        ];
        return view('dokter/index', $data);
    }

    public function create()
    {
        $data = ['title' => 'Tambah Dokter'];
        return view('dokter/create', $data);
    }

    public function store()
    {
        $data = $this->inputData();
        if (! $this->validateData($data, $this->rules())) {
            return $this->backWithErrors($this->validator->getErrors());
        }

        $data['status'] = 'tersedia';
        $this->dokterModel->insert($data);
        return redirect()->to(base_url('dokter'))->with('success', 'Data dokter berhasil disimpan.');
    }

    public function edit($id)
    {
        $dokter = $this->dokterModel->find($id);
        if (! $dokter) {
            return redirect()->to(base_url('dokter'))->with('error', 'Data dokter tidak ditemukan.');
        }

        $data = [
            'title'  => 'Edit Dokter',
            'dokter' => $dokter
        ];
        return view('dokter/edit', $data);
    }

    public function update($id)
    {
        if (! $this->dokterModel->find($id)) {
            return redirect()->to(base_url('dokter'))->with('error', 'Data dokter tidak ditemukan.');
        }
        $data = $this->inputData();
        $data['status'] = (string) $this->request->getPost('status');
        if (! $this->validateData($data, $this->rules(true))) {
            return $this->backWithErrors($this->validator->getErrors());
        }

        $this->dokterModel->update($id, $data);
        return redirect()->to(base_url('dokter'))->with('success', 'Data dokter berhasil diperbarui.');
    }

    public function delete($id)
    {
        if ((new PemeriksaanModel())->where('dokter_id', $id)->countAllResults() > 0) {
            return redirect()->to(base_url('dokter'))
                ->with('error', 'Dokter tidak dapat dihapus karena tercatat pada riwayat pemeriksaan.');
        }

        $this->dokterModel->delete($id);
        return redirect()->to(base_url('dokter'))->with('success', 'Data dokter berhasil dihapus.');
    }
}
