<?php

namespace App\Models;

use CodeIgniter\Model;

class KitabModel extends Model
{
    protected $table            = 'kitab';
    protected $primaryKey       = 'id_kitab';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields = [
        'nama_kitab',
        'ustadz_id',
        'kelas_id',
        'kategori_kitab',
        'id_user',
    ];
}
