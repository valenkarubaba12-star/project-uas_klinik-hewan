<?php

namespace App\Models;

use CodeIgniter\Model;

class HewanModel extends Model
{
    protected $table            = 'hewan';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['klien_id', 'nama_hewan', 'jenis', 'ras', 'jenis_kelamin', 'tanggal_lahir'];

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

    public function getWithKlien($id = null)
    {
        $builder = $this->select('hewan.*, klien.nama as nama_klien')
            ->join('klien', 'klien.id = hewan.klien_id', 'left');
        if ($id !== null) {
            return $builder->where('hewan.id', $id)->first();
        }
        return $builder->orderBy('hewan.id', 'DESC')->findAll();
    }
}
