<?php
namespace App\Controllers;

use App\Models\HewanModel;
use App\Models\KlienModel;
use App\Models\PemeriksaanModel;

class Hewan extends BaseController
{
    protected HewanModel $hewanModel;
    protected KlienModel $klienModel;

    public function __construct()
    {
        $this->hewanModel = new HewanModel();
        $this->klienModel = new KlienModel();
    }

    protected function rules(): array
    {
        return [
            'klien_id'      => ['label' => 'Klien', 'rules' => 'required|is_natural_no_zero|is_not_unique[klien.id]'],
            'nama_hewan'    => ['label' => 'Nama hewan', 'rules' => 'required|max_length[50]'],
            'jenis'         => ['label' => 'Jenis hewan', 'rules' => 'required|max_length[30]'],
            'ras'           => ['label' => 'Ras', 'rules' => 'permit_empty|max_length[50]'],
            'jenis_kelamin' => ['label' => 'Jenis kelamin', 'rules' => 'required|in_list[jantan,betina]'],
            'tanggal_lahir' => ['label' => 'Tanggal lahir', 'rules' => [
                'permit_empty',
                'valid_date[Y-m-d]',
                static function ($value, array $data, ?string &$error = null): bool {
                    if ($value !== null && $value !== '' && $value > date('Y-m-d')) {
                        $error = 'Tanggal lahir tidak boleh di masa depan.';
                        return false;
                    }
                    return true;
                },
            ]],
        ];
    }

    protected function inputData(): array
    {
        $ras     = trim((string) $this->request->getPost('ras'));
        $lahir   = trim((string) $this->request->getPost('tanggal_lahir'));

        return [
            'klien_id'      => (int) $this->request->getPost('klien_id'),
            'nama_hewan'    => trim((string) $this->request->getPost('nama_hewan')),
            'jenis'         => trim((string) $this->request->getPost('jenis')),
            'ras'           => $ras === '' ? null : $ras,
            'jenis_kelamin' => (string) $this->request->getPost('jenis_kelamin'),
            'tanggal_lahir' => $lahir === '' ? null : $lahir,
        ];
    }

    public function index()
    {
        $data = [
            'title' => 'Data Hewan (Pasien)',
            'hewan' => $this->hewanModel->getWithKlien()
        ];
        return view('hewan/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Hewan',
            'klien' => $this->klienModel->orderBy('nama', 'ASC')->findAll()
        ];
        return view('hewan/create', $data);
    }

    public function store()
    {
        $data = $this->inputData();
        if (! $this->validateData($data, $this->rules())) {
            return $this->backWithErrors($this->validator->getErrors());
        }

        $this->hewanModel->insert($data);
        return redirect()->to(base_url('hewan'))->with('success', 'Data hewan berhasil disimpan.');
    }

    public function edit($id)
    {
        $hewan = $this->hewanModel->find($id);
        if (! $hewan) {
            return redirect()->to(base_url('hewan'))->with('error', 'Data hewan tidak ditemukan.');
        }

        $data = [
            'title' => 'Edit Data Hewan',
            'hewan' => $hewan,
            'klien' => $this->klienModel->orderBy('nama', 'ASC')->findAll()
        ];
        return view('hewan/edit', $data);
    }

    public function update($id)
    {
        if (! $this->hewanModel->find($id)) {
            return redirect()->to(base_url('hewan'))->with('error', 'Data hewan tidak ditemukan.');
        }
        $data = $this->inputData();
        if (! $this->validateData($data, $this->rules())) {
            return $this->backWithErrors($this->validator->getErrors());
        }

        $this->hewanModel->update($id, $data);
        return redirect()->to(base_url('hewan'))->with('success', 'Data hewan berhasil diperbarui.');
    }

    public function delete($id)
    {
        if ((new PemeriksaanModel())->where('hewan_id', $id)->countAllResults() > 0) {
            return redirect()->to(base_url('hewan'))
                ->with('error', 'Hewan tidak dapat dihapus karena memiliki riwayat pemeriksaan.');
        }

        $this->hewanModel->delete($id);
        return redirect()->to(base_url('hewan'))->with('success', 'Data hewan berhasil dihapus.');
    }
}
