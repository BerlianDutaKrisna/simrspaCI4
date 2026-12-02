<?php

namespace App\Models\Hpa;

use CodeIgniter\Model;

class FotoMikroskopisModel extends Model
{
    protected $table            = 'foto_mikroskopis';
    protected $primaryKey       = 'id_foto_mikroskopis';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'id_hpa',
        'nama_file',
        'keterangan',
        'created_at',
        'updated_at',
    ];
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getByHpa($idHpa)
    {
        return $this->where('id_hpa', $idHpa)
            ->orderBy($this->primaryKey, 'ASC')
            ->findAll();
    }
}
