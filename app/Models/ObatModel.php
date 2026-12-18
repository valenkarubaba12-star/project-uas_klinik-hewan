<?php

namespace App\Models;

use CodeIgniter\Model;

class ObatModel extends Model
{
    /** Obat dengan stok sama atau di bawah angka ini dianggap menipis. */
    public const BATAS_STOK_MENIPIS = 10;

    protected $table            = 'obat';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['kode_obat', 'nama_obat', 'kategori', 'satuan', 'stok', 'harga_beli', 'harga_jual'];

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
     * Obat yang stoknya menipis (stok <= $batas), paling sedikit di atas.
     */
    public function getStokMenipis(int $batas = self::BATAS_STOK_MENIPIS, int $limit = 5)
    {
        return $this->where('stok <=', $batas)
                    ->orderBy('stok', 'ASC')
                    ->orderBy('nama_obat', 'ASC')
                    ->findAll($limit);
    }
}
