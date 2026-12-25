<?php

namespace App\Models;

use CodeIgniter\Model;

class KelasModel extends Model
{
    protected $table            = 'kelas';
    protected $primaryKey       = 'id_kelas';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';

    protected $allowedFields = [
        'id_kelas',
        'nama_kelas',
        'tingkat_pendidikan',
        'sub_tingkatan',
        'wali_ustadz_id',
        'id_user',
    ];
}
