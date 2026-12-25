<?php

namespace App\Models;

use CodeIgniter\Model;

class SantriModel extends Model
{
    protected $table            = 'santri';
    protected $primaryKey       = 'id_santri';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields = [
        'nis',
        'nik',
        'nama_santri',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'jenis_kelamin',
        'kewarganegaraan',
        'wali_santri',
        'no_hp',
        'email',
        'tanggal_masuk',
        'kelas_id',
        'kamar',
        'status',
        'id_user',
        'created_by',
        'created_at',
        'id_orang_tua',
    ];

    public function getWithKelas()
    {
        return $this->select('santri.*, kelas.nama_kelas')
            ->join('kelas', 'kelas.id_kelas = santri.kelas_id', 'left')
            ->orderBy('nama_santri', 'ASC')
            ->findAll();
    }
}
