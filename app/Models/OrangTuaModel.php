<?php

namespace App\Models;

use CodeIgniter\Model;

class OrangTuaModel extends Model
{
    protected $table            = 'orang_tua';
    protected $primaryKey       = 'id_orang_tua';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields = [
        'ayah_nama',
        'ayah_warga_negara',
        'ayah_tempat_lahir',
        'ayah_tanggal_lahir',
        'ayah_pendidikan_terakhir',
        'ayah_pekerjaan',
        'ayah_no_hp',
        'ayah_alamat',
        'ibu_nama',
        'ibu_warga_negara',
        'ibu_tempat_lahir',
        'ibu_tanggal_lahir',
        'ibu_pendidikan_terakhir',
        'ibu_pekerjaan',
        'ibu_no_hp',
        'ibu_alamat',
    ];
}
