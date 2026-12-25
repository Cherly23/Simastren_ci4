<?php

namespace App\Models;

use CodeIgniter\Model;

class JadwalModel extends Model
{
    protected $table            = 'jadwal';
    protected $primaryKey       = 'id_jadwal';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields = [
        'hari',
        'jam_mulai',
        'jam_selesai',
        'id_kitab',
        'id_ustadz',
        'id_kelas',
    ];
}
