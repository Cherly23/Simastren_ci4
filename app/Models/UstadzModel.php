<?php

namespace App\Models;

use CodeIgniter\Model;

class UstadzModel extends Model
{
    protected $table            = 'ustadz';
    protected $primaryKey       = 'id_ustadz';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields = [
        'nama_ustadz',
        'alamat',
        'jenis_kelamin',
        'no_hp',
    ];
}
