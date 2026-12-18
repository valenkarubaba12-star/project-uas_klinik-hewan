<?php

namespace App\Models;

use CodeIgniter\Model;

class PembayaranModel extends Model
{
    protected $table            = 'pembayaran';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['pemeriksaan_id', 'total_tagihan', 'jumlah_bayar', 'kembalian', 'metode', 'status_bayar'];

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

    public function getWithPemeriksaan($id = null)
    {
        $builder = $this->select('pembayaran.*, pemeriksaan.kode_pemeriksaan, hewan.nama_hewan, klien.nama as nama_klien')
            ->join('pemeriksaan', 'pemeriksaan.id = pembayaran.pemeriksaan_id', 'left')
            ->join('hewan', 'hewan.id = pemeriksaan.hewan_id', 'left')
            ->join('klien', 'klien.id = hewan.klien_id', 'left');
        if ($id !== null) {
            return $builder->where('pembayaran.id', $id)->first();
        }
        return $builder->orderBy('pembayaran.id', 'DESC')->findAll();
    }
}
