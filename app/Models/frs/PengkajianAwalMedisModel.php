<?php

namespace App\Models\Frs;

use CodeIgniter\Model;

class PengkajianAwalMedisModel extends Model
{
    protected $table            = 'pengkajian_awal_medis';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'no_rawat',
        'dokter_id',
        'waktu_pengkajian',
        'keluhan_utama',
        'riwayat_penyakit',
        'riwayat_pengobatan',
        'bg_gender_anatomy',
        'pemeriksaan_fisik_gambar',
        'diagnosis',
        'terapi_tindakan',
        'rencana_kerja',
        'catatan_penting',
        'created_at',
        'updated_at',
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
