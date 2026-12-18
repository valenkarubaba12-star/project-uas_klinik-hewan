<?php
namespace App\Controllers;

use App\Models\KlienModel;
use App\Models\PemeriksaanModel;

class Klien extends BaseController
{
    protected KlienModel $klienModel;

    public function __construct()
    {
        $this->klienModel = new KlienModel();
    }

    protected function rules(): array
    {
        return [
            'nama'    => ['label' => 'Nama', 'rules' => 'required|max_length[100]'],
            'telepon' => ['label' => 'Telepon', 'rules' => ['required', 'min_length[8]', 'max_length[20]', 'regex_match[/^[0-9+\- ]+$/]']],
            'alamat'  => ['label' => 'Alamat', 'rules' => 'permit_empty|max_length[500]'],
        ];
    }

    protected function inputData(): array
    {
        return [
            'nama'    => trim((string) $this->request->getPost('nama')),
            'telepon' => trim((string) $this->request->getPost('telepon')),
            'alamat'  => trim((string) $this->request->getPost('alamat')),
        ];
    }

    public function index()
    {
        $data = [
            'title' => 'Data Klien (Pemilik Hewan)',
            'klien' => $this->klienModel->orderBy('id', 'DESC')->findAll()
        ];
        return view('klien/index', $data);
    }

    public function create()
    {
        $data = ['title' => 'Tambah Klien'];
        return view('klien/create', $data);
    }

    public function store()
    {
        $data = $this->inputData();
        if (! $this->validateData($data, $this->rules())) {
            return $this->backWithErrors($this->validator->getErrors());
        }

        $this->klienModel->insert($data);
        return redirect()->to(base_url('klien'))->with('success', 'Data klien berhasil disimpan.');
    }

    public function edit($id)
    {
        $klien = $this->klienModel->find($id);
        if (! $klien) {
            return redirect()->to(base_url('klien'))->with('error', 'Data klien tidak ditemukan.');
        }

        $data = [
            'title' => 'Edit Data Klien',
            'klien' => $klien
        ];
        return view('klien/edit', $data);
    }

    public function update($id)
    {
        if (! $this->klienModel->find($id)) {
            return redirect()->to(base_url('klien'))->with('error', 'Data klien tidak ditemukan.');
        }
        $data = $this->inputData();
        if (! $this->validateData($data, $this->rules())) {
            return $this->backWithErrors($this->validator->getErrors());
        }

        $this->klienModel->update($id, $data);
        return redirect()->to(base_url('klien'))->with('success', 'Data klien berhasil diperbarui.');
    }

    public function delete($id)
    {
        // Klien yang hewannya punya riwayat pemeriksaan tidak boleh dihapus (menjaga rekam medis)
        $riwayat = (new PemeriksaanModel())
            ->join('hewan', 'hewan.id = pemeriksaan.hewan_id')
            ->where('hewan.klien_id', $id)
            ->countAllResults();

        if ($riwayat > 0) {
            return redirect()->to(base_url('klien'))
                ->with('error', 'Klien tidak dapat dihapus karena hewannya memiliki riwayat pemeriksaan.');
        }

        $this->klienModel->delete($id);
        return redirect()->to(base_url('klien'))->with('success', 'Data klien berhasil dihapus.');
    }
}
