<?php

namespace App\Models;

use CodeIgniter\Model;

class PemeriksaanModel extends Model
{
    protected $table            = 'pemeriksaan';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['kode_pemeriksaan', 'hewan_id', 'dokter_id', 'keluhan', 'diagnosa', 'tindakan', 'berat_kg', 'suhu_c', 'biaya_jasa', 'total_obat', 'total_biaya', 'status'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    /**
     * Data pemeriksaan lengkap (hewan, klien, dokter) + id pembayaran bila sudah dibayar.
     * - $id diisi  : mengembalikan satu baris (atau null)
     * - $id kosong : mengembalikan semua baris, terbaru di atas
     */
    public function getFullPemeriksaan($id = null)
    {
        $builder = $this->select('pemeriksaan.*, hewan.nama_hewan, hewan.jenis, hewan.ras, hewan.jenis_kelamin, dokter.nama as nama_dokter, klien.nama as nama_klien, pembayaran.id as pembayaran_id, pembayaran.status_bayar')
                        ->join('hewan', 'hewan.id = pemeriksaan.hewan_id', 'left')
                        ->join('klien', 'klien.id = hewan.klien_id', 'left')
                        ->join('dokter', 'dokter.id = pemeriksaan.dokter_id', 'left')
                        ->join('pembayaran', 'pembayaran.pemeriksaan_id = pemeriksaan.id', 'left');
        if ($id !== null) {
            return $builder->where('pemeriksaan.id', $id)->first();
        }
        return $builder->orderBy('pemeriksaan.id', 'DESC')->findAll();
    }

    /**
     * Pasien yang sedang diperiksa (status proses), untuk dashboard.
     */
    public function getAktif(int $limit = 5)
    {
        return $this->select('pemeriksaan.*, hewan.nama_hewan, hewan.jenis, dokter.nama as nama_dokter, klien.nama as nama_klien')
                    ->join('hewan', 'hewan.id = pemeriksaan.hewan_id', 'left')
                    ->join('klien', 'klien.id = hewan.klien_id', 'left')
                    ->join('dokter', 'dokter.id = pemeriksaan.dokter_id', 'left')
                    ->where('pemeriksaan.status', 'proses')
                    ->orderBy('pemeriksaan.id', 'ASC')
                    ->findAll($limit);
    }

    /**
     * Pemeriksaan berstatus selesai yang belum punya transaksi pembayaran.
     */
    public function getBelumDibayar()
    {
        return $this->select('pemeriksaan.*, hewan.nama_hewan, klien.nama as nama_klien')
                    ->join('hewan', 'hewan.id = pemeriksaan.hewan_id', 'left')
                    ->join('klien', 'klien.id = hewan.klien_id', 'left')
                    ->join('pembayaran', 'pembayaran.pemeriksaan_id = pemeriksaan.id', 'left')
                    ->where('pemeriksaan.status', 'selesai')
                    ->where('pembayaran.id', null)
                    ->orderBy('pemeriksaan.id', 'DESC')
                    ->findAll();
    }
}
